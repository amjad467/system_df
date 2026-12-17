<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $makes = DB::table('car_makes')
            ->where(function ($q) {
                $q->whereNull('name_english')
                  ->orWhereRaw("TRIM(name_english) = ''");
            })
            ->get(['id', 'name_kurdish']);

        foreach ($makes as $make) {
            $kurdish = (string) ($make->name_kurdish ?? '');
            if (!preg_match('/[A-Za-z]/', $kurdish)) {
                continue;
            }

            // Extract Latin-letter tokens (including trailing/leading digits & hyphens like H6, Q5, X70P, changan-cs75, 200l)
            preg_match_all('/(?:[A-Za-z]+[0-9A-Za-z\-\.\/]*|[0-9]+[A-Za-z][0-9A-Za-z\-\.\/]*)/', $kurdish, $matches);
            $parts = array_values(array_filter(array_map('trim', $matches[0] ?? []), fn($p) => $p !== ''));

            if (!empty($parts)) {
                $english = strtoupper(implode(' ', $parts));
                DB::table('car_makes')
                    ->where('id', $make->id)
                    ->update(['name_english' => $english]);
            }
        }
    }

    public function down(): void
    {
        // Non-destructive data enrichment
    }
};
