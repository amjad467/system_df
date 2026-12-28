<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionType;
use App\Models\ActivityLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Self-heal: If database is empty on hosted service, automatically restore all baseline records
        if (!\Illuminate\Support\Facades\Cache::get('db_seeded_confirmed', false)) {
            if (Transaction::count() === 0) {
                \App\Services\DataRestoreService::restoreAll();
            }
            \Illuminate\Support\Facades\Cache::forever('db_seeded_confirmed', true);
        }

        $user = auth()->user();

        // Check if user is Data Entry or explicitly viewing Data Entry mode
        $isDataEntry = $user && ($user->role === 'data_entry' || $request->get('view') === 'data_entry');

        if ($isDataEntry) {
            $searchTerm = trim($request->get('search') ?? $request->get('barcode') ?? '');
            $searchedTransaction = null;
            $searchNotFound = false;

            if (!empty($searchTerm)) {
                $searchedTransaction = Transaction::with(['transactionType', 'trafficDirectorate', 'carMake', 'carColor', 'plateType', 'director'])
                    ->where(function ($d) {
                        $d->whereDate('created_at', today())
                          ->orWhereDate('transaction_date', today());
                    })
                    ->where(function ($q) use ($searchTerm) {
                        $q->where('barcode', $searchTerm)
                          ->orWhere('plate_number', $searchTerm)
                          ->orWhere('chassis_number', $searchTerm)
                          ->orWhere('phone_number', $searchTerm)
                          ->orWhere('booklet_number', $searchTerm);
                    })
                    ->latest()
                    ->first();

                if (!$searchedTransaction) {
                    $searchNotFound = true;
                }
            }

            $hasCreatedBy = \Illuminate\Support\Facades\Schema::hasColumn('transactions', 'created_by');

            $filterByUser = function ($q) use ($user, $hasCreatedBy) {
                $q->where(function ($sub) use ($user, $hasCreatedBy) {
                    if ($hasCreatedBy) {
                        $sub->where('created_by', $user->id);
                    }
                    $sub->orWhere('user_input', $user->clean_name)
                        ->orWhere('user_input', $user->name);
                });
            };

            // Today's registered count by this clerk (excluding companion pledges)
            $todayMyEntriesCount = Transaction::withoutCompanionPledges()
                ->whereDate('created_at', today())
                ->when(!$user->isAdmin(), $filterByUser)->count();

            // Recent slips registered by this user TODAY ONLY - ZERO old/historical data & ZERO stats/income!
            $recentMyTransactions = Transaction::with(['transactionType', 'trafficDirectorate', 'carMake', 'plateType'])
                ->withoutCompanionPledges()
                ->when(!$user->isAdmin(), $filterByUser)
                ->whereDate('created_at', today())
                ->latest()
                ->take(20)
                ->get();

            // Returned transactions for this data entry clerk TODAY (if any need correction)
            $myReturnedTransactions = Transaction::with(['transactionType', 'carMake', 'plateType'])
                ->withoutCompanionPledges()
                ->where('is_returned', true)
                ->where(function ($d) {
                    $d->whereDate('created_at', today())
                      ->orWhereDate('transaction_date', today());
                })
                ->when(!$user->isAdmin(), $filterByUser)
                ->latest()
                ->get();

            // Today-only pipeline stage counts (shared across all roles)
            $todayStrDe = today()->toDateString();
            $deStageStats = DB::table('transactions')
                ->whereNull('deleted_at')
                ->where(function ($cp) {
                    $cp->where('transaction_type_id', '!=', 6)
                       ->orWhereNull('parent_transaction_id');
                })
                ->where(function ($q) use ($todayStrDe) {
                    $q->whereDate('created_at', $todayStrDe)
                      ->orWhereDate('transaction_date', $todayStrDe);
                })
                ->selectRaw("
                    COUNT(CASE WHEN DATE(created_at) = ? THEN 1 END) as today_data_entry,
                    COUNT(CASE WHEN (is_inspected = false OR is_inspected = 0 OR is_inspected IS NULL) AND cancelled_at IS NULL THEN 1 END) as today_pending_inspection,
                    COUNT(CASE WHEN (is_inspected = true OR is_inspected = 1) AND (is_audited = false OR is_audited = 0 OR is_audited IS NULL) AND cancelled_at IS NULL THEN 1 END) as today_pending_audit,
                    COUNT(CASE WHEN (is_audited = true OR is_audited = 1) AND (is_paid = false OR is_paid = 0 OR is_paid IS NULL) AND cancelled_at IS NULL THEN 1 END) as today_pending_payment,
                    COUNT(CASE WHEN (is_paid = true OR is_paid = 1) AND (is_booklet_completed = false OR is_booklet_completed = 0 OR is_booklet_completed IS NULL) AND cancelled_at IS NULL THEN 1 END) as today_pending_booklet,
                    COUNT(CASE WHEN (is_paid = true OR is_paid = 1) AND (is_booklet_completed = true OR is_booklet_completed = 1 OR transaction_type_id IN (5,6,8)) AND (is_submitted = false OR is_submitted = 0 OR is_submitted IS NULL) AND cancelled_at IS NULL THEN 1 END) as today_pending_submit,
                    COUNT(CASE WHEN (is_submitted = true OR is_submitted = 1) AND DATE(submitted_at) = ? THEN 1 END) as today_archived
                ", [$todayStrDe, $todayStrDe])->first();

            return view('dashboard_data_entry', compact(
                'searchedTransaction',
                'searchTerm',
                'searchNotFound',
                'todayMyEntriesCount',
                'recentMyTransactions',
                'myReturnedTransactions',
                'deStageStats'
            ));
        }

        // =========================================================================
        // PIPELINE & ROLE-BASED DASHBOARD DATA
        // =========================================================================
        $activeRole = $request->get('view') ?? ($user ? $user->role : 'admin');
        if (!$user->isAdmin()) {
            $activeRole = $user->role;
        }

        // 1 & 2. Cached Workflow Pipeline Counters (Single Aggregate Query cached for 60s)
        $todayStr = today()->toDateString();
        $pipelineData = \Illuminate\Support\Facades\Cache::remember('dashboard_pipeline_metrics_v4_' . $todayStr, 60, function () use ($todayStr) {
            $notAdminCancelled = "((is_cancelled IS NULL OR is_cancelled = 0) AND (cancelled_at IS NULL OR cancellation_code = 'ACC-PUCHAL' OR cancelled_by = 'سیستەمی ئەکسس'))";
            $isAdminCancelled = "((is_cancelled = 1 OR cancelled_at IS NOT NULL) AND (cancellation_code IS NULL OR cancellation_code != 'ACC-PUCHAL') AND (cancelled_by IS NULL OR cancelled_by != 'سیستەمی ئەکسس'))";
            $notCompanion = "(transaction_type_id != 6 OR parent_transaction_id IS NULL)";

            $stats = DB::table('transactions')
                ->whereNull('deleted_at')
                ->selectRaw("
                    COUNT(CASE WHEN {$notCompanion} THEN 1 END) as total_transactions,
                    COUNT(CASE WHEN DATE(created_at) = '{$todayStr}' AND {$notCompanion} AND {$notAdminCancelled} THEN 1 END) as today_data_entry,
                    COUNT(CASE WHEN (is_inspected = true OR is_inspected = 1) AND DATE(inspected_at) = '{$todayStr}' AND {$notCompanion} AND {$notAdminCancelled} THEN 1 END) as today_inspected,
                    COUNT(CASE WHEN (is_audited = true OR is_audited = 1) AND DATE(audited_at) = '{$todayStr}' AND {$notCompanion} AND {$notAdminCancelled} THEN 1 END) as today_audited,
                    COUNT(CASE WHEN (is_paid = true OR is_paid = 1) AND (DATE(paid_at) = '{$todayStr}' OR (paid_at IS NULL AND DATE(transaction_date) = '{$todayStr}')) AND {$notCompanion} AND {$notAdminCancelled} THEN 1 END) as today_paid,
                    COUNT(CASE WHEN (is_booklet_completed = true OR is_booklet_completed = 1) AND DATE(booklet_completed_at) = '{$todayStr}' AND {$notCompanion} AND {$notAdminCancelled} THEN 1 END) as today_booklets,
                    COUNT(CASE WHEN (is_submitted = true OR is_submitted = 1) AND DATE(submitted_at) = '{$todayStr}' AND {$notCompanion} AND {$notAdminCancelled} THEN 1 END) as today_archived,
                    COUNT(CASE WHEN {$isAdminCancelled} AND (DATE(cancelled_at) = '{$todayStr}' OR DATE(created_at) = '{$todayStr}') AND {$notCompanion} THEN 1 END) as today_admin_cancelled,
                    COUNT(CASE WHEN (DATE(created_at) = '{$todayStr}' OR DATE(transaction_date) = '{$todayStr}') AND (is_inspected = false OR is_inspected = 0 OR is_inspected IS NULL) AND cancelled_at IS NULL AND (transaction_type_id != 6 OR parent_transaction_id IS NULL) THEN 1 END) as today_pending_inspection,
                    COUNT(CASE WHEN (DATE(created_at) = '{$todayStr}' OR DATE(transaction_date) = '{$todayStr}') AND (is_inspected = true OR is_inspected = 1) AND (is_audited = false OR is_audited = 0 OR is_audited IS NULL) AND cancelled_at IS NULL AND (transaction_type_id != 6 OR parent_transaction_id IS NULL) THEN 1 END) as today_pending_audit,
                    COUNT(CASE WHEN (DATE(created_at) = '{$todayStr}' OR DATE(transaction_date) = '{$todayStr}') AND (is_audited = true OR is_audited = 1) AND (is_paid = false OR is_paid = 0 OR is_paid IS NULL) AND cancelled_at IS NULL AND (transaction_type_id != 6 OR parent_transaction_id IS NULL) THEN 1 END) as today_pending_payment,
                    COUNT(CASE WHEN (DATE(created_at) = '{$todayStr}' OR DATE(transaction_date) = '{$todayStr}') AND (is_paid = true OR is_paid = 1) AND (is_booklet_completed = false OR is_booklet_completed = 0 OR is_booklet_completed IS NULL) AND transaction_type_id IN (1, 2, 3, 4, 7) AND cancelled_at IS NULL THEN 1 END) as today_pending_booklet,
                    COUNT(CASE WHEN (DATE(created_at) = '{$todayStr}' OR DATE(transaction_date) = '{$todayStr}') AND (is_paid = true OR is_paid = 1) AND (is_booklet_completed = true OR is_booklet_completed = 1 OR transaction_type_id IN (5,6,8)) AND (is_submitted = false OR is_submitted = 0 OR is_submitted IS NULL) AND cancelled_at IS NULL AND (transaction_type_id != 6 OR parent_transaction_id IS NULL) THEN 1 END) as today_pending_submit,
                    COUNT(CASE WHEN (is_inspected = false OR is_inspected = 0 OR is_inspected IS NULL) AND cancelled_at IS NULL AND (transaction_type_id != 6 OR parent_transaction_id IS NULL) THEN 1 END) as pending_inspection,
                    COUNT(CASE WHEN (is_inspected = true OR is_inspected = 1) AND (is_audited = false OR is_audited = 0 OR is_audited IS NULL) AND cancelled_at IS NULL AND (transaction_type_id != 6 OR parent_transaction_id IS NULL) THEN 1 END) as pending_audit,
                    COUNT(CASE WHEN (is_audited = true OR is_audited = 1) AND (is_paid = false OR is_paid = 0 OR is_paid IS NULL) AND cancelled_at IS NULL AND (transaction_type_id != 6 OR parent_transaction_id IS NULL) THEN 1 END) as pending_payment,
                    COUNT(CASE WHEN (is_paid = true OR is_paid = 1) AND (is_booklet_completed = false OR is_booklet_completed = 0 OR is_booklet_completed IS NULL) AND transaction_type_id IN (1, 2, 3, 4, 7) AND cancelled_at IS NULL THEN 1 END) as pending_booklet,
                    COUNT(CASE WHEN (is_paid = true OR is_paid = 1) AND (is_booklet_completed = true OR is_booklet_completed = 1 OR transaction_type_id IN (5,6,8)) AND (is_submitted = false OR is_submitted = 0 OR is_submitted IS NULL) AND cancelled_at IS NULL AND (transaction_type_id != 6 OR parent_transaction_id IS NULL) THEN 1 END) as pending_submit,
                    COUNT(CASE WHEN (is_booklet_completed = true OR is_booklet_completed = 1) AND cancelled_at IS NULL THEN 1 END) as completed_booklets,
                    COUNT(CASE WHEN (is_booklet_completed = true OR is_booklet_completed = 1) AND end_date IS NOT NULL AND end_date < '{$todayStr}' AND cancelled_at IS NULL AND (is_cancelled IS NULL OR is_cancelled = false) AND transaction_type_id IN (1, 2, 3, 4, 7) AND NOT EXISTS (
                        SELECT 1 FROM transactions as t_newer 
                        WHERE t_newer.plate_number = transactions.plate_number 
                          AND t_newer.id > transactions.id 
                          AND t_newer.deleted_at IS NULL
                    ) THEN 1 END) as expired_booklets,
                    COUNT(CASE WHEN (is_returned = true OR is_returned = 1) AND (transaction_type_id != 6 OR parent_transaction_id IS NULL) THEN 1 END) as returned_count,
                    COUNT(CASE WHEN (no_nusraw_mrur IS NULL OR no_nusraw_mrur = '0' OR no_nusraw_mrur = '') THEN 1 END) as unreturned_mrur,
                    COUNT(CASE WHEN (is_booklet_completed = true OR is_booklet_completed = 1) AND end_date >= '{$todayStr}' AND cancelled_at IS NULL AND (is_cancelled IS NULL OR is_cancelled = false) AND transaction_type_id IN (1, 2, 3, 4, 7) AND NOT EXISTS (
                        SELECT 1 FROM transactions as t_newer 
                        WHERE t_newer.plate_number = transactions.plate_number 
                          AND t_newer.id > transactions.id 
                          AND t_newer.deleted_at IS NULL
                    ) THEN 1 END) as unexpired_booklets,
                    COUNT(CASE WHEN cancelled_at IS NOT NULL OR transaction_type_id = 5 THEN 1 END) as cancelled_booklets
                ")->first();

            $nowStart = now()->startOfDay();
            $expiredBookletsExact = Transaction::whereIn('transaction_type_id', [1, 2, 3, 4, 7])
                ->whereNotNull('end_date')
                ->whereNull('cancelled_at')
                ->where(function ($q) {
                    $q->whereNull('is_cancelled')->orWhere('is_cancelled', false);
                })
                ->whereNoNewerTransaction()
                ->where('end_date', '<', $nowStart)
                ->count();

            return [
                'todayDataEntry'     => (int)($stats->today_data_entry ?? 0),
                'todayInspected'     => (int)($stats->today_inspected ?? 0),
                'todayAudited'       => (int)($stats->today_audited ?? 0),
                'todayPaid'          => (int)($stats->today_paid ?? 0),
                'todayBooklets'      => (int)($stats->today_booklets ?? 0),
                'todayArchived'      => (int)($stats->today_archived ?? 0),
                'todayAdminCancelled' => (int)($stats->today_admin_cancelled ?? 0),
                'todayPendingInspection' => (int)($stats->today_pending_inspection ?? 0),
                'todayPendingAudit'      => (int)($stats->today_pending_audit ?? 0),
                'todayPendingPayment'    => (int)($stats->today_pending_payment ?? 0),
                'todayPendingBooklet'    => (int)($stats->today_pending_booklet ?? 0),
                'todayPendingSubmit'     => (int)($stats->today_pending_submit ?? 0),
                'pendingInspection'  => (int)($stats->pending_inspection ?? 0),
                'pendingAudit'       => (int)($stats->pending_audit ?? 0),
                'pendingPayment'     => (int)($stats->pending_payment ?? 0),
                'pendingBooklet'     => (int)($stats->pending_booklet ?? 0),
                'pendingSubmit'      => (int)($stats->pending_submit ?? 0),
                'completedBooklets'  => (int)($stats->completed_booklets ?? 0),
                'totalTransactions'  => (int)($stats->total_transactions ?? 0),
                'expiredBooklets'    => $expiredBookletsExact,
                'returnedCount'      => (int)($stats->returned_count ?? 0),
                'unreturnedMrur'     => (int)($stats->unreturned_mrur ?? 0),
                'unexpiredBooklets'  => (int)($stats->unexpired_booklets ?? 0),
                'cancelledBooklets'  => (int)($stats->cancelled_booklets ?? 0),
            ];
        });

        $todayDataEntryCount  = $pipelineData['todayDataEntry'];
        $todayInspectedCount  = $pipelineData['todayInspected'];
        $todayAuditedCount    = $pipelineData['todayAudited'];
        $todayPaidCount       = $pipelineData['todayPaid'];
        $todayBookletsCount   = $pipelineData['todayBooklets'];
        $todayArchivedCount   = $pipelineData['todayArchived'];
        $todayAdminCancelledCount = $pipelineData['todayAdminCancelled'] ?? 0;
        $todayPendingInspection = $pipelineData['todayPendingInspection'] ?? 0;
        $todayPendingAudit      = $pipelineData['todayPendingAudit'] ?? 0;
        $todayPendingPayment    = $pipelineData['todayPendingPayment'] ?? 0;
        $todayPendingBooklet    = $pipelineData['todayPendingBooklet'] ?? 0;
        $todayPendingSubmit     = $pipelineData['todayPendingSubmit'] ?? 0;
        $pendingInspection    = $pipelineData['pendingInspection'];
        $pendingAudit         = $pipelineData['pendingAudit'];
        $pendingPayment       = $pipelineData['pendingPayment'];
        $pendingBooklet       = $pipelineData['pendingBooklet'];
        $pendingSubmit        = $pipelineData['pendingSubmit'];
        $completedBooklets    = $pipelineData['completedBooklets'];
        $totalTransactions    = $pipelineData['totalTransactions'];
        $expiredBookletsCount = $pipelineData['expiredBooklets'];
        $returnedCount        = $pipelineData['returnedCount'];
        $unreturnedMrurCount   = $pipelineData['unreturnedMrur'];
        $unexpiredBookletsCount = $pipelineData['unexpiredBooklets'];
        $cancelledBookletsCount = $pipelineData['cancelledBooklets'];

        $isTodayOnlyDashboardRole = $user && !$user->isAdmin() && in_array($activeRole, ['inspector', 'auditor', 'cashier', 'booklet']);

        $returnedTransactions = $returnedCount > 0
            ? Transaction::withoutCompanionPledges()
                ->where('is_returned', true)
                ->when($isTodayOnlyDashboardRole, fn($q) => $q->where(fn($d) => $d->whereDate('created_at', today())->orWhereDate('transaction_date', today())))
                ->latest()
                ->take(10)
                ->get()
            : collect();
        if ($isTodayOnlyDashboardRole) {
            $returnedCount = $returnedTransactions->count();
        }

        // 3. Financial Metrics (STRICTLY FOR CASHIER & ADMIN ONLY! Single cached query)
        $canSeeMoney = $user && ($user->isAdmin() || $user->role === 'cashier');
        $showAllTimeCards = $user && ($user->isAdmin() || $user->role === 'archiver' || ($user->isAdmin() && $request->get('view') === 'archiver'));
        $totalIncome = 0;
        $todayIncome = 0;

        if ($canSeeMoney) {
            $finData = \Illuminate\Support\Facades\Cache::remember('dashboard_financials_v2_' . $todayStr, 60, function () use ($todayStr) {
                $notAdminCancelled = "((is_cancelled IS NULL OR is_cancelled = 0) AND (cancelled_at IS NULL OR cancellation_code = 'ACC-PUCHAL' OR cancelled_by = 'سیستەمی ئەکسس'))";
                $fin = DB::table('transactions')
                    ->whereNull('deleted_at')
                    ->selectRaw("
                        SUM(CASE WHEN (is_paid = true OR is_paid = 1) AND {$notAdminCancelled} THEN total_pay ELSE 0 END) as total_income,
                        SUM(CASE WHEN (is_paid = true OR is_paid = 1) AND {$notAdminCancelled} AND (DATE(paid_at) = '{$todayStr}' OR (paid_at IS NULL AND DATE(transaction_date) = '{$todayStr}')) THEN total_pay ELSE 0 END) as today_income
                    ")->first();
                return [
                    'total' => (float)($fin->total_income ?? 0),
                    'today' => (float)($fin->today_income ?? 0),
                ];
            });
            $totalIncome = $finData['total'];
            $todayIncome = $finData['today'];
        }

        // 4. Role-Specific Queues & Action Lists
        $pendingInspectionList = collect();
        $pendingAuditList      = collect();
        $pendingPaymentList    = collect();
        $recentPaidTodayList   = collect();
        $pendingBookletList    = collect();
        $pendingSubmitList     = collect();

        if ($user->isAdmin() || $activeRole === 'inspector' || $user->hasPermission('transactions.inspect')) {
            $pendingInspectionList = Transaction::with(['transactionType', 'carMake', 'plateType'])
                ->withoutCompanionPledges()
                ->where('is_inspected', false)
                ->whereNull('cancelled_at')
                ->when(!$user->isAdmin(), fn($q) => $q->where(fn($d) => $d->whereDate('created_at', today())->orWhereDate('transaction_date', today())))
                ->latest()
                ->take(8)
                ->get();
        }

        if ($user->isAdmin() || $activeRole === 'auditor' || $user->hasPermission('transactions.audit')) {
            $pendingAuditList = Transaction::with(['transactionType', 'carMake', 'plateType'])
                ->withoutCompanionPledges()
                ->where('is_inspected', true)
                ->where('is_audited', false)
                ->whereNull('cancelled_at')
                ->when(!$user->isAdmin(), fn($q) => $q->where(fn($d) => $d->whereDate('created_at', today())->orWhereDate('transaction_date', today())))
                ->latest()
                ->take(8)
                ->get();
        }

        if ($user->isAdmin() || $activeRole === 'cashier' || $user->hasPermission('transactions.pay')) {
            $pendingPaymentList = Transaction::with(['transactionType', 'carMake', 'plateType'])
                ->withoutCompanionPledges()
                ->where('is_audited', true)
                ->where('is_paid', false)
                ->whereNull('cancelled_at')
                ->when(!$user->isAdmin(), fn($q) => $q->where(fn($d) => $d->whereDate('created_at', today())->orWhereDate('transaction_date', today())))
                ->latest()
                ->take(8)
                ->get();

            $recentPaidTodayList = Transaction::with(['transactionType', 'carMake', 'plateType'])
                ->withoutCompanionPledges()
                ->where('is_paid', true)
                ->where(function ($q) {
                    $q->whereDate('paid_at', today())
                      ->orWhere(function ($sub) {
                          $sub->whereNull('paid_at')->whereDate('transaction_date', today());
                      });
                })
                ->latest()
                ->take(8)
                ->get();
        }

        if ($user->isAdmin() || $activeRole === 'booklet' || $user->hasPermission('transactions.complete_booklet')) {
            $pendingBookletList = Transaction::with(['transactionType', 'carMake', 'plateType'])
                ->withoutCompanionPledges()
                ->where('is_paid', true)
                ->where('is_booklet_completed', false)
                ->whereNull('cancelled_at')
                ->when(!$user->isAdmin(), fn($q) => $q->where(fn($d) => $d->whereDate('paid_at', today())->orWhereDate('transaction_date', today())->orWhereDate('created_at', today())))
                ->latest()
                ->take(8)
                ->get();
        }

        if ($user->isAdmin() || $activeRole === 'archiver' || $user->hasPermission('transactions.submit')) {
            $pendingSubmitList = Transaction::with(['transactionType', 'carMake', 'plateType'])
                ->withoutCompanionPledges()
                ->where('is_paid', true)
                ->where(function ($q) {
                    $q->where('is_booklet_completed', true)
                      ->orWhereIn('transaction_type_id', [5, 6, 8]);
                })
                ->where('is_submitted', false)
                ->whereNull('cancelled_at')
                ->latest()
                ->take(8)
                ->get();
        }

        // 5. Archiver Booklet Statistics by Date, Universal Search & Transaction Type (NO MONEY!)
        $allTxTypes = \Illuminate\Support\Facades\Cache::remember('all_transaction_types', 3600, fn() => TransactionType::all());
        $archiverFilter = $request->get('archiver_filter', 'today');
        $archiverFrom   = $request->get('from_date');
        $archiverTo     = $request->get('to_date');
        $archiverSearch = trim((string) ($request->get('archiver_search') ?? $request->get('boxfile') ?? ''));
        $archiverType   = $request->get('archiver_type');

        $archiverQuery = Transaction::query()->withoutCompanionPledges()->where('is_submitted', true)->whereNull('cancelled_at');

        $hasExplicitDateFilter = ($archiverFrom || $archiverTo);
        // If user is searching by text and didn't pick a custom date range, search across ALL time (don't trap inside default 'today')
        $effectiveArchiverFilter = ($archiverSearch !== '' && !$hasExplicitDateFilter && $archiverFilter === 'today')
            ? 'all'
            : $archiverFilter;

        if ($archiverFrom && $archiverTo) {
            $archiverQuery->whereBetween('submitted_at', [
                Carbon::parse($archiverFrom)->startOfDay(),
                Carbon::parse($archiverTo)->endOfDay(),
            ]);
        } elseif ($archiverFrom) {
            $archiverQuery->where('submitted_at', '>=', Carbon::parse($archiverFrom)->startOfDay());
        } elseif ($archiverTo) {
            $archiverQuery->where('submitted_at', '<=', Carbon::parse($archiverTo)->endOfDay());
        } elseif ($effectiveArchiverFilter === 'today') {
            $archiverQuery->whereDate('submitted_at', today());
        } elseif ($effectiveArchiverFilter === 'week') {
            $archiverQuery->whereBetween('submitted_at', [now()->startOfWeek(), now()->endOfWeek()]);
        } elseif ($effectiveArchiverFilter === 'month') {
            $archiverQuery->whereMonth('submitted_at', now()->month)->whereYear('submitted_at', now()->year);
        } // 'all' means all submitted

        if ($archiverSearch !== '') {
            // Normalize Kurdish/Arabic digits and letter variants (ک/ك, ی/ي/ى)
            $norm = strtr($archiverSearch, [
                '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
                '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
                '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
                '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
            ]);
            $kuVariant = str_replace(['ك', 'ي', 'ى'], ['ک', 'ی', 'ی'], $norm);
            $arVariant = str_replace(['ک', 'ی'], ['ك', 'ي'], $norm);
            $noSpaces  = preg_replace('/\s+/', '', $norm);

            $searchTerms = array_values(array_unique(array_filter([$archiverSearch, $norm, $kuVariant, $arVariant])));

            $archiverQuery->where(function ($q) use ($searchTerms, $noSpaces) {
                foreach ($searchTerms as $term) {
                    $q->orWhere('NO_boxfile', 'like', "%{$term}%")
                      ->orWhere('NO_boxfile_puchal', 'like', "%{$term}%")
                      ->orWhere('booklet_number', 'like', "%{$term}%")
                      ->orWhere('plate_number', 'like', "%{$term}%")
                      ->orWhere('chassis_number', 'like', "%{$term}%")
                      ->orWhere('visitor_name', 'like', "%{$term}%")
                      ->orWhere('visitor_name_eng', 'like', "%{$term}%")
                      ->orWhere('phone_number', 'like', "%{$term}%")
                      ->orWhere('barcode', 'like', "%{$term}%")
                      ->orWhereHas('carMake', function ($mq) use ($term) {
                          $mq->where('name_kurdish', 'like', "%{$term}%")
                             ->orWhere('name_english', 'like', "%{$term}%");
                      });
                }
                if ($noSpaces !== '') {
                    $q->orWhereRaw("REPLACE(COALESCE(plate_number, ''), ' ', '') LIKE ?", ["%{$noSpaces}%"])
                      ->orWhereRaw("REPLACE(COALESCE(chassis_number, ''), ' ', '') LIKE ?", ["%{$noSpaces}%"]);
                }
            });
        }

        if (!empty($archiverType)) {
            $archiverQuery->where('transaction_type_id', $archiverType);
        }

        $archiverFilter = $effectiveArchiverFilter;

        $archiverResults = ($archiverSearch !== '' || !empty($archiverType) || $archiverFrom || $archiverTo)
            ? (clone $archiverQuery)->with(['transactionType', 'carMake', 'plateType'])->orderByDesc('submitted_at')->take(50)->get()
            : collect();

        $archiverCountsRaw = (clone $archiverQuery)
            ->select('transaction_type_id', DB::raw('count(*) as count'))
            ->groupBy('transaction_type_id')
            ->pluck('count', 'transaction_type_id')
            ->toArray();

        $archiverTotalCount = (clone $archiverQuery)->count();

        // 6. General metrics for Admin overview
        $typeDistribution = TransactionType::withCount(['transactions' => fn($q) => $q->withoutCompanionPledges()])
            ->orderBy('transactions_count', 'desc')
            ->take(5)
            ->get();

        $recentTransactions = Transaction::with(['transactionType', 'trafficDirectorate', 'carMake'])
            ->withoutCompanionPledges()
            ->when(!$user->isAdmin() && in_array($activeRole, ['inspector', 'auditor', 'cashier', 'booklet']), function ($q) use ($activeRole) {
                $q->where(function ($d) {
                    $d->whereDate('created_at', today())
                      ->orWhereDate('transaction_date', today());
                });
                if ($activeRole === 'cashier') {
                    $q->where(function ($p) {
                        $p->where('is_audited', true)->orWhere('is_paid', true);
                    });
                }
            })
            ->latest()
            ->take(8)
            ->get();

        $recentLogs = ActivityLog::latest()->take(6)->get();

        $unpaidPrintedBookletsCount = Transaction::withoutCompanionPledges()
            ->where(function ($q) {
                $q->where('is_booklet_completed', true)->orWhere('is_booklet_completed', 1);
            })
            ->where(function ($q) {
                $q->whereNull('is_paid')->orWhere('is_paid', false)->orWhere('is_paid', 0);
            })
            ->whereNull('cancelled_at')
            ->count();

        return view('dashboard', compact(
            'activeRole',
            'canSeeMoney',
            'showAllTimeCards',
            'unpaidPrintedBookletsCount',
            'totalTransactions',
            'totalIncome',
            'todayIncome',
            'todayDataEntryCount',
            'todayInspectedCount',
            'todayAuditedCount',
            'todayPaidCount',
            'todayBookletsCount',
            'todayArchivedCount',
            'todayAdminCancelledCount',
            'todayPendingInspection',
            'todayPendingAudit',
            'todayPendingPayment',
            'todayPendingBooklet',
            'todayPendingSubmit',
            'pendingInspection',
            'pendingAudit',
            'pendingPayment',
            'pendingBooklet',
            'pendingSubmit',
            'completedBooklets',
            'expiredBookletsCount',
            'unreturnedMrurCount',
            'unexpiredBookletsCount',
            'cancelledBookletsCount',
            'returnedTransactions',
            'returnedCount',
            'pendingInspectionList',
            'pendingAuditList',
            'pendingPaymentList',
            'recentPaidTodayList',
            'pendingBookletList',
            'pendingSubmitList',
            'allTxTypes',
            'archiverFilter',
            'archiverFrom',
            'archiverTo',
            'archiverSearch',
            'archiverType',
            'archiverResults',
            'archiverCountsRaw',
            'archiverTotalCount',
            'typeDistribution',
            'recentTransactions',
            'recentLogs'
        ));
    }
}
