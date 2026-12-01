<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('transaction_types')->where('id', 6)->update([
            'stamp_pay' => 4000,
            'form_pay' => 4000,
        ]);

        // Sync existing unpaid pledge transactions to 4000 + 4000 = 8000
        DB::table('transactions')
            ->where('transaction_type_id', 6)
            ->where('is_paid', false)
            ->update([
                'pay_stamp' => 4000,
                'pay_form' => 4000,
                'total_pay' => DB::raw('COALESCE(pay_amount_years, 0) + 4000 + 4000 + COALESCE(pay_fine, 0) + COALESCE(pay_inspection, 0)'),
            ]);
    }

    public function down(): void
    {
        //
    }
};
