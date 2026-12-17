<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $makes = DB::table('car_makes')->get(['id', 'name_kurdish', 'name_english']);

        foreach ($makes as $make) {
            $kurdish = (string) ($make->name_kurdish ?? '');
            if (!preg_match('/[A-Za-z]/', $kurdish)) {
                continue;
            }

            // Extract all English words and numbers alongside them (e.g., JETOR X90, H6, Q5, 200L, CHANGAN-CS75)
            preg_match_all('/[A-Za-z0-9][A-Za-z0-9\-\.\/]*/', $kurdish, $matches);
            $parts = array_values(array_filter(array_map('trim', $matches[0] ?? []), fn($p) => $p !== ''));
            if (empty($parts)) {
                continue;
            }

            $fullEnglish = strtoupper(implode(' ', $parts));
            $currentEng = strtoupper(trim((string) ($make->name_english ?? '')));

            // Update if empty, OR if current name_english is missing the trailing/attached numbers from the extracted English text
            $strippedFull = strtoupper(preg_replace('/\s+/', '', preg_replace('/[0-9]/', '', $fullEnglish)));
            $strippedCur  = strtoupper(preg_replace('/\s+/', '', preg_replace('/[0-9]/', '', $currentEng)));

            if ($currentEng === '' || ($strippedCur !== '' && $strippedCur === $strippedFull && $currentEng !== $fullEnglish)) {
                DB::table('car_makes')
                    ->where('id', $make->id)
                    ->update(['name_english' => $fullEnglish]);
            }
        }
    }

    public function down(): void
    {
        // Non-destructive data enrichment
    }
};
