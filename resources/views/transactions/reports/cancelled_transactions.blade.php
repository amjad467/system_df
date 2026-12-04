@extends('layouts.app')

@section('title', 'مامەڵە هەڵوەشاوەکان')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 print:hidden">
        <div>
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white flex items-center gap-2.5">
                <span class="w-10 h-10 rounded-xl bg-rose-500/20 text-rose-500 flex items-center justify-center text-lg border border-rose-500/30">
                    <i class="fa-solid fa-ban"></i>
                </span>
                <span>تۆماری مامەڵە هەڵوەشاوەکان (ئەرشیفی هەڵوەشاندنەوە)</span>
            </h2>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                سەرجەم ئەو مامەڵانەی لەلایەن ئەدمینەوە هەڵوەشێنراونەتەوە لەگەڵ هۆکارەکەیان؛ ژمارەی پسوولە و دەفتەرەکانیان بلۆککراون و دووبارە بەکارنایەنەوە.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <button type="button" onclick="window.print()" class="px-3.5 py-2 bg-slate-800 hover:bg-slate-700 text-white text-xs font-bold rounded-xl shadow-md transition flex items-center gap-1.5 cursor-pointer">
                <i class="fa-solid fa-print"></i>
                <span>چاپی لیست</span>
            </button>
            <a href="{{ route('dashboard') }}" class="px-3.5 py-2 bg-slate-200 dark:bg-slate-800 hover:bg-slate-300 dark:hover:bg-slate-700 text-slate-800 dark:text-slate-200 text-xs font-bold rounded-xl border border-slate-300 dark:border-slate-700 transition flex items-center gap-1.5 shadow-sm">
                <i class="fa-solid fa-chart-pie"></i>
                <span>داشبۆرد</span>
            </a>
        </div>
    </div>

    <!-- Print Header -->
    <div class="hidden print:block text-center border-b pb-4 mb-4">
        <h1 class="text-xl font-bold">بەڕێوەبەرایەتی گشتی گومرگ - سیستەمی دەفتەری گەشتیاری</h1>
        <h2 class="text-base font-bold mt-1">تۆماری مامەڵە هەڵوەشاوەکان و ژمارە بلۆککراوەکان</h2>
        <div class="text-xs text-slate-600 mt-1 flex justify-between px-6">
            <span>کۆی مامەڵە هەڵوەشاوەکان: {{ number_format($transactions->total()) }}</span>
            <span>بەرواری چاپ: {{ date('Y-m-d H:i') }}</span>
        </div>
    </div>

    <!-- KPI Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 print:hidden">
        <div class="p-4 rounded-2xl bg-white dark:bg-slate-900 border border-rose-500/30 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-rose-600 dark:text-rose-400">کۆی مامەڵە هەڵوەشاوەکان</span>
                <div class="w-9 h-9 rounded-xl bg-rose-500/20 text-rose-500 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-ban"></i>
                </div>
            </div>
            <div class="mt-2 text-2xl font-black text-rose-600 dark:text-rose-400 font-mono">{{ number_format($totalCancelled) }}</div>
        </div>

        <div class="p-4 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-amber-600 dark:text-amber-400">پسوولەی ٣٧-ئـ ی بلۆککراو</span>
                <div class="w-9 h-9 rounded-xl bg-amber-500/20 text-amber-500 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-receipt"></i>
                </div>
            </div>
            <div class="mt-2 text-2xl font-black text-amber-600 dark:text-amber-400 font-mono">{{ number_format($withReceiptCount) }}</div>
        </div>

        <div class="p-4 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-sky-600 dark:text-sky-400">ژمارەی دەفتەری بلۆککراو</span>
                <div class="w-9 h-9 rounded-xl bg-sky-500/20 text-sky-500 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-book"></i>
                </div>
            </div>
            <div class="mt-2 text-2xl font-black text-sky-600 dark:text-sky-400 font-mono">{{ number_format($withBookletCount) }}</div>
        </div>

        <div class="p-4 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-600 dark:text-slate-300">کۆی بڕی پارەی هەڵوەشاوە</span>
                <div class="w-9 h-9 rounded-xl bg-slate-500/20 text-slate-400 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-coins"></i>
                </div>
            </div>
            <div class="mt-2 text-xl font-black text-slate-700 dark:text-slate-200 font-mono">{{ number_format($totalCancelledAmount) }} <span class="text-xs font-normal">د.ع</span></div>
        </div>
    </div>

    <!-- Search & Filter Form -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-4 rounded-2xl shadow-sm print:hidden">
        <form action="{{ route('reports.cancelled_transactions') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
            <div class="md:col-span-5">
                <label class="block text-xs font-bold text-slate-500 dark:text-slate-400 mb-1">گەڕان (بارکۆد، ناو، تابلۆ، ژ. پسوولە، ژ. دەفتەر، هۆکار):</label>
                <input type="text" name="search" value="{{ $search }}" placeholder="گەڕان لە هەموو زانیارییەکان..."
                       class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 rounded-xl px-3 py-2 text-sm text-slate-900 dark:text-white focus:outline-none focus:border-rose-500">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-bold text-slate-500 dark:text-slate-400 mb-1">لە بەرواری:</label>
                <input type="date" name="date_from" value="{{ $dateFrom }}"
                       class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 rounded-xl px-3 py-2 text-sm font-mono text-slate-900 dark:text-white focus:outline-none focus:border-rose-500">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-bold text-slate-500 dark:text-slate-400 mb-1">بۆ بەرواری:</label>
                <input type="date" name="date_to" value="{{ $dateTo }}"
                       class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 rounded-xl px-3 py-2 text-sm font-mono text-slate-900 dark:text-white focus:outline-none focus:border-rose-500">
            </div>
            <div class="md:col-span-3 flex gap-2">
                <button type="submit" class="flex-1 py-2 px-4 bg-rose-600 hover:bg-rose-500 text-white text-xs font-bold rounded-xl shadow transition cursor-pointer">
                    <i class="fa-solid fa-magnifying-glass ml-1"></i> گەڕان
                </button>
                @if($search || $dateFrom || $dateTo)
                    <a href="{{ route('reports.cancelled_transactions') }}" class="py-2 px-3 bg-slate-200 dark:bg-slate-800 hover:bg-slate-300 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 text-xs font-bold rounded-xl transition flex items-center">
                        پاقژکردنەوە
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-right text-xs">
                <thead class="bg-slate-100 dark:bg-slate-950 text-slate-600 dark:text-slate-400 font-bold border-b border-slate-200 dark:border-slate-800">
                    <tr>
                        <th class="py-3 px-3 text-center w-10">#</th>
                        <th class="py-3 px-3">بارکۆد و جۆری مامەڵە</th>
                        <th class="py-3 px-3">هاووڵاتی و ئۆتۆمبێل</th>
                        <th class="py-3 px-3 text-center">پسوولەی بلۆککراو</th>
                        <th class="py-3 px-3 text-center">دەفتەری بلۆککراو</th>
                        <th class="py-3 px-3 text-center">بڕی پارە</th>
                        <th class="py-3 px-3">هۆکاری هەڵوەشاندنەوە</th>
                        <th class="py-3 px-3">هەڵوەشێنەر و کات</th>
                        <th class="py-3 px-3 text-center print:hidden">کردار</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                    @forelse($transactions as $index => $tx)
                        <tr class="hover:bg-rose-500/5 transition">
                            <td class="py-3 px-3 text-center font-mono text-slate-400">
                                {{ ($transactions->currentPage() - 1) * $transactions->perPage() + $index + 1 }}
                            </td>
                            <td class="py-3 px-3">
                                <a href="{{ route('transactions.show', $tx->id) }}" class="font-mono font-black text-sky-600 dark:text-sky-400 hover:underline">
                                    {{ $tx->barcode }}
                                </a>
                                <span class="block text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">
                                    {{ $tx->transactionType->name_kurdish ?? '-' }}
                                </span>
                            </td>
                            <td class="py-3 px-3">
                                <span class="font-bold text-slate-900 dark:text-white block">{{ $tx->visitor_name }}</span>
                                <span class="text-[11px] text-slate-500 dark:text-slate-400 font-mono">
                                    {{ $tx->plate_number ?? '-' }} {{ $tx->phone_number ? '• ' . $tx->phone_number : '' }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-center font-mono">
                                @if(!empty($tx->receipt_37a_number))
                                    <span class="px-2 py-1 rounded-lg bg-rose-500/15 text-rose-600 dark:text-rose-300 border border-rose-500/30 font-black inline-flex items-center gap-1" title="بلۆککراوە و بەکارنایەتەوە">
                                        <i class="fa-solid fa-lock text-[10px]"></i>
                                        {{ $tx->receipt_37a_number }}
                                    </span>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="py-3 px-3 text-center font-mono">
                                @if(!empty($tx->booklet_number))
                                    <span class="px-2 py-1 rounded-lg bg-amber-500/15 text-amber-600 dark:text-amber-300 border border-amber-500/30 font-black inline-flex items-center gap-1" title="بلۆککراوە و بەکارنایەتەوە">
                                        <i class="fa-solid fa-lock text-[10px]"></i>
                                        {{ $tx->booklet_number }}
                                    </span>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="py-3 px-3 text-center font-mono font-bold text-slate-700 dark:text-slate-300">
                                {{ $tx->total_pay > 0 ? number_format($tx->total_pay) . ' د.ع' : '-' }}
                            </td>
                            <td class="py-3 px-3 max-w-xs">
                                <div class="p-2 rounded-lg bg-rose-50 dark:bg-rose-950/30 border border-rose-200 dark:border-rose-900/50 text-rose-800 dark:text-rose-200 font-semibold leading-relaxed">
                                    {{ $tx->cancellation_reason ?: 'هۆکار نەنووسراوە' }}
                                </div>
                            </td>
                            <td class="py-3 px-3">
                                <span class="font-bold text-slate-700 dark:text-slate-200 block">{{ $tx->cancelled_by ?? 'ئەدمین' }}</span>
                                <span class="text-[11px] font-mono text-slate-500 dark:text-slate-400">
                                    {{ $tx->cancelled_at ? \Carbon\Carbon::parse($tx->cancelled_at)->format('Y-m-d H:i') : '-' }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-center print:hidden">
                                <a href="{{ route('transactions.show', $tx->id) }}" class="px-2.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-white text-[11px] font-bold transition inline-flex items-center gap-1">
                                    <i class="fa-solid fa-eye"></i> بینین
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-12 text-center text-slate-500 dark:text-slate-400">
                                <i class="fa-solid fa-circle-check text-3xl text-emerald-500 mb-2 block"></i>
                                هیچ مامەڵەیەکی هەڵوەشاوە تۆمار نەکراوە.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($transactions->hasPages())
            <div class="p-4 border-t border-slate-200 dark:border-slate-800 print:hidden">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
