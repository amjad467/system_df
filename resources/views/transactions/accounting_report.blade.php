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

    <!-- Quick Date Presets -->
    <div class="bg-slate-100/60 border border-slate-300 p-4 rounded-2xl shadow-lg">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-bold text-slate-700 flex items-center gap-2">
                <i class="fa-solid fa-bolt text-amber-600"></i>
                فلتەری کاتی خێرا:
            </span>
            @if(request()->anyFilled(['preset', 'ignore_date', 'date_from', 'date_to', 'single_number', 'receipt_from', 'receipt_to', 'status', 'search', 'transaction_type_id']))
                <a href="{{ route('reports.accounting_66') }}" class="text-xs text-rose-600 hover:text-rose-700 flex items-center gap-1 font-semibold">
                    <i class="fa-solid fa-rotate-left"></i> پاقژکردنەوەی هەموو فلتەرەکان
                </a>
            @endif
        </div>
        <div class="flex items-center gap-2 flex-wrap text-xs">
            @php
                $presetQueryBase = request()->except(['page', 'date_from', 'date_to', 'ignore_date', 'exact_date', 'filter_month', 'filter_year']);
            @endphp
            <a href="{{ route('reports.accounting_66', array_merge($presetQueryBase, ['preset' => 'today'])) }}"
               class="px-3 py-1.5 rounded-lg border font-semibold transition {{ $activePreset === 'today' ? 'bg-amber-600 text-white border-amber-500 shadow-md shadow-amber-600/30' : 'bg-white text-slate-900 border-slate-300 hover:bg-sky-600 hover:text-white' }}">
                ئەمڕۆ
            </a>
            <a href="{{ route('reports.accounting_66', array_merge($presetQueryBase, ['preset' => 'yesterday'])) }}"
               class="px-3 py-1.5 rounded-lg border font-semibold transition {{ $activePreset === 'yesterday' ? 'bg-amber-600 text-white border-amber-500 shadow-md shadow-amber-600/30' : 'bg-white text-slate-900 border-slate-300 hover:bg-sky-600 hover:text-white' }}">
                دوێنێ
            </a>
            <a href="{{ route('reports.accounting_66', array_merge($presetQueryBase, ['preset' => 'this_week'])) }}"
               class="px-3 py-1.5 rounded-lg border font-semibold transition {{ $activePreset === 'this_week' ? 'bg-amber-600 text-white border-amber-500 shadow-md shadow-amber-600/30' : 'bg-white text-slate-900 border-slate-300 hover:bg-sky-600 hover:text-white' }}">
                ئەم هەفتەیە
            </a>
            <a href="{{ route('reports.accounting_66', array_merge($presetQueryBase, ['preset' => 'last_week'])) }}"
               class="px-3 py-1.5 rounded-lg border font-semibold transition {{ $activePreset === 'last_week' ? 'bg-amber-600 text-white border-amber-500 shadow-md shadow-amber-600/30' : 'bg-white text-slate-900 border-slate-300 hover:bg-sky-600 hover:text-white' }}">
                هەفتەی پێشوو
            </a>
            <a href="{{ route('reports.accounting_66', array_merge($presetQueryBase, ['preset' => 'this_month'])) }}"
               class="px-3 py-1.5 rounded-lg border font-semibold transition {{ $activePreset === 'this_month' ? 'bg-amber-600 text-white border-amber-500 shadow-md shadow-amber-600/30' : 'bg-white text-slate-900 border-slate-300 hover:bg-sky-600 hover:text-white' }}">
                ئەم مانگە
            </a>
            <a href="{{ route('reports.accounting_66', array_merge($presetQueryBase, ['preset' => 'last_month'])) }}"
               class="px-3 py-1.5 rounded-lg border font-semibold transition {{ $activePreset === 'last_month' ? 'bg-amber-600 text-white border-amber-500 shadow-md shadow-amber-600/30' : 'bg-white text-slate-900 border-slate-300 hover:bg-sky-600 hover:text-white' }}">
                مانگی پێشوو
            </a>
            <a href="{{ route('reports.accounting_66', array_merge($presetQueryBase, ['preset' => 'last_6_months'])) }}"
               class="px-3 py-1.5 rounded-lg border font-semibold transition {{ $activePreset === 'last_6_months' ? 'bg-amber-600 text-white border-amber-500 shadow-md shadow-amber-600/30' : 'bg-white text-slate-900 border-slate-300 hover:bg-sky-600 hover:text-white' }}">
                ٦ مانگی پێشوو
            </a>
            <a href="{{ route('reports.accounting_66', array_merge($presetQueryBase, ['preset' => 'this_year'])) }}"
               class="px-3 py-1.5 rounded-lg border font-semibold transition {{ $activePreset === 'this_year' ? 'bg-amber-600 text-white border-amber-500 shadow-md shadow-amber-600/30' : 'bg-white text-slate-900 border-slate-300 hover:bg-sky-600 hover:text-white' }}">
                ئەمساڵ ({{ date('Y') }})
            </a>
            <a href="{{ route('reports.accounting_66', array_merge($presetQueryBase, ['preset' => 'last_year'])) }}"
               class="px-3 py-1.5 rounded-lg border font-semibold transition {{ $activePreset === 'last_year' ? 'bg-amber-600 text-white border-amber-500 shadow-md shadow-amber-600/30' : 'bg-white text-slate-900 border-slate-300 hover:bg-sky-600 hover:text-white' }}">
                ساڵی پێشوو ({{ date('Y') - 1 }})
            </a>
            <a href="{{ route('reports.accounting_66', array_merge($presetQueryBase, ['preset' => 'all', 'ignore_date' => 1])) }}"
               class="px-3 py-1.5 rounded-lg border font-semibold transition {{ ($activePreset === 'all' || !empty($ignoreDate)) ? 'bg-sky-600 text-white border-sky-500 shadow-md shadow-sky-600/30' : 'bg-white text-slate-900 border-slate-300 hover:bg-sky-600 hover:text-white' }}">
                هەموو کاتەکان (بێ بەروار)
            </a>
        </div>
    </div>

    <!-- Advanced Filter & Search Box -->
    <div class="bg-slate-100/80 border border-slate-300 p-5 rounded-2xl shadow-xl backdrop-blur"
         x-data="{
            ignoreDate: {{ !empty($ignoreDate) ? 'true' : 'false' }},
            dateFrom: '{{ $dateFrom ?? '' }}',
            dateTo: '{{ $dateTo ?? '' }}',
            searchWithoutDate() {
                this.ignoreDate = true;
                this.dateFrom = '';
                this.dateTo = '';
                this.$nextTick(() => this.$refs.filterForm.submit());
            },
            clearDates() {
                this.dateFrom = '';
                this.dateTo = '';
                this.ignoreDate = true;
            }
         }">
        <form x-ref="filterForm" action="{{ route('reports.accounting_66') }}" method="GET" class="space-y-4">
            
            <!-- Row 1: General Search, Status & Transaction Type -->
            <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                <!-- Search Term (Name, Plate, Barcode, Chassis) -->
                <div class="md:col-span-6">
                    <label class="block text-xs font-bold text-slate-700 mb-1 flex items-center gap-1.5">
                        <i class="fa-solid fa-magnifying-glass text-amber-600"></i>
                        <span>گەڕانی گشتی (ناو، ژمارەی تابلۆ، بارکۆد، شاسی):</span>
                    </label>
                    <div class="relative">
                        <input type="text" name="search" value="{{ $search }}" placeholder="ناوی هاووڵاتی، ژمارەی تابلۆ، یان بارکۆد..."
                               class="w-full bg-white text-sm text-slate-900 placeholder-slate-500 rounded-xl border border-slate-300 pr-9 pl-3 py-2.5 focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500">
                        <i class="fa-solid fa-search absolute right-3 top-3 text-slate-500 text-sm"></i>
                    </div>
                </div>

                <!-- Status Filter -->
                <div class="md:col-span-3">
                    <label class="block text-xs font-bold text-slate-700 mb-1 flex items-center gap-1.5">
                        <i class="fa-solid fa-circle-check text-emerald-600"></i>
                        <span>دۆخی پسولە:</span>
                    </label>
                    <select name="status" class="w-full bg-white text-sm text-slate-800 rounded-xl border border-slate-300 py-2.5 px-3 focus:outline-none focus:border-amber-500 font-semibold">
                        <option value="all" {{ $status === 'all' ? 'selected' : '' }}>هەموو پسولەکان (گشتی)</option>
                        <option value="paid" {{ $status === 'paid' ? 'selected' : '' }}>تەنها پارەدراوەکان</option>
                        <option value="cancelled" {{ $status === 'cancelled' ? 'selected' : '' }}>تەنها هەڵوەشاوەکان</option>
                    </select>
                </div>

                <!-- Transaction Type -->
                <div class="md:col-span-3">
                    <label class="block text-xs font-bold text-slate-700 mb-1 flex items-center gap-1.5">
                        <i class="fa-solid fa-folder-tree text-sky-600"></i>
                        <span>جۆری مامەڵە:</span>
                    </label>
                    <select name="transaction_type_id" class="w-full bg-white text-sm text-slate-800 rounded-xl border border-slate-300 py-2.5 px-3 focus:outline-none focus:border-amber-500 font-semibold">
                        <option value="">هەموو جۆرەکانی مامەڵە</option>
                        @foreach($transactionTypes as $tt)
                            <option value="{{ $tt->id }}" {{ $transactionTypeId == $tt->id ? 'selected' : '' }}>
                                {{ $tt->name_kurdish }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Row 2: Search by Single Number OR Between Two Numbers -->
            <div class="p-4 bg-white/60 border border-amber-500/30 rounded-xl space-y-3">
                <div class="flex items-center justify-between flex-wrap gap-2">
                    <span class="text-xs font-black text-amber-700 flex items-center gap-1.5">
                        <i class="fa-solid fa-arrow-down-1-9 text-amber-600"></i>
                        <span>گەڕان بە ژمارە (تەنها یەک ژمارە یان نێوان دوو ژمارە):</span>
                    </span>
                    <div class="flex items-center gap-3 flex-wrap text-xs">
                        <span class="text-slate-600 font-semibold">گەڕان بەپێی:</span>
                        <label class="inline-flex items-center gap-1 text-slate-800 cursor-pointer text-xs">
                            <input type="radio" name="number_type" value="auto" {{ ($numberType ?? 'auto') === 'auto' ? 'checked' : '' }} class="accent-amber-500">
                            <span>خۆکار (پسوولە یان زنجیرە)</span>
                        </label>
                        <label class="inline-flex items-center gap-1 text-slate-800 cursor-pointer text-xs">
                            <input type="radio" name="number_type" value="receipt" {{ ($numberType ?? '') === 'receipt' ? 'checked' : '' }} class="accent-amber-500">
                            <span>تەنها ژمارەی پسوولەی ٣٧-ئـ</span>
                        </label>
                        <label class="inline-flex items-center gap-1 text-slate-800 cursor-pointer text-xs">
                            <input type="radio" name="number_type" value="sequence" {{ ($numberType ?? '') === 'sequence' ? 'checked' : '' }} class="accent-amber-500">
                            <span>تەنها زنجیرەی مامەڵە (ID)</span>
                        </label>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
                    <!-- Single Exact Number -->
                    <div class="lg:col-span-3">
                        <label class="block text-[11px] font-bold text-emerald-700 mb-1">
                            <i class="fa-solid fa-hashtag ml-1"></i>تەنها یەک ژمارە (دیاریکراو):
                        </label>
                        <input type="text" name="single_number" value="{{ $singleNumber ?? '' }}" placeholder="نموونە: 85501" dir="ltr"
                               class="w-full bg-white text-sm text-emerald-700 font-mono text-center font-black rounded-xl border border-emerald-500/50 py-2 focus:outline-none focus:border-emerald-400 focus:ring-1 focus:ring-emerald-400">
                    </div>

                    <!-- From Number -->
                    <div class="lg:col-span-3">
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">لە ژمارەی (From Number):</label>
                        <input type="text" name="receipt_from" value="{{ request('receipt_from', request('num_from', $numFrom ?? '')) }}" placeholder="نموونە: 85501" dir="ltr"
                               class="w-full bg-white text-sm text-amber-700 font-mono text-center font-black rounded-xl border border-amber-500/50 py-2 focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400">
                    </div>

                    <!-- To Number -->
                    <div class="lg:col-span-3">
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">بۆ ژمارەی (To Number):</label>
                        <input type="text" name="receipt_to" value="{{ request('receipt_to', request('num_to', $numTo ?? '')) }}" placeholder="نموونە: 85550" dir="ltr"
                               class="w-full bg-white text-sm text-amber-700 font-mono text-center font-black rounded-xl border border-amber-500/50 py-2 focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400">
                    </div>

                    <!-- Quick Search Without Date Button -->
                    <div class="lg:col-span-3">
                        <button type="button" @click="searchWithoutDate()"
                                class="w-full py-2 px-3 rounded-xl bg-emerald-600/90 hover:bg-emerald-500 text-white font-bold text-xs shadow-md shadow-emerald-600/20 flex items-center justify-center gap-1.5 transition cursor-pointer">
                            <i class="fa-solid fa-bolt"></i>
                            <span>گەڕان تەنها بە ژمارە (بێ بەروار)</span>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between flex-wrap gap-2 pt-1">
                    <label class="inline-flex items-center gap-2 text-xs text-slate-800 cursor-pointer select-none">
                        <input type="checkbox" name="ignore_date" value="1" x-model="ignoreDate"
                               @change="if(ignoreDate){ dateFrom=''; dateTo=''; }"
                               class="w-4 h-4 rounded accent-emerald-500">
                        <span class="font-bold text-emerald-700">بێ بەروار (پشتگوێخستنی بەروار بۆ گەڕان لە هەموو کاتەکاندا)</span>
                    </label>
                    <span class="text-[11px] text-slate-600">
                        <i class="fa-solid fa-circle-info text-amber-600/80 ml-1"></i>
                        دەتوانیت تەنها یەک ژمارە یان نێوان دوو ژمارە بنووسیت؛ بۆ گەڕان لەگەڵ بەروار، بەروارەکان دیاری بکە.
                    </span>
                </div>
            </div>

            <!-- Row 3: Search Between Two Dates (گەڕان لە نێوان دوو بەروار) -->
            <div class="p-4 bg-white/60 border border-sky-500/30 rounded-xl space-y-3" :class="ignoreDate ? 'opacity-60' : ''">
                <div class="flex items-center justify-between flex-wrap gap-2">
                    <span class="text-xs font-black text-sky-700 flex items-center gap-1.5">
                        <i class="fa-solid fa-calendar-days text-sky-600"></i>
                        <span>گەڕان بە بەروار یان نێوان دوو بەروار (ئارەزوومەندانە):</span>
                    </span>
                    <div class="flex items-center gap-3 flex-wrap text-xs">
                        <span class="text-slate-600 font-semibold">پێوەر:</span>
                        <label class="inline-flex items-center gap-1 text-slate-800 cursor-pointer text-xs">
                            <input type="radio" name="date_type" value="any" {{ ($dateType ?? 'any') === 'any' ? 'checked' : '' }} class="accent-sky-500">
                            <span>هەر کامیان بێت (وەسڵ یان مامەڵە)</span>
                        </label>
                        <label class="inline-flex items-center gap-1 text-slate-800 cursor-pointer text-xs">
                            <input type="radio" name="date_type" value="paid_at" {{ ($dateType ?? '') === 'paid_at' ? 'checked' : '' }} class="accent-sky-500">
                            <span>تەنها بەرواری وەسڵ / پارەدان</span>
                        </label>
                        <label class="inline-flex items-center gap-1 text-slate-800 cursor-pointer text-xs">
                            <input type="radio" name="date_type" value="transaction_date" {{ ($dateType ?? '') === 'transaction_date' ? 'checked' : '' }} class="accent-sky-500">
                            <span>تەنها بەرواری تۆماری مامەڵە</span>
                        </label>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-12 gap-3 pt-1">
                    <div class="md:col-span-3">
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">لە بەرواری (From Date):</label>
                        <input type="date" name="date_from" x-model="dateFrom" @input="if(dateFrom) ignoreDate = false"
                               class="w-full bg-white text-sm text-sky-800 font-mono rounded-xl border border-sky-500/40 py-2 px-3 focus:outline-none focus:border-sky-400 focus:ring-1 focus:ring-sky-400">
                    </div>
                    <div class="md:col-span-3">
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">بۆ بەرواری (To Date):</label>
                        <input type="date" name="date_to" x-model="dateTo" @input="if(dateTo) ignoreDate = false"
                               class="w-full bg-white text-sm text-sky-800 font-mono rounded-xl border border-sky-500/40 py-2 px-3 focus:outline-none focus:border-sky-400 focus:ring-1 focus:ring-sky-400">
                    </div>
                    <div class="md:col-span-6 flex items-end gap-2 pt-2 md:pt-0 flex-wrap">
                        <button type="button" @click="clearDates()"
                                class="py-2.5 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-sky-800 font-bold text-xs border border-sky-500/30 transition flex items-center justify-center gap-1 cursor-pointer"
                                title="لابردنی بەروار">
                            <i class="fa-solid fa-calendar-xmark"></i> بێ بەروار
                        </button>
                        <button type="submit"
                                class="flex-1 py-2.5 px-4 rounded-xl bg-gradient-to-r from-amber-600 to-amber-700 hover:from-amber-500 hover:to-amber-600 text-white font-extrabold text-sm shadow-lg shadow-amber-600/30 flex items-center justify-center gap-2 transition hover:scale-102 active:scale-98 cursor-pointer">
                            <i class="fa-solid fa-filter"></i> گەڕان و فلتەرکردن
                        </button>
                        <a href="{{ route('reports.accounting_66') }}"
                           class="py-2.5 px-4 rounded-xl bg-slate-100 hover:bg-sky-600 text-slate-900 hover:text-white font-bold text-xs border border-slate-300 transition flex items-center justify-center"
                           title="پاقژکردنەوەی هەموو مەرجەکان">
                            <i class="fa-solid fa-rotate-left ml-1"></i> پاقژکردنەوە
                        </a>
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
