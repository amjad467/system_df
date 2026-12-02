@extends('layouts.app')

@section('content')
@php
    $txRates = $transactionTypes->mapWithKeys(function($t) {
        return [$t->id => [
            'pay_1_year' => (float)$t->pay_1_year,
            'pay_2_year' => (float)$t->pay_2_year,
            'pay_3_year' => (float)$t->pay_3_year,
            'stamp_pay' => (float)$t->stamp_pay,
            'form_pay' => (float)$t->form_pay,
            'pledge_stamp_pay' => (float)($t->pledge_stamp_pay ?? 0),
            'pledge_tasdiq_pay' => (float)($t->pledge_tasdiq_pay ?? 0),
            'fine_pay' => (float)$t->fine_pay,
            'inspection_pay' => (float)$t->inspection_pay,
            'bus_inspection_pay' => (float)$t->bus_inspection_pay,
        ]];
    });
    $isLockedFinancial = ($transaction->is_audited || $transaction->is_paid || $transaction->is_booklet_completed || $transaction->is_submitted);
@endphp
<div x-data="transactionEditForm({{ \Illuminate\Support\Js::from($txRates) }})" 
     @keydown.window.alt.s.prevent="document.getElementById('mainEditTransactionForm')?.submit()"
     class="max-w-5xl mx-auto space-y-6 pb-20">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-white flex items-center">
                <i class="fa-solid fa-pen-to-square ml-2 text-amber-400"></i> دەستکاریکردن و ڕاستکردنەوەی مامەڵە
            </h2>
            <div class="text-xs text-slate-400 flex items-center gap-2.5 mt-1.5 flex-wrap">
                <span>بارکۆد: <strong class="font-mono text-sky-400 text-sm">#{{ $transaction->barcode }}</strong></span>
                <span>|</span>
                <span class="px-3.5 py-1 rounded-xl text-sm sm:text-base font-black bg-amber-500/20 text-amber-300 border-2 border-amber-500/50 shadow">
                    جۆری مامەڵە: {{ $transaction->transactionType?->name_kurdish }}
                </span>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <span class="hidden sm:inline-flex items-center gap-1 text-[11px] text-slate-400 bg-slate-800 border border-slate-700 px-2.5 py-1 rounded-lg font-mono">
                <kbd class="text-amber-300 font-bold">Alt + S</kbd> پاشەکەوتکردن
            </span>
            <a href="{{ route('transactions.show', $transaction->id) }}" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-300 text-sm font-semibold rounded-xl border border-slate-700 transition">
                <i class="fa-solid fa-arrow-right ml-1"></i> گەڕانەوە
            </a>
        </div>
    </div>

    <!-- Main Form -->
    @if($isLockedFinancial)
        <div class="bg-amber-950/40 border border-amber-500/40 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
            <div class="text-amber-200 font-bold leading-relaxed flex items-start gap-2.5">
                <i class="fa-solid fa-lock text-amber-400 text-base mt-0.5 shrink-0"></i>
                <div>
                    <span class="block font-black text-amber-300">قوفڵی پارە و ژمارە فەرمییەکان (گۆڕانکاری گشتگیر چالاکە):</span>
                    <span>دەتوانیت هەموو زانیارییەکانی شۆفێر، ئۆتۆمبێل، کەفیل، ونبوون و ئەرشیف دەستکاری بکەیت؛ تەنها جۆری مامەڵە، ساڵ، پارە، ژمارەی وەسڵ و ژمارەی دەفتەر قوفڵکراون.</span>
                </div>
            </div>
            <div class="flex items-center gap-2 shrink-0 font-mono text-[11px]">
                @if($transaction->receipt_37a_number)
                    <span class="px-2.5 py-1 rounded-lg bg-emerald-950/70 border border-emerald-500/40 text-emerald-300 font-bold">وەسڵ: {{ $transaction->receipt_37a_number }}</span>
                @endif
                @if($transaction->booklet_number)
                    <span class="px-2.5 py-1 rounded-lg bg-indigo-950/70 border border-indigo-500/40 text-indigo-300 font-bold">دەفتەر: {{ $transaction->booklet_number }}</span>
                @endif
            </div>
        </div>
    @endif

    <form id="mainEditTransactionForm" action="{{ route('transactions.update', $transaction->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- 1. Transaction & Directorate Details -->
        <div class="bg-slate-800/80 border border-slate-700/80 rounded-2xl p-6 shadow-xl space-y-4">
            <h3 class="text-base font-bold text-sky-400 border-b border-slate-700 pb-2 flex items-center">
                <i class="fa-solid fa-layer-group ml-2"></i> ١. جۆری مامەڵە و بەڕێوەبەرایەتی
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Transaction Type -->
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">جۆری مامەڵە * @if($isLockedFinancial)<span class="text-[10px] text-amber-400">(قوفڵ)</span>@endif</label>
                    @if($isLockedFinancial)
                        <input type="hidden" name="transaction_type_id" value="{{ $transaction->transaction_type_id }}">
                    @endif
                    <select {{ $isLockedFinancial ? 'disabled' : 'name=transaction_type_id' }} x-model="typeId" @change="calculateFees()" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-sm text-slate-100 focus:border-sky-500 focus:outline-none disabled:opacity-60 disabled:cursor-not-allowed">
                        @foreach($transactionTypes as $tt)
                            <option value="{{ $tt->id }}" {{ $transaction->transaction_type_id == $tt->id ? 'selected' : '' }}>{{ $tt->name_kurdish }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Traffic Directorate -->
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">بەڕێوەبەرایەتی هاتوچۆ</label>
                    <select name="traffic_directorate_id" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-sm text-slate-100 focus:border-sky-500 focus:outline-none">
                        @foreach($directorates as $dir)
                            <option value="{{ $dir->id }}" {{ $transaction->traffic_directorate_id == $dir->id ? 'selected' : '' }}>{{ $dir->name_kurdish }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Director -->
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">بەڕێوەبەر / لێپرسراو</label>
                    <select name="director_id" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-sm text-slate-100 focus:border-sky-500 focus:outline-none">
                        @foreach($directors as $d)
                            <option value="{{ $d->id }}" {{ $transaction->director_id == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <!-- 2. Drivers Information -->
        <div class="bg-slate-800/80 border border-slate-700/80 rounded-2xl p-6 shadow-xl space-y-4">
            <h3 class="text-base font-bold text-sky-400 border-b border-slate-700 pb-2 flex items-center">
                <i class="fa-solid fa-user-gear ml-2"></i> ٢. زانیاری شۆفێر و هاووڵاتی
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-emerald-400 mb-1.5 flex items-center">
                        <i class="fa-solid fa-phone ml-1 text-emerald-400"></i> ژمارەی مۆبایلی هاووڵاتی *
                    </label>
                    <input type="text" name="phone_number" value="{{ old('phone_number', $transaction->phone_number) }}" placeholder="مثلاً: 0770 123 4567" dir="ltr" 
                           class="w-full bg-slate-900 border border-emerald-500/50 rounded-xl px-3 py-2 text-sm text-slate-100 font-mono focus:border-emerald-400 focus:outline-none">
                </div>

                <!-- 2.5 جۆری ناسنامە / دانیشتووی هاووڵاتی (پێش ناوی کەسەکە) -->
                <div x-show="parseInt(typeId) === 1" x-cloak class="md:col-span-2 p-3 bg-slate-900/70 border border-slate-700/80 rounded-xl space-y-2">
                    <label class="block text-xs font-bold text-slate-200 flex items-center gap-1.5">
                        <i class="fa-solid fa-passport text-sky-400"></i>
                        <span>جۆری ناسنامە / دانیشتووی هاووڵاتی</span>
                    </label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <button type="button"
                                @click="hasGuarantor = false; calculateFees()"
                                :class="!hasGuarantor ? 'bg-gradient-to-br from-emerald-500 to-teal-600 text-white border-emerald-300 shadow-lg shadow-emerald-500/35 ring-2 ring-emerald-400/70' : 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-800 dark:text-emerald-300 border-emerald-400/60 dark:border-emerald-600/50 hover:bg-emerald-100 dark:hover:bg-emerald-900/60'"
                                class="px-3 py-2.5 rounded-xl border-2 text-xs font-black transition-all duration-150 flex items-center justify-center gap-2 cursor-pointer">
                            <i class="fa-solid fa-house-user"></i>
                            <span>هەرێمی کوردستان (بێ کەفیل)</span>
                        </button>
                        <button type="button"
                                @click="hasGuarantor = true; calculateFees()"
                                :class="hasGuarantor ? 'bg-gradient-to-br from-amber-500 to-orange-600 text-white border-amber-300 shadow-lg shadow-amber-500/35 ring-2 ring-amber-400/70' : 'bg-amber-50 dark:bg-amber-950/40 text-amber-900 dark:text-amber-300 border-amber-400/60 dark:border-amber-600/50 hover:bg-amber-100 dark:hover:bg-amber-900/60'"
                                class="px-3 py-2.5 rounded-xl border-2 text-xs font-black transition-all duration-150 flex items-center justify-center gap-2 cursor-pointer">
                            <i class="fa-solid fa-user-shield"></i>
                            <span>دەرەوەی هەرێم / عێراق و بیانی (بە کەفیل)</span>
                        </button>
                    </div>
                </div>

                <!-- 3. ناوی شۆفێری یەکەم بە کوردی -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-xs font-bold text-slate-200">
                            ناوى شۆفێرى يه‌كه‌م بە کوردی / عەرەبی *
                        </label>
                        <button type="button" @click="toggleArabicLayout()" class="text-[10px] text-sky-400 bg-sky-500/10 hover:bg-sky-500/20 border border-sky-500/30 px-2 py-0.5 rounded font-sans flex items-center gap-1 transition">
                            <i class="fa-solid fa-keyboard"></i>
                            <span x-text="arabicInputMode === 'ar101' ? 'کیبۆرد: عەرەبی ١٠١' : 'کیبۆرد: فۆنەتیک'"></span>
                        </button>
                    </div>
                    <input type="text" 
                           id="visitor_name_edit"
                           name="visitor_name" 
                           value="{{ old('visitor_name', $transaction->visitor_name) }}" 
                           @input="onKurdishInput($event)"
                           @blur="if (!document.getElementById('visitor_name_eng_edit')?.value && this.value) { autoFillEnglishName('visitor_name_edit', 'visitor_name_eng_edit'); }"
                           required 
                           placeholder="ناوی سێیانی شۆفێری یەکەم بە کوردی" 
                           dir="rtl" 
                           lang="ckb" 
                           class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-sm text-slate-100 font-sans focus:border-sky-500 focus:ring-1 focus:ring-sky-500 focus:outline-none">
                </div>

                <!-- 4. ناوی شۆفێری یەکەم بە ئینگلیزی -->
                <div x-show="isFullBookletForm()">
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-xs font-bold text-slate-200">
                            ناوى شۆفێر يه‌كه‌م بە ئینگلیزی
                        </label>
                        <div class="flex items-center gap-1.5">
                            <button type="button" @click="autoFillEnglishName('visitor_name_edit', 'visitor_name_eng_edit')" class="text-[10px] text-amber-400 hover:text-amber-300 font-bold underline flex items-center gap-1">
                                <i class="fa-solid fa-wand-magic-sparkles"></i> وەرگێڕان
                            </button>
                            <span class="text-[10px] text-amber-400 bg-amber-500/10 border border-amber-500/30 px-2 py-0.5 rounded font-mono font-bold">
                                CAPITAL (LTR)
                            </span>
                        </div>
                    </div>
                    <input type="text" 
                           id="visitor_name_eng_edit"
                           name="visitor_name_eng" 
                           value="{{ old('visitor_name_eng', $transaction->visitor_name_eng) }}" 
                           @focus="if (!this.value && document.getElementById('visitor_name_edit')?.value) { autoFillEnglishName('visitor_name_edit', 'visitor_name_eng_edit'); }"
                           @input="onEnglishInput($event)"
                           data-english-field="true"
                           placeholder="FULL NAME IN ENGLISH (CAPITAL)" 
                           dir="ltr" 
                           lang="en" 
                           style="text-transform: uppercase;" 
                           class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-sm text-slate-100 uppercase font-mono tracking-wider focus:border-amber-400 focus:ring-1 focus:ring-amber-400 focus:outline-none">
                </div>

                <!-- 5. شۆفێری دووەم بە کوردی -->
                <div x-show="isFullBookletForm()">
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-xs font-semibold text-slate-300">
                            ناوى شۆفێری دووه‌م بە کوردی (ئارەزوومەندانه)
                        </label>
                        <button type="button" @click="toggleArabicLayout()" class="text-[10px] text-sky-400 bg-sky-500/10 hover:bg-sky-500/20 border border-sky-500/30 px-2 py-0.5 rounded font-sans flex items-center gap-1 transition">
                            <i class="fa-solid fa-keyboard"></i>
                            <span x-text="arabicInputMode === 'ar101' ? 'عەرەبی ١٠١' : 'فۆنەتیک'"></span>
                        </button>
                    </div>
                    <input type="text" 
                           id="second_driver_name_edit"
                           name="second_driver_name" 
                           value="{{ old('second_driver_name', $transaction->second_driver_name) }}" 
                           @input="onKurdishInput($event)"
                           @blur="if (!document.getElementById('second_driver_name_eng_edit')?.value && this.value) { autoFillEnglishName('second_driver_name_edit', 'second_driver_name_eng_edit'); }"
                           placeholder="ناوی سێیانی شۆفێری دووەم بە کوردی" 
                           dir="rtl" 
                           lang="ckb" 
                           class="w-full bg-slate-900/60 border border-slate-700/60 rounded-xl px-3 py-2 text-sm text-slate-100 font-sans focus:border-sky-500 focus:ring-1 focus:ring-sky-500 focus:outline-none">
                </div>

                <!-- 6. شۆفێری دووەم بە ئینگلیزی -->
                <div x-show="isFullBookletForm()">
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-xs font-semibold text-slate-300">
                            ناوى شۆفێر دووەم بە ئینگلیزی (ئارەزوومەندانە)
                        </label>
                        <div class="flex items-center gap-1.5">
                            <button type="button" @click="autoFillEnglishName('second_driver_name_edit', 'second_driver_name_eng_edit')" class="text-[10px] text-amber-400 hover:text-amber-300 font-bold underline flex items-center gap-1">
                                <i class="fa-solid fa-wand-magic-sparkles"></i> وەرگێڕان
                            </button>
                            <span class="text-[10px] text-amber-400 bg-amber-500/10 border border-amber-500/30 px-2 py-0.5 rounded font-mono font-bold">
                                CAPITAL (LTR)
                            </span>
                        </div>
                    </div>
                    <input type="text" 
                           id="second_driver_name_eng_edit"
                           name="second_driver_name_eng" 
                           value="{{ old('second_driver_name_eng', $transaction->second_driver_name_eng) }}" 
                           @focus="if (!this.value && document.getElementById('second_driver_name_edit')?.value) { autoFillEnglishName('second_driver_name_edit', 'second_driver_name_eng_edit'); }"
                           @input="onEnglishInput($event)"
                           data-english-field="true"
                           placeholder="SECOND DRIVER IN ENGLISH (CAPITAL)" 
                           dir="ltr" 
                           lang="en" 
                           style="text-transform: uppercase;" 
                           class="w-full bg-slate-900/60 border border-slate-700/60 rounded-xl px-3 py-2 text-sm text-slate-100 uppercase font-mono tracking-wider focus:border-amber-400 focus:ring-1 focus:ring-amber-400 focus:outline-none">
                </div>

                <!-- 7. ژمارەی پاسپۆرت -->
                <div x-show="isFullBookletForm()" x-cloak>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5 flex items-center">
                        <i class="fa-solid fa-passport ml-1.5 text-amber-400"></i> ژمارەی پاسپۆرت (Passport No.)
                    </label>
                    <input type="text" 
                           name="passport_number" 
                           value="{{ old('passport_number', $transaction->passport_number) }}" 
                           @input="onEnglishInput($event)" 
                           data-english-field="true"
                           placeholder="مثلاً: A12345678" 
                           dir="ltr" 
                           lang="en"
                           style="text-transform: uppercase;" 
                           class="w-full bg-slate-900 border border-slate-700 focus:border-amber-400 rounded-xl px-3 py-2 text-sm text-slate-100 font-mono focus:outline-none uppercase">
                </div>

                <!-- 8. بەرواری دەرچوونی ناسنامە / پاسپۆرت -->
                <div x-show="isFullBookletForm()" x-cloak>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5 flex items-center">
                        <i class="fa-solid fa-calendar-day ml-1.5 text-amber-400"></i> بەرواری دەرچوونی ناسنامە / پاسپۆرت
                    </label>
                    <input type="date" 
                           name="passport_issue_date" 
                           value="{{ old('passport_issue_date', $transaction->passport_issue_date?->format('Y-m-d')) }}" 
                           class="w-full bg-slate-900 border border-slate-700 focus:border-amber-400 rounded-xl px-3 py-2 text-sm text-slate-100 font-mono focus:outline-none">
                </div>

                <!-- 9. شوێنی دەرچوونی ناسنامە / پاسپۆرت -->
                <div x-show="isFullBookletForm()" x-cloak>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-xs font-semibold text-slate-300 flex items-center">
                            <i class="fa-solid fa-building-columns ml-1.5 text-sky-400"></i> شوێنی دەرچوون (Place of Issue)
                        </label>
                        <button type="button" @click="showPassportPlaceModal = true" class="text-xs text-sky-400 hover:text-sky-300 font-bold flex items-center">
                            <i class="fa-solid fa-plus-circle ml-1"></i> زیادکردنی شوێن
                        </button>
                    </div>
                    <select name="passport_issue_place" x-model="passportIssuePlace" id="passportIssuePlaceSelectEdit" class="w-full bg-slate-900 border border-slate-700 focus:border-sky-400 rounded-xl px-3 py-2 text-sm text-slate-100 focus:outline-none">
                        <option value="">-- دیاریکردنی شوێنی دەرچوون --</option>
                        @foreach($passportIssuePlaces as $place)
                            <option value="{{ $place->name }}" {{ old('passport_issue_place', $transaction->passport_issue_place) == $place->name ? 'selected' : '' }}>{{ $place->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- 10. ناونیشان (Address) -->
                <div x-show="isFullBookletForm()" x-cloak>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5 flex items-center">
                        <i class="fa-solid fa-map-location-dot ml-1.5 text-sky-400"></i> ناونیشان (Address)
                    </label>
                    <input type="text" 
                           name="address" 
                           value="{{ old('address', $transaction->address) }}" 
                           placeholder="ناونیشانی نیشتەجێبوون (شار، گەڕەک)..." 
                           dir="rtl" 
                           lang="ckb" 
                           class="w-full bg-slate-900 border border-slate-700 focus:border-sky-400 rounded-xl px-3 py-2 text-sm text-slate-100 font-sans focus:outline-none">
                </div>
            </div>

            <!-- بەڵێننامەی کەفیل (تەنها بۆ دەرهێنانی دەفتەر) -->
            <div x-show="parseInt(typeId) === 1" x-cloak class="mt-4 pt-4 border-t border-slate-700/80 space-y-3">
                <label class="flex items-center justify-between cursor-pointer p-3 rounded-xl border border-indigo-500/40 bg-indigo-950/30">
                    <div class="flex items-center gap-2.5">
                        <i class="fa-solid fa-user-shield text-indigo-400 text-lg"></i>
                        <div>
                            <span class="text-sm font-black text-white block">بەڵێننامەی کەفیل (دانیشتووی دەرەوەی هەرێم)</span>
                            <span class="text-xs text-slate-400">دوو بەڵێننامەی جیا دەردەچێت (هاووڵاتی + کەفیل)</span>
                        </div>
                    </div>
                    <input type="checkbox" name="has_guarantor" value="1" x-model="hasGuarantor" class="w-5 h-5 rounded border-slate-600 text-indigo-500 focus:ring-0 cursor-pointer">
                </label>

                <div x-show="hasGuarantor" x-cloak class="grid grid-cols-1 md:grid-cols-3 gap-3 p-4 rounded-xl bg-slate-900/70 border border-indigo-500/30">
                    <div>
                        <label class="block text-xs font-bold text-indigo-300 mb-1">دانیشتووی (وڵاتی هاووڵاتی) *</label>
                        <select name="citizen_country" :required="parseInt(typeId) === 1 && hasGuarantor"
                                class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-sm text-white font-bold">
                            @foreach(['ئێران', 'تورکیا', 'عێراق', 'سوریا', 'ئوردن', 'لوبنان', 'دەوڵەتانی تر'] as $country)
                                <option value="{{ $country }}" {{ old('citizen_country', $transaction->citizen_country) === $country ? 'selected' : '' }}>{{ $country }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1">ناوی سیانی کەفیل *</label>
                        <input type="text" name="guarantor_name" value="{{ old('guarantor_name', $transaction->guarantor_name) }}"
                               :required="parseInt(typeId) === 1 && hasGuarantor" @input="onKurdishInput($event)"
                               class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-sm text-white font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1">ژمارەی ناسنامە / پاسپۆرتی کەفیل *</label>
                        <input type="text" name="guarantor_passport_number" value="{{ old('guarantor_passport_number', $transaction->guarantor_passport_number) }}"
                               :required="parseInt(typeId) === 1 && hasGuarantor" @input="onEnglishInput($event)" dir="ltr"
                               class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-sm text-white font-mono uppercase">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1">ڕێکەوتی دەرچوون</label>
                        <input type="date" name="guarantor_passport_issue_date" value="{{ old('guarantor_passport_issue_date', $transaction->guarantor_passport_issue_date?->format('Y-m-d')) }}"
                               class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-sm text-white font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1">دەرچووە لە</label>
                        <input type="text" name="guarantor_passport_issue_place" value="{{ old('guarantor_passport_issue_place', $transaction->guarantor_passport_issue_place) }}"
                               class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-sm text-white">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1">مۆبایلی کەفیل *</label>
                        <input type="text" name="guarantor_phone" value="{{ old('guarantor_phone', $transaction->guarantor_phone) }}"
                               :required="parseInt(typeId) === 1 && hasGuarantor" dir="ltr"
                               class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-sm text-white font-mono">
                    </div>
                    <div class="md:col-span-3">
                        <label class="block text-xs font-bold text-slate-300 mb-1">ناونیشانی کەفیل</label>
                        <input type="text" name="guarantor_address" value="{{ old('guarantor_address', $transaction->guarantor_address) }}"
                               class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-sm text-white">
                    </div>
                </div>
            </div>
        </div>

        <!-- 2.1 Customs Letter Section (For Cancellation / پووچەڵکردنەوە) -->
        <div x-show="isCancellation()" class="bg-rose-950/40 border border-rose-500/50 rounded-2xl p-6 shadow-xl space-y-4">
            <div class="flex items-center justify-between border-b border-rose-500/30 pb-2">
                <h3 class="text-base font-bold text-rose-400 flex items-center">
                    <i class="fa-solid fa-file-contract ml-2"></i> زانیارییەکانی نووسراوی گومرگ (تایبەت بە پووچەڵکردنەوە)
                </h3>
                @if(auth()->user()?->role === 'data_entry')
                    <span class="text-xs bg-rose-900/60 text-rose-300 border border-rose-700/50 px-2.5 py-1 rounded-lg">
                        <i class="fa-solid fa-lock ml-1 text-amber-400"></i> تەنها لەلایەن کارمەندی ئەرشیف/سەپمیت دەستکاری دەکرێت
                    </span>
                @endif
            </div>
            @if(auth()->user()?->role === 'data_entry')
                <p class="text-xs text-rose-300/80">تێبینی: ژمارە و بەرواری نووسراوی گومرگ لە قۆناغی کۆتایی لەلایەن فەرمانبەری ئەرشیف/سەپمیت پڕدەکرێتەوە.</p>
            @endif
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-rose-200 mb-1.5">ژمارەی نووسراوی گومرگ (کاتی دەرهێنانی دەفتەر)</label>
                    <input type="text" name="no_nusraw_puchal" 
                           value="{{ old('no_nusraw_puchal', $transaction->no_nusraw_puchal ?: $transaction->getResolvedCustomsLetterNumber()) }}" 
                           placeholder="ژمارەی فەرمی نووسراوی گومرگ" dir="ltr"
                           class="w-full bg-slate-900 border border-rose-700/60 rounded-xl px-3 py-2 text-sm text-slate-100 font-mono focus:border-rose-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-rose-200 mb-1.5">بەرواری نووسراوی گومرگ</label>
                    <input type="date" name="date_nusraw_puchal" 
                           value="{{ old('date_nusraw_puchal', $transaction->date_nusraw_puchal?->format('Y-m-d') ?: ($transaction->getResolvedCustomsLetterDate()?->format('Y-m-d') ?: '')) }}"
                           class="w-full bg-slate-900 border border-rose-700/60 rounded-xl px-3 py-2 text-sm text-slate-100 font-mono focus:border-rose-500 focus:outline-none">
                </div>
            </div>
        </div>

        <!-- 2.2 Customs Letter & Archive Box Section (For Booklet Transactions: Issue, Renewal, etc.) -->
        <div x-show="!isCancellation() && isFullBookletForm()" class="bg-indigo-950/30 border border-indigo-500/40 rounded-2xl p-6 shadow-xl space-y-4">
            <div class="flex items-center justify-between border-b border-indigo-500/30 pb-2">
                <h3 class="text-base font-bold text-indigo-400 flex items-center">
                    <i class="fa-solid fa-file-contract ml-2"></i> زانیاری نووسراوی گومرگ و بۆکسی ئەرشیف
                </h3>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">ژمارەی بۆکسی ئەرشیف (Box File)</label>
                    <input type="number" name="NO_boxfile" value="{{ old('NO_boxfile', $transaction->NO_boxfile) }}" min="1" dir="ltr"
                           placeholder="نموونە: 125"
                           class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-sm text-slate-100 font-mono focus:border-indigo-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">ژمارەی نووسراوی گومرگ</label>
                    <input type="text" name="no_nusraw_gumrg" value="{{ old('no_nusraw_gumrg', $transaction->no_nusraw_gumrg) }}" dir="ltr"
                           placeholder="نموونە: 29357"
                           class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-sm text-slate-100 font-mono focus:border-indigo-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">بەرواری نووسراوی گومرگ</label>
                    <input type="date" name="date_nusraw_gumrg" value="{{ old('date_nusraw_gumrg', $transaction->date_nusraw_gumrg?->format('Y-m-d')) }}"
                           class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-sm text-slate-100 font-mono focus:border-indigo-500 focus:outline-none">
                </div>
            </div>
        </div>

        <!-- 3. Vehicle Specifications -->
        <div class="bg-slate-800/80 border border-slate-700/80 rounded-2xl p-6 shadow-xl space-y-4">
            <h3 class="text-base font-bold text-sky-400 border-b border-slate-700 pb-2 flex items-center">
                <i class="fa-solid fa-car ml-2"></i> ٣. تایبەتمەندییەکانی ئۆتۆمبێل
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">ژمارەی تابلۆی ئۆتۆمبێل *</label>
                    <input type="text" name="plate_number" value="{{ old('plate_number', $transaction->plate_number) }}" required dir="ltr"
                           @input="onEnglishInput($event)" data-english-field="true"
                           class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-sm text-slate-100 font-mono uppercase focus:border-sky-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">جۆری تابلۆ *</label>
                    <select name="plate_type_id" x-model="plateTypeId" @change="calculateFees()" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-sm text-slate-100 focus:border-sky-500 focus:outline-none">
                        @foreach($plateTypes->unique('clean_kurdish_name') as $pt)
                            <option value="{{ $pt->id }}" {{ $transaction->plate_type_id == $pt->id ? 'selected' : '' }}>{{ $pt->clean_kurdish_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">جۆری ئۆتۆمبێل (مارکە)</label>
                    <select name="car_make_id" x-model="carMakeId" @change="onCarMakeChange()" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-sm text-slate-100 focus:border-sky-500 focus:outline-none">
                        @foreach($carMakes as $cm)
                            <option value="{{ $cm->id }}" data-eng="{{ $cm->name_english }}" {{ $transaction->car_make_id == $cm->id ? 'selected' : '' }}>{{ $cm->name_kurdish }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">مۆدێلی دروستکردن (٤ ژمارە دەبێت) *</label>
                    <input type="text" name="model_year" value="{{ old('model_year', $transaction->model_year) }}" required maxlength="4" minlength="4" pattern="\d{4}" dir="ltr"
                           class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-sm text-slate-100 font-mono focus:border-sky-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">ڕەنگی ئۆتۆمبێل</label>
                    <select name="car_color_id" x-model="carColorId" @change="onCarColorChange()" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-sm text-slate-100 focus:border-sky-500 focus:outline-none">
                        @foreach($carColors as $cc)
                            <option value="{{ $cc->id }}" data-eng="{{ $cc->name_english }}" {{ $transaction->car_color_id == $cc->id ? 'selected' : '' }}>{{ $cc->name_kurdish }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">ژمارەی شاسی (VIN) *</label>
                    <input type="text" name="chassis_number" value="{{ old('chassis_number', $transaction->chassis_number) }}" 
                           maxlength="17"
                           @input="onChassisInput($event)"
                           data-english-field="true"
                           required dir="ltr" lang="en" style="text-transform: uppercase;"
                           class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-sm text-slate-100 font-mono uppercase tracking-wider focus:border-sky-500 focus:outline-none">
                </div>
            </div>

            <!-- BUS / TRUCK / HEAVY VEHICLE TOGGLE (ئۆتۆمبێلی گەورە: پاس یان بارهەڵگر) -->
            <div class="mt-4 pt-3 border-t border-slate-700/60">
                <label class="flex items-center justify-between p-3 rounded-xl border transition cursor-pointer select-none"
                       :class="isBus ? 'bg-amber-500/15 border-amber-500/70 text-amber-200 ring-1 ring-amber-500/40' : 'bg-slate-900/60 border-slate-700 text-slate-300 hover:bg-slate-800/50'">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center transition"
                             :class="isBus ? 'bg-amber-500 text-white shadow-sm' : 'bg-slate-800 text-slate-400'">
                            <i class="fa-solid fa-truck-moving text-sm"></i>
                        </div>
                        <div>
                            <span class="text-xs font-bold block">ئۆتۆمبێلی گەورەیە (پاس یان بارهەڵگر)</span>
                            <span class="text-[11px] text-slate-400">کەشفی ئەم ئۆتۆمبێلە ٣٠,٠٠٠ دینار هەژمار دەکرێت</span>
                        </div>
                    </div>
                    <input type="checkbox" 
                           name="is_bus" 
                           value="1" 
                           x-model="isBus" 
                           @change="calculateFees()" 
                           class="w-5 h-5 rounded border-slate-600 text-amber-500 focus:ring-amber-500 cursor-pointer">
                </label>
            </div>

            <!-- LOST BOOKLET SECTION (حاڵەتی ونبوونی دەفتەر) -->
            <div class="mt-3 pt-3 border-t border-slate-700/60">
                <div class="rounded-xl border transition p-3"
                     :class="isBookletLost ? 'bg-amber-500/15 border-amber-500/80 text-amber-100 ring-1 ring-amber-500/40' : 'bg-slate-900/60 border-slate-700 text-slate-300'">
                    <label class="flex items-center justify-between cursor-pointer select-none">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center transition"
                                 :class="isBookletLost ? 'bg-amber-500 text-white shadow-sm' : 'bg-slate-800 text-slate-400'">
                                <i class="fa-solid fa-file-circle-question text-sm"></i>
                            </div>
                            <div>
                                <span class="text-xs font-bold block">دەفتەرەکەی ونبووە؟ (نووسراوی ونبووەکان)</span>
                                <span class="text-[11px] text-slate-400">ئاماژە بە ونبوونی دەفتەر لەسەر فیشەکە و نووسراوی پووچەڵکردنەوە</span>
                            </div>
                        </div>
                        <input type="checkbox" 
                               name="is_booklet_lost" 
                               value="1" 
                               x-model="isBookletLost" 
                               @change="if(isBookletLost && !lostLetterDate) lostLetterDate = '{{ date('Y-m-d') }}'"
                               class="w-5 h-5 rounded border-slate-600 text-amber-500 focus:ring-amber-500 cursor-pointer">
                    </label>

                    <div x-show="isBookletLost" x-cloak class="mt-3 pt-2.5 border-t border-amber-500/30 grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-amber-200 mb-1">ژمارەی نووسراوی ونبووەکان *</label>
                            <input type="text" 
                                   name="lost_letter_number" 
                                   x-model="lostLetterNumber" 
                                   placeholder="بۆ نموونە: 1452/و" 
                                   dir="ltr"
                                   class="w-full bg-slate-900 border border-amber-500/60 rounded-xl px-3 py-1.5 text-xs text-slate-100 font-mono font-bold focus:border-amber-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-amber-200 mb-1">بەرواری نووسراوی ونبووەکان *</label>
                            <input type="date" 
                                   name="lost_letter_date" 
                                   x-model="lostLetterDate" 
                                   class="w-full bg-slate-900 border border-amber-500/60 rounded-xl px-3 py-1.5 text-xs text-slate-100 font-mono font-bold focus:border-amber-500 focus:outline-none">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-400 mb-1">ناوی بەڕێوەبەرایەتی دەرهێنەری نووسراوی ونبوون</label>
                            <input type="text" 
                                   name="lost_directorate_name" 
                                   x-model="lostDirectorateName" 
                                   placeholder="بەڕێوەبەرایەتی ونبووەکان" 
                                   class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-1.5 text-xs text-slate-100 font-bold focus:border-amber-500 focus:outline-none">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. Dynamic Duration & Dates Section -->
        <div x-show="isFullBookletForm()" class="bg-slate-800/80 border border-slate-700/80 rounded-2xl p-6 shadow-xl space-y-4">
            <h3 class="text-base font-bold text-sky-400 border-b border-slate-700 pb-2 flex items-center">
                <i class="fa-solid fa-calendar-days ml-2"></i> ٤. ماوەی دەفتەر و بەروارەکان
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-sky-300 mb-1.5">ماوەی دەفتەر (ساڵ) @if($isLockedFinancial)<span class="text-[10px] text-amber-400">(قوفڵ)</span>@endif</label>
                    @if($isLockedFinancial)
                        <input type="hidden" name="num_years" value="{{ $transaction->num_years }}">
                    @endif
                    <select {{ $isLockedFinancial ? 'disabled' : 'name=num_years' }} x-model="numYears" @change="updateDates(); calculateFees();" class="w-full bg-sky-950 border border-sky-500/50 rounded-xl px-3 py-2 text-sm text-sky-200 font-bold focus:outline-none disabled:opacity-60 disabled:cursor-not-allowed">
                        <option value="1">١ ساڵ</option>
                        <option value="2">٢ ساڵ</option>
                        <option value="3">٣ ساڵ</option>
                        <option value="4">٤ ساڵ</option>
                        <option value="5">٥ ساڵ</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">بەرواری دەستپێکردن @if($isLockedFinancial)<span class="text-[10px] text-amber-400">(قوفڵ)</span>@endif</label>
                    @if($isLockedFinancial)
                        <input type="hidden" name="start_date" value="{{ $transaction->start_date?->format('Y-m-d') }}">
                    @endif
                    <input type="date" {{ $isLockedFinancial ? 'disabled' : 'name=start_date' }} x-model="startDate" @change="updateDates(); calculateFees();"
                           class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-sm text-slate-100 font-mono focus:border-sky-500 focus:outline-none disabled:opacity-60">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">بەرواری بەسەرچوون @if($isLockedFinancial)<span class="text-[10px] text-amber-400">(قوفڵ)</span>@endif</label>
                    @if($isLockedFinancial)
                        <input type="hidden" name="end_date" value="{{ $transaction->end_date?->format('Y-m-d') }}">
                    @endif
                    <input type="date" {{ $isLockedFinancial ? 'disabled' : 'name=end_date' }} x-model="endDate" @change="calculateFees()"
                           class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-sm text-slate-100 font-mono focus:border-sky-500 focus:outline-none disabled:opacity-60">
                </div>
            </div>
        </div>

        <!-- 5. Guarantor Information (زانیارییەکانی کەفیل) -->
        <div x-show="parseInt(typeId) === 1 || hasGuarantor" class="bg-slate-800/80 border border-indigo-500/40 rounded-2xl p-6 shadow-xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-700 pb-2">
                <h3 class="text-base font-bold text-indigo-300 flex items-center gap-2">
                    <i class="fa-solid fa-user-shield"></i> ٥. زانیارییەکانی کەفیل (بەڵێننامەی کەفیل)
                </h3>
                <label class="flex items-center gap-2 cursor-pointer text-xs font-bold text-indigo-200">
                    <input type="checkbox" name="has_guarantor" value="1" x-model="hasGuarantor" class="w-4 h-4 rounded border-indigo-500 text-indigo-600 bg-slate-900">
                    <span>هەبوونی کەفیل</span>
                </label>
            </div>

            <div x-show="hasGuarantor" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">دانیشتووی وڵات (هاووڵاتی)</label>
                    <input type="text" name="citizen_country" value="{{ old('citizen_country', $transaction->citizen_country) }}" placeholder="ئێران / تورکیا / ..."
                           class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-sm text-slate-100">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">ناوی سیانی کەفیل</label>
                    <input type="text" name="guarantor_name" value="{{ old('guarantor_name', $transaction->guarantor_name) }}"
                           class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-sm text-slate-100">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">مۆبایلی کەفیل</label>
                    <input type="text" name="guarantor_phone" value="{{ old('guarantor_phone', $transaction->guarantor_phone) }}" dir="ltr"
                           class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-sm text-slate-100 font-mono">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">ژمارەی ناسنامە / پاسپۆرتی کەفیل</label>
                    <input type="text" name="guarantor_passport_number" value="{{ old('guarantor_passport_number', $transaction->guarantor_passport_number) }}" dir="ltr"
                           class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-sm text-slate-100 font-mono uppercase">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">بەرواری دەرچوونی ناسنامەی کەفیل</label>
                    <input type="date" name="guarantor_passport_issue_date" value="{{ old('guarantor_passport_issue_date', $transaction->guarantor_passport_issue_date?->format('Y-m-d')) }}"
                           class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-sm text-slate-100 font-mono">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">شوێنی دەرچوونی ناسنامەی کەفیل</label>
                    <input type="text" name="guarantor_passport_issue_place" value="{{ old('guarantor_passport_issue_place', $transaction->guarantor_passport_issue_place) }}"
                           class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-sm text-slate-100">
                </div>
                <div class="md:col-span-3">
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">ناونیشانی کەفیل</label>
                    <input type="text" name="guarantor_address" value="{{ old('guarantor_address', $transaction->guarantor_address) }}"
                           class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-sm text-slate-100">
                </div>
            </div>
        </div>

        <!-- 6. Archive, Customs & Step Details (زانیاری ستێپەکانی تر و ئەرشیف) -->
        <div class="bg-slate-800/80 border border-slate-700/80 rounded-2xl p-6 shadow-xl space-y-4">
            <h3 class="text-base font-bold text-emerald-400 border-b border-slate-700 pb-2 flex items-center">
                <i class="fa-solid fa-box-archive ml-2"></i> ٦. زانیاری ستێپەکانی تر، ئەرشیف و تێبینی
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">ژمارەی بۆکسفایل (دەرهێنان)</label>
                    <input type="number" name="NO_boxfile" value="{{ old('NO_boxfile', $transaction->NO_boxfile) }}" dir="ltr"
                           class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-sm text-slate-100 font-mono">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">ژمارەی نووسراوی گومرگ</label>
                    <input type="text" name="no_nusraw_gumrg" value="{{ old('no_nusraw_gumrg', $transaction->no_nusraw_gumrg) }}" dir="ltr"
                           class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-sm text-slate-100 font-mono">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">بەرواری نووسراوی گومرگ</label>
                    <input type="date" name="date_nusraw_gumrg" value="{{ old('date_nusraw_gumrg', $transaction->date_nusraw_gumrg?->format('Y-m-d')) }}"
                           class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-sm text-slate-100 font-mono">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">ژمارەی بۆکسفایلی پووچەڵ</label>
                    <input type="number" name="NO_boxfile_puchal" value="{{ old('NO_boxfile_puchal', $transaction->NO_boxfile_puchal) }}" dir="ltr"
                           class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-sm text-slate-100 font-mono">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">زیادەبار (کوردی)</label>
                    <input type="text" name="zedabar" value="{{ old('zedabar', $transaction->zedabar) }}"
                           class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-sm text-slate-100">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">کەم و کوڕی (کوردی)</label>
                    <input type="text" name="kamukurty" value="{{ old('kamukurty', $transaction->kamukurty) }}"
                           class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-sm text-slate-100">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">باری گشتی (کوردی)</label>
                    <input type="text" name="bary_gshty" value="{{ old('bary_gshty', $transaction->bary_gshty) }}"
                           class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-sm text-slate-100">
                </div>
                <div class="md:col-span-3">
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">تێبینی گشتی</label>
                    <textarea name="notes" rows="2" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-sm text-slate-100">{{ old('notes', $transaction->notes) }}</textarea>
                </div>
            </div>
        </div>

        <!-- Submit Button Section (Optimized for Mobile & Desktop) -->
        <div class="pt-6 pb-36 sm:pb-16">
            <div class="bg-gradient-to-r from-slate-900 via-slate-800 to-amber-950/60 border-2 border-amber-500/50 rounded-2xl p-5 sm:p-6 shadow-2xl flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="text-right w-full sm:w-auto">
                    <span class="text-sm sm:text-base font-extrabold text-white flex items-center">
                        <i class="fa-solid fa-circle-check text-amber-400 ml-2"></i> هەموو دەستکارییەکان تەواون؟
                    </span>
                    <span class="text-xs text-slate-400 block mt-1">
                        دوای داگرتنی ئەم دوگمەیە، زانیارییە نوێکراوەکان لە سیستەم پاشەکەوت دەکرێن.
                    </span>
                </div>
                
                <button type="submit" 
                        class="w-full sm:w-auto px-10 py-4 bg-gradient-to-r from-amber-600 via-yellow-600 to-amber-600 hover:from-amber-500 hover:to-yellow-500 text-white font-black text-sm sm:text-base rounded-2xl shadow-xl shadow-amber-600/40 transition active:scale-95 flex items-center justify-center gap-2 border border-amber-400/50 cursor-pointer">
                    <i class="fa-solid fa-save text-xl"></i>
                    <span>پاشەکەوتکردنی گۆڕانکارییەکان</span>
                </button>
            </div>
        </div>
    </form>

    <!-- INLINE MODAL: Manage & Add Passport Issue Place -->
    <div x-show="showPassportPlaceModal" x-cloak class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="bg-slate-900 border border-slate-700 rounded-2xl max-w-lg w-full p-6 space-y-4 shadow-2xl max-h-[85vh] flex flex-col">
            <h3 class="text-base font-bold text-white flex items-center justify-between border-b border-slate-700 pb-3">
                <span><i class="fa-solid fa-map-location-dot ml-2 text-sky-400"></i> بەڕێوەبردن و دەستکاریکردنی شوێنەکانی دەرچوون</span>
                <button type="button" @click="showPassportPlaceModal = false" class="text-slate-400 hover:text-slate-200"><i class="fa-solid fa-xmark"></i></button>
            </h3>

            <!-- Existing Places List (Table with Edit and Delete) -->
            <div class="overflow-y-auto flex-1 space-y-2 max-h-56 border-b border-slate-800 pb-3">
                <table class="w-full text-right text-xs text-slate-200">
                    <thead class="bg-slate-800 text-slate-400">
                        <tr>
                            <th class="p-2">#</th>
                            <th class="p-2">ناوی شوێن / پارێزگا</th>
                            <th class="p-2 text-center">پاشەکەوت</th>
                            <th class="p-2 text-center">سڕینەوە</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800" id="passportPlacesTableBodyEdit">
                        @foreach($passportIssuePlaces as $place)
                            <tr id="passport_place_row_edit_{{ $place->id }}">
                                <td class="p-2 font-mono text-slate-500">{{ $loop->iteration }}</td>
                                <td class="p-2">
                                    <input type="text" id="place_input_edit_{{ $place->id }}" value="{{ $place->name }}" class="bg-slate-800 border border-slate-700 rounded px-2.5 py-1 text-xs w-full text-white focus:border-sky-500 focus:outline-none font-bold">
                                </td>
                                <td class="p-2 text-center">
                                    <button type="button" @click="updatePassportPlace({{ $place->id }})" class="px-2.5 py-1 bg-amber-600 hover:bg-amber-500 text-white rounded text-[11px] font-bold transition">پاشەکەوت</button>
                                </td>
                                <td class="p-2 text-center">
                                    <button type="button" @click="deletePassportPlace({{ $place->id }})" class="px-2.5 py-1 bg-rose-600/80 hover:bg-rose-600 text-white rounded text-[11px] font-bold transition" title="سڕینەوە"><i class="fa-solid fa-trash"></i></button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Form to add new -->
            <div class="space-y-2 pt-1">
                <h4 class="text-xs font-bold text-sky-400">+ زیادکردنی شوێنی نوێ</h4>
                <div class="flex gap-2">
                    <input type="text" x-model="newPassportPlaceName" @keydown.enter.prevent="addPassportPlace()" placeholder="ناوی شوێنی دەرچوون (شار، پارێزگا)..." class="flex-1 bg-slate-800 border border-slate-700 rounded-xl px-3 py-2 text-xs text-slate-100 focus:border-sky-500 focus:outline-none">
                    <button type="button" @click="addPassportPlace()" class="px-4 py-2 bg-sky-600 hover:bg-sky-500 text-white text-xs font-bold rounded-xl shadow transition flex items-center gap-1.5 whitespace-nowrap">
                        <i class="fa-solid fa-plus"></i> زیادکردن
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-end pt-2 border-t border-slate-800">
                <button type="button" @click="showPassportPlaceModal = false" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-bold rounded-xl transition">
                    داخستن
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function transactionEditForm(txRates = {}) {
        return {
            txTypeRates: txRates || {},
            typeId: '{{ $transaction->transaction_type_id }}',
            numYears: '{{ $transaction->num_years }}',
            plateTypeId: '{{ $transaction->plate_type_id }}',
            isBus: {{ $transaction->is_bus ? 'true' : 'false' }},
            hasGuarantor: {{ ($transaction->has_guarantor || old('has_guarantor')) ? 'true' : 'false' }},
            isBookletLost: {{ $transaction->is_booklet_lost ? 'true' : 'false' }},
            lostLetterNumber: '{{ old("lost_letter_number", $transaction->lost_letter_number ?? "") }}',
            lostLetterDate: '{{ old("lost_letter_date", $transaction->lost_letter_date?->format("Y-m-d") ?? "") }}',
            lostDirectorateName: '{{ old("lost_directorate_name", $transaction->lost_directorate_name ?? "بەڕێوەبەرایەتی ونبووەکان") }}',
            carMakeId: '{{ $transaction->car_make_id }}',
            carColorId: '{{ $transaction->car_color_id }}',
            passportIssuePlace: '{{ old("passport_issue_place", $transaction->passport_issue_place) }}',
            showPassportPlaceModal: false,
            newPassportPlaceName: '',
            startDate: '{{ $transaction->start_date?->format("Y-m-d") ?? date("Y-m-d") }}',
            endDate: '{{ $transaction->end_date?->format("Y-m-d") ?? date("Y-m-d", strtotime("+1 year")) }}',

            fees: {
                total_pay: {{ $transaction->total_pay }}
            },

            arabicInputMode: 'ar101',

            toggleArabicLayout() {
                this.arabicInputMode = (this.arabicInputMode === 'ar101') ? 'kurdish' : 'ar101';
            },

            onKurdishInput(e) {
                let val = e.target.value;
                if (/[a-zA-Z]/.test(val) && window.LangConvert) {
                    val = window.LangConvert.toArabic(val, this.arabicInputMode);
                }
                e.target.value = val;
            },

            onEnglishInput(e) {
                let val = e.target.value;
                if (/[\u0600-\u06FF\u0750-\u077F\uFB50-\uFDFF\uFE70-\uFEFF]/.test(val) && window.LangConvert) {
                    val = window.LangConvert.toEnglish(val);
                }
                val = val.toUpperCase();
                e.target.value = val;
            },

            onChassisInput(e) {
                let val = e.target.value;
                if (/[\u0600-\u06FF\u0750-\u077F\uFB50-\uFDFF\uFE70-\uFEFF]/.test(val) && window.LangConvert) {
                    val = window.LangConvert.toEnglish(val);
                }
                val = val.toUpperCase().replace(/[^A-Z0-9]/g, '');
                if (val.length > 17) {
                    val = val.slice(0, 17);
                }
                e.target.value = val;
            },

            autoFillEnglishName(srcId, targetId) {
                const srcEl = document.getElementById(srcId);
                const targetEl = document.getElementById(targetId);
                if (srcEl && targetEl && srcEl.value.trim() && window.LangConvert) {
                    targetEl.value = window.LangConvert.transliterate(srcEl.value);
                }
            },

            isFullBookletForm() {
                return [1, 2, 3, 4, 7].includes(parseInt(this.typeId));
            },

            isCancellationOrInspection() {
                return [5, 6, 8].includes(parseInt(this.typeId));
            },

            isCancellation() {
                return parseInt(this.typeId) === 5;
            },

            updateDates() {
                if ([5, 6, 8].includes(parseInt(this.typeId))) {
                    return;
                }
                if (!this.startDate) {
                    const today = new Date();
                    this.startDate = today.toISOString().split('T')[0];
                }
                const parts = this.startDate.split('-');
                if (parts.length === 3) {
                    const year = parseInt(parts[0]);
                    const month = parts[1];
                    const day = parts[2];
                    const endYear = year + parseInt(this.numYears || 1);
                    this.endDate = `${endYear}-${month}-${day}`;
                }
            },

            calculateFees() {
                const typeId = parseInt(this.typeId || 1);
                const years = Math.min(Math.max(parseInt(this.numYears || 1), 1), 10);
                const isBus = Boolean(this.isBus) || (parseInt(this.plateTypeId) === 4);

                let payYears = 0;
                let stamp = 3000;
                let form = 4000;
                let fine = 0;
                let inspection = 0;

                const r = (this.txTypeRates && this.txTypeRates[typeId]) ? this.txTypeRates[typeId] : null;

                if (typeId === 6) { // بەڵێننامە: تەسدیق (٣,٠٠٠) + پوول (٤,٠٠٠) + فۆڕم (٥,٠٠٠)
                    payYears = (r && r.pledge_tasdiq_pay && parseFloat(r.pledge_tasdiq_pay) > 0) ? parseFloat(r.pledge_tasdiq_pay) : 3000;
                    stamp = (r && r.pledge_stamp_pay && parseFloat(r.pledge_stamp_pay) > 0) ? parseFloat(r.pledge_stamp_pay) : ((r && r.stamp_pay && parseFloat(r.stamp_pay) > 0) ? parseFloat(r.stamp_pay) : 4000);
                    form = (r && r.form_pay && parseFloat(r.form_pay) > 0) ? parseFloat(r.form_pay) : 5000;
                    fine = (r && r.fine_pay !== undefined && r.fine_pay !== null) ? parseFloat(r.fine_pay) : 0;
                    inspection = 0;
                } else if (r) {
                    stamp = (r.stamp_pay !== undefined && r.stamp_pay !== null) ? parseFloat(r.stamp_pay) : 3000;
                    form = (r.form_pay !== undefined && r.form_pay !== null) ? parseFloat(r.form_pay) : 4000;
                    fine = (r.fine_pay !== undefined && r.fine_pay !== null) ? parseFloat(r.fine_pay) : 0;

                    if (typeId === 1 || typeId === 2 || typeId === 5 || typeId === 8) {
                        inspection = isBus 
                            ? ((r.bus_inspection_pay !== undefined && r.bus_inspection_pay !== null) ? parseFloat(r.bus_inspection_pay) : 30000)
                            : ((r.inspection_pay !== undefined && r.inspection_pay !== null) ? parseFloat(r.inspection_pay) : 20000);
                    } else {
                        inspection = 0;
                    }

                    if (typeId === 1 || typeId === 2) {
                        if (years === 1) payYears = (r.pay_1_year !== undefined && r.pay_1_year !== null) ? parseFloat(r.pay_1_year) : 80000;
                        else if (years === 2) payYears = (r.pay_2_year !== undefined && r.pay_2_year !== null) ? parseFloat(r.pay_2_year) : 120000;
                        else if (years === 3) payYears = (r.pay_3_year !== undefined && r.pay_3_year !== null) ? parseFloat(r.pay_3_year) : 140000;
                        else payYears = ((r.pay_1_year !== undefined && r.pay_1_year !== null) ? parseFloat(r.pay_1_year) : 80000) * years;
                    } else {
                        payYears = 0;
                    }
                } else {
                    if (typeId === 1 || typeId === 2) {
                        if (years === 1) payYears = 80000;
                        else if (years === 2) payYears = 120000;
                        else if (years === 3) payYears = 140000;
                        else payYears = 80000 * years;
                        inspection = isBus ? 30000 : 20000;
                    } else if (typeId === 3 || typeId === 4) {
                        fine = 25000;
                    } else if (typeId === 7) {
                        fine = 50000;
                    } else if (typeId === 5 || typeId === 8) {
                        inspection = isBus ? 30000 : 20000;
                    }
                }

                // Instant UI update (0ms response)
                this.fees.pay_amount_years = payYears;
                this.fees.pay_stamp = stamp;
                this.fees.pay_form = form;
                this.fees.pay_fine = fine;
                this.fees.pay_inspection = inspection;
                this.fees.total_pay = payYears + stamp + form + fine + inspection;

                this.updateDates();

                fetch(`/transactions/api/calculate-fee?transaction_type_id=${typeId}&num_years=${years}&plate_type_id=${this.plateTypeId}&start_date=${this.startDate}&end_date=${this.endDate}`)
                    .then(res => res.json())
                    .then(data => {
                        if (data && typeof data.total_pay !== 'undefined') {
                            this.fees = data;
                            if (data.start_date) this.startDate = data.start_date;
                            if (data.end_date) this.endDate = data.end_date;
                        }
                    })
                    .catch(() => {});
            },

            updatePassportPlace(id) {
                const input = document.getElementById('place_input_edit_' + id);
                if (!input || !input.value.trim()) return;
                const newName = input.value.trim();
                const oldName = input.defaultValue;

                fetch(`/lookup/passport-issue-place/${id}`, {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ name: newName })
                })
                .then(r => r.json())
                .then(data => {
                    if (data && data.success) {
                        const sel = document.getElementById('passportIssuePlaceSelectEdit');
                        if (sel) {
                            Array.from(sel.options).forEach(opt => {
                                if (opt.value === oldName || opt.text === oldName) {
                                    opt.value = newName;
                                    opt.text = newName;
                                }
                            });
                        }
                        if (this.passportIssuePlace === oldName) {
                            this.passportIssuePlace = newName;
                        }
                        input.defaultValue = newName;
                        alert('ناوی شوێنی دەرچوون بە سەرکەوتوویی نوێکرایەوە!');
                    }
                });
            },

            deletePassportPlace(id) {
                const input = document.getElementById('place_input_edit_' + id);
                const name = input ? input.value : '';
                if (!confirm(`ئایا دڵنیایت لە سڕینەوەی شوێنی (${name})؟`)) return;

                fetch(`/lookup/passport-issue-place/${id}`, {
                    method: 'DELETE',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                })
                .then(r => r.json())
                .then(data => {
                    if (data && data.success) {
                        const row = document.getElementById('passport_place_row_edit_' + id);
                        if (row) row.remove();
                        const sel = document.getElementById('passportIssuePlaceSelectEdit');
                        if (sel) {
                            Array.from(sel.options).forEach(opt => {
                                if (opt.value === name || opt.text === name) {
                                    opt.remove();
                                }
                            });
                        }
                        if (this.passportIssuePlace === name) {
                            this.passportIssuePlace = '';
                        }
                    }
                });
            },

            addPassportPlace() {
                if (!this.newPassportPlaceName.trim()) return;
                const nameToAdd = this.newPassportPlaceName.trim();
                fetch('{{ route("lookup.passport_issue_place") }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ name: nameToAdd })
                })
                .then(r => r.json())
                .then(data => {
                    if (data && data.success && data.item) {
                        const sel = document.getElementById('passportIssuePlaceSelectEdit');
                        if (sel) {
                            const opt = document.createElement('option');
                            opt.value = data.item.name;
                            opt.textContent = data.item.name;
                            opt.selected = true;
                            sel.appendChild(opt);
                        }
                        const tbody = document.getElementById('passportPlacesTableBodyEdit');
                        if (tbody) {
                            const count = tbody.children.length + 1;
                            const tr = document.createElement('tr');
                            tr.id = 'passport_place_row_edit_' + data.item.id;
                            tr.innerHTML = `
                                <td class="p-2 font-mono text-slate-500">${count}</td>
                                <td class="p-2">
                                    <input type="text" id="place_input_edit_${data.item.id}" value="${data.item.name}" class="bg-slate-800 border border-slate-700 rounded px-2.5 py-1 text-xs w-full text-white focus:border-sky-500 focus:outline-none font-bold">
                                </td>
                                <td class="p-2 text-center">
                                    <button type="button" onclick="window.activeEditForm?.updatePassportPlace(${data.item.id})" class="px-2.5 py-1 bg-amber-600 hover:bg-amber-500 text-white rounded text-[11px] font-bold transition">پاشەکەوت</button>
                                </td>
                                <td class="p-2 text-center">
                                    <button type="button" onclick="window.activeEditForm?.deletePassportPlace(${data.item.id})" class="px-2.5 py-1 bg-rose-600/80 hover:bg-rose-600 text-white rounded text-[11px] font-bold transition" title="سڕینەوە"><i class="fa-solid fa-trash"></i></button>
                                </td>
                            `;
                            tbody.appendChild(tr);
                        }
                        this.passportIssuePlace = data.item.name;
                        this.newPassportPlaceName = '';
                        alert('شوێنی نوێ بە سەرکەوتوویی زیادکرا و دیاریکرا!');
                    } else if (data && data.errors && data.errors.name) {
                        alert(data.errors.name[0]);
                    }
                })
                .catch(() => alert('هەڵەیەک ڕوویدا لە کاتی زیادکردنی شوێن!'));
            },

            init() {
                window.activeEditForm = this;
            }
        }
    }
</script>
@endsection
