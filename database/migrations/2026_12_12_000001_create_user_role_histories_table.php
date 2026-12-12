<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('user_role_histories')) {
            Schema::create('user_role_histories', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('from_role')->nullable();
                $table->string('to_role');
                $table->unsignedBigInteger('changed_by_id')->nullable();
                $table->string('changed_by')->nullable();
                $table->string('note')->nullable();
                $table->timestamp('changed_at')->useCurrent();
                $table->timestamps();

                $table->index(['user_id', 'changed_at']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('user_role_histories');
    }
};
