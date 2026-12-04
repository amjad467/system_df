@extends('layouts.app')

@section('content')
@php
    $dateFilter = $dateFilter ?? request('date_filter', 'all');
    $today = $today ?? date('Y-m-d');
    $availableYears = $availableYears ?? [2026, 2025, 2024, 2023];
@endphp
<div class="space-y-5" x-data="{ 
    tableViewMode: (window.innerWidth < 768 ? 'cards' : 'table'),
    dateFilter: '{{ $dateFilter ?? 'all' }}',
    showDrawer: false,
    previewTx: null,
    plateInfo: null,
    openPreview(data) {
        if (!data) return;
        this.previewTx = data;
        this.plateInfo = this.getPlateDetails(data.plate_number, data.plate_type);
        this.showDrawer = true;
    },
    getPlateDetails(plate, type) {
        let p = (plate || '').trim();
        let t = (type || '');
        let isTaxi = t.includes('کرێ') || t.includes('أجرة') || t.includes('تەکسی') || t.includes('نەفەر') || t.includes('پاس');
        let isCargo = t.includes('بار') || t.includes('حمل') || t.includes('بارهەڵگر');
        
        let colorClass = isTaxi ? 'bg-gradient-to-b from-red-600 via-rose-700 to-red-800 text-white border-red-900 shadow-md shadow-red-700/25' :
                         (isCargo ? 'bg-gradient-to-b from-amber-300 via-yellow-400 to-amber-500 text-slate-950 border-amber-600 shadow-md shadow-amber-500/20' :
                         'bg-gradient-to-b from-white via-slate-50 to-slate-200 text-slate-950 border-slate-400 shadow-md');
        
        let stripClass = isTaxi ? 'bg-red-950 text-white' : (isCargo ? 'bg-blue-800 text-white' : 'bg-blue-700 text-white');
        let textColor = isTaxi ? 'text-white' : 'text-slate-950';
        let subTextColor = isTaxi ? 'text-red-200' : (isCargo ? 'text-slate-800' : 'text-slate-600');
        let letterColor = isTaxi ? 'text-amber-300' : (isCargo ? 'text-rose-800' : 'text-rose-700');
        let typeLabel = isTaxi ? 'تەکسی / نەفەرات' : (isCargo ? 'بارهەڵگر' : 'تایبەت');

        let provinceCode = '';
        let provinceName = '';
        let letter = '';
        let number = p;
        
        let provinces = { '21': 'سلێمانی', '22': 'هەولێر', '23': 'هەڵەبجە', '24': 'دهۆک' };
        
        let m = p.match(/^(2[1-4])\s*([a-zA-Z\u0621-\u064A]?)\s*[-_\/]?\s*(\d+)$/);
        if (m) {
            provinceCode = m[1];
            letter = m[2].toUpperCase();
            number = m[3];
            provinceName = provinces[provinceCode] || '';
        } else {
            let m2 = p.match(/^([a-zA-Z\u0621-\u064A])\s*[-_\/]?\s*(\d+)$/);
            if (m2) {
                letter = m2[1].toUpperCase();
                number = m2[2];
            }
        }
        
        return { isTaxi, isCargo, colorClass, stripClass, textColor, subTextColor, letterColor, typeLabel, provinceCode, provinceName, letter, number, isNew: !!provinceCode };
    }
}" @keydown.escape.window="showDrawer = false">

    <!-- سەرپەڕە و کردارە سەرەکییەکان (Header & Actions) -->
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-3 bg-slate-900/80 border border-slate-800/80 p-3.5 sm:p-4 rounded-2xl shadow-lg backdrop-blur-md">
        <div class="flex items-center gap-3 shrink-0">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-sky-500 to-indigo-600 flex items-center justify-center text-white shadow-md shadow-sky-500/20 shrink-0">
                <i class="fa-solid fa-list-check text-lg"></i>
            </div>
            <div>
                <h2 class="text-lg sm:text-xl font-black text-white flex items-center gap-2">
                    بەڕێوەبردنی قۆناغەکانی مامەڵە
                </h2>
                <p class="text-[11px] sm:text-xs text-slate-400">بەدواداچوون، پەسەندکردن و بەڕێکردنی مامەڵەکان بەپێی قۆناغی کارکردن.</p>
            </div>
        </div>

        <!-- شوێنی نوێی سکانی بارکۆد (Barcode Scanner in Header Banner) -->
        <div class="w-full md:w-auto flex-1 max-w-md mx-auto md:mx-4">
            <form action="{{ route('transactions.scan') }}" method="POST" class="relative group">
                @csrf
                <div class="relative flex items-center bg-slate-950 rounded-2xl border-2 border-sky-500/60 hover:border-sky-400 focus-within:border-sky-300 focus-within:ring-4 focus-within:ring-sky-500/25 transition shadow-xl">
                    <div class="absolute right-3.5 text-sky-400 pointer-events-none">
                        <i class="fa-solid fa-barcode text-lg"></i>
                    </div>

                    <input type="text" 
                           name="barcode" 
                           id="globalDesktopBarcodeInput" 
                           placeholder="سکانی بارکۆد بکە... (F2)" 
                           class="w-full bg-transparent text-white placeholder-slate-400 text-xs sm:text-sm font-mono font-black pr-11 pl-24 py-2 sm:py-2.5 focus:outline-none text-right tracking-wider"
                           autocomplete="off"
                           autofocus
                           title="لێرە بارکۆد لێبدە یان بە ئامێری سکانەر لێیبدە (F2)">

                    <div class="absolute left-2 flex items-center gap-1.5">
                        <kbd class="hidden sm:inline-flex items-center px-1.5 py-0.5 text-[10px] font-mono font-bold text-slate-400 bg-slate-800 border border-slate-700 rounded-md" title="داگرتنی F2 بۆ فۆکەس">
                            F2
                        </kbd>
                        <button type="submit" 
                                class="px-3.5 py-1.5 bg-gradient-to-r from-sky-500 to-indigo-600 hover:from-sky-400 hover:to-indigo-500 text-white font-black text-xs rounded-xl shadow-md transition flex items-center gap-1 active:scale-95 cursor-pointer">
                            <i class="fa-solid fa-arrow-left text-[10px]"></i>
                            <span>گەڕان</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <div class="flex flex-wrap items-center gap-2 w-full md:w-auto justify-start md:justify-end shrink-0">
            <!-- نیشاندەری باری بەروار و گەڕان -->
            @if($dateFilter === 'number_between')
                <span class="px-2.5 py-1.5 rounded-xl text-xs font-bold bg-amber-500/10 text-amber-400 border border-amber-500/30 flex items-center gap-1.5 shadow-sm">
                    <i class="fa-solid fa-arrows-left-right text-xs"></i>
                    لە نێوان دوو ژمارە (بێ مەرجی بەروار)
                </span>
            @elseif($dateFilter === 'number_exact')
                <span class="px-2.5 py-1.5 rounded-xl text-xs font-bold bg-sky-500/10 text-sky-400 border border-sky-500/30 flex items-center gap-1.5 shadow-sm">
                    <i class="fa-solid fa-bullseye text-xs"></i>
                    یەکسان بە ژمارە (بێ مەرجی بەروار)
                </span>
            @elseif($dateFilter === 'today')
                <span class="px-2.5 py-1.5 rounded-xl text-xs font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 flex items-center gap-1.5 shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    مامەڵەکانی ئەمڕۆ ({{ $today }})
                </span>
            @elseif($dateFilter === 'yesterday')
                <span class="px-2.5 py-1.5 rounded-xl text-xs font-bold bg-sky-500/10 text-sky-400 border border-sky-500/30 flex items-center gap-1.5 shadow-sm">
                    <i class="fa-solid fa-clock-rotate-left text-xs"></i>
                    مامەڵەکانی دوێنێ
                </span>
            @elseif($dateFilter === 'this_week')
                <span class="px-2.5 py-1.5 rounded-xl text-xs font-bold bg-indigo-500/10 text-indigo-400 border border-indigo-500/30 flex items-center gap-1.5 shadow-sm">
                    <i class="fa-solid fa-calendar-week text-xs"></i>
                    ٧ ڕۆژی ڕابردوو
                </span>
            @elseif($dateFilter === 'all')
                <span class="px-2.5 py-1.5 rounded-xl text-xs font-bold bg-amber-500/10 text-amber-400 border border-amber-500/30 flex items-center gap-1.5 shadow-sm">
                    <i class="fa-solid fa-database text-xs"></i>
                    گشت ڕۆژەکان و ئەرشیف
                </span>
            @else
                <span class="px-2.5 py-1.5 rounded-xl text-xs font-bold bg-purple-500/10 text-purple-400 border border-purple-500/30 flex items-center gap-1.5 shadow-sm">
                    <i class="fa-solid fa-calendar-days text-xs"></i>
                    بەرواری دیاریکراو
                </span>
            @endif

            @if(auth()->check() && auth()->user()->isAdmin())
                <a href="{{ route('restore_records') }}" onclick="return confirm('ئایا دڵنیایت لە هاوردەکردن/گەڕاندنەوەی سەرجەم ٨٤ تۆمارە بنەڕەتییەکان و هەموو داتاکانی ئەکسێس؟');" 
                   class="px-2.5 py-1.5 bg-indigo-500/15 hover:bg-indigo-500/25 text-indigo-300 border border-indigo-500/30 font-bold text-xs rounded-xl shadow-sm transition flex items-center gap-1.5" 
                   title="گەڕاندنەوەی سەرجەم ٨٤ تۆمارە بنەڕەتییەکان">
                    <i class="fa-solid fa-rotate-left text-xs text-indigo-400"></i>
                    <span class="hidden xl:inline">گەڕاندنەوە</span>
                </a>
                <a href="{{ route('transactions.trash') }}" 
                   class="px-2.5 py-1.5 bg-rose-500/15 hover:bg-rose-500/25 text-rose-300 border border-rose-500/30 font-bold text-xs rounded-xl shadow-sm transition flex items-center gap-1.5"
                   title="مامەڵە سڕاوەکان">
                    <i class="fa-solid fa-trash-can text-xs text-rose-400"></i>
                    <span>سڕاوەکان</span>
                </a>
            @endif

            @if(auth()->check() && (auth()->user()->isAdmin() || auth()->user()->role === 'data_entry'))
                <a href="{{ route('transactions.create') }}" 
                   class="px-3.5 py-1.5 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-bold text-xs rounded-xl shadow-md shadow-emerald-600/20 transition flex items-center gap-1.5 active:scale-95">
                    <i class="fa-solid fa-plus-circle text-xs"></i>
                    <span>مامەڵەی نوێ</span>
                </a>
            @endif
        </div>
    </div>

    <!-- تابەکانی قۆناغەکان بە جوانترین شێواز و ژمارەی ڕاستەوخۆ (Stage Navigation Tabs) -->
    <div class="bg-slate-900/80 border border-slate-800 rounded-2xl p-2.5 shadow-lg backdrop-blur-sm">
        <div class="flex items-center gap-2 overflow-x-auto pb-1 sm:pb-0 scrollbar-thin">
            <!-- 1. All Stages -->
            @php
                $currentParams = request()->except(['stage', 'page']);
            @endphp
            <a href="{{ route('transactions.index', array_merge($currentParams, ['stage' => 'all'])) }}"
               class="px-3.5 py-2 rounded-xl text-xs font-black transition flex items-center gap-2 whitespace-nowrap {{ ($stage ?? 'all') === 'all' ? 'bg-sky-600 text-white shadow-md shadow-sky-600/30' : 'bg-slate-800/80 text-slate-300 hover:bg-slate-800 hover:text-white border border-slate-700/60' }}">
                <i class="fa-solid fa-layer-group text-sm"></i>
                <span>گشت قۆناغەکان</span>
                <span class="px-2 py-0.5 rounded-full text-[11px] font-mono {{ ($stage ?? 'all') === 'all' ? 'bg-white/20 text-white' : 'bg-slate-700 text-slate-300' }}">
                    {{ number_format($stageCounts['all'] ?? 0) }}
                </span>
            </a>

            <!-- 2. Inspection -->
            <a href="{{ route('transactions.index', array_merge($currentParams, ['stage' => 'inspection'])) }}"
               class="px-3.5 py-2 rounded-xl text-xs font-black transition flex items-center gap-2 whitespace-nowrap {{ ($stage ?? '') === 'inspection' ? 'bg-orange-600 text-white shadow-md shadow-orange-600/30 ring-2 ring-orange-500/40' : 'bg-slate-800/80 text-slate-300 hover:bg-slate-800 hover:text-white border border-slate-700/60' }}">
                <i class="fa-solid fa-clipboard-check text-orange-400"></i>
                <span>١. کەشف و تەخمین</span>
                <span class="px-2 py-0.5 rounded-full text-[11px] font-mono {{ ($stage ?? '') === 'inspection' ? 'bg-white/20 text-white' : 'bg-orange-500/20 text-orange-300 border border-orange-500/30' }}">
                    {{ number_format($stageCounts['inspection'] ?? 0) }}
                </span>
            </a>

            <!-- 3. Audit -->
            <a href="{{ route('transactions.index', array_merge($currentParams, ['stage' => 'audit'])) }}"
               class="px-3.5 py-2 rounded-xl text-xs font-black transition flex items-center gap-2 whitespace-nowrap {{ ($stage ?? '') === 'audit' ? 'bg-purple-600 text-white shadow-md shadow-purple-600/30 ring-2 ring-purple-500/40' : 'bg-slate-800/80 text-slate-300 hover:bg-slate-800 hover:text-white border border-slate-700/60' }}">
                <i class="fa-solid fa-stamp text-purple-400"></i>
                <span>٢. وردبینی</span>
                <span class="px-2 py-0.5 rounded-full text-[11px] font-mono {{ ($stage ?? '') === 'audit' ? 'bg-white/20 text-white' : 'bg-purple-500/20 text-purple-300 border border-purple-500/30' }}">
                    {{ number_format($stageCounts['audit'] ?? 0) }}
                </span>
            </a>

            <!-- 4. Payment / Cashier -->
            <a href="{{ route('transactions.index', array_merge($currentParams, ['stage' => 'payment'])) }}"
               class="px-3.5 py-2 rounded-xl text-xs font-black transition flex items-center gap-2 whitespace-nowrap {{ ($stage ?? '') === 'payment' ? 'bg-emerald-600 text-white shadow-md shadow-emerald-600/30 ring-2 ring-emerald-500/40' : 'bg-slate-800/80 text-slate-300 hover:bg-slate-800 hover:text-white border border-slate-700/60' }}">
                <i class="fa-solid fa-receipt text-emerald-400"></i>
                <span>٣. ژمێریاری (وەسڵی ۳۷/أ)</span>
                <span class="px-2 py-0.5 rounded-full text-[11px] font-mono {{ ($stage ?? '') === 'payment' ? 'bg-white/20 text-white' : 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30' }}">
                    {{ number_format($stageCounts['payment'] ?? 0) }}
                </span>
            </a>

            <!-- 5. Booklet Section -->
            <a href="{{ route('transactions.index', array_merge($currentParams, ['stage' => 'booklet'])) }}"
               class="px-3.5 py-2 rounded-xl text-xs font-black transition flex items-center gap-2 whitespace-nowrap {{ ($stage ?? '') === 'booklet' ? 'bg-blue-600 text-white shadow-md shadow-blue-600/30 ring-2 ring-blue-500/40' : 'bg-slate-800/80 text-slate-300 hover:bg-slate-800 hover:text-white border border-slate-700/60' }}">
                <i class="fa-solid fa-passport text-blue-400"></i>
                <span>٤. بەشی دەفتەر</span>
                <span class="px-2 py-0.5 rounded-full text-[11px] font-mono {{ ($stage ?? '') === 'booklet' ? 'bg-white/20 text-white' : 'bg-blue-500/20 text-blue-300 border border-blue-500/30' }}">
                    {{ number_format($stageCounts['booklet'] ?? 0) }}
                </span>
            </a>

            <!-- 6. Completed -->
            <a href="{{ route('transactions.index', array_merge($currentParams, ['stage' => 'completed'])) }}"
               class="px-3.5 py-2 rounded-xl text-xs font-black transition flex items-center gap-2 whitespace-nowrap {{ ($stage ?? '') === 'completed' ? 'bg-teal-600 text-white shadow-md shadow-teal-600/30 ring-2 ring-teal-500/40' : 'bg-slate-800/80 text-slate-300 hover:bg-slate-800 hover:text-white border border-slate-700/60' }}">
                <i class="fa-solid fa-circle-check text-teal-400"></i>
                <span>تەواوکراوەکان</span>
                <span class="px-2 py-0.5 rounded-full text-[11px] font-mono {{ ($stage ?? '') === 'completed' ? 'bg-white/20 text-white' : 'bg-teal-500/20 text-teal-300 border border-teal-500/30' }}">
                    {{ number_format($stageCounts['completed'] ?? 0) }}
                </span>
            </a>

            <!-- 7. Cancelled -->
            <a href="{{ route('transactions.index', array_merge($currentParams, ['stage' => 'cancelled'])) }}"
               class="px-3.5 py-2 rounded-xl text-xs font-black transition flex items-center gap-2 whitespace-nowrap {{ ($stage ?? '') === 'cancelled' ? 'bg-rose-700 text-white shadow-md shadow-rose-700/30 ring-2 ring-rose-500/40' : 'bg-slate-800/80 text-slate-300 hover:bg-slate-800 hover:text-white border border-slate-700/60' }}">
                <i class="fa-solid fa-ban text-rose-400"></i>
                <span>هەڵوەشاوەکان</span>
                <span class="px-2 py-0.5 rounded-full text-[11px] font-mono {{ ($stage ?? '') === 'cancelled' ? 'bg-white/20 text-white' : 'bg-rose-500/20 text-rose-300 border border-rose-500/30' }}">
                    {{ number_format($stageCounts['cancelled'] ?? 0) }}
                </span>
            </a>
        </div>
    </div>

    <!-- فۆڕمی سەرەوە: مەرجەکانی بەروار، ساڵ، جۆری مامەڵە، گەڕان و ژمارەی پەڕە -->
    <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-3.5 sm:p-4 shadow-xl space-y-3">
        <form action="{{ route('transactions.index') }}" method="GET" id="topFilterForm" class="space-y-3">
            <!-- پاراستنی باری قۆناغ لە فۆڕمدا -->
            <input type="hidden" name="stage" value="{{ $stage ?? 'all' }}">

            @php
                $isRestrictedTodayOnly = auth()->check() && !auth()->user()->isAdmin() && in_array(auth()->user()->role, ['data_entry', 'inspector', 'auditor']);
            @endphp
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-12 gap-2.5 items-center">
                @if($isRestrictedTodayOnly)
                    <div class="lg:col-span-5">
                        <div class="flex items-center justify-between bg-sky-500/10 border border-sky-500/30 rounded-xl px-3 py-2 text-xs font-bold text-sky-300">
                            <span class="flex items-center gap-2">
                                <i class="fa-solid fa-calendar-day text-sky-400"></i>
                                <span>تەنها تۆمارەکانی ئەمڕۆ ({{ $today }})</span>
                            </span>
                            <span class="text-[10px] text-slate-400">بێ گەڕانی کۆن</span>
                        </div>
                    </div>
                @else
                <!-- ١. درۆپ داونی مەرجی بەروار (Date Condition) -->
                <div class="lg:col-span-3">
                    <div class="relative flex items-center bg-slate-950 border border-slate-800 rounded-xl px-2.5 py-1.5 focus-within:border-sky-500 focus-within:ring-1 focus-within:ring-sky-500/40 transition">
                        <i class="fa-solid fa-calendar-days text-sky-400 text-xs ml-2 flex-shrink-0"></i>
                        <select name="date_filter" id="dateFilterSelect" x-model="dateFilter"
                                @change="if(['all', 'today', 'yesterday', 'this_month', 'last_month', 'this_year', 'last_year'].includes(dateFilter)) { $nextTick(() => document.getElementById('topFilterForm').submit()); }"
                                class="w-full bg-transparent text-slate-100 font-bold text-xs focus:outline-none cursor-pointer">
                            <optgroup label="📅 مەرجەکانی بەروار" class="bg-slate-900 text-sky-400 font-bold">
                                <option value="all" class="bg-slate-900 text-white">🌐 گشت کاتەکان (بێ مەرجی بەروار)</option>
                                <option value="today" class="bg-slate-900 text-white">📅 تەنها ئەمڕۆ ({{ $today }})</option>
                                <option value="yesterday" class="bg-slate-900 text-white">⏳ دوێنێ</option>
                                <option value="this_month" class="bg-slate-900 text-white">🗓️ ئەم مانگە</option>
                                <option value="last_month" class="bg-slate-900 text-white">🗓️ مانگی پێشوو</option>
                                <option value="this_year" class="bg-slate-900 text-white">📆 ئەمساڵ ({{ date('Y') }})</option>
                                <option value="last_year" class="bg-slate-900 text-white">📆 ساڵی پێشوو ({{ date('Y') - 1 }})</option>
                                <option value="exact" class="bg-slate-900 text-white">🎯 یەکسان بە بەروارێک</option>
                                <option value="custom" class="bg-slate-900 text-white">↔️ مەودای بەروار (لە ... تا ...)</option>
                            </optgroup>
                            <optgroup label="🔢 مەرجەکانی ژمارە (بێ مەرجی بەروار)" class="bg-slate-900 text-amber-400 font-bold">
                                <option value="number_exact" class="bg-slate-900 text-amber-300">🎯 یەکسان بە ژمارە (دەفتەر، وەسڵ، تابلۆ، زنجیرە)</option>
                                <option value="number_between" class="bg-slate-900 text-amber-300">↔️ لە نێوان دوو ژمارە (لە ... تا ...)</option>
                            </optgroup>
                        </select>
                    </div>
                </div>

                <!-- ٢. درۆپ داونی ساڵ (Year Filter) -->
                <div class="lg:col-span-2">
                    <div class="relative flex items-center bg-slate-950 border border-slate-800 rounded-xl px-2.5 py-1.5 focus-within:border-amber-500 focus-within:ring-1 focus-within:ring-amber-500/40 transition">
                        <i class="fa-solid fa-calendar text-amber-400 text-xs ml-2 flex-shrink-0"></i>
                        <select name="year" onchange="document.getElementById('topFilterForm').submit()"
                                class="w-full bg-transparent text-slate-100 font-bold text-xs focus:outline-none cursor-pointer">
                            <option value="" class="bg-slate-900 text-white">گشت ساڵەکان</option>
                            @foreach($availableYears as $yr)
                                <option value="{{ $yr }}" {{ request('year') == $yr ? 'selected' : '' }} class="bg-slate-900 text-white">
                                    ساڵی {{ $yr }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                @endif

                <!-- ٣. درۆپ داونی جۆری مامەڵە (Transaction Type) -->
                <div class="lg:col-span-2">
                    <div class="relative flex items-center bg-slate-950 border border-slate-800 rounded-xl px-2.5 py-1.5 focus-within:border-emerald-500 focus-within:ring-1 focus-within:ring-emerald-500/40 transition">
                        <i class="fa-solid fa-tag text-emerald-400 text-xs ml-2 flex-shrink-0"></i>
                        <select name="transaction_type_id" onchange="document.getElementById('topFilterForm').submit()"
                                class="w-full bg-transparent text-slate-100 font-bold text-xs focus:outline-none cursor-pointer">
                            <option value="" class="bg-slate-900 text-white">گشت جۆرەکان</option>
                            @foreach($transactionTypes as $tt)
                                <option value="{{ $tt->id }}" {{ request('transaction_type_id') == $tt->id ? 'selected' : '' }} class="bg-slate-900 text-white">
                                    {{ $tt->name_kurdish }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- ٤. گەڕانی دەقی خێرا (Search Input) -->
                <div class="lg:col-span-3 relative">
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="گەڕان بەپێی بارکۆد، شۆفێر، تابلۆ، دەفتەر..."
                           class="w-full bg-slate-950 border border-slate-800 rounded-xl pr-9 pl-8 py-2 text-xs font-medium text-slate-100 placeholder-slate-500 focus:border-sky-500 focus:ring-1 focus:ring-sky-500 focus:outline-none transition">
                    <button type="submit" class="absolute right-3 top-2.5 text-slate-400 hover:text-sky-400">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                    @if(request('search'))
                        <a href="{{ route('transactions.index', array_filter(['stage' => $stage ?? 'all', 'date_filter' => request('date_filter'), 'year' => request('year'), 'transaction_type_id' => request('transaction_type_id')])) }}" 
                           class="absolute left-3 top-2.5 text-slate-500 hover:text-rose-400 text-xs" title="سڕینەوەی گەڕان">
                            <i class="fa-solid fa-xmark"></i>
                        </a>
                    @endif
                </div>

                <!-- ٥. پەڕە و ژمارەی پیشاندان -->
                <div class="lg:col-span-2 flex items-center justify-end gap-2">
                    <div class="flex items-center gap-1.5 bg-slate-950 px-2.5 py-1.5 rounded-xl border border-slate-800 text-xs w-full justify-between">
                        <label for="per_page_select" class="text-slate-400 whitespace-nowrap text-[11px] font-bold">پیشاندان:</label>
                        <select id="per_page_select" name="per_page" onchange="document.getElementById('topFilterForm').submit()" 
                                class="bg-transparent text-sky-400 font-mono font-black focus:outline-none cursor-pointer">
                            <option value="15" {{ ($perPage ?? 15) == 15 ? 'selected' : '' }} class="bg-slate-900 text-white">١٥ دانە</option>
                            <option value="30" {{ ($perPage ?? 15) == 30 ? 'selected' : '' }} class="bg-slate-900 text-white">٣٠ دانە</option>
                            <option value="50" {{ ($perPage ?? 15) == 50 ? 'selected' : '' }} class="bg-slate-900 text-white">٥٠ دانە</option>
                            <option value="100" {{ ($perPage ?? 15) == 100 ? 'selected' : '' }} class="bg-slate-900 text-white">١٠٠ دانە</option>
                        </select>
                    </div>

                    @if($transactions->hasPages())
                        <div class="flex items-center gap-1 flex-shrink-0">
                            @if($transactions->onFirstPage())
                                <span class="px-2 py-1.5 bg-slate-950 text-slate-600 rounded-lg text-xs cursor-not-allowed border border-slate-800">
                                    <i class="fa-solid fa-chevron-right"></i>
                                </span>
                            @else
                                <a href="{{ $transactions->previousPageUrl() }}" class="px-2 py-1.5 bg-slate-800 text-sky-400 hover:bg-slate-700 rounded-lg text-xs border border-slate-700 transition" title="پەڕەی پێشوو">
                                    <i class="fa-solid fa-chevron-right"></i>
                                </a>
                            @endif

                            <span class="px-2 py-1 text-slate-300 font-mono text-xs font-bold bg-slate-950 border border-slate-800 rounded-lg whitespace-nowrap">
                                {{ $transactions->currentPage() }}/{{ $transactions->lastPage() }}
                            </span>

                            @if($transactions->hasMorePages())
                                <a href="{{ $transactions->nextPageUrl() }}" class="px-2 py-1.5 bg-slate-800 text-sky-400 hover:bg-slate-700 rounded-lg text-xs border border-slate-700 transition" title="پەڕەی دواتر">
                                    <i class="fa-solid fa-chevron-left"></i>
                                </a>
                            @else
                                <span class="px-2 py-1.5 bg-slate-950 text-slate-600 rounded-lg text-xs cursor-not-allowed border border-slate-800">
                                    <i class="fa-solid fa-chevron-left"></i>
                                </span>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            <!-- بەشی تایبەت بۆ بەرواری دیاریکراو یان مەودای بەروار یان مەرجەکانی ژمارە -->
            <div x-show="dateFilter === 'exact' || dateFilter === 'custom' || dateFilter === 'number_exact' || dateFilter === 'number_between'" x-cloak x-transition
                 class="pt-3 border-t border-slate-800/80 flex flex-wrap items-center justify-between gap-3 bg-slate-950/70 p-3 rounded-xl border border-slate-800">
                
                <!-- ١. بەرواری یەکسان بە (Exact Date) -->
                <div x-show="dateFilter === 'exact'" class="flex items-center gap-2 flex-wrap">
                    <span class="text-xs text-sky-400 font-bold flex items-center gap-1.5">
                        <i class="fa-solid fa-calendar-check"></i>
                        بەرواری دیاریکراو (یەکسان بە):
                    </span>
                    <input type="date" name="exact_date" value="{{ request('exact_date', $today) }}"
                           onchange="document.getElementById('topFilterForm').submit()"
                           class="bg-slate-900 border border-slate-700 rounded-lg px-3 py-1.5 text-xs text-white font-mono focus:border-sky-500 focus:outline-none">
                </div>

                <!-- ٢. مەودای بەروار (Custom Range) -->
                <div x-show="dateFilter === 'custom'" class="flex items-center gap-3 flex-wrap">
                    <div class="flex items-center gap-1.5">
                        <span class="text-xs text-slate-400 font-bold">لە بەرواری:</span>
                        <input type="date" name="from_date" value="{{ request('from_date') }}"
                               class="bg-slate-900 border border-slate-700 rounded-lg px-2.5 py-1.5 text-xs text-white font-mono focus:border-sky-500 focus:outline-none">
                    </div>
                    <div class="flex items-center gap-1.5">
                        <span class="text-xs text-slate-400 font-bold">تا بەرواری:</span>
                        <input type="date" name="to_date" value="{{ request('to_date') }}"
                               class="bg-slate-900 border border-slate-700 rounded-lg px-2.5 py-1.5 text-xs text-white font-mono focus:border-sky-500 focus:outline-none">
                    </div>
                </div>

                <!-- ٣. یەکسان بە ژمارە (بێ مەرجی بەروار) -->
                <div x-show="dateFilter === 'number_exact'" class="flex items-center gap-2.5 flex-wrap">
                    <span class="text-xs text-amber-400 font-bold flex items-center gap-1.5">
                        <i class="fa-solid fa-bullseye"></i>
                        یەکسان بە ژمارە:
                    </span>
                    <select name="number_field" class="bg-slate-900 border border-slate-700 rounded-lg px-2.5 py-1.5 text-xs text-slate-200 focus:border-amber-500 focus:outline-none cursor-pointer">
                        <option value="booklet_number" {{ request('number_field') == 'booklet_number' ? 'selected' : '' }}>📘 ژمارەی دەفتەر</option>
                        <option value="receipt_37a_number" {{ request('number_field') == 'receipt_37a_number' ? 'selected' : '' }}>🧾 ژمارەی وەسڵی ۳۷/أ</option>
                        <option value="plate_number" {{ request('number_field') == 'plate_number' ? 'selected' : '' }}>🚗 ژمارەی تابلۆ</option>
                        <option value="id" {{ request('number_field') == 'id' ? 'selected' : '' }}>🔢 زنجیرەی مامەڵە (ID)</option>
                        <option value="barcode" {{ request('number_field') == 'barcode' ? 'selected' : '' }}>🏷️ ژمارەی بارکۆد</option>
                        <option value="all" {{ request('number_field', 'all') == 'all' ? 'selected' : '' }}>🌐 لە هەموو ژمارەکان بگەڕێ</option>
                    </select>
                    <input type="text" name="number_exact_val" value="{{ request('number_exact_val') }}"
                           placeholder="ژمارەکە لێرە بنووسە..."
                           class="bg-slate-900 border border-slate-700 rounded-lg px-3 py-1.5 text-xs text-white font-mono font-bold focus:border-amber-500 focus:outline-none w-44">
                    <span class="text-[10px] text-amber-400 font-medium bg-amber-500/10 border border-amber-500/30 px-2.5 py-1 rounded-lg">
                        ⚡ بێ حسابکردن بۆ بەروار (گشت ساڵەکان دەپشکنێت)
                    </span>
                </div>

                <!-- ٤. لە نێوان دوو ژمارە (بێ مەرجی بەروار) -->
                <div x-show="dateFilter === 'number_between'" class="flex items-center gap-2.5 flex-wrap">
                    <span class="text-xs text-amber-400 font-bold flex items-center gap-1.5">
                        <i class="fa-solid fa-arrows-left-right"></i>
                        لە نێوان دوو ژمارە:
                    </span>
                    <select name="number_field" class="bg-slate-900 border border-slate-700 rounded-lg px-2.5 py-1.5 text-xs text-slate-200 focus:border-amber-500 focus:outline-none cursor-pointer">
                        <option value="booklet_number" {{ request('number_field') == 'booklet_number' ? 'selected' : '' }}>📘 ژمارەی دەفتەر</option>
                        <option value="receipt_37a_number" {{ request('number_field') == 'receipt_37a_number' ? 'selected' : '' }}>🧾 ژمارەی وەسڵی ۳۷/أ</option>
                        <option value="id" {{ request('number_field') == 'id' ? 'selected' : '' }}>🔢 زنجیرەی مامەڵە (ID)</option>
                        <option value="all" {{ request('number_field', 'all') == 'all' ? 'selected' : '' }}>🌐 دەفتەر یان وەسڵ یان زنجیرە</option>
                    </select>
                    <div class="flex items-center gap-1.5">
                        <span class="text-xs text-slate-400 font-bold">لە:</span>
                        <input type="text" name="number_from" value="{{ request('number_from') }}"
                               placeholder="مثلاً: 32550"
                               class="bg-slate-900 border border-slate-700 rounded-lg px-2.5 py-1.5 text-xs text-white font-mono font-bold focus:border-amber-500 focus:outline-none w-28">
                    </div>
                    <div class="flex items-center gap-1.5">
                        <span class="text-xs text-slate-400 font-bold">تا:</span>
                        <input type="text" name="number_to" value="{{ request('number_to') }}"
                               placeholder="مثلاً: 32590"
                               class="bg-slate-900 border border-slate-700 rounded-lg px-2.5 py-1.5 text-xs text-white font-mono font-bold focus:border-amber-500 focus:outline-none w-28">
                    </div>
                    <span class="text-[10px] text-amber-400 font-medium bg-amber-500/10 border border-amber-500/30 px-2.5 py-1 rounded-lg">
                        ⚡ بێ حسابکردن بۆ بەروار (گشت ساڵەکان دەپشکنێت)
                    </span>
                </div>

                <div class="flex items-center gap-2 mr-auto">
                    <button type="submit" class="px-4 py-1.5 bg-sky-600 hover:bg-sky-500 text-white font-bold text-xs rounded-lg shadow transition flex items-center gap-1.5 active:scale-95">
                        <i class="fa-solid fa-filter"></i>
                        <span>جێبەجێکردن</span>
                    </button>
                    <a href="{{ route('transactions.index', ['stage' => $stage ?? 'all', 'date_filter' => 'all']) }}" 
                       class="px-3 py-1.5 bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white rounded-lg text-xs transition flex items-center gap-1.5" title="پاککردنەوە بۆ هەمووی">
                        <i class="fa-solid fa-rotate-left"></i>
                        <span>پاککردنەوە</span>
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- خشتەی ڕێکخراو و پاکی مامەڵەکان (Clean, Professional & Uncluttered Table) -->
    <div class="bg-white dark:bg-slate-900/90 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-xl overflow-hidden">
        <!-- زانیاری پەڕە و ژمارە لە سەرەوەی خشتە بە دوگمەی گۆڕینی دیمەن (کارت / خشتە) -->
        <div class="px-4 py-2.5 bg-slate-50 dark:bg-slate-950/60 border-b border-slate-200 dark:border-slate-800 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-600 dark:text-slate-400">
            <div class="flex items-center gap-2 flex-wrap">
                <i class="fa-solid fa-table-list text-sky-600 dark:text-sky-400"></i>
                <span>پیشاندانی 
                    <strong class="font-mono text-slate-900 dark:text-white">{{ $transactions->firstItem() ?? 0 }}</strong> تا 
                    <strong class="font-mono text-slate-900 dark:text-white">{{ $transactions->lastItem() ?? 0 }}</strong> 
                    لە کۆی <strong class="font-mono text-emerald-600 dark:text-emerald-400">{{ number_format($transactions->total()) }}</strong> مامەڵە
                </span>
                
                <!-- Active Date Filter Badge -->
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold border flex items-center gap-1.5 {{ $dateFilter === 'today' ? 'bg-sky-500/10 text-sky-700 dark:text-sky-300 border-sky-500/30' : ($dateFilter === 'all' ? 'bg-emerald-500/10 text-emerald-700 dark:text-emerald-300 border-emerald-500/30' : 'bg-indigo-500/10 text-indigo-700 dark:text-indigo-300 border-indigo-500/30') }}">
                    <i class="fa-solid fa-clock"></i>
                    @if($dateFilter === 'today')
                        تەنها ئەمڕۆ ({{ $today }})
                    @elseif($dateFilter === 'yesterday')
                        دوێنێ ({{ now()->subDay()->format('Y-m-d') }})
                    @elseif($dateFilter === 'this_month')
                        ئەم مانگە ({{ now()->format('Y-m') }})
                    @elseif($dateFilter === 'last_month')
                        مانگی پێشوو ({{ now()->subMonthNoOverflow()->format('Y-m') }})
                    @elseif($dateFilter === 'this_year')
                        ئەمساڵ ({{ date('Y') }})
                    @elseif($dateFilter === 'last_year')
                        ساڵی پێشوو ({{ date('Y') - 1 }})
                    @elseif($dateFilter === 'exact')
                        بەرواری دیاریکراو ({{ request('exact_date', $today) }})
                    @elseif($dateFilter === 'custom')
                        دەستنیشانکراو ({{ request('from_date', '...') }} تا {{ request('to_date', '...') }})
                    @else
                        🌐 گشت کاتەکان (بێ مەرجی بەروار)
                    @endif
                </span>

                @if(request('year') && request('year') !== 'all')
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold border bg-amber-500/10 text-amber-700 dark:text-amber-300 border-amber-500/30 flex items-center gap-1">
                        <i class="fa-solid fa-calendar"></i>
                        ساڵی {{ request('year') }}
                    </span>
                @endif

                @if(request('transaction_type_id') && request('transaction_type_id') !== 'all')
                    @php
                        $selectedType = $transactionTypes->firstWhere('id', request('transaction_type_id'));
                    @endphp
                    @if($selectedType)
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold border bg-emerald-500/10 text-emerald-700 dark:text-emerald-300 border-emerald-500/30 flex items-center gap-1">
                            <i class="fa-solid fa-tag"></i>
                            {{ $selectedType->name_kurdish }}
                        </span>
                    @endif
                @endif

                @if($dateFilter !== 'all' || request('year') || request('transaction_type_id') || request('search'))
                    <a href="{{ route('transactions.index', ['stage' => $stage ?? 'all', 'date_filter' => 'all']) }}" 
                       class="text-[11px] text-rose-600 dark:text-rose-400 hover:text-rose-500 underline font-bold flex items-center gap-1">
                        <i class="fa-solid fa-xmark"></i>
                        <span>سڕینەوەی هەموو فلتەرەکان</span>
                    </a>
                @endif
            </div>

            <!-- View Switcher (Cards / Table) & Stage Indicator -->
            <div class="flex items-center gap-2 flex-wrap">
                <div class="flex items-center bg-slate-200/80 dark:bg-slate-900 border border-slate-300 dark:border-slate-800 rounded-xl p-1 gap-1">
                    <button type="button" @click="tableViewMode = 'cards'" :class="tableViewMode === 'cards' ? 'bg-sky-600 text-white shadow' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'" class="px-2.5 py-1 rounded-lg text-xs font-bold transition flex items-center gap-1">
                        <i class="fa-solid fa-grip"></i>
                        <span>کارت</span>
                    </button>
                    <button type="button" @click="tableViewMode = 'table'" :class="tableViewMode === 'table' ? 'bg-sky-600 text-white shadow' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'" class="px-2.5 py-1 rounded-lg text-xs font-bold transition flex items-center gap-1">
                        <i class="fa-solid fa-table-list"></i>
                        <span>خشتە</span>
                    </button>
                </div>

                <div class="text-[11px] text-slate-500 hidden sm:block">
                    قۆناغ: <span class="text-sky-700 dark:text-sky-300 font-bold">
                        @if(($stage ?? 'all') === 'inspection') ١. کەشف و تەخمین
                        @elseif(($stage ?? '') === 'audit') ٢. وردبینی
                        @elseif(($stage ?? '') === 'payment') ٣. ژمێریاری
                        @elseif(($stage ?? '') === 'booklet') ٤. بەشی دەفتەر
                        @elseif(($stage ?? '') === 'completed') تەواوکراوەکان
                        @elseif(($stage ?? '') === 'cancelled') هەڵوەشاوەکان
                        @else گشت قۆناغەکان
                        @endif
                    </span>
                </div>
            </div>
        </div>

        <!-- نیشاندانی کارتی مۆبایل و تابلێت (Responsive Cards View) -->
        <div x-show="tableViewMode === 'cards'" class="p-3 sm:p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
            @forelse($transactions as $index => $tx)
                @php
                    $txPayload = [
                        'id' => $tx->id,
                        'barcode' => $tx->barcode,
                        'visitor_name' => $tx->visitor_name,
                        'visitor_name_eng' => $tx->visitor_name_eng,
                        'phone_number' => $tx->phone_number,
                        'second_driver_name' => $tx->second_driver_name,
                        'plate_number' => $tx->plate_number,
                        'plate_type' => $tx->plateType->name_kurdish ?? 'تایبەت',
                        'car_make' => $tx->carMake->name_kurdish ?? '',
                        'car_color' => $tx->carColor->name_kurdish ?? '',
                        'model_year' => $tx->model_year,
                        'chassis_number' => $tx->chassis_number,
                        'transaction_type' => $tx->transactionType->name_kurdish ?? '',
                        'total_pay' => number_format($tx->total_pay),
                        'receipt_37a' => $tx->receipt_37a_number,
                        'booklet_number' => $tx->booklet_number,
                        'boxfile' => $tx->NO_boxfile,
                        'boxfile_puchal' => $tx->NO_boxfile_puchal,
                        'stage_name' => $tx->getCurrentStageName(),
                        'is_cancelled' => $tx->isAdminCancelled(),
                        'is_inspected' => (bool)$tx->is_inspected,
                        'is_audited' => (bool)$tx->is_audited,
                        'is_paid' => (bool)$tx->is_paid,
                        'is_booklet_completed' => (bool)$tx->is_booklet_completed,
                        'is_submitted' => (bool)$tx->is_submitted,
                        'is_returned' => (bool)$tx->is_returned,
                        'return_reason' => $tx->return_reason,
                        'user_input' => $tx->user_input,
                        'is_booklet_lost' => (bool)$tx->is_booklet_lost,
                        'lost_letter_number' => $tx->lost_letter_number,
                        'lost_letter_date' => $tx->lost_letter_date ? $tx->lost_letter_date->format('Y-m-d') : null,
                        'lost_directorate_name' => $tx->lost_directorate_name,
                        'has_guarantor' => (bool)$tx->has_guarantor,
                        'citizen_country' => $tx->citizen_country,
                        'guarantor_name' => $tx->guarantor_name,
                        'guarantor_phone' => $tx->guarantor_phone,
                        'guarantor_passport_number' => $tx->guarantor_passport_number,
                        'guarantor_address' => $tx->guarantor_address,
                        'date' => $tx->transaction_date ? $tx->transaction_date->format('Y-m-d') : ($tx->created_at ? $tx->created_at->format('Y-m-d') : ''),
                        'show_url' => route('transactions.show', $tx->id),
                    ];
                    $txJson = json_encode($txPayload, JSON_INVALID_UTF8_SUBSTITUTE | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?: '{}';
                @endphp
                <div class="bg-white dark:bg-slate-950/70 border border-slate-200 dark:border-slate-800 hover:border-slate-300 dark:hover:border-slate-700 rounded-2xl p-4 space-y-3 transition shadow-md dark:shadow-lg flex flex-col justify-between">
                    <div class="space-y-3">
                        <!-- Top Row: Barcode + Date + Stage Pill -->
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-1.5">
                                <button type="button" @click="openPreview({!! $txJson !!})" 
                                        class="font-mono text-xs font-black text-sky-700 dark:text-sky-400 bg-sky-100 dark:bg-sky-950/80 px-2.5 py-1 rounded-xl border border-sky-300 dark:border-sky-800/60 shadow-sm">
                                    {{ $tx->barcode }}
                                </button>
                                <span class="text-[10px] text-slate-600 dark:text-slate-400 font-mono font-semibold">
                                    {{ $tx->transaction_date ? $tx->transaction_date->format('Y-m-d') : ($tx->created_at ? $tx->created_at->format('Y-m-d') : '-') }}
                                </span>
                            </div>
                            <div>
                                @if($tx->isAdminCancelled())
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-rose-500/20 text-rose-600 dark:text-rose-300 border border-rose-500/40">هەڵوەشاوە</span>
                                @elseif($tx->is_booklet_completed)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-emerald-500/20 text-emerald-700 dark:text-emerald-300 border border-emerald-500/40">تەواوکراوە</span>
                                @elseif($tx->is_paid)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-blue-500/20 text-blue-700 dark:text-blue-300 border border-blue-500/40">دەفتەر</span>
                                @elseif($tx->is_audited)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-amber-500/20 text-amber-700 dark:text-amber-300 border border-amber-500/40">وەسڵ و پارە</span>
                                @elseif($tx->is_inspected)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-purple-500/20 text-purple-700 dark:text-purple-300 border border-purple-500/40">وردبینی</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-orange-500/20 text-orange-700 dark:text-orange-300 border border-orange-500/40">کەشف و تەخمین</span>
                                @endif
                                @if($tx->is_booklet_lost || !empty($tx->lost_letter_number))
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-amber-500/20 text-amber-700 dark:text-amber-300 border border-amber-500/40 inline-flex items-center gap-1">
                                        <i class="fa-solid fa-triangle-exclamation text-[9px]"></i> دەفتەری ونبوو
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Citizen Name & Phone -->
                        <div class="flex items-center justify-between gap-2 border-t border-slate-200 dark:border-slate-800/80 pt-2">
                            <div class="min-w-0">
                                <button type="button" @click="openPreview({!! $txJson !!})" class="text-xs font-black text-slate-950 dark:text-white hover:text-sky-600 dark:hover:text-sky-400 transition text-right block truncate cursor-pointer">
                                    {{ $tx->visitor_name }}
                                </button>
                                @if($tx->second_driver_name)
                                    <span class="text-[10px] text-slate-600 dark:text-slate-400 block truncate font-medium">شۆفێری ٢: {{ $tx->second_driver_name }}</span>
                                @endif
                            </div>
                            @if($tx->phone_number)
                                <a href="tel:{{ $tx->phone_number }}" class="px-2.5 py-1 bg-emerald-500/10 hover:bg-emerald-500/20 text-emerald-700 dark:text-emerald-400 border border-emerald-500/30 rounded-xl text-[11px] font-mono font-black flex items-center gap-1 shrink-0" dir="ltr" title="پەیوەندیکردن">
                                    <i class="fa-solid fa-phone text-[9px]"></i>
                                    <span>{{ $tx->phone_number }}</span>
                                </a>
                            @endif
                        </div>

                        <!-- Vehicle Plate Graphic & Model -->
                        <div class="flex items-center justify-between gap-2 bg-slate-50 dark:bg-slate-900/90 p-2.5 rounded-xl border border-slate-200 dark:border-slate-800/80">
                            <div>
                                <x-vehicle-plate :plate="$tx->plate_number" :type="$tx->plateType" size="sm" />
                            </div>
                            <div class="text-left min-w-0">
                                <span class="text-xs font-black text-slate-900 dark:text-slate-200 block truncate">{{ $tx->carMake->name_kurdish ?? 'ئۆتۆمبێل' }}</span>
                                <span class="text-[10px] font-mono text-slate-600 dark:text-slate-400 block truncate font-semibold">{{ $tx->model_year ?? '-' }} | {{ $tx->carColor->name_kurdish ?? '' }}</span>
                            </div>
                        </div>

                        <!-- Meta Info Grid -->
                        <div class="grid grid-cols-2 gap-2 text-[11px] pt-1 border-t border-slate-200 dark:border-slate-800/60">
                            <div>
                                <span class="text-slate-500 dark:text-slate-400 block text-[10px]">جۆری مامەڵە:</span>
                                <span class="font-bold text-slate-900 dark:text-slate-300 truncate block">{{ $tx->transactionType->name_kurdish ?? '-' }}</span>
                            </div>
                            <div>
                                <span class="text-slate-500 dark:text-slate-400 block text-[10px]">بڕی پارە:</span>
                                <span class="font-mono font-black text-slate-900 dark:text-emerald-400">{{ number_format($tx->total_pay) }} د.ع</span>
                            </div>
                            <div>
                                <span class="text-slate-500 dark:text-slate-400 block text-[10px]">ژمارەی دەفتەر:</span>
                                <span class="font-mono font-bold text-amber-600 dark:text-amber-400">{{ $tx->booklet_number ?? '-' }}</span>
                            </div>
                            <div>
                                <span class="text-slate-500 dark:text-slate-400 block text-[10px]">ژمارەی بۆکس:</span>
                                <span class="font-mono font-bold text-sky-700 dark:text-sky-400">{{ $tx->NO_boxfile ?? ($tx->NO_boxfile_puchal ?? '-') }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Touch Buttons -->
                    <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-200 dark:border-slate-800">
                        <button type="button" @click="openPreview({!! $txJson !!})" 
                                class="py-2 px-3 bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-sky-700 dark:text-sky-400 rounded-xl text-xs font-bold border border-slate-300 dark:border-slate-700 flex items-center justify-center gap-1.5 transition">
                            <i class="fa-solid fa-eye text-xs"></i>
                            <span>پێشبینی</span>
                        </button>
                        <a href="{{ route('transactions.show', $tx->id) }}" 
                           class="py-2 px-3 bg-sky-600 hover:bg-sky-500 text-white rounded-xl text-xs font-black shadow-md shadow-sky-600/30 flex items-center justify-center gap-1.5 transition">
                            <span>بینین / قۆناغ</span>
                            <i class="fa-solid fa-arrow-left text-[10px]"></i>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-10 text-center text-slate-400 text-xs">
                    هیچ مامەڵەیەک نەدۆزرایەوە.
                </div>
            @endforelse
        </div>

        <!-- نیشاندانی خشتەی تەقلیدی بۆ دێسکتۆپ و تابلێت (Table View) -->
        <div x-show="tableViewMode === 'table'" class="overflow-x-auto w-full touch-scroll">
            <table class="w-full text-right text-xs text-slate-800 dark:text-slate-300 border-collapse min-w-[950px]">
                <thead class="bg-slate-100 dark:bg-slate-950 text-slate-700 dark:text-slate-400 text-[11px] font-black uppercase tracking-wider border-b border-slate-200 dark:border-slate-800">
                    <tr>
                        <th class="py-2.5 px-3.5 text-center w-12">#</th>
                        <th class="py-2.5 px-3.5">بارکۆد & بەروار</th>
                        <th class="py-2.5 px-3.5">هاووڵاتی</th>
                        <th class="py-2.5 px-3.5">ئۆتۆمبێل & تابلۆ</th>
                        <th class="py-2.5 px-3.5">جۆری مامەڵە</th>
                        <th class="py-2.5 px-3.5">دەفتەر & بۆکس</th>
                        <th class="py-2.5 px-3.5">وەسڵ & بڕی پارە</th>
                        <th class="py-2.5 px-3.5 text-center">قۆناغ</th>
                        <th class="py-2.5 px-3.5 text-center w-28">کردار</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-800/60 font-medium bg-white dark:bg-slate-900/40">
                    @forelse($transactions as $index => $tx)
                        @php
                            $txPayload = [
                                'id' => $tx->id,
                                'barcode' => $tx->barcode,
                                'visitor_name' => $tx->visitor_name,
                                'visitor_name_eng' => $tx->visitor_name_eng,
                                'phone_number' => $tx->phone_number,
                                'second_driver_name' => $tx->second_driver_name,
                                'plate_number' => $tx->plate_number,
                                'plate_type' => $tx->plateType->name_kurdish ?? 'تایبەت',
                                'car_make' => $tx->carMake->name_kurdish ?? '',
                                'car_color' => $tx->carColor->name_kurdish ?? '',
                                'model_year' => $tx->model_year,
                                'chassis_number' => $tx->chassis_number,
                                'transaction_type' => $tx->transactionType->name_kurdish ?? '',
                                'total_pay' => number_format($tx->total_pay),
                                'receipt_37a' => $tx->receipt_37a_number,
                                'booklet_number' => $tx->booklet_number,
                                'boxfile' => $tx->NO_boxfile,
                                'boxfile_puchal' => $tx->NO_boxfile_puchal,
                                'stage_name' => $tx->getCurrentStageName(),
                                'is_cancelled' => $tx->isAdminCancelled(),
                                'is_inspected' => (bool)$tx->is_inspected,
                                'is_audited' => (bool)$tx->is_audited,
                                'is_paid' => (bool)$tx->is_paid,
                                'is_booklet_completed' => (bool)$tx->is_booklet_completed,
                                'is_submitted' => (bool)$tx->is_submitted,
                                'is_returned' => (bool)$tx->is_returned,
                                'return_reason' => $tx->return_reason,
                                'user_input' => $tx->user_input,
                                'is_booklet_lost' => (bool)$tx->is_booklet_lost,
                                'lost_letter_number' => $tx->lost_letter_number,
                                'lost_letter_date' => $tx->lost_letter_date ? $tx->lost_letter_date->format('Y-m-d') : null,
                                'lost_directorate_name' => $tx->lost_directorate_name,
                                'has_guarantor' => (bool)$tx->has_guarantor,
                                'citizen_country' => $tx->citizen_country,
                                'guarantor_name' => $tx->guarantor_name,
                                'guarantor_phone' => $tx->guarantor_phone,
                                'guarantor_passport_number' => $tx->guarantor_passport_number,
                                'guarantor_address' => $tx->guarantor_address,
                                'date' => $tx->transaction_date ? $tx->transaction_date->format('Y-m-d') : ($tx->created_at ? $tx->created_at->format('Y-m-d') : ''),
                                'show_url' => route('transactions.show', $tx->id),
                            ];
                            $txJson = json_encode($txPayload, JSON_INVALID_UTF8_SUBSTITUTE | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?: '{}';
                        @endphp
                        <tr class="bg-white dark:bg-transparent hover:bg-sky-50 dark:hover:bg-slate-800/60 transition">
                            <!-- ژمارەی ڕیزبەند -->
                            <td class="py-3 px-3.5 text-center text-slate-700 dark:text-slate-400 font-mono text-xs font-bold">
                                {{ ($transactions->firstItem() ?? 1) + $index }}
                            </td>

                            <!-- بارکۆد و بەروار -->
                            <td class="py-2.5 px-3.5 whitespace-nowrap">
                                <button type="button" @click="openPreview({!! $txJson !!})" 
                                        class="font-mono text-xs font-black text-sky-700 dark:text-sky-400 bg-sky-100 dark:bg-sky-950/60 hover:bg-sky-200 dark:hover:bg-sky-900 px-2 py-0.5 rounded border border-sky-300 dark:border-sky-800/50 transition cursor-pointer" 
                                        title="کلیک بکە بۆ پێشبینی خێرا">
                                    {{ $tx->barcode }}
                                </button>
                                <div class="text-[10px] text-slate-600 dark:text-slate-400 font-mono mt-0.5 flex items-center gap-1 font-semibold">
                                    <i class="fa-regular fa-clock text-[9px]"></i>
                                    {{ $tx->transaction_date ? $tx->transaction_date->format('Y-m-d') : ($tx->created_at ? $tx->created_at->format('Y-m-d') : '-') }}
                                </div>
                            </td>

                            <!-- ناوی هاووڵاتی -->
                            <td class="py-2.5 px-3.5 whitespace-nowrap min-w-[160px]">
                                <button type="button" @click="openPreview({!! $txJson !!})" 
                                        class="font-extrabold text-slate-950 dark:text-white text-xs hover:text-sky-600 dark:hover:text-sky-400 transition text-right block w-full cursor-pointer" 
                                        title="کلیک بکە بۆ پێشبینی خێرا">
                                    {{ $tx->visitor_name }}
                                </button>
                                @if($tx->phone_number)
                                    <span class="text-[10px] text-slate-600 dark:text-slate-400 font-mono flex items-center gap-1 mt-0.5 truncate font-bold" dir="ltr">
                                        <i class="fa-solid fa-phone text-[8px] text-emerald-600 dark:text-emerald-400"></i>{{ $tx->phone_number }}
                                    </span>
                                @endif
                            </td>

                            <!-- ئۆتۆمبێل و تابلۆ -->
                            <td class="py-2.5 px-3.5 whitespace-nowrap">
                                <div>
                                    <x-vehicle-plate :plate="$tx->plate_number" :type="$tx->plateType" size="sm" />
                                </div>
                                <div class="text-[11px] text-slate-900 dark:text-slate-200 font-bold mt-0.5">
                                    {{ $tx->carMake->name_kurdish ?? 'ئۆتۆمبێل' }}
                                    @if($tx->model_year)
                                        <span class="text-[10px] font-mono text-slate-600 dark:text-slate-400 font-bold">({{ $tx->model_year }})</span>
                                    @endif
                                </div>
                            </td>

                            <!-- جۆری مامەڵە -->
                            <td class="py-2.5 px-3.5 whitespace-nowrap">
                                <span class="px-2 py-0.5 rounded-lg text-[11px] font-bold bg-slate-100 dark:bg-slate-800 text-slate-800 dark:text-slate-200 border border-slate-300 dark:border-slate-700">
                                    {{ $tx->transactionType->name_kurdish ?? '-' }}
                                </span>
                                @if($tx->is_booklet_lost || !empty($tx->lost_letter_number))
                                    <div class="mt-1">
                                        <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-black bg-amber-500/20 text-amber-700 dark:text-amber-400 border border-amber-500/40 shadow-sm" title="نووسراوی ونبووەکان: {{ $tx->lost_letter_number }}">
                                            <i class="fa-solid fa-triangle-exclamation text-[9px]"></i> دەفتەری ونبوو
                                        </span>
                                    </div>
                                @endif
                            </td>

                            <!-- ژمارەی دەفتەر و بۆکس -->
                            <td class="py-2.5 px-3.5 whitespace-nowrap">
                                @if($tx->booklet_number)
                                    <div class="font-mono font-black text-sky-700 dark:text-sky-400 text-xs flex items-center gap-1">
                                        <i class="fa-solid fa-passport text-[10px]"></i>
                                        {{ $tx->booklet_number }}
                                    </div>
                                @else
                                    <span class="text-slate-400 dark:text-slate-600 font-mono text-xs">-</span>
                                @endif
                                @if($tx->NO_boxfile || $tx->NO_boxfile_puchal)
                                    <span class="text-[10px] font-mono text-slate-700 dark:text-slate-300 font-bold block mt-0.5">
                                        بۆکس: {{ $tx->NO_boxfile ?: $tx->NO_boxfile_puchal }}
                                    </span>
                                @endif
                            </td>

                            <!-- وەسڵ و کۆی پارە -->
                            <td class="py-2.5 px-3.5 whitespace-nowrap">
                                <div class="font-mono font-black text-slate-950 dark:text-white text-xs">
                                    {{ number_format($tx->total_pay) }} <span class="text-[10px] text-slate-600 dark:text-slate-400 font-bold">د.ع</span>
                                </div>
                                @if($tx->receipt_37a_number)
                                    <div class="text-[10px] text-emerald-700 dark:text-emerald-400 font-mono mt-0.5 font-black">
                                        وەسڵ: {{ $tx->receipt_37a_number }}
                                    </div>
                                @endif
                            </td>

                            <!-- قۆناغی ئێستا (Stage Badge) -->
                            <td class="py-2.5 px-3.5 text-center whitespace-nowrap">
                                @if($tx->isAdminCancelled())
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-rose-500/15 text-rose-600 dark:text-rose-400 border border-rose-500/30 flex items-center justify-center gap-1">
                                        <i class="fa-solid fa-ban text-[8px]"></i> هەڵوەشاوە
                                    </span>
                                @elseif($tx->is_submitted)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-teal-500/15 text-teal-700 dark:text-teal-300 border border-teal-500/30 flex items-center justify-center gap-1">
                                        <i class="fa-solid fa-box-archive text-[8px]"></i> ئەڕشیفکراو
                                    </span>
                                @elseif($tx->is_booklet_completed)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-emerald-500/15 text-emerald-700 dark:text-emerald-400 border border-emerald-500/30 flex items-center justify-center gap-1">
                                        <i class="fa-solid fa-check text-[8px]"></i> دەفتەر تەواو
                                    </span>
                                @elseif($tx->is_paid)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-blue-500/15 text-blue-700 dark:text-blue-300 border border-blue-500/30 flex items-center justify-center gap-1">
                                        <i class="fa-solid fa-passport text-[8px]"></i> بەشی دەفتەر
                                    </span>
                                @elseif($tx->is_audited)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-emerald-500/15 text-emerald-700 dark:text-emerald-400 border border-emerald-500/30 flex items-center justify-center gap-1">
                                        <i class="fa-solid fa-receipt text-[8px]"></i> چاوەڕێی وەسڵ
                                    </span>
                                @elseif($tx->is_inspected)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-purple-500/15 text-purple-700 dark:text-purple-300 border border-purple-500/30 flex items-center justify-center gap-1">
                                        <i class="fa-solid fa-stamp text-[8px]"></i> چاوەڕێی وردبینی
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-orange-500/15 text-orange-700 dark:text-orange-300 border border-orange-500/30 flex items-center justify-center gap-1">
                                        <i class="fa-solid fa-clipboard-check text-[8px]"></i> چاوەڕێی کەشف
                                    </span>
                                @endif
                            </td>

                            <!-- کردار (Action) -->
                            <td class="py-2.5 px-3.5 text-center whitespace-nowrap">
                                <div class="flex items-center justify-center gap-1.5">
                                    <!-- دوگمەی چاو (پێشبینی خێرا) -->
                                    <button type="button" 
                                            @click="openPreview({!! $txJson !!})" 
                                            class="px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-sky-600 text-slate-700 dark:text-sky-400 hover:text-slate-950 dark:hover:text-white rounded-xl text-xs font-bold border border-slate-300 dark:border-slate-700 hover:border-sky-500 transition shadow-sm cursor-pointer flex items-center gap-1" 
                                            title="پێشبینی خێرا بەبێ چوونە دەرەوە">
                                        <i class="fa-solid fa-eye text-xs"></i>
                                        <span class="hidden xl:inline text-[11px]">پێشبینی</span>
                                    </button>

                                    <!-- دوگمەی چوونە ژوورەوەی سەرەکی (Show Page) -->
                                    <a href="{{ route('transactions.show', $tx->id) }}" 
                                       class="px-2.5 py-1.5 bg-sky-600 hover:bg-sky-500 text-white rounded-xl text-xs font-black shadow-md shadow-sky-600/20 transition inline-flex items-center gap-1"
                                       title="چوونە ناو مامەڵە">
                                        <span>بینین</span>
                                        <i class="fa-solid fa-arrow-left text-[10px]"></i>
                                    </a>

                                    @if(auth()->check() && auth()->user()->isAdmin())
                                        @php
                                            $comp = $tx->getLinkedPledgeOrParent();
                                            $isPair = (bool)$comp;
                                            $confirmText = $isPair 
                                                ? "ئەم مامەڵەیە دەرهێنان و بەڵێننامەی پێکەوەییە! بە سڕینەوەی، هەردووکیان پێکەوە دەسڕدرێنەوە:\\n- بارکۆدی ١: {$tx->barcode}\\n- بارکۆدی ٢: {$comp->barcode}\\nئایا دڵنیایت لە سڕینەوەی هەردووکیان؟"
                                                : "ئایا دڵنیایت لە سڕینەوەی ئەم مامەڵەیە؟ (بارکۆد: {$tx->barcode})";
                                        @endphp
                                        <form action="{{ route('transactions.destroy', $tx->id) }}" method="POST" class="inline" onsubmit="return confirm('{{ $confirmText }}');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-500 hover:bg-rose-500/10 rounded-lg transition" title="{{ $isPair ? 'سڕینەوەی هەردوو مامەڵە (دەرهێنان + بەڵێننامە)' : 'سڕینەوەی مامەڵە (ئەدمین)' }}">
                                                <i class="fa-solid fa-trash-can text-xs"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-12 text-center">
                                <div class="max-w-md mx-auto space-y-3">
                                    <div class="w-12 h-12 rounded-2xl bg-slate-800 text-slate-500 flex items-center justify-center mx-auto text-xl">
                                        <i class="fa-solid fa-inbox"></i>
                                    </div>
                                    <h4 class="text-sm font-bold text-slate-300">هیچ مامەڵەیەک نەدۆزرایەوە!</h4>
                                    @if($dateFilter === 'today')
                                        <p class="text-xs text-slate-500">
                                            بۆ ئەمڕۆ ({{ $today }}) هێشتا هیچ مامەڵەیەک لەم قۆناغە تۆمار نەکراوە.
                                        </p>
                                        <a href="{{ route('transactions.index', ['stage' => $stage ?? 'all', 'date_filter' => 'all']) }}" 
                                           class="inline-flex items-center gap-1.5 px-4 py-2 bg-slate-800 hover:bg-slate-700 text-sky-400 text-xs font-bold rounded-xl border border-slate-700 transition">
                                            <i class="fa-solid fa-calendar-days"></i> بینینی گشت کاتەکان و مامەڵەکانی تر
                                        </a>
                                    @else
                                        <p class="text-xs text-slate-500">بەپێی ئەو فلتەر و گەڕانەی دیاریتکردووە هیچ داتایەک نەدۆزرایەوە.</p>
                                        <a href="{{ route('transactions.index', ['stage' => 'all', 'date_filter' => 'today']) }}" 
                                           class="inline-flex items-center gap-1.5 px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-bold rounded-xl border border-slate-700 transition">
                                            <i class="fa-solid fa-rotate-left"></i> گەڕانەوە بۆ ئەمڕۆ
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- پەڕەبەندی خوارەوە (Bottom Pagination) -->
        @if($transactions->hasPages())
            <div class="p-4 border-t border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/60 flex flex-col sm:flex-row items-center justify-between gap-3">
                <div class="text-xs text-slate-600 dark:text-slate-400">
                    پەڕەی <span class="font-mono text-slate-900 dark:text-white font-bold">{{ $transactions->currentPage() }}</span> لە کۆی <span class="font-mono text-slate-900 dark:text-white font-bold">{{ $transactions->lastPage() }}</span>
                </div>
                <div>
                    {{ $transactions->links() }}
                </div>
            </div>
        @endif
    </div>

    <!-- ========================================== -->
    <!-- پەنجەرەی پێشبینی خێرا (Quick Preview Drawer) -->
    <!-- ========================================== -->
    <div x-show="showDrawer" 
         x-cloak 
         class="fixed inset-0 z-50 overflow-hidden" 
         aria-labelledby="slide-over-title" 
         role="dialog" 
         aria-modal="true">
        
        <!-- Backdrop Blur overlay -->
        <div x-show="showDrawer"
             x-transition:enter="ease-in-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in-out duration-300"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="showDrawer = false"
             class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm transition-opacity"></div>

        <div class="fixed inset-y-0 left-0 max-w-full flex pl-0 sm:pl-10">
            <div x-show="showDrawer"
                 x-transition:enter="transform transition ease-in-out duration-300"
                 x-transition:enter-start="-translate-x-full"
                 x-transition:enter-end="translate-x-0"
                 x-transition:leave="transform transition ease-in-out duration-300"
                 x-transition:leave-start="translate-x-0"
                 x-transition:leave-end="-translate-x-full"
                 class="w-screen max-w-lg bg-slate-900 border-r border-slate-800 shadow-2xl flex flex-col justify-between overflow-y-auto">

                <!-- Drawer Header -->
                <div class="p-4 sm:p-5 border-b border-slate-800 bg-slate-950/80 flex items-center justify-between sticky top-0 z-10 backdrop-blur">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-sky-500 to-indigo-600 flex items-center justify-center text-white shadow-md shadow-sky-500/20 shrink-0">
                            <i class="fa-solid fa-file-invoice text-lg"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <h3 class="text-sm sm:text-base font-black text-white truncate" id="slide-over-title">
                                    پێشبینی خێرای مامەڵە
                                </h3>
                                <span class="font-mono text-xs font-black text-sky-400 bg-sky-950 px-2 py-0.5 rounded border border-sky-800 shrink-0" x-text="previewTx?.barcode"></span>
                            </div>
                            <p class="text-[11px] text-slate-400 mt-0.5 truncate">
                                بەروار: <span class="font-mono text-slate-300" x-text="previewTx?.date"></span> | تۆمارکار: <span class="text-slate-300" x-text="previewTx?.user_input"></span>
                            </p>
                        </div>
                    </div>

                    <button @click="showDrawer = false" class="w-8 h-8 rounded-xl bg-slate-800 text-slate-400 hover:text-white hover:bg-rose-600 transition flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-xmark text-sm"></i>
                    </button>
                </div>

                <!-- Drawer Content Body -->
                <div class="p-4 sm:p-5 space-y-4 text-xs">
                    <!-- باری ئێستای قۆناغ -->
                    <div class="p-3 rounded-xl border flex items-center justify-between"
                         :class="{
                            'bg-rose-500/10 border-rose-500/30 text-rose-300': previewTx?.is_cancelled || previewTx?.is_returned,
                            'bg-emerald-500/10 border-emerald-500/30 text-emerald-300': previewTx?.is_submitted,
                            'bg-sky-500/10 border-sky-500/30 text-sky-300': !previewTx?.is_cancelled && !previewTx?.is_returned && !previewTx?.is_submitted
                         }">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid" :class="{
                                'fa-ban': previewTx?.is_cancelled,
                                'fa-triangle-exclamation animate-pulse': previewTx?.is_returned,
                                'fa-box-archive': previewTx?.is_submitted,
                                'fa-clock': !previewTx?.is_cancelled && !previewTx?.is_returned && !previewTx?.is_submitted
                            }"></i>
                            <span class="font-black text-sm" x-text="previewTx?.stage_name"></span>
                        </div>
                        <span class="font-black text-xs sm:text-sm px-3 py-1 rounded-xl bg-gradient-to-r from-sky-500/20 to-indigo-500/20 text-sky-200 border border-sky-400/40 shadow-sm flex items-center gap-1.5" x-text="previewTx?.transaction_type"></span>
                    </div>

                    <!-- ئاگاداری گەڕاندنەوە ئەگەر هەبێت -->
                    <template x-if="previewTx?.is_returned">
                        <div class="p-3 bg-rose-950/80 border border-rose-500/60 rounded-xl text-rose-200 space-y-1">
                            <span class="font-bold flex items-center gap-1.5 text-rose-300">
                                <i class="fa-solid fa-circle-exclamation"></i> هۆکاری گەڕاندنەوە لەلایەن وردبین:
                            </span>
                            <p class="text-xs font-medium" x-text="previewTx?.return_reason"></p>
                        </div>
                    </template>

                    <!-- تابلۆی فەرمی ئۆتۆمبێل (Kurdistan License Plate) -->
                    <div class="bg-slate-950/80 border border-slate-800 p-4 rounded-2xl flex flex-col items-center justify-center space-y-2">
                        <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">تابلۆی فەرمی ئۆتۆمبێل</span>
                        
                        <!-- تابلۆی داینامیکی گرافیکی -->
                        <div class="inline-flex items-center select-none font-mono border-2 rounded-xl overflow-hidden ring-2 ring-black/20 shadow-lg relative p-0.5" 
                             :class="plateInfo?.colorClass" dir="ltr">
                            <!-- Screw Holes -->
                            <div class="absolute left-1 top-1/2 -translate-y-1/2 w-1.5 h-1.5 rounded-full border shadow-inner opacity-80"
                                 :class="plateInfo?.isTaxi ? 'bg-red-900 border-red-950' : (plateInfo?.isCargo ? 'bg-amber-700 border-amber-800' : 'bg-slate-400 border-slate-500')"></div>
                            <div class="absolute right-1 top-1/2 -translate-y-1/2 w-1.5 h-1.5 rounded-full border shadow-inner opacity-80"
                                 :class="plateInfo?.isTaxi ? 'bg-red-900 border-red-950' : (plateInfo?.isCargo ? 'bg-amber-700 border-amber-800' : 'bg-slate-400 border-slate-500')"></div>

                            <!-- Left Blue/Dark Band -->
                            <div class="h-11 px-2.5 flex flex-col justify-center items-center text-[9px] font-black tracking-wider leading-tight border-r border-black/30 rounded-l-lg ml-2"
                                 :class="plateInfo?.stripClass">
                                <span class="text-[7px] tracking-widest opacity-80">IRAQ</span>
                                <span class="text-xs font-black text-amber-300">KR</span>
                                <template x-if="plateInfo?.isNew && plateInfo?.provinceName">
                                    <span class="text-[7px] text-emerald-200 mt-0.5 font-sans font-bold" dir="rtl" x-text="plateInfo.provinceName"></span>
                                </template>
                            </div>

                            <!-- Center Plate -->
                            <div class="px-3.5 py-1 flex items-center gap-2" :class="plateInfo?.textColor">
                                <template x-if="plateInfo?.isNew && plateInfo?.provinceCode">
                                    <span class="text-base font-black border-r border-black/20 pr-1.5 font-mono" :class="plateInfo?.subTextColor" x-text="plateInfo.provinceCode"></span>
                                </template>
                                <template x-if="plateInfo?.letter">
                                    <span class="text-lg font-black px-1.5 py-0.5 rounded border font-mono" 
                                          :class="plateInfo?.letterColor + ' ' + (plateInfo?.isTaxi ? 'bg-black/20 border-white/30' : 'bg-rose-500/10 border-rose-300/60')" 
                                          x-text="plateInfo.letter"></span>
                                </template>
                                <span class="text-xl font-black font-mono tracking-widest drop-shadow-sm" :class="plateInfo?.textColor" x-text="plateInfo?.number"></span>
                            </div>

                            <!-- Right Tag -->
                            <div class="px-2.5 py-1 mr-2 text-[10px] font-black border-l border-black/20 flex flex-col items-center justify-center" :class="plateInfo?.subTextColor" dir="rtl">
                                <template x-if="plateInfo?.isNew && plateInfo?.provinceName">
                                    <span class="text-[11px] font-black text-sky-400" x-text="'IRAQ - ' + plateInfo.provinceName"></span>
                                </template>
                                <span class="text-[10px] font-black" x-text="plateInfo?.typeLabel"></span>
                            </div>
                        </div>

                        <!-- زانیاری ئۆتۆمبێل -->
                        <div class="text-center pt-1">
                            <span class="text-sm font-bold text-white" x-text="(previewTx?.car_make || '-') + (previewTx?.model_year ? ' (' + previewTx.model_year + ')' : '')"></span>
                            <span class="text-slate-400 font-semibold text-xs mr-1" x-text="previewTx?.car_color ? ' | ' + previewTx.car_color : ''"></span>
                            <template x-if="previewTx?.chassis_number && previewTx?.chassis_number !== '-'">
                                <div class="mt-1 text-[11px] font-mono text-slate-400 bg-slate-900 px-2 py-0.5 rounded border border-slate-800">
                                    <span class="text-slate-500">VIN:</span>
                                    <span class="text-sky-300 font-bold uppercase select-all" x-text="previewTx.chassis_number"></span>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- زانیاری هاووڵاتی و پەیوەندی -->
                    <div class="bg-slate-950/60 border border-slate-800 p-3.5 rounded-xl space-y-2">
                        <span class="text-[11px] font-bold text-sky-400 block border-b border-slate-800 pb-1">
                            <i class="fa-solid fa-user ml-1"></i> زانیاری هاووڵاتی و شۆفێر
                        </span>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-400">ناوی هاووڵاتی:</span>
                            <span class="font-bold text-white text-sm" x-text="previewTx?.visitor_name"></span>
                        </div>
                        <template x-if="previewTx?.visitor_name_eng">
                            <div class="flex items-center justify-between">
                                <span class="text-slate-400">ناوی ئینگلیزی:</span>
                                <span class="font-mono text-slate-300 text-xs" dir="ltr" x-text="previewTx.visitor_name_eng"></span>
                            </div>
                        </template>
                        <template x-if="previewTx?.phone_number">
                            <div class="flex items-center justify-between">
                                <span class="text-slate-400">مۆبایل:</span>
                                <a :href="'tel:' + previewTx.phone_number" class="font-mono text-emerald-400 font-bold hover:underline flex items-center gap-1" dir="ltr">
                                    <i class="fa-solid fa-phone text-[10px]"></i>
                                    <span x-text="previewTx.phone_number"></span>
                                </a>
                            </div>
                        </template>
                        <template x-if="previewTx?.second_driver_name">
                            <div class="flex items-center justify-between">
                                <span class="text-slate-400">شۆفێری دووەم:</span>
                                <span class="font-bold text-slate-200" x-text="previewTx.second_driver_name"></span>
                            </div>
                        </template>
                    </div>

                    <!-- زانیاری دارایی و دەفتەر و بۆکس -->
                    <div class="grid grid-cols-2 gap-2.5">
                        <div class="bg-slate-950/60 border border-slate-800 p-3 rounded-xl space-y-1">
                            <span class="text-slate-400 text-[11px] block">کۆی بڕی پارە:</span>
                            <div class="font-mono font-black text-emerald-400 text-base">
                                <span x-text="previewTx?.total_pay"></span> <span class="text-xs text-slate-400 font-normal">د.ع</span>
                            </div>
                            <div class="text-[10px] text-slate-400 mt-0.5">
                                وەسڵ: <span class="font-mono font-bold text-white" x-text="previewTx?.receipt_37a || 'چاوەڕێیە'"></span>
                            </div>
                        </div>

                        <div class="bg-slate-950/60 border border-slate-800 p-3 rounded-xl space-y-1">
                            <span class="text-slate-400 text-[11px] block">دەفتەر & بۆکس:</span>
                            <div class="font-mono font-black text-blue-400 text-sm flex items-center gap-1">
                                <i class="fa-solid fa-passport text-xs"></i>
                                <span x-text="previewTx?.booklet_number || 'بێ دەفتەر'"></span>
                            </div>
                            <div class="text-[10px] font-mono mt-0.5 flex items-center gap-1">
                                <template x-if="previewTx?.boxfile">
                                    <span class="text-sky-300 font-bold" x-text="'بۆکس: ' + previewTx.boxfile"></span>
                                </template>
                                <template x-if="previewTx?.boxfile_puchal">
                                    <span class="text-rose-400 font-bold" x-text="'(پووچەڵ: ' + previewTx.boxfile_puchal + ')'"></span>
                                </template>
                                <template x-if="!previewTx?.boxfile && !previewTx?.boxfile_puchal">
                                    <span class="text-slate-500">-</span>
                                </template>
                            </div>
                        </div>
                    </div>

                    <!-- زانیاری کەفیل (ئەگەر هەبوو) -->
                    <template x-if="previewTx?.has_guarantor || previewTx?.guarantor_name">
                        <div class="p-3 rounded-xl border border-indigo-500/50 bg-indigo-950/40 text-indigo-100 text-xs space-y-1.5 shadow-inner">
                            <div class="flex items-center justify-between font-black text-indigo-300 border-b border-indigo-500/30 pb-1">
                                <span class="flex items-center gap-1.5">
                                    <i class="fa-solid fa-user-shield text-indigo-400"></i>
                                    <span>زانیاری کەفیل</span>
                                </span>
                                <span x-show="previewTx?.citizen_country" class="text-[10px] bg-indigo-500/20 text-indigo-200 px-2 py-0.5 rounded border border-indigo-400/30" x-text="'دانیشتووی: ' + previewTx?.citizen_country"></span>
                            </div>
                            <div class="grid grid-cols-2 gap-1.5 text-[11px]">
                                <div>ناو: <strong class="text-white" x-text="previewTx?.guarantor_name || '-'"></strong></div>
                                <div>مۆبایل: <strong class="font-mono text-emerald-300" dir="ltr" x-text="previewTx?.guarantor_phone || '-'"></strong></div>
                                <div>پاسپۆرت/ناسنامە: <strong class="font-mono text-sky-300" x-text="previewTx?.guarantor_passport_number || '-'"></strong></div>
                                <div class="truncate">ناونیشان: <strong class="text-slate-200" x-text="previewTx?.guarantor_address || '-'"></strong></div>
                            </div>
                        </div>
                    </template>

                    <!-- ئاگاداری دەفتەری ونبوو بۆ پێشبینی خێرا -->
                    <template x-if="previewTx?.is_booklet_lost">
                        <div class="p-3 rounded-xl border border-amber-500/50 bg-amber-950/40 text-amber-200 text-xs space-y-1 shadow-inner">
                            <div class="flex items-center justify-between font-black text-amber-300">
                                <span class="flex items-center gap-1.5">
                                    <i class="fa-solid fa-triangle-exclamation text-amber-400"></i>
                                    <span>دەفتەری ئەم مامەڵەیە ونبووە</span>
                                </span>
                                <span class="text-[10px] bg-amber-500 text-slate-950 px-1.5 py-0.5 rounded font-black">ونبوو</span>
                            </div>
                            <p class="text-[11px] text-slate-200 leading-relaxed">
                                ئاماژە بە نووسراوی <span class="font-bold text-amber-300" x-text="previewTx?.lost_directorate_name || 'بەڕێوەبەرایەتی ونبووەکان'"></span>
                                ژمارە (<span class="font-mono text-white font-black" x-text="previewTx?.lost_letter_number || '-'"></span>)
                                لە (<span class="font-mono text-white font-black" x-text="previewTx?.lost_letter_date || '-'"></span>)
                            </p>
                        </div>
                    </template>

                    <!-- دۆخی ستێپەکان (Step Checklist) -->
                    <div class="bg-slate-950/60 border border-slate-800 p-3 rounded-xl space-y-1.5">
                        <span class="text-[11px] font-bold text-slate-400 block border-b border-slate-800 pb-1">
                            <i class="fa-solid fa-list-check ml-1"></i> دۆخی قۆناغەکانی کارکردن
                        </span>
                        <div class="grid grid-cols-2 gap-2 text-[11px]">
                            <div class="flex items-center gap-1.5">
                                <i class="fa-solid fa-circle-check text-emerald-400"></i>
                                <span class="text-slate-300">١. داتائەنتەری</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <i class="fa-solid" :class="previewTx?.is_inspected ? 'fa-circle-check text-emerald-400' : 'fa-circle-dot text-slate-600'"></i>
                                <span :class="previewTx?.is_inspected ? 'text-slate-300' : 'text-slate-500'">٢. کەشف و تەخمین</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <i class="fa-solid" :class="previewTx?.is_audited ? 'fa-circle-check text-emerald-400' : 'fa-circle-dot text-slate-600'"></i>
                                <span :class="previewTx?.is_audited ? 'text-slate-300' : 'text-slate-500'">٣. وردبینی</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <i class="fa-solid" :class="previewTx?.is_paid ? 'fa-circle-check text-emerald-400' : 'fa-circle-dot text-slate-600'"></i>
                                <span :class="previewTx?.is_paid ? 'text-slate-300' : 'text-slate-500'">٤. وەسڵ و پارەدان</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <i class="fa-solid" :class="previewTx?.is_booklet_completed ? 'fa-circle-check text-emerald-400' : 'fa-circle-dot text-slate-600'"></i>
                                <span :class="previewTx?.is_booklet_completed ? 'text-slate-300' : 'text-slate-500'">٥. بەشی دەفتەر</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <i class="fa-solid" :class="previewTx?.is_submitted ? 'fa-circle-check text-emerald-400' : 'fa-circle-dot text-slate-600'"></i>
                                <span :class="previewTx?.is_submitted ? 'text-slate-300' : 'text-slate-500'">٦. ئەڕشیف</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Drawer Footer Actions -->
                <div class="p-4 border-t border-slate-800 bg-slate-950/90 flex items-center justify-between gap-2 sticky bottom-0 z-10 backdrop-blur">
                    <button type="button" @click="showDrawer = false" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-bold rounded-xl transition">
                        داخستن (Esc)
                    </button>

                    <a :href="previewTx?.show_url" class="px-5 py-2 bg-sky-600 hover:bg-sky-500 text-white text-xs font-black rounded-xl shadow-lg shadow-sky-600/30 transition flex items-center gap-2">
                        <span>چوونە ناو مامەڵە بە تەواوی</span>
                        <i class="fa-solid fa-arrow-left text-[11px]"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
