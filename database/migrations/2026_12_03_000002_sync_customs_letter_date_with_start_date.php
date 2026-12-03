<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Sync date_nusraw_gumrg with start_date for all records that have a customs letter number or date and a booklet start_date
        DB::table('transactions')
            ->whereNotNull('start_date')
            ->where(function ($q) {
                $q->where(function ($sub) {
                    $sub->whereNotNull('no_nusraw_gumrg')->where('no_nusraw_gumrg', '!=', '');
                })->orWhereNotNull('date_nusraw_gumrg');
            })
            ->update([
                'date_nusraw_gumrg' => DB::raw('start_date'),
            ]);
    }

    public function down(): void
    {
        // No destructive rollback
    }
};
