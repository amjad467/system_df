<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Set Pledge (بەڵێننامە) rates: ڕەسمی تەسدیق = 3,000, پوول = 4,000, فۆڕم = 5,000
        DB::table('transaction_types')
            ->where('id', 6)
            ->orWhere('name_kurdish', 'like', '%بەڵێننامە%')
            ->update([
                'pledge_tasdiq_pay' => 3000,
                'pledge_stamp_pay' => 4000,
                'stamp_pay' => 4000,
                'form_pay' => 5000,
            ]);

        // Update unpaid Type 6 pledges
        $unpaidPledges = DB::table('transactions')
            ->where('transaction_type_id', 6)
            ->where(function ($q) {
                $q->whereNull('is_paid')->orWhere('is_paid', false);
            })
            ->whereNull('deleted_at')
            ->get();

        foreach ($unpaidPledges as $p) {
            $fine = (float)($p->pay_fine ?? 0);
            $hasPrimarySibling = false;
            if ($p->is_guarantor_pledge && $p->parent_transaction_id) {
                $hasPrimarySibling = DB::table('transactions')
                    ->where('parent_transaction_id', $p->parent_transaction_id)
                    ->where('transaction_type_id', 6)
                    ->where('is_guarantor_pledge', false)
                    ->whereNull('deleted_at')
                    ->exists();
            }

            if ($hasPrimarySibling) {
                // Additional pledge on same receipt: ONLY tasdiq (3,000)
                DB::table('transactions')->where('id', $p->id)->update([
                    'pay_amount_years' => 3000,
                    'pay_stamp' => 0,
                    'pay_form' => 0,
                    'total_pay' => 3000 + $fine,
                ]);
            } else {
                // Single/primary pledge: tasdiq (3,000) + stamp (4,000) + form (5,000) = 12,000
                DB::table('transactions')->where('id', $p->id)->update([
                    'pay_amount_years' => 3000,
                    'pay_stamp' => 4000,
                    'pay_form' => 5000,
                    'total_pay' => 12000 + $fine,
                ]);
            }
        }
    }

    public function down(): void
    {
        // No destructive rollback
    }
};
