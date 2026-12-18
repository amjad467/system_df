<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL; // <-- ١. دڵنیابەرەوە ئەم دێڕە لە سەرەوە زیاد کراوە

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (app()->environment('production') && (env('FORCE_HTTPS', false) || str_starts_with(env('APP_URL', ''), 'https://'))) {
            URL::forceScheme('https');
        }

        // Apply fast SQLite PRAGMAs once per request when using SQLite
        try {
            if (config('database.default') === 'sqlite') {
                \Illuminate\Support\Facades\DB::statement('PRAGMA temp_store = MEMORY;');
                \Illuminate\Support\Facades\DB::statement('PRAGMA cache_size = -16000;');
                \Illuminate\Support\Facades\DB::statement('PRAGMA mmap_size = 67108864;');
            }
        } catch (\Throwable $e) {
            // Ignore if DB not ready
        }

        // Run schema auto-heal once per 24h instead of 9 Schema::hasColumn queries on every HTTP request
        try {
            \Illuminate\Support\Facades\Cache::remember('schema_boot_healed_v2', 86400, function () {
                if (\Illuminate\Support\Facades\Schema::hasTable('directors') && !\Illuminate\Support\Facades\Schema::hasColumn('directors', 'is_active')) {
                    try {
                        \Illuminate\Support\Facades\DB::statement('ALTER TABLE directors ADD COLUMN is_active INTEGER NOT NULL DEFAULT 0');
                    } catch (\Throwable $e2) {
                        \Illuminate\Support\Facades\Schema::table('directors', function ($table) {
                            $table->boolean('is_active')->default(false);
                        });
                    }

                    $target = \Illuminate\Support\Facades\DB::table('directors')->where('name', 'like', '%قادر%')->first()
                           ?? \Illuminate\Support\Facades\DB::table('directors')->first();
                    if ($target) {
                        \Illuminate\Support\Facades\DB::table('directors')->where('id', $target->id)->update(['is_active' => 1]);
                    }
                }

                if (\Illuminate\Support\Facades\Schema::hasTable('transactions')) {
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('transactions', 'is_cancelled')) {
                        try {
                            \Illuminate\Support\Facades\DB::statement('ALTER TABLE transactions ADD COLUMN is_cancelled INTEGER NOT NULL DEFAULT 0');
                        } catch (\Throwable $e2) {
                            \Illuminate\Support\Facades\Schema::table('transactions', function ($table) {
                                $table->boolean('is_cancelled')->default(false);
                            });
                        }

                        \Illuminate\Support\Facades\DB::table('transactions')
                            ->whereNotNull('cancelled_at')
                            ->update(['is_cancelled' => 1]);
                    }

                    $letterColumns = [
                        'no_nusraw_mrur' => 'TEXT',
                        'date_nusraw_mrur' => 'TEXT',
                        'no_nusraw_gumrg' => 'TEXT',
                        'date_nusraw_gumrg' => 'TEXT',
                        'no_nusraw_balennama' => 'TEXT',
                    ];
                    foreach ($letterColumns as $col => $type) {
                        if (!\Illuminate\Support\Facades\Schema::hasColumn('transactions', $col)) {
                            try {
                                \Illuminate\Support\Facades\DB::statement("ALTER TABLE transactions ADD COLUMN {$col} {$type} NULL");
                            } catch (\Throwable $eCol) {}
                        }
                    }
                }

                return true;
            });
        } catch (\Throwable $e) {
            // Silently continue if database is not ready during boot
        }
    }
}