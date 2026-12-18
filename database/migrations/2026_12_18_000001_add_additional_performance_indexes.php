<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('transactions')) {
            return;
        }

        Schema::table('transactions', function (Blueprint $table) {
            $columns = [
                'end_date' => 'idx_tx_end_date',
                'transaction_type_id' => 'idx_tx_type_id',
                'no_nusraw_mrur' => 'idx_tx_mrur',
                'no_nusraw_gumrg' => 'idx_tx_gumrg',
                'is_cancelled' => 'idx_tx_is_cancelled',
                'deleted_at' => 'idx_tx_deleted_at',
            ];

            foreach ($columns as $column => $indexName) {
                try {
                    if (Schema::hasColumn('transactions', $column)) {
                        $table->index($column, $indexName);
                    }
                } catch (\Throwable $e) {
                    // Ignore if index already exists
                }
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('transactions')) {
            return;
        }

        Schema::table('transactions', function (Blueprint $table) {
            foreach (['idx_tx_end_date', 'idx_tx_type_id', 'idx_tx_mrur', 'idx_tx_gumrg', 'idx_tx_is_cancelled', 'idx_tx_deleted_at'] as $index) {
                try {
                    $table->dropIndex($index);
                } catch (\Throwable $e) {
                    // Ignore if missing
                }
            }
        });
    }
};
