@extends('layouts.app')

@section('content')
<div class="space-y-6 w-full max-w-full">

    <!-- ========================================================================= -->
    <!-- 1. WORKSTATION HEADER, FAST SCANNER & OPERATIONAL SUMMARY -->
    <!-- ========================================================================= -->
    <div class="relative overflow-hidden bg-slate-900/90 p-4 sm:p-4.5 rounded-3xl border border-slate-800 shadow-xl backdrop-blur-md space-y-3">
        <!-- Subtle Ambient Glow -->
        <div class="absolute -top-12 -left-12 w-64 h-64 bg-sky-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-12 -right-12 w-64 h-64 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
            <!-- Right Side (RTL): Dignified Greeting & View Switcher -->
            <div class="space-y-1 min-w-0">
                <div class="flex items-center gap-2 flex-wrap">
                    <h1 class="text-base sm:text-xl font-black text-white leading-tight">
                        بەخێربێیت، <span class="text-sky-300">{{ auth()->user()->clean_name }}</span>
                    </h1>
                    <span class="text-[11px] sm:text-xs px-2.5 py-0.5 rounded-xl bg-sky-500/15 text-sky-300 border border-sky-500/30 font-bold">
                        {{ auth()->user()->clean_role_name }}
                    </span>
                </div>
                <p class="text-[11px] sm:text-xs text-slate-400">
                    @if(auth()->user()->isAdmin())
                        داشبۆردی سەرپەرشتیاری و چاودێری گشتی مامەڵەکانی دەفتەری ئۆتۆمبێل
                    @else
                        چاودێری ڕاستەوخۆ و ڕاپەڕاندنی خێرای مامەڵەکانی دەفتەری ئۆتۆمبێل
                    @endif
                </p>

                <!-- Admin Segmented View Switcher -->
                @if(auth()->user()->isAdmin())
                    <div class="inline-flex items-center p-0.5 rounded-xl bg-slate-950 border border-slate-800 text-xs shadow-inner mt-0.5">
                        <a href="{{ route('dashboard') }}" class="px-2.5 py-1 rounded-lg font-bold transition flex items-center gap-1.5 {{ !request()->has('view') ? 'bg-sky-600 text-white shadow-sm' : 'text-slate-400 hover:text-white' }}">
                            <i class="fa-solid fa-gauge-high text-xs"></i>
                            <span>دیمەنی گشتی</span>
                        </a>
                        <a href="{{ route('dashboard', ['view' => 'cashier']) }}" class="px-2.5 py-1 rounded-lg font-bold transition flex items-center gap-1.5 {{ request('view') === 'cashier' ? 'bg-amber-600 text-white shadow-sm' : 'text-slate-400 hover:text-white' }}">
                            <i class="fa-solid fa-cash-register text-xs"></i>
                            <span>قاسە و ژمێریاری</span>
                        </a>
                        <a href="{{ route('dashboard', ['view' => 'archiver']) }}" class="px-2.5 py-1 rounded-lg font-bold transition flex items-center gap-1.5 {{ request('view') === 'archiver' ? 'bg-teal-600 text-white shadow-sm' : 'text-slate-400 hover:text-white' }}">
                            <i class="fa-solid fa-box-archive text-xs"></i>
                            <span>ئەرشیف</span>
                        </a>
                        <a href="{{ route('dashboard', ['view' => 'data_entry']) }}" class="px-2.5 py-1 rounded-lg font-bold transition flex items-center gap-1.5 text-slate-400 hover:text-white">
                            <i class="fa-solid fa-keyboard text-xs"></i>
                            <span>داتائەنتەری</span>
                        </a>
                    </div>
                @endif
            </div>

            <!-- Left Side (RTL): Today's Active Volume Summary Pill & New Action -->
            <div class="flex items-center gap-2.5 shrink-0">
                <!-- Non-Admin Today Summary Pill -->
                @if(!auth()->user()->isAdmin())
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-2xl bg-slate-950/80 border border-slate-800 text-xs shadow-inner flex-wrap">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                        <span class="text-slate-400">چالاکیی ئەمڕۆت:</span>
                        <span class="font-mono font-black text-emerald-400 text-sm">
                            @if($activeRole === 'inspector')
                                {{ $todayInspectedCount }} کەشفکراو
                            @elseif($activeRole === 'auditor')
                                {{ $todayAuditedCount }} وردبینیکراو
                            @elseif($activeRole === 'cashier')
                                {{ $todayPaidCount }} وەسڵ • {{ number_format($todayIncome) }} د.ع
                            @elseif($activeRole === 'booklet')
                                {{ $todayBookletsCount }} دەفتەر
                            @elseif($activeRole === 'archiver')
                                {{ $todayArchivedCount }} ئەرشیف
                            @else
                                {{ $todayDataEntryCount }} تۆمار
                            @endif
                        </span>
                        @if(($todayAdminCancelledCount ?? 0) > 0)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-rose-500/20 text-rose-300 border border-rose-500/40">
                                {{ $todayAdminCancelledCount }} هەڵوەشاوە
                            </span>
                        @endif
                    </div>
                @endif

                @if(((auth()->user()->isAdmin() && ($activeRole ?? null) !== 'inspector') || in_array(auth()->user()->role, ['data_entry', 'booklet'])) && auth()->user()->role !== 'inspector')
                    <a href="{{ route('transactions.create') }}" 
                       class="px-4 py-2 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-bold text-xs shadow-lg transition flex items-center gap-2 active:scale-95" title="تۆمارکردنی مامەڵەی نوێ (Alt+N)">
                        <i class="fa-solid fa-plus text-xs"></i>
                        <span>تۆمارکردنی مامەڵەی نوێ</span>
                    </a>
                @endif
            </div>
        </div>

        <!-- Integrated Barcode Search & Fast Scanner (Prominent, High, & Sleek) -->
        <div class="relative z-10 pt-2 border-t border-slate-800/80">
            <form action="{{ route('transactions.scan') }}" method="POST" class="max-w-3xl mx-auto relative group">
                @csrf
                <div class="relative flex items-center bg-slate-950 rounded-2xl border-2 border-sky-500/60 hover:border-sky-400 focus-within:border-sky-300 focus-within:ring-4 focus-within:ring-sky-500/25 transition shadow-2xl">
                    <!-- Scanner Icon -->
                    <div class="absolute right-4 text-sky-400 pointer-events-none">
                        <i class="fa-solid fa-barcode text-xl"></i>
                    </div>

                    <input type="text" 
                           name="barcode" 
                           id="dashBarcodeInput" 
                           placeholder="بارکۆدی ١٠ ڕەقەمی بنووسە یان سکانی بکە... (F2)" 
                           class="w-full bg-transparent text-white placeholder-slate-500 text-base sm:text-lg font-mono font-black pr-14 pl-32 py-3.5 sm:py-4 focus:outline-none text-right tracking-wider"
                           autocomplete="off"
                           autofocus
                           title="لێرە بارکۆد لێبدە یان بە ئامێری سکانەر لێیبدە (F2)">

                    <!-- Left Action Buttons -->
                    <div class="absolute left-2.5 flex items-center gap-2">
                        <kbd class="hidden sm:inline-flex items-center px-2 py-1 text-xs font-mono font-bold text-slate-400 bg-slate-800/90 border border-slate-700 rounded-lg shadow-sm" title="داگرتنی F2 بۆ فۆکەس">
                            F2
                        </kbd>
                        <button type="submit" 
                                class="px-5 sm:px-6 py-2.5 sm:py-3 bg-gradient-to-r from-sky-500 to-indigo-600 hover:from-sky-400 hover:to-indigo-500 text-white font-black text-xs sm:text-sm rounded-xl shadow-lg shadow-sky-500/30 transition flex items-center gap-2 active:scale-95 cursor-pointer">
                            <i class="fa-solid fa-arrow-left text-xs"></i>
                            <span>گەڕان</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- 2. HIGH PRIORITY ALERT: RETURNED TRANSACTIONS (IF ANY) -->
    <!-- ========================================================================= -->
    @if($returnedCount > 0)
        <div class="bg-gradient-to-r from-rose-950/80 via-slate-900 to-rose-950/80 border-2 border-rose-500/50 rounded-2xl p-4 sm:p-5 shadow-2xl space-y-3.5 animate-fadeIn">
            <div class="flex items-center justify-between flex-wrap gap-2">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-rose-500/20 text-rose-400 flex items-center justify-center text-lg font-black shrink-0 border border-rose-500/40 animate-pulse">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>
                    <div>
                        <h3 class="font-black text-rose-300 text-sm sm:text-base flex items-center gap-2">
                            <span>ئاگاداری بەپەلە: {{ $returnedCount }} مامەڵە بەهۆی هەڵەوە گەڕێنراونەتەوە!</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] bg-rose-500 text-white font-mono font-black">
                                پێویستی بە چاککردنە
                            </span>
                        </h3>
                        <p class="text-xs text-slate-300">
                            تکایە بەشی پەیوەندیدار پێداچوونەوە بە هۆکاری گەڕانەوەکە بکەن و دووبارە ڕەوانەی بکەنەوە.
                        </p>
                    </div>
                </div>
                @if(auth()->check() && (auth()->user()->isAdmin() || auth()->user()->role === 'archiver'))
                    <a href="{{ route('transactions.index', ['stage' => 'returned']) }}" class="text-xs font-bold text-rose-300 hover:text-white underline">
                        بینینی سەرجەم گەڕێنراوەکان &larr;
                    </a>
                @endif
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5 pt-2 border-t border-rose-500/20">
                @foreach($returnedTransactions->take(6) as $rt)
                    <div class="bg-slate-900/90 border border-rose-500/30 p-3 rounded-xl flex items-center justify-between text-xs gap-3 shadow hover:border-rose-500/60 transition">
                        <div class="space-y-0.5 min-w-0 pr-1">
                            <span class="font-mono text-sky-400 font-black block">{{ $rt->barcode }}</span>
                            <span class="font-bold text-white block truncate">{{ $rt->visitor_name }}</span>
                            <span class="text-[11px] text-rose-400 block truncate">
                                <i class="fa-solid fa-circle-exclamation ml-1"></i>{{ Str::limit($rt->return_reason ?? 'هۆکار دیاری نەکراوە', 30) }}
                            </span>
                        </div>
                        <a href="{{ route('transactions.show', $rt->id) }}" class="px-3 py-1.5 bg-rose-600 hover:bg-rose-500 text-white font-extrabold text-xs rounded-lg shadow shrink-0 transition flex items-center gap-1">
                            <i class="fa-solid fa-pen-to-square text-[10px]"></i>
                            <span>ڕاستکردنەوە</span>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- ========================================================================= -->
    <!-- 3. TOP KPI CARDS: ALL-TIME (FOR ADMIN & ARCHIVER) VS. STRICTLY TODAY (FOR ALL OTHERS) -->
    <!-- ========================================================================= -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-3.5">
        @if($showAllTimeCards)
            <!-- ========================================================================= -->
            <!-- 1. ADMIN & ARCHIVER VIEW: ALL-TIME METRICS & TOTALS                      -->
            <!-- ========================================================================= -->

            <!-- Card 1: Total Transactions -->
            <div class="bg-slate-900/90 border border-slate-800 p-4 sm:p-5 rounded-2xl shadow-xl hover:border-sky-500/40 transition group">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-400">کۆی دەفتەر و مامەڵەکان</span>
                    <div class="w-10 h-10 rounded-2xl bg-sky-500/10 border border-sky-500/20 text-sky-400 flex items-center justify-center group-hover:scale-110 group-hover:bg-sky-500/20 transition shadow-sm">
                        <i class="fa-solid fa-folder-tree text-base"></i>
                    </div>
                </div>
                <div class="mt-2.5 flex items-baseline justify-between">
                    <div class="text-xl sm:text-2xl font-black text-white font-mono tracking-tight">
                        {{ number_format($totalTransactions) }}
                    </div>
                    @if($todayDataEntryCount > 0)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                            +{{ $todayDataEntryCount }} ئەمڕۆ
                        </span>
                    @else
                        <span class="text-[10px] text-slate-500 font-bold">سەرجەم تۆمارەکان</span>
                    @endif
                </div>
                <div class="mt-2 pt-2 border-t border-slate-800/80 flex items-center justify-between text-[11px] text-slate-400">
                    <span>دەرکراو:</span>
                    <span class="text-sky-300 font-mono font-bold">{{ number_format($completedBooklets) }}</span>
                </div>
            </div>

            <!-- Card 2: Active / Unexpired Booklets -->
            <div class="bg-slate-900/90 border border-slate-800 p-4 sm:p-5 rounded-2xl shadow-xl hover:border-emerald-500/40 transition group">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-400">دەفتەری بەسەرنەچوو</span>
                    <div class="w-10 h-10 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 flex items-center justify-center group-hover:scale-110 group-hover:bg-emerald-500/20 transition shadow-sm">
                        <i class="fa-solid fa-circle-check text-base"></i>
                    </div>
                </div>
                <div class="mt-2.5 flex items-baseline justify-between">
                    <div class="text-xl sm:text-2xl font-black text-emerald-400 font-mono tracking-tight">
                        {{ number_format($unexpiredBookletsCount) }}
                    </div>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                        کارا
                    </span>
                </div>
                <div class="mt-2 pt-2 border-t border-slate-800/80 flex items-center justify-between text-[11px] text-slate-400">
                    <span>دۆخ:</span>
                    <span class="text-emerald-300 font-bold">مۆڵەتپێدراو</span>
                </div>
            </div>

            <!-- Card 3: Expired Booklets -->
            <div class="bg-slate-900/90 border border-slate-800 p-4 sm:p-5 rounded-2xl shadow-xl hover:border-rose-500/40 transition group">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-400">دەفتەری بەسەرچوو</span>
                    <div class="w-10 h-10 rounded-2xl bg-rose-500/10 border border-rose-500/20 text-rose-400 flex items-center justify-center group-hover:scale-110 group-hover:bg-rose-500/20 transition shadow-sm">
                        <i class="fa-solid fa-clock-rotate-left text-base"></i>
                    </div>
                </div>
                <div class="mt-2.5 flex items-baseline justify-between">
                    <div class="text-xl sm:text-2xl font-black text-rose-400 font-mono tracking-tight">
                        {{ number_format($expiredBookletsCount) }}
                    </div>
                    <a href="{{ route('transactions.expired_booklets') }}" class="text-[10px] font-extrabold text-sky-400 hover:underline">
                        بینین &larr;
                    </a>
                </div>
                <div class="mt-2 pt-2 border-t border-slate-800/80 flex items-center justify-between text-[11px] text-slate-400">
                    <span>پێویست بە:</span>
                    <span class="text-rose-400 font-bold">تازەکردنەوە</span>
                </div>
            </div>

            <!-- Card 4: Unreturned Traffic Letters (نووسراوی بێ مرور) -->
            <div class="bg-slate-900/90 border border-amber-500/30 p-4 sm:p-5 rounded-2xl shadow-xl hover:border-amber-500/60 transition group relative overflow-hidden">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-amber-400">نوسراوی بێ مرور</span>
                    <div class="w-10 h-10 rounded-2xl bg-amber-500/10 border border-amber-500/20 text-amber-400 flex items-center justify-center group-hover:scale-110 group-hover:bg-amber-500/20 transition shadow-sm">
                        <i class="fa-solid fa-file-circle-question text-base"></i>
                    </div>
                </div>
                <div class="mt-2.5 flex items-baseline justify-between">
                    <div class="text-xl sm:text-2xl font-black text-amber-400 font-mono tracking-tight">
                        {{ number_format($unreturnedMrurCount) }}
                    </div>
                    <a href="{{ route('reports.unreturned_mrur') }}" class="text-[10px] font-extrabold text-amber-300 hover:text-white underline flex items-center gap-1">
                        <span>لیست &larr;</span>
                    </a>
                </div>
                <div class="mt-2 pt-2 border-t border-slate-800/80 flex items-center justify-between text-[11px] text-slate-400">
                    <span>هاتوچۆ:</span>
                    <span class="text-amber-300 font-bold">مرور سفر (نەگەڕاوە)</span>
                </div>
            </div>

            <!-- Card 5: Cancelled Booklets (پووچەڵکراوەکان) -->
            <div class="bg-slate-900/90 border border-slate-800 p-4 sm:p-5 rounded-2xl shadow-xl hover:border-purple-500/40 transition group">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-400">پووچەڵکراوەکان</span>
                    <div class="w-10 h-10 rounded-2xl bg-purple-500/10 border border-purple-500/20 text-purple-400 flex items-center justify-center group-hover:scale-110 group-hover:bg-purple-500/20 transition shadow-sm">
                        <i class="fa-solid fa-ban text-base"></i>
                    </div>
                </div>
                <div class="mt-2.5 flex items-baseline justify-between">
                    <div class="text-xl sm:text-2xl font-black text-purple-400 font-mono tracking-tight">
                        {{ number_format($cancelledBookletsCount) }}
                    </div>
                    <span class="text-[10px] text-slate-500 font-bold">دەفتەری پووچەڵ</span>
                </div>
                <div class="mt-2 pt-2 border-t border-slate-800/80 flex items-center justify-between text-[11px] text-slate-400">
                    <span>دۆخ:</span>
                    <span class="text-purple-300 font-bold">پووچەڵکراو</span>
                </div>
            </div>

            <!-- Card 6: Financial Revenue (Admin) or Total Archived (Archiver) -->
            @if(auth()->user()->isAdmin())
                <div class="bg-slate-900/90 border border-slate-800 p-4 sm:p-5 rounded-2xl shadow-xl hover:border-emerald-500/40 transition group">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-400">کۆی داهاتی دارایی</span>
                        <div class="w-10 h-10 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 flex items-center justify-center group-hover:scale-110 group-hover:bg-emerald-500/20 transition shadow-sm">
                            <i class="fa-solid fa-coins text-base"></i>
                        </div>
                    </div>
                    <div class="mt-2.5 flex items-baseline justify-between">
                        <div class="text-xl sm:text-2xl font-black text-emerald-400 font-mono tracking-tight">
                            {{ number_format($totalIncome) }}
                            <span class="text-xs font-normal text-emerald-300/80">د.ع</span>
                        </div>
                        @if($todayIncome > 0)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 font-mono">
                                +{{ number_format($todayIncome) }}
                            </span>
                        @endif
                    </div>
                    <div class="mt-2 pt-2 border-t border-slate-800/80 flex items-center justify-between text-[11px] text-slate-400">
                        <span>وەسڵی ۳۷/أ:</span>
                        <span class="text-emerald-300 font-bold">{{ $todayPaidCount }} ئەمڕۆ</span>
                    </div>
                </div>
            @else
                <!-- Archiver Card 6 (NO MONEY) -->
                <div class="bg-slate-900/90 border border-slate-800 p-4 sm:p-5 rounded-2xl shadow-xl hover:border-teal-500/40 transition group">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-400">کۆی ئەرشیفکراوەکان</span>
                        <div class="w-10 h-10 rounded-2xl bg-teal-500/10 border border-teal-500/20 text-teal-400 flex items-center justify-center group-hover:scale-110 group-hover:bg-teal-500/20 transition shadow-sm">
                            <i class="fa-solid fa-box-archive text-base"></i>
                        </div>
                    </div>
                    <div class="mt-2.5 flex items-baseline justify-between">
                        <div class="text-xl sm:text-2xl font-black text-teal-400 font-mono tracking-tight">
                            {{ number_format($archiverTotalCount) }}
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-teal-500/20 text-teal-300 border border-teal-500/30">
                            +{{ $todayArchivedCount }} ئەمڕۆ
                        </span>
                    </div>
                    <div class="mt-2 pt-2 border-t border-slate-800/80 flex items-center justify-between text-[11px] text-slate-400">
                        <span>سەپمیتکراو:</span>
                        <span class="text-teal-300 font-bold">بۆکس فایل</span>
                    </div>
                </div>
            @endif

        @else
            <!-- ========================================================================= -->
            <!-- 2. ALL OTHER USERS (INSPECTOR, AUDITOR, CASHIER, BOOKLET, ETC.)           -->
            <!-- STRICTLY TODAY'S INFORMATION ONLY (تەنها زانیاری بەگوێرەی ئەمڕۆ)         -->
            <!-- ========================================================================= -->

            <!-- Today Card 1: Today's Registered Transactions -->
            <div class="bg-slate-900/90 border border-slate-800 p-5 rounded-2xl shadow-xl hover:border-sky-500/40 transition group">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-400">مامەڵەی تۆمارکراوی ئەمڕۆ</span>
                    <div class="w-11 h-11 rounded-2xl bg-sky-500/10 border border-sky-500/20 text-sky-400 flex items-center justify-center group-hover:scale-110 group-hover:bg-sky-500/20 transition shadow-sm">
                        <i class="fa-solid fa-file-circle-plus text-lg"></i>
                    </div>
                </div>
                <div class="mt-3 flex items-baseline justify-between">
                    <div class="text-2xl sm:text-3xl font-black text-sky-400 font-mono tracking-tight">
                        {{ number_format($todayDataEntryCount) }}
                    </div>
                    <div class="flex items-center gap-1">
                        @if(($todayAdminCancelledCount ?? 0) > 0)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-rose-500/20 text-rose-300 border border-rose-500/40">
                                {{ $todayAdminCancelledCount }} هەڵوەشاوە
                            </span>
                        @endif
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-sky-500/20 text-sky-300 border border-sky-500/30">
                            ئەمڕۆ
                        </span>
                    </div>
                </div>
                <div class="mt-2 pt-2 border-t border-slate-800/80 flex items-center justify-between text-[11px] text-slate-400">
                    <span>بەشی تۆمارکردن:</span>
                    <span class="text-slate-300 font-bold">مامەڵەی نوێی ئەمڕۆ</span>
                </div>
            </div>

            <!-- Today Card 2: Today's Completed in Your Step -->
            <div class="bg-slate-900/90 border border-slate-800 p-5 rounded-2xl shadow-xl hover:border-emerald-500/40 transition group">
                <div class="flex items-center justify-between">
                    @if($activeRole === 'inspector')
                        <span class="text-xs font-bold text-slate-400">تەخمینی تەواوکراوی ئەمڕۆ</span>
                        <div class="w-11 h-11 rounded-2xl bg-orange-500/10 border border-orange-500/20 text-orange-400 flex items-center justify-center group-hover:scale-110 group-hover:bg-orange-500/20 transition shadow-sm">
                            <i class="fa-solid fa-magnifying-glass text-lg"></i>
                        </div>
                    @elseif($activeRole === 'auditor')
                        <span class="text-xs font-bold text-slate-400">وردبینی تەواوکراوی ئەمڕۆ</span>
                        <div class="w-11 h-11 rounded-2xl bg-purple-500/10 border border-purple-500/20 text-purple-400 flex items-center justify-center group-hover:scale-110 group-hover:bg-purple-500/20 transition shadow-sm">
                            <i class="fa-solid fa-clipboard-check text-lg"></i>
                        </div>
                    @elseif($activeRole === 'cashier')
                        <span class="text-xs font-bold text-slate-400">مامەڵەی پارەدراوی ئەمڕۆ</span>
                        <div class="w-11 h-11 rounded-2xl bg-amber-500/10 border border-amber-500/20 text-amber-400 flex items-center justify-center group-hover:scale-110 group-hover:bg-amber-500/20 transition shadow-sm">
                            <i class="fa-solid fa-receipt text-lg"></i>
                        </div>
                    @elseif($activeRole === 'booklet')
                        <span class="text-xs font-bold text-slate-400">دەفتەری چاپکراوی ئەمڕۆ</span>
                        <div class="w-11 h-11 rounded-2xl bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 flex items-center justify-center group-hover:scale-110 group-hover:bg-indigo-500/20 transition shadow-sm">
                            <i class="fa-solid fa-passport text-lg"></i>
                        </div>
                    @else
                        <span class="text-xs font-bold text-slate-400">تەواوکراوی ئەمڕۆی بەشەکەت</span>
                        <div class="w-11 h-11 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 flex items-center justify-center group-hover:scale-110 group-hover:bg-emerald-500/20 transition shadow-sm">
                            <i class="fa-solid fa-circle-check text-lg"></i>
                        </div>
                    @endif
                </div>
                <div class="mt-3 flex items-baseline justify-between">
                    <div class="text-2xl sm:text-3xl font-black font-mono tracking-tight {{ $activeRole === 'cashier' ? 'text-amber-400' : 'text-emerald-400' }}">
                        @if($activeRole === 'inspector')
                            {{ number_format($todayInspectedCount) }}
                        @elseif($activeRole === 'auditor')
                            {{ number_format($todayAuditedCount) }}
                        @elseif($activeRole === 'cashier')
                            {{ number_format($todayPaidCount) }}
                        @elseif($activeRole === 'booklet')
                            {{ number_format($todayBookletsCount) }}
                        @else
                            {{ number_format($todayDataEntryCount) }}
                        @endif
                    </div>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                        ئەمڕۆ
                    </span>
                </div>
                <div class="mt-2 pt-2 border-t border-slate-800/80 flex items-center justify-between text-[11px] text-slate-400">
                    @if($activeRole === 'cashier')
                        <span>داهاتی وەرگیراوی ئەمڕۆ:</span>
                        <span class="text-emerald-300 font-bold font-mono">{{ number_format($todayIncome) }} د.ع</span>
                    @else
                        <span>دۆخی جێبەجێکردن:</span>
                        <span class="text-emerald-300 font-bold">پەسەندکراوی ئەمڕۆ</span>
                    @endif
                </div>
            </div>

            <!-- Today Card 3: Pending Queue for Your Desk Today -->
            <div class="bg-slate-900/90 border border-slate-800 p-5 rounded-2xl shadow-xl hover:border-amber-500/40 transition group">
                <div class="flex items-center justify-between">
                    @if($activeRole === 'inspector')
                        <span class="text-xs font-bold text-slate-400">چاوەڕوانی کەشف و تەخمین</span>
                        <div class="w-11 h-11 rounded-2xl bg-orange-500/10 border border-orange-500/20 text-orange-400 flex items-center justify-center group-hover:scale-110 group-hover:bg-orange-500/20 transition shadow-sm">
                            <i class="fa-solid fa-car-side text-lg"></i>
                        </div>
                    @elseif($activeRole === 'auditor')
                        <span class="text-xs font-bold text-slate-400">چاوەڕوانی وردبینی ژمێریاری</span>
                        <div class="w-11 h-11 rounded-2xl bg-purple-500/10 border border-purple-500/20 text-purple-400 flex items-center justify-center group-hover:scale-110 group-hover:bg-purple-500/20 transition shadow-sm">
                            <i class="fa-solid fa-file-signature text-lg"></i>
                        </div>
                    @elseif($activeRole === 'cashier')
                        <span class="text-xs font-bold text-slate-400">چاوەڕوانی وەرگرتنی پارە</span>
                        <div class="w-11 h-11 rounded-2xl bg-amber-500/10 border border-amber-500/20 text-amber-400 flex items-center justify-center group-hover:scale-110 group-hover:bg-amber-500/20 transition shadow-sm">
                            <i class="fa-solid fa-cash-register text-lg"></i>
                        </div>
                    @elseif($activeRole === 'booklet')
                        <span class="text-xs font-bold text-slate-400">چاوەڕوانی چاپی دەفتەر</span>
                        <div class="w-11 h-11 rounded-2xl bg-sky-500/10 border border-sky-500/20 text-sky-400 flex items-center justify-center group-hover:scale-110 group-hover:bg-sky-500/20 transition shadow-sm">
                            <i class="fa-solid fa-print text-lg"></i>
                        </div>
                    @else
                        <span class="text-xs font-bold text-slate-400">چاوەڕوانی لە نۆرەدا</span>
                        <div class="w-11 h-11 rounded-2xl bg-amber-500/10 border border-amber-500/20 text-amber-400 flex items-center justify-center group-hover:scale-110 group-hover:bg-amber-500/20 transition shadow-sm">
                            <i class="fa-solid fa-hourglass-half text-lg"></i>
                        </div>
                    @endif
                </div>
                <div class="mt-3 flex items-baseline justify-between">
                    <div class="text-2xl sm:text-3xl font-black text-amber-400 font-mono tracking-tight">
                        @if($activeRole === 'inspector')
                            {{ number_format($todayPendingInspection) }}
                        @elseif($activeRole === 'auditor')
                            {{ number_format($todayPendingAudit) }}
                        @elseif($activeRole === 'cashier')
                            {{ number_format($todayPendingPayment) }}
                        @elseif($activeRole === 'booklet')
                            {{ number_format($todayPendingBooklet) }}
                        @else
                            {{ number_format($todayPendingInspection) }}
                        @endif
                    </div>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-amber-500/20 text-amber-300 border border-amber-500/30">
                        لە نۆرەدا
                    </span>
                </div>
                <div class="mt-2 pt-2 border-t border-slate-800/80 flex items-center justify-between text-[11px] text-slate-400">
                    <span>قۆناغی ئێستا:</span>
                    <span class="text-amber-300 font-bold">ئامادەیە بۆ ڕاییبوون</span>
                </div>
            </div>

            <!-- Today Card 4: Today's Completed Booklets Across Customs -->
            <div class="bg-slate-900/90 border border-slate-800 p-5 rounded-2xl shadow-xl hover:border-indigo-500/40 transition group">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-400">دەفتەری چاپکراوی ئەمڕۆ</span>
                    <div class="w-11 h-11 rounded-2xl bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 flex items-center justify-center group-hover:scale-110 group-hover:bg-indigo-500/20 transition shadow-sm">
                        <i class="fa-solid fa-book-bookmark text-lg"></i>
                    </div>
                </div>
                <div class="mt-3 flex items-baseline justify-between">
                    <div class="text-2xl sm:text-3xl font-black text-indigo-300 font-mono tracking-tight">
                        {{ number_format($todayBookletsCount) }}
                    </div>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-indigo-500/20 text-indigo-300 border border-indigo-500/30">
                        ئەمڕۆ
                    </span>
                </div>
                <div class="mt-2 pt-2 border-t border-slate-800/80 flex items-center justify-between text-[11px] text-slate-400">
                    <span>مامەڵەی گەڕێنراوە:</span>
                    @if($returnedCount > 0)
                        <span class="text-rose-400 font-bold">{{ $returnedCount }} مامەڵە</span>
                    @else
                        <span class="text-emerald-400 font-bold">هیچ نییە</span>
                    @endif
                </div>
            </div>
        @endif
    </div>

    <!-- ========================================================================= -->
    <!-- 3B. TODAY-ONLY LIVE PIPELINE OVERVIEW (VISIBLE TO ALL ROLES)              -->
    <!-- ========================================================================= -->
    <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-4 shadow-xl">
        <div class="flex items-center justify-between flex-wrap gap-2 mb-3">
            <h3 class="text-xs sm:text-sm font-black text-white flex items-center gap-2">
                <i class="fa-solid fa-diagram-project text-sky-400"></i>
                <span>ڕەوتی مامەڵەکانی ئەمڕۆ (هەر قۆناغێک چەندی تێدایە)</span>
            </h3>
            <div class="flex items-center gap-2 flex-wrap">
                @if(($todayAdminCancelledCount ?? 0) > 0)
                    <span class="text-[11px] font-black px-2.5 py-0.5 rounded-full bg-rose-500/20 text-rose-300 border border-rose-500/40">
                        {{ $todayAdminCancelledCount }} هەڵوەشاوە
                    </span>
                @endif
                <span class="text-[11px] font-mono font-bold px-2.5 py-0.5 rounded-full bg-sky-500/15 text-sky-300 border border-sky-500/30">
                    تەنها ئەمڕۆ: {{ now()->format('Y-m-d') }}
                </span>
            </div>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-2.5 text-center">
            <div class="p-2.5 rounded-xl bg-slate-950/80 border border-slate-800">
                <span class="block text-[10px] font-bold text-slate-400">١. داتائەنتەری ئەمڕۆ</span>
                <span class="block text-lg font-black text-sky-400 font-mono mt-0.5">{{ number_format($todayDataEntryCount) }}</span>
            </div>
            <div class="p-2.5 rounded-xl bg-slate-950/80 border border-orange-500/30">
                <span class="block text-[10px] font-bold text-orange-300">٢. چاوەڕێی تەخمین</span>
                <span class="block text-lg font-black text-orange-400 font-mono mt-0.5">{{ number_format($todayPendingInspection) }}</span>
            </div>
            <div class="p-2.5 rounded-xl bg-slate-950/80 border border-purple-500/30">
                <span class="block text-[10px] font-bold text-purple-300">٣. چاوەڕێی وردبینی</span>
                <span class="block text-lg font-black text-purple-400 font-mono mt-0.5">{{ number_format($todayPendingAudit) }}</span>
            </div>
            <div class="p-2.5 rounded-xl bg-slate-950/80 border border-amber-500/30">
                <span class="block text-[10px] font-bold text-amber-300">٤. چاوەڕێی پارەدان</span>
                <span class="block text-lg font-black text-amber-400 font-mono mt-0.5">{{ number_format($todayPendingPayment) }}</span>
            </div>
            <div class="p-2.5 rounded-xl bg-slate-950/80 border border-indigo-500/30">
                <span class="block text-[10px] font-bold text-indigo-300">٥. چاوەڕێی دەفتەر</span>
                <span class="block text-lg font-black text-indigo-400 font-mono mt-0.5">{{ number_format($todayPendingBooklet) }}</span>
            </div>
            <div class="p-2.5 rounded-xl bg-slate-950/80 border border-teal-500/30">
                <span class="block text-[10px] font-bold text-teal-300">٦. چاوەڕێی ئەرشیف</span>
                <span class="block text-lg font-black text-teal-400 font-mono mt-0.5">{{ number_format($todayPendingSubmit) }}</span>
            </div>
            <div class="p-2.5 rounded-xl bg-slate-950/80 border border-emerald-500/30">
                <span class="block text-[10px] font-bold text-emerald-300">٧. ئەرشیفکراوی ئەمڕۆ</span>
                <span class="block text-lg font-black text-emerald-400 font-mono mt-0.5">{{ number_format($todayArchivedCount) }}</span>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- 4. CASHIER WORKSTATION & ACCOUNTING 66 SEARCH/PRINT STATION -->
    <!-- ========================================================================= -->
    @if($activeRole === 'cashier')
        <div class="bg-gradient-to-r from-amber-950/40 via-slate-900 to-slate-900 border-2 border-amber-500/40 rounded-3xl p-5 shadow-2xl space-y-4">
            <div class="flex items-center justify-between flex-wrap gap-3 border-b border-amber-500/20 pb-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-amber-500/20 text-amber-400 flex items-center justify-center text-lg font-black border border-amber-500/30 shadow-sm">
                        <i class="fa-solid fa-file-invoice-dollar"></i>
                    </div>
                    <div>
                        <h2 class="text-base sm:text-lg font-black text-white flex items-center gap-2">
                            <span>وێستگەی ژمێریار و چاپی محاسبة ٦٦ بۆ هەموو کاتەکان</span>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] bg-amber-500/20 text-amber-300 border border-amber-500/30 font-bold">ژمێریاری و پارەدان</span>
                        </h2>
                        <p class="text-xs text-slate-400">
                            گەڕانی خێرا لە نێوان پسوولە و مامەڵەکان و چاپی دەستبەجێی فۆڕمی فەرمی محاسبة ٦٦ بۆ هەر بەروارێک.
                        </p>
                    </div>
                </div>

                <!-- Daily Revenue Snapshot Pill -->
                <div class="flex items-center gap-3 bg-slate-950/90 px-4 py-2 rounded-2xl border border-amber-500/30 shadow-inner">
                    <div class="text-right">
                        <span class="text-[10px] text-amber-300 font-bold block">وەرگرتنی پارەی ئەمڕۆ</span>
                        <span class="text-base sm:text-lg font-black font-mono text-emerald-400 leading-tight">
                            {{ number_format($todayIncome) }} <span class="text-xs text-slate-400 font-normal">د.ع</span>
                        </span>
                    </div>
                    <div class="h-8 w-px bg-slate-800"></div>
                    <div class="text-right">
                        <span class="text-[10px] text-slate-400 font-medium block">وەسڵی ۳۷/أ بڕاو</span>
                        <span class="text-base font-black font-mono text-white leading-tight">{{ $todayPaidCount }}</span>
                    </div>
                </div>
            </div>

            <!-- Accounting 66 Direct Filter and Search Bar -->
            <form action="{{ route('reports.accounting_66') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end bg-slate-950/70 p-4 rounded-2xl border border-slate-800">
                <div class="md:col-span-4 space-y-1">
                    <label class="block text-xs font-bold text-slate-300">
                        <i class="fa-solid fa-magnifying-glass text-amber-400 ml-1"></i>
                        گەڕان بەپێی ژمارەی پسوولەی ۳۷/أ، بارکۆد، تابلۆ، یان ناو:
                    </label>
                    <input type="text" name="search" placeholder="وەک: 1040 یان 2611030001..." 
                           class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400">
                </div>

                <div class="md:col-span-3 space-y-1">
                    <label class="block text-xs font-bold text-slate-300">لە بەرواری:</label>
                    <input type="date" name="date_from" value="{{ today()->format('Y-m-d') }}" 
                           class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-amber-400">
                </div>

                <div class="md:col-span-3 space-y-1">
                    <label class="block text-xs font-bold text-slate-300">بۆ بەرواری:</label>
                    <input type="date" name="date_to" value="{{ today()->format('Y-m-d') }}" 
                           class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-amber-400">
                </div>

                <div class="md:col-span-2 flex items-center gap-2">
                    <button type="submit" class="w-full py-2.5 bg-gradient-to-r from-amber-600 to-amber-500 hover:from-amber-500 hover:to-amber-400 text-white font-black text-xs rounded-xl shadow-lg shadow-amber-600/30 transition flex items-center justify-center gap-1.5 active:scale-95">
                        <i class="fa-solid fa-print text-xs"></i>
                        <span>کردنەوە و چاپی ٦٦</span>
                    </button>
                </div>
            </form>

            <!-- Quick Action Preset Buttons for Accounting 66 -->
            <div class="flex items-center justify-between flex-wrap gap-2 text-xs pt-1">
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="text-slate-400 font-bold">فلتەری خێرا:</span>
                    <a href="{{ route('reports.accounting_66', ['date_from' => today()->format('Y-m-d'), 'date_to' => today()->format('Y-m-d')]) }}" class="px-2.5 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 transition font-bold">
                        محاسبة ٦٦ ی ئەمڕۆ
                    </a>
                    <a href="{{ route('reports.accounting_66', ['date_from' => today()->subDay()->format('Y-m-d'), 'date_to' => today()->subDay()->format('Y-m-d')]) }}" class="px-2.5 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 transition font-bold">
                        دوێنێ
                    </a>
                    <a href="{{ route('reports.accounting_66', ['date_from' => today()->startOfMonth()->format('Y-m-d'), 'date_to' => today()->format('Y-m-d')]) }}" class="px-2.5 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 transition font-bold">
                        ئەم مانگە
                    </a>
                    <a href="{{ route('reports.accounting_66') }}" class="px-2.5 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 transition font-bold">
                        سەرجەم کاتەکان
                    </a>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('reports.accounting_66.export') }}" class="px-3 py-1 rounded-lg bg-indigo-600/30 hover:bg-indigo-600/50 text-indigo-200 border border-indigo-500/40 transition font-bold flex items-center gap-1">
                        <i class="fa-solid fa-file-excel text-xs"></i>
                        <span>داگرتنی داتا (CSV)</span>
                    </a>
                </div>
            </div>

            <!-- Pending Payments Queue Waiting for Cashier -->
            @if(isset($pendingPaymentList) && $pendingPaymentList->count() > 0)
                <div class="pt-2 border-t border-amber-500/20 space-y-2">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-extrabold text-amber-300 flex items-center gap-1.5">
                            <i class="fa-solid fa-clock-rotate-left"></i>
                            <span>مامەڵەکانی چاوەڕوانی وەرگرتنی پارە ({{ $pendingPayment }} مامەڵە لە نۆرەدا):</span>
                        </span>
                        @if(auth()->check() && (auth()->user()->isAdmin() || auth()->user()->role === 'archiver'))
                            <a href="{{ route('transactions.index', ['stage' => 'payment']) }}" class="text-amber-400 hover:underline font-bold">
                                بینینی تەواوی نۆرەکە &larr;
                            </a>
                        @endif
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5">
                        @foreach($pendingPaymentList->take(4) as $pTx)
                            @php
                                $pLinked = $pTx->getLinkedPledgeOrParent();
                                $pHasLinked = $pLinked && !$pLinked->is_paid;
                                $pTotal = $pTx->total_pay + ($pHasLinked ? $pLinked->total_pay : 0);
                            @endphp
                            <div class="bg-slate-950 p-3 rounded-xl border border-amber-500/30 flex items-center justify-between text-xs gap-2 shadow-sm">
                                <div class="min-w-0">
                                    <span class="font-mono text-sky-400 font-bold block">{{ $pTx->barcode }}</span>
                                    <span class="font-bold text-white block truncate">{{ $pTx->visitor_name }}</span>
                                    <span class="font-mono text-emerald-400 font-black block mt-0.5">
                                        {{ number_format($pTotal) }} د.ع
                                        @if($pHasLinked)
                                            <span class="text-[9px] text-amber-400 font-sans font-bold">(کۆی ۲ مامەڵە)</span>
                                        @endif
                                    </span>
                                </div>
                                <a href="{{ route('transactions.show', $pTx->id) }}" class="px-3 py-1.5 bg-amber-600 hover:bg-amber-500 text-white font-black text-xs rounded-lg shadow shrink-0 transition flex items-center gap-1">
                                    <i class="fa-solid fa-cash-register text-[10px]"></i>
                                    <span>وەرگرتن</span>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    @endif

    <!-- ========================================================================= -->
    <!-- 5. ARCHIVER & SUBMIT WORKSTATION: FULL BOOKLET STATISTICS (NO MONEY!) -->
    <!-- ========================================================================= -->
    @if($activeRole === 'archiver')
        <div class="bg-gradient-to-r from-teal-950/40 via-slate-900 to-indigo-950/40 border-2 border-teal-500/40 rounded-3xl p-5 shadow-2xl space-y-4">
            <div class="flex items-center justify-between flex-wrap gap-3 border-b border-teal-500/20 pb-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-teal-500/20 text-teal-400 flex items-center justify-center text-lg font-black border border-teal-500/30 shadow-sm">
                        <i class="fa-solid fa-box-archive"></i>
                    </div>
                    <div>
                        <h2 class="text-base sm:text-lg font-black text-white flex items-center gap-2">
                            <span>وێستگەی کارمەندی ئەرشیف و سەپمیت • ئاماری دەفتەرەکان</span>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] bg-teal-500/20 text-teal-300 border border-teal-500/30 font-bold">بێ پارە • Volume Only</span>
                        </h2>
                        <p class="text-xs text-slate-400">
                            ئاماری وردی سەرجەم جۆرەکانی دەفتەر بەپێی بەروار و بۆکس فایل بەبێ پیشاندانی داتای دارایی.
                        </p>
                    </div>
                </div>

                <!-- Archiver Daily Activity Pill -->
                <div class="flex items-center gap-3 bg-slate-950/90 px-4 py-2 rounded-2xl border border-teal-500/30 shadow-inner">
                    <div class="text-right">
                        <span class="text-[10px] text-teal-300 font-bold block">ئەرشیفکراوی ئەمڕۆ</span>
                        <span class="text-base sm:text-lg font-black font-mono text-teal-300 leading-tight">
                            {{ $todayArchivedCount }} <span class="text-xs text-slate-400 font-normal">مامەڵە</span>
                        </span>
                    </div>
                    <div class="h-8 w-px bg-slate-800"></div>
                    <div class="text-right">
                        <span class="text-[10px] text-slate-400 font-medium block">چاوەڕوانی سەپمیت</span>
                        <span class="text-base font-black font-mono text-amber-400 leading-tight">{{ $pendingSubmit }}</span>
                    </div>
                </div>
            </div>

            <!-- Universal Search, Transaction Type & Date Range Filter Console -->
            @php
                $hasCustomDate   = !empty($archiverFrom) || !empty($archiverTo);
                $hasArchiverSearch = !empty($archiverSearch);
                $hasArchiverType   = !empty($archiverType);
                $hasAnyArchiverFilter = $hasCustomDate || $hasArchiverSearch || $hasArchiverType;
                $preserveParams = array_filter([
                    'archiver_search' => $archiverSearch ?? '',
                    'archiver_type'   => $archiverType ?? '',
                ], fn($v) => $v !== '' && $v !== null);
            @endphp
            <form action="{{ route('dashboard') }}" method="GET" class="relative overflow-hidden rounded-2xl border-2 border-teal-500/45 bg-gradient-to-br from-slate-900 via-teal-950/35 to-slate-950 p-4 sm:p-5 shadow-2xl shadow-teal-950/40 space-y-4">
                <input type="hidden" name="view" value="{{ $activeRole }}">
                <input type="hidden" name="archiver_filter" value="{{ $archiverFilter ?? 'today' }}">

                <!-- Search Console Header & Quick Scope Hints -->
                <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-teal-500/20">
                    <div class="flex items-center gap-2.5">
                        <span class="w-9 h-9 rounded-xl bg-gradient-to-tr from-teal-500 to-cyan-500 text-slate-950 flex items-center justify-center text-base shadow-lg shadow-teal-500/30 shrink-0">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </span>
                        <div>
                            <h3 class="text-sm sm:text-base font-black text-white">ناوەندی گەڕانی گشتگیر و فلتەرکردن</h3>
                            <p class="text-[11px] text-teal-300/90 font-semibold">بە خێرایی لەناو سەرجەم مامەڵە ئەرشیفکراوەکاندا بگەڕێ</p>
                        </div>
                    </div>

                    <div class="hidden md:flex items-center gap-1.5 flex-wrap text-[10px] font-bold">
                        <span class="px-2 py-0.5 rounded-md bg-teal-500/15 text-teal-200 border border-teal-500/30">ژ. دەفتەر</span>
                        <span class="px-2 py-0.5 rounded-md bg-sky-500/15 text-sky-200 border border-sky-500/30">تابلۆ و ئۆتۆمبێل</span>
                        <span class="px-2 py-0.5 rounded-md bg-amber-500/15 text-amber-200 border border-amber-500/30">شاسی (VIN)</span>
                        <span class="px-2 py-0.5 rounded-md bg-emerald-500/15 text-emerald-200 border border-emerald-500/30">ناو و مۆبایل</span>
                        <span class="px-2 py-0.5 rounded-md bg-indigo-500/15 text-indigo-200 border border-indigo-500/30">بۆکس و بارکۆد</span>
                    </div>
                </div>

                <!-- Row 1: Labeled Universal Search + Transaction Type + Action Buttons -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-3 items-end">
                    <div class="lg:col-span-6 space-y-1.5">
                        <label class="text-[11px] font-black text-teal-300 flex items-center gap-1.5">
                            <i class="fa-solid fa-keyboard text-[10px]"></i>
                            <span>وشە یان ژمارەی گەڕان</span>
                        </label>
                        <div class="relative">
                            <i class="fa-solid fa-magnifying-glass absolute right-3.5 top-1/2 -translate-y-1/2 text-teal-400 text-sm"></i>
                            <input type="text"
                                   name="archiver_search"
                                   value="{{ $archiverSearch ?? '' }}"
                                   placeholder="ژمارەی دەفتەر، تابلۆ، ئۆتۆمبێل، شاسی، ناو، مۆبایل، بۆکس..."
                                   class="w-full bg-slate-950/90 border-2 border-teal-500/40 focus:border-teal-400 rounded-xl pr-10 pl-3 py-2.5 text-sm font-bold text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-teal-500/25 shadow-inner">
                        </div>
                    </div>

                    <div class="lg:col-span-4 space-y-1.5">
                        <label class="text-[11px] font-black text-sky-300 flex items-center gap-1.5">
                            <i class="fa-solid fa-layer-group text-[10px]"></i>
                            <span>فلتەر بەگوێرەی جۆری مامەڵە</span>
                        </label>
                        <div class="relative">
                            <i class="fa-solid fa-folder-tree absolute right-3.5 top-1/2 -translate-y-1/2 text-sky-400 text-xs pointer-events-none"></i>
                            <select name="archiver_type" class="w-full bg-slate-950/90 border-2 border-slate-700 focus:border-teal-400 rounded-xl pr-10 pl-3 py-2.5 text-sm font-bold text-white focus:outline-none">
                                <option value="">هەموو جۆرەکانی مامەڵە</option>
                                @foreach($allTxTypes as $t)
                                    @php
                                        $tName = trim(str_replace(['(نوێ)', '（نوێ）', '( نوێ )', 'نوێ'], '', $t->name_kurdish ?? '-'));
                                    @endphp
                                    <option value="{{ $t->id }}" {{ (string)($archiverType ?? '') === (string)$t->id ? 'selected' : '' }}>
                                        {{ $tName }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="lg:col-span-2 flex items-center gap-2">
                        <button type="submit" class="flex-1 py-2.5 px-4 bg-gradient-to-r from-teal-500 to-cyan-600 hover:from-teal-400 hover:to-cyan-500 text-slate-950 font-black text-sm rounded-xl shadow-lg shadow-teal-500/25 transition flex items-center justify-center gap-2 active:scale-95">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <span>گەڕان</span>
                        </button>

                        @if($hasAnyArchiverFilter)
                            <a href="{{ route('dashboard', ['view' => $activeRole, 'archiver_filter' => 'today']) }}"
                               class="py-2.5 px-3 bg-rose-950/70 hover:bg-rose-600 text-rose-200 hover:text-white border border-rose-500/40 rounded-xl text-xs font-black transition flex items-center justify-center shrink-0"
                               title="سڕینەوەی هەموو فلتەرەکان">
                                <i class="fa-solid fa-rotate-left"></i>
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Row 2: Quick Time Presets + Custom Date Range -->
                <div class="flex flex-col xl:flex-row items-stretch xl:items-center justify-between gap-2.5 pt-3 border-t border-slate-800/90">
                    <div class="flex items-center gap-2 flex-wrap text-xs">
                        <span class="text-slate-300 font-bold flex items-center gap-1.5">
                            <i class="fa-regular fa-clock text-teal-400"></i>
                            <span>ماوەی کات:</span>
                        </span>
                        <div class="inline-flex flex-wrap items-center gap-1 bg-slate-950/90 p-1 rounded-xl border border-slate-800">
                            <a href="{{ route('dashboard', array_merge(['view' => $activeRole, 'archiver_filter' => 'today'], $preserveParams)) }}"
                               class="px-3 py-1.5 rounded-lg font-bold transition {{ ($archiverFilter ?? 'today') === 'today' && !$hasCustomDate ? 'bg-teal-600 text-white shadow' : 'text-slate-300 hover:text-white hover:bg-slate-800' }}">
                                ئەمڕۆ
                            </a>
                            <a href="{{ route('dashboard', array_merge(['view' => $activeRole, 'archiver_filter' => 'week'], $preserveParams)) }}"
                               class="px-3 py-1.5 rounded-lg font-bold transition {{ ($archiverFilter ?? '') === 'week' && !$hasCustomDate ? 'bg-teal-600 text-white shadow' : 'text-slate-300 hover:text-white hover:bg-slate-800' }}">
                                ئەم هەفتەیە
                            </a>
                            <a href="{{ route('dashboard', array_merge(['view' => $activeRole, 'archiver_filter' => 'month'], $preserveParams)) }}"
                               class="px-3 py-1.5 rounded-lg font-bold transition {{ ($archiverFilter ?? '') === 'month' && !$hasCustomDate ? 'bg-teal-600 text-white shadow' : 'text-slate-300 hover:text-white hover:bg-slate-800' }}">
                                ئەم مانگە
                            </a>
                            <a href="{{ route('dashboard', array_merge(['view' => $activeRole, 'archiver_filter' => 'all'], $preserveParams)) }}"
                               class="px-3 py-1.5 rounded-lg font-bold transition {{ ($archiverFilter ?? '') === 'all' && !$hasCustomDate ? 'bg-teal-600 text-white shadow' : 'text-slate-300 hover:text-white hover:bg-slate-800' }}">
                                سەرجەم کاتەکان
                            </a>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 flex-wrap text-xs">
                        <span class="text-slate-300 font-bold">یان دیاریکردنی بەروار:</span>
                        <div class="flex items-center gap-1.5 bg-slate-950/90 border border-slate-700/80 rounded-xl px-3 py-1.5">
                            <span class="text-teal-400 font-bold">لە:</span>
                            <input type="date" name="from_date" value="{{ $archiverFrom ?? '' }}" style="color-scheme: dark;"
                                   class="bg-transparent text-xs text-white font-mono focus:outline-none">
                        </div>

                        <div class="flex items-center gap-1.5 bg-slate-950/90 border border-slate-700/80 rounded-xl px-3 py-1.5">
                            <span class="text-teal-400 font-bold">بۆ:</span>
                            <input type="date" name="to_date" value="{{ $archiverTo ?? '' }}" style="color-scheme: dark;"
                                   class="bg-transparent text-xs text-white font-mono focus:outline-none">
                        </div>

                        <button type="submit" class="px-3.5 py-1.5 bg-slate-800 hover:bg-teal-600 text-teal-300 hover:text-white border border-teal-500/40 font-bold rounded-xl transition">
                            جێبەجێکردن
                        </button>
                    </div>
                </div>
            </form>

            <!-- Booklet Statistics by Type Breakdown Grid (STRICTLY NO MONEY) -->
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
                @foreach($allTxTypes as $type)
                    @php
                        $cleanTypeName = trim(str_replace(['(نوێ)', '（نوێ）', '( نوێ )', 'نوێ'], '', $type->name_kurdish ?? '-'));
                        $countForType = $archiverCountsRaw[$type->id] ?? 0;
                    @endphp
                    <a href="{{ route('dashboard', array_merge(['view' => $activeRole, 'archiver_filter' => $archiverFilter ?? 'today', 'from_date' => $archiverFrom, 'to_date' => $archiverTo, 'archiver_search' => $archiverSearch, 'archiver_type' => $type->id])) }}"
                       class="bg-slate-950 p-3.5 rounded-2xl border {{ (string)($archiverType ?? '') === (string)$type->id ? 'border-teal-400 ring-2 ring-teal-500/30' : 'border-slate-800 hover:border-teal-500/50' }} transition text-right space-y-1 shadow-sm block">
                        <span class="text-[11px] font-bold text-slate-300 block truncate" title="{{ $type->name_kurdish }}">
                            {{ $cleanTypeName }}
                        </span>
                        <div class="flex items-baseline justify-between pt-1">
                            <span class="text-xl sm:text-2xl font-black font-mono text-teal-400">{{ number_format($countForType) }}</span>
                            <span class="text-[10px] text-slate-500 font-sans">مامەڵە</span>
                        </div>
                    </a>
                @endforeach
            </div>

            <!-- Matching Archived Transactions Results Table (Strictly NO MONEY, shown when searching/filtering) -->
            @if(isset($archiverResults) && ($hasAnyArchiverFilter))
                <div class="bg-slate-950/90 border border-teal-500/30 rounded-2xl overflow-hidden shadow-lg">
                    <div class="px-4 py-2.5 bg-slate-900/90 border-b border-slate-800 flex items-center justify-between text-xs">
                        <span class="font-black text-teal-300 flex items-center gap-2">
                            <i class="fa-solid fa-table-list"></i>
                            <span>ئەنجامی گەڕان و فلتەر ({{ $archiverResults->count() }} لە {{ number_format($archiverTotalCount) }} مامەڵە)</span>
                        </span>
                        <span class="text-[11px] text-slate-400">بێ داتای دارایی</span>
                    </div>

                    @if($archiverResults->isEmpty())
                        <div class="p-6 text-center text-xs text-slate-400">
                            هیچ مامەڵەیەکی ئەرشیفکراو نەدۆزرایەوە بۆ ئەم گەڕانە.
                        </div>
                    @else
                        @php
                            $archiverHighlight = function ($value, $query) {
                                $text = (string) ($value ?? '');
                                if ($text === '' || trim((string) $query) === '') {
                                    return e($text);
                                }
                                $norm = strtr(trim((string) $query), [
                                    '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
                                    '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
                                    '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
                                    '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
                                ]);
                                $ku = str_replace(['ك', 'ي', 'ى'], ['ک', 'ی', 'ی'], $norm);
                                $ar = str_replace(['ک', 'ی'], ['ك', 'ي'], $norm);
                                $variants = array_values(array_unique(array_filter([trim((string)$query), $norm, $ku, $ar])));
                                $pattern = '/(' . implode('|', array_map(fn($v) => preg_quote(e($v), '/'), $variants)) . ')/iu';
                                return preg_replace($pattern, '<mark class="bg-amber-400/35 text-amber-200 px-1 rounded font-black ring-1 ring-amber-400/60">$1</mark>', e($text));
                            };
                        @endphp
                        <div class="overflow-x-auto">
                            <table class="w-full text-right text-xs text-slate-200">
                                <thead class="bg-slate-900/80 text-slate-400 text-[11px] border-b border-slate-800">
                                    <tr>
                                        <th class="p-2.5">بارکۆد</th>
                                        <th class="p-2.5">جۆری مامەڵە</th>
                                        <th class="p-2.5">خاوەن مامەڵە</th>
                                        <th class="p-2.5">مۆبایل</th>
                                        <th class="p-2.5">ئۆتۆمبێل و تابلۆ</th>
                                        <th class="p-2.5">ژ. شاسی (VIN)</th>
                                        <th class="p-2.5">ژ. دەفتەر</th>
                                        <th class="p-2.5">بۆکس فایل</th>
                                        <th class="p-2.5 text-center">کردار</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-800/70">
                                    @foreach($archiverResults as $arTx)
                                        @php
                                            $boxText = trim(
                                                ($arTx->NO_boxfile ? 'ب: ' . $arTx->NO_boxfile : '') .
                                                ($arTx->NO_boxfile_puchal ? ' (پ: ' . $arTx->NO_boxfile_puchal . ')' : '')
                                            ) ?: '-';
                                        @endphp
                                        <tr class="hover:bg-slate-800/40 transition">
                                            <td class="p-2.5 font-mono font-bold text-sky-400">{!! $archiverHighlight($arTx->barcode, $archiverSearch ?? '') !!}</td>
                                            <td class="p-2.5 font-bold text-slate-200">{{ trim(str_replace(['(نوێ)', '（نوێ）', '( نوێ )', 'نوێ'], '', $arTx->transactionType->name_kurdish ?? '-')) }}</td>
                                            <td class="p-2.5 font-bold text-white">{!! $archiverHighlight($arTx->visitor_name, $archiverSearch ?? '') !!}</td>
                                            <td class="p-2.5 font-mono text-emerald-400" dir="ltr">{!! $archiverHighlight($arTx->phone_number ?: '-', $archiverSearch ?? '') !!}</td>
                                            <td class="p-2.5">
                                                <span class="font-bold text-slate-200">{!! $archiverHighlight($arTx->carMake->name_kurdish ?? '-', $archiverSearch ?? '') !!}</span>
                                                <span class="font-mono text-[11px] text-sky-300 bg-slate-900 px-1.5 py-0.5 rounded border border-slate-700 mr-1" dir="ltr">{!! $archiverHighlight($arTx->plate_number, $archiverSearch ?? '') !!}</span>
                                            </td>
                                            <td class="p-2.5 font-mono text-[11px] text-amber-300 uppercase">{!! $archiverHighlight($arTx->chassis_number ?: '-', $archiverSearch ?? '') !!}</td>
                                            <td class="p-2.5 font-mono font-bold text-indigo-300">{!! $archiverHighlight($arTx->booklet_number ?: '-', $archiverSearch ?? '') !!}</td>
                                            <td class="p-2.5 font-mono text-teal-300">{!! $archiverHighlight($boxText, $archiverSearch ?? '') !!}</td>
                                            <td class="p-2.5 text-center">
                                                <a href="{{ route('transactions.show', $arTx->id) }}" class="px-2.5 py-1 bg-teal-600 hover:bg-teal-500 text-white rounded-lg font-bold transition inline-flex items-center gap-1">
                                                    <i class="fa-solid fa-eye text-[10px]"></i> بینین
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            @endif

            <!-- Grand Total Count for Archiver -->
            <div class="flex items-center justify-between bg-slate-950 px-4 py-2.5 rounded-2xl border border-slate-800 text-xs">
                <span class="font-bold text-slate-300 flex items-center gap-2">
                    <i class="fa-solid fa-chart-column text-teal-400"></i>
                    <span>کۆی گشتی سەرجەم دەفتەرە ئەرشیفکراوەکان لەم ماوەیەدا:</span>
                </span>
                <span class="font-mono font-black text-sm text-teal-300">{{ number_format($archiverTotalCount) }} مامەڵەی فەرمی</span>
            </div>

            <!-- Pending Archive List Ready for Boxfile Submission -->
            @if(isset($pendingSubmitList) && $pendingSubmitList->count() > 0)
                <div class="pt-2 border-t border-teal-500/20 space-y-2">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-extrabold text-teal-300 flex items-center gap-1.5">
                            <i class="fa-solid fa-clock-rotate-left"></i>
                            <span>چاوەڕوانی سەپمیت و ئەرشیف ({{ $pendingSubmit }} مامەڵە ئامادەن بۆ بۆکس فایل):</span>
                        </span>
                        <a href="{{ route('transactions.index', ['stage' => 'archive']) }}" class="text-teal-400 hover:underline font-bold">
                            بینینی تەواوی ئەرشیف &larr;
                        </a>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5">
                        @foreach($pendingSubmitList->take(4) as $sTx)
                            <div class="bg-slate-950 p-3 rounded-xl border border-teal-500/30 flex items-center justify-between text-xs gap-2 shadow-sm">
                                <div class="min-w-0">
                                    <span class="font-mono text-sky-400 font-bold block">{{ $sTx->barcode }}</span>
                                    <span class="font-bold text-white block truncate">{{ $sTx->visitor_name }}</span>
                                    <span class="text-[10px] text-slate-400 block truncate">{{ $sTx->carMake->name_kurdish ?? '' }}</span>
                                </div>
                                <a href="{{ route('transactions.show', $sTx->id) }}" class="px-3 py-1.5 bg-teal-600 hover:bg-teal-500 text-white font-black text-xs rounded-lg shadow shrink-0 transition flex items-center gap-1">
                                    <i class="fa-solid fa-check text-[10px]"></i>
                                    <span>سەپمیت</span>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    @endif

    <!-- ========================================================================= -->
    <!-- 6. VISUAL WORKFLOW PIPELINE (ADMIN & ARCHIVER ONLY) -->
    <!-- ========================================================================= -->
    @if($showAllTimeCards)
    <div class="bg-slate-900/90 border border-slate-800 p-5 rounded-2xl shadow-xl space-y-3">
        <div class="flex items-center justify-between flex-wrap gap-2">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-400 flex items-center justify-center font-bold text-sm">
                    <i class="fa-solid fa-bars-progress"></i>
                </div>
                <div>
                    <h3 class="text-sm font-extrabold text-white">هێڵی قۆناغەکانی ڕاییبوونی مامەڵە (Workflow Pipeline)</h3>
                    <p class="text-[11px] text-slate-400">ژمارەی ئەو مامەڵانەی ئێستا لە هەر قۆناغێکدا لە گومرگ چاوەڕێی جێبەجێکردنن</p>
                </div>
            </div>
            @if(auth()->check() && (auth()->user()->isAdmin() || auth()->user()->role === 'archiver'))
                <a href="{{ route('transactions.index') }}" class="text-xs font-bold text-sky-400 hover:text-sky-300">
                    خشتەی تەواوی مامەڵەکان &larr;
                </a>
            @endif
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 pt-1">
            @php
                $canViewAllTx = auth()->check() && (auth()->user()->isAdmin() || auth()->user()->role === 'archiver');
            @endphp
            
            <!-- Step 1: Inspection -->
            @if($canViewAllTx)
                <a href="{{ route('transactions.index', ['stage' => 'inspection']) }}" 
                   class="p-4 rounded-xl bg-slate-950/70 border border-slate-800 hover:border-orange-500/60 hover:bg-slate-800/50 transition group flex flex-col justify-between space-y-3 relative overflow-hidden">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-black text-orange-400 flex items-center gap-1.5">
                            <span class="w-5 h-5 rounded-full bg-orange-500/20 text-orange-400 flex items-center justify-center text-[10px] font-black">١</span>
                            <span>کەشف و تەخمین</span>
                        </span>
                        <i class="fa-solid fa-magnifying-glass text-slate-500 group-hover:text-orange-400 transition text-sm"></i>
                    </div>
                    <div class="flex items-end justify-between">
                        <div>
                            <div class="text-2xl font-black text-white font-mono">{{ $pendingInspection }}</div>
                            <span class="text-[10px] text-slate-400 block mt-0.5">پشکنین • ئەمڕۆ: <strong class="text-orange-400 font-mono">{{ $todayInspectedCount }}</strong></span>
                        </div>
                        <span class="px-2 py-0.5 rounded-lg text-[10px] font-bold bg-orange-500/10 text-orange-300 border border-orange-500/30 group-hover:bg-orange-500 group-hover:text-white transition">
                            چاوپێخشاندن
                        </span>
                    </div>
                    <div class="w-full bg-slate-800 h-1.5 rounded-full overflow-hidden">
                        <div class="bg-orange-500 h-full rounded-full" style="width: {{ $pendingInspection > 0 ? min(100, $pendingInspection * 10) : 0 }}%"></div>
                    </div>
                </a>
            @else
                <div class="p-4 rounded-xl bg-slate-950/70 border border-slate-800 flex flex-col justify-between space-y-3 relative overflow-hidden">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-black text-orange-400 flex items-center gap-1.5">
                            <span class="w-5 h-5 rounded-full bg-orange-500/20 text-orange-400 flex items-center justify-center text-[10px] font-black">١</span>
                            <span>کەشف و تەخمین</span>
                        </span>
                        <i class="fa-solid fa-magnifying-glass text-slate-500 text-sm"></i>
                    </div>
                    <div class="flex items-end justify-between">
                        <div>
                            <div class="text-2xl font-black text-white font-mono">{{ $pendingInspection }}</div>
                            <span class="text-[10px] text-slate-400 block mt-0.5">پشکنین • ئەمڕۆ: <strong class="text-orange-400 font-mono">{{ $todayInspectedCount }}</strong></span>
                        </div>
                        <span class="px-2 py-0.5 rounded-lg text-[10px] font-bold bg-orange-500/10 text-orange-300 border border-orange-500/30">
                            چاوەڕوان
                        </span>
                    </div>
                    <div class="w-full bg-slate-800 h-1.5 rounded-full overflow-hidden">
                        <div class="bg-orange-500 h-full rounded-full" style="width: {{ $pendingInspection > 0 ? min(100, $pendingInspection * 10) : 0 }}%"></div>
                    </div>
                </div>
            @endif

            <!-- Step 2: Audit -->
            @if($canViewAllTx)
                <a href="{{ route('transactions.index', ['stage' => 'audit']) }}" 
                   class="p-4 rounded-xl bg-slate-950/70 border border-slate-800 hover:border-purple-500/60 hover:bg-slate-800/50 transition group flex flex-col justify-between space-y-3 relative overflow-hidden">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-black text-purple-400 flex items-center gap-1.5">
                            <span class="w-5 h-5 rounded-full bg-purple-500/20 text-purple-400 flex items-center justify-center text-[10px] font-black">٢</span>
                            <span>وردبینی ژمێریاری</span>
                        </span>
                        <i class="fa-solid fa-clipboard-check text-slate-500 group-hover:text-purple-400 transition text-sm"></i>
                    </div>
                    <div class="flex items-end justify-between">
                        <div>
                            <div class="text-2xl font-black text-white font-mono">{{ $pendingAudit }}</div>
                            <span class="text-[10px] text-slate-400 block mt-0.5">وردبینی • ئەمڕۆ: <strong class="text-purple-400 font-mono">{{ $todayAuditedCount }}</strong></span>
                        </div>
                        <span class="px-2 py-0.5 rounded-lg text-[10px] font-bold bg-purple-500/10 text-purple-300 border border-purple-500/30 group-hover:bg-purple-500 group-hover:text-white transition">
                            چاوپێخشاندن
                        </span>
                    </div>
                    <div class="w-full bg-slate-800 h-1.5 rounded-full overflow-hidden">
                        <div class="bg-purple-500 h-full rounded-full" style="width: {{ $pendingAudit > 0 ? min(100, $pendingAudit * 10) : 0 }}%"></div>
                    </div>
                </a>
            @else
                <div class="p-4 rounded-xl bg-slate-950/70 border border-slate-800 flex flex-col justify-between space-y-3 relative overflow-hidden">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-black text-purple-400 flex items-center gap-1.5">
                            <span class="w-5 h-5 rounded-full bg-purple-500/20 text-purple-400 flex items-center justify-center text-[10px] font-black">٢</span>
                            <span>وردبینی ژمێریاری</span>
                        </span>
                        <i class="fa-solid fa-clipboard-check text-slate-500 text-sm"></i>
                    </div>
                    <div class="flex items-end justify-between">
                        <div>
                            <div class="text-2xl font-black text-white font-mono">{{ $pendingAudit }}</div>
                            <span class="text-[10px] text-slate-400 block mt-0.5">وردبینی • ئەمڕۆ: <strong class="text-purple-400 font-mono">{{ $todayAuditedCount }}</strong></span>
                        </div>
                        <span class="px-2 py-0.5 rounded-lg text-[10px] font-bold bg-purple-500/10 text-purple-300 border border-purple-500/30">
                            چاوەڕوان
                        </span>
                    </div>
                    <div class="w-full bg-slate-800 h-1.5 rounded-full overflow-hidden">
                        <div class="bg-purple-500 h-full rounded-full" style="width: {{ $pendingAudit > 0 ? min(100, $pendingAudit * 10) : 0 }}%"></div>
                    </div>
                </div>
            @endif

            <!-- Step 3: Cashier / Payment -->
            @if($canViewAllTx)
                <a href="{{ route('transactions.index', ['stage' => 'payment']) }}" 
                   class="p-4 rounded-xl bg-slate-950/70 border border-slate-800 hover:border-amber-500/60 hover:bg-slate-800/50 transition group flex flex-col justify-between space-y-3 relative overflow-hidden">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-black text-amber-400 flex items-center gap-1.5">
                            <span class="w-5 h-5 rounded-full bg-amber-500/20 text-amber-400 flex items-center justify-center text-[10px] font-black">٣</span>
                            <span>قاسە و پارەدان</span>
                        </span>
                        <i class="fa-solid fa-cash-register text-slate-500 group-hover:text-amber-400 transition text-sm"></i>
                    </div>
                    <div class="flex items-end justify-between">
                        <div>
                            <div class="text-2xl font-black text-white font-mono">{{ $pendingPayment }}</div>
                            <span class="text-[10px] text-slate-400 block mt-0.5">وەسڵی ۳۷/أ • ئەمڕۆ: <strong class="text-amber-400 font-mono">{{ $todayPaidCount }}</strong></span>
                        </div>
                        <span class="px-2 py-0.5 rounded-lg text-[10px] font-bold bg-amber-500/10 text-amber-300 border border-amber-500/30 group-hover:bg-amber-500 group-hover:text-white transition">
                            چاوپێخشاندن
                        </span>
                    </div>
                    <div class="w-full bg-slate-800 h-1.5 rounded-full overflow-hidden">
                        <div class="bg-amber-500 h-full rounded-full" style="width: {{ $pendingPayment > 0 ? min(100, $pendingPayment * 10) : 0 }}%"></div>
                    </div>
                </a>
            @else
                <div class="p-4 rounded-xl bg-slate-950/70 border border-slate-800 flex flex-col justify-between space-y-3 relative overflow-hidden">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-black text-amber-400 flex items-center gap-1.5">
                            <span class="w-5 h-5 rounded-full bg-amber-500/20 text-amber-400 flex items-center justify-center text-[10px] font-black">٣</span>
                            <span>قاسە و پارەدان</span>
                        </span>
                        <i class="fa-solid fa-cash-register text-slate-500 text-sm"></i>
                    </div>
                    <div class="flex items-end justify-between">
                        <div>
                            <div class="text-2xl font-black text-white font-mono">{{ $pendingPayment }}</div>
                            <span class="text-[10px] text-slate-400 block mt-0.5">وەسڵی ۳۷/أ • ئەمڕۆ: <strong class="text-amber-400 font-mono">{{ $todayPaidCount }}</strong></span>
                        </div>
                        <span class="px-2 py-0.5 rounded-lg text-[10px] font-bold bg-amber-500/10 text-amber-300 border border-amber-500/30">
                            چاوەڕوان
                        </span>
                    </div>
                    <div class="w-full bg-slate-800 h-1.5 rounded-full overflow-hidden">
                        <div class="bg-amber-500 h-full rounded-full" style="width: {{ $pendingPayment > 0 ? min(100, $pendingPayment * 10) : 0 }}%"></div>
                    </div>
                </div>
            @endif

            <!-- Step 4: Booklet Printing -->
            @if($canViewAllTx)
                <a href="{{ route('transactions.index', ['stage' => 'booklet']) }}" 
                   class="p-4 rounded-xl bg-slate-950/70 border border-slate-800 hover:border-sky-500/60 hover:bg-slate-800/50 transition group flex flex-col justify-between space-y-3 relative overflow-hidden">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-black text-sky-400 flex items-center gap-1.5">
                            <span class="w-5 h-5 rounded-full bg-sky-500/20 text-sky-400 flex items-center justify-center text-[10px] font-black">٤</span>
                            <span>چاپی دەفتەر</span>
                        </span>
                        <i class="fa-solid fa-print text-slate-500 group-hover:text-sky-400 transition text-sm"></i>
                    </div>
                    <div class="flex items-end justify-between">
                        <div>
                            <div class="text-2xl font-black text-white font-mono">{{ $pendingBooklet }}</div>
                            <span class="text-[10px] text-slate-400 block mt-0.5">دەفتەر • ئەمڕۆ: <strong class="text-sky-400 font-mono">{{ $todayBookletsCount }}</strong></span>
                        </div>
                        <span class="px-2 py-0.5 rounded-lg text-[10px] font-bold bg-sky-500/10 text-sky-300 border border-sky-500/30 group-hover:bg-sky-500 group-hover:text-white transition">
                            چاوپێخشاندن
                        </span>
                    </div>
                    <div class="w-full bg-slate-800 h-1.5 rounded-full overflow-hidden">
                        <div class="bg-sky-500 h-full rounded-full" style="width: {{ $pendingBooklet > 0 ? min(100, $pendingBooklet * 10) : 0 }}%"></div>
                    </div>
                </a>
            @else
                <div class="p-4 rounded-xl bg-slate-950/70 border border-slate-800 flex flex-col justify-between space-y-3 relative overflow-hidden">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-black text-sky-400 flex items-center gap-1.5">
                            <span class="w-5 h-5 rounded-full bg-sky-500/20 text-sky-400 flex items-center justify-center text-[10px] font-black">٤</span>
                            <span>چاپی دەفتەر</span>
                        </span>
                        <i class="fa-solid fa-print text-slate-500 text-sm"></i>
                    </div>
                    <div class="flex items-end justify-between">
                        <div>
                            <div class="text-2xl font-black text-white font-mono">{{ $pendingBooklet }}</div>
                            <span class="text-[10px] text-slate-400 block mt-0.5">دەفتەر • ئەمڕۆ: <strong class="text-sky-400 font-mono">{{ $todayBookletsCount }}</strong></span>
                        </div>
                        <span class="px-2 py-0.5 rounded-lg text-[10px] font-bold bg-sky-500/10 text-sky-300 border border-sky-500/30">
                            چاوەڕوان
                        </span>
                    </div>
                    <div class="w-full bg-slate-800 h-1.5 rounded-full overflow-hidden">
                        <div class="bg-sky-500 h-full rounded-full" style="width: {{ $pendingBooklet > 0 ? min(100, $pendingBooklet * 10) : 0 }}%"></div>
                    </div>
                </div>
            @endif

        </div>
    </div>
    @endif

    <!-- ========================================================================= -->
    <!-- 7. MAIN CONTENT SPLIT: RECENT TRANSACTIONS & AUDIT LOGS -->
    <!-- ========================================================================= -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        
        <!-- Top Full-Width: Recent Transactions Table (12 Cols) -->
        <div class="lg:col-span-12 bg-slate-900/90 border border-slate-800 rounded-2xl p-5 shadow-xl flex flex-col justify-between space-y-4">
            <div>
                <div class="flex items-center justify-between mb-4 flex-wrap gap-2">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-xl bg-sky-500/10 text-sky-400 flex items-center justify-center font-bold text-sm">
                            <i class="fa-solid fa-clock-rotate-left"></i>
                        </div>
                        <div>
                            <h3 class="text-base font-black text-white">دوایین مامەڵە تۆمارکراوەکان</h3>
                            <p class="text-[11px] text-slate-400">نوێترین جموجۆڵەکانی دەروازەی دەفتەری ئۆتۆمبێل</p>
                        </div>
                    </div>
                    @if(auth()->check() && (auth()->user()->isAdmin() || auth()->user()->role === 'archiver'))
                        <a href="{{ route('transactions.index') }}" class="text-xs text-sky-400 hover:text-sky-300 hover:underline font-bold flex items-center gap-1">
                            <span>بینینی هەموو مامەڵەکان</span>
                            <i class="fa-solid fa-arrow-left text-[10px]"></i>
                        </a>
                    @endif
                </div>

                <!-- Desktop Table View -->
                <div class="hidden sm:block overflow-x-auto rounded-xl border border-slate-800">
                    <table class="w-full text-right text-xs">
                        <thead class="bg-slate-950/80 text-slate-400 font-bold border-b border-slate-800">
                            <tr>
                                <th class="p-3">بارکۆد</th>
                                <th class="p-3">خاوەن مامەڵە / شۆفێر</th>
                                <th class="p-3">ژمارەی تابلۆ</th>
                                <th class="p-3">جۆری مامەڵە</th>
                                @if($canSeeMoney)
                                    <th class="p-3 text-center">بڕی پارە</th>
                                @else
                                    <th class="p-3 text-center">بەروار</th>
                                @endif
                                <th class="p-3 text-center">بارودۆخ</th>
                                <th class="p-3 text-center">کردار</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/60">
                            @forelse($recentTransactions as $tx)
                                @php
                                    $cleanTypeName = trim(str_replace(['(نوێ)', '（نوێ）', '( نوێ )', 'نوێ'], '', $tx->transactionType->name_kurdish ?? '-'));
                                @endphp
                                <tr class="hover:bg-slate-800/40 transition">
                                    <td class="p-3 font-mono font-bold text-sky-400 whitespace-nowrap">
                                        <div class="flex items-center gap-1.5">
                                            <i class="fa-solid fa-barcode text-slate-500 text-xs"></i>
                                            <span>{{ $tx->barcode }}</span>
                                        </div>
                                    </td>
                                    <td class="p-3 font-bold text-white whitespace-nowrap">
                                        <a href="{{ route('transactions.show', $tx->id) }}" class="hover:text-sky-400 transition">
                                            {{ $tx->visitor_name }}
                                        </a>
                                        @if($tx->carMake)
                                            <span class="block text-[10px] text-slate-400 font-normal">{{ $tx->carMake->name_kurdish }}</span>
                                        @endif
                                    </td>
                                    <td class="p-3 whitespace-nowrap">
                                        <x-vehicle-plate :plate="$tx->plate_number" :type="$tx->plateType" size="sm" />
                                    </td>
                                    <td class="p-3 text-slate-300 whitespace-nowrap">
                                        <span class="px-2 py-0.5 rounded-md bg-slate-950 text-slate-300 border border-slate-800 text-[11px]">
                                            {{ $cleanTypeName }}
                                        </span>
                                    </td>
                                    @if($canSeeMoney)
                                        <td class="p-3 text-center font-mono font-bold text-emerald-400 whitespace-nowrap">
                                            {{ number_format($tx->total_pay) }} <span class="text-[10px] text-emerald-300/70 font-normal">د.ع</span>
                                        </td>
                                    @else
                                        <td class="p-3 text-center font-mono text-slate-300 whitespace-nowrap">
                                            {{ $tx->created_at ? $tx->created_at->format('Y-m-d') : '-' }}
                                        </td>
                                    @endif
                                    <td class="p-3 text-center whitespace-nowrap">
                                        @if($tx->isAdminCancelled())
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-500/10 text-rose-400 border border-rose-500/30">هەڵوەشاوە</span>
                                        @elseif($tx->is_submitted)
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-teal-500/10 text-teal-400 border border-teal-500/30">ئەرشیفکراوە</span>
                                        @elseif($tx->is_booklet_completed)
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-indigo-500/10 text-indigo-400 border border-indigo-500/30">دەفتەر دەرکراوە</span>
                                        @elseif($tx->is_paid)
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-sky-500/10 text-sky-400 border border-sky-500/30">پارەدراوە</span>
                                        @elseif($tx->is_audited)
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-500/10 text-amber-400 border border-amber-500/30">چاوەڕێی پارەدان</span>
                                        @elseif($tx->is_inspected)
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-purple-500/10 text-purple-400 border border-purple-500/30">چاوەڕێی وردبینی</span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-800 text-slate-400 border border-slate-700">چاوەڕێی کەشف</span>
                                        @endif
                                    </td>
                                    <td class="p-3 text-center whitespace-nowrap">
                                        <a href="{{ route('transactions.show', $tx->id) }}" 
                                           class="px-2.5 py-1 bg-slate-800 hover:bg-sky-600 hover:text-white text-slate-300 rounded-lg text-xs font-bold transition border border-slate-700">
                                            بینین
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="p-6 text-center text-slate-400 text-xs">هیچ مامەڵەیەک نەدۆزرایەوە.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Mobile Card View -->
                <div class="sm:hidden space-y-2.5">
                    @forelse($recentTransactions as $tx)
                        <div class="bg-slate-950 p-3.5 rounded-xl border border-slate-800 space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="font-mono text-xs font-bold text-sky-400">{{ $tx->barcode }}</span>
                                <span class="text-[10px] text-slate-400 font-mono">{{ $tx->created_at ? $tx->created_at->format('H:i') : '' }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-white text-xs">{{ $tx->visitor_name }}</span>
                                @if($canSeeMoney)
                                    <span class="font-mono text-emerald-400 font-bold text-xs">{{ number_format($tx->total_pay) }} د.ع</span>
                                @else
                                    <span class="font-mono text-slate-400 text-xs">{{ $tx->created_at ? $tx->created_at->format('Y-m-d') : '' }}</span>
                                @endif
                            </div>
                            <div class="flex items-center justify-between pt-1 border-t border-slate-800">
                                <x-vehicle-plate :plate="$tx->plate_number" :type="$tx->plateType" size="sm" />
                                <a href="{{ route('transactions.show', $tx->id) }}" class="px-2.5 py-1 bg-sky-600 text-white rounded-lg text-xs font-bold">
                                    بینین
                                </a>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 text-center py-4">هیچ مامەڵەیەک نییە.</p>
                    @endforelse
                </div>
            </div>

            <!-- Table Footer Indicator -->
            <div class="pt-2 border-t border-slate-800 flex items-center justify-between text-xs text-slate-400">
                <span>پیشاندانی دوایین {{ $recentTransactions->count() }} مامەڵە</span>
                @if(auth()->check() && (auth()->user()->isAdmin() || auth()->user()->role === 'archiver'))
                    <a href="{{ route('transactions.index') }}" class="text-sky-400 font-bold hover:underline">
                        گەڕان لە تەواوی مامەڵەکان &larr;
                    </a>
                @endif
            </div>
        </div>

        <!-- Bottom Row: Insights & Audit Log (Full Width Split) -->
        <div class="lg:col-span-12 grid grid-cols-1 lg:grid-cols-2 gap-5">
            
            <!-- Widget 1: Transaction Types Distribution -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-5 shadow-xl space-y-3.5">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-extrabold text-white flex items-center gap-2">
                        <i class="fa-solid fa-chart-pie text-sky-400"></i>
                        <span>دابەشبوونی جۆرەکانی مامەڵە</span>
                    </h3>
                    <span class="text-[10px] text-slate-400 font-mono">{{ $showAllTimeCards ? $totalTransactions . ' کۆی گشتی' : $todayDataEntryCount . ' تۆمارکراوی ئەمڕۆ' }}</span>
                </div>

                <div class="space-y-2.5">
                    @foreach($typeDistribution as $td)
                        @php
                            $cleanName = trim(str_replace(['(نوێ)', '（نوێ）', '( نوێ )', 'نوێ'], '', $td->name_kurdish ?? '-'));
                            $pct = $totalTransactions > 0 ? round(($td->transactions_count / $totalTransactions) * 100) : 0;
                        @endphp
                        <div class="space-y-1">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-bold text-slate-200">{{ $cleanName }}</span>
                                <div class="flex items-center gap-1.5 font-mono">
                                    <span class="font-black text-sky-400">{{ $td->transactions_count }}</span>
                                    <span class="text-slate-500 text-[10px]">({{ $pct }}%)</span>
                                </div>
                            </div>
                            <div class="w-full bg-slate-950 h-2 rounded-full overflow-hidden border border-slate-800/80">
                                <div class="bg-gradient-to-r from-sky-500 to-indigo-500 h-full rounded-full transition-all duration-500" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Widget 2: Audit Logs (Admin) or User Role Shortcuts (Non-Admin) -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-5 shadow-xl space-y-3.5">
                @if(auth()->user()->isAdmin())
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-extrabold text-white flex items-center gap-2">
                            <i class="fa-solid fa-shield-halved text-emerald-400"></i>
                            <span>دوایین جموجۆڵەکانی سیستم (Audit)</span>
                        </h3>
                        <a href="{{ route('logs.index') }}" class="text-[10px] font-bold text-sky-400 hover:underline">
                            سەرجەمی &larr;
                        </a>
                    </div>

                    <div class="space-y-2.5">
                        @forelse($recentLogs as $log)
                            <div class="p-2.5 bg-slate-950/70 border border-slate-800/80 rounded-xl space-y-1 text-xs">
                                <div class="flex items-center justify-between">
                                    <span class="font-extrabold text-white">{{ $log->user_name }}</span>
                                    <span class="text-[10px] text-slate-500 font-mono">{{ $log->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-sky-400 font-semibold text-[11px]">{{ $log->action }}</p>
                                @if($log->details)
                                    <p class="text-[10px] text-slate-400 truncate">{{ $log->details }}</p>
                                @endif
                            </div>
                        @empty
                            <p class="text-xs text-slate-400 text-center py-4">هیچ لۆگێک تۆمار نەکراوە.</p>
                        @endforelse
                    </div>
                @else
                    <!-- Non-admin quick role summary -->
                    <div class="space-y-3">
                        <h3 class="text-sm font-extrabold text-white flex items-center gap-2">
                            <i class="fa-solid fa-user-check text-sky-400"></i>
                            <span>بەشی کارکردنی تۆ</span>
                        </h3>
                        <div class="p-3 bg-slate-950 rounded-xl border border-slate-800 space-y-1.5 text-xs">
                            <div class="flex items-center justify-between">
                                <span class="text-slate-400">بەکارهێنەر:</span>
                                <span class="font-bold text-white">{{ auth()->user()->clean_name }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-slate-400">پلە و دەسەڵات:</span>
                                <span class="font-black text-sky-400">{{ auth()->user()->clean_role_name }}</span>
                            </div>
                        </div>
                        <div class="space-y-1.5 pt-1">
                            @if(auth()->check() && (auth()->user()->isAdmin() || auth()->user()->role === 'archiver'))
                                <a href="{{ route('transactions.index') }}" class="p-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-white text-xs font-bold flex items-center justify-between transition">
                                    <span><i class="fa-solid fa-list-check ml-1.5 text-sky-400"></i> لیستی گشتی مامەڵەکان</span>
                                    <i class="fa-solid fa-chevron-left text-[10px] text-slate-400"></i>
                                </a>
                            @endif
                            @if(auth()->user()->hasPermission('transactions.create') && auth()->user()->role !== 'inspector' && ($activeRole ?? null) !== 'inspector')
                                <a href="{{ route('transactions.create') }}" class="p-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold flex items-center justify-between transition">
                                    <span><i class="fa-solid fa-plus-circle ml-1.5"></i> تۆمارکردنی نوێ</span>
                                    <i class="fa-solid fa-chevron-left text-[10px]"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                @endif
            </div>

        </div>

    </div>

</div>
@endsection
