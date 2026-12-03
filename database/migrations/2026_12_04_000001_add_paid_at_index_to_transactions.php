<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('transactions')) {
            return;
        }

        Schema::table('transactions', function (Blueprint $table) {
            try {
                if (Schema::hasColumn('transactions', 'paid_at')) {
                    $table->index('paid_at', 'idx_tx_paid_at');
                }
            } catch (\Throwable $e) {
                // Ignore if index already exists
            }

            try {
                if (Schema::hasColumn('transactions', 'total_pay')) {
                    $table->index('total_pay', 'idx_tx_total_pay');
                }
            } catch (\Throwable $e) {
                // Ignore if index already exists
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('transactions')) {
            return;
        }

        Schema::table('transactions', function (Blueprint $table) {
            try {
                $table->dropIndex('idx_tx_paid_at');
            } catch (\Throwable $e) {}
            try {
                $table->dropIndex('idx_tx_total_pay');
            } catch (\Throwable $e) {}
        });
    }
};
