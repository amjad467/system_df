@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto space-y-6 pb-16" x-data="{ showAddModal: false }">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white dark:bg-white border border-slate-200 dark:border-slate-200 rounded-2xl p-5 shadow-sm">
        <div class="flex items-center gap-3">
            <div class="w-11 h-11 rounded-2xl bg-rose-500/15 border border-rose-500/30 flex items-center justify-center text-rose-500 text-lg">
                <i class="fa-solid fa-ban"></i>
            </div>
            <div>
                <h1 class="text-lg font-black text-slate-900 dark:text-slate-900 flex items-center gap-2">
                    <span>ڕاگرتنی یاسایی و تێبینی ئەدمین (لیستی ڕەش)</span>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-mono font-black bg-rose-500/15 text-rose-600 dark:text-rose-800 border border-rose-500/30">{{ $activeCount }} چالاک</span>
                </h1>
                <p class="text-xs text-slate-500 dark:text-slate-600">قەدەغەکردنی دەفتەر و مامەڵە بۆ ئۆتۆمبێل/هاووڵاتی کێشەدار، یان دانانی تێبینی ئاگادارکردنەوە پێش کارکردن</p>
            </div>
        </div>

        <button type="button" @click="showAddModal = true" class="px-4 py-2.5 bg-rose-600 hover:bg-rose-500 text-white text-xs font-black rounded-xl shadow-lg shadow-rose-600/25 transition flex items-center gap-2 cursor-pointer">
            <i class="fa-solid fa-plus"></i>
            <span>زیادکردنی ڕاگرتن یان تێبینی نوێ</span>
        </button>
    </div>

    <!-- Filter & Search -->
    <form method="GET" action="{{ route('legal_blocks.index') }}" class="bg-white dark:bg-white border border-slate-200 dark:border-slate-200 rounded-2xl p-4 flex flex-wrap items-center gap-3 shadow-sm">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="گەڕان بە شاسی، تابلۆ، ناو، مۆبایل، پاسپۆرت یان هۆکار..." class="flex-1 min-w-[220px] bg-slate-50 dark:bg-slate-50 border border-slate-300 dark:border-slate-300 rounded-xl px-3.5 py-2 text-xs text-slate-900 dark:text-slate-900">
        <select name="status" class="bg-slate-50 dark:bg-slate-50 border border-slate-300 dark:border-slate-300 rounded-xl px-3 py-2 text-xs font-bold text-slate-900 dark:text-slate-900">
            <option value="">هەمووی</option>
            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>تەنها چالاکەکان</option>
            <option value="lifted" {{ request('status') === 'lifted' ? 'selected' : '' }}>لابراوەکان</option>
        </select>
        <button type="submit" class="px-4 py-2 bg-sky-600 hover:bg-sky-500 text-white text-xs font-bold rounded-xl transition">گەڕان</button>
    </form>

    <!-- Table -->
    <div class="bg-white dark:bg-white border border-slate-200 dark:border-slate-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-right text-xs">
                <thead class="bg-slate-50 dark:bg-slate-50 border-b border-slate-200 dark:border-slate-200 text-slate-500 dark:text-slate-600 font-bold">
                    <tr>
                        <th class="p-3.5">جۆر و دۆخ</th>
                        <th class="p-3.5">هاووڵاتی / مۆبایل</th>
                        <th class="p-3.5">ئۆتۆمبێل (شاسی / تابلۆ)</th>
                        <th class="p-3.5">هۆکار / تێبینی ئەدمین</th>
                        <th class="p-3.5">تۆمارکار و بەروار</th>
                        <th class="p-3.5 text-center">کردار</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-200">
                    @forelse($blocks as $b)
                        <tr class="{{ $b->is_active ? 'bg-rose-500/5' : 'opacity-60' }}">
                            <td class="p-3.5 whitespace-nowrap">
                                @if($b->block_type === 'block')
                                    <span class="px-2.5 py-1 rounded-lg bg-rose-500/15 text-rose-600 dark:text-rose-800 border border-rose-500/30 font-black inline-flex items-center gap-1">
                                        <i class="fa-solid fa-ban"></i> ڕاگرتن (بلۆک)
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-lg bg-amber-500/15 text-amber-700 dark:text-amber-800 border border-amber-500/30 font-black inline-flex items-center gap-1">
                                        <i class="fa-solid fa-bell"></i> تێبینی ئاگادارکردنەوە
                                    </span>
                                @endif
                                <div class="mt-1">
                                    <span class="text-[10px] font-bold {{ $b->is_active ? 'text-emerald-600 dark:text-emerald-600' : 'text-slate-600' }}">
                                        {{ $b->is_active ? '● چالاکە' : '○ لابراوە (' . ($b->lifted_by ?? '-') . ')' }}
                                    </span>
                                </div>
                            </td>
                            <td class="p-3.5">
                                <div class="font-bold text-slate-900 dark:text-slate-900">{{ $b->visitor_name ?: '-' }}</div>
                                @if($b->phone_number)<div class="font-mono text-[11px] text-emerald-600 dark:text-emerald-600" dir="ltr">{{ $b->phone_number }}</div>@endif
                                @if($b->passport_number)<div class="font-mono text-[11px] text-slate-500">پاسپۆرت: {{ $b->passport_number }}</div>@endif
                            </td>
                            <td class="p-3.5 font-mono">
                                @if($b->chassis_number)<div class="text-sky-600 dark:text-sky-600 font-bold">VIN: {{ $b->chassis_number }}</div>@endif
                                @if($b->plate_number)<div class="text-slate-700 dark:text-slate-700">تابلۆ: {{ $b->plate_number }}</div>@endif
                                @if(!$b->chassis_number && !$b->plate_number)<span class="text-slate-600">-</span>@endif
                            </td>
                            <td class="p-3.5 max-w-xs">
                                <p class="text-slate-800 dark:text-slate-800 font-bold leading-relaxed">{{ $b->reason }}</p>
                                @if($b->transaction)
                                    <a href="{{ route('transactions.show', $b->transaction_id) }}" class="text-[10px] font-mono text-sky-500 hover:underline mt-1 inline-block">
                                        مامەڵە: #{{ $b->transaction->barcode }}
                                    </a>
                                @endif
                            </td>
                            <td class="p-3.5 text-[11px] text-slate-500 dark:text-slate-600">
                                <div class="font-bold text-slate-700 dark:text-slate-700">{{ $b->created_by }}</div>
                                <div class="font-mono">{{ $b->created_at?->format('Y-m-d H:i') }}</div>
                            </td>
                            <td class="p-3.5 text-center whitespace-nowrap">
                                <div class="flex items-center justify-center gap-1.5">
                                    <form action="{{ route('legal_blocks.toggle', $b->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg text-[11px] font-bold {{ $b->is_active ? 'bg-emerald-600 hover:bg-emerald-500 text-white' : 'bg-amber-600 hover:bg-amber-500 text-white' }} transition cursor-pointer">
                                            {{ $b->is_active ? 'لابردنی ڕاگرتن' : 'چالاککردنەوە' }}
                                        </button>
                                    </form>
                                    <form action="{{ route('legal_blocks.destroy', $b->id) }}" method="POST" class="inline" onsubmit="return confirm('دڵنیایت لە سڕینەوەی یەکجاری؟');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2 py-1.5 rounded-lg bg-rose-600/15 hover:bg-rose-600 text-rose-600 hover:text-white border border-rose-500/30 transition cursor-pointer">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-slate-600 font-bold">هیچ ڕاگرتنێکی یاسایی یان تێبینییەک تۆمار نەکراوە.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($blocks->hasPages())
            <div class="p-4 border-t border-slate-200 dark:border-slate-200">{{ $blocks->links() }}</div>
        @endif
    </div>

    <!-- Add Modal -->
    <div x-show="showAddModal" x-cloak class="fixed inset-0 bg-slate-50/80 backdrop-blur-sm z-[150] flex items-center justify-center p-4">
        <form action="{{ route('legal_blocks.store') }}" method="POST" class="bg-white dark:bg-white border-2 border-rose-500/70 rounded-2xl max-w-lg w-full p-6 space-y-4 shadow-2xl text-right" @click.away="showAddModal = false">
            @csrf
            <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-200 pb-3">
                <h3 class="text-base font-black text-rose-600 dark:text-rose-600 flex items-center gap-2">
                    <i class="fa-solid fa-ban"></i>
                    <span>زیادکردنی ڕاگرتنی یاسایی یان تێبینی</span>
                </h3>
                <button type="button" @click="showAddModal = false" class="text-slate-600 hover:text-slate-800"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <div class="grid grid-cols-2 gap-3 text-xs">
                <div class="col-span-2">
                    <label class="block font-bold text-slate-700 dark:text-slate-700 mb-1">جۆری ڕێکار *</label>
                    <select name="block_type" class="w-full bg-slate-50 dark:bg-slate-50 border border-slate-300 dark:border-slate-300 rounded-xl px-3 py-2 font-bold text-slate-900 dark:text-slate-900">
                        <option value="block">ڕاگرتنی تەواو (قەدەغەکردنی دەفتەر و مامەڵە)</option>
                        <option value="alert">تەنها تێبینی و ئاگادارکردنەوە لەسەر شاشە</option>
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-slate-700 dark:text-slate-700 mb-1">ژمارەی شاسی (VIN)</label>
                    <input type="text" name="chassis_number" dir="ltr" class="w-full bg-slate-50 dark:bg-slate-50 border border-slate-300 dark:border-slate-300 rounded-xl px-3 py-2 font-mono uppercase text-slate-900 dark:text-slate-900">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 dark:text-slate-700 mb-1">ژمارەی تابلۆ</label>
                    <input type="text" name="plate_number" dir="ltr" class="w-full bg-slate-50 dark:bg-slate-50 border border-slate-300 dark:border-slate-300 rounded-xl px-3 py-2 font-mono uppercase text-slate-900 dark:text-slate-900">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 dark:text-slate-700 mb-1">ناوی هاووڵاتی</label>
                    <input type="text" name="visitor_name" class="w-full bg-slate-50 dark:bg-slate-50 border border-slate-300 dark:border-slate-300 rounded-xl px-3 py-2 text-slate-900 dark:text-slate-900">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 dark:text-slate-700 mb-1">ژمارەی مۆبایل</label>
                    <input type="text" name="phone_number" dir="ltr" class="w-full bg-slate-50 dark:bg-slate-50 border border-slate-300 dark:border-slate-300 rounded-xl px-3 py-2 font-mono text-slate-900 dark:text-slate-900">
                </div>
                <div class="col-span-2">
                    <label class="block font-bold text-slate-700 dark:text-slate-700 mb-1">ژمارەی پاسپۆرت</label>
                    <input type="text" name="passport_number" dir="ltr" class="w-full bg-slate-50 dark:bg-slate-50 border border-slate-300 dark:border-slate-300 rounded-xl px-3 py-2 font-mono uppercase text-slate-900 dark:text-slate-900">
                </div>
                <div class="col-span-2">
                    <label class="block font-bold text-slate-700 dark:text-slate-700 mb-1">هۆکار / تێبینی ئەدمین *</label>
                    <textarea name="reason" rows="3" required placeholder="هۆکاری یاسایی یان تێبینی بنووسە کە لەسەر شاشە پیشان دەدرێت..." class="w-full bg-slate-50 dark:bg-slate-50 border border-slate-300 dark:border-slate-300 rounded-xl p-3 text-slate-900 dark:text-slate-900"></textarea>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-200 dark:border-slate-200">
                <button type="button" @click="showAddModal = false" class="px-4 py-2 bg-slate-200 dark:bg-slate-100 text-slate-700 dark:text-slate-700 text-xs font-bold rounded-xl">پاشگەزبوونەوە</button>
                <button type="submit" class="px-5 py-2 bg-rose-600 hover:bg-rose-500 text-white text-xs font-black rounded-xl shadow-lg">پاشەکەوتکردن</button>
            </div>
        </form>
    </div>
</div>
@endsection
