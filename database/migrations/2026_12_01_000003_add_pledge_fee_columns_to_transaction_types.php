<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaction_types', function (Blueprint $table) {
            if (!Schema::hasColumn('transaction_types', 'pledge_stamp_pay')) {
                $table->decimal('pledge_stamp_pay', 12, 2)->default(0)->after('form_pay');
            }
            if (!Schema::hasColumn('transaction_types', 'pledge_tasdiq_pay')) {
                $table->decimal('pledge_tasdiq_pay', 12, 2)->default(0)->after('pledge_stamp_pay');
            }
        });

        $pledge = DB::table('transaction_types')->where('id', 6)->first();
        $stampVal = ($pledge && (float)$pledge->stamp_pay > 0) ? (float)$pledge->stamp_pay : 4000;
        $tasdiqVal = ($pledge && (float)$pledge->form_pay > 0) ? (float)$pledge->form_pay : 4000;

        DB::table('transaction_types')->where('id', 6)->update([
            'pledge_stamp_pay' => $stampVal,
            'pledge_tasdiq_pay' => $tasdiqVal,
            'stamp_pay' => 0,
            'form_pay' => 0,
        ]);
    }

    public function down(): void
    {
        $pledge = DB::table('transaction_types')->where('id', 6)->first();
        if ($pledge) {
            DB::table('transaction_types')->where('id', 6)->update([
                'stamp_pay' => (float)($pledge->pledge_stamp_pay ?? 4000),
                'form_pay' => (float)($pledge->pledge_tasdiq_pay ?? 4000),
            ]);
        }

        Schema::table('transaction_types', function (Blueprint $table) {
            $table->dropColumn(['pledge_stamp_pay', 'pledge_tasdiq_pay']);
        });
    }
};
