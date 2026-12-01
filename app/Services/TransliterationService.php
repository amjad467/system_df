<?php

namespace App\Services;

class TransliterationService
{
    private const WORD_MAP = [
        'محمد' => 'MOHAMMED', 'محەمەد' => 'MOHAMMED', 'محەممەد' => 'MOHAMMED', 'مەحەمەد' => 'MOHAMMED',
        'احمد' => 'AHMED', 'ئەحمەد' => 'AHMED', 'ئەحمد' => 'AHMED',
        'علی' => 'ALI', 'عەلی' => 'ALI', 'على' => 'ALI', 'علي' => 'ALI',
        'کریم' => 'KARIM', 'كريم' => 'KARIM', 'کەریم' => 'KARIM',
        'رحیم' => 'RAHIM', 'ڕەحیم' => 'RAHIM', 'رەحیم' => 'RAHIM',
        'رەهەند' => 'RAHAND', 'ڕەهەند' => 'RAHAND', 'رهند' => 'RAHAND',
        'حسن' => 'HASAN', 'حەسەن' => 'HASAN',
        'حسین' => 'HUSSEIN', 'حوسێن' => 'HUSSEIN', 'حسێن' => 'HUSSEIN',
        'عثمان' => 'OSMAN', 'عوسمان' => 'OSMAN',
        'عمر' => 'OMAR', 'عومەر' => 'OMAR',
        'بکر' => 'BAKR', 'بەکر' => 'BAKR',
        'ابراهیم' => 'IBRAHIM', 'ئیبراهیم' => 'IBRAHIM',
        'اسماعیل' => 'ISMAIL', 'ئیسماعیل' => 'ISMAIL',
        'عبدالله' => 'ABDULLAH', 'عەبدوڵڵا' => 'ABDULLAH', 'عبداللە' => 'ABDULLAH',
        'مصطفی' => 'MUSTAFA', 'مستەفا' => 'MUSTAFA',
        'صالح' => 'SALIH', 'ساڵح' => 'SALIH',
        'خالد' => 'KHALID', 'خالید' => 'KHALID',
        'سعید' => 'SAEED', 'سەعید' => 'SAEED',
        'رشید' => 'RASHID', 'ڕەشید' => 'RASHID', 'رەشید' => 'RASHID',
        'قادر' => 'QADIR', 'کاروان' => 'KARWAN', 'سامان' => 'SAMAN',
        'شادی' => 'SHADI', 'شادى' => 'SHADI', 'شادي' => 'SHADI',
        'ئومێد' => 'UMED', 'امید' => 'UMED',
        'ئازاد' => 'AZAD', 'آزاد' => 'AZAD',
        'هیوا' => 'HIWA', 'هێمن' => 'HEMN', 'سۆران' => 'SORAN',
        'دانا' => 'DANA', 'هەڵۆ' => 'HALO', 'بەرزان' => 'BARZAN',
        'فەرهاد' => 'FARHAD', 'فرهاد' => 'FARHAD',
        'گۆران' => 'GORAN', 'پشتیوان' => 'PSHTIWAN',
        'شیروان' => 'SHIRWAN', 'شێروان' => 'SHERWAN',
        'دڵشاد' => 'DLSHAD', 'دلشاد' => 'DLSHAD',
    ];

    private const CHAR_MAP = [
        'ا' => 'A', 'آ' => 'A', 'أ' => 'A', 'إ' => 'I', 'ئ' => 'E', 'ء' => '',
        'ب' => 'B', 'پ' => 'P', 'ت' => 'T', 'ث' => 'TH', 'ج' => 'J', 'چ' => 'CH',
        'ح' => 'H', 'خ' => 'KH', 'د' => 'D', 'ذ' => 'DH', 'ر' => 'R', 'ڕ' => 'R',
        'ز' => 'Z', 'ژ' => 'ZH', 'س' => 'S', 'ش' => 'SH', 'ص' => 'S', 'ض' => 'D',
        'ط' => 'T', 'ظ' => 'Z', 'ع' => 'A', 'غ' => 'GH', 'ف' => 'F', 'ڤ' => 'V',
        'ق' => 'Q', 'ک' => 'K', 'ك' => 'K', 'گ' => 'G', 'ل' => 'L', 'ڵ' => 'L',
        'م' => 'M', 'ن' => 'N', 'و' => 'W', 'ۆ' => 'O', 'وو' => 'U',
        'ه' => 'H', 'ھ' => 'H', 'ە' => 'A', 'ة' => 'A',
        'ی' => 'I', 'ي' => 'I', 'ى' => 'A', 'ێ' => 'E',
    ];

    public static function kurdishToEnglish(?string $text): string
    {
        $text = trim((string)$text);
        if ($text === '') {
            return '';
        }

        // If already purely Latin/ASCII, return uppercased
        if (!preg_match('/[\x{0600}-\x{06FF}]/u', $text)) {
            return strtoupper($text);
        }

        $words = preg_split('/\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY);
        $out = [];

        foreach ($words as $word) {
            if (isset(self::WORD_MAP[$word])) {
                $out[] = self::WORD_MAP[$word];
                continue;
            }

            $word = str_replace('وو', 'U', $word);
            $chars = preg_split('//u', $word, -1, PREG_SPLIT_NO_EMPTY);
            $converted = '';
            foreach ($chars as $idx => $ch) {
                if (isset(self::CHAR_MAP[$ch])) {
                    $mapped = self::CHAR_MAP[$ch];
                    // Initial 'ه' is H, trailing 'ە' is A/E
                    if ($ch === 'و' && $idx > 0) {
                        $mapped = 'O';
                    }
                    $converted .= $mapped;
                } else {
                    $converted .= strtoupper($ch);
                }
            }
            if ($converted !== '') {
                $out[] = $converted;
            }
        }

        return implode(' ', $out);
    }
}
