<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Mark all Access-imported historical records (ACC-% / ئەکسس (کۆن)) as submitted/archived
        DB::table('transactions')
            ->where(function ($q) {
                $q->where('barcode', 'like', 'ACC-%')
                  ->orWhere('user_input', 'ئەکسس (کۆن)');
            })
            ->where(function ($q) {
                $q->whereNull('is_submitted')
                  ->orWhere('is_submitted', false);
            })
            ->update([
                'is_inspected' => true,
                'is_audited' => true,
                'is_paid' => true,
                'is_booklet_completed' => true,
                'is_pledge_completed' => true,
                'is_printed' => true,
                'is_submitted' => true,
                'submitted_by' => DB::raw("COALESCE(submitted_by, 'ئەکسس (کۆن)')"),
                'submitted_at' => DB::raw("COALESCE(submitted_at, transaction_date, created_at, CURRENT_TIMESTAMP)"),
            ]);
    }

    public function down(): void
    {
        // No destructive rollback
    }
};
