<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('legal_blocks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('transaction_id')->nullable()->index();
            $table->string('block_type', 20)->default('block'); // 'block' = قەدەغەکردن, 'alert' = تەنها ئاگادارکردنەوە
            $table->string('chassis_number', 100)->nullable()->index();
            $table->string('plate_number', 100)->nullable()->index();
            $table->string('visitor_name', 255)->nullable()->index();
            $table->string('phone_number', 50)->nullable()->index();
            $table->string('passport_number', 100)->nullable()->index();
            $table->text('reason');
            $table->boolean('is_active')->default(true)->index();
            $table->string('created_by')->nullable();
            $table->string('lifted_by')->nullable();
            $table->timestamp('lifted_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('legal_blocks');
    }
};
