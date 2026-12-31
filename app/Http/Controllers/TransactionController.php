<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TrafficDirectorate;
use App\Models\Director;
use App\Models\PlateType;
use App\Models\CarMake;
use App\Models\CarColor;
use App\Models\TransactionType;
use App\Services\FeeCalculatorService;
use App\Services\BarcodeService;
use App\Services\NotificationService;
use App\Services\AuditLogger;
use App\Models\BlockedReceiptNumber;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;


class TransactionController extends Controller
{
    public function index(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // Self-heal: If database is empty on hosted service, automatically restore all 84 baseline records
        if (!\Illuminate\Support\Facades\Cache::get('db_seeded_confirmed', false)) {
            if (Transaction::count() === 0) {
                \App\Services\DataRestoreService::restoreAll();
            }
            \Illuminate\Support\Facades\Cache::forever('db_seeded_confirmed', true);
        }

        $today = now()->toDateString();
        $user = auth()->user();
        $userRole = $user?->role ?? '';
        $isTodayOnlyRole = $user && !$user->isAdmin() && in_array($userRole, ['data_entry', 'inspector', 'auditor']);
        $isCashierRole = $user && !$user->isAdmin() && $userRole === 'cashier';
        $isBookletRole = $user && !$user->isAdmin() && $userRole === 'booklet';

        // ڕێکخستنی بەروار و گەڕان بەپێی ڕۆڵی بەکارهێنەر
        $dateFilter = $request->get('date_filter');
        if ($isTodayOnlyRole) {
            // داتائەنتەری، کەشف، وردبینی: تەنها تۆمارەکانی ئەمڕۆ (هیچ گەڕانێکی کۆن نییە)
            $dateFilter = 'today';
        } elseif (!$dateFilter) {
            if ($request->filled('number_from') && $request->filled('number_to')) {
                $dateFilter = 'number_between';
            } elseif ($request->filled('number_exact_val')) {
                $dateFilter = 'number_exact';
            } elseif ($request->filled('exact_date')) {
                $dateFilter = 'exact';
            } elseif ($request->filled('from_date') || $request->filled('to_date')) {
                $dateFilter = 'custom';
            } elseif ($isCashierRole) {
                // قۆناغی پارەدان: ئەگەر گەڕان هەبوو لە هەموو پارەدانەکان بگەڕێت، بەڵام بێ گەڕان تەنها ئەمڕۆ پیشانبدات بۆ کەمکردنەوەی لۆد
                $dateFilter = $request->filled('search') ? 'all' : 'today';
            } elseif ($isBookletRole) {
                $dateFilter = 'today';
            } else {
                $dateFilter = 'all';
            }
        }

        // کۆکردنەوەی ساڵە بەردەستەکان بۆ درۆپ داونی ساڵەکان
        try {
            if (config('database.default') === 'sqlite') {
                $availableYears = Transaction::selectRaw("DISTINCT strftime('%Y', transaction_date) as yr")
                    ->whereNotNull('transaction_date')
                    ->orderByDesc('yr')
                    ->pluck('yr')
                    ->filter()
                    ->values()
                    ->toArray();
            } else {
                $availableYears = Transaction::selectRaw("DISTINCT EXTRACT(YEAR FROM transaction_date) as yr")
                    ->whereNotNull('transaction_date')
                    ->orderByDesc('yr')
                    ->pluck('yr')
                    ->filter()
                    ->values()
                    ->toArray();
            }
        } catch (\Throwable $e) {
            $availableYears = [2026, 2025, 2024, 2023];
        }
        if (empty($availableYears)) {
            $availableYears = [2026, 2025, 2024, 2023];
        }

        // فانکشنی هاوبەش بۆ سەپاندنی هەموو مەرجەکانی فلتەر
        $applyCommonFilters = function($q) use ($request, $dateFilter, $today, $isTodayOnlyRole, $isCashierRole) {
            // قۆناغی پارەدان: تەنها ئەو مامەڵانەی گەیشتوونەتە قۆناغی پارەدان یان پارەیان داوە
            if ($isCashierRole) {
                $q->where(function ($p) {
                    $p->where('is_audited', true)->orWhere('is_paid', true);
                });
            }

            $isNumberFilter = !$isTodayOnlyRole && (
                in_array($dateFilter, ['number_exact', 'number_between'])
                || $request->filled('number_exact_val')
                || ($request->filled('number_from') && $request->filled('number_to'))
            );

            // ئەگەر گەڕان بەپێی ژمارە نەبوو، مەرجەکانی بەروار و ساڵ دەسەپێندرێن
            if (!$isNumberFilter) {
                // ١. مەرجی بەروار
                if ($dateFilter === 'today') {
                    $q->where(function($sq) use ($today) {
                        $sq->whereDate('transaction_date', $today)
                           ->orWhereDate('created_at', $today);
                    });
                } elseif ($dateFilter === 'yesterday') {
                    $yesterday = now()->subDay()->toDateString();
                    $q->where(function($sq) use ($yesterday) {
                        $sq->whereDate('transaction_date', $yesterday)
                           ->orWhereDate('created_at', $yesterday);
                    });
                } elseif ($dateFilter === 'this_week') {
                    $startOfWeek = now()->startOfWeek()->toDateString();
                    $endOfWeek = now()->endOfWeek()->toDateString();
                    $q->whereBetween('transaction_date', [$startOfWeek, $endOfWeek]);
                } elseif ($dateFilter === 'last_week') {
                    $startOfLastWeek = now()->subWeek()->startOfWeek()->toDateString();
                    $endOfLastWeek = now()->subWeek()->endOfWeek()->toDateString();
                    $q->whereBetween('transaction_date', [$startOfLastWeek, $endOfLastWeek]);
                } elseif ($dateFilter === 'this_month') {
                    $startOfMonth = now()->startOfMonth()->toDateString();
                    $endOfMonth = now()->endOfMonth()->toDateString();
                    $q->whereBetween('transaction_date', [$startOfMonth, $endOfMonth]);
                } elseif ($dateFilter === 'last_month') {
                    $startOfLastMonth = now()->subMonthNoOverflow()->startOfMonth()->toDateString();
                    $endOfLastMonth = now()->subMonthNoOverflow()->endOfMonth()->toDateString();
                    $q->whereBetween('transaction_date', [$startOfLastMonth, $endOfLastMonth]);
                } elseif ($dateFilter === 'this_year') {
                    $q->whereYear('transaction_date', now()->year);
                } elseif ($dateFilter === 'last_year') {
                    $q->whereYear('transaction_date', now()->subYear()->year);
                } elseif ($dateFilter === 'exact' && $request->filled('exact_date')) {
                    $q->whereDate('transaction_date', $request->exact_date);
                } elseif ($dateFilter === 'custom') {
                    if ($request->filled('from_date') && $request->filled('to_date')) {
                        $q->whereBetween('transaction_date', [$request->from_date, $request->to_date]);
                    } elseif ($request->filled('from_date')) {
                        $q->whereDate('transaction_date', '>=', $request->from_date);
                    } elseif ($request->filled('to_date')) {
                        $q->whereDate('transaction_date', '<=', $request->to_date);
                    }
                }

                // ٢. فلتەری ساڵ
                if (!$isTodayOnlyRole && $request->filled('year') && $request->year !== 'all') {
                    $q->whereYear('transaction_date', $request->year);
                }
            } else {
                // ٣. مەرجی ژمارەیی تایبەت (بێ هیچ سنوردارکردنێکی بەروار و ساڵ)
                $digitMap = ['۰'=>'0','۱'=>'1','۲'=>'2','۳'=>'3','۴'=>'4','۵'=>'5','۶'=>'6','۷'=>'7','۸'=>'8','۹'=>'9','٠'=>'0','١'=>'1','٢'=>'2','٣'=>'3','٤'=>'4','٥'=>'5','٦'=>'6','٧'=>'7','٨'=>'8','٩'=>'9'];
                $numberField = $request->get('number_field', 'all');

                if ($dateFilter === 'number_between' || ($request->filled('number_from') && $request->filled('number_to'))) {
                    $fromRaw = strtr(trim($request->number_from), $digitMap);
                    $toRaw = strtr(trim($request->number_to), $digitMap);
                    $from = (int)preg_replace('/[^0-9]/', '', $fromRaw);
                    $to = (int)preg_replace('/[^0-9]/', '', $toRaw);

                    if ($from > $to) {
                        $tmp = $from;
                        $from = $to;
                        $to = $tmp;
                    }

                    $q->where(function($sq) use ($numberField, $from, $to) {
                        $isSqlite = config('database.default') === 'sqlite';
                        $bookletCast = $isSqlite ? "CAST(booklet_number AS INTEGER)" : "CAST(NULLIF(regexp_replace(booklet_number, '[^0-9]', '', 'g'), '') AS BIGINT)";
                        $receiptCast = $isSqlite ? "CAST(receipt_37a_number AS INTEGER)" : "CAST(NULLIF(regexp_replace(receipt_37a_number, '[^0-9]', '', 'g'), '') AS BIGINT)";

                        if ($numberField === 'booklet_number') {
                            $sq->whereRaw("{$bookletCast} >= ? AND {$bookletCast} <= ?", [$from, $to]);
                        } elseif ($numberField === 'receipt_37a_number') {
                            $sq->whereRaw("{$receiptCast} >= ? AND {$receiptCast} <= ?", [$from, $to]);
                        } elseif ($numberField === 'id') {
                            $sq->whereBetween('id', [$from, $to]);
                        } else {
                            // all: لە نێوان دەفتەر یان وەسڵ یان زنجیرە
                            $sq->whereRaw("({$bookletCast} >= ? AND {$bookletCast} <= ?)", [$from, $to])
                               ->orWhereRaw("({$receiptCast} >= ? AND {$receiptCast} <= ?)", [$from, $to])
                               ->orWhereBetween('id', [$from, $to]);
                        }
                    });
                } elseif ($dateFilter === 'number_exact' || $request->filled('number_exact_val')) {
                    $valRaw = strtr(trim($request->number_exact_val), $digitMap);
                    $cleanVal = preg_replace('/[\s\-\_\/]+/', '', $valRaw);
                    $cleanValUpper = strtoupper($cleanVal);

                    $q->where(function($sq) use ($numberField, $cleanVal, $cleanValUpper, $valRaw) {
                        if ($numberField === 'booklet_number') {
                            $sq->where('booklet_number', $cleanVal)
                               ->orWhere('booklet_number', $valRaw);
                        } elseif ($numberField === 'receipt_37a_number') {
                            $sq->where('receipt_37a_number', $cleanVal)
                               ->orWhere('receipt_37a_number', $valRaw);
                        } elseif ($numberField === 'plate_number') {
                            $sq->where('plate_number', $cleanValUpper)
                               ->orWhere('plate_number', $valRaw);
                        } elseif ($numberField === 'id') {
                            $sq->where('id', (int)$cleanVal);
                        } elseif ($numberField === 'barcode') {
                            $sq->where('barcode', $cleanValUpper)
                               ->orWhere('barcode', $valRaw);
                        } else {
                            // all
                            $sq->where('booklet_number', $cleanVal)
                               ->orWhere('receipt_37a_number', $cleanVal)
                               ->orWhere('plate_number', $cleanValUpper)
                               ->orWhere('barcode', $cleanValUpper)
                               ->orWhere('id', (int)$cleanVal);
                        }
                    });
                }
            }

            // ٣. فلتەری جۆری مامەڵە
            if ($request->filled('transaction_type_id') && $request->transaction_type_id !== 'all') {
                $q->where('transaction_type_id', $request->transaction_type_id);
            }

            // شاردنەوەی بەڵێننامە هاوپێچەکان لە لیستە گشتییەکەدا تا تەنها ڕیکۆردە سەرەکییەکان پیشان بدرێن
            if ((string)$request->get('transaction_type_id') !== '6') {
                $q->where(function ($sub) {
                    $sub->where('transaction_type_id', '!=', 6)
                        ->orWhereNull('parent_transaction_id');
                });
            }

            // ٤. گەڕانی دەقی خێرا (بە هەردوو شێوازی ئاسایی و بێ سپەیس/پێشگر)
            if ($request->filled('search')) {
                $search = trim($request->search);
                $digitMap = ['۰'=>'0','۱'=>'1','۲'=>'2','۳'=>'3','۴'=>'4','۵'=>'5','۶'=>'6','۷'=>'7','۸'=>'8','۹'=>'9','٠'=>'0','١'=>'1','٢'=>'2','٣'=>'3','٤'=>'4','٥'=>'5','٦'=>'6','٧'=>'7','٨'=>'8','٩'=>'9'];
                $cleanedSearch = strtr(preg_replace('/[\s\-\_\/]+/', '', $search), $digitMap);
                $cleanSearchUpper = strtoupper($cleanedSearch);

                $q->where(function($sq) use ($search, $cleanedSearch, $cleanSearchUpper) {
                    $sq->where('barcode', 'like', "%{$search}%")
                      ->orWhere('visitor_name', 'like', "%{$search}%")
                      ->orWhere('visitor_name_eng', 'like', "%{$search}%")
                      ->orWhere('second_driver_name', 'like', "%{$search}%")
                      ->orWhere('second_driver_name_eng', 'like', "%{$search}%")
                      ->orWhere('phone_number', 'like', "%{$search}%")
                      ->orWhere('plate_number', 'like', "%{$search}%")
                      ->orWhere('chassis_number', 'like', "%{$search}%")
                      ->orWhere('receipt_37a_number', 'like', "%{$search}%")
                      ->orWhere('booklet_number', 'like', "%{$search}%")
                      ->orWhere('salana_number', 'like', "%{$search}%")
                      ->orWhere('no_nusraw_mrur', 'like', "%{$search}%")
                      ->orWhere('no_nusraw_gumrg', 'like', "%{$search}%");

                    if (!empty($cleanSearchUpper) && $cleanSearchUpper !== $search) {
                        $sq->orWhere('plate_number', 'like', "%{$cleanSearchUpper}%")
                          ->orWhere('chassis_number', 'like', "%{$cleanSearchUpper}%")
                          ->orWhere('booklet_number', 'like', "%{$cleanSearchUpper}%")
                          ->orWhere('phone_number', 'like', "%{$cleanedSearch}%");
                    }
                });
            }
        };

        $query = Transaction::with(['transactionType', 'trafficDirectorate', 'carMake', 'carColor', 'plateType']);
        $applyCommonFilters($query);

        // فلتەری قۆناغ
        $stage = $request->get('stage', 'all');
        if ($stage && $stage !== 'all') {
            switch ($stage) {
                case 'inspection':
                    $query->where('is_inspected', false)->whereNull('cancelled_at');
                    break;
                case 'audit':
                    $query->where('is_inspected', true)->where('is_audited', false)->whereNull('cancelled_at');
                    break;
                case 'payment':
                    $query->where('is_audited', true)->where('is_paid', false)->whereNull('cancelled_at');
                    break;
                case 'booklet':
                    $query->where('is_paid', true)->where('is_booklet_completed', false)->whereNull('cancelled_at');
                    break;
                case 'completed':
                    $query->where(function($q) {
                        $q->where('is_submitted', true)->orWhere('is_booklet_completed', true);
                    })->whereNull('cancelled_at');
                    break;
                case 'cancelled':
                    $query->whereNotNull('cancelled_at')
                          ->where(function ($q) {
                              $q->whereNull('cancellation_code')->orWhere('cancellation_code', '!=', 'ACC-PUCHAL');
                          })
                          ->where(function ($q) {
                              $q->whereNull('cancelled_by')->orWhere('cancelled_by', '!=', 'سیستەمی ئەکسس');
                          });
                    break;
            }
        }

        // هەژمارکردنی ژمارەی مامەڵەکانی هەر قۆناغێک بەپێی فلتەرە چالاکەکان
        $baseCountQuery = Transaction::query();
        $applyCommonFilters($baseCountQuery);

        // هەژمارکردنی خێرای ژمارەی مامەڵەکان بە یەک کوێری لەبری ٧ کوێری جیاواز
        $stats = (clone $baseCountQuery)->selectRaw("
            COUNT(*) as total_all,
            COUNT(CASE WHEN (is_inspected = false OR is_inspected IS NULL) AND cancelled_at IS NULL THEN 1 END) as total_inspection,
            COUNT(CASE WHEN is_inspected = true AND (is_audited = false OR is_audited IS NULL) AND cancelled_at IS NULL THEN 1 END) as total_audit,
            COUNT(CASE WHEN is_audited = true AND (is_paid = false OR is_paid IS NULL) AND cancelled_at IS NULL THEN 1 END) as total_payment,
            COUNT(CASE WHEN is_paid = true AND (is_booklet_completed = false OR is_booklet_completed IS NULL) AND cancelled_at IS NULL THEN 1 END) as total_booklet,
            COUNT(CASE WHEN (is_submitted = true OR is_booklet_completed = true) AND cancelled_at IS NULL THEN 1 END) as total_completed,
            COUNT(CASE WHEN cancelled_at IS NOT NULL AND (cancellation_code IS NULL OR cancellation_code != 'ACC-PUCHAL') AND (cancelled_by IS NULL OR cancelled_by != 'سیستەمی ئەکسس') THEN 1 END) as total_cancelled
        ")->first();

        $stageCounts = [
            'all' => (int)($stats->total_all ?? 0),
            'inspection' => (int)($stats->total_inspection ?? 0),
            'audit' => (int)($stats->total_audit ?? 0),
            'payment' => (int)($stats->total_payment ?? 0),
            'booklet' => (int)($stats->total_booklet ?? 0),
            'completed' => (int)($stats->total_completed ?? 0),
            'cancelled' => (int)($stats->total_cancelled ?? 0),
        ];

        // هەڵبژاردنی ژمارەی تۆمارەکان لە هەر پەڕەیەکدا (15, 30, 50, 100)
        $perPage = (int)$request->get('per_page', 15);
        if (!in_array($perPage, [15, 30, 50, 100])) {
            $perPage = 15;
        }

        $transactions = $query->latest('id')->paginate($perPage)->withQueryString();
        $transactionTypes = TransactionType::all();

        return view('transactions.index', compact(
            'transactions',
            'transactionTypes',
            'stageCounts',
            'stage',
            'perPage',
            'dateFilter',
            'today',
            'availableYears'
        ));
    }

    public function officialPrintIndex(Request $request)
    {
        if (!auth()->user()->hasPermission('prints.official_index')) {
            return redirect()->route('dashboard')->with('error', 'دەسەڵاتی بینینی چاپی نوسراوە فەرمییەکانت نییە بەپێی پێرمشنەکان!');
        }

        $tab = $request->get('tab', 'pending');
        $selectedDate = $request->get('date', now()->format('Y-m-d'));
        $search = $request->get('search');

        // Filter ONLY the 3 allowed transaction categories:
        // 1. دەرهێنان (Booklet creation / issuing: types 1, 2, 3, 4, 7)
        // 2. پووچەڵکردنەوە (Cancellation letter: type 5)
        // 3. پشکنین (Inspection letter: type 8)
        $allowedTypeIds = [1, 2, 3, 4, 5, 7, 8];

        $baseQuery = Transaction::with(['transactionType', 'trafficDirectorate', 'carMake', 'carColor', 'plateType'])
            ->whereNull('cancelled_at')
            ->where('is_paid', true)
            ->whereIn('transaction_type_id', $allowedTypeIds);

        if ($selectedDate) {
            $baseQuery->whereDate('paid_at', $selectedDate);
        }

        if ($search) {
            $baseQuery->where(function($q) use ($search) {
                $q->where('barcode', 'like', "%{$search}%")
                  ->orWhere('visitor_name', 'like', "%{$search}%")
                  ->orWhere('plate_number', 'like', "%{$search}%")
                  ->orWhere('chassis_number', 'like', "%{$search}%")
                  ->orWhere('receipt_37a_number', 'like', "%{$search}%")
                  ->orWhere('booklet_number', 'like', "%{$search}%")
                  ->orWhere('salana_number', 'like', "%{$search}%")
                  ->orWhere('no_nusraw_mrur', 'like', "%{$search}%")
                  ->orWhere('no_nusraw_gumrg', 'like', "%{$search}%");
            });
        }

        $pendingCountTotal = (clone $baseQuery)->where(function($q) {
            $q->where('is_printed', false)
              ->where('is_submitted', false);
        })->count();

        $printedCountTotal = (clone $baseQuery)->where(function($q) {
            $q->where('is_printed', true)
              ->orWhere('is_submitted', true);
        })->count();

        $totalPaidToday = Transaction::whereNull('cancelled_at')
            ->where('is_paid', true)
            ->whereDate('paid_at', now()->format('Y-m-d'))
            ->count();

        $query = clone $baseQuery;

        if ($tab === 'printed') {
            $query->where(function($q) {
                $q->where('is_printed', true)
                  ->orWhere('is_submitted', true);
            });
        } else {
            $query->where(function($q) {
                $q->where('is_printed', false)
                  ->where('is_submitted', false);
            });
        }

        $transactions = $query->latest('paid_at')->paginate(15)->withQueryString();

        return view('transactions.official_prints', compact(
            'transactions',
            'tab',
            'selectedDate',
            'search',
            'pendingCountTotal',
            'printedCountTotal',
            'totalPaidToday'
        ));
    }

    public function create(Request $request)
    {
        if (!auth()->user()->hasPermission('transactions.create')) {
            return redirect()->route('dashboard')->with('error', 'دەسەڵاتی تۆمارکردنی مامەڵەی نوێت نییە بەپێی پێرمشنەکان!');
        }

        $directorates = \Illuminate\Support\Facades\Cache::remember('all_traffic_directorates', 3600, fn() => TrafficDirectorate::all());
        $directors = \Illuminate\Support\Facades\Cache::remember('all_directors', 3600, fn() => Director::all());
        $plateTypes = \Illuminate\Support\Facades\Cache::remember('all_plate_types', 3600, fn() => PlateType::all()->unique('clean_kurdish_name')->values());
        $carMakes = \Illuminate\Support\Facades\Cache::remember('all_car_makes', 3600, fn() => CarMake::all());
        $carColors = \Illuminate\Support\Facades\Cache::remember('all_car_colors', 3600, fn() => CarColor::orderBy('id', 'asc')->get());
        $transactionTypes = \Illuminate\Support\Facades\Cache::remember('all_transaction_types', 3600, fn() => TransactionType::all());
        $passportIssuePlaces = \Illuminate\Support\Facades\Cache::remember('all_passport_issue_places_ordered', 3600, fn() => \App\Models\PassportIssuePlace::getOrdered());

        $defaultDirectorateId = $directorates->first(fn($d) => str_contains($d->name_kurdish ?? '', 'سلێمانی'))?->id ?? $directorates->first()?->id;
        $defaultDirectorId = Director::getActiveDirector()?->id ?? ($directors->first()?->id ?? 1);

        $directorateCodeMap = [
            '21' => $directorates->first(fn($d) => str_contains($d->name_kurdish ?? '', 'سلێمانی'))?->id,
            '22' => $directorates->first(fn($d) => str_contains($d->name_kurdish ?? '', 'هەولێر') || str_contains($d->name_kurdish ?? '', 'هه ولير'))?->id,
            '23' => $directorates->first(fn($d) => str_contains($d->name_kurdish ?? '', 'هەڵەبجە') || str_contains($d->name_kurdish ?? '', 'هةلَةبجة'))?->id,
            '24' => $directorates->first(fn($d) => str_contains($d->name_kurdish ?? '', 'دهۆک') || str_contains($d->name_kurdish ?? '', 'دهوك'))?->id,
        ];

        $fromTransaction = null;
        if ($request->filled('from_transaction')) {
            $fromTransaction = Transaction::with(['transactionType', 'trafficDirectorate', 'plateType', 'carMake', 'carColor'])->find($request->from_transaction);
        }

        $targetTypeId = $request->get('target_type');

        return view('transactions.create', compact(
            'directorates',
            'directors',
            'plateTypes',
            'carMakes',
            'carColors',
            'transactionTypes',
            'passportIssuePlaces',
            'defaultDirectorateId',
            'defaultDirectorId',
            'directorateCodeMap',
            'fromTransaction',
            'targetTypeId'
        ));
    }

    public function lookupPreviousApi(Request $request)
    {
        $chassis = trim($request->get('chassis_number', ''));
        $plate = trim($request->get('plate_number', ''));
        $plateTypeId = $request->filled('plate_type_id') ? (int) $request->get('plate_type_id') : null;
        $booklet = trim($request->get('booklet_number', ''));
        $phone = trim($request->get('phone_number', ''));
        $query = trim($request->get('query', ''));

        $record = null;
        $searchField = null;

        // ١. گەڕان بەپێی ژمارەی شاسی (Chassis VIN)
        if (!empty($chassis) && strlen($chassis) >= 3) {
            $chassisClean = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $chassis));
            $record = Transaction::with(['transactionType', 'plateType', 'carMake', 'carColor', 'trafficDirectorate'])
                ->where(function($q) use ($chassis, $chassisClean) {
                    $q->whereRaw("UPPER(REPLACE(REPLACE(chassis_number, ' ', ''), '-', '')) = ?", [$chassisClean])
                      ->orWhere('chassis_number', $chassis);
                    if (strlen($chassisClean) >= 5) {
                        $q->orWhere('chassis_number', 'like', "%{$chassisClean}%");
                    }
                })
                ->latest('id')
                ->first();
            if ($record) $searchField = 'chassis';
        }

        // ٢. گەڕان بەپێی ژمارەی تابلۆی ئۆتۆمبێل (Plate Number)
        if (!$record && !empty($plate) && strlen($plate) >= 3) {
            $cleanPlate = strtoupper(preg_replace('/[\s\-\_\/]+/', '', $plate));
            $cleanPlate = strtr($cleanPlate, [
                '٠'=>'0', '١'=>'1', '٢'=>'2', '٣'=>'3', '٤'=>'4',
                '٥'=>'5', '٦'=>'6', '٧'=>'7', '٨'=>'8', '٩'=>'9',
                '۰'=>'0', '۱'=>'1', '۲'=>'2', '۳'=>'3', '۴'=>'4',
                '۵'=>'5', '۶'=>'6', '۷'=>'7', '۸'=>'8', '۹'=>'9',
            ]);
            $plateQuery = Transaction::with(['transactionType', 'plateType', 'carMake', 'carColor', 'trafficDirectorate'])
                ->where(function($q) use ($plate, $cleanPlate) {
                    $q->whereRaw("UPPER(REPLACE(plate_number, ' ', '')) = ?", [$cleanPlate])
                      ->orWhere('plate_number', $plate)
                      ->orWhere('plate_number', 'like', "%{$cleanPlate}%");
                });
            if ($plateTypeId) {
                $plateQuery->where('plate_type_id', $plateTypeId);
            }
            $record = $plateQuery->latest('id')->first();
            if ($record) $searchField = 'plate';
        }

        // ٣. گەڕان بەپێی ژمارەی دەفتەر (Booklet Number)
        if (!$record && !empty($booklet) && strlen($booklet) >= 3) {
            $cleanBooklet = preg_replace('/[\s\-]+/', '', $booklet);
            $cleanBooklet = strtr($cleanBooklet, [
                '٠'=>'0', '١'=>'1', '٢'=>'2', '٣'=>'3', '٤'=>'4',
                '٥'=>'5', '٦'=>'6', '٧'=>'7', '٨'=>'8', '٩'=>'9',
                '۰'=>'0', '۱'=>'1', '۲'=>'2', '۳'=>'3', '۴'=>'4',
                '۵'=>'5', '۶'=>'6', '۷'=>'7', '۸'=>'8', '۹'=>'9',
            ]);
            $record = Transaction::with(['transactionType', 'plateType', 'carMake', 'carColor', 'trafficDirectorate'])
                ->where('booklet_number', $cleanBooklet)
                ->orWhere('booklet_number', $booklet)
                ->latest('id')
                ->first();
            if ($record) $searchField = 'booklet';
        }

        // ٤. گەڕان بەپێی ژمارەی مۆبایل (Phone Number)
        if (!$record && !empty($phone) && strlen($phone) >= 6) {
            $cleanPhone = preg_replace('/[^0-9]/', '', $phone);
            $cleanPhone = strtr($cleanPhone, [
                '٠'=>'0', '١'=>'1', '٢'=>'2', '٣'=>'3', '٤'=>'4',
                '٥'=>'5', '٦'=>'6', '٧'=>'7', '٨'=>'8', '٩'=>'9',
                '۰'=>'0', '۱'=>'1', '۲'=>'2', '۳'=>'3', '۴'=>'4',
                '۵'=>'5', '۶'=>'6', '۷'=>'7', '۸'=>'8', '۹'=>'9',
            ]);
            $record = Transaction::with(['transactionType', 'plateType', 'carMake', 'carColor', 'trafficDirectorate'])
                ->where(function($q) use ($phone, $cleanPhone) {
                    $q->whereRaw("REPLACE(REPLACE(phone_number, ' ', ''), '-', '') like ?", ["%{$cleanPhone}%"])
                      ->orWhere('phone_number', 'like', "%{$phone}%");
                })
                ->latest('id')
                ->first();
            if ($record) $searchField = 'phone';
        }

        // ٥. گەڕانی گشتی فرە-فێڵد (لە سەرجەم ٤ فێڵدەکەدا بە جارێک)
        if (!$record && !empty($query) && strlen($query) >= 2) {
            $cleanQuery = strtoupper(preg_replace('/[\s\-\_\/]+/', '', $query));
            $cleanQuery = strtr($cleanQuery, [
                '٠'=>'0', '١'=>'1', '٢'=>'2', '٣'=>'3', '٤'=>'4',
                '٥'=>'5', '٦'=>'6', '٧'=>'7', '٨'=>'8', '٩'=>'9',
                '۰'=>'0', '۱'=>'1', '۲'=>'2', '۳'=>'3', '۴'=>'4',
                '۵'=>'5', '۶'=>'6', '۷'=>'7', '۸'=>'8', '۹'=>'9',
            ]);

            $record = Transaction::with(['transactionType', 'plateType', 'carMake', 'carColor', 'trafficDirectorate'])
                ->where(function($q) use ($query, $cleanQuery) {
                    $q->where('chassis_number', 'like', "%{$cleanQuery}%")
                      ->orWhere('plate_number', 'like', "%{$cleanQuery}%")
                      ->orWhere('booklet_number', 'like', "%{$cleanQuery}%")
                      ->orWhere('phone_number', 'like', "%{$cleanQuery}%")
                      ->orWhere('barcode', $query)
                      ->orWhere('visitor_name', 'like', "%{$query}%");
                })
                ->latest('id')
                ->first();
            if ($record) $searchField = 'query';
        }

        if ($record) {
            // پشکنینی دەفتەری پووچەڵنەکراوەی پێشوو بۆ هەمان ئۆتۆمبێل (هەمان شاسی یان هەمان تابلۆ + هەمان جۆری تابلۆ)
            $activeBooklet = $this->findActiveBookletForVehicle(
                $record->chassis_number,
                $record->plate_number,
                $plateTypeId ?? ($record->plate_type_id ? (int) $record->plate_type_id : null)
            );

            $hasActiveBooklet = false;
            $activeBookletData = null;

            if ($activeBooklet) {
                $hasActiveBooklet = true;
                $activeBookletData = [
                    'id' => $activeBooklet->id,
                    'barcode' => $activeBooklet->barcode,
                    'visitor_name' => $activeBooklet->visitor_name,
                    'chassis_number' => $activeBooklet->chassis_number,
                    'plate_number' => $activeBooklet->plate_number,
                    'plate_type_id' => $activeBooklet->plate_type_id,
                    'plate_type_name' => $activeBooklet->plateType?->clean_kurdish_name ?? '',
                    'transaction_date' => $activeBooklet->transaction_date ? \Carbon\Carbon::parse($activeBooklet->transaction_date)->format('Y-m-d') : $activeBooklet->created_at?->format('Y-m-d'),
                ];
            }

            // پشکنینی مامەڵەی پێشووی تەواونەکراو (ئەگەر هەموو ڕێکار و قۆناغەکانی نێو سیستەم تەواو نەکرابن)
            $incompletePrev = $this->findIncompletePreviousForVehicle(
                $record->chassis_number,
                $record->plate_number,
                $plateTypeId ?? ($record->plate_type_id ? (int) $record->plate_type_id : null)
            );
            $hasIncompletePrevious = (bool) $incompletePrev;
            $incompletePreviousData = null;
            $incompletePreviousWarning = null;
            if ($incompletePrev) {
                $incTypeName = $incompletePrev->transactionType?->name_kurdish ?? 'مامەڵە';
                $incStage = $incompletePrev->getCurrentStageName();
                $incompletePreviousData = [
                    'id' => $incompletePrev->id,
                    'barcode' => $incompletePrev->barcode,
                    'type_name' => $incTypeName,
                    'current_stage' => $incStage,
                    'visitor_name' => $incompletePrev->visitor_name,
                ];
                $incompletePreviousWarning = "تۆ لە جاری پێشوو هەموو ڕێکارەکانت ئەنجام نەداوە! مامەڵەی پێشوو بە بارکۆدی [{$incompletePrev->barcode}] ({$incTypeName}) هێشتا لە قۆناغی [{$incStage}] ماوە و ئەرشیف نەکراوە.";
            }

            // پشکنینی ڕاگرتنی یاسایی و تێبینییەکانی ئەدمین
            $legalMatches = \App\Models\LegalBlock::findActiveMatches(
                $record->chassis_number,
                $record->plate_number,
                $record->visitor_name,
                $record->phone_number,
                $record->passport_number
            );
            $legalBlocksData = $legalMatches->map(fn($b) => [
                'id' => $b->id,
                'block_type' => $b->block_type,
                'reason' => $b->reason,
                'created_by' => $b->created_by,
                'created_at' => $b->created_at?->format('Y-m-d'),
            ])->values();

            $formatted = $record->toArray();
            $formatted['car_make_kurdish'] = $record->carMake?->name_kurdish ?? '';
            $formatted['car_make_english'] = $record->carMake?->name_english ?? '';
            $formatted['car_color_kurdish'] = $record->carColor?->name_kurdish ?? '';
            $formatted['car_color_english'] = $record->carColor?->name_english ?? '';
            $formatted['clean_plate_type'] = $record->plateType?->clean_kurdish_name ?? '';

            $searchBy = 'vehicle';
            if ($searchField === 'phone') {
                $searchBy = 'person';
            } elseif ($searchField === 'query') {
                $cleanQ = strtoupper(preg_replace('/[\s\-\_\/]+/', '', (string) $query));
                $matchedVehicle = (!empty($record->chassis_number) && str_contains(strtoupper($record->chassis_number), $cleanQ))
                    || (!empty($record->plate_number) && str_contains(strtoupper($record->plate_number), $cleanQ))
                    || (!empty($record->booklet_number) && str_contains(strtoupper($record->booklet_number), $cleanQ))
                    || (!empty($record->barcode) && $record->barcode === $query);
                if (!$matchedVehicle) {
                    $searchBy = 'person';
                }
            }

            return response()->json([
                'found' => true,
                'search_field' => $searchField,
                'search_by' => $searchBy,
                'record' => $formatted,
                'has_active_booklet' => $hasActiveBooklet,
                'active_booklet' => $activeBookletData,
                'active_booklet_warning' => $hasActiveBooklet ? 'تۆ دەفتەری پێشووت پووچەڵ نەکردووەتەوە' : null,
                'has_incomplete_previous' => $hasIncompletePrevious,
                'incomplete_previous' => $incompletePreviousData,
                'incomplete_previous_warning' => $incompletePreviousWarning,
                'legal_blocks' => $legalBlocksData,
            ]);
        }

        $legalMatches = \App\Models\LegalBlock::findActiveMatches(
            $chassis ?: null,
            $plate ?: null,
            $query ?: null,
            $phone ?: null,
            null
        );
        $legalBlocksData = $legalMatches->map(fn($b) => [
            'id' => $b->id,
            'block_type' => $b->block_type,
            'reason' => $b->reason,
            'created_by' => $b->created_by,
            'created_at' => $b->created_at?->format('Y-m-d'),
        ])->values();

        return response()->json([
            'found' => false,
            'search_field' => null,
            'search_by' => null,
            'record' => null,
            'has_active_booklet' => false,
            'active_booklet' => null,
            'active_booklet_warning' => null,
            'has_incomplete_previous' => false,
            'incomplete_previous' => null,
            'incomplete_previous_warning' => null,
            'legal_blocks' => $legalBlocksData,
        ]);
    }

    /**
     * Find any incomplete (non-cancelled, non-submitted) administrative transaction for the same vehicle.
     */
    private function findIncompletePreviousForVehicle(?string $chassis, ?string $plate, ?int $plateTypeId = null): ?Transaction
    {
        $cleanChassis = $chassis ? strtoupper(preg_replace('/[\s\-\_\/]+/', '', trim($chassis))) : null;
        if ($cleanChassis === '-' || $cleanChassis === '') {
            $cleanChassis = null;
        }
        $cleanPlate = $plate ? strtoupper(preg_replace('/[\s\-\_\/]+/', '', trim($plate))) : null;
        if ($cleanPlate === '-' || $cleanPlate === '') {
            $cleanPlate = null;
        }

        if (!$cleanChassis && !$cleanPlate) {
            return null;
        }

        return Transaction::with('transactionType')
            ->whereIn('transaction_type_id', [1, 2, 3, 4, 5, 7, 8])
            ->whereNull('cancelled_at')
            ->where(function ($q) {
                $q->whereNull('is_cancelled')->orWhere('is_cancelled', false);
            })
            ->where(function ($q) {
                $q->whereNull('is_submitted')->orWhere('is_submitted', false);
            })
            ->where(function ($q) use ($cleanChassis, $cleanPlate, $plateTypeId) {
                if ($cleanChassis) {
                    $q->where('chassis_number', $cleanChassis);
                }
                if ($cleanPlate) {
                    $q->orWhere(function ($pq) use ($cleanPlate, $plateTypeId) {
                        $pq->where('plate_number', $cleanPlate);
                        if ($plateTypeId) {
                            $pq->where('plate_type_id', $plateTypeId);
                        }
                    });
                }
            })
            ->latest('id')
            ->first();
    }

    /**
     * Find an active (uncancelled) Type 1 booklet for the same vehicle (matching chassis_number OR plate_number + plate_type_id).
     */
    private function findActiveBookletForVehicle(?string $chassis, ?string $plate, ?int $plateTypeId = null): ?Transaction
    {
        $chassis = trim((string) $chassis);
        $cleanChassis = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $chassis));
        $plate = trim((string) $plate);
        $cleanPlate = strtoupper(preg_replace('/[\s\-\_\/]+/', '', $plate));

        if (empty($cleanChassis) && empty($cleanPlate)) {
            return null;
        }

        $hasIsCancelled = \Illuminate\Support\Facades\Schema::hasColumn('transactions', 'is_cancelled');

        $vehicleMatch = function ($q) use ($chassis, $cleanChassis, $plate, $cleanPlate, $plateTypeId) {
            if (!empty($cleanChassis)) {
                $q->where(function ($sub) use ($chassis, $cleanChassis) {
                    $sub->whereRaw("UPPER(REPLACE(REPLACE(chassis_number, ' ', ''), '-', '')) = ?", [$cleanChassis])
                        ->orWhere('chassis_number', $chassis);
                });
            }
            if (!empty($cleanPlate)) {
                $method = !empty($cleanChassis) ? 'orWhere' : 'where';
                $q->$method(function ($sub) use ($plate, $cleanPlate, $plateTypeId) {
                    $sub->where(function ($p) use ($plate, $cleanPlate) {
                        $p->whereRaw("UPPER(REPLACE(REPLACE(REPLACE(plate_number, ' ', ''), '-', ''), '/', '')) = ?", [$cleanPlate])
                          ->orWhere('plate_number', $plate);
                    });
                    if ($plateTypeId) {
                        $sub->where('plate_type_id', $plateTypeId);
                    }
                });
            }
        };

        $activeBooklet = Transaction::where($vehicleMatch)
            ->where('transaction_type_id', 1)
            ->where(function ($q) use ($hasIsCancelled) {
                $q->whereNull('cancelled_at');
                if ($hasIsCancelled) {
                    $q->where('is_cancelled', false);
                }
            })
            ->latest('id')
            ->first();

        if (!$activeBooklet) {
            return null;
        }

        $isCancelledByLater = Transaction::where($vehicleMatch)
            ->where('transaction_type_id', 5)
            ->where('id', '>', $activeBooklet->id)
            ->where(function ($q) use ($hasIsCancelled) {
                $q->whereNull('cancelled_at');
                if ($hasIsCancelled) {
                    $q->where('is_cancelled', false);
                }
            })
            ->exists();

        return $isCancelledByLater ? null : $activeBooklet;
    }

    public function expiredBookletsReport(Request $request)
    {
        if (!auth()->user()->isAdmin() && auth()->user()->role !== 'archiver') {
            return redirect()->route('dashboard')->with('error', 'دەسەڵاتی بینینی دەفتەرە بەسەرچووەکان تەنها بۆ ئەدمین و ئەرشیفە!');
        }

        $status = $request->get('status', 'expired'); // 'expired', 'expiring_soon', 'all'
        $noticeStatus = $request->get('notice_status', 'all'); // 'all', 'unnotified', 'notified', 'attended', 'unattended'
        $guarantorFilter = $request->get('guarantor_filter', 'all'); // 'all', 'guarantor_only', 'normal_only'
        $search = $request->get('search');
        $year = $request->get('year');
        $yearType = $request->get('year_type', 'end_date');

        // Booklet types: 1: New Issue, 2: Renewal, 3: Name Change, 4: Booklet Replacement, 7: Both
        $bookletTypeIds = [1, 2, 3, 4, 7];

        $baseQuery = Transaction::with(['transactionType', 'trafficDirectorate', 'plateType', 'carMake', 'carColor', 'latestBookletNotice'])
            ->whereIn('transaction_type_id', $bookletTypeIds)
            ->whereNotNull('end_date')
            ->whereNull('cancelled_at')
            ->where(function($q) {
                $q->whereNull('is_cancelled')->orWhere('is_cancelled', false);
            })
            ->whereNoNewerTransaction();

        if ($year) {
            if ($yearType === 'transaction_date') {
                $baseQuery->whereYear('transaction_date', $year);
            } else {
                $baseQuery->whereYear('end_date', $year);
            }
        }

        if ($search) {
            $baseQuery->where(function($q) use ($search) {
                $q->where('plate_number', 'like', "%{$search}%")
                  ->orWhere('barcode', 'like', "%{$search}%")
                  ->orWhere('visitor_name', 'like', "%{$search}%")
                  ->orWhere('phone_number', 'like', "%{$search}%")
                  ->orWhere('chassis_number', 'like', "%{$search}%")
                  ->orWhere('salana_number', 'like', "%{$search}%")
                  ->orWhere('booklet_number', 'like', "%{$search}%");
            });
        }

        $now = now()->startOfDay();
        $soon = now()->addDays(30)->endOfDay();

        // Guarantor vs Normal counts across expired + expiring soon
        $guarantorExpiredCount = (clone $baseQuery)->where('has_guarantor', true)->where('end_date', '<=', $soon)->count();
        $normalExpiredCount = (clone $baseQuery)->where(function($q) {
            $q->whereNull('has_guarantor')->orWhere('has_guarantor', false);
        })->where('end_date', '<=', $soon)->count();

        if ($guarantorFilter === 'guarantor_only') {
            $baseQuery->where('has_guarantor', true);
        } elseif ($guarantorFilter === 'normal_only') {
            $baseQuery->where(function($q) {
                $q->whereNull('has_guarantor')->orWhere('has_guarantor', false);
            });
        }

        $expiredCount = (clone $baseQuery)->where('end_date', '<', $now)->count();
        $expiringSoonCount = (clone $baseQuery)->where('end_date', '>=', $now)->where('end_date', '<=', $soon)->count();
        $totalCount = $expiredCount + $expiringSoonCount;

        // Notice counts across the expired + expiring soon set (end_date <= $soon)
        // Note: For 'notified' and 'attended', do NOT exclude cancelled/renewed booklets because attending creates a cancellation/renewal!
        $noticeBase = (clone $baseQuery)->where('end_date', '<=', $soon);
        $notifiedHistoryBase = Transaction::with(['transactionType', 'trafficDirectorate', 'plateType', 'carMake', 'carColor', 'latestBookletNotice'])
            ->whereIn('transaction_type_id', $bookletTypeIds)
            ->whereNotNull('end_date')
            ->where('end_date', '<=', $soon);
        if ($year) {
            if ($yearType === 'transaction_date') {
                $notifiedHistoryBase->whereYear('transaction_date', $year);
            } else {
                $notifiedHistoryBase->whereYear('end_date', $year);
            }
        }
        if ($search) {
            $notifiedHistoryBase->where(function($q) use ($search) {
                $q->where('plate_number', 'like', "%{$search}%")
                  ->orWhere('barcode', 'like', "%{$search}%")
                  ->orWhere('visitor_name', 'like', "%{$search}%")
                  ->orWhere('phone_number', 'like', "%{$search}%")
                  ->orWhere('chassis_number', 'like', "%{$search}%")
                  ->orWhere('salana_number', 'like', "%{$search}%")
                  ->orWhere('booklet_number', 'like', "%{$search}%");
            });
        }
        if ($guarantorFilter === 'guarantor_only') {
            $notifiedHistoryBase->where('has_guarantor', true);
        } elseif ($guarantorFilter === 'normal_only') {
            $notifiedHistoryBase->where(function($q) {
                $q->whereNull('has_guarantor')->orWhere('has_guarantor', false);
            });
        }

        $unnotifiedCount = (clone $noticeBase)->whereDoesntHave('bookletNotices')->count();
        $notifiedCount = (clone $notifiedHistoryBase)->whereHas('bookletNotices')->count();
        $attendedNoticesCount = (clone $notifiedHistoryBase)->whereHas('bookletNotices', fn($q) => $q->where('status', 'attended')->orWhereNotNull('attended_at'))->count();
        $unattendedNoticesCount = (clone $noticeBase)->whereHas('bookletNotices', fn($q) => $q->where('status', 'sent')->whereNull('attended_at'))->count();
        $noWhatsappCount = (clone $notifiedHistoryBase)->whereHas('bookletNotices', fn($q) => $q->where('status', 'no_whatsapp'))->count();

        // Apply Notice Filter if requested
        if ($noticeStatus === 'unnotified') {
            $query = (clone $baseQuery)->whereDoesntHave('bookletNotices');
        } elseif ($noticeStatus === 'notified') {
            $query = (clone $notifiedHistoryBase)->whereHas('bookletNotices');
        } elseif ($noticeStatus === 'attended') {
            $query = (clone $notifiedHistoryBase)->whereHas('bookletNotices', fn($q) => $q->where('status', 'attended')->orWhereNotNull('attended_at'));
        } elseif ($noticeStatus === 'unattended') {
            $query = (clone $baseQuery)->whereHas('bookletNotices', fn($q) => $q->where('status', 'sent')->whereNull('attended_at'));
        } elseif ($noticeStatus === 'no_whatsapp') {
            $query = (clone $notifiedHistoryBase)->whereHas('bookletNotices', fn($q) => $q->where('status', 'no_whatsapp'));
        } else {
            $query = clone $baseQuery;
        }

        if ($status === 'expiring_soon') {
            $query->where('end_date', '>=', $now)->where('end_date', '<=', $soon);
        } elseif ($status === 'expired') {
            $query->where('end_date', '<', $now);
        } else {
            $query->where('end_date', '<=', $soon);
        }

        $transactions = $query->orderBy('end_date', 'asc')->paginate(15)->withQueryString();

        return view('transactions.expired_booklets', compact(
            'transactions',
            'status',
            'noticeStatus',
            'guarantorFilter',
            'guarantorExpiredCount',
            'normalExpiredCount',
            'expiredCount',
            'expiringSoonCount',
            'totalCount',
            'unnotifiedCount',
            'notifiedCount',
            'attendedNoticesCount',
            'unattendedNoticesCount',
            'noWhatsappCount',
            'search',
            'year',
            'yearType'
        ));
    }

    public function unreturnedTrafficLettersReport(Request $request)
    {
        if (!auth()->user()->isAdmin() && auth()->user()->role !== 'archiver') {
            return redirect()->route('dashboard')->with('error', 'دەسەڵاتی بینینی نووسراوە بێ مرورەکان تەنها بۆ ئەدمین و ئەرشیفە!');
        }

        $search = $request->get('search');
        $directorateId = $request->get('directorate_id');
        $year = $request->get('year');
        $status = $request->get('status', 'unreturned'); // 'unreturned', 'returned', 'all'
        $boxNumber = $request->get('box_number');

        $query = Transaction::with(['trafficDirectorate', 'transactionType', 'carMake', 'carColor', 'plateType'])
            ->where('transaction_type_id', 1)
            ->whereNull('cancelled_at');

        if ($status === 'returned') {
            $query->whereNotNull('no_nusraw_mrur')
                  ->where('no_nusraw_mrur', '!=', '0')
                  ->where('no_nusraw_mrur', '!=', '');
        } elseif ($status === 'all') {
            // No restriction on traffic letter
        } else {
            // Default: unreturned (0, null, or empty)
            $query->where(function($q) {
                $q->whereNull('no_nusraw_mrur')
                  ->orWhere('no_nusraw_mrur', '0')
                  ->orWhere('no_nusraw_mrur', '');
            });
        }

        if ($directorateId) {
            $query->where('traffic_directorate_id', $directorateId);
        }

        if ($year) {
            $query->whereYear('transaction_date', $year);
        }

        if ($boxNumber !== null && $boxNumber !== '') {
            $query->where(function($q) use ($boxNumber) {
                $q->where('NO_boxfile', (int)$boxNumber)
                  ->orWhere('NO_boxfile_puchal', (int)$boxNumber);
            });
        }

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('plate_number', 'like', "%{$search}%")
                  ->orWhere('barcode', 'like', "%{$search}%")
                  ->orWhere('visitor_name', 'like', "%{$search}%")
                  ->orWhere('phone_number', 'like', "%{$search}%")
                  ->orWhere('chassis_number', 'like', "%{$search}%")
                  ->orWhere('no_nusraw_gumrg', 'like', "%{$search}%")
                  ->orWhere('booklet_number', 'like', "%{$search}%")
                  ->orWhere('no_nusraw_mrur', 'like', "%{$search}%")
                  ->orWhere('NO_boxfile', 'like', "%{$search}%")
                  ->orWhere('NO_boxfile_puchal', 'like', "%{$search}%");
            });
        }

        $totalFiltered = (clone $query)->count();
        $transactions = $query->latest('id')->paginate(30)->withQueryString();
        $directorates = TrafficDirectorate::all();

        $unreturnedCount = Transaction::where('transaction_type_id', 1)
            ->whereNull('cancelled_at')
            ->where(function($q) {
                $q->whereNull('no_nusraw_mrur')
                  ->orWhere('no_nusraw_mrur', '0')
                  ->orWhere('no_nusraw_mrur', '');
            })->count();

        $returnedCount = Transaction::where('transaction_type_id', 1)
            ->whereNull('cancelled_at')
            ->whereNotNull('no_nusraw_mrur')
            ->where('no_nusraw_mrur', '!=', '0')
            ->where('no_nusraw_mrur', '!=', '')
            ->count();

        return view('transactions.reports.unreturned_mrur', compact(
            'transactions',
            'totalFiltered',
            'unreturnedCount',
            'returnedCount',
            'directorates',
            'search',
            'directorateId',
            'year',
            'status',
            'boxNumber'
        ));
    }

    public function updateTrafficLetter(Request $request, Transaction $transaction)
    {
        $validated = $request->validate([
            'no_nusraw_mrur' => 'required|string|max:100',
            'date_nusraw_mrur' => 'nullable|date',
            'NO_boxfile' => 'nullable|integer|min:0',
        ]);

        $updateData = [
            'no_nusraw_mrur' => trim($validated['no_nusraw_mrur']),
            'date_nusraw_mrur' => $validated['date_nusraw_mrur'] ?? now()->toDateString(),
        ];

        if ($request->has('NO_boxfile') && $request->NO_boxfile !== null && $request->NO_boxfile !== '') {
            $updateData['NO_boxfile'] = (int)$validated['NO_boxfile'];
        }

        $transaction->update($updateData);

        // Clear dashboard cache
        \Illuminate\Support\Facades\Cache::forget('dashboard_pipeline_metrics_' . today()->toDateString());

        AuditLogger::log(
            'تۆمارکردنی ژمارەی نووسراوی هاتوچۆ',
            Transaction::class,
            $transaction->id,
            "ژمارەی نووسراوی هاتوچۆ بۆ مامەڵەی [{$transaction->barcode}] تۆمارکرا بۆ [{$transaction->no_nusraw_mrur}]" . ($transaction->NO_boxfile ? " (بۆکس: {$transaction->NO_boxfile})" : ""),
            null,
            $updateData
        );

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'ژمارەی نووسراوی هاتوچۆ بە سەرکەوتوویی تۆمارکرا.',
                'no_nusraw_mrur' => $transaction->no_nusraw_mrur,
                'NO_boxfile' => $transaction->NO_boxfile,
            ]);
        }

        return redirect()->back()->with('success', "ژمارەی نووسراوی هاتوچۆ [{$transaction->no_nusraw_mrur}] بۆ مامەڵەی [{$transaction->barcode}] بە سەرکەوتوویی تۆمارکرا.");
    }

    public function cancelledTransactionsReport(Request $request)
    {
        $search = trim((string)$request->get('search', ''));
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');

        $baseQuery = Transaction::withoutCompanionPledges()->where(function ($q) {
            $q->whereNotNull('cancelled_at')
              ->orWhere('is_cancelled', true);
        })->where(function ($q) {
            $q->whereNull('cancellation_code')
              ->orWhere('cancellation_code', '!=', 'ACC-PUCHAL');
        })->where(function ($q) {
            $q->whereNull('cancelled_by')
              ->orWhere('cancelled_by', '!=', 'سیستەمی ئەکسس');
        });

        $totalCancelled = (clone $baseQuery)->count();
        $withReceiptCount = (clone $baseQuery)->whereNotNull('receipt_37a_number')->where('receipt_37a_number', '!=', '')->count();
        $withBookletCount = (clone $baseQuery)->whereNotNull('booklet_number')->where('booklet_number', '!=', '')->count();
        $totalCancelledAmount = (clone $baseQuery)->sum('total_pay');

        $query = Transaction::with(['transactionType:id,name_kurdish'])
            ->withoutCompanionPledges()
            ->where(function ($q) {
                $q->whereNotNull('cancelled_at')
                  ->orWhere('is_cancelled', true);
            })->where(function ($q) {
                $q->whereNull('cancellation_code')
                  ->orWhere('cancellation_code', '!=', 'ACC-PUCHAL');
            })->where(function ($q) {
                $q->whereNull('cancelled_by')
                  ->orWhere('cancelled_by', '!=', 'سیستەمی ئەکسس');
            });

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('barcode', 'like', "%{$search}%")
                  ->orWhere('visitor_name', 'like', "%{$search}%")
                  ->orWhere('plate_number', 'like', "%{$search}%")
                  ->orWhere('receipt_37a_number', 'like', "%{$search}%")
                  ->orWhere('booklet_number', 'like', "%{$search}%")
                  ->orWhere('cancellation_reason', 'like', "%{$search}%")
                  ->orWhere('cancelled_by', 'like', "%{$search}%");
            });
        }

        if (!empty($dateFrom)) {
            $query->whereDate('cancelled_at', '>=', $dateFrom);
        }
        if (!empty($dateTo)) {
            $query->whereDate('cancelled_at', '<=', $dateTo);
        }

        $transactions = $query->orderByDesc('cancelled_at')->orderByDesc('id')->paginate(50)->withQueryString();

        return view('transactions.reports.cancelled_transactions', compact(
            'transactions',
            'totalCancelled',
            'withReceiptCount',
            'withBookletCount',
            'totalCancelledAmount',
            'search',
            'dateFrom',
            'dateTo'
        ));
    }

    private function findDuplicateCustomsLetter(string $letterNumber, ?string $letterDate, int $excludeTxId = 0, string $column = 'no_nusraw_gumrg', ?string $chassis = null, ?string $plate = null): ?Transaction
    {
        $num = trim($letterNumber);
        if ($num === '' || $num === '-') {
            return null;
        }
        $dateCol = ($column === 'no_nusraw_puchal') ? 'date_nusraw_puchal' : 'date_nusraw_gumrg';
        $year = $letterDate ? \Carbon\Carbon::parse($letterDate)->year : now()->year;

        if ($excludeTxId > 0) {
            $currentTx = Transaction::find($excludeTxId);
            if ($currentTx) {
                if ((int)$currentTx->transaction_type_id === 2) {
                    return null;
                }
                $chassis = $chassis ?: $currentTx->chassis_number;
                $plate = $plate ?: $currentTx->plate_number;
            }
        }

        $cleanChassis = $chassis ? strtoupper(preg_replace('/[\s\-\_\/]+/', '', trim($chassis))) : null;
        if ($cleanChassis === '' || $cleanChassis === '-') $cleanChassis = null;
        $cleanPlate = $plate ? strtoupper(preg_replace('/[\s\-\_\/]+/', '', trim($plate))) : null;
        if ($cleanPlate === '' || $cleanPlate === '-') $cleanPlate = null;

        return Transaction::where('id', '!=', $excludeTxId)
            ->where($column, $num)
            ->where(function ($q) use ($dateCol, $year) {
                $q->whereYear($dateCol, $year)
                  ->orWhere(function ($q2) use ($dateCol, $year) {
                      $q2->whereNull($dateCol)->whereYear('created_at', $year);
                  });
            })
            ->whereNull('cancelled_at')
            ->when($cleanChassis || $cleanPlate, function ($q) use ($cleanChassis, $cleanPlate) {
                // ڕێگەدان بە دووبارەبوونەوەی هەمان ژمارە نووسراو بۆ هەمان ئۆتۆمبێل (لە کاتی تازەکردنەوە یان پووچەڵکردنەوە)
                if ($cleanChassis) {
                    $q->where(function ($sub) use ($cleanChassis) {
                        $sub->whereNull('chassis_number')->orWhere('chassis_number', '!=', $cleanChassis);
                    });
                }
                if ($cleanPlate) {
                    $q->where(function ($sub) use ($cleanPlate) {
                        $sub->whereNull('plate_number')->orWhere('plate_number', '!=', $cleanPlate);
                    });
                }
            })
            ->first();
    }

    private function formatDuplicateCustomsLetterMessage(Transaction $dup, string $num, ?string $letterDate): string
    {
        $year = $letterDate ? \Carbon\Carbon::parse($letterDate)->year : now()->year;
        $bookletInfo = $dup->booklet_number ?: ('بێ دەفتەر / بارکۆد: ' . $dup->barcode);
        return "تکایە ئەم ژمارە نووسراوە ({$num}) لە ساڵی ({$year}) دووبارەیە و دراوە بە ژمارە دەفتەری ({$bookletInfo}) — هاووڵاتی: {$dup->visitor_name} (بارکۆد: {$dup->barcode}).";
    }

    public function updateCustomsLetter(Request $request, Transaction $transaction)
    {
        $validated = $request->validate([
            'no_nusraw_puchal' => 'required|string|max:100',
            'date_nusraw_puchal' => 'required|date',
        ], [
            'no_nusraw_puchal.required' => 'تکایە ژمارەی نووسراوی گومرگ بنووسە.',
            'date_nusraw_puchal.required' => 'تکایە بەرواری نووسراوی گومرگ دیاری بکە.',
        ]);

        if ($dup = $this->findDuplicateCustomsLetter($validated['no_nusraw_puchal'], $validated['date_nusraw_puchal'], $transaction->id, 'no_nusraw_puchal')) {
            return redirect()->back()->withInput()->with('error', $this->formatDuplicateCustomsLetterMessage($dup, trim($validated['no_nusraw_puchal']), $validated['date_nusraw_puchal']));
        }
        $transaction->update([
            'no_nusraw_puchal' => trim($validated['no_nusraw_puchal']),
            'date_nusraw_puchal' => $validated['date_nusraw_puchal'],
        ]);

        AuditLogger::log('نوێکردنەوەی نووسراوی گومرگ', Transaction::class, $transaction->id, "ژمارەی نووسراو: {$transaction->no_nusraw_puchal}");

        return redirect()->back()->with('success', 'زانیاری نووسراوی گومرگ بە سەرکەوتوویی تۆمارکرا / نوێکرایەوە.');
    }

    /**
     * Report of citizens who own multiple vehicles with registered booklets (Excluding Cancelled).
     */
    public function citizensMultipleCarsReport(Request $request)
    {
        $user = auth()->user();
        if (!$user->isAdmin() && $user->role !== 'archiver') {
            return redirect()->route('dashboard')->with('error', 'دەسەڵاتی بینینی ئەم ڕاپۆرتە تەنها بۆ ئەدمین و ئەرشیفە!');
        }

        $search = trim($request->get('search', ''));
        $minCars = max(2, (int)$request->get('min_cars', 2));
        $groupBy = in_array($request->get('group_by'), ['both', 'name', 'phone']) ? $request->get('group_by') : 'both';
        $status = $request->get('status', 'all'); // 'all', 'active', 'expired', 'only_active', 'only_expired'
        $sortBy = in_array($request->get('sort'), ['cars_desc', 'active_desc', 'expired_desc', 'booklets_desc', 'name_asc']) ? $request->get('sort') : 'cars_desc';
        $perPage = max(10, min(100, (int)$request->get('per_page', 25)));
        $today = now()->toDateString();

        // 1. First subquery: aggregate by plate_number to get latest status per car (strictly excluding cancellations)
        if ($groupBy === 'name') {
            $plateSub = DB::table('transactions')
                ->select(
                    'visitor_name',
                    'plate_number',
                    DB::raw("MIN(phone_number) as phone_number"),
                    DB::raw("GROUP_CONCAT(DISTINCT phone_number) as all_phones"),
                    DB::raw("MAX(end_date) as max_end_date"),
                    DB::raw("COUNT(id) as plate_booklets")
                )
                ->whereNull('deleted_at')
                ->where(function ($q) {
                    $q->whereNull('is_cancelled')->orWhere('is_cancelled', false);
                })
                ->whereNull('cancelled_at')
                ->where('transaction_type_id', '!=', 5)
                ->whereNotNull('visitor_name')
                ->where('visitor_name', '!=', '')
                ->groupBy('visitor_name', 'plate_number');

            $query = DB::table(DB::raw("({$plateSub->toSql()}) as plates"))
                ->mergeBindings($plateSub)
                ->select(
                    'visitor_name',
                    DB::raw("MIN(phone_number) as phone_number"),
                    DB::raw("GROUP_CONCAT(DISTINCT all_phones) as all_phones"),
                    DB::raw('COUNT(plate_number) as car_count'),
                    DB::raw('SUM(plate_booklets) as total_booklets'),
                    DB::raw("SUM(CASE WHEN max_end_date >= '{$today}' THEN 1 ELSE 0 END) as active_cars"),
                    DB::raw("SUM(CASE WHEN max_end_date < '{$today}' OR max_end_date IS NULL THEN 1 ELSE 0 END) as expired_cars"),
                    DB::raw("GROUP_CONCAT(plate_number) as plates_list")
                )
                ->groupBy('visitor_name');
        } elseif ($groupBy === 'phone') {
            $plateSub = DB::table('transactions')
                ->select(
                    'phone_number',
                    'plate_number',
                    DB::raw("MIN(visitor_name) as visitor_name"),
                    DB::raw("GROUP_CONCAT(DISTINCT visitor_name) as all_names"),
                    DB::raw("MAX(end_date) as max_end_date"),
                    DB::raw("COUNT(id) as plate_booklets")
                )
                ->whereNull('deleted_at')
                ->where(function ($q) {
                    $q->whereNull('is_cancelled')->orWhere('is_cancelled', false);
                })
                ->whereNull('cancelled_at')
                ->where('transaction_type_id', '!=', 5)
                ->whereNotNull('phone_number')
                ->where('phone_number', '!=', '')
                ->where('phone_number', '!=', '0')
                ->groupBy('phone_number', 'plate_number');

            $query = DB::table(DB::raw("({$plateSub->toSql()}) as plates"))
                ->mergeBindings($plateSub)
                ->select(
                    'phone_number',
                    DB::raw("MIN(visitor_name) as visitor_name"),
                    DB::raw("GROUP_CONCAT(DISTINCT all_names) as all_names"),
                    DB::raw('COUNT(plate_number) as car_count'),
                    DB::raw('SUM(plate_booklets) as total_booklets'),
                    DB::raw("SUM(CASE WHEN max_end_date >= '{$today}' THEN 1 ELSE 0 END) as active_cars"),
                    DB::raw("SUM(CASE WHEN max_end_date < '{$today}' OR max_end_date IS NULL THEN 1 ELSE 0 END) as expired_cars"),
                    DB::raw("GROUP_CONCAT(plate_number) as plates_list")
                )
                ->groupBy('phone_number');
        } else {
            // Default: both (visitor_name & phone_number)
            $plateSub = DB::table('transactions')
                ->select(
                    'visitor_name',
                    'phone_number',
                    'plate_number',
                    DB::raw("MAX(end_date) as max_end_date"),
                    DB::raw("COUNT(id) as plate_booklets")
                )
                ->whereNull('deleted_at')
                ->where(function ($q) {
                    $q->whereNull('is_cancelled')->orWhere('is_cancelled', false);
                })
                ->whereNull('cancelled_at')
                ->where('transaction_type_id', '!=', 5)
                ->whereNotNull('visitor_name')
                ->where('visitor_name', '!=', '')
                ->groupBy('visitor_name', 'phone_number', 'plate_number');

            $query = DB::table(DB::raw("({$plateSub->toSql()}) as plates"))
                ->mergeBindings($plateSub)
                ->select(
                    'visitor_name',
                    'phone_number',
                    DB::raw('COUNT(plate_number) as car_count'),
                    DB::raw('SUM(plate_booklets) as total_booklets'),
                    DB::raw("SUM(CASE WHEN max_end_date >= '{$today}' THEN 1 ELSE 0 END) as active_cars"),
                    DB::raw("SUM(CASE WHEN max_end_date < '{$today}' OR max_end_date IS NULL THEN 1 ELSE 0 END) as expired_cars"),
                    DB::raw("GROUP_CONCAT(plate_number) as plates_list")
                )
                ->groupBy('visitor_name', 'phone_number');
        }

        $query->havingRaw('COUNT(plate_number) >= ?', [$minCars]);

        // Status Filtering (active / expired)
        if ($status === 'active') {
            $query->havingRaw("SUM(CASE WHEN max_end_date >= '{$today}' THEN 1 ELSE 0 END) > 0");
        } elseif ($status === 'expired') {
            $query->havingRaw("SUM(CASE WHEN max_end_date < '{$today}' OR max_end_date IS NULL THEN 1 ELSE 0 END) > 0");
        } elseif ($status === 'only_active') {
            $query->havingRaw("SUM(CASE WHEN max_end_date < '{$today}' OR max_end_date IS NULL THEN 1 ELSE 0 END) = 0");
        } elseif ($status === 'only_expired') {
            $query->havingRaw("SUM(CASE WHEN max_end_date >= '{$today}' THEN 1 ELSE 0 END) = 0");
        }

        // Search filtering (searching in non-cancelled transactions)
        if ($search !== '') {
            $matchingCitizens = DB::table('transactions')
                ->whereNull('deleted_at')
                ->where(function ($q) {
                    $q->whereNull('is_cancelled')->orWhere('is_cancelled', false);
                })
                ->whereNull('cancelled_at')
                ->where('transaction_type_id', '!=', 5)
                ->where(function ($q) use ($search) {
                    $q->where('visitor_name', 'like', "%{$search}%")
                      ->orWhere('phone_number', 'like', "%{$search}%")
                      ->orWhere('plate_number', 'like', "%{$search}%")
                      ->orWhere('chassis_number', 'like', "%{$search}%")
                      ->orWhere('booklet_number', 'like', "%{$search}%");
                });

            if ($groupBy === 'phone') {
                $matchedPhones = $matchingCitizens->pluck('phone_number')->filter()->unique()->toArray();
                $query->whereIn('phone_number', $matchedPhones);
            } else {
                $matchedNames = $matchingCitizens->pluck('visitor_name')->filter()->unique()->toArray();
                $query->whereIn('visitor_name', $matchedNames);
            }
        }

        // Sorting
        if ($sortBy === 'active_desc') {
            $query->orderByDesc('active_cars')->orderByDesc('car_count');
        } elseif ($sortBy === 'expired_desc') {
            $query->orderByDesc('expired_cars')->orderByDesc('car_count');
        } elseif ($sortBy === 'booklets_desc') {
            $query->orderByDesc('total_booklets')->orderByDesc('car_count');
        } elseif ($sortBy === 'name_asc') {
            $query->orderBy('visitor_name', 'asc');
        } else {
            $query->orderByDesc('car_count')->orderByDesc('active_cars');
        }

        // KPI aggregates BEFORE pagination
        $subQuery = (clone $query);
        $kpis = DB::table(DB::raw("({$subQuery->toSql()}) as sub"))
            ->mergeBindings($subQuery)
            ->select(
                DB::raw('COUNT(*) as total_citizens'),
                DB::raw('COALESCE(SUM(car_count), 0) as total_cars'),
                DB::raw('COALESCE(SUM(active_cars), 0) as total_active_cars'),
                DB::raw('COALESCE(SUM(expired_cars), 0) as total_expired_cars'),
                DB::raw('COALESCE(SUM(total_booklets), 0) as total_booklets'),
                DB::raw('COALESCE(MAX(car_count), 0) as max_cars')
            )
            ->first();

        $citizens = $query->paginate($perPage)->withQueryString();

        return view('transactions.reports.citizens_multiple_cars', compact(
            'citizens',
            'kpis',
            'search',
            'minCars',
            'groupBy',
            'status',
            'sortBy',
            'perPage'
        ));
    }

    /**
     * API for fetching vehicle and booklet details for a specific citizen (strictly excluding cancelled).
     */
    public function citizenCarsDetailsApi(Request $request)
    {
        if (!auth()->user()->isAdmin() && auth()->user()->role !== 'archiver') {
            return response()->json(['success' => false, 'message' => 'دەسەڵاتی بینینی ئەم زانیارییە تەنها بۆ ئەدمین و ئەرشیفە!'], 403);
        }

        $name = trim($request->get('name', ''));
        $phone = trim($request->get('phone', ''));

        if (!$name && !$phone) {
            return response()->json(['success' => false, 'message' => 'ناوی هاووڵاتی یان ژمارەی مۆبایل پێویستە.'], 422);
        }

        $query = Transaction::with(['carMake', 'carColor', 'plateType', 'transactionType'])
            ->whereNull('deleted_at')
            ->where(function ($q) {
                $q->whereNull('is_cancelled')->orWhere('is_cancelled', false);
            })
            ->whereNull('cancelled_at')
            ->where('transaction_type_id', '!=', 5);

        if ($name && $phone) {
            $query->where('visitor_name', $name)->where('phone_number', $phone);
        } elseif ($name) {
            $query->where('visitor_name', $name);
        } else {
            $query->where('phone_number', $phone);
        }

        $transactions = $query->orderByDesc('end_date')->orderByDesc('id')->get();

        $today = now()->startOfDay();
        $distinctPlates = $transactions->pluck('plate_number')->filter()->unique()->values();

        // Calculate latest status per distinct plate
        $plateStatus = [];
        foreach ($transactions as $t) {
            if (!isset($plateStatus[$t->plate_number])) {
                $isActive = $t->end_date && $t->end_date->gte($today);
                $plateStatus[$t->plate_number] = $isActive ? 'active' : 'expired';
            }
        }

        $activeCarsCount = count(array_filter($plateStatus, fn($s) => $s === 'active'));
        $expiredCarsCount = count(array_filter($plateStatus, fn($s) => $s === 'expired'));

        $seenPlates = [];
        $formatted = $transactions->map(function ($tx) use ($today, &$seenPlates) {
            $isExpired = true;
            if ($tx->end_date && $tx->end_date->gte($today)) {
                $isExpired = false;
            }
            $plateKey = trim((string)($tx->plate_number ?? ''));
            $isRenewed = false;
            if ($plateKey !== '') {
                if (isset($seenPlates[$plateKey])) {
                    $isRenewed = true;
                } else {
                    $seenPlates[$plateKey] = true;
                }
            }
            return [
                'id' => $tx->id,
                'barcode' => $tx->barcode,
                'plate_number' => $tx->plate_number,
                'plate_type' => $tx->plateType->name_kurdish ?? 'تایبەت',
                'car_make' => $tx->carMake->name_kurdish ?? 'نەزانراو',
                'car_color' => $tx->carColor->name_kurdish ?? '-',
                'model_year' => $tx->model_year,
                'chassis_number' => $tx->chassis_number,
                'booklet_number' => $tx->booklet_number,
                'transaction_type' => $tx->transactionType->name_kurdish ?? 'دەرهێنانی دەفتەر',
                'transaction_date' => $tx->transaction_date ? $tx->transaction_date->format('Y-m-d') : null,
                'start_date' => $tx->start_date ? $tx->start_date->format('Y-m-d') : null,
                'end_date' => $tx->end_date ? $tx->end_date->format('Y-m-d') : null,
                'is_cancelled' => false,
                'is_expired' => $isExpired,
                'is_renewed' => $isRenewed,
                'box_number' => $tx->NO_boxfile,
                'show_url' => route('transactions.show', $tx->id),
            ];
        });

        return response()->json([
            'success' => true,
            'visitor_name' => $name ?: ($transactions->first()->visitor_name ?? ''),
            'phone_number' => $phone ?: ($transactions->first()->phone_number ?? ''),
            'distinct_cars_count' => $distinctPlates->count(),
            'active_cars_count' => $activeCarsCount,
            'expired_cars_count' => $expiredCarsCount,
            'total_booklets_count' => $transactions->count(),
            'distinct_plates' => $distinctPlates,
            'transactions' => $formatted,
        ]);
    }

    /**
     * Export multiple-car citizens report to CSV with UTF-8 BOM (excluding cancelled).
     */
    public function exportCitizensMultipleCarsCsv(Request $request)
    {
        $user = auth()->user();
        if (!$user->isAdmin() && $user->role !== 'archiver') {
            return redirect()->route('dashboard')->with('error', 'دەسەڵاتی داگرتنی ئەم ڕاپۆرتەت نییە!');
        }

        $search = trim($request->get('search', ''));
        $minCars = max(2, (int)$request->get('min_cars', 2));
        $groupBy = in_array($request->get('group_by'), ['both', 'name', 'phone']) ? $request->get('group_by') : 'both';
        $status = $request->get('status', 'all');
        $sortBy = in_array($request->get('sort'), ['cars_desc', 'active_desc', 'expired_desc', 'booklets_desc', 'name_asc']) ? $request->get('sort') : 'cars_desc';
        $today = now()->toDateString();

        if ($groupBy === 'name') {
            $plateSub = DB::table('transactions')
                ->select(
                    'visitor_name',
                    'plate_number',
                    DB::raw("MIN(phone_number) as phone_number"),
                    DB::raw("GROUP_CONCAT(DISTINCT phone_number) as all_phones"),
                    DB::raw("MAX(end_date) as max_end_date"),
                    DB::raw("COUNT(id) as plate_booklets")
                )
                ->whereNull('deleted_at')
                ->where(function ($q) {
                    $q->whereNull('is_cancelled')->orWhere('is_cancelled', false);
                })
                ->whereNull('cancelled_at')
                ->where('transaction_type_id', '!=', 5)
                ->whereNotNull('visitor_name')
                ->where('visitor_name', '!=', '')
                ->groupBy('visitor_name', 'plate_number');

            $query = DB::table(DB::raw("({$plateSub->toSql()}) as plates"))
                ->mergeBindings($plateSub)
                ->select(
                    'visitor_name',
                    DB::raw("MIN(phone_number) as phone_number"),
                    DB::raw("GROUP_CONCAT(DISTINCT all_phones) as all_phones"),
                    DB::raw('COUNT(plate_number) as car_count'),
                    DB::raw('SUM(plate_booklets) as total_booklets'),
                    DB::raw("SUM(CASE WHEN max_end_date >= '{$today}' THEN 1 ELSE 0 END) as active_cars"),
                    DB::raw("SUM(CASE WHEN max_end_date < '{$today}' OR max_end_date IS NULL THEN 1 ELSE 0 END) as expired_cars"),
                    DB::raw("GROUP_CONCAT(plate_number) as plates_list")
                )
                ->groupBy('visitor_name');
        } elseif ($groupBy === 'phone') {
            $plateSub = DB::table('transactions')
                ->select(
                    'phone_number',
                    'plate_number',
                    DB::raw("MIN(visitor_name) as visitor_name"),
                    DB::raw("GROUP_CONCAT(DISTINCT visitor_name) as all_names"),
                    DB::raw("MAX(end_date) as max_end_date"),
                    DB::raw("COUNT(id) as plate_booklets")
                )
                ->whereNull('deleted_at')
                ->where(function ($q) {
                    $q->whereNull('is_cancelled')->orWhere('is_cancelled', false);
                })
                ->whereNull('cancelled_at')
                ->where('transaction_type_id', '!=', 5)
                ->whereNotNull('phone_number')
                ->where('phone_number', '!=', '')
                ->where('phone_number', '!=', '0')
                ->groupBy('phone_number', 'plate_number');

            $query = DB::table(DB::raw("({$plateSub->toSql()}) as plates"))
                ->mergeBindings($plateSub)
                ->select(
                    'phone_number',
                    DB::raw("MIN(visitor_name) as visitor_name"),
                    DB::raw("GROUP_CONCAT(DISTINCT all_names) as all_names"),
                    DB::raw('COUNT(plate_number) as car_count'),
                    DB::raw('SUM(plate_booklets) as total_booklets'),
                    DB::raw("SUM(CASE WHEN max_end_date >= '{$today}' THEN 1 ELSE 0 END) as active_cars"),
                    DB::raw("SUM(CASE WHEN max_end_date < '{$today}' OR max_end_date IS NULL THEN 1 ELSE 0 END) as expired_cars"),
                    DB::raw("GROUP_CONCAT(plate_number) as plates_list")
                )
                ->groupBy('phone_number');
        } else {
            $plateSub = DB::table('transactions')
                ->select(
                    'visitor_name',
                    'phone_number',
                    'plate_number',
                    DB::raw("MAX(end_date) as max_end_date"),
                    DB::raw("COUNT(id) as plate_booklets")
                )
                ->whereNull('deleted_at')
                ->where(function ($q) {
                    $q->whereNull('is_cancelled')->orWhere('is_cancelled', false);
                })
                ->whereNull('cancelled_at')
                ->where('transaction_type_id', '!=', 5)
                ->whereNotNull('visitor_name')
                ->where('visitor_name', '!=', '')
                ->groupBy('visitor_name', 'phone_number', 'plate_number');

            $query = DB::table(DB::raw("({$plateSub->toSql()}) as plates"))
                ->mergeBindings($plateSub)
                ->select(
                    'visitor_name',
                    'phone_number',
                    DB::raw('COUNT(plate_number) as car_count'),
                    DB::raw('SUM(plate_booklets) as total_booklets'),
                    DB::raw("SUM(CASE WHEN max_end_date >= '{$today}' THEN 1 ELSE 0 END) as active_cars"),
                    DB::raw("SUM(CASE WHEN max_end_date < '{$today}' OR max_end_date IS NULL THEN 1 ELSE 0 END) as expired_cars"),
                    DB::raw("GROUP_CONCAT(plate_number) as plates_list")
                )
                ->groupBy('visitor_name', 'phone_number');
        }

        $query->havingRaw('COUNT(plate_number) >= ?', [$minCars]);

        if ($status === 'active') {
            $query->havingRaw("SUM(CASE WHEN max_end_date >= '{$today}' THEN 1 ELSE 0 END) > 0");
        } elseif ($status === 'expired') {
            $query->havingRaw("SUM(CASE WHEN max_end_date < '{$today}' OR max_end_date IS NULL THEN 1 ELSE 0 END) > 0");
        } elseif ($status === 'only_active') {
            $query->havingRaw("SUM(CASE WHEN max_end_date < '{$today}' OR max_end_date IS NULL THEN 1 ELSE 0 END) = 0");
        } elseif ($status === 'only_expired') {
            $query->havingRaw("SUM(CASE WHEN max_end_date >= '{$today}' THEN 1 ELSE 0 END) = 0");
        }

        if ($search !== '') {
            $matchingCitizens = DB::table('transactions')
                ->whereNull('deleted_at')
                ->where(function ($q) {
                    $q->whereNull('is_cancelled')->orWhere('is_cancelled', false);
                })
                ->whereNull('cancelled_at')
                ->where('transaction_type_id', '!=', 5)
                ->where(function ($q) use ($search) {
                    $q->where('visitor_name', 'like', "%{$search}%")
                      ->orWhere('phone_number', 'like', "%{$search}%")
                      ->orWhere('plate_number', 'like', "%{$search}%")
                      ->orWhere('chassis_number', 'like', "%{$search}%")
                      ->orWhere('booklet_number', 'like', "%{$search}%");
                });

            if ($groupBy === 'phone') {
                $matchedPhones = $matchingCitizens->pluck('phone_number')->filter()->unique()->toArray();
                $query->whereIn('phone_number', $matchedPhones);
            } else {
                $matchedNames = $matchingCitizens->pluck('visitor_name')->filter()->unique()->toArray();
                $query->whereIn('visitor_name', $matchedNames);
            }
        }

        if ($sortBy === 'active_desc') {
            $query->orderByDesc('active_cars')->orderByDesc('car_count');
        } elseif ($sortBy === 'expired_desc') {
            $query->orderByDesc('expired_cars')->orderByDesc('car_count');
        } elseif ($sortBy === 'booklets_desc') {
            $query->orderByDesc('total_booklets')->orderByDesc('car_count');
        } elseif ($sortBy === 'name_asc') {
            $query->orderBy('visitor_name', 'asc');
        } else {
            $query->orderByDesc('car_count')->orderByDesc('active_cars');
        }

        $rows = $query->get();

        $filename = 'citizens_multiple_cars_active_expired_' . date('Y_m_d_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($rows) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF)); // UTF-8 BOM
            fputcsv($handle, ['ڕاپۆرتی ئەو هاوڵاتیانەی زیاتر لە یەک ئۆتۆمبێلیان هەیە (کارا و بەسەرچوو - بێ پووچەڵکراو)']);
            fputcsv($handle, ['بەرواری دەرهێنان: ' . now()->format('Y-m-d H:i')]);
            fputcsv($handle, ['کۆی هاووڵاتیان: ' . count($rows)]);
            fputcsv($handle, []);
            fputcsv($handle, [
                '#',
                'ناوی هاووڵاتی',
                'ژمارەی مۆبایل',
                'کۆی ئۆتۆمبێلەکان',
                'ئۆتۆمبێلی کارا',
                'ئۆتۆمبێلی بەسەرچوو',
                'کۆی دەفتەرەکان',
                'تابلۆی ئۆتۆمبێلەکان',
            ]);

            $index = 1;
            foreach ($rows as $row) {
                fputcsv($handle, [
                    $index++,
                    $row->visitor_name ?? ($row->all_names ?? ''),
                    $row->phone_number ?? ($row->all_phones ?? ''),
                    $row->car_count,
                    $row->active_cars,
                    $row->expired_cars,
                    $row->total_booklets,
                    $row->plates_list,
                ]);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function store(Request $request)
    {
        if (!auth()->user()->hasPermission('transactions.create')) {
            return redirect()->route('dashboard')->with('error', 'دەسەڵاتی تۆمارکردنی مامەڵەی نوێت نییە بەپێی پێرمشنەکان!');
        }

        // ڕێکخستنی زیرەکانەی ژمارەی تابلۆ: لابردنی هەموو سپەیس و دانانی پێشگری پارێزگاکان (21 بۆ سلێمانی، 22 بۆ هەولێر، 23 بۆ هەڵەبجە، 24 بۆ دهۆک)
        if ($request->filled('plate_number')) {
            $cleanPlate = preg_replace('/[\s\-\_\/]+/', '', trim($request->plate_number));
            $cleanPlate = strtr($cleanPlate, [
                '٠'=>'0', '١'=>'1', '٢'=>'2', '٣'=>'3', '٤'=>'4',
                '٥'=>'5', '٦'=>'6', '٧'=>'7', '٨'=>'8', '٩'=>'9',
                '۰'=>'0', '۱'=>'1', '۲'=>'2', '۳'=>'3', '۴'=>'4',
                '۵'=>'5', '۶'=>'6', '۷'=>'7', '۸'=>'8', '۹'=>'9',
            ]);
            $cleanPlate = strtoupper($cleanPlate);

            $prefixMap = [
                2 => '21', // Sulaimaniyah
                1 => '22', // Erbil
                4 => '23', // Halabja
                3 => '24', // Duhok
            ];
            $dirId = (int)$request->traffic_directorate_id;
            if (isset($prefixMap[$dirId])) {
                if (!preg_match('/^(21|22|23|24)/', $cleanPlate)) {
                    $cleanPlate = $prefixMap[$dirId] . $cleanPlate;
                }
            }
            $request->merge(['plate_number' => $cleanPlate]);
        }

        if ($request->filled('chassis_number')) {
            $cleanChassis = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string)$request->chassis_number));
            $request->merge(['chassis_number' => $cleanChassis]);
        }

        $validated = $request->validate([
            'parent_transaction_id' => 'nullable|exists:transactions,id',
            'transaction_type_id' => 'required|exists:transaction_types,id',
            'traffic_directorate_id' => 'nullable|exists:traffic_directorates,id',
            'director_id' => 'nullable|exists:directors,id',
            'plate_type_id' => 'nullable|exists:plate_types,id',
            'is_bus' => 'nullable|boolean',
            'car_make_id' => 'nullable|exists:car_makes,id',
            'car_color_id' => 'nullable|exists:car_colors,id',
            'visitor_name' => 'required|string|max:255',
            'visitor_name_eng' => 'nullable|string|max:255',
            'second_driver_name' => 'nullable|string|max:255',
            'second_driver_name_eng' => 'nullable|string|max:255',
            'phone_number' => 'nullable|string|max:50',
            'passport_number' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:255',
            'passport_issue_date' => 'nullable|date',
            'passport_issue_place' => 'nullable|string|max:255',
            'plate_number' => 'required|string|max:100',
            'model_year' => 'required|digits:4',
            'chassis_number' => 'required|string|max:17',
            'piston_count' => 'nullable|integer',
            'salana_number' => 'nullable|string|max:100',
            'num_years' => 'nullable|integer|min:1|max:10',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'notes' => 'nullable|string',
            'zedabar' => 'nullable|string',
            'zedabar_eng' => 'nullable|string',
            'kamukurty' => 'nullable|string',
            'kamukurty_eng' => 'nullable|string',
            'bary_gshty' => 'nullable|string',
            'bary_gshty_eng' => 'nullable|string',
            'no_nusraw_gumrg' => 'nullable|string',
            'date_nusraw_gumrg' => 'nullable|date',
            'no_nusraw_puchal' => 'nullable|string',
            'date_nusraw_puchal' => 'nullable|date',
            'NO_boxfile' => 'nullable|integer|min:0',
            'NO_boxfile_puchal' => 'nullable|integer|min:0',
            'is_booklet_lost' => 'nullable|boolean',
            'lost_letter_number' => 'nullable|string|max:100',
            'lost_letter_date' => 'nullable|date',
            'lost_directorate_name' => 'nullable|string|max:255',
            'has_guarantor' => 'nullable|boolean',
            'citizen_country' => 'nullable|string|max:100',
            'guarantor_name' => 'nullable|string|max:255',
            'guarantor_passport_number' => 'nullable|string|max:100',
            'guarantor_passport_issue_date' => 'nullable|date',
            'guarantor_passport_issue_place' => 'nullable|string|max:100',
            'guarantor_address' => 'nullable|string|max:255',
            'guarantor_phone' => 'nullable|string|max:50',
        ], [
            'chassis_number.max' => 'ژمارەی شاسی نابێت لە ١٧ پیت و ژمارە زیاتربێت!',
            'chassis_number.required' => 'تکایە ژمارەی شاسی بنووسە!',
        ]);

        // 1. Prevent duplicate Booklet Issue (دەرهێنانی دەفتەر) ONLY for the same vehicle (same chassis OR same plate + same plate type)
        if ((int)$request->transaction_type_id === 1) {
            $activeBooklet = $this->findActiveBookletForVehicle(
                $request->chassis_number ?? null,
                $request->plate_number ?? null,
                $request->filled('plate_type_id') ? (int) $request->plate_type_id : null
            );

            if ($activeBooklet) {
                $plateTypeName = $activeBooklet->plateType?->clean_kurdish_name ?? '';
                $plateDisplay = $activeBooklet->plate_number . ($plateTypeName ? " ({$plateTypeName})" : '');
                return redirect()->back()
                    ->withInput()
                    ->with('error', "ئەم ئۆتۆمبێلە (شاسی: {$activeBooklet->chassis_number} | تابلۆ: {$plateDisplay}) خاوەنی دەفتەری پێشووی چالاکە بە بارکۆدی [{$activeBooklet->barcode}] کە هێشتا پووچەڵ نەکراوەتەوە! ناتوانیت دووبارە دەرهێنانی نوێی بۆ بکەیت، بەڵام ئەگەر ئۆتۆمبێلێکی ترە (شاسی جیاواز و تابلۆ یان جۆری تابلۆی جیاواز) دەتوانیت دەفتەری نوێی بۆ دەربکەیت.");
            }
        }

        // 1b. ڕێگری لە تۆمارکردنی هەر مامەڵەیەکی تر ئەگەر مامەڵەی پێشوو هەموو ڕێکار و قۆناغەکانی تەواو نەکردبێت
        $incompletePrev = $this->findIncompletePreviousForVehicle(
            $request->input('chassis_number'),
            $request->input('plate_number'),
            $request->input('plate_type_id') ? (int) $request->input('plate_type_id') : null
        );
        if ($incompletePrev) {
            $incType = $incompletePrev->transactionType?->name_kurdish ?? 'مامەڵە';
            $incStage = $incompletePrev->getCurrentStageName();
            return redirect()->back()
                ->withInput()
                ->with('error', "تۆ لە جاری پێشوو هەموو ڕێکارەکانت ئەنجام نەداوە! مامەڵەی پێشوو (بارکۆد: {$incompletePrev->barcode} - {$incType}) هێشتا لە قۆناغی [{$incStage}] ماوە و تەواو نەکراوە.");
        }

        // 1c. ڕێگری یاسایی (لیستی ڕەش) لەلایەن ئەدمینەوە
        $activeLegalBlocks = \App\Models\LegalBlock::findActiveMatches(
            $request->input('chassis_number'),
            $request->input('plate_number'),
            $request->input('visitor_name'),
            $request->input('phone_number'),
            $request->input('passport_number')
        );
        $blockingRecord = $activeLegalBlocks->firstWhere('block_type', 'block');
        if ($blockingRecord) {
            return redirect()->back()
                ->withInput()
                ->with('error', "ڕاگرتنی یاسایی لەسەر ئەم ئۆتۆمبێلە / هاووڵاتییە هەیە لەلایەن ئەدمینەوە! ناتوانرێت مامەڵەی بۆ ئەنجام بدرێت. هۆکار: {$blockingRecord->reason}");
        }

        // 1d. پشکنینی دووبارەنەبوونەوەی ژمارەی نووسراوی گومرگ لە هەمان ساڵدا (تازەکردنەوە لێی بەدەرە)
        if ((int)$request->transaction_type_id !== 2 && $request->filled('no_nusraw_gumrg')) {
            if ($dup = $this->findDuplicateCustomsLetter($request->no_nusraw_gumrg, $request->date_nusraw_gumrg, 0, 'no_nusraw_gumrg')) {
                return redirect()->back()->withInput()->with('error', $this->formatDuplicateCustomsLetterMessage($dup, trim($request->no_nusraw_gumrg), $request->date_nusraw_gumrg));
            }
        }
        if ((int)$request->transaction_type_id === 5 && $request->filled('no_nusraw_puchal')) {
            if ($dup = $this->findDuplicateCustomsLetter($request->no_nusraw_puchal, $request->date_nusraw_puchal, 0, 'no_nusraw_puchal')) {
                return redirect()->back()->withInput()->with('error', $this->formatDuplicateCustomsLetterMessage($dup, trim($request->no_nusraw_puchal), $request->date_nusraw_puchal));
            }
        }

        // 2. Auto-assign designated active Director if not explicitly selected
        if (empty($validated['director_id'])) {
            $activeDirector = Director::getActiveDirector();
            $validated['director_id'] = $activeDirector?->id;
        }

        // 3. Fallback for traffic directorate if not selected
        if (empty($validated['traffic_directorate_id'])) {
            $validated['traffic_directorate_id'] = TrafficDirectorate::where('name_kurdish', 'like', '%سلێمانی%')->value('id') ?? 1;
        }

        $transaction = DB::transaction(function () use ($validated, $request) {
            $barcode = BarcodeService::generateNextBarcode();
            $numYears = (int)($request->input('num_years', 1));
            $isBus = $request->boolean('is_bus') || ($request->input('plate_type_id') == 4);
            $typeId = (int)$request->transaction_type_id;

            $fees = FeeCalculatorService::calculate(
                $typeId,
                $numYears,
                $isBus,
                $request->input('start_date'),
                $request->input('end_date')
            );

            // Clean up fields for Cancellation (5) and Inspection (8) / Pledge (6)
            if (in_array($typeId, [5, 6, 8])) {
                $validated['num_years'] = 0;
                $validated['visitor_name_eng'] = null;
                $validated['second_driver_name'] = null;
                $validated['second_driver_name_eng'] = null;
                $validated['start_date'] = null;
                $validated['end_date'] = null;
                $validated['zedabar'] = null;
                $validated['zedabar_eng'] = null;
                $validated['kamukurty'] = null;
                $validated['kamukurty_eng'] = null;
                $validated['bary_gshty'] = null;
                $validated['bary_gshty_eng'] = null;
            }

            if ($typeId === 5) {
                $validated['passport_number'] = null;
                $validated['passport_issue_date'] = null;
                $validated['passport_issue_place'] = null;
                $validated['address'] = null;
            }

            $transactionData = array_merge($validated, [
                'barcode' => $barcode,
                'is_bus' => $isBus,
                'num_years' => $fees['num_years'],
                'pay_amount_years' => $fees['pay_amount_years'],
                'pay_stamp' => $fees['pay_stamp'],
                'pay_form' => $fees['pay_form'],
                'pay_fine' => $fees['pay_fine'],
                'pay_inspection' => $fees['pay_inspection'],
                'total_pay' => $fees['total_pay'],
                'start_date' => $fees['start_date'],
                'end_date' => $fees['end_date'],
                'transaction_date' => now(),
                'user_input' => auth()->user()?->name ?? 'کارمەند',
                'is_returned' => false,
            ]);

            // Enforce customs letter (no_nusraw_puchal) is ONLY saved for Cancellation (Type 5)
            if ((int)$typeId !== 5) {
                $transactionData['no_nusraw_puchal'] = null;
                $transactionData['date_nusraw_puchal'] = null;
            }

            $tx = Transaction::create($transactionData);

            // Auto-resolve customs letter from previous booklet for Renewal/Replacement/NameChange (2, 3, 4, 7) and Cancellation (5)
            if (in_array($typeId, [2, 3, 4, 7]) && empty($tx->no_nusraw_gumrg)) {
                $resolvedNo = $tx->getResolvedCustomsLetterNumber();
                $resolvedDate = $tx->getResolvedCustomsLetterDate();
                if ($resolvedNo) {
                    $tx->update([
                        'no_nusraw_gumrg' => $resolvedNo,
                        'date_nusraw_gumrg' => $resolvedDate ?? ($tx->start_date ?? now()->toDateString()),
                    ]);
                }
            }
            if ($typeId === 5 && empty($tx->no_nusraw_puchal)) {
                $resolvedNo = $tx->getResolvedCustomsLetterNumber();
                $resolvedDate = $tx->getResolvedCustomsLetterDate();
                if ($resolvedNo) {
                    $tx->update([
                        'no_nusraw_puchal' => $resolvedNo,
                        'date_nusraw_puchal' => $resolvedDate ?? now()->toDateString(),
                    ]);
                }
            }

            AuditLogger::log('دروستکردنی مامەڵەی نوێ', Transaction::class, $tx->id, "بارکۆد: {$barcode} - ناوی هاووڵاتی: {$tx->visitor_name}", null, $transactionData);
            NotificationService::send(null, 'inspector', 'مامەڵەی نوێ دروستکرا', "مامەڵەیەکی نوێ بە بارکۆدی {$barcode} تومارکرا و ئامادەیە بۆ کەشف.", route('transactions.show', $tx->id));

            // Auto-detect attendance from Expired Booklet Notices:
            if ($tx->chassis_number || $tx->plate_number) {
                \App\Models\BookletNotice::where('status', 'sent')
                    ->whereNull('attended_at')
                    ->where(function($q) use ($tx) {
                        if ($tx->chassis_number) {
                            $q->where('chassis_number', $tx->chassis_number);
                        }
                        if ($tx->plate_number) {
                            $q->orWhere('plate_number', $tx->plate_number);
                        }
                    })
                    ->update([
                        'status' => 'attended',
                        'attended_at' => now(),
                        'attended_transaction_id' => $tx->id,
                        'attended_type' => $tx->transactionType?->name_kurdish ?? 'مامەڵەی نوێ',
                    ]);
            }

            // Automatic Dual Creation: If Type 1 (New Booklet Issue / دەرهێنانی دەفتەر), auto-create linked Pledge Form (بەڵێننامە) with master barcode suffix (-1, -2)
            if ((int)$request->transaction_type_id === 1) {
                $pledgeBarcode = $barcode . '-1';
                $pledgeType = TransactionType::where('name_kurdish', 'like', '%بەڵێننامە%')->first();
                $pledgeTypeId = $pledgeType ? $pledgeType->id : 6;
                $pledgeFees = FeeCalculatorService::calculate($pledgeTypeId, 1, false, null, null);

                $pledgeData = [
                    'parent_transaction_id' => $tx->id,
                    'transaction_type_id' => $pledgeTypeId, // بەڵێننامە
                    'is_guarantor_pledge' => false,
                    'has_guarantor' => (bool)$tx->has_guarantor,
                    'citizen_country' => $tx->citizen_country,
                    'guarantor_name' => $tx->guarantor_name,
                    'guarantor_passport_number' => $tx->guarantor_passport_number,
                    'guarantor_passport_issue_date' => $tx->guarantor_passport_issue_date,
                    'guarantor_passport_issue_place' => $tx->guarantor_passport_issue_place,
                    'guarantor_address' => $tx->guarantor_address,
                    'guarantor_phone' => $tx->guarantor_phone,
                    'traffic_directorate_id' => $tx->traffic_directorate_id,
                    'director_id' => $tx->director_id,
                    'plate_type_id' => $tx->plate_type_id,
                    'car_make_id' => $tx->car_make_id,
                    'car_color_id' => $tx->car_color_id,
                    'visitor_name' => $tx->visitor_name,
                    'visitor_name_eng' => $tx->visitor_name_eng,
                    'second_driver_name' => $tx->second_driver_name,
                    'second_driver_name_eng' => $tx->second_driver_name_eng,
                    'phone_number' => $tx->phone_number,
                    'passport_number' => $tx->passport_number,
                    'address' => $tx->address,
                    'passport_issue_date' => $tx->passport_issue_date,
                    'passport_issue_place' => $tx->passport_issue_place,
                    'plate_number' => $tx->plate_number,
                    'model_year' => $tx->model_year,
                    'chassis_number' => $tx->chassis_number,
                    'piston_count' => $tx->piston_count ?? 4,
                    'salana_number' => $tx->salana_number,
                    'barcode' => $pledgeBarcode,
                    'num_years' => 1,
                    'pay_amount_years' => $pledgeFees['pay_amount_years'],
                    'pay_stamp' => $pledgeFees['pay_stamp'],
                    'pay_form' => $pledgeFees['pay_form'],
                    'pay_fine' => $pledgeFees['pay_fine'],
                    'pay_inspection' => $pledgeFees['pay_inspection'],
                    'total_pay' => $pledgeFees['total_pay'],
                    'transaction_date' => now(),
                    'user_input' => auth()->user()?->name ?? 'کارمەند',
                    'is_returned' => false,
                ];

                $pledgeTx = Transaction::create($pledgeData);
                AuditLogger::log('دروستکردنی بەڵێننامەی بەستراوەی ئۆتۆماتیکی', Transaction::class, $pledgeTx->id, "دروستکردنی ئۆتۆماتیکی بۆ دەرهێنانی دەفتەر بە بارکۆدی: {$pledgeBarcode}", null, $pledgeData);
                
                $tx->created_pledge_barcode = $pledgeBarcode;

                // ئەگەر کەفیل هەبێت، بەڵێننامەی دووەم (بەڵێننامەی کەفیل) تەنها ڕەسمی تەسدیقی (٣,٠٠٠) بۆ هەژمار دەکرێت لەسەر هەمان پسوولە (پوول و فۆڕم یەک جارن)
                if ($request->boolean('has_guarantor')) {
                    $guarantorBarcode = $barcode . '-2';
                    $guarantorFees = FeeCalculatorService::calculate($pledgeTypeId, 1, false, null, null, true);
                    $guarantorPledgeData = array_merge($pledgeData, [
                        'barcode' => $guarantorBarcode,
                        'is_guarantor_pledge' => true,
                        'has_guarantor' => true,
                        'pay_amount_years' => $guarantorFees['pay_amount_years'],
                        'pay_stamp' => $guarantorFees['pay_stamp'],
                        'pay_form' => $guarantorFees['pay_form'],
                        'pay_fine' => $guarantorFees['pay_fine'],
                        'pay_inspection' => $guarantorFees['pay_inspection'],
                        'total_pay' => $guarantorFees['total_pay'],
                    ]);
                    $guarantorTx = Transaction::create($guarantorPledgeData);
                    AuditLogger::log('دروستکردنی بەڵێننامەی کەفیل (دووەم بەڵێننامە)', Transaction::class, $guarantorTx->id, "دروستکردنی بەڵێننامەی کەفیل بۆ دەرهێنانی دەفتەر بە بارکۆدی: {$guarantorBarcode}", null, $guarantorPledgeData);
                    $tx->created_guarantor_pledge_barcode = $guarantorBarcode;
                }
            } elseif ((int)$request->transaction_type_id === 2 && $request->boolean('has_guarantor')) {
                // ئەگەر لە کاتی تازەکردنەوەی دەفتەردا کەفیل هەبێت، بەڵێننامەی کەفیل بە شێوەی ئۆتۆماتیکی دروست دەکرێت
                $pledgeType = TransactionType::where('name_kurdish', 'like', '%بەڵێننامە%')->first();
                $pledgeTypeId = $pledgeType ? $pledgeType->id : 6;
                $guarantorBarcode = $barcode . '-2';
                $guarantorFees = FeeCalculatorService::calculate($pledgeTypeId, 1, false, null, null, false);
                $guarantorPledgeData = [
                    'parent_transaction_id' => $tx->id,
                    'transaction_type_id' => $pledgeTypeId,
                    'is_guarantor_pledge' => true,
                    'has_guarantor' => true,
                    'citizen_country' => $tx->citizen_country,
                    'guarantor_name' => $tx->guarantor_name,
                    'guarantor_passport_number' => $tx->guarantor_passport_number,
                    'guarantor_passport_issue_date' => $tx->guarantor_passport_issue_date,
                    'guarantor_passport_issue_place' => $tx->guarantor_passport_issue_place,
                    'guarantor_address' => $tx->guarantor_address,
                    'guarantor_phone' => $tx->guarantor_phone,
                    'traffic_directorate_id' => $tx->traffic_directorate_id,
                    'director_id' => $tx->director_id,
                    'plate_type_id' => $tx->plate_type_id,
                    'car_make_id' => $tx->car_make_id,
                    'car_color_id' => $tx->car_color_id,
                    'visitor_name' => $tx->visitor_name,
                    'visitor_name_eng' => $tx->visitor_name_eng,
                    'second_driver_name' => $tx->second_driver_name,
                    'second_driver_name_eng' => $tx->second_driver_name_eng,
                    'phone_number' => $tx->phone_number,
                    'passport_number' => $tx->passport_number,
                    'address' => $tx->address,
                    'passport_issue_date' => $tx->passport_issue_date,
                    'passport_issue_place' => $tx->passport_issue_place,
                    'plate_number' => $tx->plate_number,
                    'model_year' => $tx->model_year,
                    'chassis_number' => $tx->chassis_number,
                    'piston_count' => $tx->piston_count ?? 4,
                    'salana_number' => $tx->salana_number,
                    'barcode' => $guarantorBarcode,
                    'num_years' => 1,
                    'pay_amount_years' => $guarantorFees['pay_amount_years'],
                    'pay_stamp' => $guarantorFees['pay_stamp'],
                    'pay_form' => $guarantorFees['pay_form'],
                    'pay_fine' => $guarantorFees['pay_fine'],
                    'pay_inspection' => $guarantorFees['pay_inspection'],
                    'total_pay' => $guarantorFees['total_pay'],
                    'transaction_date' => now(),
                    'user_input' => auth()->user()?->name ?? 'کارمەند',
                    'is_returned' => false,
                ];
                $guarantorTx = Transaction::create($guarantorPledgeData);
                AuditLogger::log('دروستکردنی بەڵێننامەی کەفیل بۆ تازەکردنەوە', Transaction::class, $guarantorTx->id, "دروستکردنی بەڵێننامەی کەفیل بۆ تازەکردنەوەی دەفتەر بە بارکۆدی: {$guarantorBarcode}", null, $guarantorPledgeData);
                $tx->created_guarantor_pledge_barcode = $guarantorBarcode;
            }

            return $tx;
        });

        $msg = "مامەڵەکە بە سەرکەوتوویی تۆمارکرا. بارکۆد: {$transaction->barcode}";
        if (isset($transaction->created_pledge_barcode)) {
            $msg .= " | بەڵێننامەی هاووڵاتی: {$transaction->created_pledge_barcode}";
        }
        if (isset($transaction->created_guarantor_pledge_barcode)) {
            $msg .= " | بەڵێننامەی کەفیل: {$transaction->created_guarantor_pledge_barcode}";
        }

        session()->flash('data_entry_completed_prompt_print', true);

        return redirect()->route('transactions.show', $transaction->id)->with('success', $msg);
    }



    public function edit(Transaction $transaction)
    {
        if ($transaction->is_cancelled) {
            return redirect()->route('transactions.show', $transaction->id)
                ->with('error', 'ئەم مامەڵەیە پووچەڵکراوەتەوە و دەستکاریکردنی ڕاگیراوە.');
        }

        $user = auth()->user();
        if (!$transaction->canBeEditedByUser($user)) {
            $stageName = 'دواتر';
            if ($transaction->is_submitted) $stageName = 'سەبمیت و ئەرشیف';
            elseif ($transaction->is_booklet_completed) $stageName = 'چاپکردنی دەفتەر';
            elseif ($transaction->is_paid) $stageName = 'وەسڵ و پارەدان';
            elseif ($transaction->is_audited) $stageName = 'وردبینی';
            elseif ($transaction->is_inspected) $stageName = 'کەشف و تەخمین';

            return redirect()->route('transactions.show', $transaction->id)
                ->with('error', "دەستکاریکردنی ئەم مامەڵەیە لەم قۆناغە قوفڵ بووە چونکە قۆناغی '{$stageName}'ی بۆ ئەنجامدراوە! تەنها ئەدمین یان گەڕاندنەوەی مامەڵە دەتوانێت ڕێگە بە دەستکاری بدات.");
        }

        $directorates = \Illuminate\Support\Facades\Cache::remember('all_traffic_directorates', 3600, fn() => TrafficDirectorate::all());
        $directors = \Illuminate\Support\Facades\Cache::remember('all_directors', 3600, fn() => Director::all());
        $plateTypes = \Illuminate\Support\Facades\Cache::remember('all_plate_types', 3600, fn() => PlateType::all()->unique('clean_kurdish_name')->values());
        $carMakes = \Illuminate\Support\Facades\Cache::remember('all_car_makes', 3600, fn() => CarMake::all());
        $carColors = \Illuminate\Support\Facades\Cache::remember('all_car_colors', 3600, fn() => CarColor::orderBy('id', 'asc')->get());
        $transactionTypes = \Illuminate\Support\Facades\Cache::remember('all_transaction_types', 3600, fn() => TransactionType::all());
        $passportIssuePlaces = \Illuminate\Support\Facades\Cache::remember('all_passport_issue_places_ordered', 3600, fn() => \App\Models\PassportIssuePlace::getOrdered());

        return view('transactions.edit', compact(
            'transaction',
            'directorates',
            'directors',
            'plateTypes',
            'carMakes',
            'carColors',
            'transactionTypes',
            'passportIssuePlaces'
        ));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $user = auth()->user();
        if (!$transaction->canBeEditedByUser($user)) {
            return redirect()->route('transactions.show', $transaction->id)
                ->with('error', 'دەستکاریکردنی ئەم مامەڵەیە لەم قۆناغەدا قوفڵ کراوە چونکە قۆناغی دوای خۆی بۆ ئەنجامدراوە.');
        }

        // ڕێکخستنی زیرەکانەی ژمارەی تابلۆ: لابردنی هەموو سپەیس و دانانی پێشگری پارێزگاکان (21 بۆ سلێمانی، 22 بۆ هەولێر، 23 بۆ هەڵەبجە، 24 بۆ دهۆک)
        if ($request->filled('plate_number')) {
            $cleanPlate = preg_replace('/[\s\-\_\/]+/', '', trim($request->plate_number));
            $cleanPlate = strtr($cleanPlate, [
                '٠'=>'0', '١'=>'1', '٢'=>'2', '٣'=>'3', '٤'=>'4',
                '٥'=>'5', '٦'=>'6', '٧'=>'7', '٨'=>'8', '٩'=>'9',
                '۰'=>'0', '۱'=>'1', '۲'=>'2', '۳'=>'3', '۴'=>'4',
                '۵'=>'5', '۶'=>'6', '۷'=>'7', '۸'=>'8', '۹'=>'9',
            ]);
            $cleanPlate = strtoupper($cleanPlate);

            $prefixMap = [
                2 => '21', // Sulaimaniyah
                1 => '22', // Erbil
                4 => '23', // Halabja
                3 => '24', // Duhok
            ];
            $dirId = (int)$request->traffic_directorate_id;
            if (isset($prefixMap[$dirId])) {
                if (!preg_match('/^(21|22|23|24)/', $cleanPlate)) {
                    $cleanPlate = $prefixMap[$dirId] . $cleanPlate;
                }
            }
            $request->merge(['plate_number' => $cleanPlate]);
        }

        $validated = $request->validate([
            'transaction_type_id' => 'required|exists:transaction_types,id',
            'traffic_directorate_id' => 'nullable|exists:traffic_directorates,id',
            'director_id' => 'nullable|exists:directors,id',
            'plate_type_id' => 'nullable|exists:plate_types,id',
            'is_bus' => 'nullable|boolean',
            'car_make_id' => 'nullable|exists:car_makes,id',
            'car_color_id' => 'nullable|exists:car_colors,id',
            'visitor_name' => 'required|string|max:255',
            'visitor_name_eng' => 'nullable|string|max:255',
            'second_driver_name' => 'nullable|string|max:255',
            'second_driver_name_eng' => 'nullable|string|max:255',
            'phone_number' => 'nullable|string|max:50',
            'passport_number' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:255',
            'passport_issue_date' => 'nullable|date',
            'passport_issue_place' => 'nullable|string|max:255',
            'plate_number' => 'required|string|max:100',
            'model_year' => 'required|digits:4',
            'chassis_number' => 'required|string|max:100',
            'piston_count' => 'nullable|integer',
            'salana_number' => 'nullable|string|max:100',
            'num_years' => 'nullable|integer|min:1|max:10',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'notes' => 'nullable|string',
            'zedabar' => 'nullable|string',
            'zedabar_eng' => 'nullable|string',
            'kamukurty' => 'nullable|string',
            'kamukurty_eng' => 'nullable|string',
            'bary_gshty' => 'nullable|string',
            'bary_gshty_eng' => 'nullable|string',
            'no_nusraw_gumrg' => 'nullable|string',
            'date_nusraw_gumrg' => 'nullable|date',
            'no_nusraw_puchal' => 'nullable|string',
            'date_nusraw_puchal' => 'nullable|date',
            'NO_boxfile' => 'nullable|integer|min:0',
            'NO_boxfile_puchal' => 'nullable|integer|min:0',
            'is_booklet_lost' => 'nullable|boolean',
            'lost_letter_number' => 'nullable|string|max:100',
            'lost_letter_date' => 'nullable|date',
            'lost_directorate_name' => 'nullable|string|max:255',
            'has_guarantor' => 'nullable|boolean',
            'citizen_country' => 'nullable|string|max:100',
            'guarantor_name' => 'nullable|string|max:255',
            'guarantor_passport_number' => 'nullable|string|max:100',
            'guarantor_passport_issue_date' => 'nullable|date',
            'guarantor_passport_issue_place' => 'nullable|string|max:100',
            'guarantor_address' => 'nullable|string|max:255',
            'guarantor_phone' => 'nullable|string|max:50',
        ]);

        $isLockedFinancial = ($transaction->is_audited || $transaction->is_paid || $transaction->is_booklet_completed || $transaction->is_submitted);

        $numYears = $isLockedFinancial ? (int)$transaction->num_years : (int)($request->input('num_years', 1));
        $isBus = $request->boolean('is_bus') || ($request->input('plate_type_id') == 4);
        $typeId = $isLockedFinancial ? (int)$transaction->transaction_type_id : (int)$request->transaction_type_id;

        if ($isLockedFinancial) {
            $validated['transaction_type_id'] = $transaction->transaction_type_id;
            $fees = [
                'num_years' => $transaction->num_years,
                'pay_amount_years' => $transaction->pay_amount_years,
                'pay_stamp' => $transaction->pay_stamp,
                'pay_form' => $transaction->pay_form,
                'pay_fine' => $transaction->pay_fine,
                'pay_inspection' => $transaction->pay_inspection,
                'total_pay' => $transaction->total_pay,
                'start_date' => $transaction->start_date?->format('Y-m-d'),
                'end_date' => $transaction->end_date?->format('Y-m-d'),
            ];
        } else {
            $fees = FeeCalculatorService::calculate(
                $typeId,
                $numYears,
                $isBus,
                $request->input('start_date'),
                $request->input('end_date')
            );
        }

        // Clean up fields for Cancellation (5) and Inspection (8) / Pledge (6)
        if (in_array($typeId, [5, 6, 8])) {
            $validated['num_years'] = 0;
            $validated['visitor_name_eng'] = null;
            $validated['second_driver_name'] = null;
            $validated['second_driver_name_eng'] = null;
            $validated['start_date'] = null;
            $validated['end_date'] = null;
            $validated['zedabar'] = null;
            $validated['zedabar_eng'] = null;
            $validated['kamukurty'] = null;
            $validated['kamukurty_eng'] = null;
            $validated['bary_gshty'] = null;
            $validated['bary_gshty_eng'] = null;
        }

        if ($typeId === 5) {
            $validated['passport_number'] = null;
            $validated['passport_issue_date'] = null;
            $validated['passport_issue_place'] = null;
            $validated['address'] = null;
        }

        // Preserve archive fields if omitted by data entry
        if (!$request->has('no_nusraw_puchal')) {
            unset($validated['no_nusraw_puchal']);
        }
        if (!$request->has('date_nusraw_puchal')) {
            unset($validated['date_nusraw_puchal']);
        }
        if (!$request->has('no_nusraw_gumrg')) {
            unset($validated['no_nusraw_gumrg']);
        }
        if (!$request->has('date_nusraw_gumrg')) {
            unset($validated['date_nusraw_gumrg']);
        }
        if (!$request->has('NO_boxfile')) {
            unset($validated['NO_boxfile']);
        }
        if (!$request->has('NO_boxfile_puchal')) {
            unset($validated['NO_boxfile_puchal']);
        }

        $keepInspection = ($transaction->returned_from_stage === 'audit' && $transaction->is_inspected);

        // Enforce customs letter (no_nusraw_puchal) is ONLY saved for Cancellation (Type 5)
        if ((int)$transaction->transaction_type_id !== 5) {
            $validated['no_nusraw_puchal'] = null;
            $validated['date_nusraw_puchal'] = null;
        }

        if ((int)$transaction->transaction_type_id !== 2 && $request->filled('no_nusraw_gumrg')) {
            if ($dup = $this->findDuplicateCustomsLetter($request->no_nusraw_gumrg, $request->date_nusraw_gumrg ?? $transaction->date_nusraw_gumrg?->format('Y-m-d'), $transaction->id, 'no_nusraw_gumrg')) {
                return redirect()->back()->withInput()->with('error', $this->formatDuplicateCustomsLetterMessage($dup, trim($request->no_nusraw_gumrg), $request->date_nusraw_gumrg ?? $transaction->date_nusraw_gumrg?->format('Y-m-d')));
            }
        }
        if ((int)$transaction->transaction_type_id === 5 && $request->filled('no_nusraw_puchal')) {
            if ($dup = $this->findDuplicateCustomsLetter($request->no_nusraw_puchal, $request->date_nusraw_puchal ?? $transaction->date_nusraw_puchal?->format('Y-m-d'), $transaction->id, 'no_nusraw_puchal')) {
                return redirect()->back()->withInput()->with('error', $this->formatDuplicateCustomsLetterMessage($dup, trim($request->no_nusraw_puchal), $request->date_nusraw_puchal ?? $transaction->date_nusraw_puchal?->format('Y-m-d')));
            }
        }

        $transaction->update(array_merge($validated, [
            'is_bus' => $isBus,
            'num_years' => $fees['num_years'],
            'pay_amount_years' => $fees['pay_amount_years'],
            'pay_stamp' => $fees['pay_stamp'],
            'pay_form' => $fees['pay_form'],
            'pay_fine' => $fees['pay_fine'],
            'pay_inspection' => $fees['pay_inspection'],
            'total_pay' => $fees['total_pay'],
            'start_date' => $fees['start_date'],
            'end_date' => $fees['end_date'],
            'user_edit_input' => auth()->user()?->name ?? 'کارمەند',
            'user_edit_date' => now(),
            'is_returned' => false,
            'return_reason' => null,
            'returned_from_stage' => null,
            'is_inspected' => $isLockedFinancial ? (bool)$transaction->is_inspected : ($keepInspection ? true : false),
            'is_audited' => $isLockedFinancial ? (bool)$transaction->is_audited : false,
        ]));

        // Auto-sync shared citizen, vehicle, and guarantor details with ALL companion pledges/booklets
        $companions = $transaction->getLinkedCompanions();
        foreach ($companions as $linkedPledge) {
            $sharedFields = [
                'traffic_directorate_id' => $transaction->traffic_directorate_id,
                'director_id'            => $transaction->director_id,
                'plate_type_id'          => $transaction->plate_type_id,
                'is_bus'                 => $transaction->is_bus,
                'car_make_id'            => $transaction->car_make_id,
                'car_color_id'           => $transaction->car_color_id,
                'visitor_name'           => $transaction->visitor_name,
                'visitor_name_eng'       => $transaction->visitor_name_eng,
                'second_driver_name'     => $transaction->second_driver_name,
                'second_driver_name_eng' => $transaction->second_driver_name_eng,
                'phone_number'           => $transaction->phone_number,
                'passport_number'        => $transaction->passport_number,
                'address'                => $transaction->address,
                'citizen_country'        => $transaction->citizen_country,
                'has_guarantor'          => (bool)$transaction->has_guarantor,
                'guarantor_name'         => $transaction->guarantor_name,
                'guarantor_passport_number' => $transaction->guarantor_passport_number,
                'guarantor_passport_issue_date' => $transaction->guarantor_passport_issue_date,
                'guarantor_passport_issue_place' => $transaction->guarantor_passport_issue_place,
                'guarantor_address'      => $transaction->guarantor_address,
                'guarantor_phone'        => $transaction->guarantor_phone,
                'passport_issue_date'    => $transaction->passport_issue_date,
                'passport_issue_place'   => $transaction->passport_issue_place,
                'plate_number'           => $transaction->plate_number,
                'model_year'             => $transaction->model_year,
                'chassis_number'         => $transaction->chassis_number,
                'piston_count'           => $transaction->piston_count,
                'salana_number'          => $transaction->salana_number,
                'user_edit_input'        => auth()->user()?->name ?? 'کارمەند',
                'user_edit_date'         => now(),
                'is_returned'            => false,
                'return_reason'          => null,
                'returned_from_stage'    => null,
                'is_inspected'           => $isLockedFinancial ? (bool)$linkedPledge->is_inspected : (($keepInspection && $linkedPledge->is_inspected) ? true : false),
                'is_audited'             => $isLockedFinancial ? (bool)$linkedPledge->is_audited : false,
            ];
            $linkedPledge->update($sharedFields);
            AuditLogger::log('هاوکاتکردنی ئۆتۆماتیکی زانیاری بەڵێننامەی بەستراو', Transaction::class, $linkedPledge->id, "هاوکاتکرا لەگەڵ دەرهێنانی دەفتەر بە بارکۆدی: {$transaction->barcode}", null, $sharedFields);
        }

        // If Type 1 or Type 2 booklet newly enabled has_guarantor during edit and doesn't have a guarantor pledge yet, create it
        if (in_array((int)$transaction->transaction_type_id, [1, 2]) && $request->boolean('has_guarantor') && !$transaction->getLinkedGuarantorPledge()) {
            $pledgeType = TransactionType::where('name_kurdish', 'like', '%بەڵێننامە%')->first();
            $pledgeTypeId = $pledgeType ? $pledgeType->id : 6;
            $hasExistingPrimaryPledge = (bool)$transaction->getLinkedPledgeOrParent();
            $pledgeFees = FeeCalculatorService::calculate($pledgeTypeId, 1, false, null, null, $hasExistingPrimaryPledge);
            $candidateBarcode = $transaction->barcode . '-2';
            $guarantorBarcode = Transaction::where('barcode', $candidateBarcode)->exists()
                ? BarcodeService::generateNextBarcode()
                : $candidateBarcode;
            $guarantorPledge = Transaction::create([
                'parent_transaction_id' => $transaction->id,
                'transaction_type_id' => $pledgeTypeId,
                'is_guarantor_pledge' => true,
                'has_guarantor' => true,
                'citizen_country' => $transaction->citizen_country,
                'guarantor_name' => $transaction->guarantor_name,
                'guarantor_passport_number' => $transaction->guarantor_passport_number,
                'guarantor_passport_issue_date' => $transaction->guarantor_passport_issue_date,
                'guarantor_passport_issue_place' => $transaction->guarantor_passport_issue_place,
                'guarantor_address' => $transaction->guarantor_address,
                'guarantor_phone' => $transaction->guarantor_phone,
                'traffic_directorate_id' => $transaction->traffic_directorate_id,
                'director_id' => $transaction->director_id,
                'plate_type_id' => $transaction->plate_type_id,
                'car_make_id' => $transaction->car_make_id,
                'car_color_id' => $transaction->car_color_id,
                'visitor_name' => $transaction->visitor_name,
                'visitor_name_eng' => $transaction->visitor_name_eng,
                'second_driver_name' => $transaction->second_driver_name,
                'second_driver_name_eng' => $transaction->second_driver_name_eng,
                'phone_number' => $transaction->phone_number,
                'passport_number' => $transaction->passport_number,
                'address' => $transaction->address,
                'passport_issue_date' => $transaction->passport_issue_date,
                'passport_issue_place' => $transaction->passport_issue_place,
                'plate_number' => $transaction->plate_number,
                'model_year' => $transaction->model_year,
                'chassis_number' => $transaction->chassis_number,
                'piston_count' => $transaction->piston_count ?? 4,
                'salana_number' => $transaction->salana_number,
                'barcode' => $guarantorBarcode,
                'num_years' => 1,
                'pay_amount_years' => $pledgeFees['pay_amount_years'],
                'pay_stamp' => $pledgeFees['pay_stamp'],
                'pay_form' => $pledgeFees['pay_form'],
                'pay_fine' => $pledgeFees['pay_fine'],
                'pay_inspection' => $pledgeFees['pay_inspection'],
                'total_pay' => $pledgeFees['total_pay'],
                'transaction_date' => now(),
                'user_input' => auth()->user()?->name ?? 'کارمەند',
                'is_returned' => false,
            ]);
            AuditLogger::log('دروستکردنی بەڵێننامەی کەفیل لە کاتی دەستکاریکردندا', Transaction::class, $guarantorPledge->id, "بارکۆد: {$guarantorBarcode}");
        }

        $linkedPledge = $companions->first();

        AuditLogger::log('دەستکاریکردنی زانیاری مامەڵە', Transaction::class, $transaction->id, "بارکۆد: {$transaction->barcode}");

        // Clear return notifications when fixed (خاڵی ۲)
        NotificationService::clearReturnNotificationsForTransaction($transaction->id, $linkedPledge?->id);

        session()->flash('data_entry_completed_prompt_print', true);

        $successMsg = 'زانیاری مامەڵەکە بە سەرکەوتوویی دەستکاری کرا و ڕاستکرایەوە.';
        if ($linkedPledge) {
            $successMsg .= ' (هەروەها زانیارییەکانی بەڵێننامەی بەستراویش بە خۆکاری هاوکات و نوێکرانەوە).';
        }

        return redirect()->route('transactions.show', $transaction->id)
            ->with('success', $successMsg);
    }

    public function updateLostBooklet(Request $request, Transaction $transaction)
    {
        $validated = $request->validate([
            'is_booklet_lost' => 'required|boolean',
            'lost_letter_number' => 'nullable|string|max:100',
            'lost_letter_date' => 'nullable|date',
            'lost_directorate_name' => 'nullable|string|max:255',
        ]);

        if (empty($validated['lost_directorate_name'])) {
            $validated['lost_directorate_name'] = 'بەڕێوەبەرایەتی ونبووەکان';
        }

        $transaction->update($validated);
        AuditLogger::log('نوێکردنەوەی دۆخی ونبوونی دەفتەر', Transaction::class, $transaction->id, "ژمارەی نووسراو: {$transaction->lost_letter_number}");

        return redirect()->back()->with('success', 'زانیاری ونبوونی دەفتەر و نووسراوی ونبووەکان بە سەرکەوتوویی نوێکرایەوە.');
    }

    public function returnTransaction(Request $request, Transaction $transaction)
    {
        if (!auth()->user()->isAdmin() && !auth()->user()->hasPermission('transactions.return') && !auth()->user()->hasPermission('transactions.inspect') && !auth()->user()->hasPermission('transactions.audit')) {
            return redirect()->back()->with('error', 'دەسەڵاتی گەڕاندنەوەی مامەڵەت نییە بەپێی پێرمشنەکان!');
        }

        $validated = $request->validate([
            'return_reason' => 'required|string|max:1000',
            'return_stage' => 'nullable|string|in:inspection,audit',
        ], [
            'return_reason.required' => 'تکایە هۆکاری گەڕاندنەوەکە بە ڕوونی بنووسە.'
        ]);

        // پشکنین: ئایا گەڕانەوەکە لە ستێپی وردبینییە یان تەخمین؟
        $stage = $request->input('return_stage');
        if (empty($stage)) {
            $stage = $transaction->is_inspected ? 'audit' : 'inspection';
        }

        if ($stage === 'audit') {
            // ئەگەر گەڕانەوەی هەڵەکە لە ستێپی وردبینی بوو: با بەس قۆناغی وردبینی هەڵوەشێتەوە و تەخمین وەک خۆی پارێزراو بێت
            $updateData = [
                'is_returned' => true,
                'returned_from_stage' => 'audit',
                'return_reason' => $validated['return_reason'],
                'returned_by_user_id' => auth()->id(),
                'is_audited' => false,
                'audited_by' => null,
                'audited_at' => null,
                // is_inspected stays true
            ];
            $stageKurdish = 'وردبینی';
            $warningMsg = "مامەڵەکە بەهۆی هەڵەوە لە قۆناغی وردبینی گەڕێندرایەوە بۆ داتائەنتەری. تەنها قۆناغی وردبینی هەڵوەشێنرایەوە و تەخمین وەک خۆی بە پەسەندکراوی ماوەتەوە.";
        } else {
            // ئەگەر گەڕانەوەی هەڵەکە لە ستێپی تەخمین بوو: تەنها قۆناغی تەخمین هەڵدەوەشێتەوە
            $updateData = [
                'is_returned' => true,
                'returned_from_stage' => 'inspection',
                'return_reason' => $validated['return_reason'],
                'returned_by_user_id' => auth()->id(),
                'is_inspected' => false,
                'inspected_by' => null,
                'inspected_at' => null,
                'is_audited' => false,
                'audited_by' => null,
                'audited_at' => null,
            ];
            $stageKurdish = 'تەخمین';
            $warningMsg = "مامەڵەکە بەهۆی هەڵەوە لە قۆناغی تەخمین گەڕێندرایەوە بۆ داتائەنتەری. قۆناغی تەخمین هەڵوەشێنرایەوە و دوای چاککردنی هەڵەکە دووبارە دەبێت تەخمین بۆ بکرێتەوە.";
        }

        $transaction->update($updateData);

        // Auto-return ALL companion pledges/booklets so all move together
        foreach ($transaction->getLinkedCompanions() as $linked) {
            $linkedUpdateData = $updateData;
            if ($stage === 'audit') {
                unset($linkedUpdateData['is_inspected'], $linkedUpdateData['inspected_by'], $linkedUpdateData['inspected_at']);
            }
            $linked->update($linkedUpdateData);
            AuditLogger::log('گەڕاندنەوەی مامەڵەی بەستراو', Transaction::class, $linked->id, "گەڕێنرایەوە لە قۆناغی {$stageKurdish} بەهۆی: {$validated['return_reason']}");
        }

        AuditLogger::log('گەڕاندنەوەی مامەڵە بۆ چاککردنەوە', Transaction::class, $transaction->id, "گەڕێنرایەوە لە قۆناغی {$stageKurdish} بەهۆی: {$validated['return_reason']}");

        NotificationService::send(
            $transaction->created_by,
            'data_entry',
            'ئاگاداری: مامەڵە گەڕێنراوەتەوە',
            "مامەڵەی ({$transaction->visitor_name}) بە بارکۆدی {$transaction->barcode} لە قۆناغی {$stageKurdish} بەهۆی هەڵەوە گەڕێنراوەتەوە. هۆکار: {$validated['return_reason']}",
            route('transactions.show', $transaction->id)
        );

        return redirect()->route('transactions.show', $transaction->id)
            ->with('warning', $warningMsg);
    }

    public function show(Transaction $transaction)
    {
        $transaction->load([
            'transactionType',
            'trafficDirectorate',
            'director',
            'plateType',
            'carMake',
            'carColor',
            'relatedTransactions.transactionType'
        ]);
        $activityLogs = collect();
        if (auth()->check() && (auth()->user()->isAdmin() || auth()->user()->hasPermission('logs.view'))) {
            $activityLogs = \App\Models\ActivityLog::where(function ($q) use ($transaction) {
                    $q->where(function ($sub) use ($transaction) {
                        $sub->where('model_type', Transaction::class)
                            ->where('model_id', $transaction->id);
                    });
                    if (!empty($transaction->barcode)) {
                        $q->orWhere('details', 'like', '%' . $transaction->barcode . '%');
                    }
                })
                ->orderBy('created_at', 'asc')
                ->take(100)
                ->get();
        }

        return view('transactions.show', compact('transaction', 'activityLogs'));
    }

    public function scanBarcode(Request $request)
    {
        $term = trim($request->barcode);
        if (empty($term)) {
            return redirect()->back();
        }

        // 1. Direct barcode match
        $transaction = Transaction::where('barcode', $term)->first();

        // 2. Direct exact match by plate, phone, chassis, booklet, receipt
        if (!$transaction) {
            $matches = Transaction::where('plate_number', $term)
                ->orWhere('phone_number', $term)
                ->orWhere('chassis_number', $term)
                ->orWhere('booklet_number', $term)
                ->orWhere('receipt_37a_number', $term)
                ->latest()
                ->get();

            if ($matches->count() === 1) {
                return redirect()->route('transactions.show', $matches->first()->id);
            } elseif ($matches->count() > 1) {
                if (auth()->check() && (auth()->user()->isAdmin() || auth()->user()->role === 'archiver')) {
                    return redirect()->route('transactions.index', ['search' => $term]);
                }
                return redirect()->route('transactions.show', $matches->first()->id);
            }
        }

        // 3. Fallback partial search into transactions index
        if (!$transaction) {
            $partialMatches = Transaction::where('visitor_name', 'like', "%{$term}%")
                ->orWhere('plate_number', 'like', "%{$term}%")
                ->orWhere('phone_number', 'like', "%{$term}%")
                ->latest()
                ->get();

            if ($partialMatches->count() > 0) {
                if (auth()->check() && (auth()->user()->isAdmin() || auth()->user()->role === 'archiver')) {
                    return redirect()->route('transactions.index', ['search' => $term]);
                }
                return redirect()->route('transactions.show', $partialMatches->first()->id);
            }

            return redirect()->back()->with('error', "هیچ مامەڵەیەک نەدۆزرایەوە بە گەڕانی: {$term}");
        }

        // Check Role-specific workflow guards (allow access if user has permission for this transaction)
        if (auth()->check()) {
            $user = auth()->user();

            if (!$user->isAdmin()) {
                $canAccessType = false;
                $typeId = (int)$transaction->transaction_type_id;

                if ($typeId === 5 && ($user->hasPermission('prints.cancellation') || $user->hasPermission('transactions.cancel'))) {
                    $canAccessType = true;
                } elseif ($typeId === 6 && $user->hasPermission('prints.pledge')) {
                    $canAccessType = true;
                } elseif ($typeId === 8 && ($user->hasPermission('prints.inspection_letter') || $user->hasPermission('transactions.inspect'))) {
                    $canAccessType = true;
                } elseif (in_array($typeId, [1, 2, 3, 4, 7]) && ($user->hasPermission('prints.booklet') || $user->hasPermission('transactions.complete_booklet'))) {
                    $canAccessType = true;
                }

                // Booklet Desk Guard: Block Pledge (6), Cancellation (5), and Inspection (8) ONLY IF user lacks permission
                if ($user->role === 'booklet' && in_array($typeId, [5, 6, 8]) && !$canAccessType) {
                    $typeName = $transaction->transactionType->name_kurdish ?? 'دیاری نەکراو';
                    return redirect()->route('dashboard')->with('error', "لێرە کاری دەفتەری نییە! ئەم مامەڵەیە جۆری [{$typeName}]ـە.");
                }

                // Legal Officer Guard: Only Booklet Issue (1) is allowed in legal pledge desk UNLESS user has other permissions
                if ($user->isLegal() && $typeId !== 1 && !$canAccessType) {
                    $typeName = $transaction->transactionType->name_kurdish ?? 'دیاری نەکراو';
                    return redirect()->route('dashboard')->with('error', "کاری تۆ لێرە ئەنجام نادرێت! بەشی یاسایی تەنها تایبەتە بە مامەڵەی دەرهێنانی دەفتەر (بەڵێننامەی یاسایی). جۆری ئەم مامەڵەیە: [{$typeName}]ـە.");
                }
            }
        }

        return redirect()->route('transactions.show', $transaction->id);
    }

    public function inspect(Transaction $transaction)
    {
        if (!auth()->user()->isAdmin() && !auth()->user()->hasPermission('transactions.inspect')) {
            return redirect()->back()->with('error', 'تەنها کارمەندی کەشف و تەخمین (Inspector) دەتوانێت تێپەڕاندنی قۆناغی تەخمین ئەنجام بدات!');
        }
        $transaction->update([
            'is_inspected' => true,
            'inspected_by' => auth()->user()?->name ?? 'ئەندازیاری کەشف',
            'inspected_at' => now(),
            'is_returned' => false,
            'return_reason' => null,
        ]);

        // Auto-inspect ALL companion pledges/booklets to keep workflow in sync
        $companions = $transaction->getLinkedCompanions();
        foreach ($companions as $linked) {
            $linked->update([
                'is_inspected' => true,
                'inspected_by' => auth()->user()?->name ?? 'ئەندازیاری کەشف',
                'inspected_at' => now(),
                'is_returned' => false,
                'return_reason' => null,
            ]);
            AuditLogger::log('ئەنجامدانی کەشف بۆ مامەڵەی بەستراو', Transaction::class, $linked->id, "کەشف پەسەندکرا بۆ مامەڵەی بەستراوی: {$linked->barcode}");
            NotificationService::clearReturnNotificationsForTransaction($transaction->id, $linked->id);
        }
        if ($companions->isEmpty()) {
            NotificationService::clearReturnNotificationsForTransaction($transaction->id, null);
        }

        AuditLogger::log('ئەنجامدانی کەشف و تەخمین', Transaction::class, $transaction->id, "تەخمین پەسەندکرا بۆ بارکۆد: {$transaction->barcode}");

        NotificationService::send(
            null,
            'auditor',
            'تەخمین پەسەندکرا',
            "مامەڵەی ({$transaction->visitor_name}) بە بارکۆدی {$transaction->barcode} کەشفی تەواو بوو و ئامادەیە بۆ وردبینی.",
            route('transactions.show', $transaction->id)
        );

        session()->flash('inspection_completed_prompt_print', true);

        return redirect()->back()->with('success', 'کەشف و تەخمین بە سەرکەوتوویی پەسەندکرا.');
    }

    public function revertInspection(Transaction $transaction)
    {
        if (!auth()->user()->isAdmin() && auth()->user()->role !== 'inspector' && !auth()->user()->hasPermission('transactions.inspect')) {
            return redirect()->route('transactions.show', $transaction->id)->with('error', 'تەنها ئەندازیاری کەشف و تەخمین دەتوانێت ئەم قۆناغە هەڵوەشێنێتەوە!');
        }

        if ($transaction->is_audited) {
            return redirect()->route('transactions.show', $transaction->id)->with('error', 'ئەم مامەڵەیە وردبینی بۆ کراوە و لە قۆناغی وردبینییە یان دواتر! ناتوانرێت هەڵبوەشێنرێتەوە.');
        }
        $transaction->update([
            'is_inspected' => false,
            'inspected_by' => null,
            'inspected_at' => null,
            'is_returned' => true,
            'return_reason' => 'هەڵوەشاندنەوەی تەخمین لەلایەن ئەندازیار بۆ چاککردنەوە لە داتائەنتەری',
            'returned_by_user_id' => auth()->id(),
        ]);

        // Auto-revert ALL companion pledges or booklets so all move together (خاڵی ۱)
        foreach ($transaction->getLinkedCompanions() as $linked) {
            $linked->update([
                'is_inspected' => false,
                'inspected_by' => null,
                'inspected_at' => null,
                'is_returned' => true,
                'return_reason' => 'هەڵوەشاندنەوەی تەخمین لەلایەن ئەندازیار بۆ چاککردنەوە لە داتائەنتەری',
                'returned_by_user_id' => auth()->id(),
            ]);
            AuditLogger::log('هەڵوەشاندنەوەی قۆناغی تەخمین بۆ مامەڵەی بەستراو', Transaction::class, $linked->id, "تەخمین هەڵوەشێنرایەوە بۆ بارکۆدی بەستراو: {$linked->barcode}");
        }

        AuditLogger::log('هەڵوەشاندنەوەی قۆناغی تەخمین', Transaction::class, $transaction->id, "تەخمین هەڵوەشێنرایەوە بۆ بارکۆد: {$transaction->barcode}");

        return redirect()->route('transactions.show', $transaction->id)->with('warning', 'قۆناغی کەشف و تەخمین بۆ دەرهێنانی دەفتەر و بەڵێننامەی بەستراو هەڵوەشێنرایەوە و گەڕێنرایەوە بۆ داتائەنتەری.');
    }

    public function audit(Request $request, Transaction $transaction)
    {
        if (!auth()->user()->isAdmin() && !auth()->user()->hasPermission('transactions.audit') && auth()->user()->role !== 'auditor') {
            return redirect()->back()->with('error', 'تەنها کارمەندی وردبین (Auditor) دەتوانێت تێپەڕاندنی قۆناغی وردبینی ئەنجام بدات!');
        }

        if (!$transaction->is_inspected) {
            return redirect()->back()->with('error', 'ستێپی پێشوو تەواو نەکراوە! لە ئێستادا سەرەی بەشی کەشف و تەخمین (ئەندازیار)ـە.');
        }

        $companions = $transaction->getLinkedCompanions();

        if ($request->filled('confirm_total_pay')) {
            $entered = (float)preg_replace('/[^\d.]/', '', (string)$request->confirm_total_pay);
            $actualCombined = (float)($transaction->total_pay + $companions->sum('total_pay'));
            $actualSingle = (float)$transaction->total_pay;
            if (abs($entered - $actualCombined) > 0.01 && abs($entered - $actualSingle) > 0.01) {
                return redirect()->back()->with('error', 'بڕی پارەی دووپاتکراوە (' . number_format($entered) . ' د.ع) یەکسان نییە لەگەڵ کۆی گشتی مامەڵەکە (' . number_format($actualCombined) . ' د.ع)!');
            }
        }
        $transaction->update([
            'is_audited' => true,
            'audited_by' => auth()->user()?->name ?? 'وردبین',
            'audited_at' => now(),
            'is_returned' => false,
            'return_reason' => null,
        ]);

        $auditMsg = 'وردبینی مامەڵەکە بە سەرکەوتوویی ئەنجامدرا.';
        foreach ($companions as $linked) {
            if (!$linked->is_audited) {
                $linked->update([
                    'is_inspected' => true,
                    'inspected_by' => $linked->inspected_by ?? (auth()->user()?->name ?? 'ئەندازیار'),
                    'inspected_at' => $linked->inspected_at ?? now(),
                    'is_audited' => true,
                    'audited_by' => auth()->user()?->name ?? 'وردبین',
                    'audited_at' => now(),
                    'is_returned' => false,
                    'return_reason' => null,
                ]);
                AuditLogger::log('وردبینی هاوبەشی بەڵێننامە و دەرهێنان', Transaction::class, $linked->id, "وردبینی هاوبەش ئەنجامدرا بۆ: {$linked->barcode}");
                $auditMsg = 'وردبینی مامەڵەی سەرەکی و بەڵێننامە بەستراوەکان بە یەک کردار بە سەرکەوتوویی پەسەندکرا.';
            }
        }

        AuditLogger::log('وردبینیکردنی مامەڵە', Transaction::class, $transaction->id, "وردبینی پەسەندکرا بۆ بارکۆد: {$transaction->barcode}");

        NotificationService::send(
            null,
            'cashier',
            'وردبینی پەسەندکرا',
            "مامەڵەی ({$transaction->visitor_name}) بە بارکۆدی {$transaction->barcode} وردبینی کرا و ئامادەیە بۆ وەرگرتنی رسومات و بڕینی وەسڵ.",
            route('transactions.show', $transaction->id)
        );

        return redirect()->route('transactions.show', $transaction->id)->with('success', $auditMsg);
    }

    public function revertAudit(Transaction $transaction)
    {
        if (!auth()->user()->isAdmin() && !auth()->user()->hasPermission('transactions.audit') && auth()->user()->role !== 'auditor') {
            return redirect()->route('transactions.show', $transaction->id)->with('error', 'دەسەڵاتی هەڵوەشاندنەوەی وردبینی تەنها بۆ کارمەندی وردبین و ئەدمینە.');
        }

        if ($transaction->is_paid) {
            return redirect()->route('transactions.show', $transaction->id)->with('error', 'ناتوانرێت وردبینی هەڵوەشێنرێتەوە چونکە وەسڵی پارەدان ۳۷/أ بۆ بڕاوە و پارە دراوە! (تەنها ئەدمین دەتوانێت لە ڕێگەی Reset قۆناغی پارەدان ڕێکبخاتەوە).');
        }
        if ($transaction->is_booklet_completed && !auth()->user()->isAdmin()) {
            return redirect()->route('transactions.show', $transaction->id)->with('error', 'ناتوانرێت وردبینی هەڵوەشێنرێتەوە چونکە ژمارەی دەفتەر تۆمارکراوە/چاپکراوە! تکایە پەیوەندی بە ئەدمینەوە بکە.');
        }
        $transaction->update([
            'is_audited' => false,
            'audited_by' => null,
            'audited_at' => null,
        ]);

        // Auto-revert ALL companion pledges or booklets audit status
        foreach ($transaction->getLinkedCompanions() as $linked) {
            if ($linked->is_audited) {
                $linked->update([
                    'is_audited' => false,
                    'audited_by' => null,
                    'audited_at' => null,
                ]);
                AuditLogger::log('هەڵوەشاندنەوەی وردبینی بەڵێننامەی بەستراو', Transaction::class, $linked->id, "وردبینی هەڵوەشێنرایەوە بۆ بارکۆدی: {$linked->barcode}");
            }
        }

        AuditLogger::log('هەڵوەشاندنەوەی پەسەندکردنی وردبینی', Transaction::class, $transaction->id, "وردبینی هەڵوەشێنرایەوە بۆ بارکۆد: {$transaction->barcode}");

        return redirect()->route('transactions.show', $transaction->id)->with('warning', 'قۆناغی وردبینی بۆ دەرهێنانی دەفتەر و بەڵێننامەی بەستراو هەڵوەشێنرایەوە.');
    }

    public function pay(Request $request, Transaction $transaction)
    {
        if (!auth()->user()->isAdmin() && !auth()->user()->hasPermission('transactions.pay')) {
            return redirect()->back()->with('error', 'تەنها ژمێریار / وەسڵبڕ (Cashier) دەتوانێت پارە وەربگرێت و وەسڵ ببڕێت!');
        }

        // Normalization for companion transactions:
        // If accessed with pledge transaction (Type 6) and has parent booklet (Type 1), normalize so $transaction is the booklet
        if ((int)$transaction->transaction_type_id === 6) {
            $parent = $transaction->getLinkedPledgeOrParent();
            if ($parent && (int)$parent->transaction_type_id === 1) {
                $transaction = $parent;
            }
        }
        $linked = $transaction->getLinkedCompanions()->where('is_guarantor_pledge', false)->first()
            ?? $transaction->getLinkedPledgeOrParent();
        $guarantorLinked = $transaction->getLinkedGuarantorPledge();

        if (!$transaction->is_audited) {
            return redirect()->back()->with('error', 'مامەڵەکە هێشتا وردبینی بۆ نەکراوە! وەسڵ‌بڕ ناتوانێت پارە وەربگیرێت تا وردبینی نەکرێت.');
        }

        $request->validate([
            'receipt_37a_number' => 'required|string|max:100',
        ]);

        $receiptNum = trim($request->receipt_37a_number);

        $blocked = BlockedReceiptNumber::where('receipt_number', $receiptNum)->first();
        if ($blocked) {
            $reason = $blocked->cancellation_reason ?? 'دیاری نەکراو';
            return redirect()->back()->with('error', "ئەم ژمارەی پسوولەیە پێشتر بەکارهاتووە و پووچەڵکراوەتەوە! ڕێگەپێدراو نییە بەکاربهێنرێتەوە. (هۆکاری پووچەڵکردنەوە: {$reason})");
        }

        $existing = Transaction::with('transactionType')
            ->where('receipt_37a_number', $receiptNum)
            ->where('id', '!=', $transaction->id)
            ->first();

        if ($existing) {
            $visitorName = $existing->visitor_name ?? 'دیاری نەکراو';
            $plateNumber = $existing->plate_number ?? 'دیاری نەکراو';
            $typeName = $existing->transactionType->name_kurdish ?? 'دیاری نەکراو';
            return redirect()->back()->with('error', "ئەم ژمارەی پسوولەیە ({$receiptNum}) پێشتر دراوە بە مامەڵەی بەناوی ({$visitorName}) و ژمارەی تابلۆی ({$plateNumber}) و جۆری مامەڵەی ({$typeName})!");
        }
        $transaction->update([
            'is_paid' => true,
            'receipt_37a_number' => $receiptNum,
            'paid_by' => auth()->user()?->name ?? 'وەسڵبڕ',
            'paid_at' => now(),
        ]);

        AuditLogger::log('وەرگرتنی پارە و بڕینی وەسڵ', Transaction::class, $transaction->id, "وەسڵی ۳۷/أ: {$receiptNum} - کۆی پارە: {$transaction->total_pay} د.ع");

        $singleUnified = $request->boolean('single_unified_receipt');

        // Sequential/Dual/Unified payment for linked companion pledge if Booklet Issue
        $linkedPaidInfo = '';
        if ($linked && !$linked->is_paid && ($singleUnified || $request->filled('linked_receipt_37a_number'))) {
            $linkedReceiptNum = $singleUnified ? $receiptNum : trim($request->linked_receipt_37a_number);
            $blockedLinked = $singleUnified ? null : BlockedReceiptNumber::where('receipt_number', $linkedReceiptNum)->first();
            $existingLinked = $singleUnified ? null : Transaction::where('receipt_37a_number', $linkedReceiptNum)->where('id', '!=', $linked->id)->first();

            if (!$blockedLinked && !$existingLinked) {
                $linked->update([
                    'is_inspected' => true,
                    'inspected_by' => $linked->inspected_by ?? (auth()->user()?->name ?? 'ئەندازیار'),
                    'inspected_at' => $linked->inspected_at ?? now(),
                    'is_audited' => true,
                    'audited_by' => $linked->audited_by ?? (auth()->user()?->name ?? 'وردبین'),
                    'audited_at' => $linked->audited_at ?? now(),
                    'is_paid' => true,
                    'receipt_37a_number' => $linkedReceiptNum,
                    'paid_by' => auth()->user()?->name ?? 'وەسڵبڕ',
                    'paid_at' => now(),
                ]);
                AuditLogger::log('وەرگرتنی پارە و بڕینی وەسڵ بۆ بەڵێننامەی بەستراو', Transaction::class, $linked->id, "وەسڵی ۳۷/أ: {$linkedReceiptNum} - کۆی پارە: {$linked->total_pay} د.ع");
                $linkedPaidInfo .= " و وەسڵی بەڵێننامە ({$linkedReceiptNum})";
            }
        }

        // Combined Pledges payment for 2nd linked pledge (Guarantor Pledge / بەڵێننامەی کەفیل) using the same pledge receipt (or separate if explicitly sent)
        if ($guarantorLinked && !$guarantorLinked->is_paid && ($singleUnified || $request->filled('guarantor_receipt_37a_number') || $request->filled('linked_receipt_37a_number'))) {
            $guarantorReceiptNum = $singleUnified
                ? $receiptNum
                : ($request->filled('guarantor_receipt_37a_number')
                    ? trim($request->guarantor_receipt_37a_number)
                    : trim($request->linked_receipt_37a_number));
            $blockedGuarantor = $singleUnified ? null : BlockedReceiptNumber::where('receipt_number', $guarantorReceiptNum)->first();
            $existingGuarantor = $singleUnified
                ? null
                : Transaction::where('receipt_37a_number', $guarantorReceiptNum)
                    ->where('id', '!=', $guarantorLinked->id)
                    ->where('id', '!=', $linked?->id ?? 0)
                    ->first();

            if (!$blockedGuarantor && !$existingGuarantor) {
                $guarantorLinked->update([
                    'is_inspected' => true,
                    'inspected_by' => $guarantorLinked->inspected_by ?? (auth()->user()?->name ?? 'ئەندازیار'),
                    'inspected_at' => $guarantorLinked->inspected_at ?? now(),
                    'is_audited' => true,
                    'audited_by' => $guarantorLinked->audited_by ?? (auth()->user()?->name ?? 'وردبین'),
                    'audited_at' => $guarantorLinked->audited_at ?? now(),
                    'is_paid' => true,
                    'receipt_37a_number' => $guarantorReceiptNum,
                    'paid_by' => auth()->user()?->name ?? 'وەسڵبڕ',
                    'paid_at' => now(),
                ]);
                AuditLogger::log('وەرگرتنی پارە و بڕینی وەسڵ بۆ بەڵێننامەی کەفیل', Transaction::class, $guarantorLinked->id, "وەسڵی ۳۷/أ: {$guarantorReceiptNum} - کۆی پارە: {$guarantorLinked->total_pay} د.ع");
                if ($guarantorReceiptNum !== trim((string)$request->linked_receipt_37a_number)) {
                    $linkedPaidInfo .= " و وەسڵی بەڵێننامەی کەفیل ({$guarantorReceiptNum})";
                }
            }
        }

        NotificationService::send(
            null,
            'booklet',
            'پارەدانی مامەڵە تەواو بوو',
            "مامەڵەی ({$transaction->visitor_name}) بە بارکۆدی {$transaction->barcode} پارەکەی وەرگیرا و وەسڵی ۳۷/أ بڕا. ئامادەیە بۆ بەشی دەفتەر.",
            route('transactions.show', $transaction->id)
        );

        if ($request->filled('payment_print_choice')) {
            session()->flash('payment_print_choice', $request->input('payment_print_choice'));
        } elseif ($singleUnified) {
            session()->flash('payment_print_choice', 'unified');
        }
        session()->flash('payment_completed_prompt_receipt', true);

        return redirect()->back()->with('success', "پارەدانی مامەڵەکە و وەسڵی ۳۷/أ ({$receiptNum}){$linkedPaidInfo} بە سەرکەوتوویی تۆمارکرا.");
    }

    public function completeBooklet(Request $request, Transaction $transaction)
    {
        if (!auth()->user()->isAdmin() && !auth()->user()->hasPermission('transactions.complete_booklet')) {
            return redirect()->back()->with('error', 'دەسەڵاتی تۆمارکردنی ژمارەی دەفتەرت نییە بەپێی پێرمشنەکان!');
        }

        // Guard: Block Pledge (6), Cancellation (5), and Inspection (8) from booklet desk
        if (in_array((int)$transaction->transaction_type_id, [5, 6, 8])) {
            $typeName = $transaction->transactionType->name_kurdish ?? 'دیاری نەکراو';
            return redirect()->back()->with('error', "لێرە کاری دەفتەری نییە! ئەم مامەڵەیە جۆری [{$typeName}]ـە.");
        }

        if (!$transaction->requiresBooklet()) {
            return redirect()->back()->with('error', 'ئەم جۆرە مامەڵەیە پێویستی بە چاپی دەفتەر نییە!');
        }

        if (!$transaction->is_inspected) {
            return redirect()->back()->with('error', 'ستێپی پێشوو تەواو نەکراوە! لە ئێستادا سەرەی بەشی کەشف و تەخمین (ئەندازیار)ـە.');
        }

        if (!$transaction->is_audited) {
            return redirect()->back()->with('error', 'ستێپی پێشوو تەواو نەکراوە! لە ئێستادا سەرەی بەشی وردبینییە.');
        }

        // Parallel workflow after Audit: Booklet registration & printing is allowed while Payment is still in progress.
        // Archive & handover remain locked until BOTH Payment and Booklet are completed.
        $isPrePaymentBooklet = !$transaction->is_paid;

        $request->validate([
            'booklet_number' => 'required|string|max:100',
        ]);

        $bookletNum = trim($request->booklet_number);

        $blocked = BlockedReceiptNumber::where('receipt_number', $bookletNum)->first();
        if ($blocked) {
            $reason = $blocked->cancellation_reason ?? 'دیاری نەکراو';
            return redirect()->back()->with('error', "ئەم ژمارەی دەفتەرە ({$bookletNum}) پووچەڵکراوەتەوە و بلۆککراوە لە سیستەمدا! ڕێگەپێدراو نییە بەکاربهێنرێتەوە. هۆکاری پووچەڵکردنەوە: {$reason}");
        }

        $existing = Transaction::with('transactionType')
            ->where('booklet_number', $bookletNum)
            ->where('id', '!=', $transaction->id)
            ->first();

        if ($existing) {
            $visitorName = $existing->visitor_name ?? 'دیاری نەکراو';
            $plateNumber = $existing->plate_number ?? 'دیاری نەکراو';
            $typeName = $existing->transactionType->name_kurdish ?? 'دیاری نەکراو';
            return redirect()->back()->with('error', "ئەم ژمارەی دەفتەرە ({$bookletNum}) پێشتر دراوە بە مامەڵەی بەناوی ({$visitorName}) و ژمارەی تابلۆی ({$plateNumber}) و جۆری مامەڵەی ({$typeName})!");
        }
        $transaction->update([
            'is_booklet_completed' => true,
            'booklet_number' => $bookletNum,
            'booklet_by' => auth()->user()?->name ?? 'کارمەندی دەفتەر',
            'booklet_completed_at' => now(),
        ]);

        AuditLogger::log('تەواوکردنی دەفتەر', Transaction::class, $transaction->id, "ژمارەی سەر دەفتەر: {$bookletNum}" . ($isPrePaymentBooklet ? ' (پێش پارەدان - چاوەڕێی وەسڵی ٣٧/أ)' : ''));

        NotificationService::send(
            null,
            'archiver',
            'دەفتەری مامەڵە تۆمارکرا',
            "مامەڵەی ({$transaction->visitor_name}) دەفتەری ژمارە ({$bookletNum}) بۆ دروستکرا و ئامادەیە بۆ سەبمیت و ئەرشیف.",
            route('transactions.show', $transaction->id)
        );

        return redirect()->route('transactions.print_booklet', ['transaction' => $transaction->id, 'autoprint' => 1])
            ->with('success', "ژمارەی دەفتەر ({$bookletNum}) بە سەرکەوتوویی تۆمارکرا.");
    }

    public function printPaymentReceipt(Request $request, Transaction $transaction)
    {
        if ($transaction->is_submitted && !auth()->user()->isAdmin() && auth()->user()->role !== 'archiver' && !auth()->user()->hasPermission('prints.receipt')) {
            return redirect()->route('transactions.show', $transaction->id)
                ->with('error', 'مامەڵەکە بە تەواوەتی سەبمیت و ئەرشیفکراوە؛ دوای تەواوبوونی سەبمیت تەنها ئەدمین یان دەسەڵاتدار دەتوانێت پسوولەی ۳۷/أ چاپ بکات.');
        }

        if (!auth()->user()->isAdmin() && !auth()->user()->hasPermission('prints.receipt')) {
            return redirect()->back()->with('error', 'دەسەڵاتی چاپی پسوولەی ۳۷/أ (پارەدان)ت نییە بەپێی پێرمشنەکان!');
        }

        if (!$transaction->is_paid) {
            return redirect()->back()->with('error', 'پسوولەی پارەدان شایەنی چاپکردن نییە چونکە مامەڵەکە پارەدانی بۆ ئەنجام نەدراوە.');
        }

        $linkedPledge = $transaction->getLinkedPledgeOrParent();

        // If accessed with pledge transaction (Type 6), swap so $transaction is Booklet (Type 1) and $linkedPledge is Pledge (Type 6)
        if ((int)$transaction->transaction_type_id === 6 && $linkedPledge && (int)$linkedPledge->transaction_type_id === 1) {
            $temp = $transaction;
            $transaction = $linkedPledge;
            $linkedPledge = $temp;
        }

        $transaction->load(['transactionType', 'trafficDirectorate', 'plateType', 'carMake', 'carColor', 'director', 'parentTransaction', 'relatedTransactions']);

        if ($linkedPledge && $linkedPledge->is_paid) {
            $linkedPledge->load(['transactionType', 'trafficDirectorate', 'plateType', 'carMake', 'carColor', 'director']);
        } else {
            $linkedPledge = null;
        }

        return view('transactions.print_payment_receipt', compact('transaction', 'linkedPledge'));
    }

    public function submitArchive(Request $request, Transaction $transaction)
    {
        // 4. Submit restricted strictly to Archiver and Admin or users with transactions.submit permission
        if (!auth()->user()->isAdmin() && auth()->user()->role !== 'archiver' && !auth()->user()->hasPermission('transactions.submit')) {
            return redirect()->back()->with('error', 'سەبمیتکردنی کۆتایی مامەڵە لە دەسەڵاتی تۆدا نییە بەپێی پێرمشنەکان!');
        }

        // 4. Transaction types allowed for archiving: Booklet issue, renewal, name change, booklet change, cancellation, name & booklet change, inspection
        $allowedSubmitTypes = [1, 2, 3, 4, 5, 7, 8];
        if (!in_array((int)$transaction->transaction_type_id, $allowedSubmitTypes)) {
            $typeName = $transaction->transactionType->name_kurdish ?? 'دیاری نەکراو';
            return redirect()->back()->with('error', "ئەم جۆرە مامەڵەیە [{$typeName}] سەبمیتی کۆتایی ئەرشیفی نییە.");
        }

        if (!$transaction->is_inspected) {
            return redirect()->back()->with('error', 'ستێپی پێشوو تەواو نەکراوە! لە ئێستادا سەرەی بەشی کەشف و تەخمین (ئەندازیار)ـە.');
        }

        if (!$transaction->is_audited) {
            return redirect()->back()->with('error', 'ستێپی پێشوو تەواو نەکراوە! لە ئێستادا سەرەی بەشی وردبینییە.');
        }

        if (!$transaction->is_paid) {
            return redirect()->back()->with('error', 'ستێپی پێشوو تەواو نەکراوە! لە ئێستادا سەرەی بەشی وەسڵ و پارەدان (خەزنە)ـە.');
        }

        if ($transaction->requiresBooklet() && !$transaction->is_booklet_completed) {
            return redirect()->back()->with('error', 'ستێپی پێشوو تەواو نەکراوە! لە ئێستادا سەرەی بەشی چاپی دەفتەرە.');
        }

        $updateData = [
            'is_submitted' => true,
            'submitted_by' => auth()->user()?->name ?? 'کارمەند',
            'submitted_at' => now(),
        ];

        // 5. Box file number and Customs letter validation: REQUIRED for all 5 main archive types (1, 2, 3, 4, 7)
        if (in_array((int)$transaction->transaction_type_id, [1, 2, 3, 4, 7])) {
            $request->validate([
                'NO_boxfile' => 'required|numeric|min:1',
                'no_nusraw_gumrg' => 'required|string|max:100',
                'date_nusraw_gumrg' => 'required|date',
            ], [
                'NO_boxfile.required' => 'داخڵکردنی ژمارەی بۆکس فایلی ئەرشیف داواکراوە (ئیجبارییە)!',
                'NO_boxfile.numeric' => 'ژمارەی بۆکس دەبێت بە ژمارە بێت.',
                'no_nusraw_gumrg.required' => 'تکایە ژمارەی نووسراوی گومرگ بنووسە لە قۆناغی ئەرشیف.',
                'date_nusraw_gumrg.required' => 'تکایە بەرواری نووسراوی گومرگ دیاری بکە لە قۆناغی ئەرشیف.',
            ]);
            if ((int)$transaction->transaction_type_id !== 2 && ($dup = $this->findDuplicateCustomsLetter($request->no_nusraw_gumrg, $request->date_nusraw_gumrg, $transaction->id, 'no_nusraw_gumrg'))) {
                return redirect()->back()->withInput()->with('error', $this->formatDuplicateCustomsLetterMessage($dup, trim($request->no_nusraw_gumrg), $request->date_nusraw_gumrg));
            }
            $updateData['NO_boxfile'] = (int)$request->NO_boxfile;
            $updateData['no_nusraw_gumrg'] = trim($request->no_nusraw_gumrg);
            $updateData['date_nusraw_gumrg'] = $request->date_nusraw_gumrg;
        } elseif ((int)$transaction->transaction_type_id === 5) {
            // Type 5: پووچەڵکردنەوەی دەفتەر -> نووسراوی گومرگ و بەروار و بۆکسی پووچەڵ
            $request->validate([
                'no_nusraw_puchal' => 'required|string|max:100',
                'date_nusraw_puchal' => 'required|date',
                'NO_boxfile_puchal' => 'required|numeric|min:1',
            ], [
                'no_nusraw_puchal.required' => 'تکایە ژمارەی نووسراوی گومرگ بنووسە.',
                'date_nusraw_puchal.required' => 'تکایە بەرواری نووسراوی گومرگ دیاری بکە.',
                'NO_boxfile_puchal.required' => 'تکایە ژمارەی بۆکسی پووچەڵ بنووسە.',
                'NO_boxfile_puchal.numeric' => 'ژمارەی بۆکسی پووچەڵ دەبێت بە ژمارە بێت.',
            ]);
            if ($dup = $this->findDuplicateCustomsLetter($request->no_nusraw_puchal, $request->date_nusraw_puchal, $transaction->id, 'no_nusraw_puchal')) {
                return redirect()->back()->withInput()->with('error', $this->formatDuplicateCustomsLetterMessage($dup, trim($request->no_nusraw_puchal), $request->date_nusraw_puchal));
            }
            $updateData['no_nusraw_puchal'] = trim($request->no_nusraw_puchal);
            $updateData['date_nusraw_puchal'] = $request->date_nusraw_puchal;
            $updateData['NO_boxfile_puchal'] = (int)$request->NO_boxfile_puchal;
        } else {
            // For pledge (6) or inspection (8): Box number is not required
            if ($request->filled('NO_boxfile')) {
                $updateData['NO_boxfile'] = (int)$request->NO_boxfile;
            }
            if ($request->filled('no_nusraw_gumrg')) {
                if ($dup = $this->findDuplicateCustomsLetter($request->no_nusraw_gumrg, $request->date_nusraw_gumrg, $transaction->id, 'no_nusraw_gumrg')) {
                    return redirect()->back()->withInput()->with('error', $this->formatDuplicateCustomsLetterMessage($dup, trim($request->no_nusraw_gumrg), $request->date_nusraw_gumrg));
                }
                $updateData['no_nusraw_gumrg'] = trim($request->no_nusraw_gumrg);
            }
            if ($request->filled('date_nusraw_gumrg')) {
                $updateData['date_nusraw_gumrg'] = $request->date_nusraw_gumrg;
            }
        }

        $transaction->update($updateData);

        // Auto-archive ALL companion pledges if Booklet Issue was submitted
        foreach ($transaction->getLinkedCompanions() as $linked) {
            if (!$linked->is_submitted) {
                $linked->update([
                    'is_submitted' => true,
                    'submitted_by' => auth()->user()?->name ?? 'کارمەند',
                    'submitted_at' => now(),
                    'NO_boxfile' => $updateData['NO_boxfile'] ?? null,
                    'no_nusraw_gumrg' => $updateData['no_nusraw_gumrg'] ?? null,
                    'date_nusraw_gumrg' => $updateData['date_nusraw_gumrg'] ?? null,
                ]);
                AuditLogger::log('ئەرشیفکردنی بەڵێننامەی بەستراو', Transaction::class, $linked->id, "بەڵێننامەی بەستراو ئەرشیفکرا لەگەڵ دەرهێنانی دەفتەر");
            }
        }

        AuditLogger::log('سەبمیتکردن و ئەرشیفکردنی مامەڵە (ستێپی کۆتایی)', Transaction::class, $transaction->id, "مامەڵەی بارکۆد {$transaction->barcode} لەلایەن " . (auth()->user()?->name ?? 'کارمەند') . " سەبمیت و ئەرشیف کرا");

        NotificationService::send(
            $transaction->created_by,
            'data_entry',
            'مامەڵە بە سەرکەوتوویی ئەرشیفکرا',
            "مامەڵەی ({$transaction->visitor_name}) بە بارکۆدی {$transaction->barcode} بە تەواوەتی سەبمیت و ئەرشیفکرا.",
            route('transactions.show', $transaction->id)
        );

        if ((int)$transaction->transaction_type_id === 8 || ($transaction->transactionType && str_contains($transaction->transactionType->name_kurdish, 'پشکنین'))) {
            return redirect()->back()
                ->with('success', 'مامەڵەی پشکنین بە سەرکەوتوویی سەبمیت و ئەرشیفکرا.')
                ->with('archive_inspection_prompt_letter', true);
        }

        return redirect()->back()->with('success', 'مامەڵەکە بە سەرکەوتوویی نێردرا بۆ ستێپی کۆتایی (سەبمیت و ئەرشیفکرا).');
    }

    public function revertStep(Request $request, Transaction $transaction)
    {
        if (!auth()->user()->isAdmin()) {
            return redirect()->back()->with('error', 'تەنها ئەدمین ڕێگەپێدراوە بۆ ڕێکخستنەوەی قۆناغی مامەڵە (Revert Step)!');
        }

        $request->validate([
            'step' => 'required|in:payment,booklet,audit,inspection,archive,all',
            'reversion_reason' => 'required|string|min:4',
            'receipt_number' => 'nullable|string',
            'booklet_number' => 'nullable|string',
        ]);

        $step = $request->step;
        $reason = trim($request->reversion_reason);
        $oldValues = [];
        $newValues = [];

        if ($step === 'payment') {
            if ($transaction->receipt_37a_number) {
                $enteredReceipt = trim($request->receipt_number ?? '');
                if (empty($enteredReceipt)) {
                    return redirect()->back()->with('error', 'تکایە ژمارەی پسوولەی ۳۷/أ بنووسە بۆ هەڵوەشاندنەوە!');
                }
                if ($enteredReceipt !== trim($transaction->receipt_37a_number)) {
                    return redirect()->back()->with('error', "ژمارەی پسوولەی داواکراو بۆ هەڵوەشاندنەوە ({$enteredReceipt}) هاوتای ژمارەی پسوولەی تۆمارکراو نییە ({$transaction->receipt_37a_number})!");
                }
            }

            $oldValues = [
                'is_paid' => $transaction->is_paid,
                'receipt_37a_number' => $transaction->receipt_37a_number,
                'is_audited' => $transaction->is_audited,
                'is_submitted' => $transaction->is_submitted,
            ];

            $receiptToBlock = trim($request->receipt_number ?: $transaction->receipt_37a_number);
            if ($receiptToBlock) {
                BlockedReceiptNumber::firstOrCreate(
                    ['receipt_number' => $receiptToBlock],
                    [
                        'cancellation_reason' => "هەڵوەشاندنەوەی قۆناغی پارەدان لەلایەن ئەدمین - هۆکار: {$reason}",
                        'blocked_by' => auth()->user()?->name ?? 'ئەدمین',
                        'transaction_id' => $transaction->id,
                    ]
                );
            }

            // خاڵی ٦.١: هەڵوەشاندنەوەی پارەدان وردبینی چالاک دەکاتەوە بۆ سەرلەنوێ وردبینیکردن
            // خاڵی ٦.٤: هەڵوەشاندنەوەی سەبمیت ئەگەر پێشتر سەبمیت کرابوو
        $transaction->update([
                'is_paid' => false,
                'receipt_37a_number' => null,
                'paid_by' => null,
                'paid_at' => null,
                'is_audited' => false,
                'audited_by' => null,
                'audited_at' => null,
                'is_submitted' => false,
                'submitted_by' => null,
                'submitted_at' => null,
            ]);

            $newValues = [
                'is_paid' => false,
                'receipt_37a_number' => null,
                'is_audited' => false,
                'is_submitted' => false,
            ];

            $msg = "قۆناغی پارەدان هەڵوەشێنرایەوە و پسوولەی ۳۷/أ پووچەڵکرا و ناگەڕێتەوە. قۆناغی وردبینی چالاککرایەوە بۆ سەرلەنوێ وردبینیکردن و سەبمیت ڕێکخرایەوە.";

        } elseif ($step === 'booklet') {
            if ($transaction->booklet_number) {
                $enteredBooklet = trim($request->booklet_number ?? '');
                if (empty($enteredBooklet)) {
                    return redirect()->back()->with('error', 'تکایە ژمارەی دەفتەر بنووسە بۆ هەڵوەشاندنەوە!');
                }
                if ($enteredBooklet !== trim($transaction->booklet_number)) {
                    return redirect()->back()->with('error', "ژمارەی دەفتەری داواکراو بۆ هەڵوەشاندنەوە ({$enteredBooklet}) هاوتای ژمارەی دەفتەری تۆمارکراو نییە ({$transaction->booklet_number})!");
                }
            }

            $oldValues = [
                'is_booklet_completed' => $transaction->is_booklet_completed,
                'booklet_number' => $transaction->booklet_number,
                'is_submitted' => $transaction->is_submitted,
            ];

            $bookletToBlock = trim($request->booklet_number ?: $transaction->booklet_number);
            if ($bookletToBlock) {
                BlockedReceiptNumber::firstOrCreate(
                    ['receipt_number' => $bookletToBlock],
                    [
                        'cancellation_reason' => "هەڵوەشاندنەوەی دەفتەر لەلایەن ئەدمین - هۆکار: {$reason}",
                        'blocked_by' => auth()->user()?->name ?? 'ئەدمین',
                        'transaction_id' => $transaction->id,
                    ]
                );
            }

            // خاڵی ٦.٤: هەڵوەشاندنەوەی سەبمیت ئەگەر گەشتبووە سەبمیت
        $transaction->update([
                'is_booklet_completed' => false,
                'booklet_number' => null,
                'booklet_by' => null,
                'booklet_completed_at' => null,
                'is_submitted' => false,
                'submitted_by' => null,
                'submitted_at' => null,
            ]);

            $newValues = [
                'is_booklet_completed' => false,
                'booklet_number' => null,
                'is_submitted' => false,
            ];

            $msg = "قۆناغی دەفتەر هەڵوەشێنرایەوە و ژمارەی دەفتەر پووچەڵکرایەوە. سەبمیت ڕێکخرایەوە بۆ سەرلەنوێ سەبمیتکردنەوە.";

        } elseif ($step === 'audit') {
            $oldValues = [
                'is_audited' => $transaction->is_audited,
                'is_submitted' => $transaction->is_submitted,
            ];
        $transaction->update([
                'is_audited' => false,
                'audited_by' => null,
                'audited_at' => null,
                'is_submitted' => false,
                'submitted_by' => null,
                'submitted_at' => null,
            ]);

            $newValues = ['is_audited' => false, 'is_submitted' => false];
            $msg = "قۆناغی وردبینی ڕێکخرایەوە و سەبمیت هەڵوەشێنرایەوە.";

        } elseif ($step === 'inspection') {
            $oldValues = [
                'is_inspected' => $transaction->is_inspected,
                'is_submitted' => $transaction->is_submitted,
            ];
        $transaction->update([
                'is_inspected' => false,
                'inspected_by' => null,
                'inspected_at' => null,
                'is_submitted' => false,
                'submitted_by' => null,
                'submitted_at' => null,
            ]);

            $newValues = ['is_inspected' => false, 'is_submitted' => false];
            $msg = "قۆناغی کەشف و تەخمین ڕێکخرایەوە و سەبمیت هەڵوەشێنرایەوە.";

        } elseif ($step === 'archive') {
            $oldValues = [
                'is_submitted' => $transaction->is_submitted,
                'submitted_by' => $transaction->submitted_by,
                'submitted_at' => $transaction->submitted_at,
            ];
        $transaction->update([
                'is_submitted' => false,
                'submitted_by' => null,
                'submitted_at' => null,
            ]);

            $newValues = ['is_submitted' => false, 'submitted_by' => null, 'submitted_at' => null];
            $msg = "سەبمیت و ئەرشیفکردنی مامەڵەکە هەڵوەشێنرایەوە و مامەڵەکە کرایەوە بۆ دەستکاری و چاپی نوێ.";

        } elseif ($step === 'all') {
            $oldValues = [
                'is_inspected' => $transaction->is_inspected,
                'is_audited' => $transaction->is_audited,
                'is_paid' => $transaction->is_paid,
                'receipt_37a_number' => $transaction->receipt_37a_number,
                'is_booklet_completed' => $transaction->is_booklet_completed,
                'booklet_number' => $transaction->booklet_number,
                'is_submitted' => $transaction->is_submitted,
            ];

            if ($transaction->receipt_37a_number) {
                BlockedReceiptNumber::firstOrCreate(
                    ['receipt_number' => $transaction->receipt_37a_number],
                    [
                        'cancellation_reason' => "ڕێکخستنەوەی سەرجەم قۆناغەکان لەلایەن ئەدمین - هۆکار: {$reason}",
                        'blocked_by' => auth()->user()?->name ?? 'ئەدمین',
                        'transaction_id' => $transaction->id,
                    ]
                );
            }

            if ($transaction->booklet_number) {
                BlockedReceiptNumber::firstOrCreate(
                    ['receipt_number' => $transaction->booklet_number],
                    [
                        'cancellation_reason' => "ڕێکخستنەوەی سەرجەم قۆناغەکان لەلایەن ئەدمین - هۆکار: {$reason}",
                        'blocked_by' => auth()->user()?->name ?? 'ئەدمین',
                        'transaction_id' => $transaction->id,
                    ]
                );
            }
        $transaction->update([
                'is_inspected' => false,
                'inspected_by' => null,
                'inspected_at' => null,
                'is_audited' => false,
                'audited_by' => null,
                'audited_at' => null,
                'is_paid' => false,
                'receipt_37a_number' => null,
                'paid_by' => null,
                'paid_at' => null,
                'is_booklet_completed' => false,
                'booklet_number' => null,
                'booklet_by' => null,
                'booklet_completed_at' => null,
                'is_submitted' => false,
                'submitted_by' => null,
                'submitted_at' => null,
                'is_returned' => false,
            ]);

            $newValues = ['all_reset' => true, 'is_submitted' => false];
            $msg = "سەرجەم قۆناغەکانی مامەڵە گەڕێنرانەوە بۆ سەرەتا (داتائەنتەری) و سەرلەنوێ کرانەوە.";
        }

        // Auto-sync revertStep for ALL companion pledges/booklets (هەر جوڵەیەک پێکەوە بێت)
        foreach ($transaction->getLinkedCompanions() as $linked) {
            if ($step === 'payment') {
                $linked->update([
                    'is_paid' => false,
                    'receipt_37a_number' => null,
                    'paid_by' => null,
                    'paid_at' => null,
                    'is_audited' => false,
                    'audited_by' => null,
                    'audited_at' => null,
                    'is_submitted' => false,
                    'submitted_by' => null,
                    'submitted_at' => null,
                ]);
            } elseif ($step === 'audit') {
                $linked->update([
                    'is_audited' => false,
                    'audited_by' => null,
                    'audited_at' => null,
                    'is_submitted' => false,
                    'submitted_by' => null,
                    'submitted_at' => null,
                ]);
            } elseif ($step === 'inspection') {
                $linked->update([
                    'is_inspected' => false,
                    'inspected_by' => null,
                    'inspected_at' => null,
                    'is_submitted' => false,
                    'submitted_by' => null,
                    'submitted_at' => null,
                ]);
            } elseif ($step === 'archive') {
                $linked->update([
                    'is_submitted' => false,
                    'submitted_by' => null,
                    'submitted_at' => null,
                ]);
            } elseif ($step === 'all') {
                $linked->update([
                    'is_inspected' => false,
                    'inspected_by' => null,
                    'inspected_at' => null,
                    'is_audited' => false,
                    'audited_by' => null,
                    'audited_at' => null,
                    'is_paid' => false,
                    'receipt_37a_number' => null,
                    'paid_by' => null,
                    'paid_at' => null,
                    'is_submitted' => false,
                    'submitted_by' => null,
                    'submitted_at' => null,
                    'is_returned' => false,
                ]);
            }
            AuditLogger::log('ڕێکخستنەوەی قۆناغی بەڵێننامەی بەستراو', Transaction::class, $linked->id, "قۆناغی [{$step}] ڕێکخرایەوە لەگەڵ دەرهێنانی دەفتەر");
        }

        AuditLogger::log('ڕێکخستنەوەی قۆناغ (Step Reversion)', Transaction::class, $transaction->id, "ڕێکخستنەوەی قۆناغی [{$step}] لەلایەن ئەدمین - هۆکار: {$reason}", $oldValues, $newValues);
        NotificationService::send(null, 'data_entry', 'قۆناغی مامەڵە ڕێکخرایەوە', "ئەدمین قۆناغی [{$step}] بۆ بارکۆدی {$transaction->barcode} ڕێکخستەوە. هۆکار: {$reason}", route('transactions.show', $transaction->id));

        return redirect()->route('transactions.show', $transaction->id)->with('success', $msg);
    }

    public function correctOfficialNumbers(Request $request, Transaction $transaction)
    {
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            return redirect()->back()->with('error', 'تەنها ئەدمین دەسەڵاتی ڕاستکردنەوەی ژمارەی فەرمی وەسڵ و دەفتەری هەیە.');
        }

        $request->validate([
            'correction_reason' => 'required|string|min:3|max:500',
            'new_receipt_37a_number' => 'nullable|string|max:100',
            'new_pledge_receipt_37a_number' => 'nullable|string|max:100',
            'new_booklet_number' => 'nullable|string|max:100',
            'block_old_receipt' => 'nullable|boolean',
        ]);

        // Normalize to booklet if accessed from a companion pledge
        $mainTx = $transaction;
        if ((int)$transaction->transaction_type_id === 6 && $transaction->parent_transaction_id) {
            $parent = $transaction->parentTransaction;
            if ($parent) {
                $mainTx = $parent;
            }
        }

        $linkedPledge = $mainTx->getLinkedCompanions()->where('is_guarantor_pledge', false)->first();
        $guarantorPledge = $mainTx->getLinkedGuarantorPledge();

        $reason = trim($request->correction_reason);
        $blockOld = $request->boolean('block_old_receipt');
        $newReceipt = $request->filled('new_receipt_37a_number') ? trim($request->new_receipt_37a_number) : null;
        $newPledgeReceipt = $request->filled('new_pledge_receipt_37a_number') ? trim($request->new_pledge_receipt_37a_number) : null;
        $newBooklet = $request->filled('new_booklet_number') ? trim($request->new_booklet_number) : null;

        if ($newReceipt === null && $newPledgeReceipt === null && $newBooklet === null) {
            return redirect()->back()->with('error', 'هیچ ژمارەیەکی نوێ دیاری نەکراوە بۆ ڕاستکردنەوە.');
        }

        $changes = [];

        try {
            DB::transaction(function () use ($mainTx, $linkedPledge, $guarantorPledge, $reason, $blockOld, $newReceipt, $newPledgeReceipt, $newBooklet, &$changes) {
                // 1. Correct Main 37/A Receipt Number
                if ($newReceipt !== null && $newReceipt !== (string)$mainTx->receipt_37a_number) {
                    $blocked = BlockedReceiptNumber::where('receipt_number', $newReceipt)->first();
                    if ($blocked) {
                        throw new \RuntimeException("ژمارەی وەسڵی ({$newReceipt}) پووچەڵکراوە و ڕێگەپێدراو نییە بەکاربهێنرێتەوە.");
                    }
                    $allowedIds = array_filter([$mainTx->id, $linkedPledge?->id, $guarantorPledge?->id]);
                    $existing = Transaction::where('receipt_37a_number', $newReceipt)
                        ->whereNotIn('id', $allowedIds)
                        ->first();
                    if ($existing) {
                        throw new \RuntimeException("ژمارەی وەسڵی ({$newReceipt}) پێشتر بۆ مامەڵەی ({$existing->visitor_name} - {$existing->barcode}) تۆمارکراوە.");
                    }

                    $oldReceipt = $mainTx->receipt_37a_number;
                    if ($blockOld && !empty($oldReceipt)) {
                        BlockedReceiptNumber::firstOrCreate(
                            ['receipt_number' => $oldReceipt],
                            [
                                'cancellation_reason' => "ڕاستکردنەوەی ژمارەی وەسڵ (گۆڕدرا بۆ {$newReceipt}): {$reason}",
                                'blocked_by' => auth()->user()?->name ?? 'ئەدمین',
                                'transaction_id' => $mainTx->id,
                            ]
                        );
                    }

                    $mainTx->update([
                        'receipt_37a_number' => $newReceipt,
                        'is_paid' => true,
                        'paid_at' => $mainTx->paid_at ?? now(),
                        'paid_by' => $mainTx->paid_by ?? (auth()->user()?->name ?? 'ئەدمین'),
                    ]);
                    $changes[] = "وەسڵی سەرەکی: (" . ($oldReceipt ?: 'بەتاڵ') . " -> {$newReceipt})";
                }

                // 2. Correct Combined Pledges 37/A Receipt Number
                $pledges = collect([$linkedPledge, $guarantorPledge])->filter();
                if ($newPledgeReceipt !== null && $pledges->isNotEmpty()) {
                    $oldPledgeReceipt = $pledges->first()->receipt_37a_number;
                    if ($newPledgeReceipt !== (string)$oldPledgeReceipt) {
                        $blockedP = BlockedReceiptNumber::where('receipt_number', $newPledgeReceipt)->first();
                        if ($blockedP) {
                            throw new \RuntimeException("ژمارەی وەسڵی بەڵێننامە ({$newPledgeReceipt}) پووچەڵکراوە و بەکارنایەتەوە.");
                        }
                        $allowedIds = array_filter([$mainTx->id, $linkedPledge?->id, $guarantorPledge?->id]);
                        $existingP = Transaction::where('receipt_37a_number', $newPledgeReceipt)
                            ->whereNotIn('id', $allowedIds)
                            ->first();
                        if ($existingP) {
                            throw new \RuntimeException("ژمارەی وەسڵی ({$newPledgeReceipt}) پێشتر بۆ مامەڵەی ({$existingP->visitor_name} - {$existingP->barcode}) تۆمارکراوە.");
                        }

                        if ($blockOld && !empty($oldPledgeReceipt)) {
                            BlockedReceiptNumber::firstOrCreate(
                                ['receipt_number' => $oldPledgeReceipt],
                                [
                                    'cancellation_reason' => "ڕاستکردنەوەی ژمارەی وەسڵی بەڵێننامە (گۆڕدرا بۆ {$newPledgeReceipt}): {$reason}",
                                    'blocked_by' => auth()->user()?->name ?? 'ئەدمین',
                                    'transaction_id' => $pledges->first()->id,
                                ]
                            );
                        }

                        foreach ($pledges as $pTx) {
                            $pTx->update([
                                'receipt_37a_number' => $newPledgeReceipt,
                                'is_paid' => true,
                                'paid_at' => $pTx->paid_at ?? now(),
                                'paid_by' => $pTx->paid_by ?? (auth()->user()?->name ?? 'ئەدمین'),
                            ]);
                        }
                        $changes[] = "وەسڵی بەڵێننامەکان: (" . ($oldPledgeReceipt ?: 'بەتاڵ') . " -> {$newPledgeReceipt})";
                    }
                }

                // 3. Correct Booklet Number
                if ($newBooklet !== null && $newBooklet !== (string)$mainTx->booklet_number) {
                    $existingBooklet = Transaction::where('booklet_number', $newBooklet)
                        ->where('id', '!=', $mainTx->id)
                        ->first();
                    if ($existingBooklet) {
                        throw new \RuntimeException("ژمارەی دەفتەر ({$newBooklet}) پێشتر بۆ مامەڵەی ({$existingBooklet->visitor_name} - {$existingBooklet->barcode}) تۆمارکراوە.");
                    }

                    $oldBooklet = $mainTx->booklet_number;
                    $mainTx->update([
                        'booklet_number' => $newBooklet,
                        'is_booklet_completed' => true,
                        'booklet_completed_at' => $mainTx->booklet_completed_at ?? now(),
                        'booklet_completed_by' => $mainTx->booklet_completed_by ?? (auth()->user()?->name ?? 'ئەدمین'),
                    ]);
                    $changes[] = "ژمارەی دەفتەر: (" . ($oldBooklet ?: 'بەتاڵ') . " -> {$newBooklet})";
                }

                if (!empty($changes)) {
                    $summary = implode(' | ', $changes) . " | هۆکار: {$reason}" . ($blockOld ? ' [ژمارە کۆنەکە پووچەڵکرا]' : '');
                    AuditLogger::log('ڕاستکردنەوەی ژمارەی فەرمی وەسڵ/دەفتەر (ئەدمین)', Transaction::class, $mainTx->id, $summary);
                }
            });
        } catch (\RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        if (empty($changes)) {
            return redirect()->back()->with('info', 'هیچ گۆڕانکارییەک ئەنجام نەدرا چونکە ژمارەکان هەمان ژمارەی پێشوو بوون.');
        }

        return redirect()->back()->with('success', 'ڕاستکردنەوەی ژمارە فەرمییەکان بە سەرکەوتوویی ئەنجامدرا و لە تۆماری چاودێریدا پاشەکەوتکرا: ' . implode(' | ', $changes));
    }

    public function cancel(Request $request, Transaction $transaction)
    {
        if (!auth()->check() || (!auth()->user()->isAdmin() && !auth()->user()->hasPermission('transactions.cancel'))) {
            return redirect()->back()->with('error', 'دەسەڵاتی هەڵوەشاندنەوەی مامەڵەت نییە بەپێی پێرمشنەکان.');
        }

        $request->validate([
            'cancellation_reason' => 'required|string|min:5',
        ], [
            'cancellation_reason.required' => 'تکایە هۆکاری هەڵوەشاندنەوە بنووسە.',
            'cancellation_reason.min' => 'هۆکاری هەڵوەشاندنەوە نابێت لە ٥ پیت کەمتر بێت.',
        ]);

        // Ensure is_cancelled column exists on transactions table prior to update
        if (!\Illuminate\Support\Facades\Schema::hasColumn('transactions', 'is_cancelled')) {
            try {
                \Illuminate\Support\Facades\DB::statement('ALTER TABLE transactions ADD COLUMN is_cancelled INTEGER NOT NULL DEFAULT 0');
            } catch (\Throwable $e) {}
        }

        $cancelAllLinked = $request->boolean('cancel_all_linked', true);

        // Collect target transaction + all companion pledges (citizen + guarantor) when cancelling booklet
        $rootTx = $transaction;
        if ($cancelAllLinked && (int)$transaction->transaction_type_id === 6 && $transaction->parent_transaction_id) {
            $parent = $transaction->parentTransaction;
            if ($parent) {
                $rootTx = $parent;
            }
        }

        $targets = collect([$rootTx]);
        if ($cancelAllLinked) {
            $companions = $rootTx->getLinkedCompanions();
            foreach ($companions as $comp) {
                $targets->push($comp);
            }
        }
        $targets = $targets->unique('id');

        $cancelledBarcodes = [];
        $blockedReceipts = [];
        $blockedBooklets = [];
        $batchCode = 'CNCL-' . strtoupper(Str::random(6));
        $reasonText = trim($request->cancellation_reason);

        DB::transaction(function () use ($targets, $reasonText, $batchCode, &$cancelledBarcodes, &$blockedReceipts, &$blockedBooklets) {
            $adminName = auth()->user()?->name ?? 'ئەدمین';
            foreach ($targets as $tx) {
                if (!empty($tx->receipt_37a_number)) {
                    BlockedReceiptNumber::firstOrCreate(
                        ['receipt_number' => trim((string)$tx->receipt_37a_number)],
                        [
                            'cancellation_reason' => $reasonText,
                            'blocked_by' => $adminName,
                            'transaction_id' => $tx->id,
                        ]
                    );
                    $blockedReceipts[] = $tx->receipt_37a_number;
                }

                if (!empty($tx->booklet_number)) {
                    BlockedReceiptNumber::firstOrCreate(
                        ['receipt_number' => trim((string)$tx->booklet_number)],
                        [
                            'cancellation_reason' => "دەفتەری هەڵوەشاوە: {$reasonText}",
                            'blocked_by' => $adminName,
                            'transaction_id' => $tx->id,
                        ]
                    );
                    $blockedBooklets[] = $tx->booklet_number;
                }

                $tx->update([
                    'is_cancelled' => true,
                    'cancellation_code' => $batchCode,
                    'cancellation_reason' => $reasonText,
                    'cancelled_by' => $adminName,
                    'cancelled_at' => now(),
                ]);
                $cancelledBarcodes[] = $tx->barcode;
            }
        });

        $details = "کۆدی هەڵوەشاندنەوە: {$batchCode} | مامەڵەکان: " . implode(', ', $cancelledBarcodes) . " | هۆکار: {$reasonText}";
        if (!empty($blockedReceipts)) {
            $details .= " | وەسڵە بلۆککراوەکان: " . implode(', ', array_unique($blockedReceipts));
        }
        if (!empty($blockedBooklets)) {
            $details .= " | دەفتەرە بلۆککراوەکان: " . implode(', ', array_unique($blockedBooklets));
        }
        AuditLogger::log('هەڵوەشاندنەوەی مامەڵە (ئەدمین)', Transaction::class, $rootTx->id, $details);

        \Illuminate\Support\Facades\Cache::forget('nav_badge_cancelled_tx');
        \Illuminate\Support\Facades\Cache::forget('nav_badge_unreturned_mrur');
        \Illuminate\Support\Facades\Cache::forget('dashboard_pipeline_metrics_v4_' . today()->toDateString());
        \Illuminate\Support\Facades\Cache::forget('dashboard_financials_v2_' . today()->toDateString());

        return redirect()->back()->with('success', 'مامەڵەکە و هەموو پاشکۆکانی بە سەرکەوتوویی هەڵوەشێنرانەوە و ژمارەی پسوولە و دەفتەرەکان بلۆککران بۆ ئەوەی دووبارە بەکارنەیەنەوە.');
    }

    public function printReceipt(Request $request, Transaction $transaction)
    {
        if ($transaction->is_submitted && !auth()->user()->isAdmin() && auth()->user()->role !== 'archiver' && !auth()->user()->hasPermission('prints.inspection')) {
            return redirect()->route('transactions.show', $transaction->id)
                ->with('error', 'مامەڵەکە بە تەواوەتی سەبمیت و ئەرشیفکراوە؛ دەسەڵاتی چاپی ئەم پسوولەیەت نییە.');
        }

        $user = auth()->user();

        // 1. Only Estimator (inspector) or Admin, or user with permission
        if (!$user->isAdmin() && !$user->hasPermission('prints.inspection')) {
            return redirect()->back()->with('error', 'دەسەڵاتی چاپی پسولەی کەشف و خەمڵاندنت نییە بەپێی پێرمشنەکان.');
        }

        // 2. Must be approved by Estimator first
        if (!$transaction->is_inspected && !$user->isAdmin()) {
            return redirect()->back()->with('error', 'پسولەی کەشف و خەمڵاندن تەنها دوای پەسەندکردنی کەشف و تەخمین چاڵاک دەبێت.');
        }

        $mode = $request->query('mode', 'both'); // 'both', 'main', 'pledge'
        $transaction->load(['transactionType', 'trafficDirectorate', 'plateType', 'carMake', 'carColor']);

        $linkedPledge = $transaction->getLinkedPledgeOrParent();
        if ($linkedPledge) {
            $linkedPledge->load(['transactionType', 'trafficDirectorate', 'plateType', 'carMake', 'carColor']);
        }
        $guarantorPledge = $transaction->getLinkedGuarantorPledge();
        if ($guarantorPledge) {
            $guarantorPledge->load(['transactionType', 'trafficDirectorate', 'plateType', 'carMake', 'carColor']);
        }

        return view('transactions.print_receipt', compact('transaction', 'linkedPledge', 'guarantorPledge', 'mode'));
    }

    public function printDataEntry(Request $request, Transaction $transaction)
    {
        if ($transaction->is_submitted && !auth()->user()->isAdmin() && auth()->user()->role !== 'archiver' && !auth()->user()->hasPermission('prints.data_entry')) {
            return redirect()->route('transactions.show', $transaction->id)
                ->with('error', 'مامەڵەکە بە تەواوەتی سەبمیت و ئەرشیفکراوە؛ دەسەڵاتی چاپی ئەم فیشەیەت نییە.');
        }

        if (!auth()->user()->isAdmin() && !auth()->user()->hasPermission('prints.data_entry')) {
            return redirect()->back()->with('error', 'دەسەڵاتی چاپی فیشەی داتائەنتەریت نییە بەپێی پێرمشنەکان!');
        }

        $mode = $request->query('mode', 'both'); // 'both', 'main', 'pledge'

        $transaction->load(['transactionType', 'trafficDirectorate', 'plateType', 'carMake', 'carColor', 'director', 'parentTransaction', 'relatedTransactions']);
        $linkedPledge = $transaction->getLinkedPledgeOrParent();
        if ($linkedPledge) {
            $linkedPledge->load(['transactionType', 'trafficDirectorate', 'plateType', 'carMake', 'carColor']);
        }
        $guarantorPledge = $transaction->getLinkedGuarantorPledge();
        if ($guarantorPledge) {
            $guarantorPledge->load(['transactionType', 'trafficDirectorate', 'plateType', 'carMake', 'carColor']);
        }
        return view('transactions.print_data_entry', compact('transaction', 'linkedPledge', 'guarantorPledge', 'mode'));
    }

    public function printBooklet(Transaction $transaction)
    {
        if ($transaction->is_submitted && !auth()->user()->isAdmin() && auth()->user()->role !== 'archiver' && !auth()->user()->hasPermission('prints.booklet')) {
            return redirect()->route('transactions.show', $transaction->id)
                ->with('error', 'مامەڵەکە بە تەواوەتی سەبمیت و ئەرشیفکراوە؛ دەسەڵاتی چاپی دەفتەرت نییە.');
        }

        if (!auth()->user()->isAdmin() && !auth()->user()->hasPermission('prints.booklet')) {
            return redirect()->back()->with('error', 'دەسەڵاتی چاپی دەفتەرت نییە بەپێی پێرمشنەکان!');
        }

        if (empty($transaction->booklet_number)) {
            return redirect()->route('transactions.show', $transaction->id)
                ->with('error', 'هەتا ژمارەی دەفتەر (Booklet Number) وەرنەگرێت، چاپی دەفتەر ئەکتیڤ نابێت و ناتوانرێت چاپ بکرێت!');
        }

        $transaction->load(['transactionType', 'trafficDirectorate', 'plateType', 'carMake', 'carColor', 'director']);

        $templatePath = storage_path('app/booklet_template.json');
        $savedTemplate = file_exists($templatePath) ? json_decode(file_get_contents($templatePath), true) : null;

        return view('transactions.print_booklet', compact('transaction', 'savedTemplate'));
    }

    public function saveBookletTemplate(Request $request)
    {
        $validated = $request->validate([
            'template' => 'required|array',
        ]);

        $path = storage_path('app/booklet_template.json');
        file_put_contents($path, json_encode($validated['template'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        return response()->json([
            'status' => 'success',
            'message' => 'دیزاینی دەفتەرەکە لەسەر سێرڤەر بە سەرکەوتوویی پاشەکەوت کرا و بۆ هەموو کۆمپیوتەرەکان جێبەجێ بوو!'
        ]);
    }

    public function resetBookletTemplate()
    {
        $path = storage_path('app/booklet_template.json');
        if (file_exists($path)) {
            unlink($path);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'دیزاینی دەفتەرەکە لەسەر سێرڤەر گەڕایەوە بۆ باری بنەڕەتی کارگە!'
        ]);
    }

    public function printPledge(Transaction $transaction)
    {
        $user = auth()->user();
        if (!$user->isAdmin() && !in_array($user->role, ['archiver', 'auditor', 'legal']) && !$user->hasPermission('prints.pledge')) {
            return redirect()->back()->with('error', 'دەسەڵاتی چاپی بەڵێننامەت نییە بەپێی پێرمشنەکان.');
        }

        $transaction->load(['transactionType', 'trafficDirectorate', 'plateType', 'carMake', 'carColor', 'director', 'parentTransaction']);
        return view('transactions.print_pledge', compact('transaction'));
    }

    public function createRelatedPledge(Transaction $transaction)
    {
        $newTransaction = DB::transaction(function () use ($transaction) {
            $barcode = BarcodeService::generateNextBarcode();
            $pledgeType = TransactionType::where('name_kurdish', 'like', '%بەڵێننامە%')->first();
            $pledgeTypeId = $pledgeType ? $pledgeType->id : 6;
            $fees = FeeCalculatorService::calculate($pledgeTypeId, 1, false, null, null);

            $pledgeData = [
                'parent_transaction_id' => $transaction->id,
                'transaction_type_id' => $pledgeTypeId, // بەڵێننامە
                'traffic_directorate_id' => $transaction->traffic_directorate_id,
                'director_id' => $transaction->director_id,
                'plate_type_id' => $transaction->plate_type_id,
                'car_make_id' => $transaction->car_make_id,
                'car_color_id' => $transaction->car_color_id,
                'visitor_name' => $transaction->visitor_name,
                'visitor_name_eng' => $transaction->visitor_name_eng,
                'second_driver_name' => $transaction->second_driver_name,
                'second_driver_name_eng' => $transaction->second_driver_name_eng,
                'phone_number' => $transaction->phone_number,
                'passport_number' => $transaction->passport_number,
                'address' => $transaction->address,
                'passport_issue_date' => $transaction->passport_issue_date,
                'passport_issue_place' => $transaction->passport_issue_place,
                'plate_number' => $transaction->plate_number,
                'model_year' => $transaction->model_year,
                'chassis_number' => $transaction->chassis_number,
                'piston_count' => $transaction->piston_count,
                'salana_number' => $transaction->salana_number,
                'barcode' => $barcode,
                'num_years' => 1,
                'pay_amount_years' => $fees['pay_amount_years'],
                'pay_stamp' => $fees['pay_stamp'],
                'pay_form' => $fees['pay_form'],
                'pay_fine' => $fees['pay_fine'],
                'pay_inspection' => $fees['pay_inspection'],
                'total_pay' => $fees['total_pay'],
                'transaction_date' => now(),
                'user_input' => auth()->user()?->name ?? 'کارمەند',
                'is_returned' => false,
            ];

            $newTx = Transaction::create($pledgeData);

            AuditLogger::log('دروستکردنی بەڵێننامەی بەستراوە', Transaction::class, $newTx->id, "بەستنەوە لەگەڵ بارکۆدی مامەڵەی بنەڕەتی: {$transaction->barcode}", null, $pledgeData);
            NotificationService::send(null, 'inspector', 'مامەڵەی بەڵێننامەی بەستراوە دروستکرا', "مامەڵەی بەڵێننامە بۆ {$transaction->visitor_name} دروستکرا بە بارکۆدی {$barcode}.", route('transactions.show', $newTx->id));

            return $newTx;
        });

        return redirect()->route('transactions.show', $newTransaction->id)
            ->with('success', "مامەڵەی بەڵێننامەی بەستراوە بە سەرکەوتوویی دروستکرا بە بارکۆدی نوێ: {$newTransaction->barcode}");
    }

    public function trashIndex(Request $request)
    {
        if (!auth()->user()->isAdmin()) {
            return redirect()->route('dashboard')->with('error', 'تەنها ئەدمین دەسەڵاتی بینینی ئەرشیفی سڕاوەکانی هەیە.');
        }

        $query = Transaction::onlyTrashed()->with(['transactionType', 'plateType', 'carMake', 'carColor']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('barcode', 'like', "%{$search}%")
                  ->orWhere('visitor_name', 'like', "%{$search}%")
                  ->orWhere('plate_number', 'like', "%{$search}%")
                  ->orWhere('chassis_number', 'like', "%{$search}%");
            });
        }

        $trashedCount = Transaction::onlyTrashed()->count();
        $transactions = $query->latest('deleted_at')->paginate(15)->withQueryString();

        return view('transactions.trash', compact('transactions', 'trashedCount'));
    }

    public function destroy(Request $request, Transaction $transaction)
    {
        if (!auth()->user()->hasPermission('transactions.delete')) {
            return redirect()->back()->with('error', 'دەسەڵاتی سڕینەوەی کاتیت نییە بەپێی پێرمشنەکان!');
        }

        if (!\App\Services\SecurityService::verifyDeletePasswordFromRequest($request)) {
            return redirect()->back()->with('error', 'پاسۆردی سڕینەوە هەڵەیە! سڕینەوەکە ئەنجام نەدرا.');
        }

        $barcode = $transaction->barcode;
        $companions = $transaction->getLinkedCompanions();

        $transaction->delete(); // Soft Delete

        $deletedBarcodes = [$barcode];
        foreach ($companions as $companion) {
            if (!$companion->trashed()) {
                $companionBarcode = $companion->barcode;
                $companion->delete();
                $deletedBarcodes[] = $companionBarcode;
                AuditLogger::log('سڕینەوەی کاتی (Soft Delete)', Transaction::class, $companion->id, "مامەڵەی بارکۆد {$companionBarcode} لەگەڵ هاوپێچەکەی {$barcode} خرایە ئەرشیفی سڕدراوەکان");
            }
        }

        if ($companions->isNotEmpty()) {
            $barcodesStr = implode(' , ', $deletedBarcodes);
            AuditLogger::log('سڕینەوەی کاتی (Soft Delete)', Transaction::class, $transaction->id, "مامەڵە هاوپێچەکان پێکەوە سڕانەوە: {$barcodesStr}");
            $successMsg = "مامەڵە هاوپێچەکان (بارکۆدەکان: {$barcodesStr}) پێکەوە بە سەرکەوتوویی سڕانەوە و خرانە ئەرشیفی سڕدراوەکانەوە (تەنەکەخۆڵ).";
        } else {
            AuditLogger::log('سڕینەوەی کاتی (Soft Delete)', Transaction::class, $transaction->id, "مامەڵەی بارکۆد {$barcode} خرایە ئەرشیفی سڕدراوەکان");
            $successMsg = "مامەڵەی بارکۆد ({$barcode}) بە سەرکەوتوویی خرایە ئەرشیفی سڕدراوەکانەوە (تەنەکەخۆڵ).";
        }

        if (auth()->check() && (auth()->user()->isAdmin() || auth()->user()->role === 'archiver')) {
            return redirect()->route('transactions.index')->with('success', $successMsg);
        }
        return redirect()->route('dashboard')->with('success', $successMsg);
    }

    public function restore($id)
    {
        if (!auth()->user()->hasPermission('transactions.restore')) {
            return redirect()->back()->with('error', 'دەسەڵاتی گەڕاندنەوەی مامەڵەی سڕدراوەت نییە بەپێی پێرمشنەکان!');
        }

        $transaction = Transaction::onlyTrashed()->findOrFail($id);
        $transaction->restore();

        $companions = $transaction->getLinkedCompanions(true);
        $restoredBarcodes = [$transaction->barcode];
        foreach ($companions as $companion) {
            if ($companion->trashed()) {
                $companion->restore();
                $restoredBarcodes[] = $companion->barcode;
                AuditLogger::log('گەڕاندنەوەی مامەڵەی سڕدراوە لە تەنەکەخۆڵ', Transaction::class, $companion->id, "بارکۆد: {$companion->barcode} لەگەڵ هاوپێچی بارکۆد: {$transaction->barcode}");
            }
        }

        if (count($restoredBarcodes) > 1) {
            $barcodesStr = implode(' , ', $restoredBarcodes);
            AuditLogger::log('گەڕاندنەوەی مامەڵەی سڕدراوە لە تەنەکەخۆڵ', Transaction::class, $transaction->id, "پێکەوە گەڕێنرانەوە: {$barcodesStr}");
            return redirect()->route('transactions.trash')->with('success', "مامەڵە هاوپێچەکان (بارکۆدەکان: {$barcodesStr}) پێکەوە بە سەرکەوتوویی گەڕێنرانەوە بۆ ناو سیستم.");
        }

        AuditLogger::log('گەڕاندنەوەی مامەڵەی سڕدراوە لە تەنەکەخۆڵ', Transaction::class, $transaction->id, "بارکۆد: {$transaction->barcode} - ناوی هاووڵاتی: {$transaction->visitor_name}");

        return redirect()->route('transactions.trash')->with('success', "مامەڵەی بارکۆد ({$transaction->barcode}) بە سەرکەوتوویی گەڕێنرایەوە بۆ ناو سیستم.");
    }

    public function forceDelete(Request $request, $id)
    {
        if (!auth()->user()->isAdmin()) {
            return redirect()->back()->with('error', 'دەسەڵاتی سڕینەوەی یەکجاریت نییە!');
        }

        if (!\App\Services\SecurityService::verifyDeletePasswordFromRequest($request)) {
            return redirect()->back()->with('error', 'پاسۆردی سڕینەوە هەڵەیە! سڕینەوەی یەکجاری ئەنجام نەدرا.');
        }

        $transaction = Transaction::onlyTrashed()->findOrFail($id);
        $barcode = $transaction->barcode;
        $name = $transaction->visitor_name;

        $companions = $transaction->getLinkedCompanions(true);

        $transaction->forceDelete();

        $deletedBarcodes = [$barcode];
        foreach ($companions as $companion) {
            if ($companion->trashed()) {
                $deletedBarcodes[] = $companion->barcode;
                $companion->forceDelete();
            }
        }

        if (count($deletedBarcodes) > 1) {
            $barcodesStr = implode(' , ', $deletedBarcodes);
            AuditLogger::log('سڕینەوەی بنەڕەتی لە داتابەیس (Force Delete)', Transaction::class, $transaction->id, "مامەڵە هاوپێچەکان بە یەکجاری لە داتابەیس سڕانەوە: {$barcodesStr}");
            return redirect()->route('transactions.trash')->with('success', "مامەڵە هاوپێچەکان (بارکۆدەکان: {$barcodesStr}) بە یەکجاری و بنەڕەتی لە داتابەیس سڕانەوە.");
        }

        AuditLogger::log('سڕینەوەی بنەڕەتی لە داتابەیس (Force Delete)', Transaction::class, $transaction->id, "مامەڵەی بارکۆد: {$barcode} - هاووڵاتی: {$name} بە یەکجاری سڕایەوە");

        return redirect()->route('transactions.trash')->with('success', "مامەڵەی بارکۆد ({$barcode}) بە یەکجاری و بنەڕەتی لە داتابەیس سڕایەوە.");
    }

    public function calculateApi(Request $request)
    {
        $fees = FeeCalculatorService::calculate(
            (int)$request->get('transaction_type_id', 1),
            (int)$request->get('num_years', 1),
            ($request->get('plate_type_id') == 4),
            $request->get('start_date'),
            $request->get('end_date')
        );

        return response()->json($fees);
    }

    /**
     * API endpoint for instant live search / scan lookup by barcode or plate/chassis.
     */
    public function apiLookup(Request $request)
    {
        $term = trim($request->get('term') ?? $request->get('barcode') ?? '');
        if (empty($term)) {
            return response()->json(['found' => false]);
        }

        $user = auth()->user();
        $isTodayOnlyRole = $user && !$user->isAdmin() && in_array($user->role, ['data_entry', 'inspector', 'auditor']);
        $isCashierRole = $user && !$user->isAdmin() && $user->role === 'cashier';

        $tx = Transaction::with(['transactionType', 'trafficDirectorate', 'carMake', 'carColor', 'plateType', 'director'])
            ->when($isTodayOnlyRole, function ($q) {
                $q->where(function ($d) {
                    $d->whereDate('created_at', today())
                      ->orWhereDate('transaction_date', today());
                });
            })
            ->when($isCashierRole, function ($q) {
                $q->where(function ($p) {
                    $p->where('is_audited', true)->orWhere('is_paid', true);
                });
            })
            ->where(function ($q) use ($term) {
                $q->where('barcode', $term)
                  ->orWhere('plate_number', $term)
                  ->orWhere('chassis_number', $term)
                  ->orWhere('phone_number', $term)
                  ->orWhere('booklet_number', $term);
            })
            ->latest()
            ->first();

        if (!$tx) {
            return response()->json([
                'found' => false, 
                'message' => "هیچ مامەڵەیەک نەدۆزرایەوە بە گەڕانی: {$term}"
            ]);
        }

        $location = $tx->getCurrentLocationDescription();

        return response()->json([
            'found' => true,
            'id' => $tx->id,
            'barcode' => $tx->barcode,
            'visitor_name' => $tx->visitor_name,
            'visitor_name_eng' => $tx->visitor_name_eng,
            'second_driver_name' => $tx->second_driver_name,
            'phone_number' => $tx->phone_number,
            'passport_number' => $tx->passport_number,
            'plate_number' => $tx->plate_number,
            'plate_type' => $tx->plateType?->name_kurdish ?? '',
            'car_make' => $tx->carMake?->name_kurdish ?? '',
            'car_color' => $tx->carColor?->name_kurdish ?? '',
            'model_year' => $tx->model_year,
            'chassis_number' => $tx->chassis_number,
            'transaction_type' => $tx->transactionType?->name_kurdish ?? '',
            'transaction_date' => $tx->transaction_date ? $tx->transaction_date->format('Y-m-d') : ($tx->created_at ? $tx->created_at->format('Y-m-d') : ''),
            'created_at' => $tx->created_at?->format('Y-m-d H:i') ?? '',
            'user_input' => $tx->user_input,
            'total_pay' => number_format($tx->total_pay),
            'receipt_37a_number' => $tx->receipt_37a_number,
            'booklet_number' => $tx->booklet_number,
            
            // Where is it?
            'location' => $location,
            'current_stage_name' => $tx->getCurrentStageName(),

            // Pipeline checks
            'is_returned' => (bool)$tx->is_returned,
            'return_reason' => $tx->return_reason,
            'is_cancelled' => (bool)$tx->is_cancelled,
            'is_inspected' => (bool)$tx->is_inspected,
            'inspected_by' => $tx->inspected_by,
            'inspected_at' => $tx->inspected_at?->format('Y-m-d H:i'),
            'is_audited' => (bool)$tx->is_audited,
            'audited_by' => $tx->audited_by,
            'audited_at' => $tx->audited_at?->format('Y-m-d H:i'),
            'is_paid' => (bool)$tx->is_paid,
            'paid_by' => $tx->paid_by,
            'paid_at' => $tx->paid_at?->format('Y-m-d H:i'),
            'is_booklet_completed' => (bool)$tx->is_booklet_completed,
            'booklet_by' => $tx->booklet_by,
            'booklet_completed_at' => $tx->booklet_completed_at?->format('Y-m-d H:i'),
            'is_submitted' => (bool)$tx->is_submitted,
            'submitted_by' => $tx->submitted_by,
            'requires_booklet' => $tx->requiresBooklet(),

            // URLs
            'print_url' => route('transactions.print_data_entry', $tx->id),
            'show_url' => route('transactions.show', $tx->id),
            'edit_url' => route('transactions.edit', $tx->id),
        ]);
    }

    public function markPrinted(Transaction $transaction)
    {
        if ($transaction->requiresBooklet() && empty($transaction->booklet_number)) {
            return redirect()->back()->with('error', 'ناتوانرێت مامەڵەکە تەواو و ئەرشیف بکرێت! سەرەتا دەبێت ژمارەی دەفتەر تۆمار بکرێت پاشان چاپ بکرێت.');
        }
        $transaction->update([
            'is_printed' => true,
            'is_submitted' => true,
            'submitted_by' => auth()->user()?->name ?? 'کارمەندی چاپ',
            'submitted_at' => now(),
        ]);

        AuditLogger::log('تەواوکردنی چاپی نوسراوی فەرمی', Transaction::class, $transaction->id, "مامەڵەی بارکۆد {$transaction->barcode} گوێزرایەوە بۆ بەشی چاپکراوەکان");

        return redirect()->route('transactions.official_prints', ['tab' => 'printed'])->with('success', 'نووسراوەکە بە سەرکەوتوویی گوێزرایەوە بۆ بەشی چاپکراوەکان (Printed Archive).');
    }

    public function printCancellation(Transaction $transaction)
    {
        if ($transaction->is_submitted && !auth()->user()->isAdmin() && auth()->user()->role !== 'archiver' && !auth()->user()->hasPermission('prints.cancellation')) {
            return redirect()->route('transactions.show', $transaction->id)
                ->with('error', 'مامەڵەکە بە تەواوەتی سەبمیت و ئەرشیفکراوە؛ دەسەڵاتی چاپی نووسراوی پووچەڵکردنەوەت نییە.');
        }

        if (!auth()->user()->isAdmin() && !in_array(auth()->user()->role, ['archiver', 'auditor']) && !auth()->user()->hasPermission('prints.cancellation')) {
            return redirect()->back()->with('error', 'دەسەڵاتی چاپی نووسراوی پووچەڵکردنەوەت نییە بەپێی پێرمشنەکان!');
        }
        $transaction->update(['is_printed' => true]);
        $transaction->load(['transactionType', 'trafficDirectorate', 'plateType', 'carMake', 'carColor', 'director']);
        return view('transactions.print_cancellation', compact('transaction'));
    }

    public function printRestriction(Transaction $transaction)
    {
        if ($transaction->is_submitted && !auth()->user()->isAdmin() && auth()->user()->role !== 'archiver' && !auth()->user()->hasPermission('prints.restriction')) {
            return redirect()->route('transactions.show', $transaction->id)
                ->with('error', 'مامەڵەکە بە تەواوەتی سەبمیت و ئەرشیفکراوە؛ دەسەڵاتی چاپی نووسراوی ڕەفتارنەکردنت نییە.');
        }

        if (!auth()->user()->isAdmin() && !in_array(auth()->user()->role, ['archiver', 'auditor']) && !auth()->user()->hasPermission('prints.restriction')) {
            return redirect()->back()->with('error', 'دەسەڵاتی چاپی نووسراوی ڕەفتارنەکردنت نییە بەپێی پێرمشنەکان!');
        }
        $transaction->update(['is_printed' => true]);
        $transaction->load(['transactionType', 'trafficDirectorate', 'plateType', 'carMake', 'carColor', 'director']);
        return view('transactions.print_restriction', compact('transaction'));
    }

    public function printInspectionLetter(Transaction $transaction)
    {
        // Inspection letter available in Cashier and Archiver stages or to users with prints.inspection_letter permission
        if ($transaction->is_submitted && !auth()->user()->isAdmin() && auth()->user()->role !== 'archiver' && !auth()->user()->hasPermission('prints.inspection_letter')) {
            return redirect()->route('transactions.show', $transaction->id)
                ->with('error', 'مامەڵەکە بە تەواوەتی سەبمیت و ئەرشیفکراوە؛ دەسەڵاتی چاپی نووسراوی پشکنینت نییە.');
        }

        if (!auth()->user()->isAdmin() && !auth()->user()->hasPermission('prints.inspection_letter') && auth()->user()->role !== 'archiver' && auth()->user()->role !== 'cashier') {
            return redirect()->back()->with('error', 'دەسەڵاتی چاپی نووسراوی پشکنینت نییە بەپێی پێرمشنەکان!');
        }

        if (!$transaction->is_paid) {
            return redirect()->route('transactions.show', $transaction->id)
                ->with('error', 'نووسراوی پشکنین تەنها لە قۆناغی پارەدان چاپ دەکرێت دوای وەرگرتنی پارە، لەبەر تۆمارکردنی ژمارەی پسوولەی ۳۷/أ و بەرواری پارەدان.');
        }
        $transaction->update(['is_printed' => true]);
        $transaction->load(['transactionType', 'trafficDirectorate', 'plateType', 'carMake', 'carColor', 'director']);
        return view('transactions.print_inspection_letter', compact('transaction'));
    }
}

