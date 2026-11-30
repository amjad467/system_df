<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            if (!Schema::hasColumn('transactions', 'has_guarantor')) {
                $table->boolean('has_guarantor')->default(false)->after('is_booklet_lost');
            }
            if (!Schema::hasColumn('transactions', 'is_guarantor_pledge')) {
                $table->boolean('is_guarantor_pledge')->default(false)->after('has_guarantor');
            }
            if (!Schema::hasColumn('transactions', 'citizen_country')) {
                $table->string('citizen_country')->nullable()->after('address');
            }
            if (!Schema::hasColumn('transactions', 'guarantor_name')) {
                $table->string('guarantor_name')->nullable()->after('citizen_country');
            }
            if (!Schema::hasColumn('transactions', 'guarantor_passport_number')) {
                $table->string('guarantor_passport_number')->nullable()->after('guarantor_name');
            }
            if (!Schema::hasColumn('transactions', 'guarantor_passport_issue_date')) {
                $table->date('guarantor_passport_issue_date')->nullable()->after('guarantor_passport_number');
            }
            if (!Schema::hasColumn('transactions', 'guarantor_passport_issue_place')) {
                $table->string('guarantor_passport_issue_place')->nullable()->after('guarantor_passport_issue_date');
            }
            if (!Schema::hasColumn('transactions', 'guarantor_address')) {
                $table->string('guarantor_address')->nullable()->after('guarantor_passport_issue_place');
            }
            if (!Schema::hasColumn('transactions', 'guarantor_phone')) {
                $table->string('guarantor_phone')->nullable()->after('guarantor_address');
            }
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $cols = [
                'has_guarantor',
                'is_guarantor_pledge',
                'citizen_country',
                'guarantor_name',
                'guarantor_passport_number',
                'guarantor_passport_issue_date',
                'guarantor_passport_issue_place',
                'guarantor_address',
                'guarantor_phone',
            ];
            foreach ($cols as $col) {
                if (Schema::hasColumn('transactions', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
