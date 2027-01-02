@extends('layouts.app')

@section('title', 'مامەڵە هەڵوەشاوەکان')

@section('content')
<div class="space-y-5">
    <!-- Header -->
    <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-5 shadow-lg flex flex-col md:flex-row md:items-center md:justify-between gap-4 print:hidden">
        <div class="flex items-start sm:items-center gap-3">
            <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-rose-500 to-rose-700 text-white flex items-center justify-center text-lg shadow-lg shadow-rose-500/25 shrink-0">
                <i class="fa-solid fa-ban"></i>
            </div>
            <div>
                <h2 class="text-lg sm:text-xl font-black text-slate-900 leading-tight">
                    تۆماری مامەڵە هەڵوەشاوەکان (ئەرشیفی هەڵوەشاندنەوە)
                </h2>
                <p class="text-xs text-slate-600 mt-1">
                    سەرجەم ئەو مامەڵانەی لەلایەن ئەدمینەوە هەڵوەشێنراونەتەوە لەگەڵ هۆکارەکەیان؛ ژمارەی پسوولە و دەفتەرەکانیان بلۆککراون و دووبارە بەکارنایەنەوە.
                </p>
            </div>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <button type="button" onclick="window.print()"
                    class="px-4 py-2 bg-gradient-to-r from-sky-600 to-indigo-600 hover:from-sky-500 hover:to-indigo-500 text-white text-xs font-black rounded-xl shadow-md shadow-sky-600/20 transition flex items-center gap-1.5 cursor-pointer">
                <i class="fa-solid fa-print"></i>
                <span>چاپی لیست</span>
            </button>
            <a href="{{ route('dashboard') }}"
               class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold rounded-xl border border-slate-300 transition flex items-center gap-1.5 shadow-sm">
                <i class="fa-solid fa-chart-pie text-sky-600"></i>
                <span>داشبۆرد</span>
            </a>
        </div>
    </div>

    <!-- Print Header -->
    <div class="hidden print:block text-center border-b-2 border-black pb-4 mb-4">
        <h1 class="text-xl font-bold">بەڕێوەبەرایەتی گومرگی سلێمانی - سیستەمی دەفتەری گەشتیاری</h1>
        <h2 class="text-base font-bold mt-1">تۆماری مامەڵە هەڵوەشاوەکان و ژمارە بلۆککراوەکان</h2>
        <div class="text-xs text-slate-700 mt-2 flex justify-between px-6 font-bold">
            <span>کۆی مامەڵە هەڵوەشاوەکان: {{ number_format($transactions->total()) }}</span>
            <span>بەرواری چاپ: {{ date('Y-m-d H:i') }}</span>
        </div>
    </div>

    <!-- KPI Summary Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 print:hidden">
        <div class="p-4 rounded-2xl bg-white border border-rose-200 shadow-sm flex items-center justify-between gap-3 border-r-4 border-r-rose-500">
            <div class="min-w-0">
                <span class="text-xs font-bold text-slate-600 block truncate">کۆی مامەڵە هەڵوەشاوەکان</span>
                <div class="mt-1.5 text-2xl sm:text-3xl font-black text-rose-600 font-mono tabular-nums">{{ number_format($totalCancelled) }}</div>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-rose-50 border border-rose-200 text-rose-600 flex items-center justify-center text-lg shrink-0">
                <i class="fa-solid fa-ban"></i>
            </div>
        </div>

        <div class="p-4 rounded-2xl bg-white border border-amber-200 shadow-sm flex items-center justify-between gap-3 border-r-4 border-r-amber-500">
            <div class="min-w-0">
                <span class="text-xs font-bold text-slate-600 block truncate">پسوولەی ٣٧-ئـ ی بلۆککراو</span>
                <div class="mt-1.5 text-2xl sm:text-3xl font-black text-amber-600 font-mono tabular-nums">{{ number_format($withReceiptCount) }}</div>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-amber-50 border border-amber-200 text-amber-600 flex items-center justify-center text-lg shrink-0">
                <i class="fa-solid fa-receipt"></i>
            </div>
        </div>

        <div class="p-4 rounded-2xl bg-white border border-sky-200 shadow-sm flex items-center justify-between gap-3 border-r-4 border-r-sky-500">
            <div class="min-w-0">
                <span class="text-xs font-bold text-slate-600 block truncate">ژمارەی دەفتەری بلۆککراو</span>
                <div class="mt-1.5 text-2xl sm:text-3xl font-black text-sky-600 font-mono tabular-nums">{{ number_format($withBookletCount) }}</div>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-sky-50 border border-sky-200 text-sky-600 flex items-center justify-center text-lg shrink-0">
                <i class="fa-solid fa-book"></i>
            </div>
        </div>

        <div class="p-4 rounded-2xl bg-white border border-slate-200 shadow-sm flex items-center justify-between gap-3 border-r-4 border-r-slate-600">
            <div class="min-w-0">
                <span class="text-xs font-bold text-slate-600 block truncate">کۆی بڕی پارەی هەڵوەشاوە</span>
                <div class="mt-1.5 text-xl sm:text-2xl font-black text-slate-900 font-mono tabular-nums">
                    {{ number_format($totalCancelledAmount) }} <span class="text-xs font-bold text-slate-500">د.ع</span>
                </div>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-slate-100 border border-slate-200 text-slate-700 flex items-center justify-center text-lg shrink-0">
                <i class="fa-solid fa-coins"></i>
            </div>
        </div>
    </div>

    <!-- Search & Filter Form -->
    <div class="bg-white border border-slate-200 p-4 rounded-2xl shadow-lg print:hidden">
        <form action="{{ route('reports.cancelled_transactions') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
            <div class="md:col-span-5">
                <label class="block text-[11px] font-black text-slate-700 mb-1 flex items-center gap-1.5">
                    <i class="fa-solid fa-magnifying-glass text-rose-600"></i>
                    <span>گەڕان (بارکۆد، ناو، تابلۆ، ژ. پسوولە، ژ. دەفتەر، هۆکار):</span>
                </label>
                <div class="relative">
                    <input type="text" name="search" value="{{ $search }}" placeholder="گەڕان لە هەموو زانیارییەکان..."
                           class="w-full h-11 bg-slate-50 border border-slate-300 rounded-xl pr-9 pl-3 text-sm font-semibold text-slate-900 placeholder-slate-400 focus:bg-white focus:outline-none focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20 transition">
                    <i class="fa-solid fa-search absolute right-3 top-3.5 text-slate-400 text-sm"></i>
                </div>
            </div>
            <div class="md:col-span-2">
                <label class="block text-[11px] font-bold text-slate-700 mb-1">لە بەرواری:</label>
                <input type="date" name="date_from" value="{{ $dateFrom }}"
                       class="w-full h-11 bg-slate-50 border border-slate-300 rounded-xl px-3 text-sm font-mono font-bold text-slate-900 focus:bg-white focus:outline-none focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20 transition">
            </div>
            <div class="md:col-span-2">
                <label class="block text-[11px] font-bold text-slate-700 mb-1">بۆ بەرواری:</label>
                <input type="date" name="date_to" value="{{ $dateTo }}"
                       class="w-full h-11 bg-slate-50 border border-slate-300 rounded-xl px-3 text-sm font-mono font-bold text-slate-900 focus:bg-white focus:outline-none focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20 transition">
            </div>
            <div class="md:col-span-3 flex items-center gap-2">
                <button type="submit"
                        class="flex-1 h-11 px-4 bg-gradient-to-r from-rose-600 to-rose-700 hover:from-rose-500 hover:to-rose-600 text-white text-sm font-black rounded-xl shadow-lg shadow-rose-600/25 transition flex items-center justify-center gap-2 active:scale-[0.98] cursor-pointer">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <span>گەڕان</span>
                </button>
                <a href="{{ route('reports.cancelled_transactions') }}"
                   class="h-11 px-3.5 bg-slate-100 hover:bg-rose-50 text-slate-700 hover:text-rose-700 border border-slate-300 hover:border-rose-300 text-xs font-bold rounded-xl transition flex items-center justify-center gap-1.5 shrink-0"
                   title="پاقژکردنەوەی هەموو فلتەرەکان">
                    <i class="fa-solid fa-rotate-left"></i>
                    <span class="hidden sm:inline">پاقژکردنەوە</span>
                </a>
            </div>
        </form>
    </div>

    <!-- Table & Mobile Cards -->
    <div class="bg-white border border-slate-200 rounded-2xl shadow-lg overflow-hidden">
        <!-- Desktop Table -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-right text-xs">
                <thead class="bg-slate-50 text-slate-700 font-black border-b border-slate-200">
                    <tr>
                        <th class="py-3.5 px-3 text-center w-10">#</th>
                        <th class="py-3.5 px-3">بارکۆد و جۆری مامەڵە</th>
                        <th class="py-3.5 px-3">هاووڵاتی و ئۆتۆمبێل</th>
                        <th class="py-3.5 px-3 text-center">پسوولەی بلۆککراو</th>
                        <th class="py-3.5 px-3 text-center">دەفتەری بلۆککراو</th>
                        <th class="py-3.5 px-3 text-center">بڕی پارە</th>
                        <th class="py-3.5 px-3">هۆکاری هەڵوەشاندنەوە</th>
                        <th class="py-3.5 px-3">هەڵوەشێنەر و کات</th>
                        <th class="py-3.5 px-3 text-center print:hidden">کردار</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($transactions as $index => $tx)
                        <tr class="hover:bg-rose-50/40 transition">
                            <td class="py-3 px-3 text-center font-mono font-bold text-slate-500">
                                {{ ($transactions->currentPage() - 1) * $transactions->perPage() + $index + 1 }}
                            </td>
                            <td class="py-3 px-3">
                                <a href="{{ route('transactions.show', $tx->id) }}" class="font-mono font-black text-sky-700 hover:underline">
                                    {{ $tx->barcode }}
                                </a>
                                <span class="block text-[11px] font-semibold text-slate-600 mt-0.5">
                                    {{ $tx->transactionType->name_kurdish ?? '-' }}
                                </span>
                            </td>
                            <td class="py-3 px-3">
                                <span class="font-black text-slate-900 block">{{ $tx->visitor_name }}</span>
                                <span class="text-[11px] text-slate-600 font-mono">
                                    {{ $tx->plate_number ?? '-' }} {{ $tx->phone_number ? '• ' . $tx->phone_number : '' }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-center font-mono">
                                @if(!empty($tx->receipt_37a_number))
                                    <span class="px-2.5 py-1 rounded-lg bg-rose-50 text-rose-700 border border-rose-200 font-black inline-flex items-center gap-1" title="بلۆککراوە و بەکارنایەتەوە">
                                        <i class="fa-solid fa-lock text-[10px]"></i>
                                        {{ $tx->receipt_37a_number }}
                                    </span>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="py-3 px-3 text-center font-mono">
                                @if(!empty($tx->booklet_number))
                                    <span class="px-2.5 py-1 rounded-lg bg-amber-50 text-amber-800 border border-amber-200 font-black inline-flex items-center gap-1" title="بلۆککراوە و بەکارنایەتەوە">
                                        <i class="fa-solid fa-lock text-[10px]"></i>
                                        {{ $tx->booklet_number }}
                                    </span>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="py-3 px-3 text-center font-mono font-black text-slate-900 tabular-nums">
                                {{ $tx->total_pay > 0 ? number_format($tx->total_pay) . ' د.ع' : '-' }}
                            </td>
                            <td class="py-3 px-3 max-w-xs">
                                <div class="p-2 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 font-semibold leading-relaxed">
                                    {{ $tx->cancellation_reason ?: 'هۆکار نەنووسراوە' }}
                                </div>
                            </td>
                            <td class="py-3 px-3">
                                <span class="font-bold text-slate-800 block">{{ $tx->cancelled_by ?? 'ئەدمین' }}</span>
                                <span class="text-[11px] font-mono text-slate-500">
                                    {{ $tx->cancelled_at ? \Carbon\Carbon::parse($tx->cancelled_at)->format('Y-m-d H:i') : '-' }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-center print:hidden">
                                <a href="{{ route('transactions.show', $tx->id) }}"
                                   class="px-3 py-1.5 rounded-xl bg-sky-50 hover:bg-sky-600 text-sky-700 hover:text-white border border-sky-200 text-[11px] font-black transition inline-flex items-center gap-1.5 shadow-sm">
                                    <i class="fa-solid fa-eye"></i>
                                    <span>بینین</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-14 text-center text-slate-500">
                                <div class="w-14 h-14 mx-auto mb-3 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-600 flex items-center justify-center text-2xl">
                                    <i class="fa-solid fa-circle-check"></i>
                                </div>
                                <p class="text-sm font-black text-slate-800">هیچ مامەڵەیەکی هەڵوەشاوە تۆمار نەکراوە.</p>
                                <p class="text-xs text-slate-500 mt-1">لەم کاتەدا هیچ مامەڵەیەکی بلۆککراو یان هەڵوەشاوە نییە.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Mobile Cards -->
        <div class="md:hidden divide-y divide-slate-200">
            @forelse($transactions as $tx)
                <div class="p-4 space-y-2.5 text-xs">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <a href="{{ route('transactions.show', $tx->id) }}" class="font-mono font-black text-sky-700 text-sm hover:underline">
                                {{ $tx->barcode }}
                            </a>
                            <div class="font-black text-slate-900 mt-0.5">{{ $tx->visitor_name }}</div>
                            <div class="text-[11px] text-slate-500 font-mono">{{ $tx->plate_number ?? '-' }}</div>
                        </div>
                        <a href="{{ route('transactions.show', $tx->id) }}"
                           class="px-3 py-1.5 rounded-xl bg-sky-50 text-sky-700 border border-sky-200 text-[11px] font-black inline-flex items-center gap-1 shrink-0">
                            <i class="fa-solid fa-eye"></i> بینین
                        </a>
                    </div>
                    <div class="flex flex-wrap items-center gap-1.5 font-mono text-[11px]">
                        @if(!empty($tx->receipt_37a_number))
                            <span class="px-2 py-0.5 rounded-lg bg-rose-50 text-rose-700 border border-rose-200 font-bold">پسوولە: {{ $tx->receipt_37a_number }}</span>
                        @endif
                        @if(!empty($tx->booklet_number))
                            <span class="px-2 py-0.5 rounded-lg bg-amber-50 text-amber-800 border border-amber-200 font-bold">دەفتەر: {{ $tx->booklet_number }}</span>
                        @endif
                        @if($tx->total_pay > 0)
                            <span class="px-2 py-0.5 rounded-lg bg-slate-100 text-slate-800 font-black">{{ number_format($tx->total_pay) }} د.ع</span>
                        @endif
                    </div>
                    <div class="p-2.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 font-semibold">
                        {{ $tx->cancellation_reason ?: 'هۆکار نەنووسراوە' }}
                    </div>
                    <div class="flex items-center justify-between text-[11px] text-slate-500">
                        <span class="font-bold text-slate-700">{{ $tx->cancelled_by ?? 'ئەدمین' }}</span>
                        <span class="font-mono">{{ $tx->cancelled_at ? \Carbon\Carbon::parse($tx->cancelled_at)->format('Y-m-d H:i') : '-' }}</span>
                    </div>
                </div>
            @empty
                <div class="py-12 px-4 text-center text-slate-500">
                    <div class="w-12 h-12 mx-auto mb-2.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-600 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <p class="text-sm font-black text-slate-800">هیچ مامەڵەیەکی هەڵوەشاوە تۆمار نەکراوە.</p>
                </div>
            @endforelse
        </div>

        @if($transactions->hasPages())
            <div class="p-4 border-t border-slate-200 print:hidden">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
