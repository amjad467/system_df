@extends('layouts.app')

@section('title', 'ڕاپۆرتی ژمێریاری (محاسبة ٦٦)')

@section('content')
<div class="space-y-6">

    <!-- Header & Action Buttons -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 bg-slate-100/90 border border-slate-300 p-5 rounded-2xl shadow-xl backdrop-blur">
        <div>
            <div class="flex items-center space-x-3 space-x-reverse">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-tr from-amber-500 to-amber-700 flex items-center justify-center text-white shadow-lg shadow-amber-500/20">
                    <i class="fa-solid fa-file-invoice-dollar text-2xl"></i>
                </div>
                <div>
                    <h1 class="text-xl md:text-2xl font-black text-slate-900 flex items-center gap-2">
                        <span>ڕاپۆرتی فەرمی ژمێریاری (محاسبة ٦٦)</span>
                        <span class="text-xs px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 border border-amber-500/30 font-mono">بەشی وەسڵ و داهات</span>
                    </h1>
                    <p class="text-xs md:text-sm text-slate-600 mt-0.5">بەڕێوەبەرایەتی گومرگی سلێمانی • بەدواداچوونی وەسڵەکان، داهات و هەڵوەشاوەکان</p>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-2.5 flex-wrap">
            <a href="{{ route('reports.accounting_66.print', request()->query()) }}" target="_blank"
               class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-sky-600 to-indigo-600 hover:from-sky-500 hover:to-indigo-500 text-white font-bold text-sm shadow-lg shadow-sky-600/30 flex items-center gap-2 transition hover:scale-105 active:scale-95">
                <i class="fa-solid fa-print"></i>
                <span>چاپی فەرمی (محاسبة ٦٦)</span>
            </a>
            <a href="{{ route('reports.accounting_66.export', request()->query()) }}"
               class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-sm shadow-lg shadow-emerald-600/20 flex items-center gap-2 transition hover:scale-105 active:scale-95">
                <i class="fa-solid fa-file-excel"></i>
                <span>داگرتنی Excel / CSV</span>
            </a>
        </div>
    </div>

    @php
        $initMode = 'today';
        if (!empty($singleNumber)) {
            $initMode = 'exact_number';
        } elseif (!empty($numFrom) || !empty($numTo)) {
            $initMode = 'number_range';
        } elseif (!empty($search)) {
            $initMode = 'general';
        } elseif (!empty($activePreset) && in_array($activePreset, ['today','yesterday','this_week','last_week','this_month','last_month','last_6_months','this_year','last_year','all'])) {
            $initMode = $activePreset;
        } elseif (!empty($ignoreDate)) {
            $initMode = 'all';
        } elseif (!empty($dateFrom) && !empty($dateTo) && $dateFrom === $dateTo) {
            $initMode = 'exact_date';
        } elseif (!empty($dateFrom) || !empty($dateTo)) {
            $initMode = 'date_range';
        }

        $todayStr = \Carbon\Carbon::today()->toDateString();
        $presetRanges = [
            'today' => ['from' => $todayStr, 'to' => $todayStr, 'label' => 'ئەمڕۆ'],
            'yesterday' => ['from' => \Carbon\Carbon::yesterday()->toDateString(), 'to' => \Carbon\Carbon::yesterday()->toDateString(), 'label' => 'دوێنێ'],
            'this_week' => ['from' => \Carbon\Carbon::now()->startOfWeek()->toDateString(), 'to' => \Carbon\Carbon::now()->endOfWeek()->toDateString(), 'label' => 'ئەم هەفتەیە'],
            'last_week' => ['from' => \Carbon\Carbon::now()->subWeek()->startOfWeek()->toDateString(), 'to' => \Carbon\Carbon::now()->subWeek()->endOfWeek()->toDateString(), 'label' => 'هەفتەی پێشوو'],
            'this_month' => ['from' => \Carbon\Carbon::now()->startOfMonth()->toDateString(), 'to' => \Carbon\Carbon::now()->endOfMonth()->toDateString(), 'label' => 'ئەم مانگە'],
            'last_month' => ['from' => \Carbon\Carbon::now()->subMonth()->startOfMonth()->toDateString(), 'to' => \Carbon\Carbon::now()->subMonth()->endOfMonth()->toDateString(), 'label' => 'مانگی پێشوو'],
            'last_6_months' => ['from' => \Carbon\Carbon::now()->subMonthsNoOverflow(6)->toDateString(), 'to' => $todayStr, 'label' => '٦ مانگی پێشوو'],
            'this_year' => ['from' => \Carbon\Carbon::now()->startOfYear()->toDateString(), 'to' => \Carbon\Carbon::now()->endOfYear()->toDateString(), 'label' => 'ئەمساڵ (' . date('Y') . ')'],
            'last_year' => ['from' => \Carbon\Carbon::now()->subYear()->startOfYear()->toDateString(), 'to' => \Carbon\Carbon::now()->subYear()->endOfYear()->toDateString(), 'label' => 'ساڵی پێشوو (' . (date('Y') - 1) . ')'],
        ];
    @endphp

    <!-- Unified Smart Search Combo Box (کۆمبۆی گەڕانی زیرەک و یەکگرتوو) -->
    <div class="bg-white border border-slate-200 p-4 rounded-2xl shadow-lg"
         x-data="{
            mode: '{{ $initMode }}',
            exactDate: '{{ ($initMode === 'exact_date' && !empty($dateFrom)) ? $dateFrom : $todayStr }}',
            dateFrom: '{{ $dateFrom ?? '' }}',
            dateTo: '{{ $dateTo ?? '' }}',
            singleNumber: '{{ $singleNumber ?? '' }}',
            numFrom: '{{ request('receipt_from', request('num_from', $numFrom ?? '')) }}',
            numTo: '{{ request('receipt_to', request('num_to', $numTo ?? '')) }}',
            searchText: '{{ addslashes($search ?? '') }}',
            numberType: '{{ $numberType ?? 'auto' }}',
            dateType: '{{ $dateType ?? 'any' }}',
            ignoreDateForNumber: {{ ($initMode === 'exact_number' || $initMode === 'number_range') ? (!empty($ignoreDate) ? 'true' : 'false') : 'true' }},
            presetRanges: @js($presetRanges),
            isPreset() {
                return ['today','yesterday','this_week','last_week','this_month','last_month','last_6_months','this_year','last_year'].includes(this.mode);
            },
            isNumberMode() {
                return ['exact_number','number_range'].includes(this.mode);
            },
            isDateMode() {
                return this.isPreset() || ['exact_date','date_range'].includes(this.mode);
            },
            onModeChange() {
                if (this.mode === 'exact_date' && !this.exactDate) {
                    this.exactDate = this.presetRanges.today.from;
                }
                if (this.mode === 'exact_number') {
                    this.ignoreDateForNumber = true;
                    this.$nextTick(() => this.$refs.singleNumInput && this.$refs.singleNumInput.focus());
                } else if (this.mode === 'number_range') {
                    this.ignoreDateForNumber = true;
                    this.$nextTick(() => this.$refs.numFromInput && this.$refs.numFromInput.focus());
                } else if (this.mode === 'general') {
                    this.$nextTick(() => this.$refs.generalInput && this.$refs.generalInput.focus());
                } else if (this.mode === 'date_range') {
                    if (!this.dateFrom) this.dateFrom = this.presetRanges.today.from;
                    if (!this.dateTo) this.dateTo = this.presetRanges.today.to;
                }
            },
            getPresetLabel() {
                const r = this.presetRanges[this.mode];
                if (!r) return '';
                return r.from === r.to ? r.from : (r.from + '  ←  ' + r.to);
            },
            submitSmartSearch() {
                this.$refs.hPreset.value = '';
                this.$refs.hIgnoreDate.value = '';
                this.$refs.hDateFrom.value = '';
                this.$refs.hDateTo.value = '';
                this.$refs.hSingleNumber.value = '';
                this.$refs.hNumFrom.value = '';
                this.$refs.hNumTo.value = '';
                this.$refs.hSearch.value = '';

                if (this.isPreset()) {
                    this.$refs.hPreset.value = this.mode;
                } else if (this.mode === 'all') {
                    this.$refs.hPreset.value = 'all';
                    this.$refs.hIgnoreDate.value = '1';
                } else if (this.mode === 'exact_date') {
                    this.$refs.hDateFrom.value = this.exactDate;
                    this.$refs.hDateTo.value = this.exactDate;
                } else if (this.mode === 'date_range') {
                    this.$refs.hDateFrom.value = this.dateFrom;
                    this.$refs.hDateTo.value = this.dateTo;
                } else if (this.mode === 'exact_number') {
                    this.$refs.hSingleNumber.value = this.singleNumber.trim();
                    if (this.ignoreDateForNumber) {
                        this.$refs.hIgnoreDate.value = '1';
                    } else {
                        this.$refs.hDateFrom.value = this.dateFrom;
                        this.$refs.hDateTo.value = this.dateTo;
                    }
                } else if (this.mode === 'number_range') {
                    this.$refs.hNumFrom.value = this.numFrom.trim();
                    this.$refs.hNumTo.value = this.numTo.trim();
                    if (this.ignoreDateForNumber) {
                        this.$refs.hIgnoreDate.value = '1';
                    } else {
                        this.$refs.hDateFrom.value = this.dateFrom;
                        this.$refs.hDateTo.value = this.dateTo;
                    }
                } else if (this.mode === 'general') {
                    this.$refs.hSearch.value = this.searchText.trim();
                    this.$refs.hIgnoreDate.value = '1';
                }

                this.$refs.filterForm.submit();
            }
         }">
        <form x-ref="filterForm" action="{{ route('reports.accounting_66') }}" method="GET" @submit.prevent="submitSmartSearch()" class="space-y-3">
            <!-- Hidden canonical fields submitted cleanly to AccountingReportController -->
            <input type="hidden" name="preset" x-ref="hPreset">
            <input type="hidden" name="ignore_date" x-ref="hIgnoreDate">
            <input type="hidden" name="date_from" x-ref="hDateFrom">
            <input type="hidden" name="date_to" x-ref="hDateTo">
            <input type="hidden" name="single_number" x-ref="hSingleNumber">
            <input type="hidden" name="receipt_from" x-ref="hNumFrom">
            <input type="hidden" name="receipt_to" x-ref="hNumTo">
            <input type="hidden" name="search" x-ref="hSearch">

            <!-- Primary Unified Row: Combo Box + Dynamic Input(s) + Search Button -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-2.5 items-end">
                <!-- Smart Search Mode Combo -->
                <div class="lg:col-span-3">
                    <label class="block text-[11px] font-black text-slate-700 mb-1 flex items-center gap-1.5">
                        <i class="fa-solid fa-sliders text-amber-600"></i>
                        <span>شێوازی گەڕان (کۆمبۆ):</span>
                    </label>
                    <select x-model="mode" @change="onModeChange()"
                            class="w-full h-11 bg-slate-50 text-sm text-slate-900 font-black rounded-xl border-2 border-amber-500/70 px-3 focus:outline-none focus:border-amber-600 focus:ring-2 focus:ring-amber-500/20 cursor-pointer transition">
                        <optgroup label="📅 بەپێی بەروار (خێرا و دیاریکراو)">
                            <option value="today">ئەمڕۆ</option>
                            <option value="yesterday">دوێنێ</option>
                            <option value="exact_date">بەروارێکی دیاریکراو (=)</option>
                            <option value="date_range">نێوان دوو بەروار</option>
                            <option value="this_week">ئەم هەفتەیە</option>
                            <option value="last_week">هەفتەی پێشوو</option>
                            <option value="this_month">ئەم مانگە</option>
                            <option value="last_month">مانگی پێشوو</option>
                            <option value="last_6_months">٦ مانگی پێشوو</option>
                            <option value="this_year">ئەمساڵ ({{ date('Y') }})</option>
                            <option value="last_year">ساڵی پێشوو ({{ date('Y') - 1 }})</option>
                        </optgroup>
                        <optgroup label="🔢 بەپێی ژمارەی پسولە / زنجیرە">
                            <option value="exact_number">یەکسان بە ژمارەیەک (=)</option>
                            <option value="number_range">نێوان دوو ژمارە</option>
                        </optgroup>
                        <optgroup label="🔍 گەڕانی گشتی">
                            <option value="general">ناو / تابلۆ / بارکۆد / شاسی</option>
                            <option value="all">هەموو کاتەکان (بێ بەروار)</option>
                        </optgroup>
                    </select>
                </div>

                <!-- Dynamic Input Area -->
                <div class="lg:col-span-6">
                    <!-- Preset Date Range Preview -->
                    <div x-show="isPreset()" x-transition.opacity>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">
                            <i class="fa-solid fa-calendar-check text-sky-600 ml-1"></i>ماوەی دیاریکراو:
                        </label>
                        <div class="h-11 px-4 rounded-xl bg-sky-50 border border-sky-200 text-sky-900 flex items-center justify-between text-sm font-black">
                            <span x-text="presetRanges[mode]?.label || ''"></span>
                            <span class="font-mono text-xs bg-white px-2.5 py-1 rounded-lg border border-sky-200 text-sky-700" dir="ltr" x-text="getPresetLabel()"></span>
                        </div>
                    </div>

                    <!-- All Time Info Badge -->
                    <div x-show="mode === 'all'" x-cloak x-transition.opacity>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">
                            <i class="fa-solid fa-globe text-indigo-600 ml-1"></i>مەودای گەڕان:
                        </label>
                        <div class="h-11 px-4 rounded-xl bg-indigo-50 border border-indigo-200 text-indigo-800 flex items-center gap-2 text-xs font-bold">
                            <i class="fa-solid fa-infinity text-indigo-600"></i>
                            <span>هەموو پسولە و مامەڵەکان لە هەموو کاتەکاندا پیشان دەدات (بێ بەروار).</span>
                        </div>
                    </div>

                    <!-- Single Exact Date (=) -->
                    <div x-show="mode === 'exact_date'" x-cloak x-transition.opacity>
                        <label class="block text-[11px] font-bold text-sky-700 mb-1">
                            <i class="fa-solid fa-calendar-day ml-1"></i>بەرواری دیاریکراو (=):
                        </label>
                        <input type="date" x-model="exactDate"
                               class="w-full h-11 bg-white text-sm text-sky-900 font-mono font-bold rounded-xl border-2 border-sky-400 px-3 focus:outline-none focus:border-sky-600 focus:ring-2 focus:ring-sky-500/20">
                    </div>

                    <!-- Between Two Dates -->
                    <div x-show="mode === 'date_range'" x-cloak x-transition.opacity class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                        <div>
                            <label class="block text-[11px] font-bold text-sky-700 mb-1">لە بەرواری:</label>
                            <input type="date" x-model="dateFrom"
                                   class="w-full h-11 bg-white text-sm text-sky-900 font-mono font-bold rounded-xl border-2 border-sky-400 px-3 focus:outline-none focus:border-sky-600 focus:ring-2 focus:ring-sky-500/20">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-sky-700 mb-1">بۆ بەرواری:</label>
                            <input type="date" x-model="dateTo"
                                   class="w-full h-11 bg-white text-sm text-sky-900 font-mono font-bold rounded-xl border-2 border-sky-400 px-3 focus:outline-none focus:border-sky-600 focus:ring-2 focus:ring-sky-500/20">
                        </div>
                    </div>

                    <!-- Exact Single Number (=) -->
                    <div x-show="mode === 'exact_number'" x-cloak x-transition.opacity>
                        <label class="block text-[11px] font-bold text-emerald-700 mb-1">
                            <i class="fa-solid fa-equals ml-1"></i>ژمارەی پسولە یان زنجیرە (یەکسان بێت بە):
                        </label>
                        <input type="text" x-ref="singleNumInput" x-model="singleNumber" placeholder="نموونە: 85501" dir="ltr"
                               class="w-full h-11 bg-white text-base text-emerald-700 font-mono font-black text-center rounded-xl border-2 border-emerald-500 px-3 focus:outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20">
                    </div>

                    <!-- Between Two Numbers -->
                    <div x-show="mode === 'number_range'" x-cloak x-transition.opacity class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                        <div>
                            <label class="block text-[11px] font-bold text-amber-700 mb-1">لە ژمارەی:</label>
                            <input type="text" x-ref="numFromInput" x-model="numFrom" placeholder="نموونە: 85501" dir="ltr"
                                   class="w-full h-11 bg-white text-base text-amber-700 font-mono font-black text-center rounded-xl border-2 border-amber-500 px-3 focus:outline-none focus:border-amber-600 focus:ring-2 focus:ring-amber-500/20">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-amber-700 mb-1">بۆ ژمارەی:</label>
                            <input type="text" x-model="numTo" placeholder="نموونە: 85550" dir="ltr"
                                   class="w-full h-11 bg-white text-base text-amber-700 font-mono font-black text-center rounded-xl border-2 border-amber-500 px-3 focus:outline-none focus:border-amber-600 focus:ring-2 focus:ring-amber-500/20">
                        </div>
                    </div>

                    <!-- General Text Search -->
                    <div x-show="mode === 'general'" x-cloak x-transition.opacity>
                        <label class="block text-[11px] font-bold text-amber-700 mb-1">
                            <i class="fa-solid fa-magnifying-glass ml-1"></i>ناوی هاووڵاتی، ژمارەی تابلۆ، بارکۆد یان شاسی:
                        </label>
                        <div class="relative">
                            <input type="text" x-ref="generalInput" x-model="searchText" placeholder="ناوی هاووڵاتی، ژمارەی تابلۆ، بارکۆد، یان شاسی..."
                                   class="w-full h-11 bg-white text-sm text-slate-900 font-semibold placeholder-slate-400 rounded-xl border-2 border-amber-500 pr-9 pl-3 focus:outline-none focus:border-amber-600 focus:ring-2 focus:ring-amber-500/20">
                            <i class="fa-solid fa-search absolute right-3 top-3.5 text-amber-600 text-sm"></i>
                        </div>
                    </div>
                </div>

                <!-- Primary Action Buttons -->
                <div class="lg:col-span-3 flex items-center gap-2">
                    <button type="submit"
                            class="flex-1 h-11 px-4 rounded-xl bg-gradient-to-r from-amber-600 to-amber-700 hover:from-amber-500 hover:to-amber-600 text-white font-extrabold text-sm shadow-lg shadow-amber-600/25 flex items-center justify-center gap-2 transition active:scale-[0.98] cursor-pointer">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <span>گەڕان</span>
                    </button>
                    <a href="{{ route('reports.accounting_66') }}"
                       class="h-11 px-3.5 rounded-xl bg-slate-100 hover:bg-rose-50 text-slate-700 hover:text-rose-700 font-bold text-xs border border-slate-300 hover:border-rose-300 transition flex items-center justify-center gap-1.5 shrink-0"
                       title="پاقژکردنەوەی هەموو فلتەرەکان">
                        <i class="fa-solid fa-rotate-left"></i>
                        <span class="hidden sm:inline">پاقژکردنەوە</span>
                    </a>
                </div>
            </div>

            <!-- Compact Secondary Row: Status + Transaction Type + Contextual Option -->
            <div class="pt-3 border-t border-slate-200 flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2.5">
                    <!-- Status -->
                    <div class="flex items-center gap-1.5">
                        <span class="text-[11px] font-bold text-slate-600">دۆخ:</span>
                        <select name="status" class="h-9 bg-slate-50 text-xs text-slate-800 rounded-lg border border-slate-300 px-2.5 focus:outline-none focus:border-amber-500 font-bold cursor-pointer">
                            <option value="all" {{ $status === 'all' ? 'selected' : '' }}>هەموو پسولەکان</option>
                            <option value="paid" {{ $status === 'paid' ? 'selected' : '' }}>پارەدراوەکان</option>
                            <option value="cancelled" {{ $status === 'cancelled' ? 'selected' : '' }}>هەڵوەشاوەکان</option>
                        </select>
                    </div>

                    <!-- Transaction Type -->
                    <div class="flex items-center gap-1.5">
                        <span class="text-[11px] font-bold text-slate-600">جۆری مامەڵە:</span>
                        <select name="transaction_type_id" class="h-9 bg-slate-50 text-xs text-slate-800 rounded-lg border border-slate-300 px-2.5 focus:outline-none focus:border-amber-500 font-bold cursor-pointer">
                            <option value="">هەموو جۆرەکان</option>
                            @foreach($transactionTypes as $tt)
                                <option value="{{ $tt->id }}" {{ $transactionTypeId == $tt->id ? 'selected' : '' }}>
                                    {{ $tt->name_kurdish }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Contextual Options (Only shown for the active search mode!) -->
                <div class="flex flex-wrap items-center gap-3 text-[11px]">
                    <!-- Number Mode Precision -->
                    <div x-show="isNumberMode()" x-cloak class="flex flex-wrap items-center gap-2.5">
                        <span class="text-slate-500 font-bold">پێوەری ژمارە:</span>
                        <label class="inline-flex items-center gap-1 text-slate-800 cursor-pointer font-semibold">
                            <input type="radio" name="number_type" value="auto" x-model="numberType" class="accent-amber-600">
                            <span>خۆکار</span>
                        </label>
                        <label class="inline-flex items-center gap-1 text-slate-800 cursor-pointer font-semibold">
                            <input type="radio" name="number_type" value="receipt" x-model="numberType" class="accent-amber-600">
                            <span>پسولەی ٣٧-ئـ</span>
                        </label>
                        <label class="inline-flex items-center gap-1 text-slate-800 cursor-pointer font-semibold">
                            <input type="radio" name="number_type" value="sequence" x-model="numberType" class="accent-amber-600">
                            <span>زنجیرە (ID)</span>
                        </label>
                        <span class="text-slate-300">|</span>
                        <label class="inline-flex items-center gap-1.5 text-emerald-700 font-bold cursor-pointer select-none">
                            <input type="checkbox" x-model="ignoreDateForNumber" class="w-3.5 h-3.5 rounded accent-emerald-600">
                            <span>بێ بەروار (هەموو کاتەکان)</span>
                        </label>
                    </div>

                    <!-- Date Mode Precision -->
                    <div x-show="isDateMode()" x-cloak class="flex flex-wrap items-center gap-2.5">
                        <span class="text-slate-500 font-bold">پێوەری بەروار:</span>
                        <label class="inline-flex items-center gap-1 text-slate-800 cursor-pointer font-semibold">
                            <input type="radio" name="date_type" value="any" x-model="dateType" class="accent-sky-600">
                            <span>وەسڵ یان مامەڵە</span>
                        </label>
                        <label class="inline-flex items-center gap-1 text-slate-800 cursor-pointer font-semibold">
                            <input type="radio" name="date_type" value="paid_at" x-model="dateType" class="accent-sky-600">
                            <span>تەنها بەرواری وەسڵ</span>
                        </label>
                        <label class="inline-flex items-center gap-1 text-slate-800 cursor-pointer font-semibold">
                            <input type="radio" name="date_type" value="transaction_date" x-model="dateType" class="accent-sky-600">
                            <span>تەنها تۆماری مامەڵە</span>
                        </label>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Official Accounting 66 KPI Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
        <!-- Card 1: Total Receipts -->
        <div class="bg-slate-100/80 border border-slate-300 p-4 rounded-2xl shadow-lg">
            <span class="text-[11px] font-bold text-slate-600 block mb-1">کۆی پسولەکان</span>
            <div class="text-2xl font-black text-slate-900 font-mono">{{ number_format($totalReceiptsCount) }}</div>
            <div class="flex items-center justify-between text-[10px] text-slate-600 mt-2 pt-2 border-t border-slate-300">
                <span class="text-emerald-600 font-bold">پارەدراو: {{ $paidCount }}</span>
                <span class="text-rose-600 font-bold">پووچەڵ: {{ $cancelledCount }}</span>
            </div>
        </div>

        <!-- Card 2: Total Rasm + Tasdiq -->
        <div class="bg-slate-100/80 border border-slate-300 p-4 rounded-2xl shadow-lg">
            <span class="text-[11px] font-bold text-slate-600 block mb-1">کۆی ڕەسم + ڕەسمی تەسدیق</span>
            <div class="text-xl font-black text-sky-600 font-mono">{{ number_format($totalRasm + ($totalTasdiq ?? 0)) }}</div>
            <div class="text-[10px] text-slate-600 mt-2 pt-1.5 border-t border-slate-300 space-y-0.5">
                <div class="flex justify-between"><span>ڕەسمی ساڵانە:</span><span class="font-mono text-slate-800">{{ number_format($totalRasm) }}</span></div>
                <div class="flex justify-between"><span>ڕەسمی تەسدیق:</span><span class="font-mono text-emerald-600 font-bold">{{ number_format($totalTasdiq ?? 0) }}</span></div>
            </div>
        </div>

        <!-- Card 3: Total Pul -->
        <div class="bg-slate-100/80 border border-slate-300 p-4 rounded-2xl shadow-lg">
            <span class="text-[11px] font-bold text-slate-600 block mb-1">کۆی پوول + ڕەسمی پوول</span>
            <div class="text-xl font-black text-indigo-600 font-mono">{{ number_format($totalPul) }}</div>
            <div class="text-[10px] text-slate-600 mt-2 pt-1.5 border-t border-slate-300 space-y-0.5">
                <div class="flex justify-between"><span>پوولی مامەڵەکان:</span><span class="font-mono text-slate-800">{{ number_format($totalPulNormal ?? 0) }}</span></div>
                <div class="flex justify-between"><span>ڕەسمی پوول (بەڵێننامە):</span><span class="font-mono text-emerald-600">{{ number_format($totalPledgePul ?? 0) }}</span></div>
            </div>
        </div>

        <!-- Card 4: Total Form -->
        <div class="bg-slate-100/80 border border-slate-300 p-4 rounded-2xl shadow-lg">
            <span class="text-[11px] font-bold text-slate-600 block mb-1">کۆی فۆرم</span>
            <div class="text-xl font-black text-violet-600 font-mono">{{ number_format($totalForm) }}</div>
            <div class="text-[10px] text-slate-600 mt-2 pt-1.5 border-t border-slate-300 space-y-0.5">
                <div class="flex justify-between"><span>فۆرمی مامەڵەکان:</span><span class="font-mono text-slate-800">{{ number_format($totalFormNormal ?? 0) }}</span></div>
                <div class="flex justify-between"><span>فۆرمی بەڵێننامە:</span><span class="font-mono text-emerald-600 font-bold">{{ number_format($totalPledgeTasdiq ?? 0) }}</span></div>
            </div>
        </div>

        <!-- Card 5: Total Dahat -->
        <div class="bg-slate-100/80 border border-slate-300 p-4 rounded-2xl shadow-lg">
            <span class="text-[11px] font-bold text-amber-600 block mb-1">کۆی داهات (ڕەسم+پوول+فۆرم)</span>
            <div class="text-xl font-black text-amber-700 font-mono">{{ number_format($totalDahat) }}</div>
            <span class="text-[10px] text-amber-500/80 block mt-2">داهاتی فەرمی گومرگ</span>
        </div>

        <!-- Card 6: Inspection / Amanat -->
        <div class="bg-slate-100/80 border border-slate-300 p-4 rounded-2xl shadow-lg">
            <span class="text-[11px] font-bold text-teal-600 block mb-1">اجورکشف / امانات</span>
            <div class="text-xl font-black text-teal-700 font-mono">{{ number_format($totalInspection) }}</div>
            <span class="text-[10px] text-teal-500/80 block mt-2">امانات پشکنین</span>
        </div>
    </div>

    <!-- Grand Total Highlight Banner -->
    <div class="bg-gradient-to-r from-amber-50 via-slate-800/90 to-amber-50 border border-amber-500/40 p-4 sm:p-5 rounded-2xl shadow-xl flex flex-col md:flex-row md:items-center md:justify-between gap-3">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-xl bg-amber-100 border border-amber-500/40 flex items-center justify-center text-amber-700 shrink-0">
                <i class="fa-solid fa-coins text-2xl"></i>
            </div>
            <div>
                <span class="text-xs font-bold text-amber-700 block">کۆی گشتی بە نووسین (Tafqeet):</span>
                <span class="text-sm md:text-base font-extrabold text-slate-900 leading-tight">
                    {{ $grandTotalWords }}
                </span>
            </div>
        </div>
        <div class="text-left bg-white border border-amber-500/30 px-5 py-2.5 rounded-xl">
            <span class="text-[11px] font-semibold text-slate-600 block">کۆی گشتی بە ژمارە:</span>
            <span class="text-2xl font-black text-amber-600 font-mono tracking-wide">
                {{ number_format($grandTotal) }} <span class="text-xs font-normal text-amber-800">د.ع</span>
            </span>
        </div>
    </div>

    <!-- Transactions Accounting Table -->
    <div class="bg-slate-100/90 border border-slate-300 rounded-2xl shadow-xl overflow-hidden backdrop-blur">
        <div class="p-4 border-b border-slate-300 flex items-center justify-between flex-wrap gap-2">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-list-ol text-amber-600"></i>
                <h2 class="text-base font-bold text-slate-900">خشتەی وەسڵەکانی محاسبة ٦٦</h2>
                <span class="text-xs bg-white text-slate-700 px-2.5 py-1 rounded-lg border border-slate-300 font-mono">
                    {{ $transactions->count() }} مامەڵە
                </span>
            </div>
            <div class="text-xs text-slate-600 flex items-center gap-3">
                <span class="text-amber-600 font-bold flex items-center gap-1">
                    <i class="fa-solid fa-receipt text-amber-600"></i>
                    <span>ژمارەی پسوولەکان:</span>
                </span>
                <span>{{ ($numberType ?? '') === 'sequence' ? 'لە زنجیرەی:' : 'لە ژمارەی:' }} <strong class="text-amber-700 font-mono">{{ $receiptFrom ?? '-' }}</strong></span>
                <span>{{ ($numberType ?? '') === 'sequence' ? 'بۆ زنجیرەی:' : 'بۆ ژمارەی:' }} <strong class="text-amber-700 font-mono">{{ $receiptTo ?? '-' }}</strong></span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-right text-xs">
                <thead class="bg-white text-slate-700 font-bold border-b border-slate-300">
                    <tr>
                        <th class="py-3 px-3 text-center w-10">ز</th>
                        <th class="py-3 px-3">ناوی لێوەوەرگیراو</th>
                        <th class="py-3 px-3 text-center font-mono">ژ. پسولە</th>
                        <th class="py-3 px-3">جۆری مامەڵە</th>
                        <th class="py-3 px-3 text-center">بڕی ساڵ</th>
                        <th class="py-3 px-3 text-center font-mono">بەروار</th>
                        <th class="py-3 px-3 text-center font-mono">رەسم</th>
                        <th class="py-3 px-3 text-center font-mono">ڕەسمی تەسدیق</th>
                        <th class="py-3 px-3 text-center font-mono">اجور</th>
                        <th class="py-3 px-3 text-center font-mono">پول</th>
                        <th class="py-3 px-3 text-center font-mono">فۆرم</th>
                        <th class="py-3 px-3 text-center font-mono">کۆی گشتی</th>
                        <th class="py-3 px-3 text-center">دۆخ</th>
                        <th class="py-3 px-3 text-center">کردار</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @php
                        $displayTransactions = $transactions->take(500);
                    @endphp
                    @forelse($displayTransactions as $index => $tx)
                        @php
                            $isCanc = $tx->isAdminCancelled();
                            $isPledgeRow = ((int)$tx->transaction_type_id === 6);
                        @endphp
                        <tr class="hover:bg-slate-200/30 transition {{ $isCanc ? 'bg-rose-50 text-slate-700' : 'text-slate-800' }}">
                            <td class="py-3 px-3 text-center font-mono font-bold text-slate-600">
                                {{ $index + 1 }}
                            </td>
                            <td class="py-3 px-3 font-semibold text-slate-900">
                                <a href="{{ route('transactions.show', $tx->id) }}" class="hover:text-sky-600 transition">
                                    {{ $tx->visitor_name }}
                                </a>
                                @if($tx->plate_number)
                                    <span class="block text-[10px] text-slate-600 font-mono">{{ $tx->plate_number }}</span>
                                @endif
                            </td>
                            <td class="py-3 px-3 text-center font-mono font-black {{ $isCanc ? 'line-through text-rose-600' : 'text-amber-700' }}">
                                {{ $tx->receipt_37a_number ?? '-' }}
                            </td>
                            <td class="py-3 px-3 whitespace-nowrap">
                                <span class="px-2 py-0.5 rounded-md bg-white border border-slate-300 text-[11px] whitespace-nowrap">
                                    {{ trim(str_replace(['(نوێ)', '（نوێ）', '( نوێ )', 'نوێ'], '', $tx->transactionType->name_kurdish ?? '-')) }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-center font-mono">
                                {{ (in_array((int)$tx->transaction_type_id, [5, 6, 8]) || $tx->isCancellationOrInspection()) ? '-' : ($tx->num_years ?? 1) }}
                            </td>
                            <td class="py-3 px-3 text-center font-mono text-[11px] text-slate-600">
                                {{ $tx->display_date }}
                            </td>
                            <td class="py-3 px-3 text-center font-mono {{ $isCanc ? 'line-through text-rose-600/70' : 'text-slate-800' }}">
                                {{ $isPledgeRow ? '0' : number_format($tx->pay_amount_years ?? 0) }}
                            </td>
                            <td class="py-3 px-3 text-center font-mono {{ $isCanc ? 'line-through text-rose-600/70' : 'text-emerald-700 font-bold' }}">
                                {{ $isPledgeRow ? number_format($tx->pay_amount_years ?? 0) : '0' }}
                            </td>
                            <td class="py-3 px-3 text-center font-mono {{ $isCanc ? 'line-through text-rose-600/70' : 'text-teal-600' }}">
                                {{ number_format($tx->pay_inspection ?? 0) }}
                            </td>
                            <td class="py-3 px-3 text-center font-mono {{ $isCanc ? 'line-through text-rose-600/70' : 'text-indigo-600' }}">
                                {{ number_format($tx->pay_stamp ?? 0) }}
                            </td>
                            <td class="py-3 px-3 text-center font-mono {{ $isCanc ? 'line-through text-rose-600/70' : 'text-violet-400' }}">
                                {{ number_format($tx->pay_form ?? 0) }}
                            </td>
                            <td class="py-3 px-3 text-center font-mono font-bold {{ $isCanc ? 'line-through text-rose-600/70' : 'text-amber-600' }}">
                                {{ number_format($tx->total_pay ?? 0) }}
                            </td>
                            <td class="py-3 px-3 text-center">
                                @if($isCanc)
                                    <span class="px-2 py-0.5 rounded-full bg-rose-100 text-rose-700 border border-rose-500/30 text-[10px] font-bold inline-block"
                                          title="{{ $tx->cancellation_reason ?? 'هەڵوەشاوەتەوە' }}">
                                        هەڵوەشاوەتەوە
                                    </span>
                                    @if(!empty($tx->cancellation_reason))
                                        <span class="block text-[10px] text-rose-700/80 mt-0.5 max-w-[140px] mx-auto truncate" title="{{ $tx->cancellation_reason }}">
                                            {{ $tx->cancellation_reason }}
                                        </span>
                                    @endif
                                @else
                                    <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 border border-emerald-500/30 text-[10px] font-bold">
                                        پارەدراوە
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-3 text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="{{ route('transactions.show', $tx->id) }}" title="بینینی مامەڵە"
                                       class="p-1.5 rounded-lg bg-slate-200 hover:bg-slate-600 text-slate-300 hover:text-white transition">
                                        <i class="fa-solid fa-eye text-xs"></i>
                                    </a>
                                    <a href="{{ route('transactions.print_payment_receipt', $tx->id) }}" target="_blank" title="چاپی پسوولە"
                                       class="p-1.5 rounded-lg bg-amber-100 hover:bg-amber-500 text-amber-800 hover:text-white transition">
                                        <i class="fa-solid fa-receipt text-xs"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="13" class="py-12 text-center text-slate-600">
                                <div class="w-16 h-16 mx-auto mb-3 rounded-2xl bg-slate-100 border border-slate-300 flex items-center justify-center text-slate-500">
                                    <i class="fa-solid fa-receipt text-2xl"></i>
                                </div>
                                <h3 class="text-sm font-bold text-slate-700 mb-1">هیچ پسوولەیەک بەم مەرجانە نەدۆزرایەوە</h3>
                                <p class="text-xs text-slate-500">تکایە فلتەرەکانت بگۆڕە یان مەودای ژمارەی پسولە و بەروار بەرفراوانتر بکە.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($transactions->count() > 500)
            <div class="p-3 bg-amber-500/10 border-t border-amber-500/30 text-center text-xs text-amber-800 font-semibold">
                <i class="fa-solid fa-gauge-high ml-1"></i>
                بۆ خێراکردنی وێبگەڕ، تەنها یەکەم <strong>٥٠٠</strong> مامەڵە لە خشتەکەدا پیشاندراون لە کۆی <strong>{{ number_format($transactions->count()) }}</strong> مامەڵە. هەموو کۆیەکان دروستن و لە کاتی <strong>چاپ</strong> یان <strong>Excel</strong> هەموو مامەڵەکان دەردەچن.
            </div>
        @endif
    </div>

</div>
@endsection
