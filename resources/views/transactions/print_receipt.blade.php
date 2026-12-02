@php
    if (!function_exists('toKurdishDigits')) {
        function toKurdishDigits($number) {
            return (string)$number;
        }
    }
@endphp
<!DOCTYPE html>
<html lang="ckb" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>پسولەی کەشف و خەمڵاندن - {{ $transaction->barcode }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700;800;900&family=Courier+Prime:wght@700&display=swap" rel="stylesheet">
    <style id="dynamicPrintStyle">
        @page {
            size: A4 landscape;
            margin: 4mm 5mm;
        }
    </style>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Vazirmatn', sans-serif;
            background-color: #0b1120;
            color: #000000;
            margin: 0;
            padding: 0;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .header-bg {
            background-color: #e5e7eb !important;
        }
        .gray-label-bg {
            background-color: #f3f4f6 !important;
        }
        .black-cell-border {
            border: 1.5px solid #000000 !important;
        }

        /* Default Screen & A4 Landscape Sheet */
        .sheet-container {
            background-color: #ffffff !important;
            border: 2px solid #000000 !important;
            padding: 5mm 7mm !important;
            border-radius: 2px;
            box-shadow: 0 15px 35px -5px rgba(0, 0, 0, 0.5);
            width: 282mm;
            max-width: 282mm;
            height: 194mm;
            max-height: 194mm;
            margin: 15px auto 25px auto;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            box-sizing: border-box !important;
        }

        /* Portrait Mode Override */
        body.mode-portrait .sheet-container {
            width: 196mm !important;
            max-width: 196mm !important;
            height: 280mm !important;
            max-height: 280mm !important;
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
            .sheet-container {
                box-shadow: none !important;
                border: 2px solid #000000 !important;
                margin: 0 auto !important;
                page-break-after: always !important;
                break-after: page !important;
                page-break-inside: avoid !important;
                break-inside: avoid !important;
                overflow: hidden !important;
            }
            .sheet-container:last-of-type {
                page-break-after: auto !important;
                break-after: auto !important;
            }
        }
    </style>
</head>
<body class="p-0 sm:p-2">

    @php
        $mode = $mode ?? 'both';
        $guarantorPledge = $transaction->getLinkedGuarantorPledge();
        if ($linkedPledge && $linkedPledge->is_guarantor_pledge) {
            $linkedPledge = $transaction->getLinkedCompanions()->where('is_guarantor_pledge', false)->first();
        }
        $hasLinked = !empty($linkedPledge);
        $hasGuarantor = !empty($guarantorPledge);
        $showMain = ($mode === 'both' || $mode === 'main');
        $showPledge = (($hasLinked || $hasGuarantor) && ($mode === 'both' || $mode === 'pledge'));
        $showGuarantor = false;
        $showUnified = (($hasLinked || $hasGuarantor) && $mode === 'unified');
    @endphp

    <!-- ========================================================================= -->
    <!-- FLOATING PRINT STUDIO & LAYOUT ADJUSTER (وەک تەواوی ڕاپۆرتەکانی تر)         -->
    <!-- ========================================================================= -->
    <x-print-layout-studio 
        docId="receipt_inspection" 
        targetId="studio-printable-target" 
        title="پسولەی کەشف و خەمڵاندن • {{ $transaction->barcode }}" 
        initialTop="0" 
        initialRight="0" 
        initialZoom="100">

        <!-- Custom Slot: Tabs & Orientation Switcher -->
        <div class="flex items-center gap-2 flex-wrap">
            @if($hasLinked || $hasGuarantor)
                <!-- Mode Switcher Tabs (هەمیشە ٢ پەڕە: دەفتەر + بەڵێننامەکان پێکەوە) -->
                <div class="bg-slate-950 p-0.5 rounded-xl border border-slate-800 flex items-center gap-1 text-[11px] font-bold">
                    <a href="{{ route('transactions.print_receipt', ['transaction' => $transaction->id, 'mode' => 'both']) }}" 
                       class="px-2.5 py-1 rounded-lg transition {{ $mode === 'both' ? 'bg-indigo-600 text-white shadow' : 'text-slate-400 hover:text-white' }}">
                        هەردوو پەڕە (۲)
                    </a>
                    <a href="{{ route('transactions.print_receipt', ['transaction' => $transaction->id, 'mode' => 'main']) }}" 
                       class="px-2.5 py-1 rounded-lg transition {{ $mode === 'main' ? 'bg-indigo-600 text-white shadow' : 'text-slate-400 hover:text-white' }}">
                        تەنها دەفتەر
                    </a>
                    <a href="{{ route('transactions.print_receipt', ['transaction' => $transaction->id, 'mode' => 'pledge']) }}" 
                       class="px-2.5 py-1 rounded-lg transition {{ $mode === 'pledge' ? 'bg-indigo-600 text-white shadow' : 'text-slate-400 hover:text-white' }}">
                        {{ $hasGuarantor ? 'بەڵێننامەکان پێکەوە' : 'تەنها بەڵێننامە' }}
                    </a>
                    <a href="{{ route('transactions.print_receipt', ['transaction' => $transaction->id, 'mode' => 'unified']) }}" 
                       class="px-2.5 py-1 rounded-lg transition {{ $mode === 'unified' ? 'bg-emerald-600 text-white shadow font-black' : 'text-emerald-300 hover:text-white' }}">
                        یەکگرتوو (١ پەڕە)
                    </a>
                </div>
            @endif

            <!-- Orientation Switcher -->
            <div class="bg-slate-950 p-0.5 rounded-xl border border-slate-800 flex items-center gap-1 text-[10px] font-bold">
                <button type="button" id="btnOrientLandscape" onclick="setOrientation('landscape')" 
                        class="px-2 py-1 rounded-lg bg-indigo-600 text-white transition flex items-center gap-1">
                    <span>🖼️</span>
                    <span>ئاسۆیی (A4)</span>
                </button>
                <button type="button" id="btnOrientPortrait" onclick="setOrientation('portrait')" 
                        class="px-2 py-1 rounded-lg text-slate-400 hover:text-white transition flex items-center gap-1">
                    <span>📄</span>
                    <span>ستوونی</span>
                </button>
            </div>
        </div>

    </x-print-layout-studio>

    <!-- Printable Sheets Container -->
    <div class="pt-3 pb-8">

        <!-- ========================================================================= -->
        <!-- SHEET 1: MAIN TRANSACTION INSPECTION SHEET (پەڕەی یەکەم: دەرهێنان)          -->
        <!-- ========================================================================= -->
        @if($showMain)
        <div id="receiptSheetMain" class="sheet-container studio-printable-target">
            <div>
                <!-- Header Box (Gray Full-width Banner) -->
                <div class="header-bg border-2 border-black px-3 py-1.5 mb-2 flex items-center justify-between text-black">
                    <!-- Left: Date Input Box -->
                    <div class="flex items-center space-x-2 space-x-reverse">
                        <span class="font-extrabold text-sm text-gray-900">به‌روار:</span>
                        <div class="bg-white border-2 border-black px-3 py-0.5 font-mono font-black text-sm text-center min-w-[125px]">
                            {{ $transaction->transaction_date ? $transaction->transaction_date->format('Y-m-d') : date('Y-m-d') }}
                        </div>
                    </div>

                    <!-- Center: Header Title & Transaction Type Sub-box -->
                    <div class="text-center space-y-1">
                        <h1 class="text-lg font-black tracking-wide text-black leading-none">پسولەی کەشف و خەمڵاندن</h1>
                        <div class="bg-white border-2 border-black px-6 py-0.5 inline-block font-black text-sm text-black shadow-sm leading-tight">
                            {{ $transaction->transactionType->name_kurdish ?? '' }}
                        </div>
                    </div>

                    <!-- Right: Directorate Title -->
                    <div class="text-right">
                        <h2 class="text-sm font-black text-gray-900">به‌ڕێوه‌به‌رایه‌تی گومرگی سلێمانی</h2>
                    </div>
                </div>

                <!-- Top Right Barcode Box -->
                <div class="flex justify-end mb-2">
                    <div class="border-2 border-black px-2 py-1 bg-white text-center inline-block min-w-[220px]">
                        <svg id="barcodeSvgMain" class="mx-auto" style="height: 36px;"></svg>
                    </div>
                </div>

                <!-- Main Content 2-Column Section -->
                <div class="grid grid-cols-12 gap-5 items-start">
                    
                    <!-- LEFT COLUMN: Duration Box & Fee Table -->
                    <div class="col-span-6 space-y-2">
                        @php
                            $typeId = (int)$transaction->transaction_type_id;
                            $typeName = $transaction->transactionType->name_kurdish ?? '';

                            $isSpecialFineType = in_array($typeId, [3, 4, 7]) || 
                                                  str_contains($typeName, 'ناوگۆڕین') || 
                                                  str_contains($typeName, 'ناو گۆڕین') || 
                                                  str_contains($typeName, 'دەفتەر گۆڕین') || 
                                                  str_contains($typeName, 'دەفتەرگۆڕین');

                            $hasDuration = $transaction->isFullBookletForm() && $transaction->start_date && $transaction->end_date;
                        @endphp

                        <!-- Duration / Validity Box (If applicable) -->
                        @if($hasDuration)
                            <div class="space-y-1 text-xs font-bold text-gray-900 bg-gray-50 border-2 border-black p-1.5 rounded-sm">
                                <div class="flex items-center justify-start space-x-2 space-x-reverse">
                                    <span class="min-w-[90px] text-left font-extrabold">تیبینى بۆ ماوهى:</span>
                                    <div class="bg-white border-2 border-black px-2.5 py-0.5 font-mono font-black text-center min-w-[36px]">
                                        {{ $transaction->num_years ?? 1 }}
                                    </div>
                                    <span class="font-extrabold">ساڵ</span>
                                </div>
                                <div class="flex items-center justify-start space-x-2 space-x-reverse">
                                    <span class="min-w-[90px] text-left font-extrabold">له به‌روارى:</span>
                                    <div class="bg-white border-2 border-black px-2.5 py-0.5 font-mono font-black text-center min-w-[120px]">
                                        {{ $transaction->start_date ? \Carbon\Carbon::parse($transaction->start_date)->format('Y-m-d') : date('Y-m-d') }}
                                    </div>
                                </div>
                                <div class="flex items-center justify-start space-x-2 space-x-reverse">
                                    <span class="min-w-[90px] text-left font-extrabold">بۆ به‌روارى:</span>
                                    <div class="bg-white border-2 border-black px-2.5 py-0.5 font-mono font-black text-center min-w-[120px]">
                                        {{ $transaction->end_date ? \Carbon\Carbon::parse($transaction->end_date)->format('Y-m-d') : date('Y-m-d', strtotime('+1 year')) }}
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Fees Breakdown Rows -->
                        <div class="space-y-1.5">
                            @if($transaction->pay_amount_years > 0)
                                <div class="flex items-center justify-start space-x-2 space-x-reverse text-xs font-bold">
                                    <div class="gray-label-bg border-2 border-black px-4 py-1 text-center min-w-[110px] text-black font-extrabold">رسم</div>
                                    <div class="bg-white border-2 border-black px-4 py-1 text-center font-mono font-black text-sm min-w-[140px] text-black">
                                        {{ number_format($transaction->pay_amount_years) }}
                                    </div>
                                </div>
                            @endif

                            @if($isSpecialFineType)
                                @if($transaction->pay_fine > 0 || $transaction->pay_inspection > 0)
                                    @php
                                        $fineVal = $transaction->pay_fine > 0 ? $transaction->pay_fine : $transaction->pay_inspection;
                                    @endphp
                                    <div class="flex items-center justify-start space-x-2 space-x-reverse text-xs font-bold">
                                        <div class="gray-label-bg border-2 border-black px-4 py-1 text-center min-w-[110px] text-black font-extrabold">سزا</div>
                                        <div class="bg-white border-2 border-black px-4 py-1 text-center font-mono font-black text-sm min-w-[140px] text-black">
                                            {{ number_format($fineVal) }}
                                        </div>
                                    </div>
                                @endif
                            @else
                                @if($transaction->pay_fine > 0)
                                    <div class="flex items-center justify-start space-x-2 space-x-reverse text-xs font-bold">
                                        <div class="gray-label-bg border-2 border-black px-4 py-1 text-center min-w-[110px] text-black font-extrabold">سزا</div>
                                        <div class="bg-white border-2 border-black px-4 py-1 text-center font-mono font-black text-sm min-w-[140px] text-black">
                                            {{ number_format($transaction->pay_fine) }}
                                        </div>
                                    </div>
                                @endif

                                @if($transaction->pay_inspection > 0)
                                    <div class="flex items-center justify-start space-x-2 space-x-reverse text-xs font-bold">
                                        <div class="gray-label-bg border-2 border-black px-4 py-1 text-center min-w-[110px] text-black font-extrabold">اجورکشف</div>
                                        <div class="bg-white border-2 border-black px-4 py-1 text-center font-mono font-black text-sm min-w-[140px] text-black">
                                            {{ number_format($transaction->pay_inspection) }}
                                        </div>
                                    </div>
                                @endif
                            @endif

                            @if($transaction->pay_stamp > 0)
                                <div class="flex items-center justify-start space-x-2 space-x-reverse text-xs font-bold">
                                    <div class="gray-label-bg border-2 border-black px-4 py-1 text-center min-w-[110px] text-black font-extrabold">پول</div>
                                    <div class="bg-white border-2 border-black px-4 py-1 text-center font-mono font-black text-sm min-w-[140px] text-black">
                                        {{ number_format($transaction->pay_stamp) }}
                                    </div>
                                </div>
                            @endif

                            @if($transaction->pay_form > 0)
                                <div class="flex items-center justify-start space-x-2 space-x-reverse text-xs font-bold">
                                    <div class="gray-label-bg border-2 border-black px-4 py-1 text-center min-w-[110px] text-black font-extrabold">فۆرم</div>
                                    <div class="bg-white border-2 border-black px-4 py-1 text-center font-mono font-black text-sm min-w-[140px] text-black">
                                        {{ number_format($transaction->pay_form) }}
                                    </div>
                                </div>
                            @endif

                            {{-- Total Pay --}}
                            <div class="flex items-center justify-start space-x-2 space-x-reverse text-xs font-black pt-1">
                                <div class="gray-label-bg border-2 border-black px-4 py-1.5 text-center min-w-[110px] text-black font-black text-sm">کۆی گشتی</div>
                                <div class="bg-white border-2 border-black px-4 py-1.5 text-center font-mono font-black text-base min-w-[140px] text-black">
                                    {{ number_format($transaction->total_pay) }}
                                </div>
                            </div>

                            <!-- Total in Words -->
                            <div class="border-2 border-black bg-emerald-50 px-2 py-1.5 rounded-sm">
                                <span class="text-[10px] font-bold text-gray-700 block leading-tight">کۆی گشتی بەپیت:</span>
                                <strong class="text-black font-black text-xs leading-snug block">
                                    {{ \App\Services\KurdishNumberToWords::convert($transaction->total_pay) }}
                                </strong>
                            </div>
                        </div>
                    </div>

                    <!-- RIGHT COLUMN: Vehicle & Citizen Details Table -->
                    <div class="col-span-6">
                        <table class="w-full border-collapse text-xs font-bold">
                            <tbody>
                                <tr>
                                    <td class="black-cell-border gray-label-bg py-1 px-2 w-1/3 text-center font-extrabold">جۆری مامەڵە</td>
                                    <td class="black-cell-border py-1 px-2 text-center font-black">{{ $transaction->transactionType->name_kurdish ?? '' }}</td>
                                </tr>
                                <tr>
                                    <td class="black-cell-border gray-label-bg py-1 px-2 text-center font-extrabold">ناوی هاووڵاتی</td>
                                    <td class="black-cell-border py-1 px-2 text-center font-black text-sm">
                                        {{ $transaction->visitor_name }}
                                        @if($transaction->visitor_name_eng)
                                            <span class="block text-[11px] font-bold text-gray-700">({{ $transaction->visitor_name_eng }})</span>
                                        @endif
                                    </td>
                                </tr>
                                @if($transaction->phone_number)
                                <tr>
                                    <td class="black-cell-border gray-label-bg py-1 px-2 text-center font-extrabold">ژمارەی مۆبایل</td>
                                    <td class="black-cell-border py-1 px-2 text-center font-mono font-bold">{{ $transaction->phone_number }}</td>
                                </tr>
                                @endif
                                @if($transaction->second_driver_name)
                                <tr>
                                    <td class="black-cell-border gray-label-bg py-1 px-2 text-center font-extrabold">شۆفێری دووەم</td>
                                    <td class="black-cell-border py-1 px-2 text-center font-bold">
                                        {{ $transaction->second_driver_name }}
                                        @if($transaction->second_driver_name_eng)
                                            <span class="block text-[10px] font-bold text-gray-700">({{ $transaction->second_driver_name_eng }})</span>
                                        @endif
                                    </td>
                                </tr>
                                @endif
                                <tr>
                                    <td class="black-cell-border gray-label-bg py-1 px-2 text-center font-extrabold">ژمارەی ئۆتۆمبێل</td>
                                    <td class="black-cell-border py-1 px-2 text-center">
                                        <div class="flex items-center justify-between px-2">
                                            <span class="font-mono font-black text-base">{{ $transaction->plate_number }}</span>
                                            <span class="border border-black px-2 py-0.2 text-[10px] font-black bg-white">{{ $transaction->plateType->name_kurdish ?? 'تایبەت' }}</span>
                                        </div>
                                    </td>
                                </tr>

                                @if(str_contains($typeName, 'ناو گۆڕین') && empty($transaction->chassis_number))
                                    <tr>
                                        <td class="black-cell-border gray-label-bg py-1 px-2 text-center font-extrabold">تێبینی</td>
                                        <td class="black-cell-border py-1 px-2 text-center font-mono">{{ $transaction->notes ?? '-' }}</td>
                                    </tr>
                                @else
                                    <tr>
                                        <td class="black-cell-border gray-label-bg py-1 px-2 text-center font-extrabold">جۆری ئۆتۆمبێل</td>
                                        <td class="black-cell-border py-1 px-2 text-center font-bold">{{ $transaction->carMake->name_kurdish ?? '' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="black-cell-border gray-label-bg py-1 px-2 text-center font-extrabold">شاسی</td>
                                        <td class="black-cell-border py-1 px-2 text-center font-mono font-black uppercase text-xs">{{ $transaction->chassis_number }}</td>
                                    </tr>
                                    <tr>
                                        <td class="black-cell-border gray-label-bg py-1 px-2 text-center font-extrabold">مۆدێل</td>
                                        <td class="black-cell-border py-1 px-2 text-center font-mono font-black">{{ $transaction->model_year }}</td>
                                    </tr>
                                    <tr>
                                        <td class="black-cell-border gray-label-bg py-1 px-2 text-center font-extrabold">ڕەنگی ئۆتۆمبێل</td>
                                        <td class="black-cell-border py-1 px-2 text-center font-bold">{{ $transaction->carColor->name_kurdish ?? '' }}</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Lost Booklet Official Note (ئاماژە بە ونبوونی دەفتەر) -->
            @if($transaction->is_booklet_lost || !empty($transaction->lost_letter_number))
                <div class="border-2 border-black p-2 my-2 bg-gray-50 text-xs font-black text-black leading-relaxed text-right">
                    <span class="underline">تێبینی:</span>
                    <span>ئاماژە بە ونبوونی دەفتەری ئۆتۆمبێلی ناوبراو، پاڵپشت بە نووسراوی {{ $transaction->lost_directorate_name ?: 'بەڕێوەبەرایەتی ونبووەکان' }} ژمارە ( <span class="font-mono text-sm underline font-extrabold">{{ $transaction->lost_letter_number ?: '..................' }}</span> ) لە ڕێکەوتی ( <span class="font-mono text-sm underline font-extrabold">{{ $transaction->lost_letter_date ? $transaction->lost_letter_date->format('Y-m-d') : '..................' }}</span> ).</span>
                </div>
            @endif

            <!-- Guarantor Details Note on Main Inspection Sheet -->
            @if($transaction->has_guarantor || !empty($transaction->guarantor_name))
                <div class="border-2 border-black p-2 my-1.5 bg-indigo-50 text-xs font-bold text-black leading-relaxed text-right">
                    <span class="font-black underline">زانیاری کەسی کەفیل (دانیشتووی هاووڵاتی: {{ $transaction->citizen_country ?: '-' }}):</span>
                    <span class="mr-2">ناوی کەفیل: <strong class="font-black">{{ $transaction->guarantor_name ?: '-' }}</strong></span>
                    <span class="mr-2">| ناسنامە: <strong class="font-mono font-black">{{ $transaction->guarantor_passport_number ?: '-' }}</strong></span>
                    <span class="mr-2">| مۆبایل: <strong class="font-mono font-black" dir="ltr">{{ $transaction->guarantor_phone ?: '-' }}</strong></span>
                    <span class="mr-2">| ناونیشان: <strong>{{ $transaction->guarantor_address ?: '-' }}</strong></span>
                </div>
            @endif

            <!-- Bottom Signatures Section -->
            <div class="grid grid-cols-2 gap-12 pt-6 text-center text-base font-black border-t-2 border-black mt-auto">
                <!-- Left Signature: Estimator (خەمڵێنەر) -->
                <div class="space-y-2 flex flex-col items-center">
                    <p class="text-lg text-gray-900 font-black">خەمڵێنەر</p>
                    <div class="bg-white border-2 border-black px-8 py-1.5 font-black text-center min-w-[220px] text-gray-900 text-base">
                        {{ $transaction->inspected_by ?? (auth()->user()?->name ?? 'امجد صالح عبدالله') }}
                    </div>
                    <div class="bg-white border-2 border-black px-6 py-1 font-mono font-black text-center min-w-[160px] text-gray-900 text-base">
                        {{ $transaction->inspected_at ? $transaction->inspected_at->format('Y-m-d') : date('Y-m-d') }}
                    </div>
                </div>

                <!-- Right Signature: Auditor (ووردبین) -->
                <div class="space-y-2 flex flex-col items-center">
                    <p class="text-lg text-gray-900 font-black">ووردبین</p>
                    <div class="bg-white border-2 border-black px-6 py-1.5 font-mono font-black text-center min-w-[180px] text-gray-900 text-base mt-10">
                        {{ $transaction->audited_at ? $transaction->audited_at->format('Y-m-d') : ($transaction->is_audited ? date('Y-m-d') : ' ') }}
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- ========================================================================= -->
        <!-- SHEET 2: COMPANION PLEDGE INSPECTION SHEET (پەڕەی دووەم: بەڵێننامەی هاوپێچ)  -->
        <!-- ========================================================================= -->
        @if($showPledge)
        <div id="receiptSheetPledge" class="sheet-container studio-printable-target">
            <div>
                <!-- Header Box (Gray Full-width Banner) -->
                <div class="header-bg border-2 border-black px-3 py-1.5 mb-2 flex items-center justify-between text-black">
                    <!-- Left: Date Input Box -->
                    <div class="flex items-center space-x-2 space-x-reverse">
                        <span class="font-extrabold text-sm text-gray-900">به‌روار:</span>
                        <div class="bg-white border-2 border-black px-3 py-0.5 font-mono font-black text-sm text-center min-w-[125px]">
                            {{ $linkedPledge->transaction_date ? $linkedPledge->transaction_date->format('Y-m-d') : date('Y-m-d') }}
                        </div>
                    </div>

                    <!-- Center: Header Title & Transaction Type Sub-box -->
                    @php
                        $pBase = $linkedPledge ?? $guarantorPledge;
                        $pCount = ($hasLinked ? 1 : 0) + ($hasGuarantor ? 1 : 0);
                        $pRasmTasdiq = (float)($linkedPledge?->pay_amount_years ?? 0) + (float)($guarantorPledge?->pay_amount_years ?? 0);
                        $pRawForm = (float)($linkedPledge?->pay_form ?? 0) + (float)($guarantorPledge?->pay_form ?? 0);
                        $pTasdiq = $pRasmTasdiq > 0 ? $pRasmTasdiq : $pRawForm;
                        $pForm = $pRasmTasdiq > 0 ? $pRawForm : 0;
                        $pStamp = (float)($linkedPledge?->pay_stamp ?? 0) + (float)($guarantorPledge?->pay_stamp ?? 0);
                        $pInspect = (float)($linkedPledge?->pay_inspection ?? 0) + (float)($guarantorPledge?->pay_inspection ?? 0);
                        $pTotal = (float)($linkedPledge?->total_pay ?? 0) + (float)($guarantorPledge?->total_pay ?? 0);
                    @endphp
                    <div class="text-center space-y-1">
                        <h1 class="text-lg font-black tracking-wide text-black leading-none">پسولەی کەشف و خەمڵاندن</h1>
                        <div class="bg-amber-100 border-2 border-black px-6 py-0.5 inline-block font-black text-sm text-black shadow-sm leading-tight">
                            {{ $hasGuarantor ? 'بەڵێننامەی هاووڵاتی + بەڵێننامەی کەفیل (پێکەوە)' : 'بەڵێننامەی یاسایی (هاوپێچی دەرهێنان)' }}
                        </div>
                    </div>

                    <!-- Right: Directorate Title -->
                    <div class="text-right">
                        <h2 class="text-sm font-black text-gray-900">به‌ڕێوه‌به‌رایه‌تی گومرگی سلێمانی</h2>
                    </div>
                </div>

                <!-- Top Right Barcode Box (١ یان ٢ بارکۆد بۆ بەڵێننامەکان) -->
                <div class="flex justify-end gap-2 mb-2 flex-wrap">
                    @if($hasLinked)
                    <div class="border-2 border-black px-2 py-1 bg-white text-center inline-block min-w-[200px]">
                        @if($hasGuarantor)<div class="text-[9px] font-black text-gray-700">بەڵێننامەی هاووڵاتی</div>@endif
                        <svg id="barcodeSvgPledge" class="mx-auto" style="height: 36px;"></svg>
                    </div>
                    @endif
                    @if($hasGuarantor)
                    <div class="border-2 border-black px-2 py-1 bg-indigo-50 text-center inline-block min-w-[200px]">
                        <div class="text-[9px] font-black text-indigo-900">بەڵێننامەی کەفیل</div>
                        <svg id="barcodeSvgPledgeGuarantor" class="mx-auto" style="height: 36px;"></svg>
                    </div>
                    @endif
                </div>

                <!-- Main Content 2-Column Section -->
                <div class="grid grid-cols-12 gap-5 items-start">
                    
                    <!-- LEFT COLUMN: Fee Table for Pledges -->
                    <div class="col-span-6 space-y-2">
                        <!-- Fees Breakdown Rows -->
                        <div class="space-y-1.5">
                            @if($pTasdiq > 0)
                                <div class="flex items-center justify-start space-x-2 space-x-reverse text-xs font-bold">
                                    <div class="gray-label-bg border-2 border-black px-3 py-1 text-center min-w-[140px] text-black font-extrabold">ڕەسمی تەسدیق{{ $pCount > 1 ? ' (' . toKurdishDigits($pCount) . ' دانە)' : '' }}</div>
                                    <div class="bg-white border-2 border-black px-4 py-1 text-center font-mono font-black text-sm min-w-[130px] text-black">
                                        {{ number_format($pTasdiq) }}
                                    </div>
                                </div>
                            @endif

                            @if($pStamp > 0)
                                <div class="flex items-center justify-start space-x-2 space-x-reverse text-xs font-bold">
                                    <div class="gray-label-bg border-2 border-black px-3 py-1 text-center min-w-[140px] text-black font-extrabold">ڕەسمی پوول</div>
                                    <div class="bg-white border-2 border-black px-4 py-1 text-center font-mono font-black text-sm min-w-[130px] text-black">
                                        {{ number_format($pStamp) }}
                                    </div>
                                </div>
                            @endif

                            @if($pForm > 0)
                                <div class="flex items-center justify-start space-x-2 space-x-reverse text-xs font-bold">
                                    <div class="gray-label-bg border-2 border-black px-3 py-1 text-center min-w-[140px] text-black font-extrabold">ڕەسمی فۆڕم</div>
                                    <div class="bg-white border-2 border-black px-4 py-1 text-center font-mono font-black text-sm min-w-[130px] text-black">
                                        {{ number_format($pForm) }}
                                    </div>
                                </div>
                            @endif

                            @if($pInspect > 0)
                                <div class="flex items-center justify-start space-x-2 space-x-reverse text-xs font-bold">
                                    <div class="gray-label-bg border-2 border-black px-3 py-1 text-center min-w-[140px] text-black font-extrabold">اجورکشف</div>
                                    <div class="bg-white border-2 border-black px-4 py-1 text-center font-mono font-black text-sm min-w-[130px] text-black">
                                        {{ number_format($pInspect) }}
                                    </div>
                                </div>
                            @endif

                            {{-- Total Pay --}}
                            <div class="flex items-center justify-start space-x-2 space-x-reverse text-xs font-black pt-1">
                                <div class="gray-label-bg border-2 border-black px-3 py-1.5 text-center min-w-[140px] text-black font-black text-sm">کۆی گشتی</div>
                                <div class="bg-white border-2 border-black px-4 py-1.5 text-center font-mono font-black text-base min-w-[130px] text-black">
                                    {{ number_format($pTotal) }}
                                </div>
                            </div>

                            <!-- Total in Words -->
                            <div class="border-2 border-black bg-emerald-50 px-2 py-1.5 rounded-sm">
                                <span class="text-[10px] font-bold text-gray-700 block leading-tight">کۆی گشتی بەپیت:</span>
                                <strong class="text-black font-black text-xs leading-snug block">
                                    {{ \App\Services\KurdishNumberToWords::convert($pTotal) }}
                                </strong>
                            </div>
                        </div>
                    </div>

                    <!-- RIGHT COLUMN: Vehicle, Citizen & Guarantor Details Table -->
                    <div class="col-span-6">
                        <table class="w-full border-collapse text-xs font-bold">
                            <tbody>
                                <tr>
                                    <td class="black-cell-border gray-label-bg py-1 px-2 w-1/3 text-center font-extrabold">جۆری مامەڵە</td>
                                    <td class="black-cell-border py-1 px-2 text-center font-black">{{ $hasGuarantor ? 'بەڵێننامەی هاووڵاتی + کەفیل' : 'بەڵێننامەی یاسایی' }}</td>
                                </tr>
                                <tr>
                                    <td class="black-cell-border gray-label-bg py-1 px-2 text-center font-extrabold">ناوی هاووڵاتی</td>
                                    <td class="black-cell-border py-1 px-2 text-center font-black text-sm">
                                        {{ $pBase->visitor_name }}
                                        @if($pBase->visitor_name_eng)
                                            <span class="block text-[11px] font-bold text-gray-700">({{ $pBase->visitor_name_eng }})</span>
                                        @endif
                                    </td>
                                </tr>
                                @if($hasGuarantor)
                                <tr class="bg-indigo-50">
                                    <td class="black-cell-border gray-label-bg py-1 px-2 text-center font-extrabold">ناوی کەفیل</td>
                                    <td class="black-cell-border py-1 px-2 text-center font-black text-sm">
                                        {{ $guarantorPledge->guarantor_name ?: '-' }}
                                        @if($guarantorPledge->guarantor_passport_number)
                                            <span class="block text-[10px] font-mono text-gray-700">ناسنامە/پاسپۆرت: {{ $guarantorPledge->guarantor_passport_number }} | مۆبایل: {{ $guarantorPledge->guarantor_phone ?: '-' }}</span>
                                        @endif
                                    </td>
                                </tr>
                                @endif
                                @if($linkedPledge->phone_number)
                                <tr>
                                    <td class="black-cell-border gray-label-bg py-1 px-2 text-center font-extrabold">ژمارەی مۆبایل</td>
                                    <td class="black-cell-border py-1 px-2 text-center font-mono font-bold">{{ $linkedPledge->phone_number }}</td>
                                </tr>
                                @endif
                                @if($linkedPledge->second_driver_name)
                                <tr>
                                    <td class="black-cell-border gray-label-bg py-1 px-2 text-center font-extrabold">شۆفێری دووەم</td>
                                    <td class="black-cell-border py-1 px-2 text-center font-bold">
                                        {{ $linkedPledge->second_driver_name }}
                                    </td>
                                </tr>
                                @endif
                                <tr>
                                    <td class="black-cell-border gray-label-bg py-1 px-2 text-center font-extrabold">ژمارەی ئۆتۆمبێل</td>
                                    <td class="black-cell-border py-1 px-2 text-center">
                                        <div class="flex items-center justify-between px-2">
                                            <span class="font-mono font-black text-base">{{ $linkedPledge->plate_number }}</span>
                                            <span class="border border-black px-2 py-0.2 text-[10px] font-black bg-white">{{ $linkedPledge->plateType->name_kurdish ?? 'تایبەت' }}</span>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="black-cell-border gray-label-bg py-1 px-2 text-center font-extrabold">جۆری ئۆتۆمبێل</td>
                                    <td class="black-cell-border py-1 px-2 text-center font-bold">{{ $linkedPledge->carMake->name_kurdish ?? '' }}</td>
                                </tr>
                                <tr>
                                    <td class="black-cell-border gray-label-bg py-1 px-2 text-center font-extrabold">شاسی</td>
                                    <td class="black-cell-border py-1 px-2 text-center font-mono font-black uppercase text-xs">{{ $linkedPledge->chassis_number }}</td>
                                </tr>
                                <tr>
                                    <td class="black-cell-border gray-label-bg py-1 px-2 text-center font-extrabold">مۆدێل</td>
                                    <td class="black-cell-border py-1 px-2 text-center font-mono font-black">{{ $linkedPledge->model_year }}</td>
                                </tr>
                                <tr>
                                    <td class="black-cell-border gray-label-bg py-1 px-2 text-center font-extrabold">ڕەنگی ئۆتۆمبێل</td>
                                    <td class="black-cell-border py-1 px-2 text-center font-bold">{{ $linkedPledge->carColor->name_kurdish ?? '' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Lost Booklet Official Note for Pledge (ئاماژە بە ونبوونی دەفتەر) -->
            @php
                $pledgeLostTx = ($transaction->is_booklet_lost || !empty($transaction->lost_letter_number)) ? $transaction : ($linkedPledge && ($linkedPledge->is_booklet_lost || !empty($linkedPledge->lost_letter_number)) ? $linkedPledge : null);
            @endphp
            @if($pledgeLostTx)
                <div class="border-2 border-black p-2 my-2 bg-gray-50 text-xs font-black text-black leading-relaxed text-right">
                    <span class="underline">تێبینی:</span>
                    <span>ئاماژە بە ونبوونی دەفتەری ئۆتۆمبێلی ناوبراو، پاڵپشت بە نووسراوی {{ $pledgeLostTx->lost_directorate_name ?: 'بەڕێوەبەرایەتی ونبووەکان' }} ژمارە ( <span class="font-mono text-sm underline font-extrabold">{{ $pledgeLostTx->lost_letter_number ?: '..................' }}</span> ) لە ڕێکەوتی ( <span class="font-mono text-sm underline font-extrabold">{{ $pledgeLostTx->lost_letter_date ? $pledgeLostTx->lost_letter_date->format('Y-m-d') : '..................' }}</span> ).</span>
                </div>
            @endif

            <!-- Bottom Signatures Section -->
            <div class="grid grid-cols-2 gap-12 pt-6 text-center text-base font-black border-t-2 border-black mt-auto">
                <!-- Left Signature: Estimator (خەمڵێنەر) -->
                <div class="space-y-2 flex flex-col items-center">
                    <p class="text-lg text-gray-900 font-black">خەمڵێنەر</p>
                    <div class="bg-white border-2 border-black px-8 py-1.5 font-black text-center min-w-[220px] text-gray-900 text-base">
                        {{ $linkedPledge->inspected_by ?? ($transaction->inspected_by ?? (auth()->user()?->name ?? 'امجد صالح عبدالله')) }}
                    </div>
                    <div class="bg-white border-2 border-black px-6 py-1 font-mono font-black text-center min-w-[160px] text-gray-900 text-base">
                        {{ $linkedPledge->inspected_at ? $linkedPledge->inspected_at->format('Y-m-d') : date('Y-m-d') }}
                    </div>
                </div>

                <!-- Right Signature: Auditor (ووردبین) -->
                <div class="space-y-2 flex flex-col items-center">
                    <p class="text-lg text-gray-900 font-black">ووردبین</p>
                    <div class="bg-white border-2 border-black px-6 py-1.5 font-mono font-black text-center min-w-[180px] text-gray-900 text-base mt-10">
                        {{ $linkedPledge->audited_at ? $linkedPledge->audited_at->format('Y-m-d') : ($linkedPledge->is_audited ? date('Y-m-d') : ' ') }}
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- ========================================================================= -->
        <!-- SHEET 3: GUARANTOR PLEDGE INSPECTION SHEET (پەڕەی سێیەم: بەڵێننامەی کەفیل) -->
        <!-- ========================================================================= -->
        @if($showGuarantor)
        <div id="receiptSheetGuarantor" class="sheet-container studio-printable-target">
            <div>
                <div class="header-bg border-2 border-black px-3 py-1.5 mb-2 flex items-center justify-between text-black">
                    <div class="flex items-center space-x-2 space-x-reverse">
                        <span class="font-extrabold text-sm text-gray-900">به‌روار:</span>
                        <div class="bg-white border-2 border-black px-3 py-0.5 font-mono font-black text-sm text-center min-w-[125px]">
                            {{ $guarantorPledge->transaction_date ? $guarantorPledge->transaction_date->format('Y-m-d') : date('Y-m-d') }}
                        </div>
                    </div>

                    <div class="text-center space-y-1">
                        <h1 class="text-lg font-black tracking-wide text-black leading-none">پسولەی کەشف و خەمڵاندن</h1>
                        <div class="bg-indigo-100 border-2 border-black px-6 py-0.5 inline-block font-black text-sm text-black shadow-sm leading-tight">
                            بەڵێننامەی کەفیل (هاوپێچی دەرهێنان)
                        </div>
                    </div>

                    <div class="text-right">
                        <h2 class="text-sm font-black text-gray-900">به‌ڕێوه‌به‌رایه‌تی گومرگی سلێمانی</h2>
                    </div>
                </div>

                <div class="flex justify-end mb-2">
                    <div class="border-2 border-black px-2 py-1 bg-white text-center inline-block min-w-[220px]">
                        <svg id="barcodeSvgGuarantor" class="mx-auto" style="height: 36px;"></svg>
                    </div>
                </div>

                <div class="grid grid-cols-12 gap-5 items-start">
                    <div class="col-span-6 space-y-2">
                        <div class="space-y-1.5">
                            @if($guarantorPledge->pay_form > 0)
                                <div class="flex items-center justify-start space-x-2 space-x-reverse text-xs font-bold">
                                    <div class="gray-label-bg border-2 border-black px-4 py-1 text-center min-w-[110px] text-black font-extrabold">فۆرم</div>
                                    <div class="bg-white border-2 border-black px-4 py-1 text-center font-mono font-black text-sm min-w-[140px] text-black">
                                        {{ number_format($guarantorPledge->pay_form) }}
                                    </div>
                                </div>
                            @endif
                            @if($guarantorPledge->pay_stamp > 0)
                                <div class="flex items-center justify-start space-x-2 space-x-reverse text-xs font-bold">
                                    <div class="gray-label-bg border-2 border-black px-4 py-1 text-center min-w-[110px] text-black font-extrabold">پوول</div>
                                    <div class="bg-white border-2 border-black px-4 py-1 text-center font-mono font-black text-sm min-w-[140px] text-black">
                                        {{ number_format($guarantorPledge->pay_stamp) }}
                                    </div>
                                </div>
                            @endif
                            <div class="flex items-center justify-start space-x-2 space-x-reverse text-xs font-black pt-1">
                                <div class="header-bg border-2 border-black px-4 py-1.5 text-center min-w-[110px] text-black text-sm font-black">کۆی گشتی</div>
                                <div class="bg-white border-2 border-black px-4 py-1.5 text-center font-mono font-black text-base min-w-[140px] text-black">
                                    {{ number_format($guarantorPledge->total_pay) }} د.ع
                                </div>
                            </div>
                        </div>
                        <div class="border-2 border-black p-2 bg-gray-50 text-xs font-black text-black">
                            {{ \App\Services\KurdishNumberToWords::convert($guarantorPledge->total_pay) }}
                        </div>
                    </div>

                    <div class="col-span-6">
                        <table class="w-full border-collapse text-xs font-bold text-black">
                            <tbody>
                                <tr>
                                    <td class="black-cell-border gray-label-bg py-1 px-2 text-center font-extrabold w-1/3">جۆری مامەڵە</td>
                                    <td class="black-cell-border py-1 px-2 text-center font-black text-indigo-900">بەڵێننامەی کەفیل</td>
                                </tr>
                                <tr>
                                    <td class="black-cell-border gray-label-bg py-1 px-2 text-center font-extrabold">ناوی کەفیل</td>
                                    <td class="black-cell-border py-1 px-2 text-center font-black">{{ $guarantorPledge->guarantor_name ?: $transaction->guarantor_name }}</td>
                                </tr>
                                <tr>
                                    <td class="black-cell-border gray-label-bg py-1 px-2 text-center font-extrabold">ناسنامە و مۆبایلی کەفیل</td>
                                    <td class="black-cell-border py-1 px-2 text-center font-mono font-bold">{{ $guarantorPledge->guarantor_passport_number ?: $transaction->guarantor_passport_number }} | {{ $guarantorPledge->guarantor_phone ?: $transaction->guarantor_phone }}</td>
                                </tr>
                                <tr>
                                    <td class="black-cell-border gray-label-bg py-1 px-2 text-center font-extrabold">ناوی هاووڵاتی (دانیشتووی)</td>
                                    <td class="black-cell-border py-1 px-2 text-center font-black">{{ $guarantorPledge->visitor_name }} ({{ $guarantorPledge->citizen_country ?: $transaction->citizen_country }})</td>
                                </tr>
                                <tr>
                                    <td class="black-cell-border gray-label-bg py-1 px-2 text-center font-extrabold">ژمارەی ئۆتۆمبێل</td>
                                    <td class="black-cell-border py-1 px-2 text-center font-mono font-black">{{ $guarantorPledge->plate_number }} ({{ $guarantorPledge->plateType->name_kurdish ?? 'تایبەت' }})</td>
                                </tr>
                                <tr>
                                    <td class="black-cell-border gray-label-bg py-1 px-2 text-center font-extrabold">جۆری ئۆتۆمبێل / شاسی</td>
                                    <td class="black-cell-border py-1 px-2 text-center font-bold">{{ $guarantorPledge->carMake->name_kurdish ?? '' }} - <span class="font-mono">{{ $guarantorPledge->chassis_number }}</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-12 pt-6 text-center text-base font-black border-t-2 border-black mt-auto">
                <div class="space-y-2 flex flex-col items-center">
                    <p class="text-lg text-gray-900 font-black">خەمڵێنەر</p>
                    <div class="bg-white border-2 border-black px-8 py-1.5 font-black text-center min-w-[220px] text-gray-900 text-base">
                        {{ $guarantorPledge->inspected_by ?? ($transaction->inspected_by ?? (auth()->user()?->name ?? 'امجد صالح عبدالله')) }}
                    </div>
                    <div class="bg-white border-2 border-black px-6 py-1 font-mono font-black text-center min-w-[160px] text-gray-900 text-base">
                        {{ $guarantorPledge->inspected_at ? $guarantorPledge->inspected_at->format('Y-m-d') : date('Y-m-d') }}
                    </div>
                </div>

                <div class="space-y-2 flex flex-col items-center">
                    <p class="text-lg text-gray-900 font-black">ووردبین</p>
                    <div class="bg-white border-2 border-black px-6 py-1.5 font-mono font-black text-center min-w-[180px] text-gray-900 text-base mt-10">
                        {{ $guarantorPledge->audited_at ? $guarantorPledge->audited_at->format('Y-m-d') : ($guarantorPledge->is_audited ? date('Y-m-d') : ' ') }}
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- ========================================================================= -->
        <!-- SHEET 4 (OPTIONAL): UNIFIED 1-PAGE INSPECTION SHEET (تەخمینی یەکگرتوو)     -->
        <!-- ========================================================================= -->
        @if($showUnified)
        @php
            $uCount = 1 + ($hasLinked ? 1 : 0) + ($hasGuarantor ? 1 : 0);
            $uRasm = (float)$transaction->pay_amount_years;
            $uInspect = (float)$transaction->pay_inspection;
            $uFine = (float)$transaction->pay_fine + ($linkedPledge ? (float)$linkedPledge->pay_fine : 0) + ($guarantorPledge ? (float)$guarantorPledge->pay_fine : 0);
            $uStamp = (float)$transaction->pay_stamp + ($linkedPledge ? (float)$linkedPledge->pay_stamp : 0) + ($guarantorPledge ? (float)$guarantorPledge->pay_stamp : 0);
            $uForm = (float)$transaction->pay_form + ($linkedPledge ? (float)$linkedPledge->pay_form : 0) + ($guarantorPledge ? (float)$guarantorPledge->pay_form : 0);
            $uTotal = $uRasm + $uInspect + $uFine + $uStamp + $uForm;
        @endphp
        <div id="receiptSheetUnified" class="sheet-container studio-printable-target">
            <div>
                <div class="header-bg border-2 border-black px-3 py-1.5 mb-2 flex items-center justify-between text-black">
                    <div class="flex items-center space-x-2 space-x-reverse">
                        <span class="font-extrabold text-sm text-gray-900">به‌روار:</span>
                        <div class="bg-white border-2 border-black px-3 py-0.5 font-mono font-black text-sm text-center min-w-[125px]">
                            {{ $transaction->transaction_date ? $transaction->transaction_date->format('Y-m-d') : date('Y-m-d') }}
                        </div>
                    </div>

                    <div class="text-center space-y-1">
                        <h1 class="text-lg font-black tracking-wide text-black leading-none">پسولەی کەشف و خەمڵاندن</h1>
                        <div class="bg-white border-2 border-black px-5 py-0.5 inline-block font-black text-xs sm:text-sm text-black shadow-sm leading-tight">
                            دەرهێنانی دەفتەر + بەڵێننامەی دەفتەر{{ $hasGuarantor ? ' + بەڵێننامەی کەفیل' : '' }}
                        </div>
                    </div>

                    <div class="text-right">
                        <h2 class="text-sm font-black text-gray-900">به‌ڕێوه‌به‌رایه‌تی گومرگی سلێمانی</h2>
                    </div>
                </div>

                <!-- Barcodes Row -->
                <div class="flex justify-end gap-2 mb-2 flex-wrap">
                    <div class="border-2 border-black px-2 py-1 bg-white text-center inline-block min-w-[170px]">
                        <div class="text-[9px] font-black text-gray-700">دەفتەر</div>
                        <svg id="barcodeSvgUnifiedMain" class="mx-auto" style="height: 32px;"></svg>
                    </div>
                    @if($hasLinked)
                    <div class="border-2 border-black px-2 py-1 bg-amber-50 text-center inline-block min-w-[170px]">
                        <div class="text-[9px] font-black text-gray-700">بەڵێننامەی دەفتەر</div>
                        <svg id="barcodeSvgUnifiedPledge" class="mx-auto" style="height: 32px;"></svg>
                    </div>
                    @endif
                    @if($hasGuarantor)
                    <div class="border-2 border-black px-2 py-1 bg-indigo-50 text-center inline-block min-w-[170px]">
                        <div class="text-[9px] font-black text-gray-700">بەڵێننامەی کەفیل</div>
                        <svg id="barcodeSvgUnifiedGuarantor" class="mx-auto" style="height: 32px;"></svg>
                    </div>
                    @endif
                </div>

                <div class="grid grid-cols-12 gap-5 items-start">
                    <!-- LEFT COLUMN: Duration Box & Combined Fees -->
                    <div class="col-span-6 space-y-2">
                        @if($transaction->isFullBookletForm() && $transaction->start_date && $transaction->end_date)
                            <div class="space-y-1 text-xs font-bold text-gray-900 bg-gray-50 border-2 border-black p-1.5 rounded-sm">
                                <div class="flex items-center justify-start space-x-2 space-x-reverse">
                                    <span class="min-w-[90px] text-left font-extrabold">تیبینى بۆ ماوهى:</span>
                                    <div class="bg-white border-2 border-black px-2.5 py-0.5 font-mono font-black text-center min-w-[36px]">{{ $transaction->num_years ?? 1 }}</div>
                                    <span class="font-extrabold">ساڵ</span>
                                </div>
                                <div class="flex items-center justify-start space-x-2 space-x-reverse">
                                    <span class="min-w-[90px] text-left font-extrabold">له به‌روارى:</span>
                                    <div class="bg-white border-2 border-black px-2.5 py-0.5 font-mono font-black text-center min-w-[120px]">{{ \Carbon\Carbon::parse($transaction->start_date)->format('Y-m-d') }}</div>
                                </div>
                                <div class="flex items-center justify-start space-x-2 space-x-reverse">
                                    <span class="min-w-[90px] text-left font-extrabold">بۆ به‌روارى:</span>
                                    <div class="bg-white border-2 border-black px-2.5 py-0.5 font-mono font-black text-center min-w-[120px]">{{ \Carbon\Carbon::parse($transaction->end_date)->format('Y-m-d') }}</div>
                                </div>
                            </div>
                        @endif

                        <div class="space-y-1">
                            @if($uRasm > 0)
                                <div class="flex items-center justify-start space-x-2 space-x-reverse text-xs font-bold">
                                    <div class="gray-label-bg border-2 border-black px-3 py-1 text-center min-w-[155px] text-black font-extrabold">رسم (١ دەفتەر)</div>
                                    <div class="bg-white border-2 border-black px-4 py-1 text-center font-mono font-black text-sm min-w-[130px] text-black">{{ number_format($uRasm) }}</div>
                                </div>
                            @endif
                            @if($uInspect > 0)
                                <div class="flex items-center justify-start space-x-2 space-x-reverse text-xs font-bold">
                                    <div class="gray-label-bg border-2 border-black px-3 py-1 text-center min-w-[155px] text-black font-extrabold">اجورکشف (١ دانە)</div>
                                    <div class="bg-white border-2 border-black px-4 py-1 text-center font-mono font-black text-sm min-w-[130px] text-black">{{ number_format($uInspect) }}</div>
                                </div>
                            @endif
                            @if($uFine > 0)
                                <div class="flex items-center justify-start space-x-2 space-x-reverse text-xs font-bold">
                                    <div class="gray-label-bg border-2 border-black px-3 py-1 text-center min-w-[155px] text-black font-extrabold">سزا</div>
                                    <div class="bg-white border-2 border-black px-4 py-1 text-center font-mono font-black text-sm min-w-[130px] text-black">{{ number_format($uFine) }}</div>
                                </div>
                            @endif
                            @php
                                $uPledgeCount = ($hasLinked ? 1 : 0) + ($hasGuarantor ? 1 : 0);
                                $uPledgeStamp = ($linkedPledge ? (float)$linkedPledge->pay_stamp : 0) + ($guarantorPledge ? (float)$guarantorPledge->pay_stamp : 0);
                                $uPledgeTasdiq = ($linkedPledge ? (float)$linkedPledge->pay_form : 0) + ($guarantorPledge ? (float)$guarantorPledge->pay_form : 0);
                            @endphp
                            <div class="flex items-center justify-start space-x-2 space-x-reverse text-xs font-bold">
                                <div class="bg-amber-50 border-2 border-black px-3 py-1 text-center min-w-[165px] text-black font-extrabold">پوول (١ دەفتەر)</div>
                                <div class="bg-white border-2 border-black px-4 py-1 text-center font-mono font-black text-sm min-w-[120px] text-black">{{ number_format($transaction->pay_stamp) }}</div>
                            </div>
                            <div class="flex items-center justify-start space-x-2 space-x-reverse text-xs font-bold">
                                <div class="bg-indigo-50 border-2 border-black px-3 py-1 text-center min-w-[165px] text-black font-extrabold">فۆڕم (١ دەفتەر)</div>
                                <div class="bg-white border-2 border-black px-4 py-1 text-center font-mono font-black text-sm min-w-[120px] text-black">{{ number_format($transaction->pay_form) }}</div>
                            </div>
                            <div class="flex items-center justify-start space-x-2 space-x-reverse text-xs font-bold">
                                <div class="bg-emerald-50 border-2 border-black px-3 py-1 text-center min-w-[165px] text-black font-extrabold">ڕەسمی پوول ({{ $uPledgeCount }} بەڵێننامە)</div>
                                <div class="bg-white border-2 border-black px-4 py-1 text-center font-mono font-black text-sm min-w-[120px] text-black">{{ number_format($uPledgeStamp) }}</div>
                            </div>
                            <div class="flex items-center justify-start space-x-2 space-x-reverse text-xs font-bold">
                                <div class="bg-emerald-50 border-2 border-black px-3 py-1 text-center min-w-[165px] text-black font-extrabold">ڕەسمی تەسدیق ({{ $uPledgeCount }} بەڵێننامە)</div>
                                <div class="bg-white border-2 border-black px-4 py-1 text-center font-mono font-black text-sm min-w-[120px] text-black">{{ number_format($uPledgeTasdiq) }}</div>
                            </div>
                            <div class="flex items-center justify-start space-x-2 space-x-reverse text-xs font-black pt-1">
                                <div class="gray-label-bg border-2 border-black px-3 py-1.5 text-center min-w-[155px] text-black font-black text-sm">کۆی گشتی</div>
                                <div class="bg-white border-2 border-black px-4 py-1.5 text-center font-mono font-black text-base min-w-[130px] text-black">{{ number_format($uTotal) }}</div>
                            </div>
                            <div class="border-2 border-black bg-emerald-50 px-2 py-1.5 rounded-sm">
                                <span class="text-[10px] font-bold text-gray-700 block leading-tight">کۆی گشتی بەپیت:</span>
                                <strong class="text-black font-black text-xs leading-snug block">{{ \App\Services\KurdishNumberToWords::convert($uTotal) }}</strong>
                            </div>
                        </div>
                    </div>

                    <!-- RIGHT COLUMN: Vehicle, Citizen & Guarantor Table -->
                    <div class="col-span-6">
                        <table class="w-full border-collapse text-xs font-bold">
                            <tbody>
                                <tr>
                                    <td class="black-cell-border gray-label-bg py-1 px-2 w-1/3 text-center font-extrabold">جۆری مامەڵە</td>
                                    <td class="black-cell-border py-1 px-2 text-center font-black">دەرهێنانی دەفتەر + {{ $uCount - 1 }} بەڵێننامە</td>
                                </tr>
                                <tr>
                                    <td class="black-cell-border gray-label-bg py-1 px-2 text-center font-extrabold">ناوی هاووڵاتی</td>
                                    <td class="black-cell-border py-1 px-2 text-center font-black text-sm">
                                        {{ $transaction->visitor_name }} @if($transaction->citizen_country) ({{ $transaction->citizen_country }}) @endif
                                        @if($transaction->visitor_name_eng)
                                            <span class="block text-[11px] font-bold text-gray-700">({{ $transaction->visitor_name_eng }})</span>
                                        @endif
                                    </td>
                                </tr>
                                @if($transaction->phone_number)
                                <tr>
                                    <td class="black-cell-border gray-label-bg py-1 px-2 text-center font-extrabold">ژمارەی مۆبایل</td>
                                    <td class="black-cell-border py-1 px-2 text-center font-mono font-bold">{{ $transaction->phone_number }}</td>
                                </tr>
                                @endif
                                <tr>
                                    <td class="black-cell-border gray-label-bg py-1 px-2 text-center font-extrabold">ژمارەی ئۆتۆمبێل</td>
                                    <td class="black-cell-border py-1 px-2 text-center">
                                        <div class="flex items-center justify-between px-2">
                                            <span class="font-mono font-black text-base">{{ $transaction->plate_number }}</span>
                                            <span class="border border-black px-2 py-0.2 text-[10px] font-black bg-white">{{ $transaction->plateType->name_kurdish ?? 'تایبەت' }}</span>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="black-cell-border gray-label-bg py-1 px-2 text-center font-extrabold">جۆری ئۆتۆمبێل</td>
                                    <td class="black-cell-border py-1 px-2 text-center font-bold">{{ $transaction->carMake->name_kurdish ?? '' }}</td>
                                </tr>
                                <tr>
                                    <td class="black-cell-border gray-label-bg py-1 px-2 text-center font-extrabold">شاسی</td>
                                    <td class="black-cell-border py-1 px-2 text-center font-mono font-black uppercase text-xs">{{ $transaction->chassis_number }}</td>
                                </tr>
                                <tr>
                                    <td class="black-cell-border gray-label-bg py-1 px-2 text-center font-extrabold">مۆدێل و ڕەنگ</td>
                                    <td class="black-cell-border py-1 px-2 text-center font-bold">{{ $transaction->model_year }} - {{ $transaction->carColor->name_kurdish ?? '' }}</td>
                                </tr>
                                @if($transaction->has_guarantor || !empty($transaction->guarantor_name))
                                <tr class="bg-indigo-50">
                                    <td class="black-cell-border py-1 px-2 text-center font-extrabold">کەسی کەفیل</td>
                                    <td class="black-cell-border py-1 px-2 text-center font-black">
                                        {{ $transaction->guarantor_name ?: '-' }}
                                        <span class="block text-[10px] font-mono text-gray-800">ناسنامە: {{ $transaction->guarantor_passport_number ?: '-' }} | مۆبایل: {{ $transaction->guarantor_phone ?: '-' }}</span>
                                    </td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-12 pt-5 text-center text-base font-black border-t-2 border-black mt-auto">
                <div class="space-y-2 flex flex-col items-center">
                    <p class="text-lg text-gray-900 font-black">خەمڵێنەر</p>
                    <div class="bg-white border-2 border-black px-8 py-1.5 font-black text-center min-w-[220px] text-gray-900 text-base">
                        {{ $transaction->inspected_by ?? (auth()->user()?->name ?? 'امجد صالح عبدالله') }}
                    </div>
                    <div class="bg-white border-2 border-black px-6 py-1 font-mono font-black text-center min-w-[160px] text-gray-900 text-base">
                        {{ $transaction->inspected_at ? $transaction->inspected_at->format('Y-m-d') : date('Y-m-d') }}
                    </div>
                </div>

                <div class="space-y-2 flex flex-col items-center">
                    <p class="text-lg text-gray-900 font-black">ووردبین</p>
                    <div class="bg-white border-2 border-black px-6 py-1.5 font-mono font-black text-center min-w-[180px] text-gray-900 text-base mt-10">
                        {{ $transaction->audited_at ? $transaction->audited_at->format('Y-m-d') : ($transaction->is_audited ? date('Y-m-d') : ' ') }}
                    </div>
                </div>
            </div>
        </div>
        @endif

    </div>

    <script>
        // Orientation Switcher Script
        function setOrientation(mode) {
            const style = document.getElementById('dynamicPrintStyle');
            const btnLand = document.getElementById('btnOrientLandscape');
            const btnPort = document.getElementById('btnOrientPortrait');

            if (mode === 'portrait') {
                document.body.classList.add('mode-portrait');
                style.innerHTML = '@page { size: A4 portrait; margin: 5mm; }';
                if (btnLand && btnPort) {
                    btnLand.className = 'px-2 py-1 rounded-lg text-slate-400 hover:text-white transition flex items-center gap-1';
                    btnPort.className = 'px-2 py-1 rounded-lg bg-indigo-600 text-white transition flex items-center gap-1';
                }
                localStorage.setItem('receipt_orient_preference', 'portrait');
            } else {
                document.body.classList.remove('mode-portrait');
                style.innerHTML = '@page { size: A4 landscape; margin: 4mm 5mm; }';
                if (btnLand && btnPort) {
                    btnLand.className = 'px-2 py-1 rounded-lg bg-indigo-600 text-white transition flex items-center gap-1';
                    btnPort.className = 'px-2 py-1 rounded-lg text-slate-400 hover:text-white transition flex items-center gap-1';
                }
                localStorage.setItem('receipt_orient_preference', 'landscape');
            }
        }

        // Restore Orientation Preference
        try {
            const savedOrient = localStorage.getItem('receipt_orient_preference');
            if (savedOrient === 'portrait') {
                setOrientation('portrait');
            }
        } catch(e) {}

        // Barcode Generation
        document.addEventListener("DOMContentLoaded", function() {
            @if($showMain)
            if (document.getElementById("barcodeSvgMain")) {
                JsBarcode("#barcodeSvgMain", "{{ $transaction->barcode }}", {
                    format: "CODE128",
                    lineColor: "#000",
                    width: 2.0,
                    height: 36,
                    displayValue: true,
                    fontSize: 12,
                    fontOptions: "bold",
                    font: "Vazirmatn",
                    textMargin: 1
                });
            }
            @endif

            @if($showPledge)
            @if($hasLinked)
            if (document.getElementById("barcodeSvgPledge")) {
                JsBarcode("#barcodeSvgPledge", "{{ $linkedPledge->barcode }}", {
                    format: "CODE128",
                    lineColor: "#000",
                    width: 2.0,
                    height: 36,
                    displayValue: true,
                    fontSize: 12,
                    fontOptions: "bold",
                    font: "Vazirmatn",
                    textMargin: 1
                });
            }
            @endif
            @if($hasGuarantor)
            if (document.getElementById("barcodeSvgPledgeGuarantor")) {
                JsBarcode("#barcodeSvgPledgeGuarantor", "{{ $guarantorPledge->barcode }}", {
                    format: "CODE128",
                    lineColor: "#000",
                    width: 2.0,
                    height: 36,
                    displayValue: true,
                    fontSize: 12,
                    fontOptions: "bold",
                    font: "Vazirmatn",
                    textMargin: 1
                });
            }
            @endif
            @endif

            @if($showGuarantor)
            if (document.getElementById("barcodeSvgGuarantor")) {
                JsBarcode("#barcodeSvgGuarantor", "{{ $guarantorPledge->barcode }}", {
                    format: "CODE128",
                    lineColor: "#000",
                    width: 2.0,
                    height: 36,
                    displayValue: true,
                    fontSize: 12,
                    fontOptions: "bold",
                    font: "Vazirmatn",
                    textMargin: 1
                });
            }
            @endif

            @if($showUnified)
            if (document.getElementById("barcodeSvgUnifiedMain")) {
                JsBarcode("#barcodeSvgUnifiedMain", "{{ $transaction->barcode }}", {
                    format: "CODE128", lineColor: "#000", width: 1.7, height: 32, displayValue: true, fontSize: 11, fontOptions: "bold", font: "Vazirmatn", textMargin: 1
                });
            }
            @if($hasLinked)
            if (document.getElementById("barcodeSvgUnifiedPledge")) {
                JsBarcode("#barcodeSvgUnifiedPledge", "{{ $linkedPledge->barcode }}", {
                    format: "CODE128", lineColor: "#000", width: 1.7, height: 32, displayValue: true, fontSize: 11, fontOptions: "bold", font: "Vazirmatn", textMargin: 1
                });
            }
            @endif
            @if($hasGuarantor)
            if (document.getElementById("barcodeSvgUnifiedGuarantor")) {
                JsBarcode("#barcodeSvgUnifiedGuarantor", "{{ $guarantorPledge->barcode }}", {
                    format: "CODE128", lineColor: "#000", width: 1.7, height: 32, displayValue: true, fontSize: 11, fontOptions: "bold", font: "Vazirmatn", textMargin: 1
                });
            }
            @endif
            @endif
        });
    </script>
</body>
</html>