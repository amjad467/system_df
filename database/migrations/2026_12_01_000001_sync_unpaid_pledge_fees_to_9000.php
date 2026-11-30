<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('transaction_types')->where('id', 6)->update([
            'stamp_pay' => 4000,
            'form_pay' => 5000,
        ]);

        // Sync existing unpaid pledge transactions that were created with old 4000 form fee
        DB::table('transactions')
            ->where('transaction_type_id', 6)
            ->where('is_paid', false)
            ->update([
                'pay_stamp' => 4000,
                'pay_form' => 5000,
                'total_pay' => DB::raw('COALESCE(pay_amount_years, 0) + 4000 + 5000 + COALESCE(pay_fine, 0) + COALESCE(pay_inspection, 0)'),
            ]);
    }

    public function down(): void
    {
        // No destructive rollback needed for unpaid fee sync
    }
};
