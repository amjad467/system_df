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

    $makesList = $carMakes->map(function($m) {
        return [
            'id' => $m->id,
            'name_kurdish' => $m->name_kurdish,
            'name_english' => $m->name_english ?? '',
        ];
    })->values();

    $colorsList = $carColors->map(function($c) {
        return [
            'id' => $c->id,
            'name_kurdish' => $c->name_kurdish,
            'name_english' => $c->name_english ?? '',
        ];
    })->values();

    $passportPlacesList = ($passportIssuePlaces ?? collect())->map(function($p) {
        return [
            'id' => $p->id,
            'name' => $p->name,
        ];
    })->values();

    $typeStyles = [
        1 => [
            'icon' => 'fa-book-bookmark',
            'label' => 'دەرهێنانی دەفتەر',
            'sub' => 'نوێ + بەڵێننامە',
            'day_inactive' => 'bg-emerald-50/90 hover:bg-emerald-100 text-emerald-950 border-emerald-300 hover:border-emerald-500 shadow-sm shadow-emerald-200/50',
            'dark_inactive' => 'dark:bg-emerald-950/25 dark:hover:bg-emerald-900/40 dark:text-emerald-300 dark:border-emerald-800/60',
            'active' => 'bg-gradient-to-br from-emerald-600 via-teal-600 to-emerald-700 text-white border-emerald-400 shadow-lg shadow-emerald-600/35 ring-2 ring-emerald-400',
            'icon_color' => 'text-emerald-600 dark:text-emerald-400',
            'badge' => 'bg-emerald-200/80 text-emerald-900 dark:bg-emerald-900/80 dark:text-emerald-200',
        ],
        2 => [
            'icon' => 'fa-rotate-right',
            'label' => 'تازەکردنەوەی دەفتەر',
            'sub' => 'نوێکردنەوە',
            'day_inactive' => 'bg-sky-50/90 hover:bg-sky-100 text-sky-950 border-sky-300 hover:border-sky-500 shadow-sm shadow-sky-200/50',
            'dark_inactive' => 'dark:bg-sky-950/25 dark:hover:bg-sky-900/40 dark:text-sky-300 dark:border-sky-800/60',
            'active' => 'bg-gradient-to-br from-sky-600 via-blue-600 to-sky-700 text-white border-sky-400 shadow-lg shadow-sky-600/35 ring-2 ring-sky-400',
            'icon_color' => 'text-sky-600 dark:text-sky-400',
            'badge' => 'bg-sky-200/80 text-sky-900 dark:bg-sky-900/80 dark:text-sky-200',
        ],
        3 => [
            'icon' => 'fa-signature',
            'label' => 'ناوگۆڕینی دەفتەر',
            'sub' => 'خاوەندارییەتی',
            'day_inactive' => 'bg-indigo-50/90 hover:bg-indigo-100 text-indigo-950 border-indigo-300 hover:border-indigo-500 shadow-sm shadow-indigo-200/50',
            'dark_inactive' => 'dark:bg-indigo-950/25 dark:hover:bg-indigo-900/40 dark:text-indigo-300 dark:border-indigo-800/60',
            'active' => 'bg-gradient-to-br from-indigo-600 via-violet-600 to-indigo-700 text-white border-indigo-400 shadow-lg shadow-indigo-600/35 ring-2 ring-indigo-400',
            'icon_color' => 'text-indigo-600 dark:text-indigo-400',
            'badge' => 'bg-indigo-200/80 text-indigo-900 dark:bg-indigo-900/80 dark:text-indigo-200',
        ],
        4 => [
            'icon' => 'fa-id-card-clip',
            'label' => 'دەفتەر گۆڕین',
            'sub' => 'گۆڕینی بەرگ',
            'day_inactive' => 'bg-amber-50/90 hover:bg-amber-100 text-amber-950 border-amber-300 hover:border-amber-500 shadow-sm shadow-amber-200/50',
            'dark_inactive' => 'dark:bg-amber-950/25 dark:hover:bg-amber-900/40 dark:text-amber-300 dark:border-amber-800/60',
            'active' => 'bg-gradient-to-br from-amber-500 via-orange-600 to-amber-700 text-white border-amber-400 shadow-lg shadow-amber-500/35 ring-2 ring-amber-400',
            'icon_color' => 'text-amber-600 dark:text-amber-400',
            'badge' => 'bg-amber-200/80 text-amber-900 dark:bg-amber-900/80 dark:text-amber-200',
        ],
        5 => [
            'icon' => 'fa-ban',
            'label' => 'پووچەڵکردنەوە',
            'sub' => 'هەڵوەشاندنەوە',
            'day_inactive' => 'bg-rose-50/90 hover:bg-rose-100 text-rose-950 border-rose-300 hover:border-rose-500 shadow-sm shadow-rose-200/50',
            'dark_inactive' => 'dark:bg-rose-950/25 dark:hover:bg-rose-900/40 dark:text-rose-300 dark:border-rose-800/60',
            'active' => 'bg-gradient-to-br from-rose-600 via-red-600 to-rose-700 text-white border-rose-400 shadow-lg shadow-rose-600/35 ring-2 ring-rose-400',
            'icon_color' => 'text-rose-600 dark:text-rose-400',
            'badge' => 'bg-rose-200/80 text-rose-900 dark:bg-rose-900/80 dark:text-rose-200',
        ],
        6 => [
            'icon' => 'fa-handshake-angle',
            'label' => 'بەڵێننامە',
            'sub' => 'یاسایی و گومرگی',
            'day_inactive' => 'bg-purple-50/90 hover:bg-purple-100 text-purple-950 border-purple-300 hover:border-purple-500 shadow-sm shadow-purple-200/50',
            'dark_inactive' => 'dark:bg-purple-950/25 dark:hover:bg-purple-900/40 dark:text-purple-300 dark:border-purple-800/60',
            'active' => 'bg-gradient-to-br from-purple-600 via-fuchsia-600 to-purple-700 text-white border-purple-400 shadow-lg shadow-purple-600/35 ring-2 ring-purple-400',
            'icon_color' => 'text-purple-600 dark:text-purple-400',
            'badge' => 'bg-purple-200/80 text-purple-900 dark:bg-purple-900/80 dark:text-purple-200',
        ],
        7 => [
            'icon' => 'fa-arrows-rotate',
            'label' => 'ناو و دەفتەرگۆڕین',
            'sub' => 'گۆڕینی هەردووکیان',
            'day_inactive' => 'bg-violet-50/90 hover:bg-violet-100 text-violet-950 border-violet-300 hover:border-violet-500 shadow-sm shadow-violet-200/50',
            'dark_inactive' => 'dark:bg-violet-950/25 dark:hover:bg-violet-900/40 dark:text-violet-300 dark:border-violet-800/60',
            'active' => 'bg-gradient-to-br from-violet-600 via-pink-600 to-violet-700 text-white border-violet-400 shadow-lg shadow-violet-600/35 ring-2 ring-violet-400',
            'icon_color' => 'text-violet-600 dark:text-violet-400',
            'badge' => 'bg-violet-200/80 text-violet-900 dark:bg-violet-900/80 dark:text-violet-200',
        ],
        8 => [
            'icon' => 'fa-magnifying-glass-location',
            'label' => 'پشکنین',
            'sub' => 'کەشف و ڕاپۆرت',
            'day_inactive' => 'bg-teal-50/90 hover:bg-teal-100 text-teal-950 border-teal-300 hover:border-teal-500 shadow-sm shadow-teal-200/50',
            'dark_inactive' => 'dark:bg-teal-950/25 dark:hover:bg-teal-900/40 dark:text-teal-300 dark:border-teal-800/60',
            'active' => 'bg-gradient-to-br from-teal-600 via-cyan-600 to-teal-700 text-white border-teal-400 shadow-lg shadow-teal-600/35 ring-2 ring-teal-400',
            'icon_color' => 'text-teal-600 dark:text-teal-400',
            'badge' => 'bg-teal-200/80 text-teal-900 dark:bg-teal-900/80 dark:text-teal-200',
        ],
    ];
@endphp

<style>
/* ========================================================
   Interactive Field Micro-Animations & Color Glow (Req 1)
   ======================================================== */
#mainTransactionForm input:not([type="hidden"]),
#mainTransactionForm select,
#mainTransactionForm textarea,
.modal-interactive input {
    transition: transform 0.22s cubic-bezier(0.34, 1.56, 0.64, 1), 
                box-shadow 0.22s ease, 
                border-color 0.2s ease, 
                background-color 0.2s ease;
    will-change: transform, box-shadow;
}

/* Day Mode Hover: smooth upward lift, subtle border glow, gentle sky/slate illumination */
#mainTransactionForm input:not([type="hidden"]):hover,
#mainTransactionForm select:hover,
#mainTransactionForm textarea:hover,
.modal-interactive input:hover {
    transform: translateY(-2px) scale(1.008);
    border-color: #0284c7 !important; /* sky-600 */
    background-color: #f0f9ff !important; /* light sky tint */
    box-shadow: 0 6px 16px -2px rgba(2, 132, 199, 0.2), 0 2px 6px -2px rgba(2, 132, 199, 0.12);
    z-index: 10;
}

/* Day Mode Focus */
#mainTransactionForm input:not([type="hidden"]):focus,
#mainTransactionForm select:focus,
#mainTransactionForm textarea:focus,
.modal-interactive input:focus {
    transform: translateY(-2.5px) scale(1.01);
    border-color: #0284c7 !important;
    background-color: #ffffff !important;
    box-shadow: 0 8px 22px -3px rgba(2, 132, 199, 0.28), 0 0 0 3px rgba(14, 165, 233, 0.25) !important;
    z-index: 20;
}

/* Dark Mode Hover */
.dark #mainTransactionForm input:not([type="hidden"]):hover,
.dark #mainTransactionForm select:hover,
.dark #mainTransactionForm textarea:hover,
.dark .modal-interactive input:hover {
    transform: translateY(-2px) scale(1.008);
    border-color: #38bdf8 !important; /* sky-400 */
    background-color: #0f172a !important; /* slate-900 */
    box-shadow: 0 6px 18px -2px rgba(56, 189, 248, 0.25), 0 2px 6px -2px rgba(56, 189, 248, 0.15);
    z-index: 10;
}

/* Dark Mode Focus */
.dark #mainTransactionForm input:not([type="hidden"]):focus,
.dark #mainTransactionForm select:focus,
.dark #mainTransactionForm textarea:focus,
.dark .modal-interactive input:focus {
    transform: translateY(-2.5px) scale(1.01);
    border-color: #38bdf8 !important;
    background-color: #090d16 !important;
    box-shadow: 0 8px 22px -3px rgba(56, 189, 248, 0.35), 0 0 0 3px rgba(56, 189, 248, 0.25) !important;
    z-index: 20;
}
    #mainTransactionForm label {
        font-weight: 800;
        letter-spacing: 0.01em;
    }
    #mainTransactionForm input:not([type="checkbox"]):not([type="radio"]),
    #mainTransactionForm select {
        font-weight: 700;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    #mainTransactionForm input:not([type="checkbox"]):not([type="radio"]):focus,
    #mainTransactionForm select:focus {
        outline: none;
        border-color: #0ea5e9;
        box-shadow: 0 0 0 2px rgba(14, 165, 233, 0.2);
    }
</style>

<div x-data="unifiedTransactionForm(
        {{ \Illuminate\Support\Js::from($fromTransaction) }}, 
        {{ $targetTypeId ? (int)$targetTypeId : 'null' }}, 
        {{ \Illuminate\Support\Js::from($txRates) }},
        {{ \Illuminate\Support\Js::from($makesList) }},
        {{ \Illuminate\Support\Js::from($colorsList) }},
        {{ \Illuminate\Support\Js::from($directorateCodeMap) }},
        {{ \Illuminate\Support\Js::from($passportPlacesList) }}
     )" 
     @keydown.window.alt.s.prevent="submitForm()"
     class="w-full space-y-2.5 pb-4 text-slate-800 dark:text-slate-900">

    <!-- Validation Error Alert Banner -->
    <div x-show="validationError" 
         x-cloak 
         x-transition 
         class="p-3 bg-rose-500/15 border-2 border-rose-500/60 rounded-xl text-rose-700 dark:text-rose-800 text-xs font-bold flex items-center justify-between shadow-lg">
        <div class="flex items-center gap-2">
            <i class="fa-solid fa-triangle-exclamation text-rose-500 text-base animate-bounce"></i>
            <span x-text="validationError"></span>
        </div>
        <button type="button" @click="validationError = ''" class="text-rose-600 hover:text-rose-800">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    <!-- Top Compact Header & Type Switcher -->
    <div class="bg-white dark:bg-white border border-slate-200 dark:border-slate-200 rounded-2xl p-2.5 sm:p-3 shadow-sm space-y-2">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-200 dark:border-slate-200 pb-2">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-xl bg-gradient-to-tr from-sky-500 to-indigo-600 flex items-center justify-center shadow-md text-white text-sm shrink-0">
                    <i class="fa-solid fa-file-signature"></i>
                </div>
                <div>
                    <h2 class="text-sm sm:text-base font-black text-slate-900 dark:text-slate-900 flex items-center gap-2">
                        <span>تۆمارکردنی مامەڵەی نوێ</span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-sky-500/15 text-sky-600 dark:text-sky-700 border border-sky-500/30" x-text="getTypeName()"></span>
                    </h2>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <span class="hidden sm:inline-flex items-center gap-1 text-[11px] text-slate-500 dark:text-slate-600 bg-slate-100 dark:bg-slate-100 px-2 py-1 rounded-lg border border-slate-200 dark:border-slate-300 font-mono">
                    <kbd class="text-sky-600 dark:text-sky-600 font-bold">Alt + S</kbd> پاشەکەوت
                </span>
                <a href="{{ auth()->check() && (auth()->user()->isAdmin() || auth()->user()->role === 'archiver') ? route('transactions.index') : route('dashboard') }}" 
                   class="px-3 py-1 bg-slate-100 hover:bg-slate-200 dark:bg-slate-100 dark:hover:bg-slate-200 text-slate-700 dark:text-slate-900 text-xs font-semibold rounded-xl border border-slate-200 dark:border-slate-300 transition flex items-center gap-1.5">
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    <span>گەڕانەوە</span>
                </a>
            </div>
        </div>

        <!-- Horizontal Grid Transaction Type Pills (Compact Single-Screen Design) -->
        <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-8 gap-1.5">
            @foreach($transactionTypes as $tt)
                @php
                    $style = $typeStyles[$tt->id] ?? [
                        'icon' => 'fa-file-lines',
                        'label' => $tt->name_kurdish,
                        'sub' => '',
                        'day_inactive' => 'bg-slate-50 hover:bg-slate-100 text-slate-800 border-slate-300',
                        'dark_inactive' => 'dark:bg-slate-900 dark:hover:bg-slate-800 dark:text-slate-300 dark:border-slate-800',
                        'active' => 'bg-sky-600 text-white border-sky-400 shadow-lg ring-2 ring-sky-400',
                        'icon_color' => 'text-sky-500',
                        'badge' => 'bg-slate-200 text-slate-800',
                    ];
                @endphp
                <button type="button" 
                        @click="selectType({{ $tt->id }})" 
                        :class="typeId == {{ $tt->id }} 
                            ? '{{ $style['active'] }} scale-[1.02] font-black' 
                            : '{{ $style['day_inactive'] }} {{ $style['dark_inactive'] }} hover:scale-[1.01] font-bold'" 
                        class="p-1.5 sm:p-2 rounded-xl border text-center transition-all duration-150 flex flex-col items-center justify-center gap-1 cursor-pointer min-h-[54px] relative group overflow-hidden shadow-xs">
                    
                    <div class="flex items-center justify-center w-6 h-6 rounded-lg transition shadow-xs"
                         :class="typeId == {{ $tt->id }} ? 'bg-white/20 text-slate-900' : '{{ $style['badge'] }}'">
                        <i class="fa-solid {{ $style['icon'] }} text-[11px]" :class="typeId == {{ $tt->id }} ? 'text-slate-900' : '{{ $style['icon_color'] }}'"></i>
                    </div>

                    <div class="w-full">
                        <span class="text-[11px] leading-tight block truncate w-full font-extrabold" :class="typeId == {{ $tt->id }} ? 'text-slate-900' : ''">
                            {{ $style['label'] }}
                        </span>
                    </div>

                    <!-- Active glowing indicator -->
                    <div x-show="typeId == {{ $tt->id }}" x-cloak class="absolute top-1 right-1 w-1.5 h-1.5 rounded-full bg-white animate-pulse"></div>
                </button>
            @endforeach
        </div>
    </div>

    <!-- MAIN SINGLE COMPACT FORM (3 COLUMNS) -->
    <form action="{{ route('transactions.store') }}" 
          method="POST" 
          id="mainTransactionForm" 
          @submit.prevent="submitForm()" 
          class="grid grid-cols-1 lg:grid-cols-12 gap-3 items-start">
        @csrf
        <input type="hidden" name="transaction_type_id" :value="typeId">
        <input type="hidden" name="parent_transaction_id" :value="parentTransactionId">
        <input type="hidden" name="num_years" :value="numYears">
        <input type="hidden" name="start_date" :value="startDate">
        <input type="hidden" name="end_date" :value="endDate">
        <input type="hidden" name="car_make_id" :value="carMakeId">

        <!-- ==========================================
             COLUMN 1: VEHICLE & CHASSIS (Lg: 4 Cols)
             ========================================== -->
        <div class="lg:col-span-4 bg-white dark:bg-white border border-slate-200 dark:border-slate-200 rounded-2xl p-3 shadow-sm space-y-2.5 flex flex-col justify-between">
            <div class="space-y-2">
                <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-200 pb-2">
                    <h3 class="text-xs font-black text-sky-600 dark:text-sky-600 flex items-center gap-1.5 uppercase">
                        <i class="fa-solid fa-car"></i>
                        <span>١. زانیاری ئۆتۆمبێل و تابلۆ</span>
                    </h3>
                    <span class="text-[10px] text-slate-600 font-mono">VIN & Plate</span>
                </div>

                <!-- QUICK LEGACY DATA SEARCH (CHASSIS, PLATE, BOOKLET, PHONE) -->
                <div class="p-2.5 bg-gradient-to-r from-sky-50 dark:from-sky-50 via-indigo-50 dark:via-indigo-50 to-slate-50 dark:to-slate-50 border border-sky-400/40 dark:border-sky-500/30 rounded-xl space-y-1.5 shadow-xs">
                    <div class="flex items-center justify-between">
                        <label class="text-[11px] font-black text-sky-800 dark:text-sky-700 flex items-center gap-1">
                            <i class="fa-solid fa-bolt text-amber-500"></i>
                            <span>سێرچی خێرای داتای کۆن و پێشوو:</span>
                        </label>
                        <span class="text-[9px] text-slate-500 dark:text-slate-600 font-mono">شاسی • تابلۆ • دەفتەر • مۆبایل</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <div class="relative flex-1">
                            <input type="text" 
                                   x-model="legacySearchQuery" 
                                   @keydown.enter.prevent="searchLegacyData(legacySearchQuery)"
                                   placeholder="شاسی، تابلۆ (21A...)، دەفتەر یان مۆبایل..."
                                   class="w-full bg-white dark:bg-slate-50 border border-slate-300 dark:border-slate-300 rounded-lg pr-7 pl-2 py-1.5 text-xs text-slate-900 dark:text-slate-900 font-mono font-bold focus:border-sky-500 focus:outline-none">
                            <i class="fa-solid fa-magnifying-glass absolute right-2 top-2 text-slate-600 text-xs"></i>
                        </div>
                        <button type="button" 
                                @click="searchLegacyData(legacySearchQuery)" 
                                class="px-3 py-1.5 bg-gradient-to-r from-sky-600 to-indigo-600 hover:from-sky-500 hover:to-indigo-500 text-white rounded-lg text-xs font-bold transition flex items-center gap-1 whitespace-nowrap shadow-xs cursor-pointer active:scale-95">
                            <i class="fa-solid fa-download text-[10px]"></i>
                            <span>هێنانەوە</span>
                        </button>
                    </div>
                    <div x-show="legacySearchMsg" x-cloak class="text-[10px] font-bold transition" :class="chassisFound ? 'text-emerald-600 dark:text-emerald-600' : 'text-amber-600 dark:text-amber-600'" x-text="legacySearchMsg"></div>
                </div>

                <!-- CHASSIS NUMBER (SPOTLIGHT WITH INSTANT LOOKUP) -->
                <div class="p-2.5 bg-slate-50 dark:bg-slate-50/80 border-2 rounded-xl space-y-1.5 transition"
                     :class="missingField === 'chassisNumber' ? 'border-rose-500 ring-2 ring-rose-500/30' : (chassisFound ? 'border-emerald-500/60' : 'border-sky-500/40')">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-black text-slate-800 dark:text-sky-700 flex items-center gap-1">
                            <i class="fa-solid fa-barcode text-sky-500"></i>
                            <span>ژمارەی شاسی (Chassis VIN) *</span>
                        </label>
                        <div class="flex items-center gap-2">
                            <span class="text-[10px] font-mono font-bold px-1.5 py-0.5 rounded transition"
                                  :class="chassisNumber && chassisNumber.length === 17 ? 'bg-emerald-100 text-emerald-600 dark:text-emerald-700 border border-emerald-500/30' : (chassisNumber && chassisNumber.length > 0 ? 'bg-sky-500/10 text-sky-600 dark:text-sky-700' : 'text-slate-700')"
                                  x-text="(chassisNumber ? chassisNumber.length : 0) + ' / 17'"></span>
                            <span x-show="isCheckingChassis" x-cloak class="text-[11px] text-sky-500 flex items-center gap-1 font-bold animate-pulse font-mono">
                                <i class="fa-solid fa-spinner fa-spin"></i> پشکنین...
                            </span>
                        </div>
                    </div>

                    <input type="text" 
                           id="input_chassisNumber"
                           name="chassis_number" 
                           x-model="chassisNumber" 
                           maxlength="17"
                           @input="onChassisInput($event)" 
                           @blur="lookupByChassis()" 
                           @keydown.enter.prevent="lookupByChassis(); focusNext('visitorName')" 
                           required 
                           autofocus
                           dir="ltr"
                           lang="en"
                           style="text-transform: uppercase;"
                           placeholder="17-DIGIT CHASSIS VIN NUMBER" 
                           class="w-full bg-white dark:bg-white border border-slate-300 dark:border-slate-300 focus:border-sky-500 rounded-lg px-2.5 py-1.5 text-xs text-slate-900 dark:text-slate-900 font-mono font-bold tracking-widest uppercase transition">

                    <!-- Active Booklet Warning Alert (Only blocks when SAME vehicle: same chassis OR same plate) -->
                    <div x-show="isSameVehicleBlocked() && typeId == 1" x-cloak class="p-3.5 bg-rose-500/15 border-2 border-rose-500 rounded-xl text-rose-800 dark:text-rose-800 space-y-2.5 shadow-md">
                        <div class="flex items-center justify-between font-black text-xs sm:text-sm flex-wrap gap-1.5">
                            <span class="flex items-center gap-1.5">
                                <i class="fa-solid fa-triangle-exclamation text-rose-500 text-base animate-pulse"></i>
                                <span x-text="searchBy === 'person' ? 'ئاگاداری گرنگ بۆ فەرمانبەر: سەیری زانیارییە تازەکان بکە!' : 'ئەم ئۆتۆمبێلە دەفتەری پێشووی پووچەڵ نەکردووەتەوە!'"></span>
                            </span>
                            <span class="text-[11px] bg-rose-600 text-white px-2.5 py-0.5 rounded-md font-mono" x-text="activeBooklet ? activeBooklet.barcode : ''"></span>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 text-[11px] font-mono bg-white/70 dark:bg-white px-2.5 py-1.5 rounded-lg border border-rose-300/60 dark:border-rose-700/60">
                            <span>شاسی: <strong class="text-slate-900 dark:text-slate-900" x-text="activeBooklet ? (activeBooklet.chassis_number || '-') : ''"></strong></span>
                            <span class="text-slate-600">|</span>
                            <span>تابلۆ: <strong class="text-amber-600 dark:text-amber-600" x-text="activeBooklet ? ((activeBooklet.plate_number || '-') + (activeBooklet.plate_type_name ? ' (' + activeBooklet.plate_type_name + ')' : '')) : ''"></strong></span>
                        </div>

                        <!-- تێبینی گەورە کاتێک بە ناو یان مۆبایل گەڕان کراوە -->
                        <div x-show="searchBy === 'person'" class="p-2.5 bg-amber-500/15 border-2 border-amber-500/70 rounded-xl text-amber-950 dark:text-amber-900 text-xs font-bold leading-relaxed">
                            <div class="flex items-center gap-1.5 text-amber-700 dark:text-amber-700 font-black mb-1">
                                <i class="fa-solid fa-circle-exclamation text-sm"></i>
                                <span>ئاگاداری فەرمانبەری پڕکردنەوەی زانیاری:</span>
                            </div>
                            ئەم هاووڵاتییە پێشتر دەفتەری چالاکی بۆ ئەم ئۆتۆمبێلە هەیە. <strong>بە هیچ شێوەیەک نابێت بۆ هەمان ئۆتۆمبێل دەرهێنانی نوێ بکەیت</strong> (تەنها پووچەڵکردنەوە یان تازەکردنەوە). ئەگەر ئۆتۆمبێلێکی ترە، تکایە سەیری زانیارییە تازەکانی بکە و دوگمەی «ئۆتۆمبێلێکی ترە» دابگرە.
                        </div>

                        <!-- تێبینی کاتێک بە شاسی یان تابلۆ گەڕان کراوە -->
                        <p x-show="searchBy !== 'person'" class="text-xs font-bold leading-relaxed">
                            ئەم ئۆتۆمبێلە (شاسی / تابلۆ) خاوەنی دەفتەری چالاکە؛ <strong class="underline">نابێت دەرهێنانی نوێی بۆ بکرێت</strong>، تەنها دەتوانیت مامەڵەی <strong class="text-rose-600 dark:text-rose-600">پووچەڵکردنەوە</strong> یان <strong class="text-emerald-600 dark:text-emerald-600">تازەکردنەوە</strong> ئەنجام بدەیت:
                        </p>

                        <!-- Fast Action Shortcuts -->
                        <div class="flex flex-wrap items-center gap-2 pt-1.5 border-t border-rose-300/50 dark:border-rose-700/50">
                            <button type="button" @click="selectType(5)" class="px-3 py-1.5 bg-rose-600 hover:bg-rose-700 text-white rounded-lg text-xs font-black transition flex items-center gap-1.5 shadow-sm cursor-pointer">
                                <i class="fa-solid fa-ban"></i>
                                <span>پووچەڵکردنەوە</span>
                            </button>
                            <button type="button" @click="selectType(2)" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-black transition flex items-center gap-1.5 shadow-sm cursor-pointer">
                                <i class="fa-solid fa-rotate"></i>
                                <span>تازەکردنەوە</span>
                            </button>
                            <button type="button" x-show="searchBy === 'person'" @click="switchToAnotherVehicle()" class="px-3 py-1.5 bg-sky-600 hover:bg-sky-700 text-white rounded-lg text-xs font-black transition flex items-center gap-1.5 shadow-sm cursor-pointer">
                                <i class="fa-solid fa-car-side"></i>
                                <span>ئۆتۆمبێلێکی ترە (تۆماری نوێ)</span>
                            </button>
                            <a :href="'/transactions/' + (activeBooklet ? activeBooklet.id : '')" target="_blank" class="px-2.5 py-1.5 bg-slate-200 dark:bg-slate-100 hover:bg-slate-300 dark:hover:bg-slate-200 text-slate-800 dark:text-slate-800 rounded-lg text-[11px] font-bold transition flex items-center gap-1 shadow-sm">
                                <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                                <span>بینینی دەفتەری پێشوو</span>
                            </a>
                        </div>
                    </div>

                    <!-- تێبینی گەورە کاتێک کارمەند ئۆتۆمبێلێکی تری هەڵبژارد بۆ هەمان هاووڵاتی -->
                    <div x-show="switchedToAnotherVehicle && typeId == 1" x-cloak class="p-3 bg-amber-500/15 border-2 border-amber-500/80 rounded-xl text-amber-900 dark:text-amber-800 space-y-1 shadow-sm">
                        <div class="flex items-center gap-2 font-black text-xs">
                            <i class="fa-solid fa-user-check text-amber-500 text-sm"></i>
                            <span>تۆمارێکی نوێ بۆ ئۆتۆمبێلێکی تری ئەم هاووڵاتییە</span>
                        </div>
                        <p class="text-[11px] font-bold leading-relaxed">
                            تکایە سەیری زانیارییە تازەکانی هاووڵاتی (پاسپۆرت، مۆبایل، ناونیشان) بکە و ژمارەی شاسی و تابلۆی ئۆتۆمبێلە نوێیەکە بنووسە — نابێت هەمان ئۆتۆمبێلی پێشوو بێت!
                        </p>
                    </div>

                    <!-- Allowed Transaction Badge for Other Types (Renewal/Cancellation) -->
                    <div x-show="isSameVehicleBlocked() && typeId != 1" x-cloak class="p-2.5 bg-emerald-500/15 border border-emerald-500/50 rounded-xl text-emerald-800 dark:text-emerald-800 space-y-1 shadow-sm">
                        <div class="flex items-center justify-between font-bold text-xs">
                            <span class="flex items-center gap-1.5">
                                <i class="fa-solid fa-circle-check text-emerald-500 text-sm"></i>
                                <span>ئەم ئۆتۆمبێلە خاوەنی دەفتەری پێشووە بە بارکۆدی <span class="font-mono font-bold" x-text="activeBooklet ? activeBooklet.barcode : ''"></span></span>
                            </span>
                            <span class="text-[10px] bg-emerald-600 text-white px-2 py-0.5 rounded-md font-bold" x-text="'مامەڵەی ' + getTypeName() + ' ڕێگەپێدراوە'"></span>
                        </div>
                        <p class="text-[11px] leading-relaxed opacity-90">
                            زانیارییەکانی دەفتەری پێشوو هێنرانەوە و پەیوەستکران؛ دەتوانیت مامەڵەی <span class="font-bold underline" x-text="getTypeName()"></span> بە سەرکەوتوویی تەواو بکەیت.
                        </p>
                    </div>

                    <!-- Found Alert Badge -->
                    <div x-show="chassisFound && chassisPreviousInfo && (!isSameVehicleBlocked() || typeId != 1)" x-cloak class="p-1.5 bg-emerald-500/15 border border-emerald-500/40 rounded-lg text-[11px] text-emerald-700 dark:text-emerald-800 flex items-center justify-between">
                        <span class="flex items-center gap-1">
                            <i class="fa-solid fa-circle-check text-emerald-500"></i>
                            <span>شاسی دۆزرایەوە؛ زانیارییەکان هێنرانەوە.</span>
                        </span>
                        <button type="button" @click="clearChassisAutoFill()" class="text-rose-500 hover:text-rose-600 font-bold underline text-[10px] cursor-pointer">
                            سڕینەوە
                        </button>
                    </div>
                </div>

                <!-- Plate Number & Plate Type -->
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="text-[11px] font-bold text-slate-700 dark:text-slate-700">ژمارەی تابلۆ *</label>
                            <span x-show="detectedDirectorateName" x-cloak class="text-[10px] text-sky-600 dark:text-sky-600 font-bold flex items-center gap-1">
                                <i class="fa-solid fa-location-dot text-[9px]"></i>
                                <span x-text="detectedDirectorateName"></span>
                            </span>
                        </div>
                        <input type="text" 
                               id="input_plateNumber"
                               name="plate_number" 
                               x-model="plateNumber" 
                               @input="onPlateInput($event)"
                               @blur="formatAndLookupPlate()"
                               @keydown.enter.prevent="formatAndLookupPlate(); focusNext('plateTypeId')"
                               required 
                               placeholder="مثلاً: 21A12345" 
                               dir="ltr"
                               lang="en"
                               style="text-transform: uppercase;"
                               :class="missingField === 'plateNumber' ? 'border-rose-500 ring-2 ring-rose-500/30' : 'border-slate-300 dark:border-slate-300'"
                               class="w-full bg-white dark:bg-slate-50 border focus:border-sky-500 rounded-lg px-2.5 py-1.5 text-xs text-slate-900 dark:text-slate-900 font-mono font-bold tracking-wider transition">
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 dark:text-slate-700 mb-1">جۆری تابلۆ *</label>
                        <select name="plate_type_id" 
                                x-model="plateTypeId" 
                                @change="onPlateTypeChange()" 
                                class="w-full bg-white dark:bg-slate-50 border border-slate-300 dark:border-slate-300 focus:border-sky-500 rounded-lg px-2 py-1.5 text-xs text-slate-900 dark:text-slate-900 focus:outline-none">
                            @foreach($plateTypes->unique('clean_kurdish_name') as $pt)
                                <option value="{{ $pt->id }}">{{ $pt->clean_kurdish_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- CAR MAKE: SEARCHABLE COMBOBOX (Item 5) -->
                <div class="relative" x-data="{ openMakeDropdown: false, makeSearch: '' }">
                    <div class="flex items-center justify-between mb-1">
                        <label class="text-[11px] font-bold text-slate-700 dark:text-slate-700">جۆری ئۆتۆمبێل (مارکە) *</label>
                        <button type="button" @click="showCarMakeModal = true" class="text-[10px] text-sky-600 dark:text-sky-600 hover:underline">
                            <i class="fa-solid fa-plus-circle"></i> نوێ
                        </button>
                    </div>

                    <!-- Searchable Input trigger -->
                    <div class="relative">
                        <input type="text" 
                               id="input_carMakeId"
                               autocomplete="off"
                               x-model="selectedMakeKurdish" 
                               @focus="openMakeDropdown = true" 
                               @input="openMakeDropdown = true; filterMakes($event.target.value)" 
                               placeholder="بگەڕێ یان دیاریبکە (تۆیوتا، کیا...)" 
                               :class="missingField === 'carMakeId' ? 'border-rose-500 ring-2 ring-rose-500/30' : 'border-slate-300 dark:border-slate-300'"
                               class="w-full bg-white dark:bg-slate-50 border focus:border-sky-500 rounded-lg pr-2.5 pl-8 py-1.5 text-xs text-slate-900 dark:text-slate-900 font-bold transition">
                        
                        <button type="button" 
                                @click="openMakeDropdown = !openMakeDropdown" 
                                class="absolute left-2.5 top-2 text-slate-600 hover:text-sky-500 text-xs">
                            <i class="fa-solid fa-chevron-down text-[10px]"></i>
                        </button>
                    </div>

                    <!-- Searchable Dropdown List (Strictly Kurdish names, auto-fills English) -->
                    <div x-show="openMakeDropdown" 
                         @click.away="openMakeDropdown = false" 
                         x-cloak 
                         class="absolute z-50 left-0 right-0 mt-1 bg-white dark:bg-white border border-slate-300 dark:border-slate-300 rounded-xl shadow-2xl max-h-56 overflow-y-auto divide-y divide-slate-100 dark:divide-slate-200">
                        <template x-for="make in filteredMakes" :key="make.id">
                            <div @click="selectCarMake(make); openMakeDropdown = false;" 
                                 class="px-3 py-2 hover:bg-sky-50 dark:hover:bg-slate-100 cursor-pointer flex items-center justify-between text-xs transition">
                                <span class="font-bold text-slate-900 dark:text-slate-900" x-text="make.name_kurdish"></span>
                                <span class="text-[10px] font-mono text-slate-600" x-text="make.name_english"></span>
                            </div>
                        </template>
                        <div x-show="filteredMakes.length === 0" class="p-3 text-center text-xs text-slate-600">
                            هیچ مارکەیەک نەدۆزرایەوە.
                        </div>
                    </div>
                </div>

                <!-- Car Make English - Editable (Req 2B) -->
                <div x-show="isFullBookletForm()">
                    <div class="flex items-center justify-between mb-1">
                        <label class="block text-[11px] font-bold text-slate-500 dark:text-slate-600">مارکە بە ئینگلیزی (با کارمەند خۆی بینوسێت)</label>
                        <button type="button" 
                                x-show="canSaveMakeEnglishPermanently()" 
                                @click="saveCurrentMakeEnglishPermanently()" 
                                class="text-[10px] text-emerald-600 dark:text-emerald-600 hover:text-emerald-500 font-bold flex items-center gap-1 transition"
                                title="ئەم ناوە ئینگلیزییە بۆ هەمیشە بۆ ئەم مارکەیە تۆمار بکە تا لە داهاتوودا خۆی بیهێنێت">
                            <i class="fa-solid fa-floppy-disk"></i>
                            <span>پاشەکەوتکردن بۆ هەمیشە</span>
                        </button>
                    </div>
                    <input type="text" 
                           x-model="carMakeEng" 
                           dir="ltr"
                           placeholder="ناوی ئینگلیزی مارکە بنووسە..."
                           class="w-full bg-white dark:bg-slate-50 border border-slate-300 dark:border-slate-300 focus:border-sky-500 rounded-lg px-2.5 py-1.5 text-xs text-sky-600 dark:text-sky-600 font-mono font-bold tracking-wider">
                </div>

                <!-- Model Year & Color Grid -->
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 dark:text-slate-700 mb-1">مۆدێل (ساڵ) *</label>
                        <input type="text" 
                               id="input_modelYear"
                               name="model_year" 
                               x-model="modelYear" 
                               required 
                               maxlength="4" 
                               placeholder="2024" 
                               dir="ltr"
                               :class="missingField === 'modelYear' ? 'border-rose-500 ring-2 ring-rose-500/30' : 'border-slate-300 dark:border-slate-300'"
                               class="w-full bg-white dark:bg-slate-50 border focus:border-sky-500 rounded-lg px-2.5 py-1.5 text-xs text-slate-900 dark:text-slate-900 font-mono font-bold transition">
                    </div>

                    <!-- CAR COLOR: SEARCHABLE COMBOBOX -->
                    <div class="relative" x-data="{ openColorDropdown: false }">
                        <div class="flex items-center justify-between mb-1">
                            <label class="text-[11px] font-bold text-slate-700 dark:text-slate-700">ڕەنگ *</label>
                            <button type="button" @click="showCarColorModal = true" class="text-[10px] text-sky-600 dark:text-sky-600 hover:underline flex items-center gap-1 font-bold">
                                <i class="fa-solid fa-plus-circle"></i> نوێ
                            </button>
                        </div>

                        <!-- Hidden input for form submission -->
                        <input type="hidden" name="car_color_id" :value="carColorId">

                        <!-- Searchable Input trigger -->
                        <div class="relative">
                            <input type="text" 
                                   id="input_carColorId"
                                   autocomplete="off"
                                   x-model="selectedColorKurdish" 
                                   @focus="openColorDropdown = true; filterColors('')" 
                                   @input="openColorDropdown = true; filterColors($event.target.value)" 
                                   placeholder="بگەڕێ یان بنووسە (سپی، ڕەش...)" 
                                   :class="missingField === 'carColorId' ? 'border-rose-500 ring-2 ring-rose-500/30' : 'border-slate-300 dark:border-slate-300'"
                                   class="w-full bg-white dark:bg-slate-50 border focus:border-sky-500 rounded-lg pr-2.5 pl-8 py-1.5 text-xs text-slate-900 dark:text-slate-900 font-bold transition">
                            
                            <button type="button" 
                                    @click="openColorDropdown = !openColorDropdown; if(openColorDropdown) filterColors('')" 
                                    class="absolute left-2.5 top-2 text-slate-600 hover:text-sky-500 text-xs">
                                <i class="fa-solid fa-chevron-down text-[10px]"></i>
                            </button>
                        </div>

                        <!-- Searchable Dropdown List -->
                        <div x-show="openColorDropdown" 
                             @click.away="openColorDropdown = false" 
                             x-cloak 
                             class="absolute z-50 top-full left-0 right-0 mt-1 bg-white dark:bg-white border border-slate-300 dark:border-slate-300 rounded-xl shadow-2xl max-h-56 overflow-y-auto divide-y divide-slate-100 dark:divide-slate-200">
                            <template x-for="c in filteredColors" :key="c.id">
                                <div @click="selectCarColor(c); openColorDropdown = false;" 
                                     class="px-3 py-2 hover:bg-sky-50 dark:hover:bg-slate-100 cursor-pointer flex items-center justify-between text-xs transition"
                                     :class="carColorId == c.id ? 'bg-sky-50 dark:bg-sky-50 text-sky-700 dark:text-sky-700 font-bold' : ''">
                                    <span class="font-bold text-slate-900 dark:text-slate-900" x-text="c.name_kurdish"></span>
                                    <span class="text-[10px] font-mono text-slate-600" x-text="c.name_english"></span>
                                </div>
                            </template>
                            <div x-show="filteredColors.length === 0" class="p-3 text-center text-xs text-slate-600">
                                هیچ ڕەنگێک نەدۆزرایەوە.
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Car Color English (Displays & allows saving English color name) -->
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="block text-[11px] font-bold text-slate-500 dark:text-slate-600">ڕەنگ بە ئینگلیزی</label>
                        <button type="button" 
                                x-show="canSaveColorEnglishPermanently()" 
                                @click="saveCurrentColorEnglishPermanently()" 
                                class="text-[10px] text-emerald-600 dark:text-emerald-600 hover:text-emerald-500 font-bold flex items-center gap-1 transition"
                                title="ئەم ناوە ئینگلیزییە بۆ هەمیشە بۆ ئەم ڕەنگە تۆمار بکە تا لە داهاتوودا خۆی بیهێنێت">
                            <i class="fa-solid fa-floppy-disk"></i>
                            <span>پاشەکەوتکردن بۆ هەمیشە</span>
                        </button>
                    </div>
                    <input type="text" 
                           x-model="carColorEng" 
                           dir="ltr"
                           autocomplete="off"
                           placeholder="ناوی ئینگلیزی ڕەنگ (WHITE, BLACK...)"
                           class="w-full bg-white dark:bg-slate-50 border border-slate-300 dark:border-slate-300 focus:border-sky-500 rounded-lg px-2.5 py-1.5 text-xs text-sky-600 dark:text-sky-600 font-mono font-bold tracking-wider uppercase">
                </div>

                <!-- Pistons & Salana Number -->
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 dark:text-slate-700 mb-1">ژمارەی پستۆن</label>
                        <input type="number" 
                               name="piston_count" 
                               x-model="pistonCount" 
                               min="1" 
                               max="16" 
                               class="w-full bg-white dark:bg-slate-50 border border-slate-300 dark:border-slate-300 rounded-lg px-2.5 py-1.5 text-xs text-slate-900 dark:text-slate-900 font-mono">
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 dark:text-slate-700 mb-1">ژمارەی ساڵانە</label>
                        <input type="text" 
                               name="salana_number" 
                               x-model="salanaNumber" 
                               placeholder="ئارەزوومەندانە" 
                               dir="ltr"
                               class="w-full bg-white dark:bg-slate-50 border border-slate-300 dark:border-slate-300 rounded-lg px-2.5 py-1.5 text-xs text-slate-900 dark:text-slate-900 font-mono">
                    </div>
                </div>

                <!-- BUS / TRUCK / HEAVY VEHICLE TOGGLE (ئۆتۆمبێلی گەورە: پاس یان بارهەڵگر) -->
                <div class="pt-1">
                    <label class="flex items-center justify-between p-2 rounded-xl border transition cursor-pointer select-none"
                           :class="isBus ? 'bg-amber-500/15 border-amber-500/70 text-amber-900 dark:text-amber-800 ring-1 ring-amber-500/40' : 'bg-slate-50 dark:bg-slate-50/60 border-slate-200 dark:border-slate-200 text-slate-700 dark:text-slate-900 hover:bg-slate-100 dark:hover:bg-slate-100/50'">
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 rounded-lg flex items-center justify-center transition"
                                 :class="isBus ? 'bg-amber-500 text-white shadow-sm' : 'bg-slate-200 dark:bg-slate-100 text-slate-500'">
                                <i class="fa-solid fa-truck-moving text-xs"></i>
                            </div>
                            <div>
                                <span class="text-xs font-black block">ئۆتۆمبێلی گەورەیە (پاس یان بارهەڵگر)</span>
                                <span class="text-[10px] text-slate-500 dark:text-slate-600">کەشفی ئەم ئۆتۆمبێلە ٣٠,٠٠٠ دینار هەژمار دەکرێت</span>
                            </div>
                        </div>
                        <input type="checkbox" 
                               name="is_bus" 
                               value="1" 
                               x-model="isBus" 
                               @change="calculateFees()" 
                               class="w-4 h-4 rounded border-slate-400 dark:border-slate-300 text-amber-500 focus:ring-amber-500 cursor-pointer">
                    </label>
                </div>

                <!-- LOST BOOKLET OPTION (شاردراوەیە لە دەرهێنانی دەفتەری نوێ) -->
                <div x-show="typeId != 1" x-cloak class="pt-1">
                    <div class="rounded-xl border transition p-2.5"
                         :class="isBookletLost ? 'bg-amber-500/15 border-amber-500/80 text-amber-950 dark:text-amber-900 ring-1 ring-amber-500/40' : 'bg-slate-50 dark:bg-slate-50/60 border-slate-200 dark:border-slate-200 text-slate-700 dark:text-slate-900'">
                        <label class="flex items-center justify-between cursor-pointer select-none">
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 rounded-lg flex items-center justify-center transition"
                                     :class="isBookletLost ? 'bg-amber-500 text-white shadow-sm' : 'bg-slate-200 dark:bg-slate-100 text-slate-500'">
                                    <i class="fa-solid fa-file-circle-question text-xs"></i>
                                </div>
                                <div>
                                    <span class="text-xs font-black block flex items-center gap-1.5">
                                        <span>دەفتەرەکەی ونبووە؟ (زانیاری ونبوونەکان)</span>
                                        <span x-show="typeId == 5" class="text-[9px] px-1.5 py-0.2 bg-rose-600 text-white rounded font-bold">تایبەت بە پووچەڵکردنەوە</span>
                                    </span>
                                    <span class="text-[10px] text-slate-500 dark:text-slate-600">بۆ تۆمارکردنی نووسراوی بەڕێوەبەرایەتی ونبووەکان لەسەر فیشەکە</span>
                                </div>
                            </div>
                            <input type="checkbox" 
                                   name="is_booklet_lost" 
                                   value="1" 
                                   x-model="isBookletLost" 
                                   @change="if(isBookletLost && !lostLetterDate) lostLetterDate = '{{ date('Y-m-d') }}'"
                                   class="w-4 h-4 rounded border-slate-400 dark:border-slate-300 text-amber-600 focus:ring-amber-500 cursor-pointer">
                        </label>

                        <!-- Lost Letter Input Fields -->
                        <div x-show="isBookletLost" x-cloak class="mt-2.5 pt-2 border-t border-amber-500/30 grid grid-cols-1 sm:grid-cols-2 gap-2">
                            <div>
                                <label class="block text-[10px] font-black text-slate-700 dark:text-slate-700 mb-0.5">ژمارەی نووسراوی ونبووەکان <span x-show="isBookletLost" class="text-amber-500">*</span></label>
                                <input type="text" 
                                       name="lost_letter_number" 
                                       x-model="lostLetterNumber" 
                                       placeholder="بۆ نموونە: 1452/و" 
                                       dir="ltr"
                                       class="w-full bg-white dark:bg-slate-50 border border-amber-500/60 rounded-lg px-2 py-1 text-xs text-slate-900 dark:text-slate-900 font-mono font-bold focus:border-amber-500">
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-slate-700 dark:text-slate-700 mb-0.5">بەرواری نووسراوی ونبووەکان <span x-show="typeId == 5" class="text-amber-500">*</span></label>
                                <input type="date" 
                                       name="lost_letter_date" 
                                       x-model="lostLetterDate" 
                                       class="w-full bg-white dark:bg-slate-50 border border-amber-500/60 rounded-lg px-2 py-1 text-xs text-slate-900 dark:text-slate-900 font-mono font-bold focus:border-amber-500">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-[10px] font-bold text-slate-600 dark:text-slate-600 mb-0.5">بەڕێوەبەرایەتی دەرهێنەری نووسراو</label>
                                <input type="text" 
                                       name="lost_directorate_name" 
                                       x-model="lostDirectorateName" 
                                       placeholder="بەڕێوەبەرایەتی ونبووەکان" 
                                       class="w-full bg-white dark:bg-slate-50 border border-slate-300 dark:border-slate-300 rounded-lg px-2 py-1 text-xs text-slate-900 dark:text-slate-900 font-bold focus:border-amber-500">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ==========================================
             COLUMN 2: CITIZEN & DRIVERS (Lg: 4 Cols)
             ========================================== -->
        <div class="lg:col-span-4 bg-white dark:bg-white border border-slate-200 dark:border-slate-200 rounded-2xl p-3.5 shadow-sm space-y-3 flex flex-col justify-between">
            <div class="space-y-2.5">
                <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-200 pb-2">
                    <h3 class="text-xs font-black text-emerald-600 dark:text-emerald-600 flex items-center gap-1.5 uppercase">
                        <i class="fa-solid fa-user-check"></i>
                        <span>٢. هاووڵاتی و شۆفێر</span>
                    </h3>
                    <span class="text-[10px] text-slate-600 font-mono">Citizen / Driver</span>
                </div>

                <!-- 1. Phone Number -->
                <div>
                    <label class="block text-[11px] font-bold text-slate-700 dark:text-slate-700 mb-1">
                        <i class="fa-solid fa-phone text-emerald-500 ml-1"></i>
                        <span>ژمارەی مۆبایل *</span>
                    </label>
                    <input type="text" 
                           id="input_phoneNumber"
                           name="phone_number" 
                           x-model="phoneNumber" 
                           required 
                           placeholder="0770 123 4567" 
                           dir="ltr" 
                           :class="missingField === 'phoneNumber' ? 'border-rose-500 ring-2 ring-rose-500/30' : 'border-slate-300 dark:border-slate-300'"
                           class="w-full bg-white dark:bg-slate-50 border focus:border-emerald-500 rounded-lg px-2.5 py-1.5 text-xs text-slate-900 dark:text-slate-900 font-mono tracking-wider transition">
                </div>

                <!-- 1.5 Residency / ID Type Selector (پێش ناوی کەسەکە: هەرێم یان دەرەوەی هەرێم) -->
                <div x-show="[1, 2].includes(parseInt(typeId))" x-cloak
                     id="input_residencyType"
                     :class="missingField === 'residencyType' ? 'border-rose-500 ring-2 ring-rose-500/40' : 'border-slate-200 dark:border-slate-200'"
                     class="p-2 bg-slate-50 dark:bg-slate-50/70 border rounded-xl space-y-1.5 transition">
                    <div class="flex items-center justify-between">
                        <label class="text-[11px] font-black text-slate-700 dark:text-slate-800 flex items-center gap-1.5">
                            <i class="fa-solid fa-passport text-sky-500"></i>
                            <span>جۆری ناسنامە / دانیشتووی *</span>
                        </label>
                        <span x-show="!residencyType" class="text-[10px] font-bold text-amber-500 animate-pulse">هەڵبژێرە</span>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <button type="button"
                                @click="residencyType = 'kurdistan'; hasGuarantor = false; if (missingField === 'residencyType') missingField = ''; calculateFees()"
                                :class="residencyType === 'kurdistan' ? 'bg-gradient-to-br from-emerald-500 to-teal-600 text-white border-emerald-300 shadow-lg shadow-emerald-500/40 ring-2 ring-emerald-400/70 scale-[1.02]' : 'bg-emerald-50 dark:bg-emerald-50 text-emerald-800 dark:text-emerald-800 border-emerald-400/60 dark:border-emerald-600/50 hover:bg-emerald-100 dark:hover:bg-emerald-100 hover:border-emerald-500'"
                                class="px-2.5 py-2.5 rounded-xl border-2 text-[11px] font-black transition-all duration-150 flex flex-col items-center justify-center gap-0.5 text-center cursor-pointer">
                            <span class="flex items-center gap-1.5">
                                <i class="fa-solid fa-house-user text-xs"></i>
                                <span>هەرێمی کوردستان</span>
                            </span>
                            <span class="text-[9px] font-bold opacity-90">بێ کەفیل</span>
                        </button>
                        <button type="button"
                                @click="residencyType = 'outside'; hasGuarantor = true; if (missingField === 'residencyType') missingField = ''; calculateFees()"
                                :class="residencyType === 'outside' ? 'bg-gradient-to-br from-amber-500 to-orange-600 text-white border-amber-300 shadow-lg shadow-amber-500/40 ring-2 ring-amber-400/70 scale-[1.02]' : 'bg-amber-50 dark:bg-amber-50 text-amber-900 dark:text-amber-800 border-amber-400/60 dark:border-amber-600/50 hover:bg-amber-100 dark:hover:bg-amber-100 hover:border-amber-500'"
                                class="px-2.5 py-2.5 rounded-xl border-2 text-[11px] font-black transition-all duration-150 flex flex-col items-center justify-center gap-0.5 text-center cursor-pointer">
                            <span class="flex items-center gap-1.5">
                                <i class="fa-solid fa-user-shield text-xs"></i>
                                <span>دەرەوەی هەرێم</span>
                            </span>
                            <span class="text-[9px] font-bold opacity-90">عێراق / بیانی (بە کەفیل)</span>
                        </button>
                    </div>
                </div>

                <!-- 2. First Driver Name (Kurdish & English) -->
                <div class="space-y-1.5 p-2 bg-slate-50 dark:bg-slate-50/60 border border-slate-200 dark:border-slate-200 rounded-xl">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 dark:text-slate-700 mb-1">ناوی شۆفێری یەکەم (کوردی) *</label>
                        <input type="text" 
                               id="input_visitorName"
                               name="visitor_name" 
                               x-model="visitorName" 
                               @input="onKurdishInput($event, 'visitorName')" 
                               @blur="if ((!visitorNameEng || visitorNameEng.trim() === '') && visitorName) { autoFillEnglishName('visitorName', 'visitorNameEng'); }"
                               required 
                               placeholder="ناوی سیانی بە کوردی" 
                               dir="rtl" 
                               lang="ckb" 
                               :class="missingField === 'visitorName' ? 'border-rose-500 ring-2 ring-rose-500/30' : 'border-slate-300 dark:border-slate-300'"
                               class="w-full bg-white dark:bg-white border focus:border-sky-500 rounded-lg px-2.5 py-1.5 text-xs text-slate-900 dark:text-slate-900 font-bold transition">
                    </div>

                    <div x-show="isFullBookletForm()">
                        <div class="flex items-center justify-between mb-1">
                            <label class="block text-[10px] font-bold text-slate-600 dark:text-slate-600">ناوی ئینگلیزی (شۆفێری یەکەم - خۆکار)</label>
                            <button type="button" @click="autoFillEnglishName('visitorName', 'visitorNameEng')" class="text-[10px] text-amber-500 hover:underline">
                                <i class="fa-solid fa-wand-magic-sparkles"></i> وەرگێڕان
                            </button>
                        </div>
                        <input type="text" 
                               name="visitor_name_eng" 
                               x-model="visitorNameEng" 
                               @focus="if ((!visitorNameEng || visitorNameEng.trim() === '') && visitorName) { autoFillEnglishName('visitorName', 'visitorNameEng'); }"
                               @input="onEnglishInput($event, 'visitorNameEng')" 
                               placeholder="FULL NAME IN ENGLISH (CAPITAL)" 
                               dir="ltr" 
                               lang="en" 
                               style="text-transform: uppercase;" 
                               class="w-full bg-white dark:bg-white border border-slate-300 dark:border-slate-300 focus:border-amber-500 rounded-lg px-2.5 py-1.5 text-xs text-slate-900 dark:text-slate-900 uppercase font-mono tracking-wider transition">
                    </div>
                </div>

                <!-- 3. Second Driver Name (Kurdish & English) -->
                <div x-show="isFullBookletForm()" class="space-y-1.5 p-2 bg-slate-50 dark:bg-slate-50/60 border border-slate-200 dark:border-slate-200 rounded-xl">
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 dark:text-slate-600 mb-1">ناوی شۆفێری دووەم (کوردی - ئارەزوومەندانە)</label>
                        <input type="text" 
                               name="second_driver_name" 
                               x-model="secondDriverName" 
                               @input="onKurdishInput($event, 'secondDriverName')" 
                               @blur="if ((!secondDriverNameEng || secondDriverNameEng.trim() === '') && secondDriverName) { autoFillEnglishName('secondDriverName', 'secondDriverNameEng'); }"
                               placeholder="ناوی شۆفێری دووەم بە کوردی" 
                               dir="rtl" 
                               class="w-full bg-white dark:bg-white border border-slate-300 dark:border-slate-300 rounded-lg px-2.5 py-1.5 text-xs text-slate-900 dark:text-slate-900 font-bold">
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="block text-[10px] font-semibold text-slate-500 dark:text-slate-600">ناوی ئینگلیزی شۆفێری دووەم</label>
                            <button type="button" @click="autoFillEnglishName('secondDriverName', 'secondDriverNameEng')" class="text-[10px] text-amber-500 hover:underline">
                                <i class="fa-solid fa-wand-magic-sparkles"></i> وەرگێڕان
                            </button>
                        </div>
                        <input type="text" 
                               name="second_driver_name_eng" 
                               x-model="secondDriverNameEng" 
                               @focus="if ((!secondDriverNameEng || secondDriverNameEng.trim() === '') && secondDriverName) { autoFillEnglishName('secondDriverName', 'secondDriverNameEng'); }"
                               @input="onEnglishInput($event, 'secondDriverNameEng')" 
                               placeholder="SECOND DRIVER ENGLISH (CAPITAL)" 
                               dir="ltr" 
                               style="text-transform: uppercase;" 
                               class="w-full bg-white dark:bg-white border border-slate-300 dark:border-slate-300 rounded-lg px-2.5 py-1.5 text-xs text-slate-900 dark:text-slate-900 uppercase font-mono tracking-wider">
                    </div>
                </div>

                <!-- Informational Banner and Customs Letter for Cancellation (پووچەڵکردنەوە) -->
                <div x-show="typeId == 5" x-cloak class="space-y-2.5">
                    <div class="p-2.5 rounded-xl bg-sky-50 dark:bg-slate-100/80 border border-sky-200 dark:border-slate-300 text-xs text-sky-800 dark:text-sky-700 font-bold flex items-center gap-2">
                        <i class="fa-solid fa-circle-info text-sky-500"></i>
                        <span>لە مامەڵەی پووچەڵکردنەوەدا پێویست بە پاسپۆرت، بەروار، شوێن و ناونیشان ناکات.</span>
                    </div>

                    <div class="p-3.5 rounded-2xl bg-rose-50 dark:bg-rose-50 border border-rose-300 dark:border-rose-500/40 space-y-2.5">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-black text-rose-800 dark:text-rose-700 flex items-center gap-2">
                                <i class="fa-solid fa-file-contract text-rose-500"></i>
                                <span>زانیاری نووسراوی گومرگ (کاتی دەرهێنانی دەفتەر)</span>
                            </span>
                            <span class="text-[10px] text-rose-600 dark:text-rose-600 font-bold">ئەگەر هەبێت خۆی پڕدەبێتەوە، ئەگەریش نەبوو لێرە دەتوانیت تۆماری بکەیت</span>
                        </div>
                        <div class="grid grid-cols-2 gap-2.5">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 dark:text-slate-700 mb-1">ژمارەی نووسراوی گومرگ</label>
                                <input type="text" 
                                       name="no_nusraw_puchal" 
                                       x-model="noNusrawPuchal" 
                                       :disabled="typeId != 5"
                                       placeholder="نموونە: 29357" 
                                       dir="ltr" 
                                       class="w-full bg-white dark:bg-white border border-slate-300 dark:border-slate-300 rounded-lg px-2.5 py-1.5 text-xs font-mono font-bold text-slate-900 dark:text-slate-900 focus:outline-none focus:ring-2 focus:ring-rose-500/30 disabled:opacity-50 disabled:bg-slate-100 dark:disabled:bg-slate-100">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 dark:text-slate-700 mb-1">بەرواری نووسراوی گومرگ</label>
                                <input type="date" 
                                       name="date_nusraw_puchal" 
                                       x-model="dateNusrawPuchal" 
                                       :disabled="typeId != 5"
                                       dir="ltr" 
                                       class="w-full bg-white dark:bg-white border border-slate-300 dark:border-slate-300 rounded-lg px-2.5 py-1.5 text-xs font-mono font-bold text-slate-900 dark:text-slate-900 focus:outline-none focus:ring-2 focus:ring-rose-500/30 disabled:opacity-50 disabled:bg-slate-100 dark:disabled:bg-slate-100">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 4. Passport / Document Number, 5. Issue Date, 6. Issue Place, 7. Residence (Hide for Cancellation) -->
                <div x-show="typeId != 5" x-cloak class="space-y-2.5">
                    <!-- 4. Passport / Document Number & 5. Issue Date Grid -->
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 dark:text-slate-700 mb-1">ژمارەی بەڵگەنامە / پاسپۆرت</label>
                            <input type="text" 
                                   name="passport_number" 
                                   x-model="passportNumber" 
                                   @input="onEnglishInput($event, 'passportNumber')"
                                   placeholder="A12345678" 
                                   dir="ltr" 
                                   lang="en"
                                   style="text-transform: uppercase;"
                                   class="w-full bg-white dark:bg-slate-50 border border-slate-300 dark:border-slate-300 rounded-lg px-2.5 py-1.5 text-xs text-slate-900 dark:text-slate-900 font-mono uppercase">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 dark:text-slate-700 mb-1">بەرواری بەڵگەنامە</label>
                            <input type="date" 
                                   name="passport_issue_date" 
                                   x-model="passportIssueDate" 
                                   dir="ltr" 
                                   class="w-full bg-white dark:bg-slate-50 border border-slate-300 dark:border-slate-300 rounded-lg px-2 py-1.5 text-xs text-slate-900 dark:text-slate-900 font-mono">
                        </div>
                    </div>

                    <!-- 6. Issue Place -->
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="block text-[11px] font-bold text-slate-700 dark:text-slate-700">شوێنی دەرچوونی بەڵگەنامە</label>
                            <button type="button" 
                                    @click="passportPlaceTarget = 'driver'; showPassportPlaceModal = true" 
                                    class="text-[10px] text-sky-600 dark:text-sky-600 hover:text-sky-700 dark:hover:text-sky-700 font-bold flex items-center gap-1 transition cursor-pointer">
                                <i class="fa-solid fa-plus-circle"></i>
                                <span>زیادکردن</span>
                            </button>
                        </div>
                        <select name="passport_issue_place" 
                                x-model="passportIssuePlace" 
                                class="w-full bg-white dark:bg-slate-50 border border-slate-300 dark:border-slate-300 focus:border-sky-500 rounded-lg px-2 py-1.5 text-xs text-slate-900 dark:text-slate-900 font-bold transition focus:outline-none">
                            <option value="">-- هەڵبژاردنی شوێن --</option>
                            <template x-for="p in passportPlaces" :key="p.id">
                                <option :value="p.name" :selected="passportIssuePlace == p.name" x-text="p.name"></option>
                            </template>
                        </select>
                    </div>

                    <!-- 7. Driver Address / Residence -->
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 dark:text-slate-700 mb-1">
                            <i class="fa-solid fa-house-chimney text-slate-600 ml-1"></i>
                            <span>شوێنی دانیشتووی شۆفێر (ناونیشان)</span>
                        </label>
                        <input type="text" 
                               name="address" 
                               x-model="address" 
                               placeholder="مثلاً: سلێمانی - بەختیاری" 
                               class="w-full bg-white dark:bg-slate-50 border border-slate-300 dark:border-slate-300 rounded-lg px-2.5 py-1.5 text-xs text-slate-900 dark:text-slate-900">
                    </div>
                </div>

                <!-- 8. Guarantor Section (بەڵێننامەی کەفیل - بۆ دەرهێنان و تازەکردنەوەی دەفتەر) -->
                <div x-show="[1, 2].includes(parseInt(typeId))" x-cloak class="pt-1.5">
                    <div class="rounded-xl border transition p-2.5"
                         :class="hasGuarantor ? 'bg-indigo-500/15 border-indigo-500/80 text-indigo-950 dark:text-indigo-800 ring-1 ring-indigo-500/40' : 'bg-slate-50 dark:bg-slate-50/60 border-slate-200 dark:border-slate-200 text-slate-700 dark:text-slate-900'">
                        <label class="flex items-center justify-between cursor-pointer select-none">
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 rounded-lg flex items-center justify-center transition"
                                     :class="hasGuarantor ? 'bg-indigo-600 text-white shadow-sm' : 'bg-slate-200 dark:bg-slate-100 text-slate-500'">
                                    <i class="fa-solid fa-user-shield text-xs"></i>
                                </div>
                                <div>
                                    <span class="text-xs font-black block">بەڵێننامەی کەفیل (دانیشتووی دەرەوەی هەرێم)</span>
                                    <span class="text-[10px] text-slate-500 dark:text-slate-600">دوو بەڵێننامەی جیا دەردەچێت (هاووڵاتی + کەفیل) بە هەمان نرخ</span>
                                </div>
                            </div>
                            <input type="checkbox" 
                                   name="has_guarantor" 
                                   value="1" 
                                   x-model="hasGuarantor" 
                                   @change="residencyType = hasGuarantor ? 'outside' : 'kurdistan'; calculateFees()"
                                   class="w-4 h-4 rounded border-slate-400 dark:border-slate-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer">
                        </label>

                        <div x-show="hasGuarantor" x-cloak class="mt-3 pt-2.5 border-t border-indigo-500/30 space-y-2 text-xs">
                            <!-- وڵاتی کەفیل -->
                            <div>
                                <label class="block text-[10px] font-black text-indigo-800 dark:text-indigo-700 mb-1">وڵاتی کەفیل (دانیشتووی) *</label>
                                <select name="citizen_country" x-model="citizenCountry" :required="[1, 2].includes(parseInt(typeId)) && hasGuarantor"
                                        class="w-full bg-white dark:bg-slate-50 border border-indigo-500/60 rounded-lg px-2 py-1.5 text-xs font-bold text-slate-900 dark:text-slate-900">
                                    <option value="عێراق">عێراق</option>
                                    <option value="ئێران">ئێران</option>
                                    <option value="تورکیا">تورکیا</option>
                                    <option value="سوریا">سوریا</option>
                                    <option value="ئوردن">ئوردن</option>
                                    <option value="لوبنان">لوبنان</option>
                                    <option value="دەوڵەتانی تر">دەوڵەتانی تر</option>
                                </select>
                            </div>

                            <!-- ناوی سیانی کەفیل -->
                            <div>
                                <label class="block text-[10px] font-black text-slate-700 dark:text-slate-700 mb-0.5">ناوی سیانی کەفیل *</label>
                                <input type="text" name="guarantor_name" x-model="guarantorName" :required="[1, 2].includes(parseInt(typeId)) && hasGuarantor"
                                       @input="onKurdishInput($event, 'guarantorName')"
                                       placeholder="ناوی سیانی کەفیل بە کوردی"
                                       class="w-full bg-white dark:bg-slate-50 border border-indigo-500/60 rounded-lg px-2 py-1 text-xs font-bold text-slate-900 dark:text-slate-900">
                            </div>

                            <!-- ژمارەی ناسنامە و مۆبایل -->
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block text-[10px] font-black text-slate-700 dark:text-slate-700 mb-0.5">ژمارەی ناسنامە / پاسپۆرتی کەفیل *</label>
                                    <input type="text" name="guarantor_passport_number" x-model="guarantorPassportNumber" :required="[1, 2].includes(parseInt(typeId)) && hasGuarantor"
                                           @input="onEnglishInput($event, 'guarantorPassportNumber')" dir="ltr" lang="en" style="text-transform: uppercase;"
                                           placeholder="A12345678"
                                           class="w-full bg-white dark:bg-slate-50 border border-indigo-500/60 rounded-lg px-2 py-1 text-xs font-mono font-bold text-slate-900 dark:text-slate-900 uppercase">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-black text-slate-700 dark:text-slate-700 mb-0.5">مۆبایلی کەفیل *</label>
                                    <input type="text" name="guarantor_phone" x-model="guarantorPhone" :required="[1, 2].includes(parseInt(typeId)) && hasGuarantor" dir="ltr"
                                           placeholder="0770..."
                                           class="w-full bg-white dark:bg-slate-50 border border-indigo-500/60 rounded-lg px-2 py-1 text-xs font-mono font-bold text-slate-900 dark:text-slate-900">
                                </div>
                            </div>

                            <!-- ڕێکەوت و شوێنی دەرچوون -->
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block text-[10px] font-black text-slate-700 dark:text-slate-700 mb-0.5">ڕێکەوتی دەرچوون</label>
                                    <input type="date" name="guarantor_passport_issue_date" x-model="guarantorPassportIssueDate"
                                           class="w-full bg-white dark:bg-slate-50 border border-slate-300 dark:border-slate-300 rounded-lg px-2 py-1 text-xs font-mono text-slate-900 dark:text-slate-900">
                                </div>
                                <div>
                                    <div class="flex items-center justify-between mb-0.5">
                                        <label class="block text-[10px] font-black text-slate-700 dark:text-slate-700">دەرچووە لە</label>
                                        <button type="button"
                                                @click="passportPlaceTarget = 'guarantor'; showPassportPlaceModal = true"
                                                class="text-[10px] text-sky-600 dark:text-sky-600 hover:text-sky-700 dark:hover:text-sky-700 font-bold flex items-center gap-1 transition cursor-pointer">
                                            <i class="fa-solid fa-plus-circle"></i>
                                            <span>زیادکردن</span>
                                        </button>
                                    </div>
                                    <select name="guarantor_passport_issue_place"
                                            x-model="guarantorPassportIssuePlace"
                                            class="w-full bg-white dark:bg-slate-50 border border-slate-300 dark:border-slate-300 focus:border-indigo-500 rounded-lg px-2 py-1 text-xs text-slate-900 dark:text-slate-900 font-bold transition focus:outline-none">
                                        <option value="">-- هەڵبژاردنی شوێن --</option>
                                        <template x-for="p in passportPlaces" :key="p.id">
                                            <option :value="p.name" :selected="guarantorPassportIssuePlace == p.name" x-text="p.name"></option>
                                        </template>
                                    </select>
                                </div>
                            </div>

                            <!-- ناونیشانی کەفیل -->
                            <div>
                                <label class="block text-[10px] font-black text-slate-700 dark:text-slate-700 mb-0.5">ناونیشانی کەفیل</label>
                                <input type="text" name="guarantor_address" x-model="guarantorAddress"
                                       placeholder="سلێمانی - ..."
                                       class="w-full bg-white dark:bg-slate-50 border border-slate-300 dark:border-slate-300 rounded-lg px-2 py-1 text-xs text-slate-900 dark:text-slate-900">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ==========================================
             COLUMN 3: OFFICIAL & FEES (Lg: 4 Cols)
             ========================================== -->
        <div class="lg:col-span-4 bg-white dark:bg-white border border-slate-200 dark:border-slate-200 rounded-2xl p-3 shadow-sm space-y-2.5 flex flex-col justify-between">
            <div class="space-y-2">
                <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-200 pb-2">
                    <h3 class="text-xs font-black text-amber-600 dark:text-amber-600 flex items-center gap-1.5 uppercase">
                        <i class="fa-solid fa-receipt"></i>
                        <span>٣. ڕێکخستنی فەرمی و ڕسوومات</span>
                    </h3>
                    <span class="text-[10px] text-slate-600 font-mono">Rates & Officers</span>
                </div>

                <!-- Traffic Directorate (Auto-selected from plate code: 21, 22, 23, 24) -->
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="text-[11px] font-bold text-slate-700 dark:text-slate-700">بەڕێوەبەرایەتی هاتوچۆ</label>
                        <span class="text-[10px] text-slate-600 font-mono">دەستنیشانکردنی خۆکار (21، 22، 23، 24)</span>
                    </div>
                    <select name="traffic_directorate_id" 
                            x-model="directorateId" 
                            @change="onDirectorateChange()"
                            class="w-full bg-white dark:bg-slate-50 border border-slate-300 dark:border-slate-300 rounded-lg px-2.5 py-1.5 text-xs text-slate-900 dark:text-slate-900 focus:outline-none">
                        @foreach($directorates as $dir)
                            <option value="{{ $dir->id }}">{{ $dir->name_kurdish }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Validity Duration (Years) -->
                <div x-show="isFullBookletForm()" class="space-y-1.5">
                    <label class="block text-[11px] font-bold text-slate-700 dark:text-slate-700">ماوەی دەفتەر (ساڵ)</label>
                    <div class="grid grid-cols-3 gap-1.5">
                        <button type="button" 
                                @click="numYears = 1; updateDates(); calculateFees();" 
                                :class="numYears == 1 ? 'bg-sky-600 text-white font-bold' : 'bg-slate-100 dark:bg-slate-50 text-slate-700 dark:text-slate-900 border border-slate-300 dark:border-slate-200'"
                                class="py-1 rounded-lg text-xs transition cursor-pointer">
                            ١ ساڵ
                        </button>
                        <button type="button" 
                                @click="numYears = 2; updateDates(); calculateFees();" 
                                :class="numYears == 2 ? 'bg-sky-600 text-white font-bold' : 'bg-slate-100 dark:bg-slate-50 text-slate-700 dark:text-slate-900 border border-slate-300 dark:border-slate-200'"
                                class="py-1 rounded-lg text-xs transition cursor-pointer">
                            ٢ ساڵ
                        </button>
                        <button type="button" 
                                @click="numYears = 3; updateDates(); calculateFees();" 
                                :class="numYears == 3 ? 'bg-sky-600 text-white font-bold' : 'bg-slate-100 dark:bg-slate-50 text-slate-700 dark:text-slate-900 border border-slate-300 dark:border-slate-200'"
                                class="py-1 rounded-lg text-xs transition cursor-pointer">
                            ٣ ساڵ
                        </button>
                    </div>

                    <!-- بەرواری دەستپێکردن و بەسەرچوون بەپێی ڕۆژەکان -->
                    <div class="grid grid-cols-2 gap-2 pt-1 text-xs">
                        <div>
                            <span class="block text-[10px] text-slate-500 dark:text-slate-600 mb-0.5">دەستپێکردن:</span>
                            <input type="date" x-model="startDate" @change="updateDates(); calculateFees();" 
                                   class="w-full bg-white dark:bg-slate-50 border border-slate-300 dark:border-slate-200 rounded-lg px-2 py-1 text-xs font-mono font-bold text-slate-800 dark:text-slate-800">
                        </div>
                        <div>
                            <span class="block text-[10px] text-slate-500 dark:text-slate-600 mb-0.5">بەسەرچوون (ڕۆژ):</span>
                            <input type="date" x-model="endDate" @change="calculateFees();" 
                                   class="w-full bg-white dark:bg-slate-50 border border-slate-300 dark:border-slate-200 rounded-lg px-2 py-1 text-xs font-mono font-bold text-amber-600 dark:text-amber-600">
                        </div>
                    </div>
                    <div class="text-[10px] font-mono text-slate-500 flex items-center justify-between px-1">
                        <span>ماوە بەپێی ڕۆژەکان:</span>
                        <span class="font-bold text-sky-600 dark:text-sky-600" x-text="calculateDaysBetween() + ' ڕۆژ'"></span>
                    </div>
                </div>

                <!-- Live Fee Calculation Breakdown Card -->
                <div class="p-2.5 bg-slate-50 dark:bg-slate-50/80 border border-slate-200 dark:border-slate-200 rounded-xl space-y-1.5">
                    <div class="text-[11px] font-bold text-slate-500 dark:text-slate-600 border-b border-slate-200 dark:border-slate-200 pb-1 flex items-center justify-between">
                        <span>وردەکاری ڕسووماتەکان</span>
                        <span class="font-mono text-emerald-600 dark:text-emerald-600">IQD</span>
                    </div>

                    <div class="space-y-1 text-xs">
                        <div class="flex justify-between text-slate-600 dark:text-slate-700">
                            <span>ڕسووماتی مامەڵە:</span>
                            <span class="font-mono font-bold" x-text="formatNumber(fees.mainPay)"></span>
                        </div>
                        <div class="flex justify-between text-slate-600 dark:text-slate-700">
                            <span>مۆری باج و گومرگ:</span>
                            <span class="font-mono" x-text="formatNumber(fees.stampPay)"></span>
                        </div>
                        <div class="flex justify-between text-slate-600 dark:text-slate-700">
                            <span>فۆڕم و پسوولە:</span>
                            <span class="font-mono" x-text="formatNumber(fees.formPay)"></span>
                        </div>
                        <div x-show="fees.inspectionPay > 0" class="flex justify-between text-slate-600 dark:text-slate-700">
                            <span>کرێی کەشف:</span>
                            <span class="font-mono font-bold" :class="isBus ? 'text-amber-600 dark:text-amber-600 font-black' : ''" x-text="formatNumber(fees.inspectionPay)"></span>
                        </div>
                        <div x-show="fees.finePay > 0" class="flex justify-between text-rose-600 dark:text-rose-600 font-bold">
                            <span>
                                <span x-show="typeId == 3">سزای ناوگۆڕین:</span>
                                <span x-show="typeId == 4">سزای دەفتەرگۆڕین:</span>
                                <span x-show="typeId == 7">سزای ناو و دەفتەرگۆڕین:</span>
                                <span x-show="typeId != 3 && typeId != 4 && typeId != 7">سزا (غەرامە):</span>
                            </span>
                            <span class="font-mono font-black" x-text="formatNumber(fees.finePay)"></span>
                        </div>
                        <div x-show="typeId == 1" class="flex justify-between text-sky-600 dark:text-sky-600 font-semibold">
                            <span>بەڵێننامەی یاسایی (هاووڵاتی):</span>
                            <span class="font-mono" x-text="formatNumber(fees.pledgeTotal)"></span>
                        </div>
                        <div x-show="[1, 2].includes(parseInt(typeId)) && hasGuarantor" x-cloak class="flex justify-between text-indigo-600 dark:text-indigo-600 font-semibold">
                            <span>بەڵێننامەی کەفیل:</span>
                            <span class="font-mono" x-text="formatNumber(fees.guarantorPledgeTotal)"></span>
                        </div>
                    </div>

                    <div class="pt-2 border-t-2 border-slate-200 dark:border-slate-300 flex items-center justify-between">
                        <span class="text-xs font-black text-slate-900 dark:text-slate-900">کۆی کۆتایی:</span>
                        <div class="text-left">
                            <span class="text-base font-black font-mono text-emerald-600 dark:text-emerald-600" x-text="formatNumber(fees.totalPay + (typeId == 1 ? (fees.pledgeTotal + fees.guarantorPledgeTotal) : 0))"></span>
                            <span class="text-[10px] text-slate-500 block">دیناری عێراقی</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Button (Direct Executive Action) -->
            <div class="pt-1">
                <button type="submit" 
                        class="w-full py-2.5 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-black text-sm rounded-xl shadow-lg shadow-emerald-600/30 transition flex items-center justify-center gap-2 cursor-pointer">
                    <i class="fa-solid fa-floppy-disk text-base"></i>
                    <span>پاشەکەوتکردنی مامەڵە (Alt + S)</span>
                </button>
            </div>
        </div>
    </form>

    <!-- INLINE MODAL: Quick Add & Search Car Make (Req 2B) -->
    <div x-show="showCarMakeModal" x-cloak class="fixed inset-0 bg-slate-50/80 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="modal-interactive bg-white dark:bg-white border border-slate-200 dark:border-slate-300 rounded-2xl max-w-lg w-full p-5 space-y-4 shadow-2xl max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-200 pb-2">
                <h3 class="text-sm font-bold text-slate-900 dark:text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-car text-sky-500"></i>
                    <span>جۆری ئۆتۆمبێل (مارکە)</span>
                </h3>
                <button type="button" @click="showCarMakeModal = false" class="text-slate-600 hover:text-slate-600 dark:hover:text-slate-800"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <!-- Existing Makes Search & List (سێرچ و لیستی پێشوو) -->
            <div class="space-y-2 bg-slate-50 dark:bg-slate-50 p-3 rounded-xl border border-slate-200 dark:border-slate-200">
                <div class="flex items-center justify-between text-xs">
                    <label class="font-bold text-slate-700 dark:text-slate-700 flex items-center gap-1.5">
                        <i class="fa-solid fa-magnifying-glass text-sky-500"></i>
                        <span>گەڕان لە لیستی مارکە هەبووەکانی پێشوو</span>
                    </label>
                    <span class="text-[10px] text-slate-600 font-mono" x-text="allMakes.length + ' مارکە'"></span>
                </div>
                <input type="text" 
                       x-model="modalMakeSearch" 
                       placeholder="بگەڕێ لە مارکەکانی پێشوو (تۆیۆتا، نیسان، BMW...)" 
                       class="w-full bg-white dark:bg-white border border-slate-300 dark:border-slate-300 rounded-lg px-2.5 py-1.5 text-xs text-slate-900 dark:text-slate-900 font-bold focus:border-sky-500">
                
                <!-- Inline Make Edit Box (دەستکاریکردن یان نووسینی ناوی ئینگلیزی) -->
                <div x-show="editingMake" x-cloak class="p-3 bg-amber-500/10 border border-amber-500/40 rounded-xl space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-amber-500 flex items-center gap-1.5">
                            <i class="fa-solid fa-pen-to-square"></i>
                            <span>دەستکاری ناوی مارکە: <strong x-text="editingMake?.name_kurdish"></strong></span>
                        </span>
                        <button type="button" @click="cancelEditMake()" class="text-xs text-slate-600 hover:text-rose-500">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                        <div>
                            <label class="block text-[10px] font-bold text-slate-600 dark:text-slate-600 mb-0.5">ناوی کوردی مارکە</label>
                            <input type="text" x-model="editingMakeKurdish" class="w-full bg-white dark:bg-white border border-slate-300 dark:border-slate-300 rounded-lg px-2 py-1 text-xs text-slate-900 dark:text-slate-900 font-bold">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-600 dark:text-slate-600 mb-0.5">ناوی ئینگلیزی (بۆ ئەوەی خۆی بیهێنێت) *</label>
                            <input type="text" x-model="editingMakeEnglish" dir="ltr" placeholder="ENGLISH NAME..." class="w-full bg-white dark:bg-white border border-amber-500/60 rounded-lg px-2 py-1 text-xs text-sky-500 font-mono uppercase font-bold">
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 pt-1">
                        <button type="button" @click="cancelEditMake()" class="px-2.5 py-1 bg-slate-200 dark:bg-slate-100 text-slate-700 dark:text-slate-700 rounded text-xs font-bold">پەشیمانبوونەوە</button>
                        <button type="button" @click="saveEditMake()" class="px-3 py-1 bg-amber-600 hover:bg-amber-500 text-white rounded text-xs font-bold flex items-center gap-1 shadow">
                            <i class="fa-solid fa-floppy-disk"></i>
                            <span>پاشەکەوتکردن</span>
                        </button>
                    </div>
                </div>

                <div class="flex flex-wrap gap-1.5 max-h-48 overflow-y-auto pt-1">
                    <template x-for="m in modalFilteredMakes" :key="m.id">
                        <div class="inline-flex items-center border border-slate-200 dark:border-slate-300 bg-white dark:bg-white rounded-lg overflow-hidden group hover:border-sky-400 transition">
                            <button type="button" 
                                    @click="selectCarMake(m); showCarMakeModal = false;" 
                                    class="text-[11px] px-2.5 py-1 text-slate-800 dark:text-slate-800 hover:bg-sky-50 dark:hover:bg-sky-50 flex items-center gap-1.5 transition cursor-pointer">
                                <span class="font-bold" x-text="m.name_kurdish"></span>
                                <span class="text-[10px] text-slate-600 font-mono" x-show="m.name_english" x-text="m.name_english"></span>
                                <span x-show="!m.name_english" class="text-[9px] px-1 py-0.2 rounded bg-amber-100 text-amber-500 border border-amber-500/30">بێ ئینگلیزی</span>
                            </button>
                            <button type="button" 
                                    @click.stop="startEditMake(m)" 
                                    title="دەستکاری ناوی ئینگلیزی یان کوردی"
                                    class="px-1.5 py-1 text-slate-600 hover:text-amber-500 hover:bg-amber-50 dark:hover:bg-amber-50 border-r border-slate-200 dark:border-slate-200 transition">
                                <i class="fa-solid fa-pen-to-square text-[10px]"></i>
                            </button>
                            <button type="button" 
                                    @click.stop="deleteCarMake(m)" 
                                    title="سڕینەوەی ئەم مارکەیە"
                                    class="px-1.5 py-1 text-slate-700 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-50 border-r border-slate-200 dark:border-slate-200 transition">
                                <i class="fa-solid fa-trash-can text-[10px]"></i>
                            </button>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Add Truly New Make Form (با کارمەند خۆی بینوسێت) -->
            <div class="space-y-3 pt-1 border-t border-slate-200 dark:border-slate-200">
                <div class="text-xs font-black text-slate-800 dark:text-slate-800 flex items-center gap-1.5">
                    <i class="fa-solid fa-plus-circle text-emerald-500"></i>
                    <span>یاخود تۆمارکردنی جۆری نوێ (ئەگەر لە سەرەوە نەبوو):</span>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-700 mb-1">ناوی کوردی مارکە *</label>
                    <input type="text" x-model="newMakeKurdish" placeholder="مثلاً: چێری یان جێتۆر" class="w-full bg-slate-50 dark:bg-slate-50 border border-slate-300 dark:border-slate-300 rounded-xl px-3 py-2 text-xs text-slate-900 dark:text-slate-900 font-bold">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-700 mb-1">ناوی ئینگلیزی (با کارمەند خۆی بینوسێت) *</label>
                    <input type="text" x-model="newMakeEnglish" placeholder="مثلاً: CHERY یان JETOUR" dir="ltr" class="w-full bg-slate-50 dark:bg-slate-50 border border-slate-300 dark:border-slate-300 rounded-xl px-3 py-2 text-xs text-slate-900 dark:text-slate-900 uppercase font-mono font-bold">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="showCarMakeModal = false" class="px-4 py-2 bg-slate-100 dark:bg-slate-100 text-slate-600 dark:text-slate-600 text-xs font-bold rounded-xl">داخستن</button>
                    <button type="button" @click="addCarMake()" class="px-5 py-2 bg-sky-600 hover:bg-sky-500 text-white text-xs font-bold rounded-xl shadow">تۆمارکردنی مارکە</button>
                </div>
            </div>
        </div>
    </div>

    <!-- INLINE MODAL: Quick Add & Manage Car Color (Req 2A) -->
    <div x-show="showCarColorModal" x-cloak class="fixed inset-0 bg-slate-50/80 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="modal-interactive bg-white dark:bg-white border border-slate-200 dark:border-slate-300 rounded-2xl max-w-lg w-full p-5 space-y-4 shadow-2xl max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-200 pb-2">
                <h3 class="text-sm font-bold text-slate-900 dark:text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-palette text-amber-500"></i>
                    <span>بەڕێوەبردن و زیادکردنی ڕەنگی ئۆتۆمبێل</span>
                </h3>
                <button type="button" @click="showCarColorModal = false" class="text-slate-600 hover:text-slate-600 dark:hover:text-slate-800"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <!-- Existing Colors Search & List (سێرچ و سڕینەوەی ڕەنگە هەبووەکان) -->
            <div class="space-y-2 bg-slate-50 dark:bg-slate-50 p-3 rounded-xl border border-slate-200 dark:border-slate-200">
                <div class="flex items-center justify-between text-xs">
                    <label class="font-bold text-slate-700 dark:text-slate-700 flex items-center gap-1.5">
                        <i class="fa-solid fa-magnifying-glass text-amber-500"></i>
                        <span>گەڕان لە لیستی ڕەنگە هەبووەکانی پێشوو</span>
                    </label>
                    <span class="text-[10px] text-slate-600 font-mono" x-text="allColors.length + ' ڕەنگ'"></span>
                </div>
                <input type="text" 
                       x-model="modalColorSearch" 
                       placeholder="بگەڕێ لە ڕەنگەکانی پێشوو (سپی، ڕەش، سوور...)" 
                       class="w-full bg-white dark:bg-white border border-slate-300 dark:border-slate-300 rounded-lg px-2.5 py-1.5 text-xs text-slate-900 dark:text-slate-900 font-bold focus:border-amber-500">
                
                <!-- Inline Color Edit Box (دەستکاریکردن یان نووسینی ناوی ئینگلیزی) -->
                <div x-show="editingColor" x-cloak class="p-3 bg-amber-500/10 border border-amber-500/40 rounded-xl space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-amber-500 flex items-center gap-1.5">
                            <i class="fa-solid fa-pen-to-square"></i>
                            <span>دەستکاری ناوی ڕەنگ: <strong x-text="editingColor?.name_kurdish"></strong></span>
                        </span>
                        <button type="button" @click="cancelEditColor()" class="text-xs text-slate-600 hover:text-rose-500">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                        <div>
                            <label class="block text-[10px] font-bold text-slate-600 dark:text-slate-600 mb-0.5">ناوی کوردی ڕەنگ</label>
                            <input type="text" x-model="editingColorKurdish" class="w-full bg-white dark:bg-white border border-slate-300 dark:border-slate-300 rounded-lg px-2 py-1 text-xs text-slate-900 dark:text-slate-900 font-bold">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-600 dark:text-slate-600 mb-0.5">ناوی ئینگلیزی (بۆ ئەوەی خۆی بیهێنێت) *</label>
                            <input type="text" x-model="editingColorEnglish" dir="ltr" placeholder="ENGLISH COLOR..." class="w-full bg-white dark:bg-white border border-amber-500/60 rounded-lg px-2 py-1 text-xs text-amber-500 font-mono uppercase font-bold">
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 pt-1">
                        <button type="button" @click="cancelEditColor()" class="px-2.5 py-1 bg-slate-200 dark:bg-slate-100 text-slate-700 dark:text-slate-700 rounded text-xs font-bold">پەشیمانبوونەوە</button>
                        <button type="button" @click="saveEditColor()" class="px-3 py-1 bg-amber-600 hover:bg-amber-500 text-white rounded text-xs font-bold flex items-center gap-1 shadow">
                            <i class="fa-solid fa-floppy-disk"></i>
                            <span>پاشەکەوتکردن</span>
                        </button>
                    </div>
                </div>

                <div class="flex flex-wrap gap-1.5 max-h-48 overflow-y-auto pt-1">
                    <template x-for="c in modalFilteredColors" :key="c.id">
                        <div class="inline-flex items-center border border-slate-200 dark:border-slate-300 bg-white dark:bg-white rounded-lg overflow-hidden group hover:border-amber-400 transition">
                            <button type="button" 
                                    @click="selectCarColor(c); showCarColorModal = false;" 
                                    class="text-[11px] px-2.5 py-1 text-slate-800 dark:text-slate-800 hover:bg-amber-50 dark:hover:bg-amber-50 flex items-center gap-1.5 transition cursor-pointer">
                                <span class="font-bold" x-text="c.name_kurdish"></span>
                                <span class="text-[10px] text-slate-600 font-mono" x-show="c.name_english" x-text="c.name_english"></span>
                                <span x-show="!c.name_english" class="text-[9px] px-1 py-0.2 rounded bg-amber-100 text-amber-500 border border-amber-500/30">بێ ئینگلیزی</span>
                            </button>
                            <button type="button" 
                                    @click.stop="startEditColor(c)" 
                                    title="دەستکاری ناوی ئینگلیزی یان کوردی"
                                    class="px-1.5 py-1 text-slate-600 hover:text-amber-500 hover:bg-amber-50 dark:hover:bg-amber-50 border-r border-slate-200 dark:border-slate-200 transition">
                                <i class="fa-solid fa-pen-to-square text-[10px]"></i>
                            </button>
                            <button type="button" 
                                    @click.stop="deleteCarColor(c)" 
                                    title="سڕینەوەی ئەم ڕەنگە"
                                    class="px-1.5 py-1 text-slate-700 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-50 border-r border-slate-200 dark:border-slate-200 transition">
                                <i class="fa-solid fa-trash-can text-[10px]"></i>
                            </button>
                        </div>
                    </template>
                    <div x-show="modalFilteredColors.length === 0" class="w-full text-center py-2 text-xs text-slate-600">
                        هیچ ڕەنگێک نەدۆزرایەوە.
                    </div>
                </div>
            </div>

            <!-- Add Truly New Color Form -->
            <div class="space-y-3 pt-1 border-t border-slate-200 dark:border-slate-200">
                <div class="text-xs font-black text-slate-800 dark:text-slate-800 flex items-center gap-1.5">
                    <i class="fa-solid fa-plus-circle text-amber-500"></i>
                    <span>یاخود تۆمارکردنی ڕەنگی نوێ (ئەگەر لە سەرەوە نەبوو):</span>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-700 mb-1">ناوی کوردی ڕەنگ *</label>
                    <input type="text" x-model="newColorKurdish" placeholder="بۆ نموونە: ڕەساسی تۆخ، مەرەکەبی..." class="w-full bg-slate-50 dark:bg-slate-50 border border-slate-300 dark:border-slate-300 rounded-xl px-3 py-2 text-xs text-slate-900 dark:text-slate-900 font-bold">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-700 mb-1">ناوی ئینگلیزی ڕەنگ (با کارمەند خۆی بینوسێت)</label>
                    <input type="text" x-model="newColorEnglish" placeholder="DARK GREY" dir="ltr" class="w-full bg-slate-50 dark:bg-slate-50 border border-slate-300 dark:border-slate-300 rounded-xl px-3 py-2 text-xs text-slate-900 dark:text-slate-900 uppercase font-mono font-bold">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="showCarColorModal = false" class="px-4 py-2 bg-slate-100 dark:bg-slate-100 text-slate-600 dark:text-slate-600 text-xs font-bold rounded-xl">داخستن</button>
                    <button type="button" @click="addCarColor()" class="px-5 py-2 bg-amber-600 hover:bg-amber-500 text-white text-xs font-bold rounded-xl shadow">زیادکردنی ڕەنگ</button>
                </div>
            </div>
        </div>
    </div>

    <!-- INLINE MODAL: Manage & Add Passport Issue Place -->
    <div x-show="showPassportPlaceModal" x-cloak class="fixed inset-0 bg-slate-50/80 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="modal-interactive bg-white dark:bg-white border border-slate-200 dark:border-slate-300 rounded-2xl max-w-lg w-full p-5 space-y-4 shadow-2xl max-h-[85vh] flex flex-col">
            <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-200 pb-3">
                <h3 class="text-sm font-bold text-slate-900 dark:text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-map-location-dot text-sky-500"></i>
                    <span>بەڕێوەبردن و زیادکردنی شوێنی دەرچوونی پاسپۆرت</span>
                </h3>
                <button type="button" @click="showPassportPlaceModal = false" class="text-slate-600 hover:text-slate-600 dark:hover:text-slate-800">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- Existing Places List with Edit & Delete -->
            <div class="overflow-y-auto flex-1 space-y-2 max-h-56 border border-slate-200 dark:border-slate-200 rounded-xl p-2">
                <table class="w-full text-right text-xs">
                    <thead class="bg-slate-100 dark:bg-slate-100 text-slate-500 dark:text-slate-600">
                        <tr>
                            <th class="p-2">#</th>
                            <th class="p-2">ناوی شوێن / پارێزگا</th>
                            <th class="p-2 text-center">پاشەکەوت</th>
                            <th class="p-2 text-center">سڕینەوە</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-200">
                        <template x-for="(place, idx) in passportPlaces" :key="place.id">
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-100/50">
                                <td class="p-2 font-mono text-slate-600" x-text="idx + 1"></td>
                                <td class="p-2">
                                    <input type="text" 
                                           :id="'place_input_create_' + place.id"
                                           :value="place.name" 
                                           class="bg-white dark:bg-slate-100 border border-slate-200 dark:border-slate-300 rounded px-2.5 py-1 text-xs w-full text-slate-900 dark:text-slate-900 font-bold focus:border-sky-500 focus:outline-none">
                                </td>
                                <td class="p-2 text-center">
                                    <button type="button" 
                                            @click="updatePassportPlace(place.id, document.getElementById('place_input_create_' + place.id).value)" 
                                            class="px-2.5 py-1 bg-amber-600 hover:bg-amber-500 text-white rounded text-[11px] font-bold transition">
                                        پاشەکەوت
                                    </button>
                                </td>
                                <td class="p-2 text-center">
                                    <button type="button" 
                                            @click="deletePassportPlace(place.id, place.name)" 
                                            class="px-2.5 py-1 bg-rose-600/80 hover:bg-rose-600 text-white rounded text-[11px] font-bold transition" 
                                            title="سڕینەوە">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>

            <!-- Form to Add New Place -->
            <div class="space-y-2 pt-2 border-t border-slate-200 dark:border-slate-200">
                <h4 class="text-xs font-bold text-sky-600 dark:text-sky-600 flex items-center gap-1">
                    <i class="fa-solid fa-plus-circle"></i> زیادکردنی شوێنی نوێ
                </h4>
                <div class="flex gap-2">
                    <input type="text" 
                           x-model="newPassportPlaceName" 
                           @keydown.enter.prevent="addPassportPlace()" 
                           placeholder="ناوی شوێن بنووسە (مثلاً: زاخۆ، سۆران...)" 
                           class="flex-1 bg-slate-50 dark:bg-slate-50 border border-slate-300 dark:border-slate-300 rounded-xl px-3 py-2 text-xs text-slate-900 dark:text-slate-900 font-bold focus:border-sky-500 focus:outline-none">
                    <button type="button" 
                            @click="addPassportPlace()" 
                            class="px-4 py-2 bg-sky-600 hover:bg-sky-500 text-white text-xs font-bold rounded-xl shadow transition flex items-center gap-1.5 whitespace-nowrap active:scale-95">
                        <i class="fa-solid fa-plus"></i> زیادکردن
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL: Incomplete Previous Transaction & Legal Block/Alert Guard -->
    <div x-show="showAlertGuardModal" x-cloak class="fixed inset-0 bg-slate-50/85 backdrop-blur-md z-[200] flex items-center justify-center p-4">
        <div class="bg-white dark:bg-white border-2 border-rose-500/80 rounded-2xl max-w-lg w-full p-6 space-y-4 shadow-2xl text-right ring-4 ring-rose-500/20" @click.away="showAlertGuardModal = false">
            <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-200 pb-3">
                <h3 class="text-base font-black text-rose-600 dark:text-rose-600 flex items-center gap-2">
                    <span class="w-8 h-8 rounded-xl bg-rose-500/15 border border-rose-500/40 flex items-center justify-center">
                        <i class="fa-solid fa-shield-exclamation"></i>
                    </span>
                    <span>ئاگاداری و ڕێگری لە تۆمارکردنی مامەڵە!</span>
                </h3>
                <button type="button" @click="showAlertGuardModal = false" class="text-slate-600 hover:text-slate-800"><i class="fa-solid fa-xmark text-lg"></i></button>
            </div>

            <div class="space-y-3 text-xs">
                <template x-if="hasIncompletePrevious">
                    <div class="p-3.5 rounded-xl bg-rose-50 dark:bg-rose-50 border-2 border-rose-500/60 space-y-1.5">
                        <div class="font-black text-rose-700 dark:text-rose-700 text-sm flex items-center gap-1.5">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                            <span>تۆ لە جاری پێشوو هەموو ڕێکارەکانت ئەنجام نەداوە!</span>
                        </div>
                        <p class="text-slate-700 dark:text-slate-800 font-bold leading-relaxed" x-text="incompletePreviousWarning"></p>
                        <template x-if="incompletePrevious">
                            <div class="pt-1">
                                <a :href="'/transactions/' + incompletePrevious.id" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-rose-600 hover:bg-rose-500 text-white font-bold rounded-lg transition">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                    <span>کردنەوەی مامەڵە تەواونەکراوەکە (#<span x-text="incompletePrevious.barcode"></span>)</span>
                                </a>
                            </div>
                        </template>
                    </div>
                </template>

                <template x-for="blk in legalBlocks" :key="blk.id">
                    <div :class="blk.block_type === 'block' ? 'bg-rose-50 dark:bg-rose-50 border-rose-500/70' : 'bg-amber-50 dark:bg-amber-50 border-amber-500/70'"
                         class="p-3.5 rounded-xl border-2 space-y-1.5">
                        <div class="font-black text-sm flex items-center gap-1.5"
                             :class="blk.block_type === 'block' ? 'text-rose-700 dark:text-rose-700' : 'text-amber-700 dark:text-amber-700'">
                            <i class="fa-solid" :class="blk.block_type === 'block' ? 'fa-ban' : 'fa-bell'"></i>
                            <span x-text="blk.block_type === 'block' ? 'ڕاگرتنی یاسایی لەلایەن ئەدمینەوە (قەدەغەکردن)' : 'تێبینی و ئاگادارکردنەوەی ئەدمین'"></span>
                        </div>
                        <p class="text-slate-800 dark:text-slate-900 font-bold leading-relaxed" x-text="blk.reason"></p>
                        <div class="text-[10px] text-slate-500 dark:text-slate-600">
                            لەلایەن: <strong x-text="blk.created_by || 'ئەدمین'"></strong>
                            <span x-show="blk.created_at" class="font-mono mr-1" x-text="'(' + blk.created_at + ')'"></span>
                        </div>
                    </div>
                </template>
            </div>

            <button type="button" @click="showAlertGuardModal = false" class="w-full py-2.5 bg-slate-100 hover:bg-slate-200 text-white font-black text-xs rounded-xl transition cursor-pointer">
                تێگەیشتم (داخستن)
            </button>
        </div>
    </div>
</div>

<script>
function unifiedTransactionForm(initialTx, targetTypeId, txRates, makesList, colorsList, dirCodeMap, passportPlacesList) {
    return {
        typeId: targetTypeId || (initialTx ? initialTx.transaction_type_id : 1),
        parentTransactionId: initialTx ? initialTx.id : '',
        numYears: 1,
        startDate: '{{ date("Y-m-d") }}',
        endDate: '{{ date("Y-m-d", strtotime("+1 year -1 day")) }}',

        // Driver details
        visitorName: initialTx ? (initialTx.visitor_name || '') : '',
        visitorNameEng: initialTx ? (initialTx.visitor_name_eng || '') : '',
        phoneNumber: initialTx ? (initialTx.phone_number || '') : '',
        passportNumber: initialTx ? (initialTx.passport_number || '') : '',
        passportIssueDate: initialTx ? (initialTx.passport_issue_date ? String(initialTx.passport_issue_date).substring(0, 10) : '') : '',
        passportIssuePlace: initialTx ? (initialTx.passport_issue_place || '') : 'سلێمانی',
        passportPlaces: passportPlacesList || [],
        showPassportPlaceModal: false,
        passportPlaceTarget: 'driver',
        newPassportPlaceName: '',
        secondDriverName: initialTx ? (initialTx.second_driver_name || '') : '',
        secondDriverNameEng: initialTx ? (initialTx.second_driver_name_eng || '') : '',
        address: initialTx ? (initialTx.address || '') : '',

        // Vehicle details
        isBus: initialTx ? Boolean(initialTx.is_bus) : false,
        chassisNumber: initialTx ? (initialTx.chassis_number || '') : '',
        plateNumber: initialTx ? (initialTx.plate_number || '') : '',
        plateTypeId: initialTx ? (initialTx.plate_type_id || 1) : 1,
        carMakeId: initialTx ? (initialTx.car_make_id || '') : '',
        carMakeEng: initialTx && initialTx.car_make ? (initialTx.car_make.name_english || '') : '',
        selectedMakeKurdish: '',
        modelYear: initialTx ? (initialTx.model_year || '') : '',
        carColorId: initialTx ? (initialTx.car_color_id || '') : '',
        carColorEng: initialTx && initialTx.car_color ? (initialTx.car_color.name_english || '') : '',
        selectedColorKurdish: '',
        pistonCount: initialTx ? (initialTx.piston_count || 4) : 4,
        salanaNumber: initialTx ? (initialTx.salana_number || '') : '',

        // Directorate & Plate prefix code map (Req 4: 21, 22, 23, 24)
        directorateId: initialTx ? (initialTx.traffic_directorate_id || '{{ $defaultDirectorateId }}') : '{{ $defaultDirectorateId }}',
        codeMap: dirCodeMap || {},
        detectedDirectorateName: '',

        // Makes list & modal search (Req 2B)
        allMakes: makesList || [],
        filteredMakes: makesList || [],
        showCarMakeModal: false,
        modalMakeSearch: '',
        newMakeKurdish: '',
        newMakeEnglish: '',
        editingMake: null,
        editingMakeKurdish: '',
        editingMakeEnglish: '',

        // Colors list & modal (Req 2A)
        allColors: colorsList || [],
        filteredColors: colorsList || [],
        showCarColorModal: false,
        modalColorSearch: '',
        newColorKurdish: '',
        newColorEnglish: '',
        editingColor: null,
        editingColorKurdish: '',
        editingColorEnglish: '',

        // Lost Booklet State (حاڵەتی ونبوونی دەفتەر - بە دیفۆڵت ناچالاکە هەتا بەکارهێنەر خۆی چێکی نەکات)
        isBookletLost: false,
        lostLetterNumber: '',
        lostLetterDate: '{{ date("Y-m-d") }}',
        lostDirectorateName: 'بەڕێوەبەرایەتی ونبووەکان',

        // Guarantor State (بەڵێننامەی کەفیل)
        residencyType: initialTx ? (initialTx.has_guarantor ? 'outside' : 'kurdistan') : '',
        hasGuarantor: initialTx ? !!initialTx.has_guarantor : false,
        citizenCountry: 'عێراق',
        guarantorName: '',
        guarantorPassportNumber: '',
        guarantorPassportIssueDate: '',
        guarantorPassportIssuePlace: 'سلێمانی',
        guarantorAddress: '',
        guarantorPhone: '',

        // Customs Letter for Cancellation (نووسراوی گومرگ بۆ پووچەڵکردنەوە)
        noNusrawPuchal: initialTx ? (initialTx.no_nusraw_puchal || initialTx.no_nusraw_gumrg || '') : '',
        dateNusrawPuchal: initialTx ? (initialTx.date_nusraw_puchal ? String(initialTx.date_nusraw_puchal).substring(0, 10) : (initialTx.date_nusraw_gumrg ? String(initialTx.date_nusraw_gumrg).substring(0, 10) : '{{ date("Y-m-d") }}')) : '{{ date("Y-m-d") }}',

        // Chassis status & Active Booklet Duplicate Check (Req 1)
        isCheckingChassis: false,
        chassisFound: initialTx ? true : false,
        chassisPreviousInfo: initialTx || null,
        hasActiveBooklet: false,
        activeBooklet: null,
        hasIncompletePrevious: false,
        incompletePrevious: null,
        incompletePreviousWarning: '',
        legalBlocks: [],
        showAlertGuardModal: false,
        searchBy: '',
        switchedToAnotherVehicle: false,
        _chassisTimer: null,
        legacySearchQuery: '',
        legacySearchMsg: '',

        // Validation & Missing Field Indicator
        validationError: '',
        missingField: '',

        // Fees calculation state
        rates: txRates,
        fees: {
            mainPay: 0,
            stampPay: 0,
            formPay: 0,
            inspectionPay: 0,
            finePay: 0,
            pledgeTotal: 8000,
            guarantorPledgeTotal: 0,
            totalPay: 0
        },

        get modalFilteredMakes() {
            const q = (this.modalMakeSearch || '').trim().toLowerCase();
            if (!q) return this.allMakes.slice(0, 30);
            return this.allMakes.filter(m => 
                (m.name_kurdish && m.name_kurdish.toLowerCase().includes(q)) ||
                (m.name_english && m.name_english.toLowerCase().includes(q))
            ).slice(0, 50);
        },

        get modalFilteredColors() {
            const normalize = (s) => (s || '').toLowerCase()
                .replace(/[يى]/g, 'ی')
                .replace(/ك/g, 'ک')
                .replace(/ة/g, 'ە')
                .replace(/ڕ/g, 'ر')
                .replace(/ۆ/g, 'و')
                .replace(/ڵ/g, 'ل')
                .replace(/ێ/g, 'ی')
                .trim();
            const q = normalize(this.modalColorSearch);
            if (!q) return this.allColors.slice(0, 50);
            return this.allColors.filter(c => 
                normalize(c.name_kurdish).includes(q) ||
                (c.name_english && c.name_english.toLowerCase().includes(q))
            ).slice(0, 80);
        },

        init() {
            // Initialize selected make Kurdish name if already set
            if (this.carMakeId) {
                const found = this.allMakes.find(m => m.id == this.carMakeId);
                if (found) {
                    this.selectedMakeKurdish = found.name_kurdish;
                    if (!this.carMakeEng) this.carMakeEng = found.name_english;
                }
            }
            // Initialize selected color Kurdish & English names if already set
            if (this.carColorId) {
                const foundColor = this.allColors.find(c => c.id == this.carColorId);
                if (foundColor) {
                    this.selectedColorKurdish = foundColor.name_kurdish;
                    if (!this.carColorEng) this.carColorEng = foundColor.name_english || '';
                }
            }
            if (this.plateNumber) {
                this.onPlateInput(this.plateNumber);
            }
            this.calculateFees();
        },

        selectType(id) {
            this.typeId = id;
            if (parseInt(id) === 1) {
                this.isBookletLost = false;
            }
            this.calculateFees();
            this.validationError = '';
        },

        onPlateInput(e) {
            let val = (e && e.target ? e.target.value : e) || '';
            // گۆڕینی کیبۆردی کوردی/عەرەبی بۆ ئینگلیزی یەکسەر لە کاتی تایپکردندا
            if (/[\u0600-\u06FF\u0750-\u077F\uFB50-\uFDFF\uFE70-\uFEFF]/.test(val) && window.LangConvert) {
                val = window.LangConvert.toEnglish(val);
            }
            // لابردنی هەموو سپەیسێک بە شێوەی خۆکار لە کاتی تایپکردندا
            let clean = String(val).replace(/\s+/g, '');
            // گۆڕینی ژمارەی کوردی و عەرەبی بۆ ئینگلیزی و گەورەکردنی پیتەکان
            clean = clean
                .replace(/[٠-٩]/g, d => "٠١٢٣٤٥٦٧٨٩".indexOf(d))
                .replace(/[۰-۹]/g, d => "۰۱۲۳۴۵۶۷۸۹".indexOf(d))
                .toUpperCase();

            this.plateNumber = clean;
            if (e && e.target && e.target.value !== clean) {
                e.target.value = clean;
            }

            if (!clean) {
                this.detectedDirectorateName = '';
                return;
            }

            // ناسینەوەی خۆکاری پارێزگا بەپێی کۆدی دەستپێک
            if (clean.startsWith('21')) {
                if (this.codeMap['21']) this.directorateId = this.codeMap['21'];
                this.detectedDirectorateName = 'هاتووچۆی سلێمانی (21)';
            } else if (clean.startsWith('22')) {
                if (this.codeMap['22']) this.directorateId = this.codeMap['22'];
                this.detectedDirectorateName = 'هاتووچۆی هەولێر (22)';
            } else if (clean.startsWith('23')) {
                if (this.codeMap['23']) this.directorateId = this.codeMap['23'];
                this.detectedDirectorateName = 'هاتووچۆی هەڵەبجە (23)';
            } else if (clean.startsWith('24')) {
                if (this.codeMap['24']) this.directorateId = this.codeMap['24'];
                this.detectedDirectorateName = 'هاتووچۆی دهۆک (24)';
            } else {
                this.detectedDirectorateName = '';
            }
        },

        formatAndLookupPlate() {
            if (!this.plateNumber) return;
            let clean = String(this.plateNumber).replace(/\s+/g, '').toUpperCase();
            clean = clean
                .replace(/[٠-٩]/g, d => "٠١٢٣٤٥٦٧٨٩".indexOf(d))
                .replace(/[۰-۹]/g, d => "۰۱۲۳۴۵۶۷۸۹".indexOf(d));

            // ئەگەر کۆدی پارێزگای پێوە نەبوو، بەپێی بەڕێوەبەرایەتییە هەڵبژێردراوەکە پێشگری بۆ دادەنێت
            const dirMap = {
                '2': '21', // Sulaimaniyah
                '1': '22', // Erbil
                '4': '23', // Halabja
                '3': '24', // Duhok
            };
            const prefix = dirMap[String(this.directorateId)];
            if (prefix && !clean.match(/^(21|22|23|24)/)) {
                clean = prefix + clean;
            }
            this.plateNumber = clean;
            this.onPlateInput(clean);

            // گەڕان لە داتای پێشوو بەپێی تابلۆ
            if (!this.chassisFound && !this.chassisNumber) {
                this.searchLegacyData(this.plateNumber, 'plate_number');
            } else if (parseInt(this.typeId) === 1 && this.plateNumber.length >= 3) {
                this.checkPlateActiveBooklet(this.plateNumber);
            }
        },

        onDirectorateChange() {
            if (!this.plateNumber) return;
            let clean = String(this.plateNumber).replace(/\s+/g, '').toUpperCase();
            const dirMap = {
                '2': '21', // Sulaimaniyah
                '1': '22', // Erbil
                '4': '23', // Halabja
                '3': '24', // Duhok
            };
            const prefix = dirMap[String(this.directorateId)];
            if (prefix) {
                if (clean.match(/^(21|22|23|24)/)) {
                    clean = prefix + clean.substring(2);
                } else {
                    clean = prefix + clean;
                }
                this.plateNumber = clean;
                this.onPlateInput(clean);
            }
        },

        onPhoneBlur() {
            // بەس ژمارەی مۆبایلی تێدا بنووسرێت؛ چێکی دووبارە/گەڕان نەکاتەوە
            return;
        },

        getTypeName() {
            const names = {
                1: 'دەرهێنانی دەفتەر',
                2: 'تازەکردنەوەی دەفتەر',
                3: 'ناوگۆڕینی دەفتەر',
                4: 'دەفتەر گۆڕین',
                5: 'پووچەڵکردنەوە',
                6: 'بەڵێننامە',
                7: 'ناو و دەفتەرگۆڕین',
                8: 'پشکنین'
            };
            return names[this.typeId] || ('مامەڵەی #' + this.typeId);
        },

        isFullBookletForm() {
            return [1, 2, 3, 4, 7].includes(parseInt(this.typeId));
        },

        calculateDaysBetween() {
            if (!this.startDate || !this.endDate) return 0;
            const start = new Date(this.startDate);
            const end = new Date(this.endDate);
            const diffTime = end - start;
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            return diffDays > 0 ? diffDays : 0;
        },

        updateDates() {
            let start = this.startDate ? new Date(this.startDate) : new Date();
            if (isNaN(start.getTime())) start = new Date();
            const end = new Date(start.getTime());
            end.setFullYear(end.getFullYear() + parseInt(this.numYears));
            end.setDate(end.getDate() - 1);
            const y = end.getFullYear();
            const m = String(end.getMonth() + 1).padStart(2, '0');
            const d = String(end.getDate()).padStart(2, '0');
            this.endDate = `${y}-${m}-${d}`;
        },

        filterMakes(query) {
            const q = (query || '').toLowerCase().trim();
            if (!q) {
                this.filteredMakes = this.allMakes;
                return;
            }
            this.filteredMakes = this.allMakes.filter(m => 
                (m.name_kurdish && m.name_kurdish.toLowerCase().includes(q)) ||
                (m.name_english && m.name_english.toLowerCase().includes(q))
            );
        },

        selectCarMake(make) {
            this.carMakeId = make.id;
            this.selectedMakeKurdish = make.name_kurdish;
            this.carMakeEng = make.name_english;
            this.missingField = (this.missingField === 'carMakeId') ? '' : this.missingField;
        },

        filterColors(query) {
            const normalize = (s) => (s || '').toLowerCase()
                .replace(/[يى]/g, 'ی')
                .replace(/ك/g, 'ک')
                .replace(/ة/g, 'ە')
                .replace(/ڕ/g, 'ر')
                .replace(/ۆ/g, 'و')
                .replace(/ڵ/g, 'ل')
                .replace(/ێ/g, 'ی')
                .trim();

            const q = normalize(query);
            if (!q) {
                this.filteredColors = this.allColors;
                return;
            }
            this.filteredColors = this.allColors.filter(c => 
                normalize(c.name_kurdish).includes(q) ||
                (c.name_english && c.name_english.toLowerCase().includes(q))
            );
        },

        selectCarColor(color) {
            this.carColorId = color.id;
            this.selectedColorKurdish = color.name_kurdish;
            this.carColorEng = color.name_english || '';
            this.missingField = (this.missingField === 'carColorId') ? '' : this.missingField;
            this.onCarColorChange();
        },

        deleteCarMake(make) {
            if (!confirm(`ئایا دڵنیایت لە سڕینەوەی جۆری مارکەی [${make.name_kurdish}] لە سیستەم؟`)) return;
            fetch(`/lookup/car-make/${make.id}`, {
                method: "DELETE",
                headers: {
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    this.allMakes = this.allMakes.filter(m => m.id != make.id);
                    this.filterMakes(this.selectedMakeKurdish);
                    if (this.carMakeId == make.id) {
                        this.carMakeId = '';
                        this.selectedMakeKurdish = '';
                        this.carMakeEng = '';
                    }
                } else {
                    alert(data.message || 'هەڵەیەک ڕوویدا لە سڕینەوەی مارکە.');
                }
            })
            .catch(() => alert('هەڵەی پەیوەندی بە سێرڤەر بۆ سڕینەوەی مارکە.'));
        },

        deleteCarColor(color) {
            if (!confirm(`ئایا دڵنیایت لە سڕینەوەی ڕەنگی [${color.name_kurdish}] لە سیستەم؟`)) return;
            fetch(`/lookup/car-color/${color.id}`, {
                method: "DELETE",
                headers: {
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    this.allColors = this.allColors.filter(c => c.id != color.id);
                    this.filterColors(this.selectedColorKurdish);
                    if (this.carColorId == color.id) {
                        this.carColorId = '';
                        this.selectedColorKurdish = '';
                        this.carColorEng = '';
                    }
                } else {
                    alert(data.message || 'هەڵەیەک ڕوویدا لە سڕینەوەی ڕەنگ.');
                }
            })
            .catch(() => alert('هەڵەی پەیوەندی بە سێرڤەر بۆ سڕینەوەی ڕەنگ.'));
        },

        canSaveMakeEnglishPermanently() {
            if (!this.carMakeId || !this.carMakeEng) return false;
            const found = this.allMakes.find(m => m.id == this.carMakeId);
            if (!found) return false;
            return (found.name_english || '').trim().toUpperCase() !== this.carMakeEng.trim().toUpperCase();
        },

        saveCurrentMakeEnglishPermanently() {
            if (!this.carMakeId || !this.carMakeEng) return;
            const make = this.allMakes.find(m => m.id == this.carMakeId);
            if (!make) return;

            const english = this.carMakeEng.trim().toUpperCase();
            fetch(`/settings/lookups/car-makes/${make.id}`, {
                method: "PUT",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    name_kurdish: make.name_kurdish,
                    name_english: english
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success && data.item) {
                    make.name_english = data.item.name_english;
                    this.carMakeEng = data.item.name_english;
                    alert(`ناوی ئینگلیزی [${data.item.name_english}] بۆ هەمیشە بۆ مارکەی [${make.name_kurdish}] پاشەکەوتکرا! لەمەودوا خۆی دەیهێنێت.`);
                } else {
                    alert(data.message || 'هەڵەیەک ڕوویدا لە پاشەکەوتکردن.');
                }
            })
            .catch(() => alert('هەڵەی پەیوەندی بە سێرڤەر.'));
        },

        canSaveColorEnglishPermanently() {
            if (!this.carColorId || !this.carColorEng) return false;
            const found = this.allColors.find(c => c.id == this.carColorId);
            if (!found) return false;
            return (found.name_english || '').trim().toUpperCase() !== this.carColorEng.trim().toUpperCase();
        },

        saveCurrentColorEnglishPermanently() {
            if (!this.carColorId || !this.carColorEng) return;
            const color = this.allColors.find(c => c.id == this.carColorId);
            if (!color) return;

            const english = this.carColorEng.trim().toUpperCase();
            fetch(`/settings/lookups/car-colors/${color.id}`, {
                method: "PUT",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    name_kurdish: color.name_kurdish,
                    name_english: english
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success && data.item) {
                    color.name_english = data.item.name_english;
                    this.carColorEng = data.item.name_english;
                    alert(`ناوی ئینگلیزی [${data.item.name_english}] بۆ هەمیشە بۆ ڕەنگی [${color.name_kurdish}] پاشەکەوتکرا! لەمەودوا خۆی دەیهێنێت.`);
                } else {
                    alert(data.message || 'هەڵەیەک ڕوویدا لە پاشەکەوتکردن.');
                }
            })
            .catch(() => alert('هەڵەی پەیوەندی بە سێرڤەر.'));
        },

        startEditMake(make) {
            this.editingMake = make;
            this.editingMakeKurdish = make.name_kurdish || '';
            this.editingMakeEnglish = make.name_english || '';
        },

        cancelEditMake() {
            this.editingMake = null;
            this.editingMakeKurdish = '';
            this.editingMakeEnglish = '';
        },

        saveEditMake() {
            if (!this.editingMake) return;
            const id = this.editingMake.id;
            const kurdish = (this.editingMakeKurdish || '').trim();
            const english = (this.editingMakeEnglish || '').trim().toUpperCase();

            if (!kurdish) {
                alert('تکایە ناوی کوردی مارکە بنووسە!');
                return;
            }

            fetch(`/settings/lookups/car-makes/${id}`, {
                method: "PUT",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    name_kurdish: kurdish,
                    name_english: english
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success && data.item) {
                    const idx = this.allMakes.findIndex(m => m.id == id);
                    if (idx !== -1) {
                        this.allMakes[idx].name_kurdish = data.item.name_kurdish;
                        this.allMakes[idx].name_english = data.item.name_english;
                    }
                    if (this.carMakeId == id) {
                        this.selectedMakeKurdish = data.item.name_kurdish;
                        this.carMakeEng = data.item.name_english || '';
                    }
                    this.cancelEditMake();
                } else {
                    alert(data.message || 'هەڵەیەک ڕوویدا لە پاشەکەوتکردنی گۆڕانکاری.');
                }
            })
            .catch(() => alert('هەڵەی پەیوەندی بە سێرڤەر.'));
        },

        startEditColor(color) {
            this.editingColor = color;
            this.editingColorKurdish = color.name_kurdish || '';
            this.editingColorEnglish = color.name_english || '';
        },

        cancelEditColor() {
            this.editingColor = null;
            this.editingColorKurdish = '';
            this.editingColorEnglish = '';
        },

        saveEditColor() {
            if (!this.editingColor) return;
            const id = this.editingColor.id;
            const kurdish = (this.editingColorKurdish || '').trim();
            const english = (this.editingColorEnglish || '').trim().toUpperCase();

            if (!kurdish) {
                alert('تکایە ناوی کوردی ڕەنگ بنووسە!');
                return;
            }

            fetch(`/settings/lookups/car-colors/${id}`, {
                method: "PUT",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    name_kurdish: kurdish,
                    name_english: english
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success && data.item) {
                    const idx = this.allColors.findIndex(c => c.id == id);
                    if (idx !== -1) {
                        this.allColors[idx].name_kurdish = data.item.name_kurdish;
                        this.allColors[idx].name_english = data.item.name_english;
                    }
                    if (this.carColorId == id) {
                        this.selectedColorKurdish = data.item.name_kurdish;
                        this.carColorEng = data.item.name_english || '';
                    }
                    this.cancelEditColor();
                } else {
                    alert(data.message || 'هەڵەیەک ڕوویدا لە پاشەکەوتکردنی گۆڕانکاری.');
                }
            })
            .catch(() => alert('هەڵەی پەیوەندی بە سێرڤەر.'));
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
            this.chassisNumber = val;
            e.target.value = val;

            if (this._chassisTimer) clearTimeout(this._chassisTimer);
            // تەنها لە کۆتا ژمارەی شاسی (١٧ پیت/ژمارە) یان لە کاتی دەرچوون لە خانەکە چێک بکات
            if (val.length === 17) {
                this.lookupByChassis();
            }
        },

        lookupByChassis() {
            const clean = (this.chassisNumber || '').trim();
            if (clean.length < 3) return;
            this.searchLegacyData(clean, 'chassis_number');
        },

        searchLegacyData(val, field = 'query') {
            const clean = String(val || '').trim();
            if (clean.length < 2) return;

            this.isCheckingChassis = true;
            this.legacySearchMsg = 'پشکنینی داتای کۆن و پێشوو...';

            let url = `/transactions/api/lookup-previous?${field}=${encodeURIComponent(clean)}`;
            if (field === 'plate_number' && this.plateTypeId) {
                url += `&plate_type_id=${encodeURIComponent(this.plateTypeId)}`;
            }
            fetch(url)
                .then(res => res.json())
                .then(data => {
                    this.isCheckingChassis = false;
                    this.hasActiveBooklet = Boolean(data && data.has_active_booklet);
                    this.activeBooklet = (data && data.active_booklet) ? data.active_booklet : null;
                    this.hasIncompletePrevious = Boolean(data && data.has_incomplete_previous);
                    this.incompletePrevious = (data && data.incomplete_previous) ? data.incomplete_previous : null;
                    this.incompletePreviousWarning = (data && data.incomplete_previous_warning) ? data.incomplete_previous_warning : '';
                    this.legalBlocks = (data && Array.isArray(data.legal_blocks)) ? data.legal_blocks : [];
                    this.searchBy = (data && data.search_by) ? data.search_by : (field === 'phone_number' ? 'person' : 'vehicle');
                    this.switchedToAnotherVehicle = false;

                    const hasHardBlock = this.legalBlocks.some(b => b.block_type === 'block');
                    if (this.hasIncompletePrevious || this.legalBlocks.length > 0) {
                        this.showAlertGuardModal = true;
                    }

                    if (hasHardBlock) {
                        const blk = this.legalBlocks.find(b => b.block_type === 'block');
                        this.validationError = 'ڕاگرتنی یاسایی لەلایەن ئەدمینەوە لەسەر ئەم ئۆتۆمبێلە/هاووڵاتییە هەیە: ' + (blk?.reason || '');
                    } else if (this.hasIncompletePrevious) {
                        this.validationError = this.incompletePreviousWarning;
                    } else if (this.isSameVehicleBlocked() && parseInt(this.typeId) === 1) {
                        this.validationError = 'ئەم ئۆتۆمبێلە دەفتەری پێشووی پووچەڵ نەکردووەتەوە! ناتوانیت دووبارە دەرهێنان بۆ هەمان ئۆتۆمبێل بکەیت، بەڵام ئەگەر ئۆتۆمبێلێکی ترە دەتوانیت دەفتەری نوێی بۆ دەربکەیت.';
                    } else {
                        this.validationError = '';
                    }

                    if (this.hasIncompletePrevious || hasHardBlock) {
                        this.chassisFound = false;
                        this.chassisPreviousInfo = null;
                        this.legacySearchMsg = '';
                    } else if (data && data.found && data.record) {
                        this.chassisFound = true;
                        this.chassisPreviousInfo = data.record;
                        this.legacySearchMsg = 'زانیاری پێشوو دۆزرایەوە بەپێی: ' + (data.search_field || field);
                        this.populateFromPrevious(data.record);
                    } else {
                        if (field === 'query') {
                            this.legacySearchMsg = 'هیچ تۆمارێکی پێشوو نەدۆزرایەوە بەم زانیارییە.';
                        } else {
                            this.legacySearchMsg = '';
                        }
                    }
                })
                .catch(() => {
                    this.isCheckingChassis = false;
                    this.legacySearchMsg = '';
                });
        },

        populateFromPrevious(record) {
            this.parentTransactionId = record.id;
            if (record.chassis_number) {
                this.chassisNumber = String(record.chassis_number).toUpperCase().replace(/[^A-Z0-9]/g, '').slice(0, 17);
            }
            if (typeof record.is_bus !== 'undefined') {
                this.isBus = Boolean(record.is_bus);
            }
            this.visitorName = record.visitor_name || '';
            this.visitorNameEng = record.visitor_name_eng || '';
            if (!this.visitorNameEng && this.visitorName && window.LangConvert) {
                this.visitorNameEng = window.LangConvert.transliterate(this.visitorName);
            }
            this.phoneNumber = record.phone_number || '';
            this.passportNumber = record.passport_number || '';
            this.passportIssueDate = record.passport_issue_date ? String(record.passport_issue_date).substring(0, 10) : '';
            this.passportIssuePlace = record.passport_issue_place || '';
            this.secondDriverName = record.second_driver_name || '';
            this.secondDriverNameEng = record.second_driver_name_eng || '';
            if (!this.secondDriverNameEng && this.secondDriverName && window.LangConvert) {
                this.secondDriverNameEng = window.LangConvert.transliterate(this.secondDriverName);
            }
            this.address = record.address || '';

            if (record.plate_number) {
                this.plateNumber = record.plate_number;
                this.onPlateInput(this.plateNumber);
            }
            if (record.plate_type_id) this.plateTypeId = record.plate_type_id;
            
            if (record.car_make_id) {
                this.carMakeId = record.car_make_id;
                const found = this.allMakes.find(m => m.id == record.car_make_id);
                if (found) {
                    this.selectedMakeKurdish = found.name_kurdish;
                    this.carMakeEng = found.name_english;
                } else {
                    this.selectedMakeKurdish = record.car_make_kurdish || '';
                    this.carMakeEng = record.car_make_english || '';
                }
            }

            if (record.car_color_id) {
                this.carColorId = record.car_color_id;
                const foundColor = this.allColors.find(c => c.id == record.car_color_id);
                if (foundColor) {
                    this.selectedColorKurdish = foundColor.name_kurdish;
                    this.carColorEng = foundColor.name_english || '';
                } else if (record.car_color_kurdish) {
                    this.selectedColorKurdish = record.car_color_kurdish;
                    this.carColorEng = record.car_color_english || '';
                }
            }
            if (record.model_year) this.modelYear = record.model_year;
            if (record.piston_count) this.pistonCount = record.piston_count;
            if (record.salana_number) this.salanaNumber = record.salana_number;
            if (record.traffic_directorate_id) this.directorateId = record.traffic_directorate_id;

            // هەرگیز فۆڕمی ونبوون بە خۆکاری چالاک مەکە لە کاتی گەڕاندنەوەی داتای پێشوودا
            this.isBookletLost = false;
            this.lostLetterNumber = '';

            // Auto-populate customs letter ONLY for cancellation (Type 5)
            if (parseInt(this.typeId) === 5) {
                if (record.no_nusraw_gumrg) {
                    this.noNusrawPuchal = record.no_nusraw_gumrg;
                } else if (record.no_nusraw_puchal) {
                    this.noNusrawPuchal = record.no_nusraw_puchal;
                }
                if (record.date_nusraw_gumrg) {
                    this.dateNusrawPuchal = String(record.date_nusraw_gumrg).substring(0, 10);
                } else if (record.date_nusraw_puchal) {
                    this.dateNusrawPuchal = String(record.date_nusraw_puchal).substring(0, 10);
                } else if (record.transaction_date) {
                    this.dateNusrawPuchal = String(record.transaction_date).substring(0, 10);
                }
            } else {
                this.noNusrawPuchal = '';
                this.dateNusrawPuchal = '';
            }

            this.calculateFees();
        },

        clearChassisAutoFill() {
            this.chassisFound = false;
            this.chassisPreviousInfo = null;
            this.parentTransactionId = '';
            this.hasActiveBooklet = false;
            this.activeBooklet = null;
            this.legacySearchMsg = '';
            this.validationError = '';
        },

        isSameVehicleBlocked() {
            if (!this.hasActiveBooklet || !this.activeBooklet) return false;
            const curChassis = String(this.chassisNumber || '').toUpperCase().replace(/[^A-Z0-9]/g, '');
            const actChassis = String(this.activeBooklet.chassis_number || '').toUpperCase().replace(/[^A-Z0-9]/g, '');
            const curPlate = String(this.plateNumber || '').toUpperCase().replace(/[\s\-\_\/]+/g, '');
            const actPlate = String(this.activeBooklet.plate_number || '').toUpperCase().replace(/[\s\-\_\/]+/g, '');
            const actPlateType = this.activeBooklet.plate_type_id ? String(this.activeBooklet.plate_type_id) : '';
            const curPlateType = this.plateTypeId ? String(this.plateTypeId) : '';

            if (curChassis && actChassis && curChassis === actChassis) return true;
            if (curPlate && actPlate && curPlate === actPlate) {
                if (!actPlateType || !curPlateType || curPlateType === actPlateType) {
                    return true;
                }
            }
            return false;
        },

        switchToAnotherVehicle() {
            // Keep citizen personal info (name, phone, passport, address), clear only old vehicle fields
            this.chassisNumber = '';
            this.plateNumber = '';
            this.detectedDirectorateName = '';
            this.carMakeId = '';
            this.selectedMakeKurdish = '';
            this.carMakeEng = '';
            this.modelYear = '';
            this.carColorId = '';
            this.selectedColorKurdish = '';
            this.carColorEng = '';
            this.pistonCount = '';
            this.salanaNumber = '';
            this.parentTransactionId = '';
            this.chassisFound = false;
            this.chassisPreviousInfo = null;
            this.hasActiveBooklet = false;
            this.activeBooklet = null;
            this.switchedToAnotherVehicle = true;
            this.validationError = '';
            this.legacySearchMsg = 'زانیاری کەسی هاووڵاتی هێڵدرایەوە؛ تکایە سەیری زانیارییە تازەکان بکە و ئۆتۆمبێلە نوێیەکە بنووسە.';
            this.$nextTick(() => {
                const el = document.getElementById('input_chassisNumber');
                if (el) el.focus();
            });
        },

        onPlateTypeChange() {
            this.calculateFees();
            if (this.plateNumber && this.plateNumber.length >= 3) {
                // ئەگەر زانیاری پێشوو هێنرابووەوە و جۆری تابلۆکەی جیاواز بوو لە جۆری تابلۆی نوێ
                if (this.chassisPreviousInfo && String(this.chassisPreviousInfo.plate_type_id || '') !== String(this.plateTypeId || '')) {
                    // هەموو فیلدە هێنراوەکان (ئۆتۆمبێل و هاووڵاتی) بەتاڵ بکەرەوە
                    this.chassisNumber = '';
                    this.isBus = false;
                    this.carMakeId = '';
                    this.selectedMakeKurdish = '';
                    this.carMakeEng = '';
                    this.modelYear = '';
                    this.carColorId = '';
                    this.selectedColorKurdish = '';
                    this.carColorEng = '';
                    this.pistonCount = '';
                    this.salanaNumber = '';
                    this.visitorName = '';
                    this.visitorNameEng = '';
                    this.phoneNumber = '';
                    this.passportNumber = '';
                    this.passportIssueDate = '';
                    this.passportIssuePlace = 'سلێمانی';
                    this.secondDriverName = '';
                    this.secondDriverNameEng = '';
                    this.address = '';
                    this.noNusrawPuchal = '';
                    this.dateNusrawPuchal = '';
                    this.isBookletLost = false;
                    this.lostLetterNumber = '';
                    this.parentTransactionId = '';
                    this.chassisFound = false;
                    this.chassisPreviousInfo = null;
                    this.hasActiveBooklet = false;
                    this.activeBooklet = null;
                    this.switchedToAnotherVehicle = false;
                    this.validationError = '';
                    this.legacySearchMsg = '';

                    // گەڕان بەپێی ژمارەی تابلۆ + جۆری تابلۆ نوێیەکە: ئەگەر هەبێت زانیارییەکانی ئەو دەهێنێت، ئەگەر نەبێت هەموو فیلدەکان بەتاڵ دەمێننەوە
                    this.searchLegacyData(this.plateNumber, 'plate_number');
                    return;
                }

                // ئەگەر هێشتا هیچ زانیارییەک نەهێنرابووەوە، لەوانەیە بە جۆری تابلۆ نوێیەکە لە داتابەیس هەبێت
                if (!this.chassisFound && !this.chassisNumber) {
                    this.searchLegacyData(this.plateNumber, 'plate_number');
                } else if (parseInt(this.typeId) === 1) {
                    this.checkPlateActiveBooklet(this.plateNumber);
                }
            }
        },

        checkPlateActiveBooklet(plate) {
            fetch(`/transactions/api/lookup-previous?plate_number=${encodeURIComponent(plate)}&plate_type_id=${encodeURIComponent(this.plateTypeId || '')}`)
                .then(res => res.json())
                .then(data => {
                    if (data && data.has_active_booklet && data.active_booklet) {
                        this.hasActiveBooklet = true;
                        this.activeBooklet = data.active_booklet;
                        if (parseInt(this.typeId) === 1 && this.isSameVehicleBlocked()) {
                            this.validationError = 'ئەم ژمارە تابلۆ و جۆری تابلۆیە دەفتەری پێشووی پووچەڵ نەکردووەتەوە! ناتوانیت دووبارە دەرهێنان بۆ هەمان ئۆتۆمبێل بکەیت.';
                        } else {
                            this.validationError = '';
                        }
                    } else if (!this.isSameVehicleBlocked()) {
                        this.hasActiveBooklet = false;
                        this.activeBooklet = null;
                        this.validationError = '';
                    }
                })
                .catch(() => {});
        },

        onKurdishInput(e, field) {
            let val = e.target.value;
            if (/[a-zA-Z]/.test(val) && window.LangConvert) {
                val = window.LangConvert.toArabic(val, 'ar101');
            }
            this[field] = val;
            e.target.value = val;

            if (field === 'visitorName' && (!this.visitorNameEng || this.visitorNameEng.trim() === '')) {
                if (window.LangConvert) {
                    this.visitorNameEng = window.LangConvert.transliterate(val);
                }
            }
        },

        onEnglishInput(e, field) {
            let val = e.target.value;
            if (/[\u0600-\u06FF\u0750-\u077F\uFB50-\uFDFF\uFE70-\uFEFF]/.test(val) && window.LangConvert) {
                val = window.LangConvert.toEnglish(val);
            }
            val = val.toUpperCase();
            this[field] = val;
            e.target.value = val;
        },

        autoFillEnglishName(src, target) {
            const val = this[src];
            if (val && window.LangConvert) {
                this[target] = window.LangConvert.transliterate(val);
            }
        },

        onCarColorChange() {
            // Can be used for extra callbacks if needed
        },

        calculateFees() {
            const r = this.rates[this.typeId] || {};
            const typeId = parseInt(this.typeId);

            let main = 0;
            if (typeId === 1 || typeId === 2) {
                if (parseInt(this.numYears) === 3) {
                    main = (r.pay_3_year !== undefined && r.pay_3_year !== null && r.pay_3_year !== '') ? parseFloat(r.pay_3_year) : 140000;
                } else if (parseInt(this.numYears) === 2) {
                    main = (r.pay_2_year !== undefined && r.pay_2_year !== null && r.pay_2_year !== '') ? parseFloat(r.pay_2_year) : 120000;
                } else {
                    main = (r.pay_1_year !== undefined && r.pay_1_year !== null && r.pay_1_year !== '') ? parseFloat(r.pay_1_year) : 80000;
                }
            }

            let stamp = (r.stamp_pay !== undefined && r.stamp_pay !== null && r.stamp_pay !== '') ? parseFloat(r.stamp_pay) : 3000;
            let form = (r.form_pay !== undefined && r.form_pay !== null && r.form_pay !== '') ? parseFloat(r.form_pay) : 4000;
            let fine = (r.fine_pay !== undefined && r.fine_pay !== null && r.fine_pay !== '') ? parseFloat(r.fine_pay) : 0;

            let inspection = 0;
            if (typeId === 1 || typeId === 2 || typeId === 5 || typeId === 8) {
                if (this.isBus) {
                    inspection = (r.bus_inspection_pay !== undefined && r.bus_inspection_pay !== null && r.bus_inspection_pay !== '') ? parseFloat(r.bus_inspection_pay) : 30000;
                } else {
                    inspection = (r.inspection_pay !== undefined && r.inspection_pay !== null && r.inspection_pay !== '') ? parseFloat(r.inspection_pay) : 20000;
                }
            }

            if (typeId === 6) { // بەڵێننامە
                main = 0;
                fine = (r.fine_pay !== undefined && r.fine_pay !== null && r.fine_pay !== '') ? parseFloat(r.fine_pay) : 0;
                inspection = 0;
            }

            this.fees.mainPay = main;
            this.fees.stampPay = stamp;
            this.fees.formPay = form;
            this.fees.inspectionPay = inspection;
            this.fees.finePay = fine;

            // نرخ و تێچووی فۆڕمی بەڵێننامە (Type 6): تەسدیق (٣,٠٠٠) بۆ هەر بەڵێننامەیەک، پوول (٤,٠٠٠) و فۆڕم (٥,٠٠٠) یەک جار بۆ پسوولە
            const pledgeRate = this.rates[6] || {};
            const pledgeTasdiq = (pledgeRate.pledge_tasdiq_pay && parseFloat(pledgeRate.pledge_tasdiq_pay) > 0) ? parseFloat(pledgeRate.pledge_tasdiq_pay) : 3000;
            const pledgeStamp = (pledgeRate.pledge_stamp_pay && parseFloat(pledgeRate.pledge_stamp_pay) > 0) ? parseFloat(pledgeRate.pledge_stamp_pay) : ((pledgeRate.stamp_pay && parseFloat(pledgeRate.stamp_pay) > 0) ? parseFloat(pledgeRate.stamp_pay) : 4000);
            const pledgeForm = (pledgeRate.form_pay && parseFloat(pledgeRate.form_pay) > 0) ? parseFloat(pledgeRate.form_pay) : 5000;
            this.fees.pledgeTotal = (typeId === 1) ? (pledgeTasdiq + pledgeStamp + pledgeForm) : 0;
            this.fees.guarantorPledgeTotal = (typeId === 1 && this.hasGuarantor) ? pledgeTasdiq : (typeId === 2 && this.hasGuarantor ? (pledgeTasdiq + pledgeStamp + pledgeForm) : 0);

            this.fees.totalPay = main + stamp + form + inspection + fine;
        },

        formatNumber(n) {
            return new Intl.NumberFormat('en-US').format(n || 0);
        },

        focusNext(field) {
            const el = document.getElementById('input_' + field);
            if (el) el.focus();
        },

        // Smart Field Validation
        submitForm() {
            this.validationError = '';
            this.missingField = '';

            const hardLegalBlock = (this.legalBlocks || []).find(b => b.block_type === 'block');
            if (hardLegalBlock) {
                this.validationError = 'ڕاگرتنی یاسایی لەلایەن ئەدمینەوە هەیە! ناتوانرێت مامەڵە تۆمار بکرێت. هۆکار: ' + hardLegalBlock.reason;
                this.showAlertGuardModal = true;
                return;
            }

            if (this.hasIncompletePrevious) {
                this.validationError = this.incompletePreviousWarning || 'تۆ لە جاری پێشوو هەموو ڕێکارەکانت ئەنجام نەداوە!';
                this.showAlertGuardModal = true;
                return;
            }

            // Requirement 1: Check active booklet duplicate blocking ONLY for the same vehicle
            if (parseInt(this.typeId) === 1 && this.isSameVehicleBlocked()) {
                this.validationError = 'ئەم ئۆتۆمبێلە دەفتەری پێشووی پووچەڵ نەکردووەتەوە! ناتوانیت مامەڵەی دەرهێنانی نوێ بۆ هەمان ئۆتۆمبێل تۆمار بکەیت. ئەگەر ئۆتۆمبێلێکی ترە دەتوانیت دوگمەی (ئۆتۆمبێلێکی ترە) دابگریت.';
                const el = document.getElementById('input_chassisNumber');
                if (el) {
                    el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    el.focus();
                }
                return;
            }

            if (this.chassisNumber && this.chassisNumber.length > 17) {
                this.validationError = 'ژمارەی شاسی نابێت لە ١٧ پیت و ژمارە زیاتربێت!';
                this.missingField = 'chassisNumber';
                const el = document.getElementById('input_chassisNumber');
                if (el) {
                    el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    el.focus();
                }
                return;
            }

            const requiredFields = [
                { id: 'chassisNumber', name: 'ژمارەی شاسی ئۆتۆمبێل (Chassis VIN)' },
                { id: 'plateNumber', name: 'ژمارەی تابلۆی ئۆتۆمبێل' },
                { id: 'carMakeId', name: 'جۆری ئۆتۆمبێل (مارکە)' },
                { id: 'modelYear', name: 'مۆدێلی دروستکردن (ساڵ)' },
                { id: 'carColorId', name: 'ڕەنگی ئۆتۆمبێل' },
                { id: 'visitorName', name: 'ناوی هاووڵاتی (شۆفێری یەکەم)' },
                { id: 'phoneNumber', name: 'ژمارەی مۆبایلی هاووڵاتی' },
            ];

            for (const f of requiredFields) {
                const val = this[f.id];
                if (!val || String(val).trim() === '') {
                    this.validationError = `تکایە خانەی [${f.name}] پڕبکەرەوە پێش پاشەکەوتکردن!`;
                    this.missingField = f.id;
                    const el = document.getElementById('input_' + f.id);
                    if (el) {
                        el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        el.focus();
                    }
                    return;
                }
            }

            if ([1, 2].includes(parseInt(this.typeId)) && !this.residencyType) {
                this.validationError = 'تکایە سەرەتا جۆری ناسنامە / دانیشتووی هاووڵاتی دیاری بکە (هەرێمی کوردستان یان دەرەوەی هەرێم)!';
                this.missingField = 'residencyType';
                const el = document.getElementById('input_residencyType');
                if (el) {
                    el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
                return;
            }

            if ([1, 2].includes(parseInt(this.typeId)) && this.hasGuarantor) {
                if (!this.guarantorName || !this.guarantorPassportNumber || !this.guarantorPhone) {
                    this.validationError = 'تکایە هەموو زانیارییە سەرەکییەکانی کەفیل (ناو، ژمارەی ناسنامە/پاسپۆرت، مۆبایل) پڕبکەرەوە!';
                    return;
                }
            }

            // If valid, submit form
            document.getElementById('mainTransactionForm').submit();
        },

        addCarMake() {
            if (!this.newMakeKurdish || !this.newMakeEnglish) {
                alert('تکایە هەردوو ناوی کوردی و ئینگلیزی مارکە بنووسە!');
                return;
            }
            fetch("{{ route('lookup.car_make') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    name_kurdish: this.newMakeKurdish,
                    name_english: this.newMakeEnglish
                })
            })
            .then(res => res.json())
            .then(data => {
                const make = data.item || data.make;
                if (data.success && make) {
                    this.allMakes.unshift(make);
                    this.selectCarMake(make);
                    this.showCarMakeModal = false;
                    this.newMakeKurdish = '';
                    this.newMakeEnglish = '';
                    this.modalMakeSearch = '';
                } else {
                    alert(data.message || 'هەڵەیەک ڕوویدا لە زیادکردنی مارکە.');
                }
            })
            .catch(() => alert('هەڵەی پەیوەندی بە سێرڤەرەوە.'));
        },

        addCarColor() {
            if (!this.newColorKurdish) {
                alert('تکایە ناوی کوردی ڕەنگ بنووسە!');
                return;
            }
            fetch("{{ route('lookup.car_color') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    name_kurdish: this.newColorKurdish,
                    name_english: this.newColorEnglish || this.newColorKurdish
                })
            })
            .then(res => res.json())
            .then(data => {
                const color = data.item || data.color;
                if (data.success && color) {
                    this.allColors.unshift(color);
                    this.selectCarColor(color);
                    this.showCarColorModal = false;
                    this.newColorKurdish = '';
                    this.newColorEnglish = '';
                } else {
                    alert(data.message || 'هەڵەیەک ڕوویدا لە زیادکردنی ڕەنگ.');
                }
            })
            .catch(() => alert('هەڵەی پەیوەندی بە سێرڤەر بۆ زیادکردنی ڕەنگ.'));
        },

        addPassportPlace() {
            const name = (this.newPassportPlaceName || '').trim();
            if (!name) {
                alert('تکایە ناوی شوێنی دەرچوون بنووسە!');
                return;
            }
            fetch("{{ route('lookup.passport_issue_place') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ name: name })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success && data.item) {
                    this.passportPlaces.push(data.item);
                    if (this.passportPlaceTarget === 'guarantor') {
                        this.guarantorPassportIssuePlace = data.item.name;
                    } else {
                        this.passportIssuePlace = data.item.name;
                    }
                    this.newPassportPlaceName = '';
                    this.showPassportPlaceModal = false;
                } else {
                    alert(data.message || (data.errors ? Object.values(data.errors).flat().join("\n") : 'هەڵەیەک ڕوویدا لە زیادکردنی شوێن.'));
                }
            })
            .catch(() => alert('هەڵەی پەیوەندی بە سێرڤەر بۆ زیادکردنی شوێنی پاسپۆرت.'));
        },

        updatePassportPlace(id, newName) {
            const name = (newName || '').trim();
            if (!name) {
                alert('تکایە ناوی شوێن بنووسە!');
                return;
            }
            fetch(`/lookup/passport-issue-place/${id}`, {
                method: "PUT",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ name: name })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const idx = this.passportPlaces.findIndex(p => p.id === id);
                    if (idx !== -1) {
                        const oldName = this.passportPlaces[idx].name;
                        this.passportPlaces[idx].name = name;
                        if (this.passportIssuePlace === oldName) {
                            this.passportIssuePlace = name;
                        }
                    }
                    alert('ناوی شوێن بە سەرکەوتوویی نوێکرایەوە.');
                } else {
                    alert(data.message || 'هەڵەیەک ڕوویدا لە دەستکاریکردنی شوێن.');
                }
            })
            .catch(() => alert('هەڵەی پەیوەندی بە سێرڤەر.'));
        },

        deletePassportPlace(id, name) {
            if (!confirm(`ئایا دڵنیایت لە سڕینەوەی [${name}]؟`)) return;
            fetch(`/lookup/passport-issue-place/${id}`, {
                method: "DELETE",
                headers: {
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    this.passportPlaces = this.passportPlaces.filter(p => p.id !== id);
                    if (this.passportIssuePlace === name) {
                        this.passportIssuePlace = '';
                    }
                } else {
                    alert(data.message || 'نەتوانرا بسڕدرێتەوە.');
                }
            })
            .catch(() => alert('هەڵەی پەیوەندی بە سێرڤەر.'));
        }
    };
}
</script>
@endsection
