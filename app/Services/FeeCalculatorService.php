<?php

namespace App\Services;

use Carbon\Carbon;
use App\Models\TransactionType;

class FeeCalculatorService
{
    public static function calculate(int $transactionTypeId, int $numYears = 1, bool $isBus = false, ?string $customStartDate = null, ?string $customEndDate = null, bool $isAdditionalPledgeOnSameReceipt = false): array
    {
        $numYears = min(max($numYears, 1), 10); // Flexible duration limit
        
        $payYears = 0;
        $stamp = 4000;
        $form = 5000;
        $fine = 0;
        $inspection = 0;

        $txType = TransactionType::find($transactionTypeId);

        // Types without start/end validity dates: 5 (Cancellation), 8 (Inspection), 6 (Pledge Form)
        $isNoDateType = in_array($transactionTypeId, [5, 6, 8]) || ($txType && (
            str_contains($txType->name_kurdish, 'پووچەڵ') || 
            str_contains($txType->name_kurdish, 'پشکنین') || 
            str_contains($txType->name_kurdish, 'بەڵێننامە')
        ));

        if ($isNoDateType) {
            $startDate = null;
            $endDate = null;
        } else {
            $startDate = $customStartDate ? Carbon::parse($customStartDate) : Carbon::today();
            $endDate = $customEndDate ? Carbon::parse($customEndDate) : null;
        }

        // Pledge Form (Type 6):
        // 1st pledge: ڕەسمی تەسدیق (3,000) + ڕەسمی پوول (4,000) + ڕەسمی فۆڕم (5,000) = 12,000
        // Additional pledges on same receipt: ONLY ڕەسمی تەسدیق (3,000) per pledge; پوول و فۆڕم stay once!
        if ($transactionTypeId == 6 || ($txType && str_contains($txType->name_kurdish, 'بەڵێننامە'))) {
            $tasdiq = ($txType && (float)$txType->pledge_tasdiq_pay > 0) ? (float)$txType->pledge_tasdiq_pay : 3000;
            $payYears = $tasdiq;
            $stamp = $isAdditionalPledgeOnSameReceipt ? 0 : (($txType && (float)$txType->pledge_stamp_pay > 0) ? (float)$txType->pledge_stamp_pay : (($txType && (float)$txType->stamp_pay > 0) ? (float)$txType->stamp_pay : 4000));
            $form = $isAdditionalPledgeOnSameReceipt ? 0 : (($txType && (float)$txType->form_pay > 0) ? (float)$txType->form_pay : 5000);
            $fine = $txType ? (float)$txType->fine_pay : 0;
            $inspection = 0;
            $startDate = null;
            $endDate = null;
        } elseif ($txType) {
            $stamp = (float)$txType->stamp_pay;
            $form = (float)$txType->form_pay;
            $fine = (float)$txType->fine_pay;
            
            // Inspection applies to types 1, 2, 5, 8
            if (in_array($transactionTypeId, [1, 2, 5, 8])) {
                $busPay = is_numeric($txType->bus_inspection_pay) ? (float)$txType->bus_inspection_pay : 30000;
                $normalPay = is_numeric($txType->inspection_pay) ? (float)$txType->inspection_pay : 20000;
                $inspection = $isBus ? $busPay : $normalPay;
            } else {
                $inspection = 0;
            }

            // Only Issue Booklet (1) and Renew Booklet (2) multiply fee by years
            if (in_array($transactionTypeId, [1, 2])) {
                if ($numYears == 1) $payYears = (float)$txType->pay_1_year;
                elseif ($numYears == 2) $payYears = (float)$txType->pay_2_year;
                elseif ($numYears == 3) $payYears = (float)$txType->pay_3_year;
                else $payYears = (float)$txType->pay_1_year * $numYears;
            } else {
                $payYears = 0;
            }

            // For booklet types with validity (1, 2, 3, 4, 7), numYears sets end_date (minus 1 day)
            if (!$isNoDateType && $startDate) {
                $endDate = $startDate->copy()->addYears($numYears)->subDay();
            }
        } else {
            // Fallback rules
            switch ($transactionTypeId) {
                case 1: // New Issue
                case 2: // Renewal
                    if ($numYears == 1) $payYears = 80000;
                    elseif ($numYears == 2) $payYears = 120000;
                    elseif ($numYears == 3) $payYears = 140000;
                    else $payYears = 80000 * $numYears;

                    $stamp = 4000;
                    $form = 5000;
                    $fine = 0;
                    $inspection = $isBus ? 30000 : 20000;
                    $endDate = $startDate ? $startDate->copy()->addYears($numYears)->subDay() : null;
                    break;

                case 3: // Name Change
                case 4: // Booklet Replacement
                    $stamp = 4000;
                    $form = 5000;
                    $fine = 25000;
                    $payYears = 0;
                    $inspection = 0;
                    $endDate = $startDate ? $startDate->copy()->addYears($numYears)->subDay() : null;
                    break;

                case 7: // Name & Replacement Combined
                    $stamp = 4000;
                    $form = 5000;
                    $fine = 50000;
                    $payYears = 0;
                    $inspection = 0;
                    $endDate = $startDate ? $startDate->copy()->addYears($numYears)->subDay() : null;
                    break;

                case 5: // Cancellation
                    $stamp = 4000;
                    $form = 5000;
                    $fine = 0;
                    $inspection = $isBus ? 30000 : 20000;
                    $payYears = 0;
                    $startDate = null;
                    $endDate = null;
                    break;

                case 6: // Pledge Form
                    $payYears = 3000;
                    $stamp = $isAdditionalPledgeOnSameReceipt ? 0 : 4000;
                    $form = $isAdditionalPledgeOnSameReceipt ? 0 : 5000;
                    $fine = 0;
                    $inspection = 0;
                    $startDate = null;
                    $endDate = null;
                    break;

                case 8: // Inspection
                    $stamp = 4000;
                    $form = 5000;
                    $fine = 0;
                    $inspection = $isBus ? 30000 : 20000;
                    $payYears = 0;
                    $startDate = null;
                    $endDate = null;
                    break;
            }
        }

        $totalPay = $payYears + $stamp + $form + $fine + $inspection;

        return [
            'num_years' => $isNoDateType ? 0 : $numYears,
            'pay_amount_years' => $payYears,
            'pay_stamp' => $stamp,
            'pay_form' => $form,
            'pay_fine' => $fine,
            'pay_inspection' => $inspection,
            'total_pay' => $totalPay,
            'start_date' => $startDate ? $startDate->toDateString() : null,
            'end_date' => $endDate ? $endDate->toDateString() : null,
        ];
    }
}
