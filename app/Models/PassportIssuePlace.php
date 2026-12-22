<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PassportIssuePlace extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    /**
     * Return all passport issue places in the preferred administrative order:
     * سلێمانی -> هەولێر -> هەڵەبجە -> دهۆک -> کەرکوک -> بغداد -> دیالی -> بابل -> باقی پارێزگا و وڵاتەکان
     */
    public static function getOrdered()
    {
        $normalize = static function (?string $value): string {
            $s = trim((string) $value);
            $s = str_replace(['ي', 'ى', 'ێ'], 'ی', $s);
            $s = str_replace('ك', 'ک', $s);
            $s = str_replace(['ة', 'ە'], 'ه', $s);
            $s = str_replace('ۆ', 'و', $s);
            $s = str_replace('ڵ', 'ل', $s);
            $s = str_replace('ڕ', 'ر', $s);
            return mb_strtolower($s);
        };

        $priorityGroups = [
            ['سلێمانی'],
            ['هەولێر', 'اربيل'],
            ['هەڵەبجە'],
            ['دهۆک', 'دهوک'],
            ['کەرکوک', 'کرکوک', 'كركوك'],
            ['بغداد', 'بەغداد'],
            ['دیالی', 'ديالى'],
            ['بابل'],
            ['واسط'],
            ['کەربەلا', 'كربلاء'],
            ['نەجەف', 'النجف'],
            ['ئەنبار', 'الأنبار', 'الانبار'],
            ['سەڵاحەدین', 'صلاح الدين'],
            ['نەینەوا', 'نينوى', 'موسڵ', 'الموصل'],
            ['القادسية', 'القادسیة', 'دیوانیە', 'الديوانية'],
            ['المثنى'],
            ['ذي قار'],
            ['ميسان'],
            ['بەسرە', 'البصرة'],
            ['ایران', 'ئێران'],
            ['تورکیا', 'تركيا'],
            ['سوریا', 'سوريا'],
        ];

        $priorityMap = [];
        foreach ($priorityGroups as $rank => $aliases) {
            foreach ($aliases as $alias) {
                $priorityMap[$normalize($alias)] = $rank;
            }
        }

        return static::all()->sortBy(function ($place) use ($normalize, $priorityMap) {
            $key = $normalize($place->name);
            $rank = $priorityMap[$key] ?? 9999;
            return sprintf('%05d_%s', $rank, $key);
        })->values();
    }
}

