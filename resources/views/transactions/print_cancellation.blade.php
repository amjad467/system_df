<!DOCTYPE html>
<html lang="ckb" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نوسراوی پووچەڵکردنەوە - {{ $transaction->barcode }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Vazirmatn', sans-serif;
            background-color: #f8fafc;
            color: #000000;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        @media print {
            .no-print { display: none !important; }
            body {
                background-color: #ffffff !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            @page {
                size: A4 portrait;
                margin: 8mm;
            }
            .print-card {
                box-shadow: none !important;
                border: 2px solid #000000 !important;
                width: 100% !important;
                max-width: 100% !important;
                height: 278mm !important;
                max-height: 278mm !important;
                box-sizing: border-box !important;
                padding: 14px 16px !important;
                margin: 0 auto !important;
                display: flex !important;
                flex-direction: column !important;
                justify-content: space-between !important;
                overflow: hidden !important;
            }
        }

        .border-black-thick {
            border: 2px solid #000000;
        }
        .border-black-thin {
            border: 1px solid #000000;
        }
    </style>
</head>
<body class="p-4">

    <!-- Top Studio Toolbar (Hidden during printing) -->
    <x-print-layout-studio 
        docId="letter_cancellation" 
        targetId="cancellationLetterPrintArea" 
        title="نوسراوی پووچەڵکردنەوە • {{ $transaction->barcode }}" 
        initialTop="0" 
        initialRight="0" 
        initialZoom="100" />

    <!-- MAIN REPORT PRINT CARD -->
    <div id="cancellationLetterPrintArea" class="print-card bg-white border-2 border-black p-6 rounded-md shadow-xl max-w-4xl mx-auto space-y-4 text-black mt-4">

        <!-- Emblem & Header Grid (Matching Image 1 exact header) -->
        <div class="border-2 border-black p-3 rounded-none relative">
            <div class="grid grid-cols-3 items-center text-center">
                
                <!-- Right Title: Kurdish -->
                <div class="text-right text-[13px] font-bold leading-tight">
                    <p class="font-black text-sm">حكومەتی هەرێمی كوردستان \عیراق</p>
                    <p>سەرۆكایەتی ئەنجومەنی وەزیران</p>
                    <p>وەزارەتی دارایی و ئابوری</p>
                    <p>بەڕێوەبەرایەتی گشتی گومرگ</p>
                    <p class="font-black">بەڕێوەبەرایەتی گومرگی سلیمانی</p>
                    <p>هۆبەی ئۆتۆمبیل</p>
                </div>

                <!-- Center Emblem & English Title -->
                <div class="flex flex-col items-center justify-center space-y-1">
                    <!-- Eagle Emblem -->
                    <div class="w-20 h-20 flex items-center justify-center">
                        <img src="{{ asset('images/krg_logo.png') }}" 
                             alt="Kurdish Region Emblem" 
                             class="max-h-20 object-contain">
                    </div>
                    <div class="text-[10px] font-bold text-center leading-tight">
                        <p class="font-extrabold text-[11px]">Kurdish Region</p>
                        <p>Presidency council of ministries</p>
                        <p>ministry of finance economy</p>
                        <p>General directorate customs</p>
                        <p class="font-bold">Department of (Automobiles)</p>
                    </div>
                </div>

                <!-- Left Title: Arabic -->
                <div class="text-left text-[13px] font-bold leading-tight" dir="rtl">
                    <p class="font-black text-sm">حكومة اقليم كردستان \العراق</p>
                    <p>رئاسة مجلس الوزراء</p>
                    <p>وزارة المالية والاقتصاد</p>
                    <p>المديرية العامة للكمارك</p>
                    <p class="font-black">مديرية كمرك السليمانية</p>
                    <p>قسم السيارات</p>
                </div>

            </div>
        </div>

        @php
            $customsNo = $transaction->getResolvedCustomsLetterNumber() ?: ($transaction->no_nusraw_puchal ?: '..............................');
            $customsDate = $transaction->getResolvedCustomsLetterDate() 
                ? $transaction->getResolvedCustomsLetterDate()->format('d-m-Y') 
                : ($transaction->date_nusraw_puchal 
                    ? $transaction->date_nusraw_puchal->format('d-m-Y') 
                    : ($transaction->transaction_date ? $transaction->transaction_date->format('d-m-Y') : date('d-m-Y')));
        @endphp

        <!-- Date & Number Bar -->
        <div class="border-b-2 border-dashed border-black pb-2 flex items-center justify-between text-sm font-bold">
            <div>
                <span>ژمارە: </span>
                <span class="font-mono text-base">{{ $customsNo }}</span>
            </div>
            <div>
                <span>ڕێکەوتی: </span>
                <span dir="ltr" class="inline-block font-mono text-base font-bold">{{ ($transaction->transaction_date ? $transaction->transaction_date->format('Y/m') : date('Y/m')) }}/ &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;</span>
            </div>
        </div>

        @php
            $rawDirName = trim((string)($transaction->trafficDirectorate->name_kurdish ?? 'پارێزگای هەولێر'));
            $cleanDirName = preg_replace('/^(بەڕێوەبەرایەتی\s+)?(هاتوچۆی\s+|هاتووچۆی\s+)+/u', '', $rawDirName);
            $cleanDirName = 'بەڕێوەبەرایەتی هاتووچۆی ' . trim($cleanDirName);
        @endphp

        <!-- Title & Subject -->
        <div class="text-center space-y-1.5 pt-2">
            <h2 class="text-xl font-black">
                بۆ / {{ $cleanDirName }}
            </h2>
            <h3 class="text-lg font-extrabold underline underline-offset-4">
                بابەت / پووچەڵکردنەوە
            </h3>
        </div>

        <!-- Official Letter Body -->
        <div class="text-base font-bold leading-relaxed px-2 py-3 text-justify">
            <p>
                دوابەدوای نووسراومان ژمارە ( <span class="font-mono text-lg font-black">{{ $customsNo }}</span> ) لە ( <span class="font-mono text-lg font-black">{{ $customsDate }}</span> ) نیشانەی ڕەفتارنەکردن هەڵبگرن لەسەر ئۆتۆمبێلی کە خەسڵەتەکانی لەخوارەوە دیاریکراوە و خاوەنەکەی سەردانی بەڕێوەبەرایەتی کردووە دەفتەری ڕێگەپێدانی پووچەڵکردۆتەوە@if($transaction->is_booklet_lost || !empty($transaction->lost_letter_number)) (کە دەفتەرەکەی ونبووە بەپێی نووسراوی {{ $transaction->lost_directorate_name ?: 'بەڕێوەبەرایەتی ونبووەکان' }} ژمارە {{ $transaction->lost_letter_number }} لە ڕێکەوتی {{ $transaction->lost_letter_date ? $transaction->lost_letter_date->format('d-m-Y') : '' }})@endif، ڕێگەی پێبدات لەهەر کارێکی یاسایی ئەنجامی بدات بۆ ئۆتۆمبێلەکەی بۆ ئاگاداریتان .
            </p>
            <p class="text-center font-black mt-3">له‌گه‌ڵ ڕێزدا...</p>
        </div>

        <!-- Details Grid Table -->
        <div class="my-4">
            <table class="w-full border-2 border-black border-collapse text-sm font-bold text-center">
                <tbody>
                    <tr>
                        <td class="border-2 border-black p-2.5 bg-gray-100 w-1/3">به‌ناوی</td>
                        <td class="border-2 border-black p-2.5 text-base font-black w-2/3">{{ $transaction->visitor_name }}</td>
                    </tr>
                    <tr>
                        <td class="border-2 border-black p-2.5 bg-gray-100">ژمارەی ئۆتۆمبێل</td>
                        <td class="border-2 border-black p-2.5 font-mono text-base font-black">{{ $transaction->plate_number }}</td>
                    </tr>
                    <tr>
                        <td class="border-2 border-black p-2.5 bg-gray-100">جۆری ئۆتۆمبێل</td>
                        <td class="border-2 border-black p-2.5 text-base font-black">{{ $transaction->carMake->name_kurdish ?? '' }}</td>
                    </tr>
                    <tr>
                        <td class="border-2 border-black p-2.5 bg-gray-100">ڕەنگ و مۆدێل</td>
                        <td class="border-2 border-black p-2.5 font-black">{{ $transaction->carColor->name_kurdish ?? 'سپى' }} - {{ $transaction->model_year }}</td>
                    </tr>
                    <tr>
                        <td class="border-2 border-black p-2.5 bg-gray-100">ژمارەی شاسی</td>
                        <td class="border-2 border-black p-2.5 font-mono text-base font-black uppercase tracking-wider">{{ $transaction->chassis_number }}</td>
                    </tr>
                    <tr>
                        <td class="border-2 border-black p-2.5 bg-gray-100">ژمارەی پەستۆن</td>
                        <td class="border-2 border-black p-2.5 font-black">{{ $transaction->piston_count ?? 8 }}</td>
                    </tr>
                    <tr>
                        <td class="border-2 border-black p-2.5 bg-gray-100">ژمارەی سالانە</td>
                        <td class="border-2 border-black p-2.5 font-mono font-black text-base">{{ $transaction->salana_number ?? '158458' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Director Signature Block -->
        <div class="flex justify-end pt-4 pb-2 pl-8">
            <div class="text-center font-black space-y-1">
                <p class="text-lg">{{ $transaction->director?->name ?? \App\Models\Director::getActiveDirector()?->name ?? 'قادر پیرۆت قادر' }}</p>
                <p class="text-base">بەڕێوەبەری گومرگی سلیمانی</p>
                <p class="pt-1">
                    <span dir="ltr" class="inline-block font-mono text-sm font-bold">{{ date('Y/m') }}/ &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;</span>
                </p>
            </div>
        </div>

        <!-- Copies to (وێنەیەک بۆ...) -->
        <div class="text-xs font-bold space-y-1.5 pt-4 border-t border-gray-300">
            <p class="font-black text-sm underline">وێنەیەک بۆ...</p>
            <p class="leading-relaxed">
                * هۆبەی یاسا بەڕێوەبەرایەتی گومرگی سلیمانی\تکایه بەپێی نامه بەڵێن نامه وەربگرن لە خاوەنی ئۆتۆمبێلی ئاماژەپێکراو بەمەبەستی گەڕانەوەی ئۆتۆمبێلە کەى لەماوەی دیاری کراودا ... لەگەڵ ڕێزدا
            </p>
            <p>* هۆبەی ئۆتۆمبێل</p>
            <p>* دۆسیەی گشتی</p>
        </div>

        <!-- Footer Barcode & KRG Address -->
        <div class="pt-4 flex items-end justify-between border-t-2 border-black">
            <div class="text-center space-y-1">
                <svg id="cancellationBarcodeSvg" class="max-h-14"></svg>
                <div class="flex items-center justify-between text-[11px] font-mono font-bold px-1">
                    <span>{{ date('Y-m-d') }}</span>
                    <span>#{{ $transaction->barcode }}</span>
                </div>
            </div>
            
            <div class="text-xs font-bold text-left">
                <p>حکومەتی هەرێمی کوردستان\ ناو نیشان سلیمانی ئەنیشت باخی بەختیاری</p>
            </div>
        </div>

    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            JsBarcode("#cancellationBarcodeSvg", "*{{ $transaction->barcode }}*", {
                format: "CODE128",
                lineColor: "#000",
                width: 1.8,
                height: 38,
                displayValue: true,
                fontSize: 11,
                fontOptions: "bold",
                font: "Vazirmatn",
                textMargin: 2
            });
        });
    </script>
</body>
</html>
