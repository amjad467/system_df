<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionType;
use App\Services\KurdishNumberToWords;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AccountingReportController extends Controller
{
    public function index(Request $request)
    {
        if (!auth()->user()->hasPermission('reports.accounting_66')) {
            return redirect()->route('dashboard')->with('error', 'دەسەڵاتی بینینی ڕاپۆرتی محاسبة ٦٦ت نییە بەپێی پێرمشنەکان!');
        }

        $data = $this->prepareReportData($request);
        $transactionTypes = TransactionType::select('id', 'name_kurdish')->get();

        return view('transactions.accounting_report', array_merge($data, [
            'transactionTypes' => $transactionTypes,
        ]));
    }

    public function print(Request $request)
    {
        if (!auth()->user()->hasPermission('reports.accounting_66')) {
            return redirect()->route('dashboard')->with('error', 'دەسەڵاتی چاپی محاسبة ٦٦ت نییە بەپێی پێرمشنەکان!');
        }

        $data = $this->prepareReportData($request);
        return view('transactions.print_accounting_report', $data);
    }

    public function exportCsv(Request $request)
    {
        if (!auth()->user()->hasPermission('reports.accounting_export')) {
            return redirect()->route('dashboard')->with('error', 'دەسەڵاتی داگرتنی داتای محاسبة ٦٦ت نییە بەپێی پێرمشنەکان!');
        }
        $data = $this->prepareReportData($request);
        $transactions = $data['transactions'];

        $filename = 'accounting_66_report_' . date('Y_m_d_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($transactions, $data) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM for Excel Arabic/Kurdish support
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($handle, ['ڕاپۆرتی ژمێریاری محاسبة ٦٦ - بەڕێوەبەرایەتی گومرگی سلێمانی']);
            fputcsv($handle, ["بەرواری دەرهێنان: " . now()->format('Y-m-d H:i')]);
            fputcsv($handle, ["لە پسولەی: " . ($data['receiptFrom'] ?? 'سەرەتا') . " بۆ: " . ($data['receiptTo'] ?? 'کۆتایی')]);
            fputcsv($handle, []);

            fputcsv($handle, [
                'ز',
                'ناوی لێوەوەرگیراو',
                'ژ. پسولە',
                'جۆری مامەڵە',
                'بڕی ساڵ',
                'بەروار',
                'رەسم',
                'ڕەسمی تەسدیق',
                'اجور',
                'پول',
                'فۆرم',
                'کۆی گشتی',
                'دۆخ',
            ]);

            foreach ($transactions as $index => $tx) {
                $isCanc = $tx->isAdminCancelled();
                $isPledge = ((int)$tx->transaction_type_id === 6);
                fputcsv($handle, [
                    $index + 1,
                    $tx->visitor_name,
                    $tx->receipt_37a_number ?? '-',
                    trim(str_replace(['(نوێ)', '（نوێ）', '( نوێ )', 'نوێ'], '', $tx->transactionType->name_kurdish ?? '-')),
                    $tx->num_years ?? 1,
                    $tx->display_date,
                    $isPledge ? 0 : ($tx->pay_amount_years ?? 0),
                    $isPledge ? ($tx->pay_amount_years ?? 0) : 0,
                    $tx->pay_inspection ?? 0,
                    $tx->pay_stamp ?? 0,
                    $tx->pay_form ?? 0,
                    $tx->total_pay ?? 0,
                    $isCanc ? 'پووچەڵکراوەتەوە' : 'پارەدراوە',
                ]);
            }

            fputcsv($handle, []);
            fputcsv($handle, ['کورتەی دارایی']);
            fputcsv($handle, ['کۆی پسولەکان', $data['totalReceiptsCount']]);
            fputcsv($handle, ['پسولەی پوچەڵکراو', $data['cancelledCount']]);
            fputcsv($handle, ['پسولەی پارەی وەرگیراو', $data['paidCount']]);
            fputcsv($handle, ['کۆی رەسم', $data['totalRasm']]);
            fputcsv($handle, ['کۆی ڕەسمی تەسدیق', $data['totalTasdiq']]);
            fputcsv($handle, ['کۆی پوول', $data['totalPul']]);
            fputcsv($handle, ['کۆی فۆرم', $data['totalForm']]);
            fputcsv($handle, ['کۆی داهات', $data['totalDahat']]);
            fputcsv($handle, ['اجورکشف', $data['totalInspection']]);
            fputcsv($handle, ['کۆی امانات', $data['totalAmanat']]);
            fputcsv($handle, ['کۆی گشتی بە ژمارە', $data['grandTotal']]);
            fputcsv($handle, ['کۆی گشتی بە نووسین', $data['grandTotalWords']]);

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function prepareReportData(Request $request): array
    {
        @ini_set('memory_limit', '512M');

        // Only include transactions that have been paid AND have an issued 37-A receipt
        // (Cancelled transactions that had a receipt issued stay visible in the list, but their amounts are excluded from totals)
        $query = Transaction::select([
                'id', 'visitor_name', 'plate_number', 'receipt_37a_number', 'transaction_type_id',
                'num_years', 'transaction_date', 'paid_at', 'created_at',
                'pay_amount_years', 'pay_inspection', 'pay_stamp', 'pay_form', 'total_pay',
                'is_paid', 'is_cancelled', 'cancelled_at', 'cancellation_reason', 'cancellation_code', 'cancelled_by'
            ])
            ->with([
                'transactionType:id,name_kurdish',
            ])
            ->where('is_paid', true)
            ->whereNotNull('receipt_37a_number')
            ->where('receipt_37a_number', '!=', '');

        // 1. Helper function to normalize Eastern Arabic / Persian / Kurdish numerals to ASCII 0-9
        $normalizeNum = function ($val) {
            if ($val === null || $val === '') return '';
            $eastern = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩', '۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
            $western = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9', '0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
            return str_replace($eastern, $western, (string)$val);
        };

        // 2. Date Filtering Logic
        $preset = $request->get('preset', '');
        $ignoreDate = $request->boolean('ignore_date');
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');
        $dateType = $request->get('date_type', 'any'); // 'any', 'paid_at', 'transaction_date'
        $singleNumRaw = $request->get('single_number');
        $numFromRaw = $request->get('num_from', $request->get('receipt_from'));
        $numToRaw = $request->get('num_to', $request->get('receipt_to'));
        $searchTerm = $request->get('search');

        // Default to 'today' if no filter or search has been specified, to avoid memory exhaustion
        if (empty($preset) && !$ignoreDate && empty($dateFrom) && empty($dateTo) && empty($singleNumRaw) && empty($numFromRaw) && empty($numToRaw) && empty($searchTerm)) {
            $preset = 'today';
        }

        if ($ignoreDate || $preset === 'all') {
            $dateFrom = null;
            $dateTo = null;
            if ($ignoreDate && empty($preset)) {
                $preset = 'all';
            }
        }

        // Quick presets calculate exact start/end dates if not manually overridden
        if ($preset && $preset !== 'all' && !$ignoreDate && empty($dateFrom) && empty($dateTo)) {
            if ($preset === 'today') {
                $dateFrom = Carbon::today()->toDateString();
                $dateTo = Carbon::today()->toDateString();
            } elseif ($preset === 'yesterday') {
                $dateFrom = Carbon::yesterday()->toDateString();
                $dateTo = Carbon::yesterday()->toDateString();
            } elseif ($preset === 'this_week') {
                $dateFrom = Carbon::now()->startOfWeek()->toDateString();
                $dateTo = Carbon::now()->endOfWeek()->toDateString();
            } elseif ($preset === 'last_week') {
                $lastW = Carbon::now()->subWeek();
                $dateFrom = $lastW->startOfWeek()->toDateString();
                $dateTo = $lastW->endOfWeek()->toDateString();
            } elseif ($preset === 'this_month') {
                $dateFrom = Carbon::now()->startOfMonth()->toDateString();
                $dateTo = Carbon::now()->endOfMonth()->toDateString();
            } elseif ($preset === 'last_month') {
                $lastM = Carbon::now()->subMonth();
                $dateFrom = $lastM->startOfMonth()->toDateString();
                $dateTo = $lastM->endOfMonth()->toDateString();
            } elseif ($preset === 'last_6_months') {
                $dateFrom = Carbon::now()->subMonthsNoOverflow(6)->toDateString();
                $dateTo = Carbon::today()->toDateString();
            } elseif ($preset === 'this_year') {
                $dateFrom = Carbon::now()->startOfYear()->toDateString();
                $dateTo = Carbon::now()->endOfYear()->toDateString();
            } elseif ($preset === 'last_year') {
                $lastY = Carbon::now()->subYear();
                $dateFrom = $lastY->startOfYear()->toDateString();
                $dateTo = $lastY->endOfYear()->toDateString();
            }
        }

        // Auto-swap dates if from > to
        if (!empty($dateFrom) && !empty($dateTo) && $dateFrom > $dateTo) {
            $tmp = $dateFrom;
            $dateFrom = $dateTo;
            $dateTo = $tmp;
        }

        $activePreset = $preset;
        if (!empty($dateFrom) || !empty($dateTo)) {
            $startDate = $dateFrom ?: '2000-01-01';
            $endDate = $dateTo ?: '2099-12-31';

            if ($dateType === 'paid_at') {
                $query->where(function($q) use ($startDate, $endDate) {
                    $q->whereBetween('paid_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
                      ->orWhere(function($sub) use ($startDate, $endDate) {
                          $sub->whereNull('paid_at')
                              ->whereBetween('transaction_date', [$startDate, $endDate]);
                      });
                });
            } elseif ($dateType === 'transaction_date') {
                $query->whereBetween('transaction_date', [$startDate, $endDate]);
            } else {
                // 'any' (Default): Matches if either transaction_date OR paid_at is in range
                $query->where(function($q) use ($startDate, $endDate) {
                    $q->whereBetween('transaction_date', [$startDate, $endDate])
                      ->orWhereBetween('paid_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
                });
            }
        }

        // 3. Status Filter: all, paid, cancelled
        $status = $request->get('status', 'all');
        if ($status === 'paid') {
            $query->where(function($q) {
                $q->where(function ($sub) {
                    $sub->whereNull('cancelled_at')
                        ->where(function($s2) {
                            $s2->where('is_cancelled', false)->orWhereNull('is_cancelled');
                        });
                })->orWhere('cancellation_code', 'ACC-PUCHAL')
                  ->orWhere('cancelled_by', 'سیستەمی ئەکسس');
            });
        } elseif ($status === 'cancelled') {
            $query->where(function($q) {
                $q->whereNotNull('cancelled_at')
                  ->orWhere('is_cancelled', true);
            })->where(function ($q) {
                $q->whereNull('cancellation_code')->orWhere('cancellation_code', '!=', 'ACC-PUCHAL');
            })->where(function ($q) {
                $q->whereNull('cancelled_by')->orWhere('cancelled_by', '!=', 'سیستەمی ئەکسس');
            });
        }

        // 4. Transaction Type Filter
        if ($request->filled('transaction_type_id')) {
            $query->where('transaction_type_id', $request->transaction_type_id);
        }

        // 5. General Search Term (Name, Plate, Receipt, Barcode, Chassis)
        if ($request->filled('search')) {
            $rawTerm = trim($request->search);
            $normTerm = trim($normalizeNum($rawTerm));
            $query->where(function ($q) use ($rawTerm, $normTerm) {
                $q->where('visitor_name', 'like', "%{$rawTerm}%")
                  ->orWhere('visitor_name_eng', 'like', "%{$rawTerm}%")
                  ->orWhere('receipt_37a_number', 'like', "%{$normTerm}%")
                  ->orWhere('plate_number', 'like', "%{$rawTerm}%")
                  ->orWhere('plate_number', 'like', "%{$normTerm}%")
                  ->orWhere('barcode', 'like', "%{$normTerm}%")
                  ->orWhere('chassis_number', 'like', "%{$normTerm}%");
            });
        }

        // 6. Number Filtering (Single Number & Number Range, Supports Eastern and Western Digits)
        $numberType = $request->get('number_type', 'auto'); // 'auto', 'receipt', 'sequence'
        $singleNumRaw = $request->get('single_number');
        $numFromRaw = $request->get('num_from', $request->get('receipt_from'));
        $numToRaw = $request->get('num_to', $request->get('receipt_to'));

        $singleNum = null;
        if ($singleNumRaw !== null && $singleNumRaw !== '') {
            $d = preg_replace('/\D/', '', $normalizeNum($singleNumRaw));
            if ($d !== '') $singleNum = (int)$d;
        }

        $numFrom = null;
        $numTo = null;

        if ($numFromRaw !== null && $numFromRaw !== '') {
            $d = preg_replace('/\D/', '', $normalizeNum($numFromRaw));
            if ($d !== '') $numFrom = (int)$d;
        }
        if ($numToRaw !== null && $numToRaw !== '') {
            $d = preg_replace('/\D/', '', $normalizeNum($numToRaw));
            if ($d !== '') $numTo = (int)$d;
        }

        // Auto-swap min and max if entered in reverse
        if ($numFrom !== null && $numTo !== null && $numFrom > $numTo) {
            $temp = $numFrom;
            $numFrom = $numTo;
            $numTo = $temp;
        }

        // Pre-filter in SQL so single-number and range searches never load the entire table into PHP
        if ($singleNum !== null) {
            if ($numberType === 'sequence') {
                $query->where('id', $singleNum);
            } else {
                $singleStr = (string)$singleNum;
                $easternSingle = str_replace(
                    ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'],
                    ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'],
                    $singleStr
                );
                $query->where(function ($q) use ($singleStr, $easternSingle, $singleNum, $numberType) {
                    $q->where('receipt_37a_number', $singleStr)
                      ->orWhere('receipt_37a_number', $easternSingle)
                      ->orWhere('receipt_37a_number', 'like', "%{$singleStr}%")
                      ->orWhere('receipt_37a_number', 'like', "%{$easternSingle}%");
                    if ($numberType === 'auto') {
                        $q->orWhere('id', $singleNum);
                    }
                });
            }
        } elseif ($numFrom !== null || $numTo !== null) {
            $minNum = $numFrom ?? 0;
            $maxNum = $numTo ?? 999999999;

            if ($numberType === 'sequence') {
                $query->whereBetween('id', [$minNum, $maxNum]);
            } else {
                $castType = DB::getDriverName() === 'sqlite' ? 'INTEGER' : 'UNSIGNED';
                $query->where(function ($q) use ($minNum, $maxNum, $castType, $numberType) {
                    $q->whereRaw("CAST(receipt_37a_number AS {$castType}) BETWEEN ? AND ?", [$minNum, $maxNum]);
                    if ($numberType === 'auto') {
                        $q->orWhere(function ($sub) use ($minNum, $maxNum) {
                            $sub->where(function ($r) {
                                    $r->whereNull('receipt_37a_number')->orWhere('receipt_37a_number', '');
                                })
                                ->whereBetween('id', [$minNum, $maxNum]);
                        });
                    }
                });
            }
        }

        $rawCollection = $query->get();

        // Parse formatted display date and natural numeric receipt (fast string slicing avoids Carbon::parse overhead)
        $eastern = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩', '۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
        $western = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9', '0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $rawCollection->each(function ($tx) use ($eastern, $western) {
            $dateObj = $tx->paid_at ?? $tx->transaction_date ?? $tx->created_at;
            if ($dateObj instanceof \DateTimeInterface) {
                $tx->display_date = $dateObj->format('Y-m-d');
            } elseif ($dateObj) {
                $tx->display_date = substr((string)$dateObj, 0, 10);
            } else {
                $tx->display_date = '';
            }

            $cleanReceipt = str_replace($eastern, $western, (string)$tx->receipt_37a_number);
            $digits = preg_replace('/\D/', '', $cleanReceipt);
            $tx->receipt_num_numeric = $digits !== '' ? (int)$digits : null;
        });

        // Apply Single Number Exact Filter (if specified)
        if ($singleNum !== null) {
            $rawCollection = $rawCollection->filter(function ($tx) use ($singleNum, $numberType) {
                $receiptMatch = ($tx->receipt_num_numeric !== null && $tx->receipt_num_numeric === $singleNum);
                $seqMatch = ((int)$tx->id === $singleNum);

                if ($numberType === 'receipt') {
                    return $receiptMatch;
                } elseif ($numberType === 'sequence') {
                    return $seqMatch;
                } else {
                    return ($tx->receipt_num_numeric !== null) ? $receiptMatch : $seqMatch;
                }
            });
        }

        // Apply Number Range Filter
        if ($numFrom !== null || $numTo !== null) {
            $minNum = $numFrom ?? 0;
            $maxNum = $numTo ?? PHP_INT_MAX;

            $rawCollection = $rawCollection->filter(function ($tx) use ($minNum, $maxNum, $numberType) {
                $receiptMatch = false;
                if ($tx->receipt_num_numeric !== null) {
                    $receiptMatch = ($tx->receipt_num_numeric >= $minNum && $tx->receipt_num_numeric <= $maxNum);
                }
                $seqMatch = ($tx->id >= $minNum && $tx->id <= $maxNum);

                if ($numberType === 'receipt') {
                    return $receiptMatch;
                } elseif ($numberType === 'sequence') {
                    return $seqMatch;
                } else { // 'auto'
                    return ($tx->receipt_num_numeric !== null) ? $receiptMatch : $seqMatch;
                }
            });
        }

        // Group/Merge rows that share the exact same 37-A receipt number (e.g. primary pledge + guarantor pledge on one receipt)
        $grouped = collect();
        $byReceipt = [];
        foreach ($rawCollection as $tx) {
            $rcptKey = trim((string)($tx->receipt_37a_number ?? ''));
            if ($rcptKey === '') {
                $grouped->push($tx);
                continue;
            }
            if (!isset($byReceipt[$rcptKey])) {
                // Clone numeric totals cleanly so we don't mutate cached attributes unexpectedly
                $tx->pay_amount_years = (float)($tx->pay_amount_years ?? 0);
                $tx->pay_inspection = (float)($tx->pay_inspection ?? 0);
                $tx->pay_stamp = (float)($tx->pay_stamp ?? 0);
                $tx->pay_form = (float)($tx->pay_form ?? 0);
                $tx->total_pay = (float)($tx->total_pay ?? 0);
                $byReceipt[$rcptKey] = $tx;
                $grouped->push($tx);
            } else {
                $main = $byReceipt[$rcptKey];
                $main->pay_amount_years += (float)($tx->pay_amount_years ?? 0);
                $main->pay_inspection += (float)($tx->pay_inspection ?? 0);
                $main->pay_stamp += (float)($tx->pay_stamp ?? 0);
                $main->pay_form += (float)($tx->pay_form ?? 0);
                $main->total_pay += (float)($tx->total_pay ?? 0);
                // Only keep cancelled if ALL rows on this receipt are admin-cancelled
                if (!$tx->isAdminCancelled()) {
                    $main->is_cancelled = false;
                    $main->cancelled_at = null;
                }
            }
        }
        $rawCollection = $grouped;

        // Sort items sequentially by payment receipt number (smallest to largest) unless sequence ID sort is requested
        if ($numberType === 'sequence') {
            $rawCollection = $rawCollection->sortBy([
                ['id', 'asc'],
            ]);
        } else {
            $rawCollection = $rawCollection->sort(function ($a, $b) {
                $cmp = ($a->receipt_num_numeric ?? PHP_INT_MAX) <=> ($b->receipt_num_numeric ?? PHP_INT_MAX);
                return $cmp !== 0 ? $cmp : ($a->id <=> $b->id);
            });
        }

        $transactions = $rawCollection->values();

        // Calculate Accounting 66 Summaries
        $totalReceiptsCount = $transactions->count();
        $cancelledCount = 0;
        $paidCount = 0;

        $totalRasm = 0;
        $totalTasdiq = 0;
        $totalPul = 0;
        $totalForm = 0;
        $totalPulNormal = 0;
        $totalFormNormal = 0;
        $totalPledgePul = 0;
        $totalPledgeTasdiq = 0;
        $totalInspection = 0;
        $grandTotal = 0;

        foreach ($transactions as $tx) {
            $isCancelled = $tx->isAdminCancelled();
            if ($isCancelled) {
                $cancelledCount++;
            } else {
                $paidCount++;
                $txPul = (float)$tx->pay_stamp;
                $txForm = (float)$tx->pay_form;
                $isPledgeTx = ((int)$tx->transaction_type_id === 6);

                if ($isPledgeTx) {
                    $totalTasdiq += (float)$tx->pay_amount_years;
                    $totalPledgePul += $txPul;
                    $totalPledgeTasdiq += $txForm;
                } else {
                    $totalRasm += (float)$tx->pay_amount_years;
                    $totalPulNormal += $txPul;
                    $totalFormNormal += $txForm;
                }
                $totalPul += $txPul;
                $totalForm += $txForm;
                $totalInspection += (float)$tx->pay_inspection;
                $grandTotal += (float)$tx->total_pay;
            }
        }

        $totalDahat = $totalRasm + $totalTasdiq + $totalPul + $totalForm;
        $totalAmanat = $totalInspection;

        if ($grandTotal == 0 && ($totalDahat > 0 || $totalInspection > 0)) {
            $grandTotal = $totalDahat + $totalInspection + $totalAmanat;
        }

        $grandTotalWords = KurdishNumberToWords::convert($grandTotal);

        // Detect default display range for print header
        $receiptFrom = $numFrom ?? $singleNum;
        $receiptTo = $numTo ?? $singleNum;

        if (empty($receiptFrom) && empty($receiptTo) && $transactions->isNotEmpty()) {
            $numericReceipts = $transactions->pluck('receipt_num_numeric')->filter()->values();
            if ($numericReceipts->isNotEmpty()) {
                $receiptFrom = $numericReceipts->min();
                $receiptTo = $numericReceipts->max();
            } else {
                $receiptFrom = 1;
                $receiptTo = $transactions->count();
            }
        }

        return [
            'transactions' => $transactions,
            'totalReceiptsCount' => $totalReceiptsCount,
            'cancelledCount' => $cancelledCount,
            'paidCount' => $paidCount,
            'totalRasm' => $totalRasm,
            'totalTasdiq' => $totalTasdiq,
            'totalPul' => $totalPul,
            'totalForm' => $totalForm,
            'totalPulNormal' => $totalPulNormal,
            'totalFormNormal' => $totalFormNormal,
            'totalPledgePul' => $totalPledgePul,
            'totalPledgeTasdiq' => $totalPledgeTasdiq,
            'totalDahat' => $totalDahat,
            'totalInspection' => $totalInspection,
            'totalAmanat' => $totalAmanat,
            'grandTotal' => $grandTotal,
            'grandTotalWords' => $grandTotalWords,
            'receiptFrom' => $receiptFrom,
            'receiptTo' => $receiptTo,
            'singleNumber' => $singleNumRaw,
            'ignoreDate' => $ignoreDate,
            'numFrom' => $numFromRaw,
            'numTo' => $numToRaw,
            'numberType' => $numberType,
            'activePreset' => $activePreset,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'dateType' => $dateType,
            'status' => $status,
            'search' => $request->get('search', ''),
            'transactionTypeId' => $request->get('transaction_type_id', ''),
        ];
    }
}
