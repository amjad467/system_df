<!DOCTYPE html>
<html lang="ckb" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>بەڵێننامە - {{ $transaction->barcode }}</title>
    <script src="/vendor/tailwind/tailwindcss.js"></script>
    <script src="/vendor/jsbarcode/JsBarcode.all.min.js"></script>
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
            .no-print {
                display: none !important;
            }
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
                overflow: hidden !important;
            }
        }

        .print-card {
            min-height: 278mm;
            box-sizing: border-box;
        }

        .pledge-watermark {
            opacity: 0.24 !important;
        }

        @media print {
            .pledge-watermark {
                opacity: 0.26 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>
</head>
<body class="p-4">

    @php
        $tx = $transaction;
        $parent = $tx->parentTransaction;
        $plateNumber = $tx->plate_number ?: $parent?->plate_number;
        $carMakeName = $tx->carMake?->name_kurdish ?: ($parent?->carMake?->name_kurdish ?: ($tx->carMake?->name_english ?: $parent?->carMake?->name_english));
        $modelYear = $tx->model_year ?: ($parent?->model_year ?: '—');
        $carColorName = $tx->carColor?->name_kurdish ?: ($parent?->carColor?->name_kurdish ?: ($tx->carColor?->name_english ?: ($parent?->carColor?->name_english ?: '—')));
        $chassisNumber = $tx->chassis_number ?: ($parent?->chassis_number ?: '—');
        $visitorName = $tx->visitor_name ?: $parent?->visitor_name;
        $passportNo = $tx->passport_number ?: ($parent?->passport_number ?: '');
        $passportIssueDate = $tx->passport_issue_date ?: ($parent?->passport_issue_date ?: null);
        $passportIssuePlace = $tx->passport_issue_place ?: ($parent?->passport_issue_place ?: '');
        $address = $tx->address ?: ($parent?->address ?: '');
        $phoneNumber = $tx->phone_number ?: ($parent?->phone_number ?: '');
        $directorName = $tx->director?->name ?: ($parent?->director?->name ?: (\App\Models\Director::getActiveDirector()?->name ?? 'قادر پیرۆت قادر'));
        $txDate = $tx->transaction_date ?: ($parent?->transaction_date ?: now());

        $legalUser = (auth()->check() && auth()->user()->isLegal())
            ? auth()->user()
            : \App\Models\User::where('role', 'legal')->first();
        $legalOfficerName = $legalUser 
            ? trim(str_replace(['(فەرمانبەری یاسایی)', '（فەرمانبەری یاسایی）'], '', $legalUser->name))
            : 'یاساناس سامان';

        $isGuarantor = (bool)($tx->is_guarantor_pledge ?? false);
        $citizenCountry = $tx->citizen_country ?: ($parent?->citizen_country ?: '..........');
        $guarantorName = $tx->guarantor_name ?: ($parent?->guarantor_name ?: '..............................');
        $guarantorPassportNo = $tx->guarantor_passport_number ?: ($parent?->guarantor_passport_number ?: '');
        $guarantorPassportDate = $tx->guarantor_passport_issue_date ?: ($parent?->guarantor_passport_issue_date ?: null);
        $guarantorPassportPlace = $tx->guarantor_passport_issue_place ?: ($parent?->guarantor_passport_issue_place ?: '');
        $guarantorAddress = $tx->guarantor_address ?: ($parent?->guarantor_address ?: '');
        $guarantorPhone = $tx->guarantor_phone ?: ($parent?->guarantor_phone ?: '');
    @endphp

    <!-- Top Studio Toolbar (Hidden during printing) -->
    <x-print-layout-studio 
        docId="letter_pledge" 
        targetId="pledgePrintArea" 
        title="بەڵێننامە • {{ $transaction->barcode }}" 
        initialTop="0" 
        initialRight="0" 
        initialZoom="100" />

    <!-- MAIN REPORT PRINT CARD (Exact match to official template) -->
    <div id="pledgePrintArea" class="print-card bg-white border-2 border-black p-8 rounded-none shadow-xl max-w-4xl mx-auto space-y-4 text-black mt-3 relative flex flex-col justify-between">

        <!-- Background Watermark of Kurdistan Emblem (تۆختر و ڕوونتر) -->
        <div class="absolute inset-0 flex items-center justify-center pointer-events-none pledge-watermark z-0">
            <img src="{{ asset('images/krg_logo.png') }}" class="w-[420px] h-[420px] object-contain" alt="KRG Watermark">
        </div>

        <div class="relative z-10 space-y-4">
            <!-- Emblem & Header Grid -->
            <div class="border-2 border-black p-3.5 rounded-none">
                <div class="grid grid-cols-3 items-center text-center">
                    
                    <!-- Right Title: Kurdish -->
                    <div class="text-center text-[15px] font-bold leading-snug">
                        <p class="font-black text-base">حکومەتی هەرێمی کوردستان \عێراق</p>
                        <p>سەرۆکایەتی ئەنجومەنی وەزیران</p>
                        <p>وەزارەتی دارایی و ئابوری</p>
                        <p>بەڕێوەبەرایەتی گشتی گومرگ</p>
                        <p class="font-black">بەڕێوەبەرایەتی گومرگی سلێمانی</p>
                        <p>بەشی یاسا</p>
                    </div>

                    <!-- Center Emblem & English Title -->
                    <div class="flex flex-col items-center justify-center space-y-1">
                        <div class="w-24 h-24 flex items-center justify-center">
                            <img src="{{ asset('images/krg_logo.png') }}" 
                                 alt="Kurdish Region Emblem" 
                                 class="max-h-24 object-contain">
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
                    <div class="text-center text-[15px] font-bold leading-snug" dir="rtl">
                        <p class="font-black text-base">حکومة اقلیم کوردستان \العراق</p>
                        <p>رئاسة مجلس الوزراء</p>
                        <p>وزارة المالية والاقتصاد</p>
                        <p>المدیریة العامة للجمارك</p>
                        <p class="font-black">مدیریة كمرك السلیمانیة</p>
                        <p>قسم قانون</p>
                    </div>

                </div>
            </div>

            <!-- Date & Number Bar (Dashed Border) -->
            <div class="border-y-2 border-dashed border-black py-2 px-2 flex items-center justify-between text-sm font-bold">
                <!-- Right: Number -->
                <div>
                    <span>ژمارە: </span>
                    <span class="font-mono text-base">&nbsp;</span>
                </div>
                <!-- Left: Date (Year & Month only) -->
                <div>
                    <span>ڕێکەوتی: </span>
                    <span dir="ltr" class="inline-block font-mono text-base font-bold">{{ $txDate ? \Carbon\Carbon::parse($txDate)->format('Y/m') : date('Y/m') }}/ &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;</span>
                </div>
            </div>

            <!-- Title & Subject (Centered) -->
            <div class="text-center space-y-2 pt-2">
                @if(!$isGuarantor)
                    <h2 class="text-2xl font-black tracking-wide">
                        بەڵێننامە
                    </h2>
                @endif
                <h3 class="text-lg font-black underline underline-offset-4">
                    {{ $isGuarantor ? 'بابەت / کەفالەت (دەستەبەری)' : 'بابەت /دەفتەری ڕێپێدانی بردنه ده‌ره‌وه‌ی ئۆتۆمبێل' }}
                </h3>
            </div>

            @if($isGuarantor)
                <!-- Official Guarantor Pledge Body Text -->
                <div class="text-base font-bold leading-loose px-2 pt-2 text-justify">
                    <p>
                        من کەلە خوارەوە واژووم کردووە <span class="whitespace-nowrap">( <span class="font-black text-lg">{{ $guarantorName }}</span> )</span> بەویستی خۆم بەبێ هیچ فشارێک دەبم بەکەفیلی هاوڵاتی <span class="whitespace-nowrap">( <span class="font-black text-lg">{{ $visitorName }}</span> )</span> بەمەبەستی بردنەدەرەوەی ئۆتۆمبیلی کە خەسەڵەتەکانی لەخوارەوە نوسراوە، وەک کەفیل بەڵێن دەدەم لەبەڕێوەبەرایەتی گومرگی سلێمانی بەرپرسیارێتی تەواو هەڵدەگرم کەناوبراو لەماوەی یاسایی دیاری کراودا ئۆتۆمبیلەکە بگەرێنێتەوە ناوخاکی هەرێمی کوردستان وە ئەگەری نەگەرانەوەی ئۆتۆمبیلەکە لەوادەی دیاری کراودا، یان فرۆشتن و بەکارهێنانی بەشێوەیەکی نایاسایی لەدەرەوەی وڵات بەرپرسیار دەبم بەرامبەر بەیاسا و مافی تەواوتان هەیە بەپێی یاسا رێکاری یاسایی بەرامبەرم بگرنەبەر.
                    </p>
                </div>

                <!-- Vehicle Specifications Table -->
                <div class="px-2 pt-3">
                    <table class="w-full border-collapse border-2 border-black text-center text-sm">
                        <thead>
                            <tr class="bg-slate-100 font-black">
                                <th class="border border-black py-1.5 px-2">ژمارە</th>
                                <th class="border border-black py-1.5 px-2">جۆری ئۆتۆمبێل</th>
                                <th class="border border-black py-1.5 px-2">مۆدێل</th>
                                <th class="border border-black py-1.5 px-2">ڕەنگ</th>
                                <th class="border border-black py-1.5 px-2">شاصی</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="font-bold">
                                <td class="border border-black py-2 px-2 font-black">{{ $plateNumber ?: '—' }}</td>
                                <td class="border border-black py-2 px-2 font-black">{{ $carMakeName ?: '—' }}</td>
                                <td class="border border-black py-2 px-2 font-mono font-black">{{ $modelYear }}</td>
                                <td class="border border-black py-2 px-2 font-black">{{ $carColorName }}</td>
                                <td class="border border-black py-2 px-2 font-mono font-black uppercase tracking-wider" dir="ltr">{{ $chassisNumber }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Guarantor Identification Block -->
                <div class="pt-4 px-2 space-y-2.5 font-bold text-sm leading-relaxed">
                    <p class="font-black text-base">واژۆی کەفیل ( &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; )</p>
                    
                    <p class="text-base">
                        ناوی سیانی <span class="whitespace-nowrap">( <span class="font-black text-lg">{{ $guarantorName }}</span> )</span>
                    </p>

                    <div class="flex flex-wrap items-center gap-x-6 gap-y-2 text-sm">
                        <div>
                            ژمارەی ناسنامە ( <span class="font-black font-mono text-base">{{ $guarantorPassportNo ?: '....................' }}</span> )
                        </div>
                        <div>
                            ڕێکەوتی دەرچوونی: (
                            @if($guarantorPassportDate)
                                @php $gpDate = \Carbon\Carbon::parse($guarantorPassportDate); @endphp
                                <span dir="ltr" style="direction: ltr; unicode-bidi: isolate;" class="inline-flex items-center gap-1 font-black font-mono text-base">
                                    <span>{{ $gpDate->format('d') }}</span><span>/</span><span>{{ $gpDate->format('m') }}</span><span>/</span><span>{{ $gpDate->format('Y') }}</span>
                                </span>
                            @else
                                <span dir="ltr" class="inline-block font-black font-mono text-base">.. / .. / ....</span>
                            @endif
                            )
                        </div>
                        <div>
                            دەرچووە لە ( <span class="font-black text-base">{{ $guarantorPassportPlace ?: '....................' }}</span> )
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-x-8 gap-y-2 text-sm pt-1">
                        <div>
                            ناونیشان: ( <span class="font-black text-base">{{ $guarantorAddress ?: '........................................................' }}</span> )
                        </div>
                        <div>
                            مۆبایل ( <span class="font-black font-mono text-base">{{ $guarantorPhone ?: '....................' }}</span> )
                        </div>
                    </div>
                </div>

                <!-- Legal Officer Attestation Block (Guarantor) -->
                <div class="pt-6 px-2 text-justify text-sm font-bold leading-loose border-t border-gray-300">
                    <p>
                        ئامادەبوو لەپێشم بەڵێندەر <span class="whitespace-nowrap">( <span class="font-black text-base">{{ $guarantorName }}</span> )</span> دوای دڵنیابوون لەناسنامەکەی و دەقی بەڵێننامەکەم بۆ خوێندەوە و دانی بەناوەڕۆکەکەی نا دوای ئەوە لەبەردەمم واژۆی کرد منیش پەسەندم کرد لە ڕێکەوتی ( <span dir="ltr" class="inline-block font-black font-mono text-base">{{ $txDate ? \Carbon\Carbon::parse($txDate)->format('Y/m') : date('Y/m') }}/ &nbsp; &nbsp; &nbsp; &nbsp;</span> )
                    </p>
                </div>
            @else
                <!-- Official Pledge Body Text -->
                <div class="text-base font-bold leading-loose px-2 pt-2 text-justify">
                    <p>
                        من کە لەخوارەوە ناوم هاتووە و واژۆم کردووە بەڵێن دەدەم کە ئۆتۆمبێلی ژمارە ( <span class="font-black text-lg">{{ $plateNumber }}</span> ) جۆری ( <span class="font-black text-lg">{{ $carMakeName }}</span> ) بگەڕێنمەوە لەماوەی دیاری کراویدا وەخۆم بەرپرسم لە هەرکێشەیەک کە رووبدات وەخۆم خاوەنیم مافی هیچ کەسێکی بەسەرەوە نییە بەپێچەوانەوە خۆم بەرپرس دەبم بەڕامبەر بەیاسا و ڕێنماییەکان .
                    </p>
                </div>

                <!-- Citizen Identification Block -->
                <div class="pt-6 px-2 space-y-3 font-bold text-sm leading-relaxed">
                    <p class="font-black text-base">واژۆی بەڵێندەر:</p>
                    
                    <p class="text-base">
                        ناوی سیانی <span class="whitespace-nowrap">( <span class="font-black text-lg">{{ $visitorName }}</span> )</span>
                    </p>

                    <div class="flex flex-wrap items-center gap-x-6 gap-y-2 text-sm">
                        <div>
                            ژمارەی ناسنامە ( <span class="font-black font-mono text-base">{{ $passportNo ?: '....................' }}</span> )
                        </div>
                        <div>
                            ڕێکەوتی دەرچوونی: (
                            @if($passportIssueDate)
                                @php $pDate = \Carbon\Carbon::parse($passportIssueDate); @endphp
                                <span dir="ltr" style="direction: ltr; unicode-bidi: isolate;" class="inline-flex items-center gap-1 font-black font-mono text-base">
                                    <span>{{ $pDate->format('d') }}</span><span>/</span><span>{{ $pDate->format('m') }}</span><span>/</span><span>{{ $pDate->format('Y') }}</span>
                                </span>
                            @else
                                <span dir="ltr" class="inline-block font-black font-mono text-base">.. / .. / ....</span>
                            @endif
                            )
                        </div>
                        <div>
                            دەرچووە لە ( <span class="font-black text-base">{{ $passportIssuePlace ?: '....................' }}</span> )
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-x-8 gap-y-2 text-sm pt-1">
                        <div>
                            ناونیشان: ( <span class="font-black text-base">{{ $address ?: '........................................................' }}</span> )
                        </div>
                        <div>
                            مۆبایل ( <span class="font-black font-mono text-base">{{ $phoneNumber ?: '....................' }}</span> )
                        </div>
                    </div>
                </div>

                <!-- Legal Officer Attestation Block -->
                <div class="pt-6 px-2 text-justify text-sm font-bold leading-loose border-t border-gray-300">
                    <p>
                        ئامادەبوو لەپێشم بەڵێندەر <span class="whitespace-nowrap">( <span class="font-black text-base">{{ $visitorName }}</span> )</span> دوای دڵنیابوون لەناسنامەکەی و دەقی بەڵێننامەکەم بۆ خوێندەوە و دانی بەناوەڕۆکەکەی نا دوای ئەوە لەبەردەمم واژۆی کرد منیش پەسەندم کرد لە ڕێکەوتی ( <span dir="ltr" class="inline-block font-black font-mono text-base">{{ $txDate ? \Carbon\Carbon::parse($txDate)->format('Y/m') : date('Y/m') }}/ &nbsp; &nbsp; &nbsp; &nbsp;</span> )
                    </p>
                </div>
            @endif

            <!-- Legal Officer Signature Block (لای چەپ - تەنها ڕێکخەر و بەروار) -->
            <div class="pt-4 pb-2 px-2 flex items-end justify-end">
                <div class="text-center font-black space-y-2 min-w-[230px]">
                    <p class="text-base font-extrabold text-gray-800">ڕێکخەر:</p>
                    <p class="pt-3">
                        <span dir="ltr" class="inline-block font-mono text-base font-extrabold text-black">{{ $txDate ? \Carbon\Carbon::parse($txDate)->format('Y/m') : date('Y/m') }}/ &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;</span>
                    </p>
                </div>
            </div>
        </div>

        <!-- Footer: Date (right) | Barcode (center) | Address (left) -->
        <div class="relative z-10 mt-auto pt-1.5 border-t-2 border-black flex items-center justify-between gap-3 text-[11px] font-bold text-gray-800">
            <div class="font-mono text-right shrink-0">
                {{ date('Y-m-d') }}
            </div>
            <div class="text-center shrink-0">
                <svg id="pledgeBarcodeSvg" class="max-h-10 mx-auto"></svg>
            </div>
            <div class="text-left">
                حکومەتی هەرێمی کوردستان\ ناونیشان سلێمانی تەنیشت باخی بەختیاری
            </div>
        </div>

    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            JsBarcode("#pledgeBarcodeSvg", "*{{ $transaction->barcode }}*", {
                format: "CODE128",
                lineColor: "#000",
                width: 1.6,
                height: 28,
                displayValue: true,
                fontSize: 11,
                font: "monospace",
                textMargin: 1
            });
        });
    </script>
</body>
</html>
