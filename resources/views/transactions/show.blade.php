@extends('layouts.app')

@section('content')
<script src="/vendor/jsbarcode/JsBarcode.all.min.js"></script>

@php
    $typeId = (int)$transaction->transaction_type_id;
    $typeName = $transaction->transactionType?->name_kurdish ?? 'مامەڵە';

    $typeTheme = match($typeId) {
        1 => [ // دەرهێنانی دەفتەر (نوێ)
            'label' => 'دەرهێنانی دەفتەر (نوێ)',
            'accentGradient' => 'from-emerald-500 via-teal-400 to-emerald-600',
            'gradient' => 'from-emerald-950/95 via-slate-900 to-emerald-950/60',
            'border' => 'border-emerald-500/80 shadow-emerald-500/20 ring-1 ring-emerald-500/30',
            'pill' => 'bg-emerald-500/15 text-emerald-700 border border-emerald-500/30 shadow-sm',
            'icon' => 'fa-solid fa-passport text-emerald-400',
            'textColor' => 'text-emerald-700',
            'iconBg' => 'bg-emerald-500/20 border-emerald-500/40 text-emerald-400 shadow-emerald-500/30',
        ],
        2 => [ // نوێکردنەوە / تازەکردنەوە
            'label' => 'نوێکردنەوەی دەفتەر (تازەکردنەوە)',
            'accentGradient' => 'from-sky-500 via-blue-400 to-indigo-600',
            'gradient' => 'from-sky-950/95 via-slate-900 to-sky-950/60',
            'border' => 'border-sky-500/80 shadow-sky-500/20 ring-1 ring-sky-500/30',
            'pill' => 'bg-sky-500/15 text-sky-700 border border-sky-500/30 shadow-sm',
            'icon' => 'fa-solid fa-rotate-right text-sky-400',
            'textColor' => 'text-sky-700',
            'iconBg' => 'bg-sky-500/20 border-sky-500/40 text-sky-400 shadow-sky-500/30',
        ],
        3 => [ // ناوگۆڕین
            'label' => 'ناوگۆڕین (گۆڕینی خاوەنداریەتی)',
            'accentGradient' => 'from-purple-500 via-violet-400 to-purple-600',
            'gradient' => 'from-purple-950/95 via-slate-900 to-purple-950/60',
            'border' => 'border-purple-500/80 shadow-purple-500/20 ring-1 ring-purple-500/30',
            'pill' => 'bg-purple-500/15 text-purple-300 border border-purple-500/30 shadow-sm',
            'icon' => 'fa-solid fa-user-pen text-purple-400',
            'textColor' => 'text-purple-300',
            'iconBg' => 'bg-purple-500/20 border-purple-500/40 text-purple-400 shadow-purple-500/30',
        ],
        4 => [ // دەفتەرگۆڕین
            'label' => 'دەفتەرگۆڕین (گۆڕینی دەفتەر)',
            'accentGradient' => 'from-amber-500 via-orange-400 to-amber-600',
            'gradient' => 'from-amber-950/95 via-slate-900 to-amber-950/60',
            'border' => 'border-amber-500/80 shadow-amber-500/20 ring-1 ring-amber-500/30',
            'pill' => 'bg-amber-500/15 text-amber-800 border border-amber-500/30 shadow-sm',
            'icon' => 'fa-solid fa-book text-amber-400',
            'textColor' => 'text-amber-800',
            'iconBg' => 'bg-amber-500/20 border-amber-500/40 text-amber-400 shadow-amber-500/30',
        ],
        5 => [ // پووچەڵکردنەوەی دەفتەر
            'label' => 'پووچەڵکردنەوەی دەفتەر',
            'accentGradient' => 'from-rose-500 via-red-500 to-rose-700',
            'gradient' => 'from-rose-950/95 via-slate-900 to-rose-950/60',
            'border' => 'border-rose-500/90 shadow-rose-500/30 ring-2 ring-rose-500/40',
            'pill' => 'bg-rose-500/20 text-rose-700 border border-rose-500/40 shadow-sm',
            'icon' => 'fa-solid fa-ban text-rose-400',
            'textColor' => 'text-rose-700',
            'iconBg' => 'bg-rose-500/25 border-rose-500/50 text-rose-700 shadow-rose-500/30',
        ],
        6 => [ // بەڵێننامە
            'label' => 'بەڵێننامە',
            'accentGradient' => 'from-amber-500 via-yellow-400 to-orange-500',
            'gradient' => 'from-amber-950/95 via-yellow-950/60 to-slate-900',
            'border' => 'border-amber-500/80 shadow-amber-500/20 ring-1 ring-amber-500/30',
            'pill' => 'bg-amber-500/15 text-amber-800 border border-amber-500/30 shadow-sm',
            'icon' => 'fa-solid fa-file-contract text-amber-400',
            'textColor' => 'text-amber-800',
            'iconBg' => 'bg-amber-500/20 border-amber-500/40 text-amber-400 shadow-amber-500/30',
        ],
        7 => [ // ناوگۆڕین و دەفتەرگۆڕین
            'label' => 'ناوگۆڕین و دەفتەرگۆڕین',
            'accentGradient' => 'from-purple-500 via-amber-400 to-indigo-600',
            'gradient' => 'from-purple-950/95 via-slate-900 to-indigo-950/60',
            'border' => 'border-purple-500/80 shadow-purple-500/20 ring-1 ring-purple-500/30',
            'pill' => 'bg-purple-500/15 text-purple-300 border border-purple-500/30 shadow-sm',
            'icon' => 'fa-solid fa-file-pen text-purple-400',
            'textColor' => 'text-purple-300',
            'iconBg' => 'bg-purple-500/20 border-purple-500/40 text-purple-400 shadow-purple-500/30',
        ],
        8 => [ // پشکنین
            'label' => 'پشکنین',
            'accentGradient' => 'from-sky-500 via-teal-400 to-cyan-600',
            'gradient' => 'from-sky-950/95 via-slate-900 to-cyan-950/60',
            'border' => 'border-sky-500/80 shadow-sky-500/20 ring-1 ring-sky-500/30',
            'pill' => 'bg-sky-500/15 text-sky-700 border border-sky-500/30 shadow-sm',
            'icon' => 'fa-solid fa-file-circle-check text-sky-400',
            'textColor' => 'text-sky-700',
            'iconBg' => 'bg-sky-500/20 border-sky-500/40 text-sky-400 shadow-sky-500/30',
        ],
        default => [
            'label' => $typeName,
            'accentGradient' => 'from-indigo-500 via-sky-400 to-indigo-600',
            'gradient' => 'from-indigo-950/95 via-slate-900 to-indigo-950/60',
            'border' => 'border-indigo-500/80 shadow-indigo-500/20 ring-1 ring-indigo-500/30',
            'pill' => 'bg-indigo-500/15 text-indigo-700 border border-indigo-500/30 shadow-sm',
            'icon' => 'fa-solid fa-folder-open text-indigo-400',
            'textColor' => 'text-indigo-700',
            'iconBg' => 'bg-indigo-500/20 border-indigo-500/40 text-indigo-400 shadow-indigo-500/30',
        ],
    };

    $linkedPledge = $linkedPledge ?? $transaction->getLinkedPledgeOrParent();
    $guarantorPledge = $transaction->getLinkedGuarantorPledge();
    $isArchiverOrAdmin = auth()->check() && (auth()->user()->isAdmin() || auth()->user()->role === 'archiver' || auth()->user()->hasPermission('transactions.submit'));
    $canSubmitThisType = in_array($typeId, [1, 2, 3, 4, 5, 7, 8]);

    $isPledgeDirect = ($typeId === 6);
    $bookletTx = $isPledgeDirect ? $linkedPledge : ($typeId === 1 ? $transaction : null);
    $pledgeTx = $isPledgeDirect ? ($transaction->is_guarantor_pledge ? ($bookletTx?->getLinkedPledgeOrParent()) : $transaction) : ($bookletTx?->getLinkedCompanions()->where('is_guarantor_pledge', false)->first() ?? $linkedPledge);
    $hasCompanion = (bool)($bookletTx && $pledgeTx);
    $bookletFee = $bookletTx ? (float)$bookletTx->total_pay : 0;
    $pledgeFee = $pledgeTx ? (float)$pledgeTx->total_pay : 0;
    $guarantorFee = $guarantorPledge ? (float)$guarantorPledge->total_pay : 0;
    $totalCombinedPay = $hasCompanion ? ($bookletFee + $pledgeFee + $guarantorFee) : (float)$transaction->total_pay;
    $auditCombinedPay = (int)$totalCombinedPay;

    // ڕێکخستنی ئاگادارکردنەوەی ڕیزبەندی قۆناغەکان (نەهێشتنی تێپەڕاندنی ستێپ پێش ستێپ)
    $requiresBookletOrder = $transaction->requiresBooklet();
    $currentTurnStep = 7;
    $currentTurnSection = 'تەواوکراو و ئەرشیفکراو';

    if (!$transaction->is_cancelled && !$transaction->is_submitted) {
        if (!$transaction->is_inspected) {
            $currentTurnStep = 2;
            $currentTurnSection = 'بەشی کەشف و تەخمین (ئەندازیار)';
        } elseif (!$transaction->is_audited) {
            $currentTurnStep = 3;
            $currentTurnSection = 'بەشی وردبینی';
        } elseif (!$transaction->is_paid) {
            $currentTurnStep = 4;
            $currentTurnSection = 'بەشی وەسڵ و پارەدان (خەزنە)';
        } elseif ($requiresBookletOrder && !$transaction->is_booklet_completed) {
            $currentTurnStep = 5;
            $currentTurnSection = 'بەشی چاپی دەفتەر';
        } else {
            $currentTurnStep = $requiresBookletOrder ? 6 : 5;
            $currentTurnSection = 'بەشی ئەرشیف';
        }
    }

    $stageOrderWarning = false;
    $stageOrderTargetName = '';
    if (auth()->check() && !auth()->user()->isAdmin() && !$transaction->is_cancelled && !$transaction->is_submitted) {
        $u = auth()->user();
        $uRole = $u->role;
        $canInspect = ($uRole === 'inspector' || $u->hasPermission('transactions.inspect'));
        $canAudit   = ($uRole === 'auditor'   || $u->hasPermission('transactions.audit'));
        $canPay     = ($uRole === 'cashier'   || $u->hasPermission('transactions.pay'));
        $canBooklet = ($uRole === 'booklet'   || $u->hasPermission('transactions.complete_booklet'));
        $canArchive = ($uRole === 'archiver'  || $u->hasPermission('transactions.submit'));

        if ($uRole === 'auditor' || ($canAudit && !$canInspect)) {
            if ($currentTurnStep < 3) {
                $stageOrderWarning = true;
                $stageOrderTargetName = 'وردبینی';
            }
        } elseif ($uRole === 'cashier' || ($canPay && !$canInspect && !$canAudit)) {
            if ($currentTurnStep < 4) {
                $stageOrderWarning = true;
                $stageOrderTargetName = 'وەسڵ و پارەدان';
            }
        } elseif ($uRole === 'booklet' || ($canBooklet && !$canInspect && !$canAudit && !$canPay)) {
            if ($requiresBookletOrder && $currentTurnStep < 5) {
                $stageOrderWarning = true;
                $stageOrderTargetName = 'چاپی دەفتەر';
            }
        } elseif ($uRole === 'archiver' || ($canArchive && !$canInspect && !$canAudit && !$canPay && !$canBooklet)) {
            $archiveStepNum = $requiresBookletOrder ? 6 : 5;
            if ($currentTurnStep < $archiveStepNum) {
                $stageOrderWarning = true;
                $stageOrderTargetName = 'ئەرشیف';
            }
        }
    }

    $activeLegalBlocks = \App\Models\LegalBlock::findActiveMatches(
        $transaction->chassis_number,
        $transaction->plate_number,
        $transaction->visitor_name,
        $transaction->phone_number,
        $transaction->passport_number,
        $transaction->id
    );
@endphp

<div class="max-w-[1600px] w-full mx-auto space-y-5 pb-36 md:pb-24" x-data="{ 
    showLegalBlockModal: false,
    showLegalAlertPopup: {{ $activeLegalBlocks->count() > 0 ? 'true' : 'false' }},
    showStageOrderModal: {{ $stageOrderWarning ? 'true' : 'false' }},
    stageOrderAttempted: '{{ $stageOrderTargetName }}',
    stageOrderCurrentSection: '{{ $currentTurnSection }}',
    stageOrderIsParallelBooklet: {{ ($stageOrderTargetName === 'چاپی دەفتەر' && $transaction->is_audited && !$transaction->is_paid) ? 'true' : 'false' }},
    openStageOrderWarning(attemptedName) {
        this.stageOrderAttempted = attemptedName || '';
        this.stageOrderIsParallelBooklet = (attemptedName === 'چاپی دەفتەر' && {{ ($transaction->is_audited && !$transaction->is_paid) ? 'true' : 'false' }});
        this.showStageOrderModal = true;
    },
    showPayModal: false, 
    showBookletModal: false, 
    showCancelModal: false,
    showCorrectNumbersModal: false, 
    showReturnModal: false, 
    returnStage: '{{ $transaction->is_inspected ? 'audit' : 'inspection' }}', 
    showRevertModal: false,
    showDeleteModal: false,
    showAuditModal: false,
    showSubmitModal: false,
    showCustomsLetterModal: false,
    showArchiveInspectionPromptModal: {{ session('archive_inspection_prompt_letter') ? 'true' : 'false' }},
    showAuditPromptModal: false,
    showPaymentPromptModal: {{ session('payment_completed_prompt_receipt') ? 'true' : 'false' }},
    showInspectionPromptModal: {{ session('inspection_completed_prompt_print') ? 'true' : 'false' }},
    showDataEntryPromptModal: {{ session('data_entry_completed_prompt_print') ? 'true' : 'false' }},
    mainReceipt: '',
    linkedReceipt: '',
    guarantorReceipt: '',
    singleUnifiedReceipt: false,
    showExtraDetails: false,
    hasLinked: {{ ($hasCompanion && !$pledgeTx->is_paid) ? 'true' : 'false' }},
    hasGuarantorPledge: {{ ($guarantorPledge && !$guarantorPledge->is_paid) ? 'true' : 'false' }},
    printChoice: '{{ session('payment_print_choice', 'both') }}',
    confirmAuditAmount: '',
    expectedAuditAmount: '{{ $auditCombinedPay }}',
    expectedSingleAuditAmount: '{{ (int)$transaction->total_pay }}'
}">
    
    <!-- ========================================================================= -->
    <!-- 1. SLEEK ACTION & NAVIGATION TOOLBAR                                      -->
    <!-- ========================================================================= -->
    <div class="relative z-30 bg-white border border-slate-200 rounded-2xl p-2 sm:p-2.5 shadow-xl flex flex-wrap md:flex-nowrap items-center justify-between gap-2.5 backdrop-blur-md">
        <div class="flex items-center space-x-2 space-x-reverse shrink-0">
            @if(auth()->check() && (auth()->user()->isAdmin() || auth()->user()->role === 'archiver'))
                <a href="{{ route('transactions.index') }}" class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-800 hover:text-slate-900 rounded-xl text-xs font-bold transition flex items-center gap-1.5 shadow-sm border border-slate-300" title="گەڕانەوە بۆ لیستی مامەڵەکان">
                    <i class="fa-solid fa-arrow-right text-[11px]"></i>
                    <span>گەڕانەوە</span>
                </a>
            @else
                <a href="{{ route('dashboard') }}" class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-800 hover:text-slate-900 rounded-xl text-xs font-bold transition flex items-center gap-1.5 shadow-sm border border-slate-300" title="گەڕانەوە بۆ داشبۆرد">
                    <i class="fa-solid fa-arrow-right text-[11px]"></i>
                    <span>گەڕانەوە</span>
                </a>
            @endif

            <!-- Date -->
            <span class="hidden md:inline-flex items-center gap-1.5 text-[11px] text-slate-600 font-mono bg-slate-50/50 px-2.5 py-1.5 rounded-xl border border-slate-200">
                <i class="fa-regular fa-calendar-days text-slate-500 text-[10px]"></i>
                <span>{{ $transaction->transaction_date ? $transaction->transaction_date->format('Y-m-d') : ($transaction->created_at ? $transaction->created_at->format('Y-m-d') : '-') }}</span>
            </span>
        </div>

        <!-- Action Suite Toolbar -->
        <div class="flex items-center flex-wrap gap-1.5 justify-end">
            <!-- 1. Dedicated Primary Contextual Actions -->
            @if($transaction->requiresBooklet() && (auth()->user()->isAdmin() || auth()->user()->role === 'booklet' || auth()->user()->hasPermission('prints.booklet')) && $transaction->is_booklet_completed && !empty($transaction->booklet_number) && (!$transaction->is_submitted || auth()->user()->isAdmin() || auth()->user()->role === 'archiver' || auth()->user()->hasPermission('prints.booklet')))
                <a href="{{ route('transactions.print_booklet', $transaction->id) }}" target="_blank" 
                   class="px-3 py-1.5 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white text-xs font-bold rounded-xl shadow-lg shadow-indigo-600/30 transition flex items-center gap-1.5 shrink-0" 
                   title="چاپی دەفتەری گەشتیاری">
                    <i class="fa-solid fa-passport text-xs"></i>
                    <span>چاپی دەفتەر</span>
                </a>
            @elseif(!$transaction->is_cancelled && ($transaction->is_paid || ($hasCompanion && $bookletTx->is_paid)) && (!$transaction->is_submitted || auth()->user()->isAdmin() || auth()->user()->role === 'archiver' || auth()->user()->hasPermission('prints.receipt')) && (auth()->user()->isAdmin() || auth()->user()->role === 'cashier' || auth()->user()->hasPermission('prints.receipt')))
                <a href="{{ route('transactions.print_payment_receipt', $hasCompanion ? [$bookletTx->id, 'mode' => 'both'] : $transaction->id) }}" target="_blank" 
                   class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-black rounded-xl shadow-lg shadow-emerald-600/30 transition flex items-center gap-1.5 shrink-0" 
                   title="چاپی وەسڵی فەرمی پارەدان">
                    <i class="fa-solid fa-receipt text-xs"></i>
                    <span>{{ ($hasCompanion && $bookletTx->is_paid && $pledgeTx->is_paid) ? 'چاپی هەردوو ۳۷/أ (پێکەوە)' : 'چاپی ۳۷/أ' }}</span>
                </a>
            @elseif((!$transaction->is_submitted || auth()->user()->isAdmin() || auth()->user()->role === 'archiver' || auth()->user()->hasPermission('prints.data_entry')) && (auth()->user()->isAdmin() || in_array(auth()->user()->role, ['data_entry', 'inspector']) || auth()->user()->hasPermission('prints.data_entry')))
                <a href="{{ route('transactions.print_data_entry', ['transaction' => $transaction->id, 'mode' => 'both']) }}" target="_blank" 
                   class="px-3 py-1.5 bg-sky-600 hover:bg-sky-500 text-white text-xs font-bold rounded-xl shadow-lg shadow-sky-600/30 transition flex items-center gap-1.5 shrink-0" 
                   title="{{ $linkedPledge ? 'چاپی هەردوو فیشەی دەرهێنان و بەڵێننامە' : 'چاپی فیشەی داتائەنتەری' }}">
                    <i class="fa-solid fa-print text-xs"></i>
                    <span>{{ $linkedPledge ? 'چاپی هەردوو فیشە (۲ پەڕە)' : 'چاپی فیشە' }}</span>
                </a>
            @endif

            <!-- 2. Master Prints Dropdown (Never Closes Unexpectedly & Complete Options) -->
            <div class="relative" x-data="{ openPrintsMenu: false }" :class="openPrintsMenu ? 'z-50' : 'z-20'">
                <button type="button" @click.stop="openPrintsMenu = !openPrintsMenu" 
                        class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-indigo-700 hover:text-slate-900 border border-indigo-500/40 hover:border-indigo-500/70 text-xs font-bold rounded-xl shadow transition flex items-center gap-1.5 shrink-0">
                    <i class="fa-solid fa-print text-indigo-600 text-xs"></i>
                    <span>چاپەکان</span>
                    <i class="fa-solid fa-chevron-down text-[9px] transition-transform duration-200" :class="openPrintsMenu ? 'rotate-180' : ''"></i>
                </button>

                <div x-show="openPrintsMenu" x-on:click.outside="openPrintsMenu = false" x-cloak 
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     class="absolute left-0 top-full mt-2 w-72 sm:w-80 max-w-[calc(100vw-2rem)] max-h-[75vh] overflow-y-auto bg-white border-2 border-slate-200 rounded-2xl shadow-2xl p-3 z-[100] space-y-2 text-xs text-right">
                    
                    @php
                        $u = auth()->user();
                        $canPrintDataEntry = $u->isAdmin() || $u->hasPermission('prints.data_entry');
                        $canPrintInspection = $u->isAdmin() || $u->hasPermission('prints.inspection');
                        $canPrintPledge = $u->isAdmin() || $u->hasPermission('prints.pledge');
                        $canPrintReceipt = $u->isAdmin() || $u->hasPermission('prints.receipt');
                        $canPrintInspLetter = $u->isAdmin() || $u->hasPermission('prints.inspection_letter');
                        $canPrintBooklet = $u->isAdmin() || $u->hasPermission('prints.booklet');
                        $canPrintCancellation = $u->isAdmin() || $u->hasPermission('prints.cancellation');
                        $canPrintRestriction = $u->isAdmin() || $u->hasPermission('prints.restriction');
                        $canAccounting66 = $u->isAdmin() || $u->hasPermission('reports.accounting_66');

                        $showStage1Prints = $canPrintDataEntry
                            || ($transaction->is_inspected && $canPrintInspection)
                            || (!$transaction->is_cancelled && $transaction->is_audited && ($typeId === 1 || $typeId === 6 || $linkedPledge) && $canPrintPledge);
                        $showFinancePrints = (!$transaction->is_cancelled && ($transaction->is_paid || ($hasCompanion && $bookletTx->is_paid)) && $canPrintReceipt)
                            || $canAccounting66;
                        $showOfficialPrints = (($transaction->is_submitted || $u->isAdmin() || $u->role === 'archiver') && ((int)$transaction->transaction_type_id === 8 || ($transaction->transactionType && str_contains($transaction->transactionType->name_kurdish, 'پشکنین')) || $u->hasPermission('prints.inspection_letter')) && $canPrintInspLetter)
                            || ($transaction->is_audited && $guarantorPledge && $canPrintPledge)
                            || ($transaction->is_booklet_completed && $transaction->booklet_number && $canPrintBooklet)
                            || (!$transaction->is_cancelled && $transaction->is_audited && (
                                ($transaction->isCancellation() && $canPrintCancellation)
                                || ($transaction->isBookletIssue() && $canPrintRestriction)
                                || (!$transaction->isCancellation() && !$transaction->isBookletIssue() && ($canPrintRestriction || $canPrintCancellation))
                            ));
                    @endphp

                    <!-- قۆناغی سەرەتایی، کەشف و یاسایی -->
                    @if($showStage1Prints)
                    <div class="space-y-1">
                        <span class="text-[10px] font-bold text-slate-600 px-2 block">فیشە، کەشف و یاسایی:</span>
                        @if($canPrintDataEntry)
                            @if($linkedPledge)
                                <a href="{{ route('transactions.print_data_entry', ['transaction' => $transaction->id, 'mode' => 'both']) }}" target="_blank" 
                                   class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl text-sky-700 font-bold hover:bg-slate-100 hover:text-slate-900 transition">
                                    <i class="fa-solid fa-file-invoice text-sky-600 w-4 text-center"></i>
                                    <span>چاپی هەردوو فیشە (دەرهێنان + بەڵێننامە - ۲ پەڕە)</span>
                                </a>
                                <a href="{{ route('transactions.print_data_entry', ['transaction' => $transaction->id, 'mode' => 'main']) }}" target="_blank" 
                                   class="flex items-center gap-2.5 px-2.5 py-1 rounded-xl text-slate-700 hover:bg-slate-100 hover:text-slate-900 transition text-[11px] pr-6">
                                    <i class="fa-solid fa-angle-left text-slate-500"></i>
                                    <span>تەنها فیشەی دەرهێنان (۱ پەڕە)</span>
                                </a>
                                <a href="{{ route('transactions.print_data_entry', ['transaction' => $transaction->id, 'mode' => 'pledge']) }}" target="_blank" 
                                   class="flex items-center gap-2.5 px-2.5 py-1 rounded-xl text-amber-700 hover:bg-slate-100 hover:text-slate-900 transition text-[11px] pr-6">
                                    <i class="fa-solid fa-angle-left text-amber-500"></i>
                                    <span>تەنها فیشەی بەڵێننامە (۱ پەڕە)</span>
                                </a>
                            @else
                                <a href="{{ route('transactions.print_data_entry', ['transaction' => $transaction->id, 'mode' => 'both']) }}" target="_blank" 
                                   class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl text-slate-800 hover:bg-slate-100 hover:text-slate-900 transition">
                                    <i class="fa-solid fa-file-invoice text-sky-600 w-4 text-center"></i>
                                    <span>فیشەی داتائەنتەری (بەدواداچوون)</span>
                                </a>
                            @endif
                        @endif

                        @if($transaction->is_inspected && $canPrintInspection)
                            @if($linkedPledge)
                                <a href="{{ route('transactions.print_receipt', ['transaction' => $transaction->id, 'mode' => 'both']) }}" target="_blank" 
                                   class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl text-teal-700 font-bold hover:bg-slate-100 hover:text-slate-900 transition">
                                    <i class="fa-solid fa-file-waveform text-teal-600 w-4 text-center"></i>
                                    <span>{{ $guarantorPledge ? 'چاپی هەردوو تەخمین (دەفتەر + ۲ بەڵێننامە - ۲ پەڕە)' : 'چاپی هەردوو کەشف (دەرهێنان + بەڵێننامە - ۲ پەڕە)' }}</span>
                                </a>
                                <a href="{{ route('transactions.print_receipt', ['transaction' => $transaction->id, 'mode' => 'main']) }}" target="_blank" 
                                   class="flex items-center gap-2.5 px-2.5 py-1 rounded-xl text-slate-700 hover:bg-slate-100 hover:text-slate-900 transition text-[11px] pr-6">
                                    <i class="fa-solid fa-angle-left text-slate-500"></i>
                                    <span>تەنها تەخمینی دەفتەر (۱ پەڕە)</span>
                                </a>
                                <a href="{{ route('transactions.print_receipt', ['transaction' => $transaction->id, 'mode' => 'pledge']) }}" target="_blank" 
                                   class="flex items-center gap-2.5 px-2.5 py-1 rounded-xl text-amber-700 hover:bg-slate-100 hover:text-slate-900 transition text-[11px] pr-6">
                                    <i class="fa-solid fa-angle-left text-amber-500"></i>
                                    <span>{{ $guarantorPledge ? 'تەخمینی بەڵێننامەکان پێکەوە (۱ پەڕە)' : 'تەنها تەخمینی بەڵێننامە (۱ پەڕە)' }}</span>
                                </a>
                                <a href="{{ route('transactions.print_receipt', ['transaction' => $transaction->id, 'mode' => 'unified']) }}" target="_blank" 
                                   class="flex items-center gap-2.5 px-2.5 py-1 rounded-xl text-emerald-700 font-bold hover:bg-slate-100 hover:text-slate-900 transition text-[11px] pr-6">
                                    <i class="fa-solid fa-layer-group text-emerald-600"></i>
                                    <span>تەخمینی یەکگرتوو (١ پەڕە - اختیاری)</span>
                                </a>
                            @else
                                <a href="{{ route('transactions.print_receipt', $transaction->id) }}" target="_blank" 
                                   class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl text-teal-700 hover:bg-slate-100 hover:text-slate-900 transition">
                                    <i class="fa-solid fa-file-waveform text-teal-600 w-4 text-center"></i>
                                    <span>پسولەی کەشف و خەمڵاندن (A4 Landscape)</span>
                                </a>
                            @endif
                        @endif

                        @if(!$transaction->is_cancelled && $transaction->is_audited && ($typeId === 1 || $typeId === 6 || $linkedPledge) && $canPrintPledge)
                            <a href="{{ route('transactions.print_pledge', $transaction->id) }}" target="_blank" 
                               class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl text-amber-700 hover:bg-slate-100 hover:text-slate-900 transition">
                                <i class="fa-solid fa-file-contract text-amber-600 w-4 text-center"></i>
                                <span>چاپی بەڵێننامەی یاسایی</span>
                            </a>
                            @if($guarantorPledge)
                                <a href="{{ route('transactions.print_pledge', $guarantorPledge->id) }}" target="_blank" 
                                   class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl text-indigo-700 font-bold hover:bg-slate-100 hover:text-slate-900 transition">
                                    <i class="fa-solid fa-user-shield text-indigo-600 w-4 text-center"></i>
                                    <span>چاپی بەڵێننامەی کەفیل ({{ $guarantorPledge->barcode }})</span>
                                </a>
                            @endif
                        @endif
                    </div>
                    @endif

                    <!-- قۆناغی دارایی و وەسڵ -->
                    @if($showFinancePrints)
                        <div class="space-y-1 {{ $showStage1Prints ? 'pt-1.5 border-t border-slate-200' : '' }}">
                            <span class="text-[10px] font-bold text-slate-600 px-2 block">دارایی و وەسڵ:</span>
                            @if(!$transaction->is_cancelled && ($transaction->is_paid || ($hasCompanion && $bookletTx->is_paid)) && $canPrintReceipt)
                                @if($hasCompanion && $bookletTx->is_paid && $pledgeTx->is_paid)
                                    <a href="{{ route('transactions.print_payment_receipt', [$bookletTx->id, 'mode' => 'both']) }}" target="_blank" 
                                       class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl text-emerald-700 font-bold hover:bg-slate-100 hover:text-slate-900 transition">
                                        <i class="fa-solid fa-receipt text-emerald-600 w-4 text-center"></i>
                                        <span>چاپی هەردوو پسوولەی ۳۷/أ (۲ پەڕە: دەفتەر + بەڵێننامەکان)</span>
                                    </a>
                                    <a href="{{ route('transactions.print_payment_receipt', [$bookletTx->id, 'mode' => 'main']) }}" target="_blank" 
                                       class="flex items-center gap-2.5 px-2.5 py-1 rounded-xl text-sky-700 hover:bg-slate-100 hover:text-slate-900 transition text-[11px] pr-6">
                                        <i class="fa-solid fa-angle-left text-sky-500"></i>
                                        <span>تەنها وەسڵی دەرهێنان ({{ $bookletTx->receipt_37a_number }})</span>
                                    </a>
                                    <a href="{{ route('transactions.print_payment_receipt', [$bookletTx->id, 'mode' => 'pledge']) }}" target="_blank" 
                                       class="flex items-center gap-2.5 px-2.5 py-1 rounded-xl text-amber-700 hover:bg-slate-100 hover:text-slate-900 transition text-[11px] pr-6">
                                        <i class="fa-solid fa-angle-left text-amber-500"></i>
                                        <span>{{ ($guarantorPledge && $guarantorPledge->is_paid) ? 'وەسڵی بەڵێننامەکان پێکەوە' : 'تەنها وەسڵی بەڵێننامە' }} ({{ $pledgeTx->receipt_37a_number }})</span>
                                    </a>
                                @else
                                    <a href="{{ route('transactions.print_payment_receipt', $transaction->id) }}" target="_blank" 
                                       class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl text-emerald-700 hover:bg-slate-100 hover:text-slate-900 transition">
                                        <i class="fa-solid fa-receipt text-emerald-600 w-4 text-center"></i>
                                        <span>پسوولەی پارەدان (۳۷/أ)</span>
                                    </a>
                                @endif
                            @endif
                            @if($canAccounting66)
                                <a href="{{ route('reports.accounting_66') }}" target="_blank" 
                                   class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl text-indigo-700 font-bold hover:bg-slate-100 hover:text-slate-900 transition">
                                    <i class="fa-solid fa-file-invoice-dollar text-indigo-600 w-4 text-center"></i>
                                    <span>ڕاپۆرتی محاسبة ٦٦</span>
                                </a>
                            @endif
                        </div>
                    @endif

                    <!-- دەفتەر و نوسراوە فەرمییەکان -->
                    @if($showOfficialPrints)
                    <div class="space-y-1 {{ ($showStage1Prints || $showFinancePrints) ? 'pt-1.5 border-t border-slate-200' : '' }}">
                        <span class="text-[10px] font-bold text-slate-600 px-2 block">دەفتەر و نوسراوە فەرمییەکان:</span>
                        @if(($transaction->is_submitted || $u->isAdmin() || $u->role === 'archiver') && ((int)$transaction->transaction_type_id === 8 || ($transaction->transactionType && str_contains($transaction->transactionType->name_kurdish, 'پشکنین')) || $u->hasPermission('prints.inspection_letter')) && $canPrintInspLetter)
                            <a href="{{ route('transactions.print_inspection_letter', $transaction->id) }}" target="_blank" 
                               class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl text-sky-700 hover:bg-slate-100 hover:text-slate-900 transition">
                                <i class="fa-solid fa-file-circle-check text-sky-600 w-4 text-center"></i>
                                <span>نووسراوی پشکنین</span>
                            </a>
                        @endif
                        @if($transaction->is_audited && $guarantorPledge && $canPrintPledge)
                            <a href="{{ route('transactions.print_pledge', $guarantorPledge->id) }}" target="_blank" 
                               class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl text-indigo-700 font-bold hover:bg-slate-100 hover:text-slate-900 transition">
                                <i class="fa-solid fa-user-shield text-indigo-600 w-4 text-center"></i>
                                <span>چاپی بەڵێننامەی کەفیل ({{ $guarantorPledge->barcode }})</span>
                            </a>
                        @endif
                        @if($transaction->is_booklet_completed && $transaction->booklet_number && $canPrintBooklet)
                            <a href="{{ route('transactions.print_booklet', $transaction->id) }}" target="_blank" 
                               class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl text-indigo-700 font-bold hover:bg-indigo-600 hover:text-white transition">
                                <i class="fa-solid fa-passport text-indigo-600 w-4 text-center"></i>
                                <span>چاپی دەفتەر ({{ $transaction->booklet_number }})</span>
                            </a>
                        @endif

                        @if(!$transaction->is_cancelled && $transaction->is_audited)
                            @if($transaction->isCancellation() && $canPrintCancellation)
                                <a href="{{ route('transactions.print_cancellation', $transaction->id) }}" target="_blank" 
                                   class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl text-rose-700 hover:bg-slate-100 hover:text-slate-900 transition">
                                    <i class="fa-solid fa-file-circle-xmark text-rose-600 w-4 text-center"></i>
                                    <span>نووسراوی پووچەڵکردنەوە</span>
                                </a>
                            @elseif($transaction->isBookletIssue() && $canPrintRestriction)
                                <a href="{{ route('transactions.print_restriction', $transaction->id) }}" target="_blank" 
                                   class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl text-amber-700 hover:bg-slate-100 hover:text-slate-900 transition">
                                    <i class="fa-solid fa-file-circle-exclamation text-amber-600 w-4 text-center"></i>
                                    <span>نیشانەی ڕەفتارنەکردن</span>
                                </a>
                            @elseif(!$transaction->isCancellation() && !$transaction->isBookletIssue())
                                @if($canPrintRestriction)
                                    <a href="{{ route('transactions.print_restriction', $transaction->id) }}" target="_blank" 
                                       class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl text-amber-700 hover:bg-slate-100 hover:text-slate-900 transition">
                                        <i class="fa-solid fa-file-circle-exclamation text-amber-600 w-4 text-center"></i>
                                        <span>نیشانەی ڕەفتارنەکردن</span>
                                    </a>
                                @endif
                                @if($canPrintCancellation)
                                    <a href="{{ route('transactions.print_cancellation', $transaction->id) }}" target="_blank" 
                                       class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl text-rose-700 hover:bg-slate-100 hover:text-slate-900 transition">
                                        <i class="fa-solid fa-file-circle-xmark text-rose-600 w-4 text-center"></i>
                                        <span>نووسراوی پووچەڵکردنەوە</span>
                                    </a>
                                @endif
                            @endif
                        @endif
                    </div>
                    @endif

                    @if(!$showStage1Prints && !$showFinancePrints && !$showOfficialPrints)
                        <div class="px-3 py-3 text-center text-xs font-bold text-slate-500">
                            هیچ چاپێک بۆ ئەم قۆناغە یان دەسەڵاتە بەردەست نییە.
                        </div>
                    @endif
                </div>
            </div>


            <!-- 4. Follow-up Transaction Dropdown -->
            @if((auth()->user()->isAdmin() || auth()->user()->role === 'data_entry') && auth()->user()->role !== 'inspector')
                <div class="relative" x-data="{ openFollowUp: false }" :class="openFollowUp ? 'z-50' : 'z-20'">
                    <button type="button" @click.stop="openFollowUp = !openFollowUp" 
                            class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-sky-700 hover:text-slate-900 border border-slate-300 text-xs font-bold rounded-xl shadow transition flex items-center gap-1.5 shrink-0">
                        <i class="fa-solid fa-arrows-split-up-and-left text-sky-600 text-xs"></i>
                        <span>مامەڵەی نوێ</span>
                        <i class="fa-solid fa-chevron-down text-[9px] transition-transform duration-200" :class="openFollowUp ? 'rotate-180' : ''"></i>
                    </button>

                    <div x-show="openFollowUp" x-on:click.outside="openFollowUp = false" x-cloak 
                         class="absolute left-0 top-full mt-2 w-56 bg-white border border-slate-300 rounded-xl shadow-2xl p-1.5 z-[100] space-y-1 text-xs text-right ring-1 ring-slate-200">
                        <a href="{{ route('transactions.create', ['from_transaction' => $transaction->id, 'target_type' => 2]) }}" class="flex items-center gap-2 p-2 rounded-lg text-slate-800 font-bold hover:bg-sky-600 hover:text-white transition">
                            <i class="fa-solid fa-rotate-right text-sky-600"></i>
                            <span>تازەکردنەوەی دەفتەر</span>
                        </a>
                        <a href="{{ route('transactions.create', ['from_transaction' => $transaction->id, 'target_type' => 5]) }}" class="flex items-center gap-2 p-2 rounded-lg text-rose-700 font-bold hover:bg-rose-600 hover:text-white transition">
                            <i class="fa-solid fa-ban text-rose-600"></i>
                            <span>پووچەڵکردنەوەی دەفتەر</span>
                        </a>
                        <a href="{{ route('transactions.create', ['from_transaction' => $transaction->id, 'target_type' => 3]) }}" class="flex items-center gap-2 p-2 rounded-lg text-slate-800 font-bold hover:bg-indigo-600 hover:text-white transition">
                            <i class="fa-solid fa-user-pen text-indigo-600"></i>
                            <span>ناوگۆڕین</span>
                        </a>
                        <a href="{{ route('transactions.create', ['from_transaction' => $transaction->id, 'target_type' => 4]) }}" class="flex items-center gap-2 p-2 rounded-lg text-slate-800 font-bold hover:bg-indigo-600 hover:text-white transition">
                            <i class="fa-solid fa-book text-amber-600"></i>
                            <span>دەفتەرگۆڕین</span>
                        </a>
                        <a href="{{ route('transactions.create', ['from_transaction' => $transaction->id, 'target_type' => 7]) }}" class="flex items-center gap-2 p-2 rounded-lg text-slate-800 font-bold hover:bg-indigo-600 hover:text-white transition">
                            <i class="fa-solid fa-layer-group text-purple-600"></i>
                            <span>ناو و دەفتەرگۆڕین</span>
                        </a>
                    </div>
                </div>
            @endif

            <!-- 5. Auditor Quick Revert / Return -->
            @if($transaction->is_audited && !$transaction->is_paid && (auth()->user()->isAdmin() || auth()->user()->role === 'auditor' || auth()->user()->hasPermission('transactions.audit')))
                <form action="{{ route('transactions.revert_audit', $transaction->id) }}" method="POST" class="inline" onsubmit="return confirm('ئایا دڵنیایت لە هەڵوەشاندنەوەی پەسەندی وردبینی؟ مامەڵەکە دەگەڕێتەوە بۆ چاوەڕوانی وردبینی.');">
                    @csrf
                    <button type="submit" class="px-2.5 py-1.5 bg-purple-700/80 hover:bg-purple-600 text-white text-xs font-bold rounded-xl shadow transition flex items-center gap-1 shrink-0" title="هەڵوەشاندنەوەی وردبینی">
                        <i class="fa-solid fa-arrow-rotate-left"></i>
                        <span>هەڵوەشاندنەوە</span>
                    </button>
                </form>
                <button type="button" @click="returnStage = 'audit'; showReturnModal = true" class="px-2.5 py-1.5 bg-rose-600/80 hover:bg-rose-500 text-white text-xs font-bold rounded-xl shadow transition flex items-center gap-1 shrink-0" title="گەڕاندنەوە بۆ پێشتر">
                    <i class="fa-solid fa-arrow-turn-down-left"></i>
                    <span>گەڕاندنەوە</span>
                </button>
            @endif

            <!-- 6. Dedicated Admin Cancel & Delete Buttons -->
            @if(auth()->check() && auth()->user()->isAdmin())
                @if(!$transaction->is_cancelled && !$transaction->cancelled_at)
                    <button type="button" @click="showCancelModal = true" 
                            class="px-3 py-1.5 bg-amber-50 hover:bg-amber-600 text-amber-900 hover:text-white border border-amber-500/60 text-xs font-bold rounded-xl shadow transition flex items-center gap-1.5 shrink-0" 
                            title="هەڵوەشانەوەی مامەڵە (پووچەڵکردنەوەی ئیداری)">
                        <i class="fa-solid fa-ban text-xs"></i>
                        <span>هەڵوەشانەوەی مامەڵە</span>
                    </button>
                @endif

                <button type="button" @click="showDeleteModal = true" 
                        class="px-3 py-1.5 bg-rose-50 hover:bg-rose-600 text-rose-800 hover:text-white border border-rose-500/60 text-xs font-bold rounded-xl shadow transition flex items-center gap-1.5 shrink-0" 
                        title="{{ $hasCompanion ? 'سڕینەوەی دەرهێنان و بەڵێننامە پێکەوە' : 'سڕینەوەی ئەم مامەڵەیە (تەنها بۆ بەڕێوەبەر)' }}">
                    <i class="fa-solid fa-trash-can text-xs"></i>
                    <span>{{ $hasCompanion ? 'سڕینەوەی هەردووکیان' : 'سڕینەوە' }}</span>
                </button>

                <!-- 7. Admin Actions Dropdown (Reset & Soft Delete) -->
                <div class="relative" x-data="{ openAdminMenu: false }" :class="openAdminMenu ? 'z-50' : 'z-20'">
                    <button type="button" @click.stop="openAdminMenu = !openAdminMenu" 
                            class="px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 hover:text-slate-900 border border-slate-300 text-xs font-bold rounded-xl shadow transition flex items-center gap-1 shrink-0" 
                            title="کردارەکانی بەڕێوەبەر">
                        <i class="fa-solid fa-ellipsis-vertical text-slate-600"></i>
                    </button>

                    <div x-show="openAdminMenu" x-on:click.outside="openAdminMenu = false" x-cloak 
                         class="absolute left-0 top-full mt-2 w-52 bg-white border border-slate-300 rounded-xl shadow-2xl p-1.5 z-[100] space-y-1 text-xs text-right ring-1 ring-white/10">
                        <button type="button" @click="showRevertModal = true; openAdminMenu = false" 
                                class="w-full text-right flex items-center gap-2 p-2 rounded-lg text-amber-600 hover:bg-slate-100 transition">
                            <i class="fa-solid fa-arrow-rotate-left w-4 text-center"></i>
                            <span>ڕێکخستنەوە (Reset)</span>
                        </button>
                        <button type="button" @click="showDeleteModal = true; openAdminMenu = false" 
                                class="w-full text-right flex items-center gap-2 p-2 rounded-lg text-rose-600 hover:bg-rose-50 transition">
                            <i class="fa-solid fa-trash-can w-4 text-center"></i>
                            <span>{{ $hasCompanion ? 'سڕینەوەی هەردوو مامەڵە' : 'سڕینەوەی مامەڵە' }}</span>
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Alert 1: Booklet Desk Guard (خاڵی ۳: هۆشیارکردنەوە بۆ چاپی دەفتەر) -->
    @if(auth()->check() && auth()->user()->role === 'booklet' && in_array($typeId, [5, 6, 8]))
        <div x-data="{ showNoBookletModal: true }">
            <!-- Prominent Inline Alert Banner -->
            <div class="p-4 rounded-2xl bg-amber-50 border-2 border-amber-500 flex items-center justify-between gap-4 shadow-lg">
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-amber-500 text-white flex items-center justify-center text-xl shrink-0 shadow">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>
                    <div>
                        <h4 class="font-black text-base text-amber-950">لێرە کاری دەفتەری نییە!</h4>
                        <p class="text-xs sm:text-sm font-bold text-amber-900 mt-0.5">ئەم مامەڵەیە جۆری [{{ $typeName }}]ـە و کاری دەفتەری لەسەر ئەنجام نادرێت.</p>
                    </div>
                </div>
                <a href="{{ route('dashboard') }}" class="px-4 py-2.5 bg-amber-600 hover:bg-amber-700 text-white text-xs font-black rounded-xl transition shadow shrink-0">
                    گەڕانەوە بۆ داشبۆرد
                </a>
            </div>

            <!-- Center Popup Message Box -->
            <div x-show="showNoBookletModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
                <div class="bg-white border-2 border-amber-500 rounded-3xl max-w-md w-full p-6 text-center space-y-4 shadow-2xl">
                    <div class="w-16 h-16 rounded-2xl bg-amber-100 border-2 border-amber-400 text-amber-600 flex items-center justify-center mx-auto text-3xl shadow-inner">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>
                    <div class="space-y-1.5">
                        <h3 class="text-xl font-black text-slate-900">لێرە کاری دەفتەری نییە!</h3>
                        <p class="text-sm font-bold text-slate-700 leading-relaxed">
                            ئەم مامەڵەیە جۆری <span class="text-amber-700 font-black">[{{ $typeName }}]</span>ـە و کاری دەفتەری لەسەر ئەنجام نادرێت.
                        </p>
                    </div>
                    <div class="flex items-center justify-center gap-3 pt-2">
                        <a href="{{ route('dashboard') }}" class="px-5 py-2.5 bg-amber-600 hover:bg-amber-700 text-white text-xs sm:text-sm font-black rounded-xl shadow-lg transition flex items-center gap-2">
                            <i class="fa-solid fa-arrow-right"></i>
                            <span>گەڕانەوە بۆ داشبۆرد</span>
                        </a>
                        <button type="button" @click="showNoBookletModal = false" class="px-5 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-800 text-xs sm:text-sm font-bold rounded-xl transition">
                            داخستن
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Alert 2: Legal Desk Guard (خاڵی ٦: هۆشیارکردنەوە بۆ بەشی یاسا) -->
    @if(auth()->check() && auth()->user()->isLegal() && $typeId !== 1)
        <div x-data="{ showNoLegalModal: true }">
            <div class="p-4 rounded-2xl bg-rose-50 border-2 border-rose-500 flex items-center justify-between gap-4 shadow-lg">
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-rose-600 text-white flex items-center justify-center text-xl shrink-0 shadow">
                        <i class="fa-solid fa-ban"></i>
                    </div>
                    <div>
                        <h4 class="font-black text-base text-rose-950">کاری تۆ لێرە ئەنجام نادرێت!</h4>
                        <p class="text-xs sm:text-sm font-bold text-rose-900 mt-0.5">بەشی یاسایی تەنها تایبەتە بە مامەڵەی دەرهێنانی دەفتەر (بەڵێننامەی یاسایی). جۆری ئەم مامەڵەیە: [{{ $typeName }}]ـە.</p>
                    </div>
                </div>
                <a href="{{ route('dashboard') }}" class="px-4 py-2.5 bg-rose-600 hover:bg-rose-700 text-white text-xs font-black rounded-xl transition shadow shrink-0">
                    گەڕانەوە بۆ داشبۆرد
                </a>
            </div>

            <div x-show="showNoLegalModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
                <div class="bg-white border-2 border-rose-500 rounded-3xl max-w-md w-full p-6 text-center space-y-4 shadow-2xl">
                    <div class="w-16 h-16 rounded-2xl bg-rose-100 border-2 border-rose-400 text-rose-600 flex items-center justify-center mx-auto text-3xl shadow-inner">
                        <i class="fa-solid fa-ban"></i>
                    </div>
                    <div class="space-y-1.5">
                        <h3 class="text-xl font-black text-slate-900">کاری تۆ لێرە ئەنجام نادرێت!</h3>
                        <p class="text-sm font-bold text-slate-700 leading-relaxed">
                            بەشی یاسایی تەنها تایبەتە بە مامەڵەی دەرهێنانی دەفتەر (بەڵێننامەی یاسایی). جۆری ئەم مامەڵەیە: <span class="text-rose-700 font-black">[{{ $typeName }}]</span>ـە.
                        </p>
                    </div>
                    <div class="flex items-center justify-center gap-3 pt-2">
                        <a href="{{ route('dashboard') }}" class="px-5 py-2.5 bg-rose-600 hover:bg-rose-700 text-white text-xs sm:text-sm font-black rounded-xl shadow-lg transition flex items-center gap-2">
                            <i class="fa-solid fa-arrow-right"></i>
                            <span>گەڕانەوە بۆ داشبۆرد</span>
                        </a>
                        <button type="button" @click="showNoLegalModal = false" class="px-5 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-800 text-xs sm:text-sm font-bold rounded-xl transition">
                            داخستن
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Compact Workflow Progress Stepper Pipeline (Above Info & Forms) -->
    @php
        $requiresBooklet = $transaction->requiresBooklet();
        $isCancelled = $transaction->is_cancelled;
        $isSubmitted = $transaction->is_submitted;

        $s1Done = true;
        $s2Done = (bool)$transaction->is_inspected;
        $s3Done = (bool)$transaction->is_audited;
        $s4Done = (bool)$transaction->is_paid;
        $s5Done = $requiresBooklet ? (bool)$transaction->is_booklet_completed : (bool)$transaction->is_submitted;
        $s6Done = (bool)$transaction->is_submitted;

        if ($isCancelled) {
            $activeStep = 0;
        } elseif (!$s2Done) {
            $activeStep = 2;
        } elseif (!$s3Done) {
            $activeStep = 3;
        } elseif (!$s4Done) {
            $activeStep = 4;
        } elseif ($requiresBooklet && !$s5Done) {
            $activeStep = 5;
        } elseif (!$s6Done) {
            $activeStep = $requiresBooklet ? 6 : 5;
        } else {
            $activeStep = 7;
        }
    @endphp

    <div class="bg-white border border-slate-200 rounded-2xl p-2.5 sm:p-3 shadow-md space-y-2">
        <div class="flex flex-wrap items-center justify-between gap-2 pb-1.5 border-b border-slate-200">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-xl bg-gradient-to-tr from-sky-500 to-indigo-600 flex items-center justify-center text-white text-sm shadow">
                    <i class="fa-solid fa-diagram-project"></i>
                </div>
                <h3 class="text-sm sm:text-base font-black text-slate-900 flex items-center gap-2.5 flex-wrap">
                    <span>قۆناغەکانی کارکردنی مامەڵە</span>
                    <span class="text-xs sm:text-sm font-black px-3 py-1 rounded-xl border {{ $typeTheme['pill'] ?? 'bg-indigo-500/15 text-indigo-800 border-indigo-500/30' }} inline-flex items-center gap-1.5">
                        <i class="{{ $typeTheme['icon'] ?? 'fa-solid fa-folder-open text-indigo-600' }} text-xs"></i>
                        <span>{{ $typeName }}</span>
                    </span>
                </h3>
            </div>

            <div>
                @if($isCancelled)
                    <span class="px-3 py-1.5 rounded-xl text-xs font-black bg-rose-500/15 text-rose-800 border border-rose-500/30 flex items-center gap-1.5">
                        <i class="fa-solid fa-ban"></i> ئەم مامەڵەیە هەڵوەشاوەتەوە
                    </span>
                @elseif($isSubmitted)
                    <span class="px-3 py-1.5 rounded-xl text-xs font-black bg-emerald-500/15 text-emerald-800 border border-emerald-500/30 flex items-center gap-1.5">
                        <i class="fa-solid fa-circle-check"></i> سەرجەم قۆناغەکان تەواوبوون و ئەرشیفکرا
                    </span>
                @else
                    <span class="px-3 py-1.5 rounded-xl text-xs font-black bg-sky-500/15 text-sky-800 border border-sky-500/30 flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-sky-500 animate-ping"></span>
                        ئێستا چاوەڕێی: <strong class="text-slate-900 mr-1">{{ $transaction->getCurrentStageName() }}</strong>
                    </span>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-2 {{ $requiresBooklet ? 'sm:grid-cols-6' : 'sm:grid-cols-5' }} gap-2.5">
            <!-- Step 1: Data Entry -->
            <div class="px-3 py-2.5 rounded-xl border {{ $s1Done ? 'bg-emerald-500/10 border-emerald-500/40' : 'bg-white border-slate-200' }}">
                <div class="flex items-center justify-between gap-1">
                    <span class="text-xs sm:text-sm font-black text-slate-900 truncate">١. داتائەنتەری</span>
                    <span class="w-5 h-5 rounded-full flex items-center justify-center text-[10px] shrink-0 {{ $s1Done ? 'bg-emerald-500 text-white' : 'bg-slate-200 text-slate-600' }}"><i class="fa-solid fa-check"></i></span>
                </div>
                <p class="text-[11px] text-slate-600 truncate mt-1" title="{{ $transaction->user_input }}">{{ $transaction->user_input ?: 'تۆمارکراو' }}</p>
            </div>

            <!-- Step 2: Inspection -->
            <div class="px-3 py-2.5 rounded-xl border {{ $s2Done ? 'bg-emerald-500/10 border-emerald-500/40' : ($activeStep === 2 ? 'bg-orange-50 border-orange-500 ring-1 ring-orange-400' : 'bg-white border-slate-200') }}">
                <div class="flex items-center justify-between gap-1">
                    <span class="text-xs sm:text-sm font-black {{ $activeStep === 2 ? 'text-orange-700' : 'text-slate-900' }} truncate">٢. کەشف و تەخمین</span>
                    <span class="w-5 h-5 rounded-full flex items-center justify-center text-[10px] shrink-0 {{ $s2Done ? 'bg-emerald-500 text-white' : ($activeStep === 2 ? 'bg-orange-500 text-white animate-pulse' : 'bg-slate-200 text-slate-600') }}">
                        @if($s2Done)<i class="fa-solid fa-check"></i>@elseif($activeStep === 2)<i class="fa-solid fa-arrow-down"></i>@else ٢ @endif
                    </span>
                </div>
                <p class="text-[11px] text-slate-600 truncate mt-1">{{ $transaction->inspected_by ?: 'پشکنین' }}</p>
            </div>

            <!-- Step 3: Audit -->
            <div class="px-3 py-2.5 rounded-xl border {{ $s3Done ? 'bg-emerald-500/10 border-emerald-500/40' : ($activeStep === 3 ? 'bg-purple-50 border-purple-500 ring-1 ring-purple-400' : 'bg-white border-slate-200') }}">
                <div class="flex items-center justify-between gap-1">
                    <span class="text-xs sm:text-sm font-black {{ $activeStep === 3 ? 'text-purple-700' : 'text-slate-900' }} truncate">٣. وردبینی</span>
                    <span class="w-5 h-5 rounded-full flex items-center justify-center text-[10px] shrink-0 {{ $s3Done ? 'bg-emerald-500 text-white' : ($activeStep === 3 ? 'bg-purple-600 text-white animate-pulse' : 'bg-slate-200 text-slate-600') }}">
                        @if($s3Done)<i class="fa-solid fa-check"></i>@elseif($activeStep === 3)<i class="fa-solid fa-arrow-down"></i>@else ٣ @endif
                    </span>
                </div>
                <p class="text-[11px] text-slate-600 truncate mt-1">{{ $transaction->audited_by ?: 'پەسەندکردن' }}</p>
            </div>

            <!-- Step 4: Payment -->
            <div class="px-3 py-2.5 rounded-xl border {{ $s4Done ? 'bg-emerald-500/10 border-emerald-500/40' : ($activeStep === 4 ? 'bg-emerald-50 border-emerald-500 ring-1 ring-emerald-400' : 'bg-white border-slate-200') }}">
                <div class="flex items-center justify-between gap-1">
                    <span class="text-xs sm:text-sm font-black {{ $activeStep === 4 ? 'text-emerald-700' : 'text-slate-900' }} truncate">٤. وەسڵ و پارەدان</span>
                    <span class="w-5 h-5 rounded-full flex items-center justify-center text-[10px] shrink-0 {{ $s4Done ? 'bg-emerald-500 text-white' : ($activeStep === 4 ? 'bg-emerald-600 text-white animate-pulse' : 'bg-slate-200 text-slate-600') }}">
                        @if($s4Done)<i class="fa-solid fa-check"></i>@elseif($activeStep === 4)<i class="fa-solid fa-arrow-down"></i>@else ٤ @endif
                    </span>
                </div>
                <p class="text-[11px] text-slate-600 font-mono truncate mt-1">{{ $transaction->receipt_37a_number ? 'وەسڵ: ' . $transaction->receipt_37a_number : '٣٧/أ' }}</p>
                @if($transaction->paid_by)
                    <p class="text-[10px] font-bold text-emerald-700 truncate mt-0.5" title="{{ $transaction->paid_by }}">
                        <i class="fa-solid fa-user text-[9px] ml-0.5"></i>{{ $transaction->paid_by }}
                    </p>
                @endif
            </div>

            <!-- Step 5: Booklet (only if requires booklet) -->
            @if($requiresBooklet)
                <div class="px-3 py-2.5 rounded-xl border {{ $s5Done ? 'bg-emerald-500/10 border-emerald-500/40' : ($activeStep === 5 ? 'bg-blue-50 border-blue-500 ring-1 ring-blue-400' : 'bg-white border-slate-200') }}">
                    <div class="flex items-center justify-between gap-1">
                        <span class="text-xs sm:text-sm font-black {{ $activeStep === 5 ? 'text-blue-700' : 'text-slate-900' }} truncate">٥. بەشی دەفتەر</span>
                        <span class="w-5 h-5 rounded-full flex items-center justify-center text-[10px] shrink-0 {{ $s5Done ? 'bg-emerald-500 text-white' : ($activeStep === 5 ? 'bg-blue-600 text-white animate-pulse' : 'bg-slate-200 text-slate-600') }}">
                            @if($s5Done)<i class="fa-solid fa-check"></i>@elseif($activeStep === 5)<i class="fa-solid fa-arrow-down"></i>@else ٥ @endif
                        </span>
                    </div>
                    <p class="text-[11px] text-slate-600 font-mono truncate mt-1">{{ $transaction->booklet_number ? 'دەفتەر: ' . $transaction->booklet_number : 'تۆمارکردن' }}</p>
                    @if($transaction->booklet_by)
                        <p class="text-[10px] font-bold text-blue-700 truncate mt-0.5" title="{{ $transaction->booklet_by }}">
                            <i class="fa-solid fa-user text-[9px] ml-0.5"></i>{{ $transaction->booklet_by }}
                        </p>
                    @endif
                </div>
            @endif

            <!-- Step 6 (or Step 5): Submit & Archive -->
            <div class="px-3 py-2.5 rounded-xl border {{ $s6Done ? 'bg-emerald-500/10 border-emerald-500/40' : ($activeStep === ($requiresBooklet ? 6 : 5) ? 'bg-indigo-50 border-indigo-500 ring-1 ring-indigo-400' : 'bg-white border-slate-200') }}">
                <div class="flex items-center justify-between gap-1">
                    <span class="text-xs sm:text-sm font-black {{ $activeStep === ($requiresBooklet ? 6 : 5) ? 'text-indigo-700' : 'text-slate-900' }} truncate">{{ $requiresBooklet ? '٦. سەبمیت و ئەرشیف' : '٥. سەبمیت و ئەرشیف' }}</span>
                    <span class="w-5 h-5 rounded-full flex items-center justify-center text-[10px] shrink-0 {{ $s6Done ? 'bg-emerald-500 text-white' : ($activeStep === ($requiresBooklet ? 6 : 5) ? 'bg-indigo-600 text-white animate-pulse' : 'bg-slate-200 text-slate-600') }}">
                        @if($s6Done)<i class="fa-solid fa-check"></i>@elseif($activeStep === ($requiresBooklet ? 6 : 5))<i class="fa-solid fa-arrow-down"></i>@else {{ $requiresBooklet ? '٦' : '٥' }} @endif
                    </span>
                </div>
                <p class="text-[11px] text-slate-600 truncate mt-1">{{ $transaction->submitted_by ?: 'ئەرشیف' }}</p>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- 2. EXECUTIVE CUSTOMS DOSSIER (ناسنامەی فەرمی و ڕێکخراوی مامەڵە)            -->
    <!-- ========================================================================= -->
    @if($activeLegalBlocks->count() > 0)
        <div class="space-y-2">
            @foreach($activeLegalBlocks as $lb)
                <div class="p-4 rounded-2xl border-2 {{ $lb->block_type === 'block' ? 'bg-rose-50 dark:bg-rose-50 border-rose-500 text-rose-900 dark:text-rose-800' : 'bg-amber-50 dark:bg-amber-50 border-amber-500 text-amber-900 dark:text-amber-900' }} shadow-lg flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-xl {{ $lb->block_type === 'block' ? 'bg-rose-600 text-white' : 'bg-amber-500 text-slate-950' }} flex items-center justify-center text-lg shrink-0">
                            <i class="fa-solid {{ $lb->block_type === 'block' ? 'fa-ban' : 'fa-bell' }}"></i>
                        </div>
                        <div class="space-y-0.5 text-xs">
                            <div class="font-black text-sm">
                                {{ $lb->block_type === 'block' ? '⛔ ڕاگرتنی یاسایی لەلایەن ئەدمینەوە (قەدەغەکردن)' : '⚠️ تێبینی و ئاگادارکردنەوەی ئەدمین' }}
                            </div>
                            <div class="font-bold leading-relaxed">{{ $lb->reason }}</div>
                            <div class="text-[11px] opacity-80">تۆمارکراو لەلایەن: {{ $lb->created_by }} ({{ $lb->created_at?->format('Y-m-d') }})</div>
                        </div>
                    </div>
                    @if(auth()->check() && auth()->user()->isAdmin())
                        <form action="{{ route('legal_blocks.toggle', $lb->id) }}" method="POST" class="shrink-0">
                            @csrf
                            <button type="submit" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold rounded-xl shadow transition cursor-pointer">
                                لابردنی ڕاگرتن / تێبینی
                            </button>
                        </form>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    <!-- Alert Banner for Returned Transactions -->
    @if($transaction->is_returned)
        @php
            $isReturnedFromAudit = ($transaction->returned_from_stage === 'audit' || ($transaction->is_inspected && $transaction->returned_from_stage !== 'inspection'));
        @endphp
        <div class="bg-rose-50 border-2 border-rose-500/80 rounded-2xl p-4 shadow-2xl flex items-start space-x-3 space-x-reverse animate-pulse">
            <i class="fa-solid fa-triangle-exclamation text-rose-600 text-2xl mt-0.5"></i>
            <div class="space-y-1">
                <h4 class="text-sm font-extrabold text-rose-800">
                    ئەم مامەڵەیە بەهۆی هەڵەوە لە قۆناغی ({{ $isReturnedFromAudit ? 'وردبینی' : 'تەخمین' }}) گەڕێنراوەتەوە:
                </h4>
                <p class="text-xs text-rose-700 leading-relaxed font-bold">
                    هۆکاری گەڕاندنەوە: <span class="bg-rose-100 text-slate-900 px-2 py-0.5 rounded border border-rose-700 font-mono">{{ $transaction->return_reason }}</span>
                </p>
                <p class="text-[11px] text-rose-700">
                    * کات و بەکارهێنەر: {{ $transaction->returnedBy->name ?? 'کارمەند' }} ({{ $transaction->updated_at->diffForHumans() }})
                    @if($isReturnedFromAudit)
                        — <strong class="text-emerald-700">قۆناغی تەخمین پارێزراوە؛</strong> دوای چاککردنی هەڵەکە لەلایەن داتائەنتەری، ڕاستەوخۆ دەگەڕێتەوە بۆ بەردەستی وردبین.
                    @else
                        — دوای چاککردنی هەڵەکە لەلایەن داتائەنتەری، پێویستە سەرەتا تەخمین و پاشان وردبینی بۆ بکرێتەوە.
                    @endif
                </p>
            </div>
        </div>
    @endif

    <!-- ========================================================================= -->
    <!-- DEDICATED INSPECTION STAGE WORKSPACE (فۆرمی قۆناغی تەخمین - پیشاندانی ئاسان) -->
    <!-- ========================================================================= -->
    @if(!$transaction->is_inspected)
    <div class="bg-gradient-to-b from-white via-white to-orange-50 border-2 border-orange-500 rounded-2xl p-3.5 sm:p-5 shadow-2xl space-y-3.5 relative ring-4 ring-orange-500/15">
        
        <!-- یەکخستنی جۆری مامەڵە، ناوی هاووڵاتی و کۆی گشتی پارە لە یەک ڕیزی ڕێکدا -->
        <div class="p-3 sm:p-3.5 rounded-xl border-2 {{ $typeTheme['border'] ?? 'border-orange-500/80 shadow-orange-500/20' }} bg-slate-50/95 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-3 shadow-lg">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-11 h-11 rounded-xl flex items-center justify-center text-xl {{ $typeTheme['iconBg'] ?? 'bg-orange-100 text-orange-700' }} shrink-0">
                    <i class="{{ $typeTheme['icon'] ?? 'fa-solid fa-folder-open' }}"></i>
                </div>
                <div class="min-w-0 space-y-0.5">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="text-[11px] text-slate-600 font-bold">جۆری مامەڵە:</span>
                        <span class="text-base sm:text-lg font-black text-slate-900 tracking-wide">{{ $typeName }}</span>
                        <span class="text-[11px] font-black px-2.5 py-0.5 rounded-lg bg-orange-100 text-orange-800 border border-orange-500/40">
                            قۆناغی ٢: کەشف و تەخمین
                        </span>
                    </div>
                    <h3 class="text-sm font-black text-slate-800 truncate">
                        {{ $transaction->visitor_name }} 
                        <span class="text-xs font-semibold text-slate-600">({{ $transaction->plate_number }} - {{ $transaction->plateType->clean_kurdish_name ?? $transaction->plateType->name_kurdish ?? 'تایبەت' }})</span>
                    </h3>
                </div>
            </div>
            <div class="flex items-center flex-wrap gap-2.5 w-full lg:w-auto justify-between lg:justify-end border-t lg:border-t-0 border-slate-200 pt-2 lg:pt-0 shrink-0">
                <div class="text-right bg-emerald-50 border border-emerald-500/40 px-3.5 py-1.5 rounded-xl">
                    <span class="text-[10px] text-emerald-700 block font-bold">کۆی گشتی هەموو پارەکان:</span>
                    <span class="text-base sm:text-lg font-black font-mono text-emerald-600">
                        {{ number_format($totalCombinedPay) }} <span class="text-xs font-sans text-emerald-700 font-normal">دینار</span>
                    </span>
                </div>
            </div>
        </div>

        <!-- ئاگاداری فەرمی ونبوونی دەفتەر بۆ تەخمین -->
        @if($transaction->is_booklet_lost || !empty($transaction->lost_letter_number))
        <div class="bg-gradient-to-r from-amber-50 via-amber-100 to-amber-50 border-2 border-amber-500 rounded-xl p-3.5 sm:p-4 shadow-xl flex items-start gap-3.5 text-amber-800 ring-2 ring-amber-500/30">
            <div class="w-10 h-10 rounded-xl bg-amber-500 text-slate-950 flex items-center justify-center text-xl font-black shrink-0 shadow-lg shadow-amber-500/30">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <div class="flex-1 space-y-1">
                <div class="flex items-center justify-between flex-wrap gap-2">
                    <h4 class="text-sm font-black text-amber-700 flex items-center gap-2">
                        <span>ئاگاداری بۆ تەخمین: دەفتەری ئەم ئۆتۆمبێلە ونبووە!</span>
                    </h4>
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-black bg-amber-500 text-slate-950 shadow-sm">
                        دەفتەری ونبوو
                    </span>
                </div>
                <p class="text-xs font-bold text-slate-900 leading-relaxed">
                    ئاماژە بە ونبوونی دەفتەری ئۆتۆمبێلی ناوبراو، پاڵپشت بە نووسراوی 
                    <span class="text-amber-700 font-black underline">{{ $transaction->lost_directorate_name ?: 'بەڕێوەبەرایەتی ونبووەکان' }}</span>
                    ژمارە ( <span class="font-mono text-white text-sm font-black px-1.5 py-0.5 bg-black/50 rounded border border-amber-500/50">{{ $transaction->lost_letter_number ?: '-' }}</span> ) 
                    لە ڕێکەوتی ( <span class="font-mono text-white text-sm font-black px-1.5 py-0.5 bg-black/50 rounded border border-amber-500/50">{{ $transaction->lost_letter_date ? $transaction->lost_letter_date->format('Y-m-d') : '-' }}</span> ).
                </p>
            </div>
        </div>
        @endif

        <!-- دابەشکردنی خوارەوە: زانیارییەکان لە لای ڕاست و بڕیاری تەخمین لە لای چەپ -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-3.5 items-start">
            
            <!-- لای ڕاست (8 لە 12): زانیارییەکانی ئۆتۆمبێل و هاووڵاتی -->
            <div class="lg:col-span-8 bg-slate-50/80 border border-slate-200 rounded-xl p-3 sm:p-3.5 space-y-3 shadow-xl">
                
                <!-- هێڵی ژمارەی شاسی و تابلۆ -->
                <div class="bg-gradient-to-r from-sky-50 via-white to-indigo-50 border-2 border-sky-500/60 p-2.5 sm:p-3 rounded-xl flex items-center justify-between flex-wrap gap-2 shadow-inner">
                    <!-- Chassis VIN -->
                    <div class="flex items-center gap-2">
                        <span class="w-7 h-7 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center text-xs font-bold shrink-0">
                            <i class="fa-solid fa-fingerprint"></i>
                        </span>
                        <div>
                            <span class="text-[10px] text-sky-600 font-bold block uppercase tracking-wider">ژمارەی شاسی (CHASSIS VIN)</span>
                            <span class="font-mono text-sm sm:text-base font-black text-amber-700 uppercase tracking-widest select-all">{{ $transaction->chassis_number }}</span>
                        </div>
                        <button type="button" onclick="navigator.clipboard.writeText('{{ $transaction->chassis_number }}'); alert('ژمارەی شاسی کۆپی کرا');" class="mr-1 px-2 py-0.5 bg-sky-600/30 hover:bg-sky-600/50 text-sky-800 border border-sky-500/40 rounded text-[11px] font-bold transition flex items-center gap-1" title="کۆپیکردنی شاسی">
                            <i class="fa-regular fa-copy"></i>
                            <span>کۆپیکردن</span>
                        </button>
                    </div>

                    <!-- Plate Spotlight -->
                    <div class="flex items-center gap-2 text-xs">
                        <div class="bg-white px-2.5 py-1 rounded-lg border border-slate-300 text-center font-mono font-black text-slate-900 text-sm" dir="ltr">
                            {{ $transaction->plate_number }}
                        </div>
                        <div class="text-[11px] text-slate-700 text-right leading-tight">
                            <span class="text-[11px] font-bold text-slate-700">{{ $transaction->plateType->clean_kurdish_name ?? $transaction->plateType->name_kurdish ?? 'تایبەت' }}</span>
                        </div>
                    </div>
                </div>

                <!-- 2-COLUMN SIDE-BY-SIDE GRID -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 items-stretch">
                    
                    <!-- کۆڵۆمی 1: زانیارییەکانی ئۆتۆمبێل -->
                    <div class="bg-white border border-slate-200 rounded-xl p-3.5 space-y-2">
                        <h4 class="text-xs font-black text-sky-600 border-b border-slate-200 pb-2 flex items-center gap-1.5 mb-2">
                            <i class="fa-solid fa-car-side"></i>
                            <span>زانیارییەکانی ئۆتۆمبێل</span>
                        </h4>
                        
                        <div class="space-y-2 text-xs">
                            <div class="flex justify-between items-center py-1 border-b border-slate-200">
                                <span class="text-slate-600 text-xs font-medium">مارکە و جۆر:</span>
                                <span class="text-slate-900 font-black text-xs sm:text-sm text-left">
                                    {{ $transaction->carMake->name_kurdish ?? '-' }}
                                    @if($transaction->carMake && $transaction->carMake->name_english)
                                        <span class="text-slate-700 font-mono text-[11px] block font-bold">({{ $transaction->carMake->name_english }})</span>
                                    @endif
                                </span>
                            </div>
                            <div class="flex justify-between items-center py-1 border-b border-slate-200">
                                <span class="text-slate-600 text-xs font-medium">مۆدێل و پستۆن:</span>
                                <span class="font-mono text-slate-900 font-black text-xs sm:text-sm">
                                    {{ $transaction->model_year }} <span class="text-slate-700 text-[11px] font-bold">({{ $transaction->piston_count }} Piston)</span>
                                </span>
                            </div>
                            <div class="flex justify-between items-center py-1 border-b border-slate-200">
                                <span class="text-slate-600 text-xs font-medium">ڕەنگی ئۆتۆمبێل:</span>
                                <span class="text-slate-900 font-black text-xs sm:text-sm">
                                    {{ $transaction->carColor->name_kurdish ?? '-' }}
                                    @if($transaction->carColor && $transaction->carColor->name_english)
                                        <span class="text-slate-700 font-mono text-[11px] font-bold">({{ $transaction->carColor->name_english }})</span>
                                    @endif
                                </span>
                            </div>
                            <div class="flex justify-between items-center py-1 border-b border-slate-200">
                                <span class="text-slate-600 text-xs font-medium">ژمارەی ساڵانە:</span>
                                <span class="font-mono text-slate-900 font-black text-xs sm:text-sm">{{ $transaction->salana_number ?: 'نییە' }}</span>
                            </div>
                            <div class="flex justify-between items-center py-1">
                                <span class="text-slate-600 text-xs font-medium">ماوەی دەفتەر:</span>
                                <span class="text-slate-900 font-black text-xs sm:text-sm text-left">
                                    {{ $transaction->isCancellationOrInspection() ? '-' : ($transaction->num_years ?? 1) . ' ساڵ' }}
                                    @if($transaction->start_date && $transaction->end_date)
                                        <span class="text-slate-700 font-mono text-[11px] block font-bold">{{ $transaction->start_date->format('Y-m-d') }} ➔ {{ $transaction->end_date->format('Y-m-d') }}</span>
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- کۆڵۆمی 2: زانیاری هاووڵاتی و شۆفێر -->
                    <div class="bg-white border border-slate-200 rounded-xl p-3.5 space-y-2">
                        <h4 class="text-xs font-black text-emerald-600 border-b border-slate-200 pb-2 flex items-center gap-1.5 mb-2">
                            <i class="fa-solid fa-user-check"></i>
                            <span>زانیاری هاووڵاتی و شۆفێر</span>
                        </h4>
                        
                        <div class="space-y-2 text-xs">
                            <div class="flex justify-between items-start py-1 border-b border-slate-200">
                                <span class="text-slate-600 text-xs font-medium">خاوەن مامەڵە:</span>
                                <span class="text-slate-900 font-black text-sm sm:text-base text-left">
                                    {{ $transaction->visitor_name }}
                                    @if($transaction->visitor_name_eng)
                                        <span class="text-slate-700 font-mono text-[11px] block uppercase font-bold" dir="ltr">ENG: {{ $transaction->visitor_name_eng }}</span>
                                    @endif
                                </span>
                            </div>
                            <div class="flex justify-between items-center py-1 border-b border-slate-200">
                                <span class="text-slate-600 text-xs font-medium">ژمارەی مۆبایل:</span>
                                @if($transaction->phone_number)
                                    <a href="tel:{{ $transaction->phone_number }}" class="font-mono text-slate-900 font-black text-xs sm:text-sm hover:underline" dir="ltr">{{ $transaction->phone_number }}</a>
                                @else
                                    <span class="text-slate-600 text-xs">تۆمارنەکراوە</span>
                                @endif
                            </div>
                            <div class="flex justify-between items-center py-1 border-b border-slate-200">
                                <span class="text-slate-600 text-xs font-medium">ناونیشان:</span>
                                <span class="text-slate-900 font-black text-xs sm:text-sm truncate max-w-[280px]">{{ $transaction->address ?: 'تۆمارنەکراوە' }}</span>
                            </div>
                            <div class="flex justify-between items-center py-1 border-b border-slate-200">
                                <span class="text-slate-600 text-xs font-medium">پاسپۆرت:</span>
                                <span class="font-mono text-slate-900 font-black text-xs sm:text-sm">
                                    {{ $transaction->passport_number ?: 'تۆمارنەکراوە' }}
                                    @if($transaction->passport_issue_date)
                                        <span class="text-slate-700 font-bold mr-1 text-[11px]">({{ $transaction->passport_issue_date->format('Y-m-d') }})</span>
                                    @endif
                                </span>
                            </div>
                            <div class="flex justify-between items-center py-1">
                                <span class="text-slate-600 text-xs font-medium">شۆفێری دووەم:</span>
                                <span class="text-slate-900 font-black text-xs sm:text-sm text-left">
                                    {{ $transaction->second_driver_name ?: 'دیارینەکراوە' }}
                                    @if($transaction->second_driver_name_eng)
                                        <span class="text-slate-700 font-mono text-[11px] block font-bold" dir="ltr">{{ $transaction->second_driver_name_eng }}</span>
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>

                    @if($transaction->has_guarantor || $transaction->guarantor_name)
                    <!-- زانیاری کەسی کەفیل لە قۆناغی تەخمین -->
                    <div class="md:col-span-2 bg-indigo-50 border-2 border-indigo-500/60 rounded-xl p-3 space-y-1.5 shadow-md">
                        <div class="flex items-center justify-between flex-wrap gap-2 border-b border-indigo-500/30 pb-1.5">
                            <span class="text-xs font-black text-indigo-700 flex items-center gap-1.5">
                                <i class="fa-solid fa-user-shield text-indigo-600"></i>
                                <span>زانیاری کەسی کەفیل (دانیشتووی: {{ $transaction->citizen_country ?: '-' }})</span>
                            </span>
                            @if($guarantorPledge)
                                <span class="font-mono text-[11px] font-black bg-indigo-100 text-indigo-800 px-2 py-0.5 rounded border border-indigo-500/40">
                                    بەڵێننامەی کەفیل: {{ $guarantorPledge->barcode }}
                                </span>
                            @endif
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-1.5 text-xs">
                            <div><span class="text-slate-600">ناوی کەفیل:</span> <strong class="text-slate-900 font-black">{{ $transaction->guarantor_name ?: '-' }}</strong></div>
                            <div><span class="text-slate-600">ناسنامە/پاسپۆرت:</span> <strong class="font-mono text-indigo-800">{{ $transaction->guarantor_passport_number ?: '-' }}</strong></div>
                            <div><span class="text-slate-600">مۆبایل:</span> <strong class="font-mono text-emerald-600" dir="ltr">{{ $transaction->guarantor_phone ?: '-' }}</strong></div>
                            <div><span class="text-slate-600">ناونیشان:</span> <strong class="text-slate-800">{{ $transaction->guarantor_address ?: '-' }}</strong></div>
                        </div>
                    </div>
                    @endif

                </div>
            </div>

            <!-- لای چەپ (4 لە 12): بڕیاری کەشف و تەخمین و ڕسوومات -->
            <div class="lg:col-span-4 bg-slate-50/90 border-2 border-orange-500/50 rounded-xl p-3.5 sm:p-4 space-y-3 shadow-xl sticky top-20">
                <div class="border-b border-slate-200 pb-2.5 flex items-center justify-between">
                    <h4 class="text-xs sm:text-sm font-black text-orange-700 flex items-center gap-1.5">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <span>بڕیاری کەشف و تەخمین</span>
                    </h4>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-orange-100 text-orange-800 border border-orange-500/40">
                        ئامادەیە بۆ تەخمین
                    </span>
                </div>

                <!-- وردەکاری تەواوی پارە و ڕسوومات -->
                <div class="bg-white border border-slate-200 rounded-xl p-3 space-y-2.5 text-xs">
                    <div class="flex items-center justify-between border-b border-slate-200 pb-1.5">
                        <span class="font-black text-orange-700 flex items-center gap-1.5">
                            <i class="fa-solid fa-list-check"></i>
                            <span>وردەکاری تەواوی تێچووەکان:</span>
                        </span>
                        <span class="text-[10px] text-slate-600 font-bold">{{ $typeName }}</span>
                    </div>

                    <!-- ١. مامەڵەی سەرەکی -->
                    <div class="space-y-1 bg-slate-50/60 p-2 rounded-lg border border-slate-200">
                        <div class="text-[11px] font-black text-sky-700 mb-1">١. مامەڵەی سەرەکی:</div>
                        <div class="flex justify-between items-center text-[11px]">
                            <span class="text-slate-600">ڕەسمی ساڵانە ({{ $transaction->num_years ?? 1 }} ساڵ):</span>
                            <span class="font-mono font-bold text-slate-800">{{ number_format($transaction->pay_amount_years ?? 0) }} د.ع</span>
                        </div>
                        <div class="flex justify-between items-center text-[11px]">
                            <span class="text-slate-600">اجور کەشف ({{ $transaction->is_bus ? 'پاس' : 'ئۆتۆمبێل' }}):</span>
                            <span class="font-mono font-bold text-teal-700">{{ number_format($transaction->pay_inspection ?? 0) }} د.ع</span>
                        </div>
                        <div class="flex justify-between items-center text-[11px]">
                            <span class="text-slate-600">پوولی گومرگ:</span>
                            <span class="font-mono font-bold text-indigo-700">{{ number_format($transaction->pay_stamp ?? 0) }} د.ع</span>
                        </div>
                        <div class="flex justify-between items-center text-[11px]">
                            <span class="text-slate-600">فۆڕمی گومرگ:</span>
                            <span class="font-mono font-bold text-violet-300">{{ number_format($transaction->pay_form ?? 0) }} د.ع</span>
                        </div>
                        @if(($transaction->pay_fine ?? 0) > 0)
                        <div class="flex justify-between items-center text-[11px]">
                            <span class="text-rose-600 font-bold">سزا (غەرامە):</span>
                            <span class="font-mono font-bold text-rose-600">{{ number_format($transaction->pay_fine) }} د.ع</span>
                        </div>
                        @endif
                        <div class="pt-1 border-t border-slate-200 flex justify-between items-center text-[11px]">
                            <span class="text-slate-700 font-bold">کۆی مامەڵەی سەرەکی:</span>
                            <span class="font-mono font-black text-slate-900">{{ number_format($transaction->total_pay) }} د.ع</span>
                        </div>
                    </div>

                    @if($linkedPledge)
                    <div class="space-y-1 bg-amber-50 p-2 rounded-lg border border-amber-500/30">
                        <div class="text-[11px] font-black text-amber-700 mb-1">٢. بەڵێننامەی دەفتەر ({{ $linkedPledge->barcode }}):</div>
                        <div class="flex justify-between items-center text-[11px]">
                            <span class="text-slate-600">کۆی بەڵێننامەی دەفتەر:</span>
                            <span class="font-mono font-black text-amber-700">{{ number_format($linkedPledge->total_pay) }} د.ع</span>
                        </div>
                    </div>
                    @endif

                    @if($guarantorPledge)
                    <div class="space-y-1 bg-indigo-50 p-2 rounded-lg border border-indigo-500/40">
                        <div class="text-[11px] font-black text-indigo-700 mb-1">٣. بەڵێننامەی کەفیل ({{ $guarantorPledge->barcode }}):</div>
                        <div class="flex justify-between items-center text-[11px]">
                            <span class="text-slate-600">کۆی بەڵێننامەی کەفیل:</span>
                            <span class="font-mono font-black text-indigo-700">{{ number_format($guarantorPledge->total_pay) }} د.ع</span>
                        </div>
                    </div>
                    @endif

                    <!-- کۆی گشتی -->
                    <div class="pt-2 border-t border-slate-300 flex justify-between items-center text-xs bg-emerald-50 px-2.5 py-2 rounded-lg border border-emerald-500/30">
                        <span class="text-emerald-800 font-black">کۆی گشتی هەموو پارەکان:</span>
                        <span class="font-mono font-black text-emerald-600 text-sm">{{ number_format($totalCombinedPay) }} د.ع</span>
                    </div>
                </div>

                <!-- دوگمەکانی پەسەندکردن و گەڕاندنەوە -->
                @if(auth()->user()->isAdmin() || auth()->user()->hasPermission('transactions.inspect'))
                    <form action="{{ route('transactions.inspect', $transaction->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full py-2.5 bg-gradient-to-r from-orange-600 to-amber-600 hover:from-orange-500 hover:to-amber-500 text-white font-black text-xs sm:text-sm rounded-xl shadow-lg shadow-orange-600/30 transition flex items-center justify-center gap-2 active:scale-95">
                            <i class="fa-solid fa-magnifying-glass text-base"></i>
                            <span>پەسەندکردنی فەرمی کەشف و تەخمین</span>
                        </button>
                    </form>

                    <button type="button" @click="returnStage = 'inspection'; showReturnModal = true" class="w-full py-2 bg-rose-50 hover:bg-rose-100 border border-rose-600/50 text-rose-700 font-bold text-xs rounded-xl transition flex items-center justify-center gap-1.5">
                        <i class="fa-solid fa-rotate-left"></i>
                        <span>گەڕاندنەوە بۆ داتائەنتەری (هەڵەی زانیاری)</span>
                    </button>
                @else
                    <div class="px-3 py-2 bg-orange-500/10 text-orange-800 border border-orange-500/30 rounded-xl text-xs font-bold flex items-center justify-center gap-1.5">
                        <i class="fa-solid fa-clock text-orange-600"></i>
                        <span>چاوەڕێی کەشف و تەخمینە</span>
                    </div>
                @endif
            </div>

        </div>
    </div>
    @endif

    <!-- ========================================================================= -->
    <!-- DEDICATED AUDIT STAGE WORKSPACE (فۆرمی قۆناغی وردبینی - پیشاندانی ئاسان) -->
    <!-- ========================================================================= -->
    @if($transaction->is_inspected && !$transaction->is_audited)
    <div class="bg-gradient-to-b from-white via-white to-purple-50 border-2 border-purple-500 rounded-2xl p-3.5 sm:p-5 shadow-2xl space-y-3.5 relative ring-4 ring-purple-500/15">
        
        <!-- جۆری مامەڵە بە گەورەیی و ڕوونی لە سەرەوەی فۆرمی وردبینی -->
        <!-- یەکخستنی جۆری مامەڵە، ناوی هاووڵاتی و کۆی گشتی پارە لە یەک ڕیزی ڕێکدا -->
        <div class="p-3 sm:p-3.5 rounded-xl border-2 {{ $typeTheme['border'] ?? 'border-purple-500/80 shadow-purple-500/20' }} bg-slate-50/95 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-3 shadow-lg">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-11 h-11 rounded-xl flex items-center justify-center text-xl {{ $typeTheme['iconBg'] ?? 'bg-purple-100 text-purple-700' }} shrink-0">
                    <i class="{{ $typeTheme['icon'] ?? 'fa-solid fa-folder-open' }}"></i>
                </div>
                <div class="min-w-0 space-y-0.5">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="text-[11px] text-slate-600 font-bold">جۆری مامەڵە:</span>
                        <span class="text-base sm:text-lg font-black text-slate-900 tracking-wide">{{ $typeName }}</span>
                        <span class="text-[11px] font-black px-2.5 py-0.5 rounded-lg bg-purple-100 text-purple-800 border border-purple-500/40">
                            قۆناغی ٣: پەسەندکردنی وردبینی
                        </span>
                    </div>
                    <h3 class="text-sm font-black text-slate-800 truncate">
                        {{ $transaction->visitor_name }} 
                        <span class="text-xs font-semibold text-slate-600">({{ $transaction->plate_number }} - {{ $transaction->plateType->clean_kurdish_name ?? $transaction->plateType->name_kurdish ?? 'تایبەت' }})</span>
                    </h3>
                </div>
            </div>

            <div class="flex items-center flex-wrap gap-2.5 w-full lg:w-auto justify-between lg:justify-end border-t lg:border-t-0 border-slate-200 pt-2 lg:pt-0 shrink-0">
                <div class="text-right bg-emerald-50 border border-emerald-500/40 px-3.5 py-1.5 rounded-xl">
                    <span class="text-[10px] text-emerald-700 block font-bold">کۆی گشتی هەموو پارەکان:</span>
                    <span class="text-base sm:text-lg font-black font-mono text-emerald-600">
                        {{ number_format($totalCombinedPay) }} <span class="text-xs font-sans text-emerald-700 font-normal">دینار</span>
                    </span>
                </div>
            </div>
        </div>

        <!-- ئاگاداری فەرمی ونبوونی دەفتەر بۆ وردبین -->
        @if($transaction->is_booklet_lost || !empty($transaction->lost_letter_number))
        <div class="bg-gradient-to-r from-amber-50 via-amber-100 to-amber-50 border-2 border-amber-500 rounded-xl p-3.5 sm:p-4 shadow-xl flex items-start gap-3.5 text-amber-800 ring-2 ring-amber-500/30">
            <div class="w-10 h-10 rounded-xl bg-amber-500 text-slate-950 flex items-center justify-center text-xl font-black shrink-0 shadow-lg shadow-amber-500/30">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <div class="flex-1 space-y-1">
                <div class="flex items-center justify-between flex-wrap gap-2">
                    <h4 class="text-sm font-black text-amber-700 flex items-center gap-2">
                        <span>ئاگاداری بۆ وردبین: دەفتەری ئەم ئۆتۆمبێلە ونبووە!</span>
                    </h4>
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-black bg-amber-500 text-slate-950 shadow-sm">
                        دەفتەری ونبوو
                    </span>
                </div>
                <p class="text-xs font-bold text-slate-900 leading-relaxed">
                    ئاماژە بە ونبوونی دەفتەری ئۆتۆمبێلی ناوبراو، پاڵپشت بە نووسراوی 
                    <span class="text-amber-700 font-black underline">{{ $transaction->lost_directorate_name ?: 'بەڕێوەبەرایەتی ونبووەکان' }}</span>
                    ژمارە ( <span class="font-mono text-white text-sm font-black px-1.5 py-0.5 bg-black/50 rounded border border-amber-500/50">{{ $transaction->lost_letter_number ?: '-' }}</span> ) 
                    لە ڕێکەوتی ( <span class="font-mono text-white text-sm font-black px-1.5 py-0.5 bg-black/50 rounded border border-amber-500/50">{{ $transaction->lost_letter_date ? $transaction->lost_letter_date->format('Y-m-d') : '-' }}</span> ).
                </p>
            </div>
        </div>
        @endif

        @php
            $hasSecondDriver = !empty($transaction->second_driver_name);
            $chassisLen = strlen(trim((string)($transaction->chassis_number ?? '')));
            $hasMissingEnglishName = empty(trim((string)($transaction->visitor_name_eng ?? '')));
            $hasMissingSecondEng = $hasSecondDriver && empty(trim((string)($transaction->second_driver_name_eng ?? '')));
            $hasInvalidChassis = $chassisLen > 0 && $chassisLen !== 17;
        @endphp

        <!-- دابەشکردنی خوارەوە: وردبینی ڕێکخراو بە چێکلیستی کارلێککار (لای ڕاست) و بڕیاری وردبینی و دارایی (لای چەپ) -->
        <div x-data="{
                checks: {
                    citizen: false,
                    plate: false,
                    vehicle: false,
                    chassis: false,
                    finance: false
                },
                get totalCount() {
                    return 5;
                },
                get doneCount() {
                    let c = 0;
                    if (this.checks.citizen) c++;
                    if (this.checks.plate) c++;
                    if (this.checks.vehicle) c++;
                    if (this.checks.chassis) c++;
                    if (this.checks.finance) c++;
                    return c;
                },
                get allChecked() {
                    return this.doneCount === this.totalCount;
                },
                checkAll() {
                    const target = !this.allChecked;
                    this.checks.citizen = target;
                    this.checks.plate = target;
                    this.checks.vehicle = target;
                    this.checks.chassis = target;
                    this.checks.finance = target;
                }
             }"
             class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
            
            <!-- لای ڕاست (8 لە 12): زانیارییە سەرەکییەکانی وردبینی بە فۆکسی بەهێز و نیشانەی پشکنین -->
            <div class="lg:col-span-8 bg-slate-50/90 border border-slate-200 rounded-2xl p-3.5 sm:p-4 space-y-3.5 shadow-lg">
                
                <!-- شریتی پێشکەوتنی وردبینی (Audit Progress Bar) -->
                <div class="bg-white border border-purple-200 rounded-xl p-2.5 sm:p-3 flex flex-wrap items-center justify-between gap-2.5 shadow-sm">
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-lg flex items-center justify-center text-sm font-black transition"
                              :class="allChecked ? 'bg-emerald-100 text-emerald-700 border border-emerald-400' : 'bg-purple-100 text-purple-700 border border-purple-300'">
                            <i class="fa-solid" :class="allChecked ? 'fa-check-double' : 'fa-list-check'"></i>
                        </span>
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-black text-slate-900">پشکنینی زانیارییە سەرەکییەکان:</span>
                                <span class="text-xs font-mono font-black px-2 py-0.5 rounded-full"
                                      :class="allChecked ? 'bg-emerald-100 text-emerald-800' : 'bg-purple-100 text-purple-800'"
                                      x-text="doneCount + ' / ' + totalCount"></span>
                            </div>
                            <div class="w-48 sm:w-64 h-1.5 bg-slate-200 rounded-full overflow-hidden mt-1.5">
                                <div class="h-full transition-all duration-300 rounded-full"
                                     :class="allChecked ? 'bg-emerald-500' : 'bg-purple-600'"
                                     :style="'width: ' + Math.round((doneCount / totalCount) * 100) + '%'"></div>
                            </div>
                        </div>
                    </div>

                    <button type="button" @click="checkAll()"
                            class="px-3 py-1.5 rounded-lg text-xs font-black border transition flex items-center gap-1.5"
                            :class="allChecked ? 'bg-emerald-600 text-white border-emerald-600 hover:bg-emerald-500' : 'bg-purple-50 text-purple-700 border-purple-300 hover:bg-purple-100'">
                        <i class="fa-solid" :class="allChecked ? 'fa-rotate-left' : 'fa-check-double'"></i>
                        <span x-text="allChecked ? 'لابردنی هەموو نیشانەکان' : 'هەمووی وردبینی کرا ✓'"></span>
                    </button>
                </div>

                <!-- ڕیزی ١: ناوی هاوڵاتی (کوردی + ئینگلیزی لە ژێری) و شۆفێری دووەم لە هەمان بەش -->
                <div>
                    <div @click="checks.citizen = !checks.citizen"
                         class="cursor-pointer rounded-xl border-2 p-3.5 sm:p-4 transition shadow-sm select-none"
                         :class="checks.citizen ? 'bg-emerald-50/70 border-emerald-500 ring-1 ring-emerald-500/20' : '{{ ($hasMissingEnglishName || $hasMissingSecondEng) ? 'bg-amber-50/70 border-amber-400 hover:border-amber-500' : 'bg-white border-slate-200 hover:border-purple-400' }}'">
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="text-xs font-black text-slate-600 flex items-center gap-1.5">
                                <i class="fa-solid fa-user text-emerald-600"></i>
                                <span>ناوی هاوڵاتی / شۆفێر</span>
                            </span>
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-black border transition"
                                  :class="checks.citizen ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-slate-100 text-slate-600 border-slate-300'">
                                <i class="fa-solid" :class="checks.citizen ? 'fa-check' : 'fa-circle-dot'"></i>
                                <span x-text="checks.citizen ? 'وردبینی کرا' : 'کلیک بکە بۆ دڵنیابوون'"></span>
                            </span>
                        </div>
                        <div class="space-y-1 text-right">
                            <div class="text-base sm:text-xl font-black text-slate-900 leading-snug">
                                {{ $transaction->visitor_name }}
                            </div>
                            @if($transaction->visitor_name_eng)
                                <div class="text-sm sm:text-lg font-mono font-black text-sky-700 uppercase tracking-wide text-right" dir="ltr">
                                    {{ $transaction->visitor_name_eng }}
                                </div>
                            @else
                                <div class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-rose-100 text-rose-700 border border-rose-300 text-[11px] font-bold">
                                    <i class="fa-solid fa-triangle-exclamation"></i>
                                    <span>ناوی ئینگلیزی تۆمارنەکراوە!</span>
                                </div>
                            @endif
                        </div>

                        @if($hasSecondDriver)
                        <div class="mt-3 pt-3 border-t border-slate-200 space-y-1 text-right">
                            <span class="text-[11px] font-black text-indigo-700 flex items-center gap-1.5">
                                <i class="fa-solid fa-id-card"></i>
                                <span>شۆفێری دووەم:</span>
                            </span>
                            <div class="text-base sm:text-lg font-black text-slate-900 leading-snug">
                                {{ $transaction->second_driver_name }}
                            </div>
                            @if($transaction->second_driver_name_eng)
                                <div class="text-sm sm:text-base font-mono font-black text-sky-700 uppercase tracking-wide text-right" dir="ltr">
                                    {{ $transaction->second_driver_name_eng }}
                                </div>
                            @else
                                <div class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-amber-100 text-amber-800 border border-amber-300 text-[11px] font-bold">
                                    <i class="fa-solid fa-triangle-exclamation"></i>
                                    <span>ناوی ئینگلیزی شۆفێری دووەم تۆمارنەکراوە</span>
                                </div>
                            @endif
                        </div>
                        @endif
                    </div>
                </div>

                <!-- ڕیزی ٢: ژمارەی شاصی + تابلۆ و جۆری تابلۆ + مارکە و مۆدێل -->
                <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                    <!-- ژمارەی شاصی (VIN) -->
                    <div @click="checks.chassis = !checks.chassis"
                         class="md:col-span-5 cursor-pointer rounded-xl border-2 p-3 transition shadow-sm select-none"
                         :class="checks.chassis ? 'bg-emerald-50/70 border-emerald-500 ring-1 ring-emerald-500/20' : '{{ $hasInvalidChassis ? 'bg-rose-50/80 border-rose-400 hover:border-rose-500' : 'bg-gradient-to-br from-sky-50 to-white border-sky-400/70 hover:border-purple-400' }}'">
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <span class="text-[11px] font-black text-sky-700 flex items-center gap-1.5">
                                <i class="fa-solid fa-fingerprint"></i>
                                <span>ژمارەی شاصی (VIN)</span>
                            </span>
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-black border transition"
                                  :class="checks.chassis ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-slate-600 border-slate-300'">
                                <i class="fa-solid" :class="checks.chassis ? 'fa-check' : 'fa-circle-dot'"></i>
                                <span x-text="checks.chassis ? 'وردبینی کرا' : 'دڵنیابوون'"></span>
                            </span>
                        </div>
                        <div class="flex items-center justify-between gap-2 mt-1">
                            <span class="font-mono text-base sm:text-lg font-black text-amber-800 uppercase tracking-wider select-all break-all" dir="ltr">
                                {{ $transaction->chassis_number ?: '-' }}
                            </span>
                            <button type="button" @click.stop="navigator.clipboard.writeText('{{ $transaction->chassis_number }}'); alert('ژمارەی شاسی کۆپی کرا');" class="px-2 py-1 bg-sky-100 hover:bg-sky-200 text-sky-800 border border-sky-300 rounded-lg text-[10px] font-bold transition shrink-0" title="کۆپیکردنی شاسی">
                                <i class="fa-regular fa-copy"></i>
                            </button>
                        </div>
                        @if($hasInvalidChassis)
                            <div class="mt-1.5 text-[10px] font-bold text-rose-700 flex items-center gap-1">
                                <i class="fa-solid fa-triangle-exclamation"></i>
                                <span>ژمارەی شاصی {{ $chassisLen }} پیتە (ستاندارد ١٧ پیتە)</span>
                            </div>
                        @endif
                    </div>

                    <!-- ژمارەی تابلۆ و جۆری تابلۆ -->
                    <div @click="checks.plate = !checks.plate"
                         class="md:col-span-3 cursor-pointer rounded-xl border-2 p-3 transition shadow-sm select-none"
                         :class="checks.plate ? 'bg-emerald-50/70 border-emerald-500 ring-1 ring-emerald-500/20' : 'bg-white border-slate-200 hover:border-purple-400'">
                        <div class="flex items-center justify-between gap-1 mb-1.5">
                            <span class="text-[11px] font-black text-slate-600">تابلۆ و جۆر</span>
                            <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded-full text-[10px] font-black border transition"
                                  :class="checks.plate ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-slate-100 text-slate-600 border-slate-300'">
                                <i class="fa-solid" :class="checks.plate ? 'fa-check' : 'fa-circle-dot'"></i>
                            </span>
                        </div>
                        <div class="bg-slate-50 px-2.5 py-1.5 rounded-lg border border-slate-300 text-center font-mono font-black text-slate-900 text-base sm:text-lg tracking-wider" dir="ltr">
                            {{ $transaction->plate_number }}
                        </div>
                        <div class="mt-2 flex items-center justify-center text-xs">
                            <span class="px-3 py-0.5 rounded-lg bg-indigo-50 text-indigo-800 border border-indigo-200 font-black">
                                {{ $transaction->plateType->clean_kurdish_name ?? $transaction->plateType->name_kurdish ?? 'تایبەت' }}
                            </span>
                        </div>
                    </div>

                    <!-- مارکە و جۆر و مۆدێل -->
                    <div @click="checks.vehicle = !checks.vehicle"
                         class="md:col-span-4 cursor-pointer rounded-xl border-2 p-3 transition shadow-sm select-none"
                         :class="checks.vehicle ? 'bg-emerald-50/70 border-emerald-500 ring-1 ring-emerald-500/20' : 'bg-white border-slate-200 hover:border-purple-400'">
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <span class="text-[11px] font-black text-slate-600 flex items-center gap-1">
                                <i class="fa-solid fa-car-side text-sky-600"></i>
                                <span>جۆر و مۆدێل و ڕەنگ</span>
                            </span>
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-black border transition"
                                  :class="checks.vehicle ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-slate-100 text-slate-600 border-slate-300'">
                                <i class="fa-solid" :class="checks.vehicle ? 'fa-check' : 'fa-circle-dot'"></i>
                                <span x-text="checks.vehicle ? 'وردبینی کرا' : 'دڵنیابوون'"></span>
                            </span>
                        </div>
                        <div class="text-sm sm:text-base font-black text-slate-900 leading-snug">
                            {{ $transaction->carMake->name_kurdish ?? '-' }}
                            @if($transaction->carMake && $transaction->carMake->name_english)
                                <span class="block text-sm sm:text-base font-mono font-black text-sky-700 uppercase mt-0.5 text-right" dir="ltr">{{ $transaction->carMake->name_english }}</span>
                            @endif
                        </div>
                        <div class="mt-1.5 flex flex-wrap items-center gap-1.5 text-[11px]">
                            <span class="px-2 py-0.5 rounded bg-slate-100 border border-slate-300 font-mono font-black text-slate-900">
                                {{ $transaction->model_year }}
                            </span>
                            <span class="px-2 py-0.5 rounded bg-slate-100 border border-slate-200 font-bold text-slate-700">
                                {{ $transaction->carColor->name_kurdish ?? '-' }}
                                @if($transaction->carColor && $transaction->carColor->name_english)
                                    ({{ $transaction->carColor->name_english }})
                                @endif
                            </span>
                            <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 font-mono font-bold">
                                {{ $transaction->piston_count }}P
                            </span>
                        </div>
                    </div>
                </div>

                <!-- ڕیزی ٣: زانیاری تەواوکاری (پاسپۆرت، مۆبایل، ناونیشان، ساڵانە، ماوەی دەفتەر) -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <!-- زانیاری پەیوەندی و پاسپۆرت -->
                    <div class="bg-white border border-slate-200 rounded-xl p-3 space-y-2 text-xs">
                        <div class="flex justify-between items-center py-1 border-b border-slate-100">
                            <span class="text-slate-600 font-medium">ژمارەی مۆبایل:</span>
                            @if($transaction->phone_number)
                                <a href="tel:{{ $transaction->phone_number }}" class="font-mono text-slate-900 font-black hover:underline" dir="ltr">{{ $transaction->phone_number }}</a>
                            @else
                                <span class="text-slate-500">تۆمارنەکراوە</span>
                            @endif
                        </div>
                        <div class="flex justify-between items-center py-1 border-b border-slate-100">
                            <span class="text-slate-600 font-medium">ناونیشان:</span>
                            <span class="text-slate-900 font-black truncate max-w-[240px]">{{ $transaction->address ?: 'تۆمارنەکراوە' }}</span>
                        </div>
                        <div class="flex justify-between items-center py-1">
                            <span class="text-slate-600 font-medium">پاسپۆرت / ناسنامە:</span>
                            <span class="font-mono text-slate-900 font-black">
                                {{ $transaction->passport_number ?: 'تۆمارنەکراوە' }}
                                @if($transaction->passport_issue_date)
                                    <span class="text-slate-600 font-bold mr-1 text-[11px]">({{ $transaction->passport_issue_date->format('Y-m-d') }})</span>
                                @endif
                            </span>
                        </div>
                    </div>

                    <!-- زانیاری ساڵانە و ماوەی دەفتەر -->
                    <div class="bg-white border border-slate-200 rounded-xl p-3 space-y-2 text-xs">
                        <div class="flex justify-between items-center py-1 border-b border-slate-100">
                            <span class="text-slate-600 font-medium">ژمارەی ساڵانە:</span>
                            <span class="font-mono text-slate-900 font-black">{{ $transaction->salana_number ?: 'نییە' }}</span>
                        </div>
                        <div class="flex justify-between items-start py-1">
                            <span class="text-slate-600 font-bold">ماوەی دەفتەر:</span>
                            <span class="text-slate-900 font-black text-left">
                                <span class="text-sm sm:text-base font-black text-indigo-800 block">{{ $transaction->isCancellationOrInspection() ? '-' : ($transaction->num_years ?? 1) . ' ساڵ' }}</span>
                                @if($transaction->start_date && $transaction->end_date)
                                    <span class="text-slate-900 font-mono text-xs sm:text-sm block font-black mt-0.5">{{ $transaction->start_date->format('Y-m-d') }} ➔ {{ $transaction->end_date->format('Y-m-d') }}</span>
                                    @php
                                        $todayDay = now()->startOfDay();
                                        $endDay = $transaction->end_date->startOfDay();
                                        $diffDays = (int)$todayDay->diffInDays($endDay, false);
                                    @endphp
                                    @if($diffDays < 0)
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 mt-1 rounded text-[10px] font-bold bg-rose-100 text-rose-800 border border-rose-500/30">
                                            <i class="fa-solid fa-triangle-exclamation"></i> بەسەرچووە (بە {{ abs($diffDays) }} ڕۆژ)
                                        </span>
                                    @elseif($diffDays === 0)
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 mt-1 rounded text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-500/30">
                                            <i class="fa-solid fa-clock"></i> ئەمڕۆ بەسەردەچێت (ڕۆژی کۆتایی)
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 mt-1 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-500/30">
                                            <i class="fa-solid fa-calendar-check"></i> ماوە: {{ $diffDays }} ڕۆژ
                                        </span>
                                    @endif
                                @endif
                            </span>
                        </div>
                    </div>
                </div>

                @if($transaction->has_guarantor || $transaction->guarantor_name)
                <!-- زانیاری کەسی کەفیل لە قۆناغی وردبینی -->
                <div class="bg-indigo-50/90 border-2 border-indigo-500/50 rounded-xl p-3 space-y-1.5 shadow-sm">
                    <div class="flex items-center justify-between flex-wrap gap-2 border-b border-indigo-500/30 pb-1.5">
                        <span class="text-xs font-black text-indigo-700 flex items-center gap-1.5">
                            <i class="fa-solid fa-user-shield text-indigo-600"></i>
                            <span>زانیاری کەسی کەفیل (دانیشتووی: {{ $transaction->citizen_country ?: '-' }})</span>
                        </span>
                        @if($guarantorPledge)
                            <span class="font-mono text-[11px] font-black bg-indigo-100 text-indigo-800 px-2 py-0.5 rounded border border-indigo-500/40">
                                بەڵێننامەی کەفیل: {{ $guarantorPledge->barcode }}
                            </span>
                        @endif
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-1.5 text-xs">
                        <div><span class="text-slate-600">ناوی کەفیل:</span> <strong class="text-slate-900 font-black">{{ $transaction->guarantor_name ?: '-' }}</strong></div>
                        <div><span class="text-slate-600">ناسنامە/پاسپۆرت:</span> <strong class="font-mono text-indigo-800">{{ $transaction->guarantor_passport_number ?: '-' }}</strong></div>
                        <div><span class="text-slate-600">مۆبایل:</span> <strong class="font-mono text-emerald-700" dir="ltr">{{ $transaction->guarantor_phone ?: '-' }}</strong></div>
                        <div><span class="text-slate-600">دەرچوون:</span> <strong class="font-mono text-slate-800">{{ $transaction->guarantor_passport_issue_date ? $transaction->guarantor_passport_issue_date->format('Y-m-d') : '-' }} ({{ $transaction->guarantor_passport_issue_place ?: '-' }})</strong></div>
                        <div class="sm:col-span-2"><span class="text-slate-600">ناونیشان:</span> <strong class="text-slate-800">{{ $transaction->guarantor_address ?: '-' }}</strong></div>
                    </div>
                </div>
                @endif
            </div>

            <!-- لای چەپ (4 لە 12): بەشی دارایی پرۆفیشناڵ و بڕیاری وردبینی -->
            <div class="lg:col-span-4 bg-white border-2 border-purple-500/50 rounded-2xl p-3.5 sm:p-4 space-y-3 shadow-xl sticky top-20">
                <div @click="checks.finance = !checks.finance"
                     class="border-b border-slate-200 pb-2.5 flex items-center justify-between cursor-pointer select-none">
                    <h4 class="text-xs sm:text-sm font-black text-purple-700 flex items-center gap-1.5">
                        <i class="fa-solid fa-clipboard-check"></i>
                        <span>بڕیاری وردبینی و دارایی</span>
                    </h4>
                    <span class="inline-flex items-center gap-1 text-[10px] font-black px-2.5 py-0.5 rounded-full border transition"
                          :class="checks.finance ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-purple-100 text-purple-800 border-purple-400'">
                        <i class="fa-solid" :class="checks.finance ? 'fa-check' : 'fa-circle-dot'"></i>
                        <span x-text="checks.finance ? 'دارایی وردبینی کرا' : 'دڵنیابوونی دارایی'"></span>
                    </span>
                </div>

                @if($transaction->is_booklet_lost || !empty($transaction->lost_letter_number))
                <div class="bg-amber-100 border-2 border-amber-500/60 rounded-xl p-2.5 text-xs font-bold text-amber-800 flex items-center gap-2">
                    <i class="fa-solid fa-triangle-exclamation text-amber-600 text-base shrink-0"></i>
                    <div class="leading-tight">
                        <span class="font-black text-amber-700 block">دەفتەری ئەم ئۆتۆمبێلە ونبووە:</span>
                        <span class="text-[11px] font-mono text-slate-800">نووسراوی ژمارە {{ $transaction->lost_letter_number ?? '-' }} لە {{ $transaction->lost_letter_date ? $transaction->lost_letter_date->format('Y-m-d') : '-' }}</span>
                    </div>
                </div>
                @endif

                <!-- خشتەی دارایی پۆختە و ڕێکخراو -->
                <div @click="checks.finance = !checks.finance"
                     class="cursor-pointer rounded-xl border-2 p-3 space-y-2.5 text-xs transition select-none"
                     :class="checks.finance ? 'bg-emerald-50/40 border-emerald-500' : 'bg-slate-50/70 border-slate-200 hover:border-purple-400'">
                    <div class="flex items-center justify-between border-b border-slate-200 pb-1.5">
                        <span class="font-black text-purple-700 flex items-center gap-1.5">
                            <i class="fa-solid fa-coins text-amber-600"></i>
                            <span>وردەکاری تێچووەکان:</span>
                        </span>
                        <span class="text-[10px] text-slate-700 font-black px-2 py-0.5 bg-white rounded border border-slate-200">{{ $typeName }}</span>
                    </div>

                    <!-- ١. مامەڵەی سەرەکی -->
                    <div class="bg-white rounded-lg border border-slate-200 overflow-hidden">
                        <div class="bg-sky-50 px-2.5 py-1.5 border-b border-sky-200 flex items-center justify-between">
                            <span class="text-[11px] font-black text-sky-800">١. مامەڵەی سەرەکی</span>
                            <span class="font-mono text-xs font-black text-sky-900">{{ number_format($transaction->total_pay) }} د.ع</span>
                        </div>
                        <div class="divide-y divide-slate-100 px-2.5 py-1 text-[11px]">
                            <div class="flex justify-between items-center py-1">
                                <span class="text-slate-600">ڕەسمی ساڵانە ({{ $transaction->num_years ?? 1 }} ساڵ)</span>
                                <span class="font-mono font-bold text-slate-900">{{ number_format($transaction->pay_amount_years ?? 0) }}</span>
                            </div>
                            <div class="flex justify-between items-center py-1">
                                <span class="text-slate-600">اجور کەشف ({{ $transaction->is_bus ? 'پاس' : 'ئۆتۆمبێل' }})</span>
                                <span class="font-mono font-bold text-teal-700">{{ number_format($transaction->pay_inspection ?? 0) }}</span>
                            </div>
                            <div class="flex justify-between items-center py-1">
                                <span class="text-slate-600">پوولی گومرگ</span>
                                <span class="font-mono font-bold text-indigo-700">{{ number_format($transaction->pay_stamp ?? 0) }}</span>
                            </div>
                            <div class="flex justify-between items-center py-1">
                                <span class="text-slate-600">فۆڕمی گومرگ</span>
                                <span class="font-mono font-bold text-violet-700">{{ number_format($transaction->pay_form ?? 0) }}</span>
                            </div>
                            @if(($transaction->pay_fine ?? 0) > 0)
                            <div class="flex justify-between items-center py-1">
                                <span class="text-rose-600 font-bold">سزا (غەرامە)</span>
                                <span class="font-mono font-bold text-rose-600">{{ number_format($transaction->pay_fine) }}</span>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- ٢. بەڵێننامەی دەفتەر -->
                    @if($linkedPledge)
                    <div class="bg-white rounded-lg border border-amber-300 overflow-hidden">
                        <div class="bg-amber-50 px-2.5 py-1.5 border-b border-amber-200 flex items-center justify-between">
                            <span class="text-[11px] font-black text-amber-800">٢. بەڵێننامە ({{ $linkedPledge->barcode }})</span>
                            <span class="font-mono text-xs font-black text-amber-900">{{ number_format($linkedPledge->total_pay) }} د.ع</span>
                        </div>
                        <div class="divide-y divide-slate-100 px-2.5 py-1 text-[11px]">
                            <div class="flex justify-between items-center py-1">
                                <span class="text-slate-600">تەسدیق / پوول / فۆڕم</span>
                                <span class="font-mono font-bold text-amber-900">
                                    {{ number_format($linkedPledge->pay_amount_years ?? 0) }} + {{ number_format($linkedPledge->pay_stamp ?? 0) }} + {{ number_format($linkedPledge->pay_form ?? 0) }}
                                </span>
                            </div>
                            @if(($linkedPledge->pay_fine ?? 0) > 0)
                            <div class="flex justify-between items-center py-1">
                                <span class="text-rose-600 font-bold">سزا</span>
                                <span class="font-mono font-bold text-rose-600">{{ number_format($linkedPledge->pay_fine) }}</span>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif

                    <!-- ٣. بەڵێننامەی کەفیل -->
                    @if($guarantorPledge)
                    <div class="bg-white rounded-lg border border-indigo-300 overflow-hidden">
                        <div class="bg-indigo-50 px-2.5 py-1.5 border-b border-indigo-200 flex items-center justify-between">
                            <span class="text-[11px] font-black text-indigo-800">٣. کەفالەت ({{ $guarantorPledge->barcode }})</span>
                            <span class="font-mono text-xs font-black text-indigo-900">{{ number_format($guarantorPledge->total_pay) }} د.ع</span>
                        </div>
                        <div class="px-2.5 py-1.5 text-[11px] flex justify-between items-center">
                            <span class="text-slate-600">تەسدیق / پوول / فۆڕم</span>
                            <span class="font-mono font-bold text-indigo-900">
                                {{ number_format($guarantorPledge->pay_amount_years ?? 0) }} + {{ number_format($guarantorPledge->pay_stamp ?? 0) }} + {{ number_format($guarantorPledge->pay_form ?? 0) }}
                            </span>
                        </div>
                    </div>
                    @endif

                    <!-- کۆی گشتی -->
                    <div class="flex justify-between items-center bg-emerald-100/80 px-3 py-2.5 rounded-xl border border-emerald-400">
                        <span class="text-emerald-900 font-black text-xs">کۆی گشتی هەموو پارەکان:</span>
                        <span class="font-mono font-black text-emerald-700 text-base">{{ number_format($totalCombinedPay) }} د.ع</span>
                    </div>
                </div>

                <!-- فۆرمی فەرمی پەسەندکردنی وردبینی -->
                @if(auth()->user()->isAdmin() || auth()->user()->hasPermission('transactions.audit'))
                <form action="{{ route('transactions.audit', $transaction->id) }}" method="POST" class="space-y-2.5">
                    @csrf
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="text-[11px] font-bold text-slate-700">
                                دووپاتکردنەوەی بڕی پارە (دینار):
                            </label>
                            <button type="button" @click="confirmAuditAmount = expectedAuditAmount; checks.finance = true;" class="text-[10px] text-purple-600 hover:text-purple-700 font-bold hover:underline">
                                خۆکار پڕی بکەوە ({{ number_format($auditCombinedPay) }})
                            </button>
                        </div>
                        <input type="text" 
                               name="confirm_total_pay" 
                               x-model="confirmAuditAmount" 
                               placeholder="{{ number_format($auditCombinedPay) }}" 
                               required 
                               autocomplete="off"
                               class="w-full bg-slate-50 border border-slate-300 focus:border-purple-500 rounded-xl px-3 py-2 text-sm font-bold text-slate-900 text-center tracking-wider focus:outline-none focus:ring-2 focus:ring-purple-500/20" />
                        
                        <template x-if="confirmAuditAmount.length > 0 && confirmAuditAmount.replace(/\D/g, '') !== expectedAuditAmount">
                            <p class="text-[10px] text-rose-600 font-bold mt-1 flex items-center gap-1">
                                <i class="fa-solid fa-circle-exclamation"></i>
                                بڕی پارەکە یەکسان نییە ({{ number_format($transaction->total_pay) }} دینار)
                            </p>
                        </template>
                    </div>

                    <template x-if="!allChecked">
                        <div class="p-2 rounded-lg bg-amber-50 border border-amber-300 text-amber-800 text-[11px] font-bold flex items-center justify-between gap-2">
                            <span>تکایە هەموو خانە سەرەکییەکان وردبینی بکە (<span x-text="doneCount"></span>/<span x-text="totalCount"></span>)</span>
                            <button type="button" @click="checkAll()" class="underline font-black text-purple-700 shrink-0">هەمووی ✓</button>
                        </div>
                    </template>

                    <button type="submit" 
                            :disabled="!allChecked || (confirmAuditAmount.length > 0 && confirmAuditAmount.replace(/\D/g, '') !== expectedAuditAmount)"
                            class="w-full py-2.5 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-500 hover:to-indigo-500 text-white font-black text-xs sm:text-sm rounded-xl shadow-lg shadow-purple-600/30 transition flex items-center justify-center gap-2 active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed">
                        <i class="fa-solid fa-clipboard-check text-base"></i>
                        <span>پەسەندکردنی فەرمی وردبینی</span>
                    </button>
                </form>

                <!-- دوگمەی گەڕاندنەوە بۆ تەخمین لە کاتی بوونی هەڵە -->
                <button type="button" @click="returnStage = 'audit'; showReturnModal = true" class="w-full py-2 bg-rose-50 hover:bg-rose-100 border border-rose-600/50 text-rose-700 font-bold text-xs rounded-xl transition flex items-center justify-center gap-1.5">
                    <i class="fa-solid fa-rotate-left"></i>
                    <span>گەڕاندنەوە بۆ تەخمین (هەڵەی زانیاری)</span>
                </button>
                @endif

                <!-- چاپی نووسراوە ئیدارییەکان لە قۆناغی وردبینی (ناچالاکە تا وردبینی پەسەند دەکرێت) -->
                @if($transaction->isCancellation() || $transaction->isBookletIssue() || $transaction->isInspection() || (int)$transaction->transaction_type_id === 6)
                <div class="pt-2 border-t border-slate-200 space-y-1.5">
                    <span class="text-[10px] text-amber-700/90 font-bold flex items-center gap-1">
                        <i class="fa-solid fa-lock text-[9px]"></i>
                        <span>نووسراوە ئیدارییەکان (دوای پەسەندکردنی وردبینی چالاک دەبێت):</span>
                    </span>
                    @if($transaction->isCancellation())
                        <button type="button" disabled class="w-full py-1.5 px-2.5 bg-white/50 text-slate-500 border border-slate-300 rounded-lg text-[11px] font-bold flex items-center justify-center gap-1.5 opacity-55 cursor-not-allowed" title="پێویستە سەرەتا وردبینی پەسەند بکرێت">
                            <i class="fa-solid fa-lock text-[10px]"></i> چاپی نووسراوی پووچەڵکردنەوە
                        </button>
                    @elseif($transaction->isBookletIssue())
                        <button type="button" disabled class="w-full py-1.5 px-2.5 bg-white/50 text-slate-500 border border-slate-300 rounded-lg text-[11px] font-bold flex items-center justify-center gap-1.5 opacity-55 cursor-not-allowed" title="پێویستە سەرەتا وردبینی پەسەند بکرێت">
                            <i class="fa-solid fa-lock text-[10px]"></i> چاپی نووسراوی دانانی ڕەفتارنەکردن
                        </button>
                        <button type="button" disabled class="w-full py-1.5 px-2.5 bg-white/50 text-slate-500 border border-slate-300 rounded-lg text-[11px] font-bold flex items-center justify-center gap-1.5 opacity-55 cursor-not-allowed" title="پێویستە سەرەتا وردبینی پەسەند بکرێت">
                            <i class="fa-solid fa-lock text-[10px]"></i> چاپی بەڵێننامەی هاووڵاتی
                        </button>
                        @if($guarantorPledge)
                            <button type="button" disabled class="w-full py-1.5 px-2.5 bg-white/50 text-slate-500 border border-slate-300 rounded-lg text-[11px] font-bold flex items-center justify-center gap-1.5 opacity-55 cursor-not-allowed" title="پێویستە سەرەتا وردبینی پەسەند بکرێت">
                                <i class="fa-solid fa-lock text-[10px]"></i> چاپی بەڵێننامەی کەفیل
                            </button>
                        @endif
                    @elseif((int)$transaction->transaction_type_id === 6)
                        <button type="button" disabled class="w-full py-1.5 px-2.5 bg-white/50 text-slate-500 border border-slate-300 rounded-lg text-[11px] font-bold flex items-center justify-center gap-1.5 opacity-55 cursor-not-allowed" title="پێویستە سەرەتا وردبینی پەسەند بکرێت">
                            <i class="fa-solid fa-lock text-[10px]"></i> چاپی بەڵێننامەی یاسایی
                        </button>
                    @elseif($transaction->isInspection())
                        <button type="button" disabled class="w-full py-1.5 px-2.5 bg-white/50 text-slate-500 border border-slate-300 rounded-lg text-[11px] font-bold flex items-center justify-center gap-1.5 opacity-55 cursor-not-allowed" title="پێویستە سەرەتا وردبینی پەسەند بکرێت">
                            <i class="fa-solid fa-lock text-[10px]"></i> چاپی نووسراوی پشکنین
                        </button>
                    @endif
                </div>
                @endif

            </div>

        </div>

    </div>
    @endif

    <!-- ========================================================================= -->
    <!-- ١. بەشی چاپکردنی فەرمی و پسوولەکان (ڕاستەوخۆ لە سەرەوە بێ پێویستی بە سکرۆڵ) -->
    <!-- ========================================================================= -->
    @if(!$transaction->is_cancelled && $transaction->is_audited)
        @php
            $canSeeOfficialPrints = auth()->user()->isAdmin()
                || (auth()->user()->role !== 'cashier' && (
                    in_array(auth()->user()->role, ['auditor', 'archiver', 'legal'])
                    || auth()->user()->hasPermission('prints.restriction')
                    || auth()->user()->hasPermission('prints.pledge')
                    || auth()->user()->hasPermission('prints.cancellation')
                    || auth()->user()->hasPermission('prints.inspection_letter')
                ));
            $hasOfficialPrints = $canSeeOfficialPrints && $transaction->is_audited && ($transaction->isCancellation() || $transaction->isBookletIssue() || $transaction->isInspection() || (int)$transaction->transaction_type_id === 6);
            $hasReceiptPrints = ($transaction->is_paid || ($hasCompanion && $bookletTx->is_paid))
                && (auth()->user()->isAdmin() || auth()->user()->role === 'cashier' || auth()->user()->role === 'archiver' || auth()->user()->hasPermission('prints.receipt'))
                && (!$transaction->is_submitted || auth()->user()->isAdmin() || auth()->user()->role === 'archiver' || auth()->user()->hasPermission('prints.receipt'))
                && (auth()->user()->isAdmin() || auth()->user()->role === 'cashier' || auth()->user()->hasPermission('prints.receipt'));
            $hasInspectionArchivePrint = $transaction->is_submitted && (auth()->user()->isAdmin() || auth()->user()->role === 'archiver' || auth()->user()->hasPermission('prints.inspection_letter'));
            $hasBookletPrint = $requiresBooklet && !in_array($typeId, [5, 6, 8]) && $transaction->is_audited && $transaction->is_booklet_completed && !empty($transaction->booklet_number)
                && (!$transaction->is_submitted || auth()->user()->isAdmin() || auth()->user()->role === 'archiver' || auth()->user()->hasPermission('prints.booklet'))
                && (auth()->user()->isAdmin() || auth()->user()->role === 'booklet' || auth()->user()->hasPermission('prints.booklet'));
        @endphp

        @if($requiresBooklet && $transaction->is_booklet_completed && !$transaction->is_paid)
            <div class="p-3.5 rounded-2xl bg-amber-50 border-2 border-amber-500/70 text-amber-900 shadow-md flex items-center gap-3">
                <span class="w-9 h-9 rounded-xl bg-amber-500 text-white flex items-center justify-center text-base shrink-0">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </span>
                <div class="text-xs sm:text-sm font-black leading-snug">
                    <span>دەفتەر ئامادەیە / چاپکراوە — هێشتا پارە نەدراوە!</span>
                    <span class="block text-xs font-bold text-amber-800 mt-0.5">تکایە ڕادەستی هاوڵاتی مەکە هەتا وەسڵی ٣٧/أ دەبڕدرێت و پارەدانی تەواو دەبێت.</span>
                </div>
            </div>
        @elseif($requiresBooklet && $transaction->is_booklet_completed && $transaction->is_paid && !$transaction->is_submitted)
            <div class="p-3 rounded-2xl bg-emerald-50 border-2 border-emerald-500/60 text-emerald-900 shadow-sm flex items-center gap-2.5 text-xs sm:text-sm font-black">
                <span class="w-7 h-7 rounded-lg bg-emerald-600 text-white flex items-center justify-center text-xs shrink-0">
                    <i class="fa-solid fa-check-double"></i>
                </span>
                <span>پارەدراوە و دەفتەر ئامادەیە — دەتوانرێت ڕادەستی هاوڵاتی بکرێت و ئەرشیف بکرێت.</span>
            </div>
        @endif

        @if($hasOfficialPrints || $hasReceiptPrints || $hasInspectionArchivePrint || $hasBookletPrint)
            <div class="p-3.5 rounded-2xl bg-white border-2 border-sky-500/45 shadow-lg space-y-2.5">
                <div class="flex flex-wrap items-center justify-between gap-2.5">
                    <div class="flex items-center gap-2 text-xs sm:text-sm font-black text-sky-800 shrink-0">
                        <span class="w-8 h-8 rounded-xl bg-sky-100 border border-sky-500/35 flex items-center justify-center text-sky-700">
                            <i class="fa-solid fa-print"></i>
                        </span>
                        <span>چاپە فەرمی و پسوولەکان:</span>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        @if($hasOfficialPrints)
                            @if($transaction->isCancellation())
                                <a href="{{ route('transactions.print_cancellation', $transaction->id) }}" target="_blank" class="px-3.5 py-2 bg-rose-600 hover:bg-rose-500 text-white text-xs font-black rounded-xl shadow-sm transition flex items-center gap-1.5">
                                    <i class="fa-solid fa-print"></i>
                                    <span>چاپی نووسراوی پووچەڵکردنەوە</span>
                                </a>
                            @elseif($transaction->isBookletIssue())
                                <a href="{{ route('transactions.print_restriction', $transaction->id) }}" target="_blank" class="px-3.5 py-2 bg-amber-600 hover:bg-amber-500 text-white text-xs font-black rounded-xl shadow-sm transition flex items-center gap-1.5">
                                    <i class="fa-solid fa-print"></i>
                                    <span>چاپی نووسراوی دانانی ڕەفتارنەکردن</span>
                                </a>
                                <a href="{{ route('transactions.print_pledge', $linkedPledge ? $linkedPledge->id : $transaction->id) }}" target="_blank" class="px-3.5 py-2 bg-sky-600 hover:bg-sky-500 text-white text-xs font-black rounded-xl shadow-sm transition flex items-center gap-1.5">
                                    <i class="fa-solid fa-file-contract"></i>
                                    <span>چاپی بەڵێننامەی هاووڵاتی</span>
                                </a>
                                @if($guarantorPledge)
                                    <a href="{{ route('transactions.print_pledge', $guarantorPledge->id) }}" target="_blank" class="px-3.5 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-black rounded-xl shadow-sm transition flex items-center gap-1.5">
                                        <i class="fa-solid fa-user-shield"></i>
                                        <span>چاپی بەڵێننامەی کەفیل</span>
                                    </a>
                                @endif
                            @elseif((int)$transaction->transaction_type_id === 6)
                                <a href="{{ route('transactions.print_pledge', $transaction->id) }}" target="_blank" class="px-3.5 py-2 bg-amber-600 hover:bg-amber-500 text-white text-xs font-black rounded-xl shadow-sm transition flex items-center gap-1.5">
                                    <i class="fa-solid fa-file-contract"></i>
                                    <span>چاپی بەڵێننامەی یاسایی</span>
                                </a>
                                @if($guarantorPledge)
                                    <a href="{{ route('transactions.print_pledge', $guarantorPledge->id) }}" target="_blank" class="px-3.5 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-black rounded-xl shadow-sm transition flex items-center gap-1.5">
                                        <i class="fa-solid fa-user-shield"></i>
                                        <span>چاپی بەڵێننامەی کەفیل</span>
                                    </a>
                                @endif
                            @elseif($transaction->isInspection())
                                <a href="{{ route('transactions.print_inspection_letter', $transaction->id) }}" target="_blank" class="px-3.5 py-2 bg-sky-600 hover:bg-sky-500 text-white text-xs font-black rounded-xl shadow-sm transition flex items-center gap-1.5">
                                    <i class="fa-solid fa-print"></i>
                                    <span>چاپی نووسراوی پشکنین</span>
                                </a>
                            @endif
                        @endif

                        @if($hasReceiptPrints)
                            @if($hasCompanion && $bookletTx->is_paid && $pledgeTx->is_paid)
                                <a href="{{ route('transactions.print_payment_receipt', [$bookletTx->id, 'mode' => 'both']) }}" target="_blank" class="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-black rounded-xl shadow-sm transition flex items-center gap-1.5" title="چاپی هەردوو پسوولەی ۳۷/أ پێکەوە">
                                    <i class="fa-solid fa-receipt"></i>
                                    <span>چاپی هەردوو ۳۷/أ (پێکەوە)</span>
                                </a>
                                <a href="{{ route('transactions.print_payment_receipt', [$bookletTx->id, 'mode' => 'main']) }}" target="_blank" class="px-3 py-2 bg-slate-50 hover:bg-sky-600 text-sky-800 hover:text-white text-xs font-bold rounded-xl border border-sky-500/35 transition flex items-center gap-1.5" title="تەنها وەسڵی دەرهێنان">
                                    <i class="fa-solid fa-book-open text-[11px]"></i>
                                    <span>وەسڵی دەرهێنان</span>
                                </a>
                                <a href="{{ route('transactions.print_payment_receipt', [$bookletTx->id, 'mode' => 'pledge']) }}" target="_blank" class="px-3 py-2 bg-slate-50 hover:bg-amber-600 text-amber-800 hover:text-white text-xs font-bold rounded-xl border border-amber-500/35 transition flex items-center gap-1.5" title="تەنها وەسڵی بەڵێننامە">
                                    <i class="fa-solid fa-file-contract text-[11px]"></i>
                                    <span>وەسڵی بەڵێننامە</span>
                                </a>
                            @else
                                <a href="{{ route('transactions.print_payment_receipt', $transaction->id) }}" target="_blank" class="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-black rounded-xl shadow-sm transition flex items-center gap-1.5">
                                    <i class="fa-solid fa-receipt"></i>
                                    <span>چاپی پسوولەی ۳۷/أ</span>
                                </a>
                            @endif
                        @endif

                        @if($hasBookletPrint)
                            <a href="{{ route('transactions.print_booklet', $transaction->id) }}" target="_blank" class="px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white text-sm sm:text-base font-black rounded-2xl shadow-lg shadow-indigo-600/30 hover:scale-[1.02] active:scale-95 transition flex items-center gap-2.5">
                                <i class="fa-solid fa-passport text-lg"></i>
                                <span>چاپی دەفتەر ({{ $transaction->booklet_number }})</span>
                            </a>
                        @endif

                        @if($hasInspectionArchivePrint && !$transaction->isInspection())
                            <a href="{{ route('transactions.print_inspection_letter', $transaction->id) }}" target="_blank" class="px-3.5 py-2 bg-sky-600 hover:bg-sky-500 text-white text-xs font-black rounded-xl shadow-sm transition flex items-center gap-1.5" title="چاپی نووسراوی پشکنین">
                                <i class="fa-solid fa-file-circle-check"></i>
                                <span>چاپی نووسراوی پشکنین</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @endif
    @endif

    <!-- ========================================================================= -->
    <!-- DEDICATED POST-AUDIT WORKSPACE (قۆناغی پارەدان / دەفتەر / ئەرشیف)        -->
    <!-- ========================================================================= -->
    @if($transaction->is_audited)
    @php
        $postAuditStageLabel = !$transaction->is_paid
            ? 'قۆناغی ٤: وەسڵ و پارەدان'
            : ($transaction->requiresBooklet() && !$transaction->is_booklet_completed
                ? 'قۆناغی ٥: تۆمارکردنی دەفتەر'
                : (!$transaction->is_submitted ? 'قۆناغی کۆتایی: سەبمیت و ئەرشیف' : 'تەواوکراو و ئەرشیفکراو'));
    @endphp
    <div class="bg-gradient-to-b from-white via-white to-emerald-50 border-2 border-emerald-500/80 rounded-2xl p-3.5 sm:p-5 shadow-2xl space-y-3.5 relative ring-4 ring-emerald-500/15">
        
        <!-- یەکخستنی جۆری مامەڵە، ناوی هاووڵاتی و کۆی گشتی پارە لە یەک ڕیزی ڕێکدا -->
        <div class="p-3 sm:p-3.5 rounded-xl border-2 {{ $typeTheme['border'] ?? 'border-emerald-500/80 shadow-emerald-500/20' }} bg-slate-50/95 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-3 shadow-lg">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-11 h-11 rounded-xl flex items-center justify-center text-xl {{ $typeTheme['iconBg'] ?? 'bg-emerald-100 text-emerald-700' }} shrink-0">
                    <i class="{{ $typeTheme['icon'] ?? 'fa-solid fa-folder-open' }}"></i>
                </div>
                <div class="min-w-0 space-y-0.5">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="text-[11px] text-slate-600 font-bold">جۆری مامەڵە:</span>
                        <span class="text-base sm:text-lg font-black text-slate-900 tracking-wide">{{ $typeName }}</span>
                        <span class="text-[11px] font-black px-2.5 py-0.5 rounded-lg bg-emerald-100 text-emerald-800 border border-emerald-500/40">
                            {{ $postAuditStageLabel }}
                        </span>
                    </div>
                    <h3 class="text-sm font-black text-slate-800 truncate">
                        {{ $transaction->visitor_name }} 
                        <span class="text-xs font-semibold text-slate-600">({{ $transaction->plate_number }} - {{ $transaction->plateType->clean_kurdish_name ?? $transaction->plateType->name_kurdish ?? 'تایبەت' }})</span>
                    </h3>
                </div>
            </div>
            <div class="flex items-center flex-wrap gap-2.5 w-full lg:w-auto justify-between lg:justify-end border-t lg:border-t-0 border-slate-200 pt-2 lg:pt-0 shrink-0">
                <div class="text-right bg-emerald-50 border border-emerald-500/40 px-3.5 py-1.5 rounded-xl">
                    <span class="text-[10px] text-emerald-700 block font-bold">کۆی گشتی هەموو پارەکان:</span>
                    <span class="text-base sm:text-lg font-black font-mono text-emerald-600">
                        {{ number_format($totalCombinedPay) }} <span class="text-xs font-sans text-emerald-700 font-normal">دینار</span>
                    </span>
                </div>
            </div>
        </div>

        <!-- دابەشکردنی خوارەوە: زانیارییەکان لە لای ڕاست و وردەکاری پارەدان لە لای چەپ -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-3.5 items-start">
            
            <!-- لای ڕاست (8 لە 12): زانیارییەکانی ئۆتۆمبێل و هاووڵاتی -->
            <div class="lg:col-span-8 bg-slate-50/80 border border-slate-200 rounded-xl p-3 sm:p-3.5 space-y-3 shadow-xl">
                
                <!-- هێڵی ژمارەی شاسی و تابلۆ -->
                <div class="bg-gradient-to-r from-sky-50 via-white to-indigo-50 border-2 border-sky-500/60 p-2.5 sm:p-3 rounded-xl flex items-center justify-between flex-wrap gap-2 shadow-inner">
                    <div class="flex items-center gap-2">
                        <span class="w-7 h-7 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center text-xs font-bold shrink-0">
                            <i class="fa-solid fa-fingerprint"></i>
                        </span>
                        <div>
                            <span class="text-[10px] text-sky-600 font-bold block uppercase tracking-wider">ژمارەی شاسی (CHASSIS VIN)</span>
                            <span class="font-mono text-sm sm:text-base font-black text-amber-700 uppercase tracking-widest select-all">{{ $transaction->chassis_number }}</span>
                        </div>
                        <button type="button" onclick="navigator.clipboard.writeText('{{ $transaction->chassis_number }}'); alert('ژمارەی شاسی کۆپی کرا');" class="mr-1 px-2 py-0.5 bg-sky-600/30 hover:bg-sky-600/50 text-sky-800 border border-sky-500/40 rounded text-[11px] font-bold transition flex items-center gap-1" title="کۆپیکردنی شاسی">
                            <i class="fa-regular fa-copy"></i>
                            <span>کۆپیکردن</span>
                        </button>
                    </div>

                    <div class="flex items-center gap-2 text-xs">
                        <div class="bg-white px-2.5 py-1 rounded-lg border border-slate-300 text-center font-mono font-black text-slate-900 text-sm" dir="ltr">
                            {{ $transaction->plate_number }}
                        </div>
                        <div class="text-[11px] text-slate-700 text-right leading-tight">
                            <span class="text-[11px] font-bold text-slate-700">{{ $transaction->plateType->clean_kurdish_name ?? $transaction->plateType->name_kurdish ?? 'تایبەت' }}</span>
                        </div>
                    </div>
                </div>

                <!-- 2-COLUMN SIDE-BY-SIDE GRID -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 items-stretch">
                    
                    <!-- کۆڵۆمی 1: زانیارییەکانی ئۆتۆمبێل -->
                    <div class="bg-white border border-slate-200 rounded-xl p-3.5 space-y-2">
                        <h4 class="text-xs font-black text-sky-600 border-b border-slate-200 pb-2 flex items-center gap-1.5 mb-2">
                            <i class="fa-solid fa-car-side"></i>
                            <span>زانیارییەکانی ئۆتۆمبێل</span>
                        </h4>
                        
                        <div class="space-y-2 text-xs">
                            <div class="flex justify-between items-center py-1 border-b border-slate-200">
                                <span class="text-slate-600 text-xs font-medium">مارکە و جۆر:</span>
                                <span class="text-slate-900 font-black text-xs sm:text-sm text-left">
                                    {{ $transaction->carMake->name_kurdish ?? '-' }}
                                    @if($transaction->carMake && $transaction->carMake->name_english)
                                        <span class="text-slate-700 font-mono text-[11px] block font-bold">({{ $transaction->carMake->name_english }})</span>
                                    @endif
                                </span>
                            </div>
                            <div class="flex justify-between items-center py-1 border-b border-slate-200">
                                <span class="text-slate-600 text-xs font-medium">مۆدێل و پستۆن:</span>
                                <span class="font-mono text-slate-900 font-black text-xs sm:text-sm">
                                    {{ $transaction->model_year }} <span class="text-slate-700 text-[11px] font-bold">({{ $transaction->piston_count }} Piston)</span>
                                </span>
                            </div>
                            <div class="flex justify-between items-center py-1 border-b border-slate-200">
                                <span class="text-slate-600 text-xs font-medium">ڕەنگی ئۆتۆمبێل:</span>
                                <span class="text-slate-900 font-black text-xs sm:text-sm">
                                    {{ $transaction->carColor->name_kurdish ?? '-' }}
                                    @if($transaction->carColor && $transaction->carColor->name_english)
                                        <span class="text-slate-700 font-mono text-[11px] font-bold">({{ $transaction->carColor->name_english }})</span>
                                    @endif
                                </span>
                            </div>
                            <div class="flex justify-between items-center py-1 border-b border-slate-200">
                                <span class="text-slate-600 text-xs font-medium">ژمارەی ساڵانە:</span>
                                <span class="font-mono text-slate-900 font-black text-xs sm:text-sm">{{ $transaction->salana_number ?: 'نییە' }}</span>
                            </div>
                            <div class="flex justify-between items-center py-1">
                                <span class="text-slate-600 text-xs font-medium">ماوەی دەفتەر:</span>
                                <span class="text-slate-900 font-black text-xs sm:text-sm text-left">
                                    {{ $transaction->isCancellationOrInspection() ? '-' : ($transaction->num_years ?? 1) . ' ساڵ' }}
                                    @if($transaction->start_date && $transaction->end_date)
                                        <span class="text-slate-700 font-mono text-[11px] block font-bold">{{ $transaction->start_date->format('Y-m-d') }} ➔ {{ $transaction->end_date->format('Y-m-d') }}</span>
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- کۆڵۆمی 2: زانیاری هاووڵاتی و شۆفێر -->
                    <div class="bg-white border border-slate-200 rounded-xl p-3.5 space-y-2">
                        <h4 class="text-xs font-black text-emerald-600 border-b border-slate-200 pb-2 flex items-center gap-1.5 mb-2">
                            <i class="fa-solid fa-user-check"></i>
                            <span>زانیاری هاووڵاتی و شۆفێر</span>
                        </h4>
                        
                        <div class="space-y-2 text-xs">
                            <div class="flex justify-between items-start py-1 border-b border-slate-200">
                                <span class="text-slate-600 text-xs font-medium">خاوەن مامەڵە:</span>
                                <span class="text-slate-900 font-black text-sm sm:text-base text-left">
                                    {{ $transaction->visitor_name }}
                                    @if($transaction->visitor_name_eng)
                                        <span class="text-slate-700 font-mono text-[11px] block uppercase font-bold" dir="ltr">ENG: {{ $transaction->visitor_name_eng }}</span>
                                    @endif
                                </span>
                            </div>
                            <div class="flex justify-between items-center py-1 border-b border-slate-200">
                                <span class="text-slate-600 text-xs font-medium">ژمارەی مۆبایل:</span>
                                @if($transaction->phone_number)
                                    <a href="tel:{{ $transaction->phone_number }}" class="font-mono text-slate-900 font-black text-xs sm:text-sm hover:underline" dir="ltr">{{ $transaction->phone_number }}</a>
                                @else
                                    <span class="text-slate-600 text-xs">تۆمارنەکراوە</span>
                                @endif
                            </div>
                            <div class="flex justify-between items-center py-1 border-b border-slate-200">
                                <span class="text-slate-600 text-xs font-medium">ناونیشان:</span>
                                <span class="text-slate-900 font-black text-xs sm:text-sm truncate max-w-[280px]">{{ $transaction->address ?: 'تۆمارنەکراوە' }}</span>
                            </div>
                            <div class="flex justify-between items-center py-1 border-b border-slate-200">
                                <span class="text-slate-600 text-xs font-medium">پاسپۆرت:</span>
                                <span class="font-mono text-slate-900 font-black text-xs sm:text-sm">
                                    {{ $transaction->passport_number ?: 'تۆمارنەکراوە' }}
                                    @if($transaction->passport_issue_date)
                                        <span class="text-slate-700 font-bold mr-1 text-[11px]">({{ $transaction->passport_issue_date->format('Y-m-d') }})</span>
                                    @endif
                                </span>
                            </div>
                            <div class="flex justify-between items-center py-1">
                                <span class="text-slate-600 text-xs font-medium">شۆفێری دووەم:</span>
                                <span class="text-slate-900 font-black text-xs sm:text-sm text-left">
                                    {{ $transaction->second_driver_name ?: 'دیارینەکراوە' }}
                                    @if($transaction->second_driver_name_eng)
                                        <span class="text-slate-700 font-mono text-[11px] block font-bold" dir="ltr">{{ $transaction->second_driver_name_eng }}</span>
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>

                    @if($transaction->has_guarantor || $transaction->guarantor_name)
                    <!-- زانیاری کەسی کەفیل -->
                    <div class="md:col-span-2 bg-indigo-50 border-2 border-indigo-500/60 rounded-xl p-3 space-y-1.5 shadow-md">
                        <div class="flex items-center justify-between flex-wrap gap-2 border-b border-indigo-500/30 pb-1.5">
                            <span class="text-xs font-black text-indigo-700 flex items-center gap-1.5">
                                <i class="fa-solid fa-user-shield text-indigo-600"></i>
                                <span>زانیاری کەسی کەفیل (دانیشتووی: {{ $transaction->citizen_country ?: '-' }})</span>
                            </span>
                            @if($guarantorPledge)
                                <span class="font-mono text-[11px] font-black bg-indigo-100 text-indigo-800 px-2 py-0.5 rounded border border-indigo-500/40">
                                    بەڵێننامەی کەفیل: {{ $guarantorPledge->barcode }}
                                </span>
                            @endif
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-1.5 text-xs">
                            <div><span class="text-slate-600">ناوی کەفیل:</span> <strong class="text-slate-900 font-black">{{ $transaction->guarantor_name ?: '-' }}</strong></div>
                            <div><span class="text-slate-600">ناسنامە/پاسپۆرت:</span> <strong class="font-mono text-indigo-800">{{ $transaction->guarantor_passport_number ?: '-' }}</strong></div>
                            <div><span class="text-slate-600">مۆبایل:</span> <strong class="font-mono text-emerald-600" dir="ltr">{{ $transaction->guarantor_phone ?: '-' }}</strong></div>
                            <div><span class="text-slate-600">ناونیشان:</span> <strong class="text-slate-800">{{ $transaction->guarantor_address ?: '-' }}</strong></div>
                        </div>
                    </div>
                    @endif

                </div>
            </div>

            <!-- لای چەپ (4 لە 12): وردەکاری پارەدان و ژمارە فەرمییەکان -->
            <div class="lg:col-span-4 bg-slate-50/90 border-2 border-emerald-500/50 rounded-xl p-3.5 sm:p-4 space-y-3 shadow-xl sticky top-20">
                <div class="border-b border-slate-200 pb-2.5 flex items-center justify-between">
                    <h4 class="text-xs sm:text-sm font-black text-emerald-700 flex items-center gap-1.5">
                        <i class="fa-solid fa-money-bill-wave"></i>
                        <span>وردەکاری پارەدان</span>
                    </h4>
                    @if($transaction->is_paid)
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 border border-emerald-500/40">
                            <i class="fa-solid fa-check ml-1"></i> وەرگیراوە
                        </span>
                    @else
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 border border-amber-500/40">
                            چاوەڕێی وەسڵی ٣٧/أ
                        </span>
                    @endif
                </div>

                <!-- وردەکاری تەواوی پارە و ڕسوومات (بە ژمارەی گەورە و ڕوون بۆ قۆناغی پارەدان) -->
                <div class="bg-white border border-slate-200 rounded-xl p-3.5 space-y-3">
                    <div class="bg-slate-50/80 p-3 rounded-xl border border-slate-200 space-y-2">
                        <div class="text-xs sm:text-sm font-black text-sky-800 pb-1 border-b border-slate-200 flex items-center gap-1.5">
                            <i class="fa-solid fa-layer-group text-sky-600"></i>
                            <span>١. مامەڵەی سەرەکی</span>
                        </div>
                        <div class="divide-y divide-slate-200/70">
                            <div class="py-1.5 flex justify-between items-center gap-2">
                                <span class="text-xs font-bold text-slate-700">ڕەسمی ساڵانە ({{ $transaction->num_years ?? 1 }} ساڵ):</span>
                                <span class="font-mono tabular-nums font-black text-base sm:text-lg text-slate-900 whitespace-nowrap">{{ number_format($transaction->pay_amount_years ?? 0) }} <span class="text-xs font-bold text-slate-500">د.ع</span></span>
                            </div>
                            <div class="py-1.5 flex justify-between items-center gap-2">
                                <span class="text-xs font-bold text-slate-700">اجور کەشف ({{ $transaction->is_bus ? 'پاس' : 'ئۆتۆمبێل' }}):</span>
                                <span class="font-mono tabular-nums font-black text-base sm:text-lg text-teal-700 whitespace-nowrap">{{ number_format($transaction->pay_inspection ?? 0) }} <span class="text-xs font-bold text-teal-600/80">د.ع</span></span>
                            </div>
                            <div class="py-1.5 flex justify-between items-center gap-2">
                                <span class="text-xs font-bold text-slate-700">پوولی گومرگ:</span>
                                <span class="font-mono tabular-nums font-black text-base sm:text-lg text-indigo-700 whitespace-nowrap">{{ number_format($transaction->pay_stamp ?? 0) }} <span class="text-xs font-bold text-indigo-600/80">د.ع</span></span>
                            </div>
                            <div class="py-1.5 flex justify-between items-center gap-2">
                                <span class="text-xs font-bold text-slate-700">فۆڕمی گومرگ:</span>
                                <span class="font-mono tabular-nums font-black text-base sm:text-lg text-violet-700 whitespace-nowrap">{{ number_format($transaction->pay_form ?? 0) }} <span class="text-xs font-bold text-violet-600/80">د.ع</span></span>
                            </div>
                            @if(($transaction->pay_fine ?? 0) > 0)
                            <div class="py-1.5 flex justify-between items-center gap-2">
                                <span class="text-xs text-rose-700 font-black">سزا (غەرامە):</span>
                                <span class="font-mono tabular-nums font-black text-base sm:text-lg text-rose-700 whitespace-nowrap">{{ number_format($transaction->pay_fine) }} <span class="text-xs font-bold text-rose-500">د.ع</span></span>
                            </div>
                            @endif
                        </div>
                        <div class="pt-2 border-t-2 border-slate-300 flex justify-between items-center gap-2">
                            <span class="text-xs sm:text-sm text-slate-900 font-black">کۆی مامەڵەی سەرەکی:</span>
                            <span class="font-mono tabular-nums font-black text-lg sm:text-xl text-slate-950 whitespace-nowrap">{{ number_format($transaction->total_pay) }} <span class="text-xs font-bold text-slate-600">د.ع</span></span>
                        </div>
                    </div>

                    @if($linkedPledge)
                    <div class="bg-amber-50 p-3 rounded-xl border border-amber-300 space-y-1">
                        <div class="text-xs font-black text-amber-800">٢. بەڵێننامەی دەفتەر ({{ $linkedPledge->barcode }}):</div>
                        <div class="flex justify-between items-center gap-2">
                            <span class="text-xs font-bold text-slate-700">کۆی بەڵێننامەی دەفتەر:</span>
                            <span class="font-mono tabular-nums font-black text-lg sm:text-xl text-amber-800 whitespace-nowrap">{{ number_format($linkedPledge->total_pay) }} <span class="text-xs font-bold text-amber-700">د.ع</span></span>
                        </div>
                    </div>
                    @endif

                    @if($guarantorPledge)
                    <div class="bg-indigo-50 p-3 rounded-xl border border-indigo-300 space-y-1">
                        <div class="text-xs font-black text-indigo-800">٣. بەڵێننامەی کەفیل ({{ $guarantorPledge->barcode }}):</div>
                        <div class="flex justify-between items-center gap-2">
                            <span class="text-xs font-bold text-slate-700">کۆی بەڵێننامەی کەفیل:</span>
                            <span class="font-mono tabular-nums font-black text-lg sm:text-xl text-indigo-800 whitespace-nowrap">{{ number_format($guarantorPledge->total_pay) }} <span class="text-xs font-bold text-indigo-700">د.ع</span></span>
                        </div>
                    </div>
                    @endif

                    <!-- کۆی گشتی هەموو پارەکان (بە گەورەیی و دیاری تەواو) -->
                    <div class="bg-gradient-to-l from-emerald-600 to-teal-600 text-white px-4 py-3 rounded-xl shadow-md shadow-emerald-600/20 flex justify-between items-center gap-2">
                        <span class="text-xs sm:text-sm font-black">کۆی گشتی هەموو پارەکان:</span>
                        <span class="font-mono tabular-nums font-black text-2xl sm:text-3xl tracking-tight whitespace-nowrap">{{ number_format($totalCombinedPay) }} <span class="text-xs font-bold text-emerald-100">د.ع</span></span>
                    </div>
                </div>

                <!-- ژمارە فەرمییەکان -->
                <div class="space-y-2 text-xs sm:text-sm">
                    <div class="flex items-center justify-between px-3 py-2 rounded-xl bg-white border border-slate-200">
                        <span class="text-slate-700 font-bold">وەسڵی ۳۷/أ:</span>
                        <span class="font-mono font-black text-sm sm:text-base {{ $transaction->receipt_37a_number ? 'text-emerald-700' : 'text-amber-700' }}">
                            {{ $transaction->receipt_37a_number ?: 'نەبڕدراوە' }}
                        </span>
                    </div>
                    @if($transaction->booklet_number)
                    <div class="flex items-center justify-between px-3 py-2 rounded-xl bg-white border border-slate-200">
                        <span class="text-slate-700 font-bold">ژمارەی دەفتەر:</span>
                        <span class="font-mono font-black text-sm sm:text-base text-indigo-700">{{ $transaction->booklet_number }}</span>
                    </div>
                    @endif
                    @if($transaction->NO_boxfile || $transaction->NO_boxfile_puchal)
                    <div class="flex items-center justify-between px-3 py-2 rounded-xl bg-white border border-slate-200">
                        <span class="text-slate-700 font-bold">شوێنی بۆکس:</span>
                        <span class="font-mono font-black text-sm sm:text-base text-sky-700">
                            {{ $transaction->NO_boxfile ? 'ب: ' . $transaction->NO_boxfile : '' }}
                            {{ $transaction->NO_boxfile_puchal ? ' (پ: ' . $transaction->NO_boxfile_puchal . ')' : '' }}
                        </span>
                    </div>
                    @endif
                </div>

                @if(!$transaction->is_paid && !$transaction->is_cancelled && (auth()->user()->isAdmin() || auth()->user()->hasPermission('transactions.pay')))
                    <button type="button" @click="showPayModal = true" class="w-full py-2.5 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-black text-xs sm:text-sm rounded-xl shadow-lg shadow-emerald-600/30 transition flex items-center justify-center gap-2 active:scale-95">
                        <i class="fa-solid fa-receipt text-base"></i>
                        <span>تۆمارکردنی وەسڵی ۳۷/أ و پارەدان</span>
                    </button>
                @endif
            </div>

        </div>
    </div>
    @endif

    <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-5 shadow-xl space-y-4 backdrop-blur-sm">

        <!-- Interactive Workflow Action Controls per Employee Role -->
        @if(!$transaction->is_cancelled)
            <!-- ٢. کرداری قۆناغەکانی مامەڵە (Workflow Steps) -->
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-xs font-black text-slate-600 ml-1 flex items-center gap-1.5">
                        <i class="fa-solid fa-list-check text-blue-600"></i>
                        <span>کردارەکانی قۆناغ:</span>
                    </span>

                    <!-- Step 2: Inspection (Inspector / Admin) -->
                    @if(!$transaction->is_inspected)
                        @if(auth()->user()->isAdmin() || auth()->user()->hasPermission('transactions.inspect'))
                            <form action="{{ route('transactions.inspect', $transaction->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="px-4 py-2 bg-orange-600 hover:bg-orange-500 text-white text-xs font-bold rounded-xl shadow-sm transition flex items-center">
                                    <i class="fa-solid fa-magnifying-glass ml-1.5"></i> ستێپی ٢: پەسەندکردنی کەشف و تەخمین
                                </button>
                            </form>
                            <button type="button" @click="returnStage = 'inspection'; showReturnModal = true" class="px-4 py-2 bg-rose-600/90 hover:bg-rose-600 text-white text-xs font-bold rounded-xl shadow-sm transition flex items-center">
                                <i class="fa-solid fa-rotate-left ml-1.5"></i> گەڕاندنەوە بۆ داتائەنتەری (هەڵەی زانیاری)
                            </button>
                        @else
                            <span class="px-3 py-1.5 bg-orange-500/10 text-orange-800 border border-orange-500/30 rounded-xl text-xs font-bold flex items-center">
                                <i class="fa-solid fa-clock ml-1.5 text-orange-600"></i> چاوەڕێی کەشف و تەخمینە (تەنها ئەندازیاری تەخمین دەتوانێت ئەم قۆناغە تێپەڕێنێت)
                            </span>
                        @endif
                    @elseif(!$transaction->is_audited && (auth()->user()->isAdmin() || auth()->user()->role === 'inspector' || auth()->user()->hasPermission('transactions.inspect')))
                        <form action="{{ route('transactions.revert_inspection', $transaction->id) }}" method="POST" class="inline" onsubmit="return confirm('ئایا دڵنیایت لە هەڵوەشاندنەوەی قۆناغی کەشف و تەخمین و گەڕاندنەوەی مامەڵەکە بۆ داتائەنتەری؟');">
                            @csrf
                            <button type="submit" class="px-4 py-2 bg-amber-600 hover:bg-amber-500 text-white text-xs font-bold rounded-xl shadow-sm transition flex items-center">
                                <i class="fa-solid fa-rotate-left ml-1.5"></i> گەڕاندنەوەی هەڵە بۆ داتائەنتەری (هەڵوەشاندنەوەی تەخمین)
                            </button>
                        </form>
                    @endif

                    <!-- Step 3: Audit (only show locked warning before inspection; when inspecting->auditing, the main Audit card above already has the full form) -->
                    @if(!$transaction->is_audited && !$transaction->is_inspected)
                        <button type="button" @click="openStageOrderWarning('وردبینی')" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-amber-700 border border-amber-500/40 text-xs font-bold rounded-xl cursor-pointer flex items-center transition" title="لە ئێستادا سەرەی بەشی کەشف و تەخمینە">
                            <i class="fa-solid fa-lock ml-1.5 text-amber-600"></i> ستێپی ٣: پەسەندکردنی وردبینی (چاوەڕێی تەخمینە)
                        </button>
                    @endif

                    <!-- If Audited, but before Payment: Auditor/Admin can Revert Audit or Return to Previous Step -->
                    @if($transaction->is_audited && !$transaction->is_paid && (auth()->user()->isAdmin() || auth()->user()->role === 'auditor' || auth()->user()->hasPermission('transactions.audit')))
                        <form action="{{ route('transactions.revert_audit', $transaction->id) }}" method="POST" class="inline" onsubmit="return confirm('ئایا دڵنیایت لە هەڵوەشاندنەوەی پەسەندی وردبینی؟ مامەڵەکە دەگەڕێتەوە بۆ چاوەڕوانی وردبینی.');">
                            @csrf
                            <button type="submit" class="px-4 py-2 bg-purple-700 hover:bg-purple-600 text-white text-xs font-bold rounded-xl shadow-sm transition flex items-center">
                                <i class="fa-solid fa-arrow-rotate-left ml-1.5"></i> هەڵوەشاندنەوەی پەسەندی وردبینی (Revert Audit)
                            </button>
                        </form>

                        <button type="button" @click="returnStage = 'audit'; showReturnModal = true" class="px-4 py-2 bg-rose-600/90 hover:bg-rose-600 text-white text-xs font-bold rounded-xl shadow-sm transition flex items-center">
                            <i class="fa-solid fa-arrow-turn-down-left ml-1.5"></i> گەڕاندنەوەی هەڵە بۆ داتائەنتەری (هەڵوەشاندنەوەی وردبینی)
                        </button>
                    @endif

                    <!-- Step 4: Payment (Cashier / Admin) -->
                    @if($transaction->is_audited && !$transaction->is_paid)
                        @if(auth()->user()->isAdmin() || auth()->user()->hasPermission('transactions.pay'))
                            <button @click="showPayModal = true" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold rounded-xl shadow-sm transition flex items-center">
                                <i class="fa-solid fa-receipt ml-1.5"></i> ستێپی ٤: تۆمارکردنی وەسڵی ۳۷/أ و پارەدان
                            </button>
                        @else
                            <span class="px-3 py-1.5 bg-emerald-500/10 text-emerald-800 border border-emerald-500/30 rounded-xl text-xs font-bold flex items-center">
                                <i class="fa-solid fa-hand-holding-dollar ml-1.5 text-emerald-600"></i> چاوەڕێی وەرگرتنی پارەیە (تەنها ژمێریار / وەسڵبڕ دەتوانێت پارە وەربگرێت)
                            </span>
                        @endif
                    @endif

                    <!-- Step 5: Booklet Complete (Booklet / Admin) - Parallel with Payment after Audit -->
                    @if($requiresBooklet && !in_array($typeId, [5, 6, 8]) && $transaction->is_audited)
                        @if(!$transaction->is_booklet_completed || empty($transaction->booklet_number))
                            @if(auth()->user()->isAdmin() || auth()->user()->hasPermission('transactions.complete_booklet'))
                                <button @click="showBookletModal = true" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold rounded-xl shadow-sm transition flex items-center">
                                    <i class="fa-solid fa-book-bookmark ml-1.5"></i> ستێپی ٥: تۆمارکردنی ژمارەی دەفتەر
                                </button>
                            @else
                                <span class="px-3 py-1.5 bg-blue-500/10 text-blue-800 border border-blue-500/30 rounded-xl text-xs font-bold flex items-center">
                                    <i class="fa-solid fa-clock ml-1.5 text-blue-600"></i> چاوەڕێی ژمارەی دەفتەرە (تەنها کارمەندی بەشی دەفتەر دەتوانێت دەفتەر تۆمار بکات)
                                </span>
                            @endif
                        @elseif(auth()->user()->isAdmin() || auth()->user()->hasPermission('transactions.complete_booklet'))
                            <button @click="showBookletModal = true" class="px-3 py-2 bg-slate-100 text-slate-700 hover:text-amber-700 border border-slate-300 text-xs font-bold rounded-xl transition flex items-center gap-1.5" title="دەستکاریکردنی ژمارەی دەفتەر">
                                <i class="fa-solid fa-pen"></i>
                                <span>دەستکاری ژمارەی دەفتەر</span>
                            </button>
                        @endif
                    @endif

                    <!-- Final Submit & Archive Button -->
                    @if($isArchiverOrAdmin && $canSubmitThisType && $transaction->is_paid && (!$requiresBooklet || $transaction->is_booklet_completed))
                        @if(!$transaction->is_submitted)
                            <button type="button" @click="showSubmitModal = true" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold rounded-xl shadow-sm transition flex items-center">
                                <i class="fa-solid fa-box-archive ml-1.5"></i> {{ $requiresBooklet ? 'ستێپی ٦: سەبمیت و ئەرشیفکردنی مامەڵە' : 'ستێپی ٥: سەبمیت و ئەرشیفکردنی مامەڵە' }}
                            </button>
                        @else
                            <button type="button" @click="showSubmitModal = true" class="px-3 py-2 bg-slate-100 text-indigo-700 hover:text-slate-900 border border-indigo-500/40 text-xs font-bold rounded-xl transition flex items-center">
                                <i class="fa-solid fa-pen-to-square ml-1.5"></i> دەستکاری زانیاری ئەرشیف
                            </button>
                        @endif
                    @endif
                </div>
            </div>

            <!-- ٣. کۆنترۆڵەکانی ئەدمین (جیاکراوە و ڕێکخراو) -->
            @if(auth()->check() && auth()->user()->isAdmin())
                <div class="pt-3 border-t border-slate-200 flex flex-wrap items-center justify-between gap-2.5">
                    <span class="text-xs font-black text-slate-600 flex items-center gap-1.5">
                        <i class="fa-solid fa-user-shield text-rose-600"></i>
                        <span>کۆنترۆڵەکانی ئەدمین:</span>
                    </span>
                    <div class="flex flex-wrap items-center gap-2">
                        @if($transaction->is_paid || $transaction->is_booklet_completed || ($hasCompanion && $pledgeTx?->is_paid))
                            <button type="button" @click="showCorrectNumbersModal = true" class="px-3 py-1.5 bg-amber-50 hover:bg-amber-100 border border-amber-500/40 text-amber-800 text-xs font-bold rounded-xl transition flex items-center">
                                <i class="fa-solid fa-pen-ruler ml-1.5 text-amber-600"></i> ڕاستکردنەوەی ژمارەی وەسڵ / دەفتەر
                            </button>
                        @endif
                        <button @click="showCancelModal = true" class="px-3 py-1.5 bg-rose-50 hover:bg-rose-100 border border-rose-500/40 text-rose-700 text-xs font-bold rounded-xl transition flex items-center">
                            <i class="fa-solid fa-ban ml-1.5"></i> هەڵوەشاندنەوەی مامەڵە (ئەدمین)
                        </button>
                        <button type="button" @click="showLegalBlockModal = true" class="px-3 py-1.5 bg-red-50 hover:bg-red-100 border border-red-500/40 text-red-800 text-xs font-bold rounded-xl transition flex items-center cursor-pointer" title="دانانی ڕاگرتنی یاسایی یان تێبینی ئاگادارکردنەوە لەسەر ئەم ئۆتۆمبێلە / هاووڵاتییە">
                            <i class="fa-solid fa-shield-halved ml-1.5 text-red-600"></i> ڕاگرتنی یاسایی / تێبینی ئەدمین
                        </button>
                    </div>
                </div>
            @endif
        @endif
    </div>

    <!-- Academic Collapsible Toggle for Extra Details (شاراوە لە قۆناغی تەخمین و پارەدان، بە دوگمەی بینینی زانیاری زیاتر) -->
    <div class="flex flex-wrap items-center justify-end gap-2">
        <button type="button" @click="showExtraDetails = !showExtraDetails"
                class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl text-xs font-bold border transition shadow-sm"
                :class="showExtraDetails ? 'bg-slate-100 text-slate-900 border-slate-300 hover:bg-slate-200' : 'bg-sky-50 text-sky-800 border-sky-500/40 hover:bg-sky-100'">
            <i class="fa-solid" :class="showExtraDetails ? 'fa-chevron-up' : 'fa-circle-info'"></i>
            <span x-text="showExtraDetails ? 'شاردنەوەی زانیاری زیاتر' : 'بینینی زانیاری زیاتر (شۆفێر و نرخەکان)'"></span>
        </button>
    </div>

    <!-- Full Employee & Audit Timeline (لە سەرەتاوە تا کۆتایی - ئەدمین / دەسەڵاتی لۆگ) -->
    @if(auth()->check() && (auth()->user()->isAdmin() || auth()->user()->hasPermission('logs.view')))
        <div x-data="{ showTimeline: true }" class="bg-white border border-slate-200 rounded-2xl shadow-lg overflow-hidden">
            <button type="button" @click="showTimeline = !showTimeline"
                    class="w-full px-4 py-3 bg-slate-50 hover:bg-slate-100 border-b border-slate-200 flex items-center justify-between transition text-right">
                <span class="text-xs sm:text-sm font-black text-slate-900 flex items-center gap-2">
                    <span class="w-7 h-7 rounded-lg bg-indigo-100 text-indigo-700 border border-indigo-300 flex items-center justify-center text-xs">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </span>
                    <span>مێژووی کارمەند و جووڵەکانی ئەم مامەڵەیە (لە سەرەتاوە تا کۆتایی)</span>
                    @if(isset($activityLogs) && $activityLogs->count() > 0)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-mono font-black bg-indigo-100 text-indigo-800 border border-indigo-300">{{ $activityLogs->count() }} جووڵە</span>
                    @endif
                </span>
                <i class="fa-solid text-slate-500 text-xs transition" :class="showTimeline ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
            </button>

            <div x-show="showTimeline" x-transition class="p-4 space-y-4">
                <!-- پوختەی فەرمانبەرانی هەر قۆناغێک لەگەڵ کات و بەروار -->
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2.5 text-xs">
                    <div class="p-2.5 rounded-xl border {{ $transaction->user_input ? 'bg-emerald-50/60 border-emerald-300' : 'bg-slate-50 border-slate-200' }}">
                        <div class="text-[10px] font-black text-slate-500">١. داتائەنتەری</div>
                        <div class="font-black text-slate-900 mt-0.5 truncate" title="{{ $transaction->user_input }}">{{ $transaction->user_input ?: '—' }}</div>
                        <div class="font-mono text-[10px] text-slate-600 mt-0.5" dir="ltr">{{ $transaction->created_at ? $transaction->created_at->format('Y-m-d H:i') : '—' }}</div>
                    </div>
                    <div class="p-2.5 rounded-xl border {{ $transaction->is_inspected ? 'bg-emerald-50/60 border-emerald-300' : 'bg-slate-50 border-slate-200' }}">
                        <div class="text-[10px] font-black text-slate-500">٢. کەشف و تەخمین</div>
                        <div class="font-black text-slate-900 mt-0.5 truncate" title="{{ $transaction->inspected_by }}">{{ $transaction->inspected_by ?: '—' }}</div>
                        <div class="font-mono text-[10px] text-slate-600 mt-0.5" dir="ltr">{{ $transaction->inspected_at ? $transaction->inspected_at->format('Y-m-d H:i') : '—' }}</div>
                    </div>
                    <div class="p-2.5 rounded-xl border {{ $transaction->is_audited ? 'bg-emerald-50/60 border-emerald-300' : 'bg-slate-50 border-slate-200' }}">
                        <div class="text-[10px] font-black text-slate-500">٣. وردبینی</div>
                        <div class="font-black text-slate-900 mt-0.5 truncate" title="{{ $transaction->audited_by }}">{{ $transaction->audited_by ?: '—' }}</div>
                        <div class="font-mono text-[10px] text-slate-600 mt-0.5" dir="ltr">{{ $transaction->audited_at ? $transaction->audited_at->format('Y-m-d H:i') : '—' }}</div>
                    </div>
                    <div class="p-2.5 rounded-xl border {{ $transaction->is_paid ? 'bg-emerald-50/60 border-emerald-300' : 'bg-slate-50 border-slate-200' }}">
                        <div class="text-[10px] font-black text-slate-500">٤. وەسڵ و پارەدان</div>
                        <div class="font-black text-slate-900 mt-0.5 truncate" title="{{ $transaction->paid_by }}">{{ $transaction->paid_by ?: '—' }}</div>
                        <div class="font-mono text-[10px] text-slate-600 mt-0.5" dir="ltr">{{ $transaction->paid_at ? $transaction->paid_at->format('Y-m-d H:i') : '—' }}</div>
                    </div>
                    @if($requiresBooklet)
                    <div class="p-2.5 rounded-xl border {{ $transaction->is_booklet_completed ? 'bg-emerald-50/60 border-emerald-300' : 'bg-slate-50 border-slate-200' }}">
                        <div class="text-[10px] font-black text-slate-500">٥. بەشی دەفتەر</div>
                        <div class="font-black text-slate-900 mt-0.5 truncate" title="{{ $transaction->booklet_by }}">{{ $transaction->booklet_by ?: '—' }}</div>
                        <div class="font-mono text-[10px] text-slate-600 mt-0.5" dir="ltr">{{ $transaction->booklet_completed_at ? $transaction->booklet_completed_at->format('Y-m-d H:i') : '—' }}</div>
                    </div>
                    @endif
                    <div class="p-2.5 rounded-xl border {{ $transaction->is_submitted ? 'bg-emerald-50/60 border-emerald-300' : 'bg-slate-50 border-slate-200' }}">
                        <div class="text-[10px] font-black text-slate-500">{{ $requiresBooklet ? '٦. سەبمیت و ئەرشیف' : '٥. سەبمیت و ئەرشیف' }}</div>
                        <div class="font-black text-slate-900 mt-0.5 truncate" title="{{ $transaction->submitted_by }}">{{ $transaction->submitted_by ?: '—' }}</div>
                        <div class="font-mono text-[10px] text-slate-600 mt-0.5" dir="ltr">{{ $transaction->submitted_at ? \Carbon\Carbon::parse($transaction->submitted_at)->format('Y-m-d H:i') : '—' }}</div>
                    </div>
                </div>

                <!-- تۆماری وردی هەموو جووڵەکان لە لۆگەوە (دەستکاری، گەڕاندنەوە، پووچەڵکردنەوە، هتد) -->
                @if(isset($activityLogs) && $activityLogs->count() > 0)
                    <div class="border border-slate-200 rounded-xl overflow-hidden">
                        <div class="bg-slate-100 px-3 py-2 text-[11px] font-black text-slate-700 border-b border-slate-200 flex items-center gap-1.5">
                            <i class="fa-solid fa-list-ul text-indigo-600"></i>
                            <span>وردەکاری هەموو جووڵە تۆمارکراوەکان (بەڕیز لە سەرەتاوە تا کۆتایی):</span>
                        </div>
                        <div class="overflow-x-auto max-h-72 overflow-y-auto">
                            <table class="w-full text-right text-xs">
                                <thead class="bg-slate-50 text-slate-600 font-bold border-b border-slate-200 sticky top-0">
                                    <tr>
                                        <th class="py-2 px-3 w-10 text-center">#</th>
                                        <th class="py-2 px-3">فەرمانبەر</th>
                                        <th class="py-2 px-3">کردار</th>
                                        <th class="py-2 px-3">وردەکاری</th>
                                        <th class="py-2 px-3 text-center font-mono">کات و بەروار</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach($activityLogs as $logIdx => $log)
                                        <tr class="hover:bg-slate-50 transition">
                                            <td class="py-2 px-3 text-center font-mono text-slate-500 font-bold">{{ $logIdx + 1 }}</td>
                                            <td class="py-2 px-3 font-black text-slate-900 whitespace-nowrap">{{ $log->user_name ?: 'سیستەم' }}</td>
                                            <td class="py-2 px-3 whitespace-nowrap">
                                                <span class="px-2 py-0.5 rounded-md bg-indigo-50 text-indigo-800 border border-indigo-200 text-[11px] font-bold">{{ $log->action }}</span>
                                            </td>
                                            <td class="py-2 px-3 text-slate-700 text-[11px]">{{ $log->details ?: '—' }}</td>
                                            <td class="py-2 px-3 text-center font-mono text-[11px] text-slate-600 whitespace-nowrap" dir="ltr">{{ $log->created_at ? $log->created_at->format('Y-m-d H:i:s') : '—' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endif

    <!-- Transaction Details Grid (Collapsible in Inspection & Payment stages) -->
    <div x-show="showExtraDetails" x-transition x-cloak class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Vehicle & Drivers Card (Highlighted for Auditor) -->
        <div class="bg-slate-100/80 rounded-2xl p-6 shadow-xl space-y-4 transition {{ (auth()->user()->role === 'auditor' || $activeStep === 3) ? 'border-2 border-purple-500/80 ring-2 ring-purple-500/20' : 'border border-slate-300' }}">
            <h3 class="text-sm font-bold text-sky-600 border-b border-slate-300 pb-2 flex items-center justify-between">
                <span class="flex items-center">
                    <i class="fa-solid fa-id-card ml-2"></i> زانیارییەکانی شۆفێر و هاووڵاتی (وردبینی زانیاری)
                    @if(auth()->user()->role === 'auditor' || $activeStep === 3)
                        <span class="mr-2 px-2 py-0.5 rounded text-[10px] font-bold bg-purple-100 text-purple-800 border border-purple-500/40">
                            <i class="fa-solid fa-magnifying-glass-chart ml-1"></i> فۆکەسی وردبینی
                        </span>
                    @endif
                </span>
                @if($transaction->phone_number)
                    <a href="tel:{{ $transaction->phone_number }}" class="text-xs bg-emerald-100 text-emerald-800 border border-emerald-500/40 px-2.5 py-1 rounded-lg font-mono flex items-center gap-1 hover:bg-emerald-500/30 transition">
                        <i class="fa-solid fa-phone text-[10px]"></i> {{ $transaction->phone_number }}
                    </a>
                @endif
            </h3>

            <div class="space-y-2.5 text-sm">
                <!-- شۆفێری یەکەم بە کوردی -->
                <div class="flex justify-between items-center py-1.5 border-b border-slate-300">
                    <span class="text-slate-600">شۆفێری یەکەم (کوردی / عەرەبی):</span>
                    <span class="font-black text-slate-900 text-base">{{ $transaction->visitor_name }}</span>
                </div>

                <!-- شۆفێری یەکەم بە ئینگلیزی -->
                <div class="flex justify-between items-center py-1.5 border-b border-slate-300">
                    <span class="text-slate-600">شۆفێری یەکەم (ئینگلیزی):</span>
                    <span class="font-mono text-sky-700 font-bold" dir="ltr">{{ $transaction->visitor_name_eng ?: 'تۆمارنەکراوە' }}</span>
                </div>

                <!-- ژمارەی مۆبایل -->
                <div class="flex justify-between items-center py-1.5 border-b border-slate-300">
                    <span class="text-slate-600 flex items-center">
                        <i class="fa-solid fa-phone ml-1.5 text-emerald-600 text-xs"></i> ژمارەی مۆبایل:
                    </span>
                    @if($transaction->phone_number)
                        <a href="tel:{{ $transaction->phone_number }}" class="font-mono text-emerald-600 font-black hover:underline" dir="ltr">
                            {{ $transaction->phone_number }}
                        </a>
                    @else
                        <span class="text-slate-500 italic text-xs">تۆمارنەکراوە</span>
                    @endif
                </div>

                <!-- شۆفێری دووەم بە کوردی -->
                <div class="flex justify-between items-center py-1.5 border-b border-slate-300">
                    <span class="text-slate-600">شۆفێری دووەم (کوردی):</span>
                    <span class="font-bold text-slate-900">{{ $transaction->second_driver_name ?: 'دیارینەکراوە / نییە' }}</span>
                </div>

                <!-- شۆفێری دووەم بە ئینگلیزی -->
                <div class="flex justify-between items-center py-1.5 border-b border-slate-300">
                    <span class="text-slate-600">شۆفێری دووەم (ئینگلیزی):</span>
                    <span class="font-mono text-sky-700 font-bold" dir="ltr">{{ $transaction->second_driver_name_eng ?: 'دیارینەکراوە / نییە' }}</span>
                </div>

                @if($transaction->passport_number)
                    <div class="flex justify-between items-center py-1.5 border-b border-slate-300">
                        <span class="text-slate-600 flex items-center">
                            <i class="fa-solid fa-passport ml-1.5 text-amber-600 text-xs"></i> ژمارەی پاسپۆرت:
                        </span>
                        <span class="font-mono text-amber-700 font-bold uppercase" dir="ltr">{{ $transaction->passport_number }}</span>
                    </div>
                @endif

                @if($transaction->address)
                    <div class="flex justify-between items-center py-1.5 border-b border-slate-300">
                        <span class="text-slate-600 flex items-center">
                            <i class="fa-solid fa-map-location-dot ml-1.5 text-sky-600 text-xs"></i> ناونیشان:
                        </span>
                        <span class="font-bold text-slate-900">{{ $transaction->address }}</span>
                    </div>
                @endif

                @if($transaction->isCancellation())
                    @php
                        $resolvedCustomsNo = $transaction->getResolvedCustomsLetterNumber();
                        $resolvedCustomsDate = $transaction->getResolvedCustomsLetterDate();
                    @endphp
                    <div class="p-2.5 rounded-xl border border-rose-500/40 bg-rose-50 space-y-2 my-1">
                        <div class="flex items-center justify-between">
                            <span class="text-rose-700 font-black text-xs flex items-center gap-1.5">
                                <i class="fa-solid fa-file-contract text-rose-600"></i>
                                <span>نووسراوی گومرگ (کاتی دەرهێنانی دەفتەر):</span>
                            </span>
                            <button type="button" @click="showCustomsLetterModal = true" class="text-[11px] font-bold text-rose-300 hover:text-white bg-rose-600/40 hover:bg-rose-600 px-2 py-0.5 rounded-lg border border-rose-500/40 transition flex items-center gap-1">
                                <i class="fa-solid fa-pen-to-square"></i>
                                <span>{{ $resolvedCustomsNo ? 'دەستکاری نووسراو' : 'تۆمارکردنی نووسراو' }}</span>
                            </button>
                        </div>
                        <div class="grid grid-cols-2 gap-2 text-xs pt-1">
                            <div class="flex justify-between py-1 px-2 rounded bg-black/30 border border-rose-500/20">
                                <span class="text-slate-600">ژمارەی نووسراو:</span>
                                <span class="font-mono text-slate-900 font-black">{{ $resolvedCustomsNo ?? 'تۆمار نەکراوە' }}</span>
                            </div>
                            <div class="flex justify-between py-1 px-2 rounded bg-black/30 border border-rose-500/20">
                                <span class="text-slate-600">بەرواری نووسراو:</span>
                                <span class="font-mono text-slate-900 font-bold">{{ $resolvedCustomsDate ? $resolvedCustomsDate->format('Y-m-d') : '-' }}</span>
                            </div>
                        </div>
                    </div>
                @endif

                @if($transaction->is_booklet_lost || $transaction->lost_letter_number)
                    <div class="p-2.5 rounded-xl border border-amber-500/60 bg-amber-50 space-y-1 my-1">
                        <div class="flex items-center justify-between text-xs font-black text-amber-700">
                            <span class="flex items-center gap-1.5">
                                <i class="fa-solid fa-file-circle-question text-amber-600"></i>
                                <span>دەفتەری ونبوو (نووسراوی ونبووەکان)</span>
                            </span>
                            <span class="text-[10px] bg-amber-500 text-slate-900 px-1.5 py-0.2 rounded font-bold">ونبوو</span>
                        </div>
                        <div class="text-[11px] text-slate-700 space-y-0.5">
                            <p>ژمارەی نووسراو: <strong class="font-mono text-slate-900">{{ $transaction->lost_letter_number ?? '-' }}</strong></p>
                            @if($transaction->lost_letter_date)
                                <p>بەرواری نووسراو: <strong class="font-mono text-slate-900">{{ $transaction->lost_letter_date->format('Y-m-d') }}</strong></p>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- نووسراوی گومرگ (دەرهێنان) -->
                @if($transaction->no_nusraw_gumrg || in_array((int)$transaction->transaction_type_id, [1, 2, 3, 4, 7]))
                    <div class="flex justify-between items-center py-1.5 border-b border-slate-300 bg-white/40 px-2 rounded">
                        <span class="text-slate-700 font-bold flex items-center">
                            <i class="fa-solid fa-file-contract text-emerald-600 ml-1.5"></i> نووسراوی گومرگ (دەرهێنان):
                        </span>
                        <div class="font-mono text-xs flex items-center gap-2">
                            <span class="text-slate-900 font-black">{{ $transaction->no_nusraw_gumrg ?? 'دیارینەکراوە' }}</span>
                            @if($transaction->date_nusraw_gumrg)
                                <span class="text-slate-600">({{ $transaction->date_nusraw_gumrg->format('Y-m-d') }})</span>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- ژمارەی بۆکسی دەرهێنان و بۆکسی پووچەڵ -->
                <div class="flex justify-between items-center py-1.5 border-b border-slate-300 bg-white/40 px-2 rounded">
                    <span class="text-slate-700 font-bold flex items-center">
                        <i class="fa-solid fa-box text-sky-600 ml-1.5"></i> ژمارەی بۆکسی دەرهێنان:
                    </span>
                    <span class="font-mono text-sky-700 font-black text-sm">{{ $transaction->NO_boxfile ?? 'دیارینەکراوە' }}</span>
                </div>

                @if($transaction->is_cancelled || $transaction->NO_boxfile_puchal)
                    <div class="flex justify-between items-center py-1.5 border-b border-rose-500/40 bg-rose-50 px-2 rounded">
                        <span class="text-rose-700 font-bold flex items-center">
                            <i class="fa-solid fa-box-archive text-rose-600 ml-1.5"></i> ژمارەی بۆکسی پووچەڵ:
                        </span>
                        <span class="font-mono text-rose-700 font-black text-sm">{{ $transaction->NO_boxfile_puchal ?? 'دیارینەکراوە' }}</span>
                    </div>
                @endif
                <div class="flex justify-between items-center py-1.5 border-b border-slate-300">
                    <span class="text-slate-600">ژمارەی تابلۆ:</span>
                    <div>
                        <x-vehicle-plate :plate="$transaction->plate_number" :type="$transaction->plateType" size="sm" />
                    </div>
                </div>
                <div class="flex justify-between py-1 border-b border-slate-300">
                    <span class="text-slate-600">جۆری تابلۆ:</span>
                    <span class="text-slate-800">{{ $transaction->plateType->name_kurdish ?? '-' }}</span>
                </div>
                <div class="flex justify-between py-1 border-b border-slate-300">
                    <span class="text-slate-600">مارکەی ئۆتۆمبێل:</span>
                    <span class="text-slate-800 font-bold">{{ $transaction->carMake->name_kurdish ?? '-' }} <span class="font-mono text-sky-600 text-xs">({{ $transaction->carMake->name_english ?? '' }})</span></span>
                </div>
                <div class="flex justify-between py-1 border-b border-slate-300">
                    <span class="text-slate-600">ڕەنگ:</span>
                    <span class="text-slate-800 font-bold">{{ $transaction->carColor->name_kurdish ?? '-' }} <span class="font-mono text-sky-600 text-xs">({{ $transaction->carColor->name_english ?? '' }})</span></span>
                </div>
                <div class="flex justify-between py-1 border-b border-slate-300">
                    <span class="text-slate-600">ژمارەی شاسی (VIN):</span>
                    <span class="font-mono text-sky-700 font-bold uppercase">{{ $transaction->chassis_number }}</span>
                </div>
                <div class="flex justify-between py-1 border-b border-slate-300">
                    <span class="text-slate-600">مۆدێل و بستۆن:</span>
                    <span class="font-mono text-slate-800">{{ $transaction->model_year }} ({{ $transaction->piston_count }} Piston)</span>
                </div>
                <div class="flex justify-between py-1 border-b border-slate-300">
                    <span class="text-slate-600">ژمارەی ساڵانە:</span>
                    <span class="font-mono text-slate-800">{{ $transaction->salana_number ?? '-' }}</span>
                </div>
                @if(!$transaction->isCancellationOrInspection() && $transaction->start_date && $transaction->end_date)
                    <div class="flex justify-between py-1 border-b border-slate-300">
                        <span class="text-slate-600">بەرواری دەستپێکردن & بەسەرچوون:</span>
                        <span class="font-mono text-amber-700 font-bold text-xs">{{ $transaction->start_date->format('Y-m-d') }} ➔ {{ $transaction->end_date->format('Y-m-d') }}</span>
                    </div>
                @endif
                @if(!$transaction->isCancellationOrInspection())
                    <div class="flex justify-between py-1 text-xs">
                        <span class="text-slate-600">زیادەبار / کەموکورتی / باری گشتی:</span>
                        <span class="font-bold text-slate-800">{{ $transaction->zedabar ?? 'باشە' }} | {{ $transaction->kamukurty ?? 'باشە' }} | {{ $transaction->bary_gshty ?? 'باشە' }}</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- Financial & Fee Breakdown Card (Highlighted for Cashier) -->
        <div class="bg-slate-100/80 rounded-2xl p-6 shadow-xl space-y-4 transition {{ (auth()->user()->role === 'cashier' || $activeStep === 4) ? 'border-2 border-emerald-500/80 ring-2 ring-emerald-500/20' : 'border border-slate-300' }}">
            <h3 class="text-sm font-bold text-emerald-600 border-b border-slate-300 pb-2 flex items-center justify-between">
                <span class="flex items-center">
                    <i class="fa-solid fa-receipt ml-2"></i> وردەکاری دارایی و نرخەکان
                    @if(auth()->user()->role === 'cashier' || $activeStep === 4)
                        <span class="mr-2 px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-500/40">
                            <i class="fa-solid fa-hand-holding-dollar ml-1"></i> فۆکەسی وەسڵبڕین
                        </span>
                    @endif
                </span>
                @if($transaction->is_paid)
                    <span class="text-xs font-mono font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-800">
                        وەسڵی ۳۷/أ: {{ $transaction->receipt_37a_number }}
                    </span>
                @endif
            </h3>

            <div class="space-y-2.5 text-sm">
                <div class="flex justify-between py-1 border-b border-slate-300">
                    <span class="text-slate-600">ماوەی دەفتەر:</span>
                    <span class="font-bold text-sky-700">{{ $transaction->num_years }} ساڵ</span>
                </div>
                <div class="flex justify-between py-1 border-b border-slate-300">
                    <span class="text-slate-600">بڕی پارەی ساڵەکان:</span>
                    <span class="font-mono text-slate-800">{{ number_format($transaction->pay_amount_years) }} د.ع</span>
                </div>
                <div class="flex justify-between py-1 border-b border-slate-300">
                    <span class="text-slate-600">پول (Stamp):</span>
                    <span class="font-mono text-slate-800">{{ number_format($transaction->pay_stamp) }} د.ع</span>
                </div>
                <div class="flex justify-between py-1 border-b border-slate-300">
                    <span class="text-slate-600">فۆڕم:</span>
                    <span class="font-mono text-slate-800">{{ number_format($transaction->pay_form) }} د.ع</span>
                </div>
                @if($transaction->pay_fine > 0)
                <div class="flex justify-between py-1 border-b border-slate-300">
                    <span class="text-rose-600 font-bold">
                        @if((int)$transaction->transaction_type_id === 3)
                            سزای ناوگۆڕین:
                        @elseif((int)$transaction->transaction_type_id === 4)
                            سزای دەفتەرگۆڕین:
                        @elseif((int)$transaction->transaction_type_id === 7)
                            سزای ناو و دەفتەرگۆڕین:
                        @else
                            سزا (غەرامە):
                        @endif
                    </span>
                    <span class="font-mono text-rose-700 font-bold">{{ number_format($transaction->pay_fine) }} د.ع</span>
                </div>
                @endif
                <div class="flex justify-between py-1 border-b border-slate-300">
                    <span class="text-slate-600">کەشف و تەخمین:</span>
                    <span class="font-mono text-slate-800">{{ number_format($transaction->pay_inspection) }} د.ع</span>
                </div>
                @if($hasCompanion)
                    <div class="flex justify-between py-1 text-xs border-t border-slate-300 text-slate-700">
                        <span>رسوماتی دەرهێنانی دەفتەر:</span>
                        <span class="font-mono text-sky-600 font-bold">{{ number_format($bookletFee) }} د.ع</span>
                    </div>
                    <div class="flex justify-between py-1 text-xs text-amber-700">
                        <span>رسوماتی بەڵێننامەی یاسایی:</span>
                        <span class="font-mono font-bold">{{ number_format($pledgeFee) }} د.ع</span>
                    </div>
                    <div class="flex justify-between py-2 font-black text-base border-t border-slate-300 text-emerald-600">
                        <span>کۆی گشتی هەردوو مامەڵە:</span>
                        <span class="font-mono text-xl font-black text-emerald-700">{{ number_format($totalCombinedPay) }} د.ع</span>
                    </div>
                @else
                    <div class="flex justify-between py-2 font-bold text-base border-t border-slate-300">
                        <span class="text-slate-900">کۆی تێکڕای پارەداوە:</span>
                        <span class="font-mono text-emerald-600 font-extrabold">{{ number_format($transaction->total_pay) }} د.ع</span>
                    </div>
                @endif
                <div class="flex justify-between py-1 text-xs">
                    <span class="text-slate-600">بارودۆخی پارەدان:</span>
                    @if($transaction->is_paid)
                        <span class="px-2 py-0.5 bg-emerald-100 text-emerald-800 font-bold rounded border border-emerald-500/30">پارەدراوە (وەسڵ: {{ $transaction->receipt_37a_number }})</span>
                    @else
                        <span class="px-2 py-0.5 bg-rose-100 text-rose-800 font-bold rounded border border-rose-500/30">نەدراوە (Unpaid)</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL 1: Payment Modal (Cashier) -->
    <div x-show="showPayModal" x-cloak class="fixed inset-0 bg-slate-50/85 backdrop-blur-md z-50 flex items-center justify-center p-3 sm:p-4 overflow-y-auto">
        <div class="bg-white border border-slate-300 rounded-2xl max-w-lg w-full shadow-2xl max-h-[90vh] flex flex-col overflow-hidden text-right ring-2 ring-emerald-500/20" @click.away="showPayModal = false">
            <div class="flex items-center justify-between px-5 py-3.5 border-b border-slate-200 bg-slate-50/40 shrink-0">
                <h3 class="text-base font-black text-slate-900 flex items-center gap-2">
                    <span class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-700 border border-emerald-500/30 flex items-center justify-center text-sm">
                        <i class="fa-solid fa-receipt"></i>
                    </span>
                    <span>تۆمارکردنی وەسڵی ۳۷/أ و وەرگرتنی پارە</span>
                </h3>
                <button type="button" @click="showPayModal = false" class="text-slate-600 hover:text-slate-900 p-1 transition"><i class="fa-solid fa-xmark text-lg"></i></button>
            </div>

            <form action="{{ route('transactions.pay', $hasCompanion ? $bookletTx->id : $transaction->id) }}" method="POST" class="flex flex-col flex-1 overflow-hidden">
                @csrf
                <div class="p-5 overflow-y-auto space-y-3.5 flex-1 touch-scroll">
                    <!-- جۆری مامەڵە بە بارزی لە مۆداڵی پارەدان -->
                    <div class="p-3 rounded-xl border-2 {{ $typeTheme['border'] ?? 'border-emerald-500/80 shadow-emerald-500/20' }} bg-slate-50/95 flex items-center justify-between shadow-lg">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center text-lg {{ $typeTheme['iconBg'] ?? 'bg-emerald-100 text-emerald-700' }} shrink-0">
                                <i class="{{ $typeTheme['icon'] ?? 'fa-solid fa-receipt' }}"></i>
                            </div>
                            <div>
                                <span class="text-[10px] text-slate-600 block font-bold">جۆری مامەڵە:</span>
                                <span class="text-lg font-black text-slate-900">{{ $typeName }}</span>
                            </div>
                        </div>
                        <span class="font-mono text-xs font-black px-2.5 py-1 rounded-lg bg-black/50 text-sky-800 border border-slate-300">
                            #{{ $transaction->barcode }}
                        </span>
                    </div>

                    <!-- کارتی سەرەکی پارەدان (پوخت و ڕوون) -->
                    @if($hasCompanion)
                        <div class="bg-slate-50/80 border border-slate-200 rounded-xl p-3.5 space-y-2.5">
                            <div class="flex items-center justify-between text-xs pb-2 border-b border-slate-200">
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                    <span class="font-bold text-slate-700">مامەڵەی {{ $typeName }}</span>
                                </div>
                                <span class="font-mono text-[11px] text-sky-600 font-bold bg-sky-50 px-2.5 py-0.5 rounded-lg border border-sky-800/50">
                                    {{ $transaction->barcode }}
                                </span>
                            </div>
                            
                            <div class="grid {{ $guarantorPledge ? 'grid-cols-3' : 'grid-cols-2' }} gap-2 text-xs">
                                <div class="bg-white p-2.5 rounded-lg border border-slate-200 flex flex-col justify-between">
                                    <div class="text-[11px] text-slate-600 flex items-center justify-between">
                                        <span>دەرهێنانی دەفتەر:</span>
                                        <span class="font-mono text-[10px] text-slate-500">{{ $bookletTx->barcode }}</span>
                                    </div>
                                    <div class="mt-1 text-left font-mono font-bold text-sky-700 text-sm">
                                        {{ number_format($bookletFee) }} <span class="text-[10px] text-slate-600 font-sans">د.ع</span>
                                    </div>
                                </div>
                                <div class="bg-white p-2.5 rounded-lg border border-slate-200 flex flex-col justify-between">
                                    <div class="text-[11px] text-slate-600 flex items-center justify-between">
                                        <span>بەڵێننامەی یاسایی:</span>
                                        <span class="font-mono text-[10px] text-slate-500">{{ $pledgeTx->barcode }}</span>
                                    </div>
                                    <div class="mt-1 text-left font-mono font-bold text-amber-700 text-sm">
                                        {{ number_format($pledgeFee) }} <span class="text-[10px] text-slate-600 font-sans">د.ع</span>
                                    </div>
                                </div>
                                @if($guarantorPledge)
                                <div class="bg-white p-2.5 rounded-lg border border-indigo-500/40 flex flex-col justify-between">
                                    <div class="text-[11px] text-indigo-700 flex items-center justify-between">
                                        <span>بەڵێننامەی کەفیل:</span>
                                        <span class="font-mono text-[10px] text-slate-500">{{ $guarantorPledge->barcode }}</span>
                                    </div>
                                    <div class="mt-1 text-left font-mono font-bold text-indigo-700 text-sm">
                                        {{ number_format($guarantorFee) }} <span class="text-[10px] text-slate-600 font-sans">د.ع</span>
                                    </div>
                                </div>
                                @endif
                            </div>

                            <!-- کۆی گشتی پارەی وەرگیراو بە گەورەیی -->
                            <div class="bg-gradient-to-l from-emerald-50 to-teal-50 border border-emerald-500/50 rounded-xl p-3 flex items-center justify-between shadow-inner">
                                <div>
                                    <span class="text-xs font-black text-emerald-800 block">کۆی گشتی بۆ وەرگرتن:</span>
                                    <span class="text-[10px] text-emerald-600/80 font-medium">{{ $guarantorPledge ? 'بڕی کۆکراوەی دەفتەر + ۲ بەڵێننامە' : 'بڕی کۆکراوەی هەردوو مامەڵەکە' }}</span>
                                </div>
                                <div class="text-left font-mono">
                                    <span class="text-2xl sm:text-3xl font-black text-emerald-700 tracking-tight">{{ number_format($totalCombinedPay) }}</span>
                                    <span class="text-xs font-bold text-emerald-600 mr-1 font-sans">دیناری عێراقی</span>
                                </div>
                            </div>
                        </div>

                        <!-- ئاختیاری: بڕینی ١ پسوولەی یەکگرتوو بۆ هەموو مامەڵەکان -->
                        <label class="flex items-center justify-between gap-2 p-2.5 rounded-xl bg-emerald-50 border border-emerald-500/30 cursor-pointer hover:bg-emerald-50 transition">
                            <span class="flex items-center gap-2 text-xs font-bold text-emerald-800">
                                <input type="checkbox" name="single_unified_receipt" value="1" x-model="singleUnifiedReceipt"
                                       class="w-4 h-4 rounded border-emerald-500 text-emerald-500 focus:ring-emerald-500 bg-white">
                                <span>بڕینی ١ پسوولەی یەکگرتوو بۆ هەموویان (اختیاری)</span>
                            </span>
                            <span class="text-[10px] text-emerald-600 font-semibold">١ ژمارەی وەسڵ</span>
                        </label>

                        <!-- ژمارەی وەسڵی دەرهێنانی دەفتەر -->
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between text-xs">
                                <label class="font-bold text-sky-700 flex items-center gap-1.5">
                                    <i class="fa-solid fa-receipt text-sky-600"></i>
                                    <span x-text="singleUnifiedReceipt ? 'ژمارەی وەسڵی ٣٧/أ یەکگرتوو (دەفتەر + بەڵێننامەکان)' : 'ژمارەی وەسڵی ۳۷/أ بۆ دەرهێنانی دەفتەر ({{ $bookletTx->barcode }})'">ژمارەی وەسڵی ۳۷/أ بۆ دەرهێنانی دەفتەر ({{ $bookletTx->barcode }})</span>
                                    <span class="text-rose-600">*</span>
                                </label>
                                <span class="text-[11px] font-mono text-sky-600 font-bold bg-sky-50 px-2 py-0.5 rounded border border-sky-800/40"
                                      x-text="singleUnifiedReceipt ? '{{ number_format($totalCombinedPay) }} د.ع' : '{{ number_format($bookletFee) }} د.ع'">
                                    {{ number_format($bookletFee) }} د.ع
                                </span>
                            </div>
                            <input type="text" name="receipt_37a_number" required placeholder="مثلاً: 15222" dir="ltr"
                                   x-model="mainReceipt"
                                   @input="if(!singleUnifiedReceipt) { if(hasLinked) { linkedReceipt = (!isNaN(parseInt(mainReceipt)) ? (parseInt(mainReceipt) + 1) : '') } if(hasGuarantorPledge) { guarantorReceipt = (!isNaN(parseInt(mainReceipt)) ? (parseInt(mainReceipt) + (hasLinked ? 2 : 1)) : '') } }"
                                   class="w-full bg-slate-50 border border-slate-300 focus:border-sky-500 rounded-xl px-3.5 py-2 text-sm text-slate-900 font-mono focus:outline-none focus:ring-1 focus:ring-sky-500 transition">
                        </div>

                        @if($pledgeTx && !$pledgeTx->is_paid)
                        <!-- ژمارەی وەسڵی بەڵێننامەکان (١ وەسڵ بۆ هەردوو بەڵێننامە پێکەوە) -->
                        <div x-show="!singleUnifiedReceipt" class="space-y-1.5 pt-1">
                            <div class="flex items-center justify-between text-xs">
                                <label class="font-bold text-amber-700 flex items-center gap-1.5">
                                    <i class="fa-solid fa-link text-amber-600"></i>
                                    <span>{{ ($guarantorPledge && !$guarantorPledge->is_paid) ? 'ژمارەی وەسڵی ۳۷/أ بۆ هەردوو بەڵێننامە (پێکەوە)' : 'ژمارەی وەسڵی ۳۷/أ بۆ بەڵێننامە (' . $pledgeTx->barcode . ')' }}</span>
                                </label>
                                <span class="text-[11px] font-mono text-amber-600 font-bold bg-amber-50 px-2 py-0.5 rounded border border-amber-800/40">
                                    {{ number_format($pledgeFee + ($guarantorPledge && !$guarantorPledge->is_paid ? $guarantorFee : 0)) }} د.ع
                                </span>
                            </div>
                            <input type="text" name="linked_receipt_37a_number" placeholder="مثلاً: 15223" dir="ltr"
                                   x-model="linkedReceipt"
                                   class="w-full bg-slate-50 border border-amber-500/50 focus:border-amber-400 rounded-xl px-3.5 py-2 text-sm text-amber-800 font-mono focus:outline-none focus:ring-1 focus:ring-amber-400 transition">
                        </div>
                        @endif
                    @else
                        <div class="bg-slate-50/80 border border-slate-200 rounded-xl p-3.5 space-y-2.5">
                            <div class="flex items-center justify-between text-xs pb-1.5 border-b border-slate-200">
                                <span class="font-bold text-slate-700">مامەڵەی {{ $typeName }}</span>
                                <span class="font-mono text-[11px] text-emerald-600 font-bold bg-emerald-50 px-2 py-0.5 rounded border border-emerald-800/50">
                                    {{ $transaction->barcode }}
                                </span>
                            </div>
                            <div class="bg-gradient-to-l from-emerald-50 to-teal-50 border border-emerald-500/50 rounded-xl p-3 flex items-center justify-between">
                                <span class="text-xs font-black text-emerald-800">بڕی پارەی پێویست بۆ وەرگرتن:</span>
                                <div class="text-left font-mono">
                                    <span class="text-2xl font-black text-emerald-700">{{ number_format($transaction->total_pay) }}</span>
                                    <span class="text-xs font-bold text-emerald-600 mr-1 font-sans">دیناری عێراقی</span>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between text-xs">
                                <label class="font-bold text-slate-700">
                                    ژمارەی پسوولەی ۳۷/أ (مامەڵەی سەرەکی) *
                                </label>
                                <span class="text-[11px] font-mono font-bold text-emerald-600">{{ number_format($transaction->total_pay) }} د.ع</span>
                            </div>
                            <input type="text" name="receipt_37a_number" required placeholder="مثلاً: 100234" dir="ltr"
                                   x-model="mainReceipt"
                                   class="w-full bg-slate-50 border border-slate-300 focus:border-emerald-500 rounded-xl px-3.5 py-2 text-sm text-slate-900 font-mono focus:outline-none focus:ring-1 focus:ring-emerald-500 transition">
                        </div>
                    @endif
                </div>

                <!-- Modal Footer (داککراو و هەمیشە دیار لە خوارەوە بەبێ بڕین) -->
                <div class="px-5 py-3.5 bg-slate-50/90 border-t border-slate-200 flex items-center justify-between gap-3 shrink-0">
                    <button type="button" @click="showPayModal = false" class="px-4 py-2.5 bg-slate-100 hover:bg-sky-600 text-slate-900 hover:text-white text-xs font-bold rounded-xl transition">
                        پاشگەزبوونەوە
                    </button>
                    <button type="submit" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-black rounded-xl shadow-lg shadow-emerald-900/40 hover:shadow-emerald-900/60 transition flex items-center gap-2">
                        <i class="fa-solid fa-check text-sm"></i>
                        <span>تۆمار و وەرگرتن</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL: Prompt Official Letter Print after Audit (قۆناغی وردبینی - داوای چاپی نووسراو بۆ دەرهێنان و پووچەڵکردنەوە) (خاڵی ۲) -->
    <div x-show="showAuditPromptModal" x-cloak class="fixed inset-0 bg-slate-50/85 backdrop-blur-md z-50 flex items-center justify-center p-3 sm:p-4 overflow-y-auto">
        <div class="bg-white border-2 border-purple-500/60 rounded-2xl max-w-lg w-full p-5 sm:p-6 space-y-4 shadow-2xl max-h-[90vh] overflow-y-auto touch-scroll" @click.away="showAuditPromptModal = false">
            <div class="flex items-center justify-between border-b border-slate-300 pb-3">
                <h3 class="text-base font-black text-purple-700 flex items-center gap-2">
                    <i class="fa-solid fa-stamp text-purple-600 text-lg"></i>
                    <span>وردبینی مامەڵەکە بە سەرکەوتوویی پەسەندکرا</span>
                </h3>
                <button type="button" @click="showAuditPromptModal = false" class="text-slate-600 hover:text-slate-900 p-1">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <div class="p-4 bg-purple-50 border border-purple-500/40 rounded-xl space-y-2">
                <p class="text-sm font-bold text-slate-900">
                    تۆماری دارایی و وردبینی پەسەندکرا. ئایا دەتەوێت نووسراوە فەرمییەکانی پەیوەندیدار چاپ بکەیت؟
                </p>
                <p class="text-xs text-purple-800/80">
                    دەتوانیت هەر ئێستا نووسراوەکە بکەیتەوە و چاپی بکەیت، یان لە کاتێکی تردا چاپی بکەیت.
                </p>
            </div>

            <div class="space-y-2.5">
                @if((int)$transaction->transaction_type_id === 1)
                    <!-- دەرهێنانی دەفتەر: تەنها نووسراوی ئاگادارکردنەوە / نیشانەی ڕەفتارنەکردن (ڕێگەپێدان) -->
                    <a href="{{ route('transactions.print_restriction', $transaction->id) }}" target="_blank"
                       @click="showAuditPromptModal = false"
                       class="w-full px-4 py-3 bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-black rounded-xl shadow-lg transition flex items-center justify-between">
                        <span class="flex items-center gap-2">
                            <i class="fa-solid fa-file-shield text-base"></i>
                            <span>چاپی نووسراوی دانانی نیشانەی ڕەفتارنەکردن (ڕێگەپێدان)</span>
                        </span>
                        <i class="fa-solid fa-arrow-left"></i>
                    </a>
                @elseif((int)$transaction->transaction_type_id === 5)
                    <!-- پووچەڵکردنەوەی دەفتەر: نووسراوی پووچەڵکردنەوە -->
                    <a href="{{ route('transactions.print_cancellation', $transaction->id) }}" target="_blank"
                       @click="showAuditPromptModal = false"
                       class="w-full px-4 py-3 bg-rose-600 hover:bg-rose-500 text-white text-xs font-black rounded-xl shadow-lg transition flex items-center justify-between">
                        <span class="flex items-center gap-2">
                            <i class="fa-solid fa-file-circle-xmark text-base"></i>
                            <span>چاپی نووسراوی فەرمی پووچەڵکردنەوە</span>
                        </span>
                        <i class="fa-solid fa-arrow-left"></i>
                    </a>
                @endif
            </div>

            <div class="flex justify-end pt-2 border-t border-slate-300">
                <button type="button" @click="showAuditPromptModal = false" class="px-5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 hover:text-slate-900 text-xs font-bold rounded-xl transition">
                    داخستن
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL: Prompt Payment Receipt Print after Cashier Payment (خاڵی گرنگ: مۆداڵی داوای چاپی پسوولەکان دوای پارەدان) -->
    <div x-show="showPaymentPromptModal" x-cloak class="fixed inset-0 bg-slate-50/85 backdrop-blur-md z-50 flex items-center justify-center p-3 sm:p-4 overflow-y-auto">
        <div class="bg-white border-2 border-emerald-500/60 rounded-2xl max-w-lg w-full p-5 sm:p-6 space-y-4 shadow-2xl max-h-[90vh] overflow-y-auto touch-scroll" @click.away="showPaymentPromptModal = false">
            <div class="flex items-center justify-between border-b border-slate-300 pb-3">
                <h3 class="text-base font-black text-emerald-700 flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-emerald-600 text-lg"></i>
                    <span>پارەدانی وەسڵی ۳۷/أ بە سەرکەوتوویی تۆمارکرا</span>
                </h3>
                <button type="button" @click="showPaymentPromptModal = false" class="text-slate-600 hover:text-slate-900 p-1">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <div class="p-4 bg-emerald-50 border border-emerald-500/40 rounded-xl space-y-2">
                <p class="text-sm font-bold text-slate-900">
                    پارەی مامەڵەکە بە سەرکەوتوویی وەرگیرا و ژمارەی پسوولەکان تۆمارکران:
                </p>
                <div class="text-xs text-emerald-800/90 space-y-1 font-mono">
                    @if($hasCompanion)
                        @if($bookletTx && $bookletTx->is_paid)
                            <p>• وەسڵی دەرهێنانی دەفتەر ({{ number_format($bookletFee) }} د.ع): <strong class="text-slate-900">{{ $bookletTx->receipt_37a_number }}</strong></p>
                        @endif
                        @if($pledgeTx && $pledgeTx->is_paid)
                            <p>• وەسڵی بەڵێننامەی دەفتەر ({{ number_format($pledgeFee) }} د.ع): <strong class="text-amber-700">{{ $pledgeTx->receipt_37a_number }}</strong></p>
                        @endif
                        @if($guarantorPledge && $guarantorPledge->is_paid)
                            <p>• وەسڵی بەڵێننامەی کەفیل ({{ number_format($guarantorFee) }} د.ع): <strong class="text-indigo-700">{{ $guarantorPledge->receipt_37a_number }}</strong></p>
                        @endif
                    @else
                        <p>• وەسڵی سەرەکی ({{ $typeName }} - {{ number_format($transaction->total_pay) }} د.ع): <strong class="text-slate-900">{{ $transaction->receipt_37a_number }}</strong></p>
                    @endif
                </div>
            </div>

            @if($hasCompanion && $bookletTx->is_paid && $pledgeTx->is_paid)
                @php $hasPaidGuarantor = ($guarantorPledge && $guarantorPledge->is_paid); @endphp
                <!-- هەڵبژاردنی شێوازی چاپی پسوولەکان: بەجیا یان پێکەوە -->
                <div class="p-4 bg-slate-50 rounded-2xl border-2 border-emerald-500/40 space-y-3.5 shadow-inner">
                    <div class="text-center space-y-0.5">
                        <span class="text-sm font-black text-slate-900 block">چاپی هەردوو پسوولەی ٣٧/أ (دەفتەر + بەڵێننامەکان)</span>
                        <span class="text-[11px] text-slate-600 block">شێوازی چاپی دڵخوازی خۆت دیاری بکە:</span>
                    </div>

                    <div class="space-y-2.5">
                        <!-- هەڵبژاردنی ١: چاپی هەردووکیان پێکەوە -->
                        <div class="space-y-1">
                            <span class="text-[10px] font-bold text-emerald-600 block px-1">بژاردەی یەکەم (پێشنیارکراو):</span>
                            <a href="{{ route('transactions.print_payment_receipt', [$bookletTx->id, 'mode' => 'both']) }}" target="_blank"
                               @click="showPaymentPromptModal = false"
                               class="w-full px-4 py-3 bg-gradient-to-r from-emerald-600 via-teal-600 to-emerald-600 hover:from-emerald-500 hover:to-teal-500 text-white text-xs font-black rounded-xl shadow-lg shadow-emerald-900/40 transition flex items-center justify-between border border-emerald-400/40">
                                <span class="flex items-center gap-2">
                                    <i class="fa-solid fa-copy text-base text-white"></i>
                                    <span>چاپی هەردوو پسوولەکە پێکەوە (۲ پەڕە)</span>
                                </span>
                                <span class="px-2.5 py-1 rounded-lg bg-white/20 border border-white/30 text-[11px] font-bold text-white">{{ $hasPaidGuarantor ? 'دەفتەر + ٢ بەڵێننامە' : 'دەرهێنان + بەڵێننامە' }}</span>
                            </a>
                        </div>

                        <!-- هەڵبژاردنی ٢: چاپی پسوولەکان بەجیا -->
                        <div class="space-y-1 pt-1.5 border-t border-slate-200">
                            <span class="text-[10px] font-bold text-amber-700 block px-1 flex items-center gap-1">
                                <i class="fa-solid fa-scissors text-[9px]"></i>
                                بژاردەی دووەم (چاپی یەکێکیان بەجیا):
                            </span>
                            <div class="grid grid-cols-2 gap-2">
                                <a href="{{ route('transactions.print_payment_receipt', [$bookletTx->id, 'mode' => 'main']) }}" target="_blank"
                                   @click="showPaymentPromptModal = false"
                                   class="px-2.5 py-2.5 bg-slate-100 hover:bg-sky-600 text-sky-800 hover:text-white text-[11px] font-black rounded-xl border border-sky-500/40 transition text-center flex flex-col items-center justify-center gap-0.5 shadow">
                                    <span>وەسڵی دەرهێنان</span>
                                    <span class="text-[10px] text-slate-600 font-mono">{{ number_format($bookletFee) }} د.ع</span>
                                </a>
                                <a href="{{ route('transactions.print_payment_receipt', [$bookletTx->id, 'mode' => 'pledge']) }}" target="_blank"
                                   @click="showPaymentPromptModal = false"
                                   class="px-2.5 py-2.5 bg-amber-50 hover:bg-amber-100 text-amber-700 hover:text-slate-900 text-[11px] font-black rounded-xl border border-amber-500/40 transition text-center flex flex-col items-center justify-center gap-0.5 shadow">
                                    <span>{{ $hasPaidGuarantor ? 'وەسڵی بەڵێننامەکان پێکەوە' : 'وەسڵی بەڵێننامە' }}</span>
                                    <span class="text-[10px] text-amber-800/80 font-mono">{{ number_format($pledgeFee + ($hasPaidGuarantor ? $guarantorFee : 0)) }} د.ع</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <a href="{{ route('transactions.print_payment_receipt', $transaction->id) }}" target="_blank"
                   @click="showPaymentPromptModal = false"
                   class="w-full px-4 py-3 bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-black rounded-xl shadow-lg transition flex items-center justify-between">
                    <span class="flex items-center gap-2">
                        <i class="fa-solid fa-print text-base"></i>
                        <span>چاپی پسوولەی فەرمی ۳۷/أ</span>
                    </span>
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
            @endif

            <div class="flex justify-end pt-2 border-t border-slate-300">
                <button type="button" @click="showPaymentPromptModal = false" class="px-5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 hover:text-slate-900 text-xs font-bold rounded-xl transition">
                    داخستن
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL: Prompt Data Entry Print after Save or Update (خاڵی ۲) -->
    <div x-show="showDataEntryPromptModal" x-cloak class="fixed inset-0 bg-slate-50/85 backdrop-blur-sm z-50 flex items-center justify-center p-3 sm:p-4 overflow-y-auto">
        <div class="bg-white border border-blue-500/50 rounded-2xl max-w-lg w-full p-5 sm:p-6 space-y-4 shadow-2xl max-h-[90vh] overflow-y-auto touch-scroll">
            <div class="flex items-center justify-between border-b border-slate-300 pb-3">
                <h3 class="text-base font-black text-slate-900 flex items-center gap-2">
                    <span class="w-8 h-8 rounded-xl bg-blue-100 text-blue-700 border border-blue-500/30 flex items-center justify-center">
                        <i class="fa-solid fa-file-invoice"></i>
                    </span>
                    <span>چاپی فیشەی داتائەنتەری و بەدواداچوون</span>
                </h3>
                <button type="button" @click="showDataEntryPromptModal = false" class="text-slate-600 hover:text-slate-900 transition">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <div class="p-3 bg-blue-50 border border-blue-500/30 rounded-xl text-blue-800 text-xs font-bold leading-relaxed">
                زانیاری مامەڵەکە بە سەرکەوتوویی تۆمارکرا / ڕاستکرایەوە. دەتوانیت ڕاستەوخۆ فیشەکان چاپ بکەیت:
            </div>

            <div class="space-y-2 pt-1">
                @if($linkedPledge)
                    <a href="{{ route('transactions.print_data_entry', ['transaction' => $transaction->id, 'mode' => 'both']) }}" target="_blank"
                       @click="showDataEntryPromptModal = false"
                       class="w-full px-4 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white text-xs font-black rounded-xl shadow-lg transition flex items-center justify-between">
                        <span class="flex items-center gap-2">
                            <i class="fa-solid fa-print text-base"></i>
                            <span>چاپی هەردوو فیشە (۲ پەڕەی جیا - دەرهێنان + بەڵێننامە)</span>
                        </span>
                        <span class="px-2 py-0.5 rounded bg-black/30 text-[11px] font-mono">۲ پەڕە</span>
                    </a>

                    <div class="grid grid-cols-2 gap-2 pt-1">
                        <a href="{{ route('transactions.print_data_entry', ['transaction' => $transaction->id, 'mode' => 'main']) }}" target="_blank"
                           @click="showDataEntryPromptModal = false"
                           class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-800 text-[11px] font-bold rounded-xl border border-slate-300 transition text-center flex items-center justify-center gap-1.5">
                            <i class="fa-solid fa-file-lines text-sky-600"></i>
                            <span>تەنها فیشەی دەرهێنان</span>
                        </a>
                        <a href="{{ route('transactions.print_data_entry', ['transaction' => $transaction->id, 'mode' => 'pledge']) }}" target="_blank"
                           @click="showDataEntryPromptModal = false"
                           class="px-3 py-2 bg-amber-50 hover:bg-amber-100 text-amber-700 text-[11px] font-bold rounded-xl border border-amber-600/40 transition text-center flex items-center justify-center gap-1.5">
                            <i class="fa-solid fa-file-contract text-amber-600"></i>
                            <span>تەنها فیشەی بەڵێننامە</span>
                        </a>
                    </div>
                @else
                    <a href="{{ route('transactions.print_data_entry', ['transaction' => $transaction->id, 'mode' => 'both']) }}" target="_blank"
                       @click="showDataEntryPromptModal = false"
                       class="w-full px-4 py-3 bg-blue-600 hover:bg-blue-500 text-white text-xs font-black rounded-xl shadow-lg transition flex items-center justify-between">
                        <span class="flex items-center gap-2">
                            <i class="fa-solid fa-print text-base"></i>
                            <span>چاپی فیشەی داتائەنتەری</span>
                        </span>
                        <i class="fa-solid fa-arrow-left"></i>
                    </a>
                @endif
            </div>

            <div class="flex justify-end pt-2 border-t border-slate-300">
                <button type="button" @click="showDataEntryPromptModal = false" class="px-5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 hover:text-slate-900 text-xs font-bold rounded-xl transition">
                    داخستن
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL: Prompt Inspection Print after Estimation Approval -->
    <div x-show="showInspectionPromptModal" x-cloak class="fixed inset-0 bg-slate-50/85 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="bg-white border border-teal-500/50 rounded-2xl max-w-lg w-full p-6 space-y-4 shadow-2xl">
            <div class="flex items-center justify-between border-b border-slate-300 pb-3">
                <h3 class="text-base font-black text-slate-900 flex items-center gap-2">
                    <span class="w-8 h-8 rounded-xl bg-teal-100 text-teal-700 border border-teal-500/30 flex items-center justify-center">
                        <i class="fa-solid fa-file-waveform"></i>
                    </span>
                    <span>چاپی پسوولەی کەشف و خەمڵاندن (تەخمین)</span>
                </h3>
                <button type="button" @click="showInspectionPromptModal = false" class="text-slate-600 hover:text-slate-900 transition">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <div class="p-3 bg-teal-50 border border-teal-500/30 rounded-xl text-teal-800 text-xs font-bold leading-relaxed">
                کەشف و تەخمین بە سەرکەوتوویی پەسەندکرا. دەتوانیت ڕاستەوخۆ پسوولەی کەشف چاپ بکەیت:
            </div>

            <div class="space-y-2 pt-1">
                @if($linkedPledge)
                    <a href="{{ route('transactions.print_receipt', ['transaction' => $transaction->id, 'mode' => 'both']) }}" target="_blank"
                       @click="showInspectionPromptModal = false"
                       class="w-full px-4 py-3 bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-500 hover:to-emerald-500 text-white text-xs font-black rounded-xl shadow-lg transition flex items-center justify-between">
                        <span class="flex items-center gap-2">
                            <i class="fa-solid fa-print text-base"></i>
                            <span>{{ $guarantorPledge ? 'چاپی هەردوو تەخمین (دەفتەر + ٢ بەڵێننامە پێکەوە)' : 'چاپی هەردوو پەڕەی کەشف (۲ پەڕەی جیا - دەرهێنان + بەڵێننامە)' }}</span>
                        </span>
                        <span class="px-2 py-0.5 rounded bg-black/30 text-[11px] font-mono">۲ پەڕە</span>
                    </a>
                    <a href="{{ route('transactions.print_receipt', ['transaction' => $transaction->id, 'mode' => 'unified']) }}" target="_blank"
                       @click="showInspectionPromptModal = false"
                       class="w-full px-4 py-2.5 bg-slate-100 hover:bg-emerald-100 text-emerald-700 hover:text-slate-900 text-xs font-black rounded-xl border border-emerald-500/40 transition flex items-center justify-between">
                        <span class="flex items-center gap-2">
                            <i class="fa-solid fa-layer-group text-emerald-600"></i>
                            <span>چاپی ١ تەخمینی یەکگرتوو (اختیاری - ١ پەڕە)</span>
                        </span>
                        <span class="px-2 py-0.5 rounded bg-black/30 text-[11px] font-mono">١ پەڕە</span>
                    </a>

                    <div class="grid grid-cols-2 gap-2 pt-1">
                        <a href="{{ route('transactions.print_receipt', ['transaction' => $transaction->id, 'mode' => 'main']) }}" target="_blank"
                           @click="showInspectionPromptModal = false"
                           class="px-2.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-800 text-[11px] font-bold rounded-xl border border-slate-300 transition text-center">
                            تەخمینی دەفتەر
                        </a>
                        <a href="{{ route('transactions.print_receipt', ['transaction' => $transaction->id, 'mode' => 'pledge']) }}" target="_blank"
                           @click="showInspectionPromptModal = false"
                           class="px-2.5 py-2 bg-amber-50 hover:bg-amber-100 text-amber-700 text-[11px] font-bold rounded-xl border border-amber-600/40 transition text-center">
                            {{ $guarantorPledge ? 'تەخمینی بەڵێننامەکان پێکەوە' : 'تەخمینی بەڵێننامە' }}
                        </a>
                    </div>
                @else
                    <a href="{{ route('transactions.print_receipt', ['transaction' => $transaction->id, 'mode' => 'both']) }}" target="_blank"
                       @click="showInspectionPromptModal = false"
                       class="w-full px-4 py-3 bg-teal-600 hover:bg-teal-500 text-white text-xs font-black rounded-xl shadow-lg transition flex items-center justify-between">
                        <span class="flex items-center gap-2">
                            <i class="fa-solid fa-print text-base"></i>
                            <span>چاپی پسوولەی کەشف و تەخمین</span>
                        </span>
                        <i class="fa-solid fa-arrow-left"></i>
                    </a>
                @endif
            </div>

            <div class="flex justify-end pt-2 border-t border-slate-300">
                <button type="button" @click="showInspectionPromptModal = false" class="px-5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 hover:text-slate-900 text-xs font-bold rounded-xl transition">
                    داخستن
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL: Prompt Inspection Letter Print after Archive Submit (خاڵی داواکراو: داوای چاپی نووسراوی پشکنین لە کاتی سەبمیتی ئەرشیف) -->
    <div x-show="showArchiveInspectionPromptModal" x-cloak class="fixed inset-0 bg-slate-50/85 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="bg-white border-2 border-sky-500/60 rounded-2xl max-w-lg w-full p-6 space-y-4 shadow-2xl" @click.away="showArchiveInspectionPromptModal = false">
            <div class="flex items-center justify-between border-b border-slate-300 pb-3">
                <h3 class="text-base font-black text-sky-700 flex items-center gap-2">
                    <span class="w-8 h-8 rounded-xl bg-sky-100 text-sky-700 border border-sky-500/30 flex items-center justify-center">
                        <i class="fa-solid fa-file-circle-check"></i>
                    </span>
                    <span>سەبمیتی پشکنین تەواوبوو - چاپی نووسراوی فەرمی</span>
                </h3>
                <button type="button" @click="showArchiveInspectionPromptModal = false" class="text-slate-600 hover:text-slate-900 transition">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <div class="p-3.5 bg-sky-50 border border-sky-500/30 rounded-xl text-sky-800 text-xs font-bold leading-relaxed space-y-1">
                <p>مامەڵەی پشکنین بە سەرکەوتوویی سەبمیت و ئەرشیفکرا.</p>
                <p class="text-[11px] text-sky-700/80 font-normal">تکایە ئێستا نووسراوی فەرمی پشکنین چاپ بکە بۆ ئەوەی ڕەوانەی لایەنی پەیوەندیدار بکرێت:</p>
            </div>

            <div class="space-y-2 pt-1">
                <a href="{{ route('transactions.print_inspection_letter', $transaction->id) }}" target="_blank"
                   @click="showArchiveInspectionPromptModal = false"
                   class="w-full px-4 py-3 bg-sky-600 hover:bg-sky-500 text-white text-xs font-black rounded-xl shadow-lg transition flex items-center justify-between">
                    <span class="flex items-center gap-2">
                        <i class="fa-solid fa-print text-base"></i>
                        <span>چاپی نووسراوی فەرمی پشکنین</span>
                    </span>
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
            </div>

            <div class="flex justify-end pt-2 border-t border-slate-300">
                <button type="button" @click="showArchiveInspectionPromptModal = false" class="px-5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 hover:text-slate-900 text-xs font-bold rounded-xl transition">
                    داخستن
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL: Update / Enter Customs Letter for Cancellation (تۆمارکردن یان دەستکاریکردنی نووسراوی گومرگ) -->
    <div x-show="showCustomsLetterModal" x-cloak class="fixed inset-0 bg-slate-50/80 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="bg-white border border-rose-500/50 rounded-2xl max-w-md w-full p-6 space-y-4 shadow-2xl" @click.away="showCustomsLetterModal = false">
            <div class="flex items-center justify-between border-b border-slate-300 pb-2">
                <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-file-contract text-rose-600"></i>
                    <span>تۆمارکردن / دەستکاریکردنی نووسراوی گومرگ</span>
                </h3>
                <button type="button" @click="showCustomsLetterModal = false" class="text-slate-600 hover:text-slate-900"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <!-- جۆری مامەڵە بە بارزی -->
            <div class="p-3 rounded-xl border-2 {{ $typeTheme['border'] ?? 'border-rose-500/80 shadow-rose-500/20' }} bg-slate-50/90 flex items-center justify-between shadow-lg">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center text-lg {{ $typeTheme['iconBg'] ?? 'bg-rose-100 text-rose-700' }}">
                        <i class="{{ $typeTheme['icon'] ?? 'fa-solid fa-file-contract' }}"></i>
                    </div>
                    <div>
                        <span class="text-[10px] text-slate-600 block font-bold">جۆری مامەڵە:</span>
                        <span class="text-base font-black text-slate-900">{{ $typeName }}</span>
                    </div>
                </div>
                <span class="font-mono text-xs font-black px-2.5 py-1 rounded-lg bg-black/50 text-sky-800 border border-slate-300">
                    #{{ $transaction->barcode }}
                </span>
            </div>

            <form action="{{ route('transactions.update_customs_letter', $transaction->id) }}" method="POST" class="space-y-4">
                @csrf
                <div class="p-3 bg-rose-50 border border-rose-500/30 rounded-xl text-rose-800 text-xs leading-relaxed">
                    ئەم ژمارە و بەروارە لەسەر نووسراوی فەرمی پووچەڵکردنەوە دادەنرێت لە ڕستەی (دوابەدوای نووسراومان ژمارە ... لە ...).
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-800 mb-1">ژمارەی نووسراوی گومرگ *</label>
                    <input type="text" name="no_nusraw_puchal" required
                           value="{{ old('no_nusraw_puchal', $transaction->no_nusraw_puchal ?: $transaction->getResolvedCustomsLetterNumber()) }}"
                           placeholder="نموونە: 29357" dir="ltr"
                           class="w-full bg-slate-50 border border-slate-300 focus:border-rose-400 rounded-xl px-3 py-2 text-xs font-mono font-bold text-slate-900 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-800 mb-1">بەرواری نووسراوی گومرگ *</label>
                    <input type="date" name="date_nusraw_puchal" required
                           value="{{ old('date_nusraw_puchal', $transaction->date_nusraw_puchal?->format('Y-m-d') ?: ($transaction->getResolvedCustomsLetterDate()?->format('Y-m-d') ?: date('Y-m-d'))) }}"
                           class="w-full bg-slate-50 border border-slate-300 focus:border-rose-400 rounded-xl px-3 py-2 text-xs font-mono font-bold text-slate-900 focus:outline-none">
                </div>

                <div class="flex items-center justify-end space-x-2 space-x-reverse pt-2 border-t border-slate-200">
                    <button type="button" @click="showCustomsLetterModal = false" class="px-4 py-2 bg-slate-100 text-slate-600 hover:text-slate-800 text-xs font-bold rounded-xl transition">داخستن</button>
                    <button type="submit" class="px-5 py-2 bg-rose-600 hover:bg-rose-500 text-white text-xs font-bold rounded-xl shadow transition flex items-center gap-1.5">
                        <i class="fa-solid fa-save"></i>
                        <span>پاشەکەوتکردن</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 2: Booklet Number Modal -->
    <div x-show="showBookletModal" x-cloak class="fixed inset-0 bg-slate-50/80 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="bg-white border border-slate-300 rounded-2xl max-w-md w-full p-6 space-y-4 shadow-2xl">
            <div class="flex items-center justify-between border-b border-slate-300 pb-2">
                <h3 class="text-lg font-bold text-slate-900 flex items-center">
                    <i class="fa-solid fa-book-bookmark ml-2 text-blue-600"></i> تۆمارکردنی ژمارەی دەفتەر
                </h3>
                <button type="button" @click="showBookletModal = false" class="text-slate-600 hover:text-slate-900"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <!-- جۆری مامەڵە بە بارزی لە مۆداڵی دەفتەر -->
            <div class="p-3 rounded-xl border-2 {{ $typeTheme['border'] ?? 'border-blue-500/80 shadow-blue-500/20' }} bg-slate-50/90 flex items-center justify-between shadow-lg">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center text-lg {{ $typeTheme['iconBg'] ?? 'bg-blue-100 text-blue-700' }}">
                        <i class="{{ $typeTheme['icon'] ?? 'fa-solid fa-book-bookmark' }}"></i>
                    </div>
                    <div>
                        <span class="text-[10px] text-slate-600 block font-bold">جۆری مامەڵە:</span>
                        <span class="text-base font-black text-slate-900">{{ $typeName }}</span>
                    </div>
                </div>
                <span class="font-mono text-xs font-black px-2.5 py-1 rounded-lg bg-black/50 text-sky-800 border border-slate-300">
                    {{ $transaction->barcode }}
                </span>
            </div>

            <form action="{{ route('transactions.complete_booklet', $transaction->id) }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">ژمارەی سەر دەفتەر *</label>
                    <input type="text" name="booklet_number" required placeholder="مثلاً: DF-554433" dir="ltr"
                           class="w-full bg-slate-100 border border-slate-300 rounded-xl px-3 py-2 text-sm text-slate-900 font-mono focus:border-blue-500 focus:outline-none">
                </div>
                <div class="flex justify-end space-x-2 space-x-reverse pt-2">
                    <button type="button" @click="showBookletModal = false" class="px-4 py-2 bg-slate-100 text-slate-600 hover:text-slate-800 text-xs font-bold rounded-xl">پاشگەزبوونەوە</button>
                    <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold rounded-xl shadow-lg">پەسەندکردن و چاپ</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 3: Cancellation Modal - Admin ONLY (خاڵی ۳) -->
    @if(auth()->check() && auth()->user()->isAdmin())
    <div x-show="showCancelModal" x-cloak class="fixed inset-0 bg-slate-50/80 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="bg-white border border-slate-300 rounded-2xl max-w-md w-full p-6 space-y-4 shadow-2xl">
            <div class="flex items-center justify-between border-b border-slate-300 pb-2">
                <h3 class="text-lg font-bold text-rose-600 flex items-center">
                    <i class="fa-solid fa-ban ml-2"></i> هەڵوەشاندنەوەی مامەڵە (تەنها ئەدمین)
                </h3>
                <button type="button" @click="showCancelModal = false" class="text-slate-600 hover:text-slate-900"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <!-- جۆری مامەڵە بە بارزی -->
            <div class="p-3 rounded-xl border-2 {{ $typeTheme['border'] ?? 'border-rose-500/80 shadow-rose-500/20' }} bg-slate-50/90 flex items-center justify-between shadow-lg">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center text-lg {{ $typeTheme['iconBg'] ?? 'bg-rose-100 text-rose-700' }}">
                        <i class="{{ $typeTheme['icon'] ?? 'fa-solid fa-ban' }}"></i>
                    </div>
                    <div>
                        <span class="text-[10px] text-slate-600 block font-bold">جۆری مامەڵە:</span>
                        <span class="text-base font-black text-slate-900">{{ $typeName }}</span>
                    </div>
                </div>
                <span class="font-mono text-xs font-black px-2.5 py-1 rounded-lg bg-black/50 text-sky-800 border border-slate-300">
                    {{ $transaction->barcode }}
                </span>
            </div>

            <form action="{{ route('transactions.cancel', $transaction->id) }}" method="POST" class="space-y-4">
                @csrf
                @if($hasCompanion || $guarantorPledge)
                <label class="flex items-start gap-2.5 p-3 rounded-xl bg-rose-50 border border-rose-500/30 cursor-pointer">
                    <input type="checkbox" name="cancel_all_linked" value="1" checked class="mt-0.5 w-4 h-4 rounded border-rose-500 text-rose-600 focus:ring-rose-500 bg-white">
                    <span class="text-xs text-rose-800 font-bold leading-relaxed">
                        هەڵوەشاندنەوەی گشتگیر (دەفتەر + بەڵێننامەی هاووڵاتی{{ $guarantorPledge ? ' + بەڵێننامەی کەفیل' : '' }} پێکەوە)
                        <span class="block text-[10px] text-rose-700/80 font-normal mt-0.5">هەر وەسڵێکی ٣٧/أ بڕدرابێت بە شێوەی ئۆتۆماتیکی بلۆک دەکرێت و لە کۆی داهاتی ڕاپۆرتی حسابی لادەبرێت.</span>
                    </span>
                </label>
                @endif
                <div x-data="{ reasonText: '' }">
                    <div class="flex items-center justify-between mb-1">
                        <label class="block text-xs font-semibold text-slate-700">هۆکاری هەڵوەشاندنەوە * <span class="text-[10px] text-amber-600">(لانی کەم ٥ پیت)</span></label>
                        <span class="text-[10px] font-mono" :class="reasonText.trim().length >= 20 ? 'text-emerald-600' : 'text-rose-600'" x-text="reasonText.trim().length + ' / 20'"></span>
                    </div>
                    <textarea name="cancellation_reason" required minlength="5" x-model="reasonText" rows="3" placeholder="هۆکاری هەڵوەشاندنەوە بە وردی بنووسە (نابێت لە ٥ پیت کەمتر بێت)..." class="w-full bg-slate-100 border border-slate-300 rounded-xl px-3 py-2 text-sm text-slate-900"></textarea>
                </div>
                <div class="flex justify-end space-x-2 space-x-reverse pt-2">
                    <button type="button" @click="showCancelModal = false" class="px-4 py-2 bg-slate-100 text-slate-600 hover:text-slate-800 text-xs font-bold rounded-xl">پاشگەزبوونەوە</button>
                    <button type="submit" class="px-5 py-2 bg-rose-600 hover:bg-rose-500 text-white text-xs font-bold rounded-xl shadow-lg">تەئکید و پووچەڵکردنەوە</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL: Admin Correct Official Numbers (ڕاستکردنەوەی ژمارەی وەسڵ و دەفتەر) -->
    <div x-show="showCorrectNumbersModal" x-cloak class="fixed inset-0 bg-slate-50/85 backdrop-blur-sm z-50 flex items-center justify-center p-4 overflow-y-auto">
        <div class="bg-white border border-amber-500/50 rounded-2xl max-w-lg w-full p-6 space-y-4 shadow-2xl text-right">
            <div class="flex items-center justify-between border-b border-slate-300 pb-3">
                <h3 class="text-base font-black text-amber-700 flex items-center gap-2">
                    <i class="fa-solid fa-pen-ruler"></i>
                    <span>ڕاستکردنەوەی ژمارەی فەرمی وەسڵ / دەفتەر (ئەدمین)</span>
                </h3>
                <button type="button" @click="showCorrectNumbersModal = false" class="text-slate-600 hover:text-slate-900"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <div class="p-3 rounded-xl bg-amber-50 border border-amber-500/30 text-[11px] text-amber-800 leading-relaxed">
                ئەم بەشە بۆ ڕاستکردنەوەی هەڵەی تایپی ژمارەی وەسڵی ٣٧/أ یان ژمارەی دەفتەرە دوای چاپکردن، تا گەڕانی نێوان دوو ژمارە لە ڕاپۆرتەکاندا ١٠٠٪ دروست بێت. هەموو گۆڕانکارییەک بە ناوی ئەدمین و هۆکارەوە تۆمار دەکرێت.
            </div>

            <form action="{{ route('transactions.correct_official_numbers', $hasCompanion ? $bookletTx->id : $transaction->id) }}" method="POST" class="space-y-3.5">
                @csrf
                @php
                    $corrMainTx = $hasCompanion ? $bookletTx : $transaction;
                    $corrPledgeReceipt = $pledgeTx?->receipt_37a_number ?? $guarantorPledge?->receipt_37a_number;
                @endphp

                <div>
                    <label class="block text-xs font-bold text-sky-700 mb-1">
                        ژمارەی وەسڵی ٣٧/أ ({{ $hasCompanion ? 'دەرهێنانی دەفتەر' : $typeName }})
                        <span class="text-[10px] text-slate-600 font-mono mr-1">ئێستا: {{ $corrMainTx->receipt_37a_number ?? 'نەبڕدراوە' }}</span>
                    </label>
                    <input type="text" name="new_receipt_37a_number" value="{{ $corrMainTx->receipt_37a_number }}" dir="ltr"
                           placeholder="ژمارەی ڕاستی وەسڵی ٣٧/أ"
                           class="w-full bg-slate-50 border border-slate-300 focus:border-amber-500 rounded-xl px-3.5 py-2 text-sm text-slate-900 font-mono">
                </div>

                @if($hasCompanion || $guarantorPledge)
                <div>
                    <label class="block text-xs font-bold text-amber-700 mb-1">
                        ژمارەی وەسڵی ٣٧/أ (بەڵێننامەکان پێکەوە)
                        <span class="text-[10px] text-slate-600 font-mono mr-1">ئێستا: {{ $corrPledgeReceipt ?? 'نەبڕدراوە' }}</span>
                    </label>
                    <input type="text" name="new_pledge_receipt_37a_number" value="{{ $corrPledgeReceipt }}" dir="ltr"
                           placeholder="ژمارەی ڕاستی وەسڵی بەڵێننامەکان"
                           class="w-full bg-slate-50 border border-slate-300 focus:border-amber-500 rounded-xl px-3.5 py-2 text-sm text-amber-800 font-mono">
                </div>
                @endif

                @if($requiresBooklet)
                <div>
                    <label class="block text-xs font-bold text-indigo-700 mb-1">
                        ژمارەی دەفتەر (Booklet No.)
                        <span class="text-[10px] text-slate-600 font-mono mr-1">ئێستا: {{ $corrMainTx->booklet_number ?? 'نەدراوە' }}</span>
                    </label>
                    <input type="text" name="new_booklet_number" value="{{ $corrMainTx->booklet_number }}" dir="ltr"
                           placeholder="ژمارەی ڕاستی دەفتەر"
                           class="w-full bg-slate-50 border border-slate-300 focus:border-indigo-500 rounded-xl px-3.5 py-2 text-sm text-indigo-800 font-mono">
                </div>
                @endif

                <label class="flex items-start gap-2.5 p-2.5 rounded-xl bg-slate-50/70 border border-slate-200 cursor-pointer">
                    <input type="checkbox" name="block_old_receipt" value="1" class="mt-0.5 w-4 h-4 rounded border-slate-600 text-amber-500 focus:ring-amber-500 bg-white">
                    <span class="text-[11px] text-slate-700 font-bold leading-relaxed">
                        ژمارە کۆنەکەی وەسڵ بخرێتە لیستی بلۆککراوەکان (Blocked)
                        <span class="block text-[10px] text-slate-600 font-normal">تەنها کاتێک چێکی بکە کە وەسڵە کۆنەکە تێکچووبێت و وەسڵێکی نوێت بڕیبێت (بۆ هەڵەی تایپ پێویست ناکات).</span>
                    </span>
                </label>

                <div>
                    <label class="block text-xs font-bold text-slate-800 mb-1">هۆکاری ڕاستکردنەوە (بۆ تۆماری چاودێری) *</label>
                    <textarea name="correction_reason" required rows="2" placeholder="بۆ نموونە: هەڵەی تایپ لە چاپدا، بە قەڵەم و مۆر لەسەر کاغەز ڕاستکراوەتەوە..."
                              class="w-full bg-slate-50 border border-slate-300 focus:border-amber-500 rounded-xl px-3 py-2 text-sm text-slate-900"></textarea>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="showCorrectNumbersModal = false" class="px-4 py-2 bg-slate-100 text-slate-700 hover:text-slate-900 text-xs font-bold rounded-xl">پاشگەزبوونەوە</button>
                    <button type="submit" class="px-5 py-2 bg-amber-600 hover:bg-amber-500 text-white text-xs font-black rounded-xl shadow-lg">پاشەکەوتکردن و تۆماری چاودێری</button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <!-- MODAL 4: Auditor Return Modal -->
    <div x-show="showReturnModal" x-cloak class="fixed inset-0 bg-slate-50/80 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="bg-white border border-slate-300 rounded-2xl max-w-md w-full p-6 space-y-4 shadow-2xl">
            <h3 class="text-base font-bold text-rose-600 flex items-center justify-between border-b border-slate-300 pb-3">
                <span><i class="fa-solid fa-rotate-left ml-2"></i> گەڕاندنەوەی مامەڵە بۆ تەخمین / داتائەنتەری</span>
                <button @click="showReturnModal = false" class="text-slate-600 hover:text-slate-800"><i class="fa-solid fa-xmark"></i></button>
            </h3>

            <!-- جۆری مامەڵە بە بارزی -->
            <div class="p-3 rounded-xl border-2 {{ $typeTheme['border'] ?? 'border-rose-500/80 shadow-rose-500/20' }} bg-slate-50/90 flex items-center justify-between shadow-lg">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center text-lg {{ $typeTheme['iconBg'] ?? 'bg-rose-100 text-rose-700' }}">
                        <i class="{{ $typeTheme['icon'] ?? 'fa-solid fa-ban' }}"></i>
                    </div>
                    <div>
                        <span class="text-[10px] text-slate-600 block font-bold">جۆری مامەڵە:</span>
                        <span class="text-base font-black text-slate-900">{{ $typeName }}</span>
                    </div>
                </div>
                <span class="font-mono text-xs font-black px-2.5 py-1 rounded-lg bg-black/50 text-sky-800 border border-slate-300">
                    {{ $transaction->barcode }}
                </span>
            </div>

            <form action="{{ route('transactions.return', $transaction->id) }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="return_stage" :value="returnStage">

                <!-- ئاگاداری تایبەت بە گەڕاندنەوە لە ستێپی وردبینی (تەنها قۆناغی وردبینی هەڵدەوەشێتەوە، تەخمین پارێزراوە) -->
                <div x-show="returnStage === 'audit' || (!returnStage && {{ $transaction->is_inspected ? 'true' : 'false' }})" class="p-3.5 bg-purple-500/15 border-2 border-purple-500/40 rounded-xl space-y-2 text-purple-800">
                    <div class="font-black flex items-center gap-2 text-purple-700 text-xs">
                        <i class="fa-solid fa-triangle-exclamation text-amber-600 text-sm animate-pulse"></i>
                        <span>ئاگاداری: گەڕاندنەوە لە ستێپی وردبینی</span>
                    </div>
                    <p class="text-[11px] leading-relaxed text-slate-800">
                        ئەم مامەڵەیە لە قۆناغی <strong>وردبینی</strong> دایە. بە گەڕاندنەوەی بۆ داتائەنتەری، 
                        <span class="text-rose-600 font-bold underline">تەنها قۆناغی وردبینی هەڵدەوەشێتەوە</span>، 
                        و <span class="text-emerald-700 font-bold underline">قۆناغی تەخمین وەک خۆی پارێزراو دەبێت</span>. دوای ئەوەی داتائەنتەری هەڵەکە چاک دەکاتەوە، مامەڵەکە ڕاستەوخۆ دەگەڕێتەوە بەردەستی وردبین بۆ پەسەندکردن.
                    </p>
                    <label class="flex items-center gap-2.5 pt-1.5 p-2 bg-white rounded-lg border border-purple-500/30 text-slate-900 font-bold cursor-pointer hover:bg-slate-100 transition">
                        <input type="checkbox" name="confirm_revoke_audit" value="1" required class="w-4 h-4 rounded bg-slate-100 border-purple-500 text-purple-500 focus:ring-0 cursor-pointer">
                        <span class="text-[11px] text-purple-800">بەڵێ، ڕازیم بەس قۆناغی وردبینی هەڵدەوەشێتەوە و تەخمین پارێزراو بێت</span>
                    </label>
                </div>

                <!-- ئاگاداری تایبەت بە گەڕاندنەوە لە ستێپی تەخمین (قۆناغی تەخمین هەڵدەوەشێتەوە) -->
                <div x-show="returnStage === 'inspection' || (!returnStage && !{{ $transaction->is_inspected ? 'true' : 'false' }})" class="p-3.5 bg-amber-500/15 border-2 border-amber-500/40 rounded-xl space-y-2 text-amber-800">
                    <div class="font-black flex items-center gap-2 text-amber-700 text-xs">
                        <i class="fa-solid fa-triangle-exclamation text-amber-600 text-sm animate-pulse"></i>
                        <span>ئاگاداری: گەڕاندنەوە لە ستێپی تەخمین</span>
                    </div>
                    <p class="text-[11px] leading-relaxed text-slate-800">
                        ئەم مامەڵەیە لە قۆناغی <strong>تەخمین</strong> دایە. بە گەڕاندنەوەی بۆ داتائەنتەری، 
                        <span class="text-rose-600 font-bold underline">قۆناغی تەخمین هەڵدەوەشێتەوە</span>، 
                        و پێویستە دوای چاککردنی هەڵەکە لەلایەن داتائەنتەری، دووبارە لە سەرەتاوە تەخمین بۆ بکرێتەوە.
                    </p>
                    <label class="flex items-center gap-2.5 pt-1.5 p-2 bg-white rounded-lg border border-amber-500/30 text-slate-900 font-bold cursor-pointer hover:bg-slate-100 transition">
                        <input type="checkbox" name="confirm_revoke_inspection" value="1" :required="returnStage === 'inspection'" class="w-4 h-4 rounded bg-slate-100 border-amber-500 text-amber-500 focus:ring-0 cursor-pointer">
                        <span class="text-[11px] text-amber-800">بەڵێ، ڕازیم قۆناغی تەخمین هەڵدەوەشێتەوە و دووبارە پەسەند دەکرێتەوە</span>
                    </label>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">تکایە هۆکاری گەڕاندنەوە و هەڵەکە بە ڕوونی بنووسە *</label>
                    <textarea name="return_reason" required rows="3" placeholder="مثلاً: ناوی هاووڵاتی یان ژمارەی شاسی بە هەڵە داخڵکراوە..." 
                              class="w-full bg-slate-100 border border-slate-300 rounded-xl p-3 text-xs text-slate-900 focus:border-rose-500 focus:outline-none"></textarea>
                </div>
                <div class="flex items-center justify-end space-x-2 space-x-reverse pt-2">
                    <button type="button" @click="showReturnModal = false" class="px-4 py-2 bg-slate-100 text-slate-600 hover:text-slate-800 text-xs font-bold rounded-xl">پاشگەزبوونەوە</button>
                    <button type="submit" class="px-5 py-2 bg-rose-600 hover:bg-rose-500 text-white text-xs font-bold rounded-xl shadow-lg">پەسەندکردنی گەڕاندنەوە</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 5: Admin Step Reversion Modal -->
    <div x-show="showRevertModal" x-cloak class="fixed inset-0 bg-slate-50/80 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="bg-white border border-amber-500/50 rounded-2xl max-w-lg w-full p-6 space-y-4 shadow-2xl"
             x-data="{ revertStep: 'payment' }">
            <h3 class="text-base font-bold text-amber-600 flex items-center justify-between border-b border-slate-300 pb-3">
                <span><i class="fa-solid fa-arrow-rotate-left ml-2"></i> هەڵوەشاندنەوە و ڕێکخستنەوەی قۆناغ (Admin Step Reversion)</span>
                <button @click="showRevertModal = false" class="text-slate-600 hover:text-slate-800"><i class="fa-solid fa-xmark"></i></button>
            </h3>

            <!-- جۆری مامەڵە بە بارزی -->
            <div class="p-3 rounded-xl border-2 {{ $typeTheme['border'] ?? 'border-rose-500/80 shadow-rose-500/20' }} bg-slate-50/90 flex items-center justify-between shadow-lg">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center text-lg {{ $typeTheme['iconBg'] ?? 'bg-rose-100 text-rose-700' }}">
                        <i class="{{ $typeTheme['icon'] ?? 'fa-solid fa-ban' }}"></i>
                    </div>
                    <div>
                        <span class="text-[10px] text-slate-600 block font-bold">جۆری مامەڵە:</span>
                        <span class="text-base font-black text-slate-900">{{ $typeName }}</span>
                    </div>
                </div>
                <span class="font-mono text-xs font-black px-2.5 py-1 rounded-lg bg-black/50 text-sky-800 border border-slate-300">
                    {{ $transaction->barcode }}
                </span>
            </div>
            <form action="{{ route('transactions.revert_step', $transaction->id) }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">کام قۆناغ دەتەوێت هەڵبوەشێنیتەوە (Reset)؟ *</label>
                    <select name="step" x-model="revertStep" required class="w-full bg-slate-100 border border-slate-300 rounded-xl px-3 py-2 text-xs text-slate-900 font-bold focus:border-amber-500 focus:outline-none">
                        <option value="payment">١. هەڵوەشاندنەوەی وەسڵ و پارەدان (گەڕاندنەوە بۆ وردبینی & پووچەڵکردنی پسوولەی 37/أ)</option>
                        <option value="booklet">٢. هەڵوەشاندنەوەی دەفتەر (پووچەڵکردن و سڕینەوەی ژمارەی دەفتەر)</option>
                        <option value="audit">٣. هەڵوەشاندنەوەی وردبینی (گەڕاندنەوە بۆ قۆناغی پێشتر)</option>
                        <option value="inspection">٤. هەڵوەشاندنەوەی کەشف و تەخمین (گەڕاندنەوە بۆ سەرەتا)</option>
                        <option value="archive">٥. هەڵوەشاندنەوەی سەبمیت و ئەرشیف (کردنەوەی مامەڵە بۆ چاپی ئاسایی)</option>
                        <option value="all">٦. سەرجەم قۆناغەکان بگەڕێنەرەوە بۆ سەرەتا (داتائەنتەری)</option>
                    </select>
                </div>

                <!-- Input for Receipt 37-A when reverting payment -->
                <div x-show="revertStep === 'payment'" class="p-3 bg-amber-500/10 border border-amber-500/30 rounded-xl space-y-1.5">
                    <label class="block text-xs font-bold text-amber-700">
                        <i class="fa-solid fa-receipt ml-1"></i> ژمارەی پسوولەی ۳۷/أ بۆ هەڵوەشاندنەوە *
                    </label>
                    <input type="text" name="receipt_number" :required="revertStep === 'payment'"
                           value="{{ $transaction->receipt_37a_number }}"
                           placeholder="ژمارەی پسوولەی ۳۷/أ بنووسە..."
                           class="w-full bg-slate-100 border border-amber-500/50 rounded-xl px-3 py-2 text-xs font-mono text-amber-800 focus:border-amber-400 focus:outline-none">
                    <p class="text-[11px] text-amber-600/90 leading-relaxed">
                        * ئەم ژمارە پسوولەیە پووچەڵ (بلۆک) دەکرێت و جارێکی تر لە سیستەم بەکارناهێنرێتەوە.
                    </p>
                </div>

                <!-- Input for Booklet Number when reverting booklet -->
                <div x-show="revertStep === 'booklet'" class="p-3 bg-blue-500/10 border border-blue-500/30 rounded-xl space-y-1.5">
                    <label class="block text-xs font-bold text-blue-700">
                        <i class="fa-solid fa-passport ml-1"></i> ژمارەی دەفتەر بۆ هەڵوەشاندنەوە *
                    </label>
                    <input type="text" name="booklet_number" :required="revertStep === 'booklet'"
                           value="{{ $transaction->booklet_number }}"
                           placeholder="ژمارەی دەفتەر بنووسە..."
                           class="w-full bg-slate-100 border border-blue-500/50 rounded-xl px-3 py-2 text-xs font-mono text-blue-800 focus:border-blue-400 focus:outline-none">
                    <p class="text-[11px] text-blue-600/90 leading-relaxed">
                        * ژمارەی ئەم دەفتەرە لەسەر مامەڵەکە دەسڕێتەوە و پووچەڵ دەکرێتەوە.
                    </p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">هۆکاری هەڵوەشاندنەوە و تێبینی ئەدمین *</label>
                    <textarea name="reversion_reason" required rows="3" placeholder="تکایە هۆکاری هەڵوەشاندنەوە بە ڕوونی بنووسە..." 
                              class="w-full bg-slate-100 border border-slate-300 rounded-xl p-3 text-xs text-slate-900 focus:border-amber-500 focus:outline-none"></textarea>
                </div>

                <!-- Info Notice Box -->
                <div class="p-2.5 bg-slate-100/80 border border-slate-300 rounded-xl text-[11px] text-slate-700 space-y-1">
                    <div class="flex items-center gap-1.5 text-amber-700 font-bold">
                        <i class="fa-solid fa-triangle-exclamation"></i> تێبینییە یاسایی و کارگێڕییەکان:
                    </div>
                    <ul class="list-disc list-inside space-y-0.5 text-slate-700">
                        <li x-show="revertStep === 'payment'">لە کاتی هەڵوەشاندنەوەی پارەدان، <strong>قۆناغی وردبینی چالاک دەبێتەوە</strong> بۆ سەرلەنوێ وردبینیکردن.</li>
                        <li x-show="revertStep === 'booklet'">لە کاتی هەڵوەشاندنەوەی دەفتەر، ژمارەی دەفتەر دەسڕێتەوە و ئامادە دەبێتەوە بۆ پێدانی دەفتەری نوێ.</li>
                        @if($transaction->is_submitted)
                            <li class="text-rose-700 font-bold">ئەم مامەڵەیە پێشتر سەبمیت کراوە؛ بە هەڵوەشاندنەوەی ئەم قۆناغە دەبێت لە کۆتاییدا <strong>سەرلەنوێ سەبمیت بکرێتەوە</strong>.</li>
                        @endif
                    </ul>
                </div>

                <div class="flex items-center justify-end space-x-2 space-x-reverse pt-2">
                    <button type="button" @click="showRevertModal = false" class="px-4 py-2 bg-slate-100 text-slate-600 hover:text-slate-800 text-xs font-bold rounded-xl">پاشگەزبوونەوە</button>
                    <button type="submit" class="px-5 py-2 bg-amber-600 hover:bg-amber-500 text-white text-xs font-bold rounded-xl shadow-lg">پەسەندکردن و هەڵوەشاندنەوە</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL: Admin Delete Transaction Confirmation Modal (سڕینەوەی مامەڵە بۆ ئەدمین) -->
    @if(auth()->check() && auth()->user()->isAdmin())
    <div x-show="showDeleteModal" x-cloak class="fixed inset-0 bg-slate-50/85 backdrop-blur-md z-[120] flex items-center justify-center p-4">
        <div class="bg-white border-2 border-rose-500/80 rounded-2xl max-w-md w-full p-6 space-y-4 shadow-2xl text-right ring-4 ring-rose-500/20" @click.away="showDeleteModal = false">
            <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                <h3 class="text-base font-bold text-rose-600 flex items-center gap-2">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span>سڕینەوەی مامەڵە (تەنها ئەدمین)</span>
                </h3>
                <button @click="showDeleteModal = false" class="text-slate-600 hover:text-slate-800">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- جۆری مامەڵە بە بارزی -->
            <div class="p-3 rounded-xl border-2 {{ $typeTheme['border'] ?? 'border-rose-500/80 shadow-rose-500/20' }} bg-slate-50/90 flex items-center justify-between shadow-lg">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center text-lg {{ $typeTheme['iconBg'] ?? 'bg-rose-100 text-rose-700' }}">
                        <i class="{{ $typeTheme['icon'] ?? 'fa-solid fa-trash-can' }}"></i>
                    </div>
                    <div>
                        <span class="text-[10px] text-slate-600 block font-bold">جۆری مامەڵە:</span>
                        <span class="text-base font-black text-slate-900">{{ $typeName }}</span>
                    </div>
                </div>
                <span class="font-mono text-xs font-black px-2.5 py-1 rounded-lg bg-black/50 text-sky-800 border border-slate-300">
                    #{{ $transaction->barcode }}
                </span>
            </div>

            <div class="p-3.5 bg-rose-50 border border-rose-500/40 rounded-xl space-y-2.5 text-xs">
                @if($hasCompanion)
                    <div class="text-rose-800 font-bold leading-relaxed flex items-center gap-1.5">
                        <i class="fa-solid fa-link text-amber-600"></i>
                        <span>ئەم مامەڵەیە دەرهێنان و بەڵێننامەی پێکەوەییە (۲ لە ۱)!</span>
                    </div>
                    <div class="p-3 bg-amber-500/10 border border-amber-500/40 rounded-xl space-y-2 text-xs text-amber-800">
                        <p class="text-[11px] font-bold leading-relaxed">
                            بە سڕینەوەی ئەم مامەڵەیە، <strong>هەردوو مامەڵەکە پێکەوە دەسڕدرێنەوە</strong>:
                        </p>
                        <div class="space-y-1.5 font-mono text-xs">
                            <div class="flex items-center justify-between p-2 bg-slate-50/80 rounded-lg border border-slate-200">
                                <span class="text-sky-700 font-bold">١. دەرهێنانی دەفتەر:</span>
                                <span class="text-slate-900 font-black bg-sky-50 border border-sky-600/40 px-2 py-0.5 rounded">{{ $bookletTx->barcode }}</span>
                            </div>
                            <div class="flex items-center justify-between p-2 bg-slate-50/80 rounded-lg border border-slate-200">
                                <span class="text-amber-700 font-bold">٢. بەڵێننامەی یاسایی:</span>
                                <span class="text-slate-900 font-black bg-amber-50 border border-amber-600/40 px-2 py-0.5 rounded">{{ $pledgeTx->barcode }}</span>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="text-rose-800 font-bold leading-relaxed">
                        ئایا دڵنیایت لە سڕینەوەی ئەم مامەڵەیە؟ ئەگەر بە هەڵە تۆمارکرابێت یان پێویست نەبێت لێرەوە دەسڕدرێتەوە.
                    </div>
                    <div class="text-slate-700 font-mono text-[11px] bg-slate-50/80 p-2.5 rounded-lg border border-slate-200 space-y-1">
                        <div>بارکۆد: <strong class="text-sky-600">{{ $transaction->barcode }}</strong></div>
                        <div>هاووڵاتی: <strong class="text-slate-900">{{ $transaction->visitor_name }}</strong></div>
                        <div>تابلۆ: <strong class="text-amber-600">{{ $transaction->plate_number }}</strong></div>
                        <div>جۆری مامەڵە: <strong class="text-slate-800">{{ $typeName }}</strong></div>
                    </div>
                @endif
                <p class="text-slate-600 text-[11px] leading-relaxed">
                    تێبینی: ئەم مامەڵەیە دەخرێتە ئەرشیفی سڕدراوەکان (تەنەکەخۆڵ) و لە هەموو لیستەکان نامێنێت.
                </p>
            </div>

            <form action="{{ route('transactions.destroy', $transaction->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" @click="showDeleteModal = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">
                        پاشگەزبوونەوە
                    </button>
                    <button type="submit" class="px-5 py-2 bg-rose-600 hover:bg-rose-500 text-white text-xs font-bold rounded-xl shadow-lg shadow-rose-600/30 transition flex items-center gap-1.5">
                        <i class="fa-solid fa-trash-can"></i>
                        <span>{{ $hasCompanion ? 'بەڵێ، هەردوو مامەڵەکە بسڕەوە' : 'بەڵێ، مامەڵەکە بسڕەوە' }}</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <!-- MODAL 6: Auditor Verification Confirmation Modal (پەسەندکردنی وردبینی) -->
    <div x-show="showAuditModal" x-cloak class="fixed inset-0 bg-slate-50/85 backdrop-blur-md z-50 flex items-center justify-center p-3 sm:p-5 overflow-y-auto">
        <div class="bg-white border-2 border-purple-500/80 rounded-3xl max-w-5xl w-full p-5 sm:p-6 space-y-5 shadow-2xl text-right overflow-y-auto max-h-[90vh] touch-scroll ring-4 ring-purple-500/20" @click.away="showAuditModal = false">
            
            <!-- سەردێڕ و دوگمەی داخستن -->
            <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-10 h-10 rounded-xl bg-purple-100 text-purple-700 border border-purple-500/40 flex items-center justify-center text-lg">
                        <i class="fa-solid fa-clipboard-check"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-black text-slate-900">فۆرمی پەسەندکردن و وردبینی مامەڵە</h3>
                        <p class="text-xs text-slate-600">وردبینی وردی زانیارییەکانی هاووڵاتی و ئۆتۆمبێل پێش وەرگرتنی رسومات</p>
                    </div>
                </div>
                <button @click="showAuditModal = false" class="text-slate-600 hover:text-slate-900 p-1 rounded-lg bg-slate-100">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <!-- سەرەوەی فۆرمەکە: جۆری مامەڵە بە گەورەیی و ڕوونی -->
            <div class="p-3.5 rounded-2xl border-2 {{ $typeTheme['border'] ?? 'border-purple-500/80 shadow-purple-500/20' }} bg-slate-50/95 shadow-lg flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl flex items-center justify-center text-xl {{ $typeTheme['iconBg'] ?? 'bg-purple-100 text-purple-700' }} shrink-0">
                        <i class="{{ $typeTheme['icon'] ?? 'fa-solid fa-clipboard-check' }}"></i>
                    </div>
                    <div>
                        <span class="text-[11px] text-slate-600 block font-bold">جۆری مامەڵە:</span>
                        <span class="text-lg sm:text-xl font-black text-slate-900">{{ $typeName }}</span>
                    </div>
                </div>

                <div class="flex items-center gap-2.5 flex-wrap">
                    <span class="font-mono text-sm font-black text-sky-600 bg-white px-3 py-1.5 rounded-xl border border-slate-300">
                        #{{ $transaction->barcode }}
                    </span>
                    <div class="text-xs bg-emerald-50 border border-emerald-500/50 px-3 py-1.5 rounded-xl text-left">
                        <span class="text-slate-700 font-bold">کۆی بڕی پارەی پەسەندکراو:</span>
                        <strong class="font-mono text-emerald-600 text-base font-black mr-1">{{ number_format($auditCombinedPay) }} دینار</strong>
                        @if($linkedPledge)
                            <span class="text-[11px] text-slate-600 block font-normal">(دەفتەر: {{ number_format($transaction->total_pay) }} + بەڵێننامە: {{ number_format($linkedPledge->total_pay) }})</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- ئاگاداری ونبوونی دەفتەر لە مۆدالی وردبینی -->
            @if($transaction->is_booklet_lost || !empty($transaction->lost_letter_number))
            <div class="bg-gradient-to-r from-amber-50 via-amber-100 to-amber-50 border-2 border-amber-500 rounded-xl p-3 sm:p-3.5 shadow-xl flex items-start gap-3 text-amber-800 ring-2 ring-amber-500/30">
                <div class="w-9 h-9 rounded-lg bg-amber-500 text-slate-950 flex items-center justify-center text-lg font-black shrink-0 shadow">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <div class="flex-1 space-y-0.5">
                    <div class="flex items-center justify-between flex-wrap gap-2">
                        <h4 class="text-xs sm:text-sm font-black text-amber-700 flex items-center gap-2">
                            <span>ئاگاداری بۆ وردبین: دەفتەری ئەم مامەڵەیە ونبووە!</span>
                        </h4>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-amber-500 text-slate-950">
                            دەفتەری ونبوو
                        </span>
                    </div>
                    <p class="text-[11px] font-bold text-slate-900 leading-relaxed">
                        ئاماژە بە ونبوونی دەفتەری ئۆتۆمبێلی ناوبراو، پاڵپشت بە نووسراوی 
                        <span class="text-amber-700 font-black underline">{{ $transaction->lost_directorate_name ?: 'بەڕێوەبەرایەتی ونبووەکان' }}</span>
                        ژمارە ( <span class="font-mono text-white text-xs font-black px-1.5 py-0.2 bg-black/40 rounded border border-amber-500/40">{{ $transaction->lost_letter_number ?: '-' }}</span> ) 
                        لە ڕێکەوتی ( <span class="font-mono text-white text-xs font-black px-1.5 py-0.2 bg-black/40 rounded border border-amber-500/40">{{ $transaction->lost_letter_date ? $transaction->lost_letter_date->format('Y-m-d') : '-' }}</span> ).
                    </p>
                </div>
            </div>
            @endif

            <!-- دابەشکردنی ناوەوە: زۆربەی زانیارییەکان لە لایەک (ڕاست) و بڕیاری وردبینی لە لایەکەی تر (چەپ) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start text-xs">
                
                <!-- لای ڕاست (7 لە 12): زۆربەی ئەو زانیارییانەی دەبینرێت -->
                <div class="lg:col-span-7 bg-slate-50/70 border border-slate-200 rounded-2xl p-4 space-y-3.5">
                    
                    <!-- ژمارەی شاسی دیار -->
                    <div class="bg-white border-2 border-sky-500/60 p-2.5 rounded-xl flex items-center justify-between">
                        <div>
                            <span class="text-[10px] text-sky-600 font-bold block">ژمارەی شاسی (VIN):</span>
                            <span class="font-mono text-sm sm:text-base font-black text-slate-900 tracking-widest select-all uppercase">{{ $transaction->chassis_number }}</span>
                        </div>
                        <button type="button" onclick="navigator.clipboard.writeText('{{ $transaction->chassis_number }}');" class="text-[10px] bg-sky-100 text-sky-800 px-2 py-1 rounded border border-sky-500/40 hover:bg-sky-500/30">
                            کۆپی
                        </button>
                    </div>

                    <!-- خشتەی زانیاری ئۆتۆمبێل -->
                    <div class="grid grid-cols-2 gap-2">
                        <div class="bg-white p-2 rounded-xl border border-slate-200">
                            <span class="text-slate-600 text-[10px] block">تابلۆ:</span>
                            <strong class="font-mono text-slate-900 text-xs block" dir="ltr">{{ $transaction->plate_number }}</strong>
                            <span class="text-[10px] text-slate-600 font-bold">({{ $transaction->plateType->clean_kurdish_name ?? $transaction->plateType->name_kurdish ?? 'تایبەت' }})</span>
                        </div>
                        <div class="bg-white p-2 rounded-xl border border-slate-200">
                            <span class="text-slate-600 text-[10px] block">مارکە:</span>
                            <strong class="text-slate-900 text-xs block">{{ $transaction->carMake->name_kurdish ?? '-' }}</strong>
                            <span class="text-[10px] font-mono text-slate-600">({{ $transaction->carMake->name_english ?? '-' }})</span>
                        </div>
                        <div class="bg-white p-2 rounded-xl border border-slate-200">
                            <span class="text-slate-600 text-[10px] block">مۆدێل و بستۆن:</span>
                            <strong class="text-slate-900 text-xs block">{{ $transaction->model_year }} ({{ $transaction->piston_count }} Piston)</strong>
                        </div>
                        <div class="bg-white p-2 rounded-xl border border-slate-200">
                            <span class="text-slate-600 text-[10px] block">ڕەنگ:</span>
                            <strong class="text-slate-900 text-xs block">{{ $transaction->carColor->name_kurdish ?? '-' }} ({{ $transaction->carColor->name_english ?? '-' }})</strong>
                        </div>
                        <div class="bg-white p-2 rounded-xl border border-slate-200">
                            <span class="text-slate-600 text-[10px] block">ماوەی ساڵانە:</span>
                            <strong class="text-amber-700 text-xs block">{{ $transaction->num_years ?? 1 }} ساڵ</strong>
                        </div>
                        <div class="bg-white p-2 rounded-xl border border-slate-200">
                            <span class="text-slate-600 text-[10px] block">ژمارەی ساڵانە:</span>
                            <strong class="font-mono text-slate-900 text-xs block">{{ $transaction->salana_number ?: 'نییە' }}</strong>
                        </div>
                    </div>

                    <!-- زانیاری هاووڵاتی و شۆفێر -->
                    <div class="pt-2 border-t border-slate-200 space-y-2">
                        <div class="flex justify-between items-center bg-white p-2 rounded-xl border border-slate-200">
                            <span class="text-slate-600">هاووڵاتی:</span>
                            <span class="text-slate-900 font-bold">{{ $transaction->visitor_name }} @if($transaction->visitor_name_eng) ({{ $transaction->visitor_name_eng }}) @endif</span>
                        </div>
                        <div class="flex justify-between items-center bg-white p-2 rounded-xl border border-slate-200">
                            <span class="text-slate-600">مۆبایل و پاسپۆرت:</span>
                            <span class="font-mono text-emerald-600 font-bold" dir="ltr">{{ $transaction->phone_number ?: '-' }} | پ: {{ $transaction->passport_number ?: '-' }}</span>
                        </div>
                        @if($transaction->second_driver_name)
                        <div class="flex justify-between items-center bg-white p-2 rounded-xl border border-slate-200">
                            <span class="text-slate-600">شۆفێری دووەم:</span>
                            <span class="text-slate-800">{{ $transaction->second_driver_name }}</span>
                        </div>
                        @endif
                        @if($transaction->has_guarantor || $transaction->guarantor_name)
                        <div class="bg-indigo-50 p-2.5 rounded-xl border border-indigo-500/50 space-y-1">
                            <div class="flex items-center justify-between text-indigo-700 font-black">
                                <span><i class="fa-solid fa-user-shield ml-1"></i> کەفیل (دانیشتووی: {{ $transaction->citizen_country ?: '-' }})</span>
                                @if($guarantorPledge)
                                    <span class="font-mono text-[10px] bg-indigo-100 px-2 py-0.5 rounded">{{ $guarantorPledge->barcode }}</span>
                                @endif
                            </div>
                            <div class="text-slate-900 font-bold">{{ $transaction->guarantor_name ?: '-' }}</div>
                            <div class="text-[11px] font-mono text-indigo-800" dir="ltr">{{ $transaction->guarantor_phone ?: '-' }} | پ: {{ $transaction->guarantor_passport_number ?: '-' }}</div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- لای چەپ (5 لە 12): بڕیاری وردبینی و پەسەندکردن -->
                <div class="lg:col-span-5 bg-slate-50/90 border border-purple-500/40 rounded-2xl p-4 space-y-4">
                    
                    <!-- وردەکاری تەواوی ڕسوومات بۆ وردبینی -->
                    <div class="bg-white p-3 rounded-xl border border-slate-200 space-y-2 text-[11px]">
                        <div class="font-black text-purple-700 border-b border-slate-200 pb-1">وردەکاری هەموو تێچووەکان:</div>
                        <div class="space-y-1">
                            <div class="flex justify-between"><span class="text-slate-600">ڕەسمی ساڵانە ({{ $transaction->num_years ?? 1 }} ساڵ):</span><strong class="font-mono text-slate-800">{{ number_format($transaction->pay_amount_years ?? 0) }} د.ع</strong></div>
                            <div class="flex justify-between"><span class="text-slate-600">اجور کەشف ({{ $transaction->is_bus ? 'پاس' : 'ئۆتۆمبێل' }}):</span><strong class="font-mono text-teal-700">{{ number_format($transaction->pay_inspection ?? 0) }} د.ع</strong></div>
                            <div class="flex justify-between"><span class="text-slate-600">پوولی گومرگ:</span><strong class="font-mono text-indigo-700">{{ number_format($transaction->pay_stamp ?? 0) }} د.ع</strong></div>
                            <div class="flex justify-between"><span class="text-slate-600">فۆڕمی گومرگ:</span><strong class="font-mono text-violet-300">{{ number_format($transaction->pay_form ?? 0) }} د.ع</strong></div>
                            @if(($transaction->pay_fine ?? 0) > 0)
                                <div class="flex justify-between"><span class="text-rose-600">سزا (غەرامە):</span><strong class="font-mono text-rose-600">{{ number_format($transaction->pay_fine) }} د.ع</strong></div>
                            @endif
                        </div>
                        @if($linkedPledge)
                        <div class="pt-1.5 border-t border-slate-200 space-y-1">
                            <div class="font-bold text-amber-700">بەڵێننامەی دەفتەر:</div>
                            <div class="flex justify-between"><span class="text-slate-600">ڕەسمی تەسدیق:</span><strong class="font-mono text-amber-800">{{ number_format($linkedPledge->pay_amount_years ?? 0) }} د.ع</strong></div>
                            <div class="flex justify-between"><span class="text-slate-600">ڕەسمی پوول + فۆڕم:</span><strong class="font-mono text-amber-800">{{ number_format(($linkedPledge->pay_stamp ?? 0) + ($linkedPledge->pay_form ?? 0)) }} د.ع</strong></div>
                        </div>
                        @endif
                        @if($guarantorPledge)
                        <div class="pt-1.5 border-t border-slate-200 space-y-1">
                            <div class="flex justify-between"><span class="text-indigo-700 font-bold">ڕەسمی تەسدیقی بەڵێننامەی کەفیل:</span><strong class="font-mono text-indigo-700">{{ number_format($guarantorPledge->total_pay) }} د.ع</strong></div>
                        </div>
                        @endif
                        <div class="pt-1.5 border-t border-slate-300 flex justify-between items-center text-xs">
                            <span class="text-emerald-800 font-bold">کۆی گشتی:</span>
                            <strong class="font-mono text-emerald-600 text-sm font-black">{{ number_format($totalCombinedPay) }} د.ع</strong>
                        </div>
                    </div>

                    @if($transaction->is_booklet_lost || !empty($transaction->lost_letter_number))
                    <div class="bg-amber-100 border-2 border-amber-500/60 rounded-xl p-2.5 text-xs font-bold text-amber-800 flex items-center gap-2">
                        <i class="fa-solid fa-triangle-exclamation text-amber-600 text-base shrink-0"></i>
                        <div class="leading-tight">
                            <span class="font-black text-amber-700 block">دەفتەری ئەم مامەڵەیە ونبووە:</span>
                            <span class="text-[11px] font-mono text-slate-800">نووسراوی ژمارە {{ $transaction->lost_letter_number ?? '-' }} لە {{ $transaction->lost_letter_date ? $transaction->lost_letter_date->format('Y-m-d') : '-' }}</span>
                        </div>
                    </div>
                    @endif

                    <!-- فۆرمی پەسەندکردنی کۆتایی -->
                    <form action="{{ route('transactions.audit', $transaction->id) }}" method="POST" class="space-y-3">
                        @csrf
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label class="text-[11px] font-bold text-slate-700">
                                    دووپاتکردنەوەی بڕی پارەکە: *
                                </label>
                                <button type="button" @click="confirmAuditAmount = expectedAuditAmount" class="text-[10px] text-purple-600 hover:text-purple-700 font-bold hover:underline">
                                    خۆکار پڕی بکەوە ({{ number_format($auditCombinedPay) }})
                                </button>
                            </div>
                            <input type="text" 
                                   name="confirm_total_pay" 
                                   x-model="confirmAuditAmount" 
                                   placeholder="نموونە: {{ number_format($auditCombinedPay) }}" 
                                   required 
                                   autocomplete="off"
                                   class="w-full bg-slate-50 border border-slate-300 focus:border-purple-500 rounded-xl px-3 py-2 text-sm font-bold text-slate-900 text-center tracking-wider focus:outline-none focus:ring-2 focus:ring-purple-500/20" />

                            <template x-if="confirmAuditAmount.length > 0 && confirmAuditAmount.replace(/\D/g, '') !== expectedAuditAmount && confirmAuditAmount.replace(/\D/g, '') !== expectedSingleAuditAmount">
                                <p class="text-[10px] text-rose-600 font-bold mt-1.5 flex items-center gap-1">
                                    <i class="fa-solid fa-circle-exclamation"></i>
                                    بڕی پارەکە یەکسان نییە ({{ number_format($auditCombinedPay) }} دینار)
                                </p>
                            </template>
                        </div>

                        <div class="space-y-2 pt-1">
                            <button type="submit" 
                                    :disabled="confirmAuditAmount.length > 0 && confirmAuditAmount.replace(/\D/g, '') !== expectedAuditAmount && confirmAuditAmount.replace(/\D/g, '') !== expectedSingleAuditAmount"
                                    class="w-full py-2.5 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-500 hover:to-indigo-500 text-white font-black text-xs rounded-xl shadow-lg shadow-purple-600/30 transition flex items-center justify-center gap-1.5 disabled:opacity-50 disabled:cursor-not-allowed">
                                <i class="fa-solid fa-clipboard-check"></i>
                                <span>پەسەندکردنی کۆتایی وردبینی</span>
                            </button>

                            <button type="button" @click="returnStage = 'audit'; showAuditModal = false; showReturnModal = true;" class="w-full py-2 bg-rose-50 hover:bg-rose-100 border border-rose-600/50 text-rose-700 font-bold text-xs rounded-xl transition flex items-center justify-center gap-1">
                                <i class="fa-solid fa-rotate-left"></i>
                                <span>گەڕاندنەوە بۆ تەخمین (هەڵەی زانیاری)</span>
                            </button>
                        </div>
                    </form>

                </div>

            </div>

        </div>
    </div>

    <!-- MODAL 7: Submit & Archive Modal (سەبمیت و ئەرشیفکردنی مامەڵە) -->
    <div x-show="showSubmitModal" x-cloak class="fixed inset-0 bg-slate-50/80 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="bg-white border border-indigo-500/50 rounded-2xl max-w-lg w-full p-6 space-y-5 shadow-2xl" @click.away="showSubmitModal = false">
            <div class="flex items-center justify-between border-b border-slate-300 pb-3">
                <h3 class="text-base font-black text-indigo-600 flex items-center">
                    <i class="fa-solid fa-box-archive ml-2 text-lg"></i>
                    سەبمیت و ئەرشیفکردنی مامەڵە (قۆناغی کۆتایی)
                </h3>
                <button @click="showSubmitModal = false" class="text-slate-600 hover:text-slate-800 p-1">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <!-- جۆری مامەڵە بە بارزی لە مۆداڵی سەبمیت و ئەرشیف -->
            <div class="p-3.5 rounded-xl border-2 {{ $typeTheme['border'] ?? 'border-indigo-500/80 shadow-indigo-500/20' }} bg-slate-50/90 flex items-center justify-between shadow-lg">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center text-lg {{ $typeTheme['iconBg'] ?? 'bg-indigo-100 text-indigo-700' }}">
                        <i class="{{ $typeTheme['icon'] ?? 'fa-solid fa-box-archive' }}"></i>
                    </div>
                    <div>
                        <span class="text-[10px] text-slate-600 block font-bold">جۆری مامەڵە:</span>
                        <span class="text-lg font-black text-slate-900">{{ $typeName }}</span>
                    </div>
                </div>
                <span class="font-mono text-xs font-black px-2.5 py-1 rounded-lg bg-black/50 text-sky-800 border border-slate-300">
                    {{ $transaction->barcode }}
                </span>
            </div>

            <!-- Transaction Summary -->
            <div class="bg-slate-100/80 border border-slate-300 rounded-xl p-3.5 space-y-2 text-xs">
                <div class="flex justify-between items-center">
                    <span class="text-slate-600">ناوی هاووڵاتی:</span>
                    <span class="text-slate-900 font-bold text-sm">{{ $transaction->visitor_name }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-slate-600">ژمارەی تابلۆ:</span>
                    <span class="font-mono text-sky-600 font-bold" dir="ltr">{{ $transaction->plate_number }}</span>
                </div>
                @if($transaction->booklet_number)
                    <div class="flex justify-between items-center">
                        <span class="text-slate-600">ژمارەی دەفتەر:</span>
                        <span class="font-mono text-emerald-700 font-bold">{{ $transaction->booklet_number }}</span>
                    </div>
                @endif
            </div>

            <form action="{{ route('transactions.submit', $transaction->id) }}" method="POST" class="space-y-4">
                @csrf

                @if(in_array((int)$transaction->transaction_type_id, [1, 2, 3, 4, 7]))
                    <!-- Types 1, 2, 3, 4, 7: Box file number and Customs Letter are MANDATORY -->
                    <div class="p-4 bg-indigo-50 border border-indigo-500/40 rounded-xl space-y-3">
                        <div class="flex items-center gap-2 text-indigo-700 text-xs font-bold">
                            <i class="fa-solid fa-box-archive text-base"></i>
                            <span>تایبەت بە [{{ $typeName }}]: داخڵکردنی ژمارەی بۆکس و نووسراوی گومرگ (ئیجبارییە)</span>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-800 mb-1.5">
                                ژمارەی بۆکسی ئەرشیف (Box File Number) *
                            </label>
                            <input type="number" name="NO_boxfile" required min="1"
                                   value="{{ old('NO_boxfile', $transaction->NO_boxfile) }}"
                                   placeholder="نموونە: 125" dir="ltr"
                                   class="w-full bg-slate-50 border border-indigo-500/60 focus:border-indigo-400 rounded-xl px-3.5 py-2.5 text-sm font-mono font-bold text-slate-900 text-center tracking-wider focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 pt-2 border-t border-indigo-500/30">
                            <div>
                                <label class="block text-xs font-bold text-slate-800 mb-1">ژمارەی نووسراوی گومرگ *</label>
                                <input type="text" name="no_nusraw_gumrg" required
                                       value="{{ old('no_nusraw_gumrg', $transaction->no_nusraw_gumrg ?: (in_array((int)$transaction->transaction_type_id, [2, 3, 4, 7]) ? $transaction->getResolvedCustomsLetterNumber() : '')) }}"
                                       placeholder="نموونە: 29357" dir="ltr"
                                       class="w-full bg-slate-50 border border-indigo-500/60 focus:border-indigo-400 rounded-xl px-3 py-2 text-xs font-mono font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-800 mb-1">بەرواری نووسراوی گومرگ *</label>
                                <input type="date" name="date_nusraw_gumrg" required
                                       value="{{ old('date_nusraw_gumrg', $transaction->date_nusraw_gumrg?->format('Y-m-d') ?? (in_array((int)$transaction->transaction_type_id, [2, 3, 4, 7]) ? $transaction->getResolvedCustomsLetterDate()?->format('Y-m-d') : null) ?? ($transaction->start_date ? $transaction->start_date->format('Y-m-d') : ($transaction->transaction_date ? $transaction->transaction_date->format('Y-m-d') : date('Y-m-d')))) }}"
                                       class="w-full bg-slate-50 border border-indigo-500/60 focus:border-indigo-400 rounded-xl px-3 py-2 text-xs font-mono font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
                            </div>
                        </div>
                    </div>
                @elseif((int)$transaction->transaction_type_id === 5)
                    <!-- Type 5: پووچەڵکردنەوەی دەفتەر -> نووسراوی گومرگ و بەروار و بۆکسی پووچەڵ -->
                    <div class="p-4 bg-rose-50 border border-rose-500/40 rounded-xl space-y-3">
                        <div class="flex items-center gap-2 text-rose-700 text-xs font-bold">
                            <i class="fa-solid fa-file-contract text-base"></i>
                            <span>تایبەت بە [پووچەڵکردنەوەی دەفتەر]: زانیاری نووسراوی گومرگ و بۆکسی پووچەڵ بنووسە</span>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-slate-800 mb-1">ژمارەی نووسراوی گومرگ *</label>
                                <input type="text" name="no_nusraw_puchal" required
                                       value="{{ old('no_nusraw_puchal', $transaction->no_nusraw_puchal ?: $transaction->getResolvedCustomsLetterNumber()) }}"
                                       placeholder="ژمارەی فەرمی نووسراو" dir="ltr"
                                       class="w-full bg-slate-50 border border-rose-500/60 focus:border-rose-400 rounded-xl px-3 py-2 text-xs font-mono font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-rose-500/30">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-800 mb-1">بەرواری نووسراوی گومرگ *</label>
                                <input type="date" name="date_nusraw_puchal" required
                                       value="{{ old('date_nusraw_puchal', $transaction->date_nusraw_puchal?->format('Y-m-d') ?: ($transaction->getResolvedCustomsLetterDate()?->format('Y-m-d') ?: date('Y-m-d'))) }}"
                                       class="w-full bg-slate-50 border border-rose-500/60 focus:border-rose-400 rounded-xl px-3 py-2 text-xs font-mono font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-rose-500/30">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-800 mb-1">ژمارەی بۆکسی پووچەڵ (Box File Cancellation) *</label>
                            <input type="number" name="NO_boxfile_puchal" required min="1"
                                   value="{{ old('NO_boxfile_puchal', $transaction->NO_boxfile_puchal) }}"
                                   placeholder="نموونە: 48" dir="ltr"
                                   class="w-full bg-slate-50 border border-rose-500/60 focus:border-rose-400 rounded-xl px-3.5 py-2 text-xs font-mono font-bold text-slate-900 text-center tracking-wider focus:outline-none focus:ring-2 focus:ring-rose-500/30">
                        </div>
                    </div>
                @else
                    <!-- Other types (Pledge 6, Inspection 8): Box file number is NOT required (خاڵی ٥: ژمارەی بۆکسی ناوێت) -->
                    <div class="p-4 bg-slate-100/80 border border-slate-300 rounded-xl space-y-3">
                        <p class="text-xs text-slate-700">سەرجەم قۆناغەکانی ئەم مامەڵەیە تەواو بوون. بۆ ئەم جۆرە مامەڵەیە داخڵکردنی ژمارەی بۆکس ئیجباری نییە:</p>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">ژمارەی بۆکس (ئارەزوومەندانە)</label>
                            <input type="number" name="NO_boxfile" min="1"
                                   value="{{ old('NO_boxfile', $transaction->NO_boxfile) }}"
                                   placeholder="ژمارەی بۆکس (ئەگەر پێویست بوو)..." dir="ltr"
                                   class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2 text-xs font-mono font-bold text-slate-900 text-center focus:outline-none">
                        </div>
                    </div>
                @endif

                @if((int)$transaction->transaction_type_id === 8 || ($transaction->transactionType && str_contains($transaction->transactionType->name_kurdish, 'پشکنین')))
                    <div class="p-3 bg-sky-500/10 border border-sky-500/30 rounded-xl text-sky-800 text-xs font-semibold flex items-center gap-2">
                        <i class="fa-solid fa-file-circle-check text-sky-600 text-sm"></i>
                        <span>تێبینی: دوای پەسەندکردن و سەبمیت، داوای چاپی نووسراوی فەرمی پشکنینت لێدەکرێت.</span>
                    </div>
                @endif

                <div class="p-3 bg-amber-500/10 border border-amber-500/30 rounded-xl text-[11px] text-amber-800 flex items-center gap-2">
                    <i class="fa-solid fa-circle-info text-amber-600 text-sm"></i>
                    <span>تێبینی: دوای ئەنجامدانی سەبمیت، مامەڵەکە ئەرشیف دەبێت و چاپەکان تەنها لە دەسەڵاتی ئەدمین دەمێننەوە.</span>
                </div>

                <div class="flex items-center justify-end space-x-2 space-x-reverse pt-2">
                    <button type="button" @click="showSubmitModal = false" class="px-4 py-2 bg-slate-100 text-slate-600 hover:text-slate-800 text-xs font-bold rounded-xl transition">پاشگەزبوونەوە</button>
                    <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold rounded-xl shadow-lg shadow-indigo-600/30 transition flex items-center gap-1.5">
                        <i class="fa-solid fa-check"></i>
                        <span>پەسەندکردن و سەبمیتکردنی کۆتایی</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Sticky Bottom Action Bar for Easy Employee Operations (هەڵواسراوی خێرای قۆناغەکان بۆ کارمەندان) -->
    <div class="fixed bottom-[60px] md:bottom-0 inset-x-0 z-[39] md:z-40 bg-slate-50/95 backdrop-blur-xl border-t border-slate-200 px-3 sm:px-5 py-2 sm:py-2.5 shadow-[0_-12px_30px_-8px_rgba(0,0,0,0.45)]">
        <div class="max-w-[1600px] mx-auto flex flex-wrap lg:flex-nowrap items-center justify-between gap-2.5">
            <!-- لای ڕاست: کورتەی مامەڵە و ناسنامە -->
            <div class="hidden md:flex items-center gap-2 min-w-0">
                <span class="font-mono font-black text-sky-600 bg-white px-2.5 py-1.5 rounded-lg border border-slate-200 text-xs whitespace-nowrap shrink-0">
                    <i class="fa-solid fa-barcode text-[10px] ml-1 text-sky-500"></i>{{ $transaction->barcode }}
                </span>

                <span class="px-2.5 py-1.5 rounded-lg text-xs font-black border flex items-center gap-1.5 whitespace-nowrap shrink-0 {{ $typeTheme['pill'] ?? 'bg-indigo-500/15 text-indigo-800 border-indigo-500/30' }}" title="جۆری مامەڵە">
                    <i class="{{ $typeTheme['icon'] ?? 'fa-solid fa-folder-open text-indigo-600' }} text-[10px]"></i>
                    <span>{{ $typeName }}</span>
                </span>

                <div class="shrink-0">
                    <x-vehicle-plate :plate="$transaction->plate_number" :type="$transaction->plateType" size="sm" />
                </div>

                <div class="hidden xl:flex items-center gap-1.5 text-xs text-slate-700 min-w-0 max-w-[220px] pr-1">
                    <span class="font-black text-slate-900 truncate">{{ $transaction->visitor_name }}</span>
                </div>
            </div>

            <!-- ناوەڕاست: دۆخی قۆناغی ئێستا و بڕی پارە -->
            <div class="hidden md:flex items-center gap-2 shrink-0">
                @if($isCancelled)
                    <span class="px-2.5 py-1.5 rounded-lg text-xs font-bold bg-rose-100 text-rose-800 border border-rose-500/30 flex items-center gap-1.5 whitespace-nowrap">
                        <i class="fa-solid fa-ban"></i> مامەڵە هەڵوەشاوەتەوە
                    </span>
                @elseif($isSubmitted)
                    <span class="px-2.5 py-1.5 rounded-lg text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-500/30 flex items-center gap-1.5 whitespace-nowrap">
                        <i class="fa-solid fa-circle-check"></i> تەواوبوو و ئەرشیفکراوە
                    </span>
                @else
                    <span class="px-2.5 py-1.5 rounded-lg text-xs font-bold bg-sky-500/15 text-sky-800 border border-sky-500/30 flex items-center gap-1.5 whitespace-nowrap">
                        <span class="w-2 h-2 rounded-full bg-sky-400 animate-ping shrink-0"></span>
                        <span>قۆناغ: <strong class="text-slate-900">{{ $transaction->getCurrentStageName() }}</strong></span>
                    </span>
                @endif

                <span class="px-2.5 py-1.5 bg-white text-emerald-600 border border-emerald-500/30 rounded-lg text-xs font-mono font-black whitespace-nowrap">
                    {{ number_format($totalCombinedPay) }} د.ع
                </span>
            </div>

            <!-- لای چەپ: بەتنە سەرەکییەکانی کارکردن بەپێی قۆناغ و دەسەڵاتی کارمەند -->
            <div class="flex items-center gap-1.5 w-full lg:w-auto justify-end flex-wrap sm:flex-nowrap shrink-0">
                @if(!$isCancelled)
                    <!-- 1. کەشف و تەخمین (Inspector / Admin) -->
                    @if(!$transaction->is_inspected && (auth()->user()->isAdmin() || auth()->user()->hasPermission('transactions.inspect')))
                        <form action="{{ route('transactions.inspect', $transaction->id) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="px-3.5 py-1.5 bg-orange-600 hover:bg-orange-500 text-white text-xs font-black rounded-xl shadow-lg shadow-orange-600/25 transition flex items-center gap-1.5 whitespace-nowrap">
                                <i class="fa-solid fa-magnifying-glass"></i>
                                <span>پەسەندکردنی تەخمین</span>
                            </button>
                        </form>
                        @if(auth()->user()->isAdmin() || auth()->user()->hasPermission('transactions.return') || auth()->user()->hasPermission('transactions.inspect'))
                            <button type="button" @click="returnStage = 'inspection'; showReturnModal = true" class="px-3 py-1.5 bg-rose-600/90 hover:bg-rose-600 text-white text-xs font-bold rounded-xl transition flex items-center gap-1 whitespace-nowrap">
                                <i class="fa-solid fa-rotate-left"></i> گەڕاندنەوە
                            </button>
                        @endif
                    @endif

                    <!-- 3. گەڕاندنەوە لە قۆناغی وردبینی (تەنها لە بارەی خوارەوە) -->
                    @if($transaction->is_inspected && !$transaction->is_audited && (auth()->user()->isAdmin() || auth()->user()->hasPermission('transactions.return') || auth()->user()->hasPermission('transactions.audit')))
                        <button type="button" @click="returnStage = 'audit'; showReturnModal = true" class="px-3 py-1.5 bg-rose-600/90 hover:bg-rose-600 text-white text-xs font-bold rounded-xl transition flex items-center gap-1 whitespace-nowrap">
                            <i class="fa-solid fa-rotate-left"></i> گەڕاندنەوە
                        </button>
                    @endif

                    <!-- 4. وەرگرتنی پارە و وەسڵی ۳۷/أ (Cashier / Admin) -->
                    @if($transaction->is_audited && !$transaction->is_paid && (auth()->user()->isAdmin() || auth()->user()->hasPermission('transactions.pay')))
                        <button type="button" @click="showPayModal = true" class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-black rounded-xl shadow-lg shadow-emerald-600/25 transition flex items-center gap-1.5 whitespace-nowrap">
                            <i class="fa-solid fa-receipt"></i>
                            <span>وەرگرتنی پارە (۳۷/أ)</span>
                        </button>
                    @endif
                    @if($transaction->is_audited && !$transaction->is_paid && (auth()->user()->isAdmin() || auth()->user()->hasPermission('transactions.return') || auth()->user()->hasPermission('transactions.audit')))
                        <button type="button" @click="returnStage = 'audit'; showReturnModal = true" class="px-3 py-1.5 bg-rose-600/90 hover:bg-rose-600 text-white text-xs font-bold rounded-xl transition flex items-center gap-1 shadow whitespace-nowrap">
                            <i class="fa-solid fa-rotate-left"></i> گەڕاندنەوە بەهۆی هەڵە
                        </button>
                    @endif

                    <!-- 6. تۆمارکردنی دەفتەر (هاوتەریب لەگەڵ پارەدان دوای وردبینی) -->
                    @if($requiresBooklet && !in_array($typeId, [5, 6, 8]) && $transaction->is_audited && (!$transaction->is_booklet_completed || empty($transaction->booklet_number)) && (auth()->user()->isAdmin() || auth()->user()->hasPermission('transactions.complete_booklet')))
                        <button type="button" @click="showBookletModal = true" class="px-3.5 py-1.5 bg-blue-600 hover:bg-blue-500 text-white text-xs font-black rounded-xl shadow-lg shadow-blue-600/25 transition flex items-center gap-1.5 whitespace-nowrap">
                            <i class="fa-solid fa-book-bookmark"></i>
                            <span>تۆمارکردنی دەفتەر</span>
                        </button>
                    @endif

                    <!-- 8. سەبمیت و ئەرشیف -->
                    @if($isArchiverOrAdmin && $canSubmitThisType && $transaction->is_paid && (!$requiresBooklet || $transaction->is_booklet_completed))
                        @if(!$transaction->is_submitted)
                            <button type="button" @click="showSubmitModal = true" class="px-3.5 py-1.5 bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-black rounded-xl shadow-lg shadow-indigo-600/25 transition flex items-center gap-1.5 whitespace-nowrap">
                                <i class="fa-solid fa-box-archive"></i>
                                <span>سەبمیت و ئەرشیف</span>
                            </button>
                        @else
                            <button type="button" @click="showSubmitModal = true" class="px-3 py-1.5 bg-slate-100 text-indigo-700 hover:text-slate-900 border border-indigo-500/40 text-xs font-bold rounded-xl transition flex items-center gap-1 whitespace-nowrap">
                                <i class="fa-solid fa-pen-to-square"></i>
                                <span>دەستکاری ئەرشیف</span>
                            </button>
                        @endif
                    @endif
                @endif

                <!-- Scroll to Top button -->
                <button type="button" onclick="window.scrollTo({ top: 0, behavior: 'smooth' })" class="w-8 h-8 flex items-center justify-center bg-slate-100 hover:bg-sky-600 text-slate-700 hover:text-white rounded-xl border border-slate-300 text-xs transition shrink-0" title="بڕۆ بۆ سەرەوە">
                    <i class="fa-solid fa-arrow-up"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL: Stage Order Guard / Parallel Booklet Notice -->
    <div x-show="showStageOrderModal" x-cloak
         x-transition.opacity.duration.200ms
         class="fixed inset-0 bg-slate-900/45 backdrop-blur-sm z-[160] flex items-center justify-center p-4">
        <div x-show="showStageOrderModal"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95 translate-y-2"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             @click.away="showStageOrderModal = false"
             class="bg-white rounded-3xl max-w-md w-full overflow-hidden shadow-2xl text-right border"
             :class="stageOrderIsParallelBooklet ? 'border-indigo-200 ring-4 ring-indigo-500/10' : 'border-amber-200 ring-4 ring-amber-500/10'">

            <!-- Top Accent Bar -->
            <div class="h-1.5 w-full" :class="stageOrderIsParallelBooklet ? 'bg-gradient-to-l from-indigo-500 via-sky-500 to-emerald-500' : 'bg-gradient-to-l from-amber-500 via-orange-500 to-amber-400'"></div>

            <div class="p-6 space-y-5">
                <!-- Header -->
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-2xl flex items-center justify-center shrink-0 border shadow-sm"
                             :class="stageOrderIsParallelBooklet ? 'bg-indigo-50 border-indigo-200 text-indigo-600' : 'bg-amber-50 border-amber-200 text-amber-600'">
                            <i class="fa-solid text-lg" :class="stageOrderIsParallelBooklet ? 'fa-code-branch' : 'fa-triangle-exclamation'"></i>
                        </div>
                        <div>
                            <h3 class="text-base font-black text-slate-900 leading-tight"
                                x-text="stageOrderIsParallelBooklet ? 'ئاگاداری هاوتەریب (پێش پارەدان)' : 'ئاگاداری ڕیزبەندی قۆناغەکان'"></h3>
                            <p class="text-[11px] font-semibold mt-0.5"
                               :class="stageOrderIsParallelBooklet ? 'text-indigo-600' : 'text-amber-600'"
                               x-text="stageOrderIsParallelBooklet ? 'دەتوانیت ئامادەی بکەیت، بەڵام هێشتا پارە نەدراوە' : 'پێویستە سەرەتا قۆناغی پێشوو تەواو بکرێت'"></p>
                        </div>
                    </div>
                    <button type="button" @click="showStageOrderModal = false"
                            class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-slate-800 flex items-center justify-center transition cursor-pointer shrink-0">
                        <i class="fa-solid fa-xmark text-sm"></i>
                    </button>
                </div>

                <!-- Parallel Booklet View (Audited, Not Paid Yet) -->
                <template x-if="stageOrderIsParallelBooklet">
                    <div class="space-y-4">
                        <!-- Mini Visual Stepper -->
                        <div class="grid grid-cols-3 gap-2 text-center bg-slate-50 border border-slate-200 rounded-2xl p-3">
                            <div class="space-y-1">
                                <div class="w-7 h-7 mx-auto rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center text-xs font-black">
                                    <i class="fa-solid fa-check"></i>
                                </div>
                                <span class="block text-[10px] font-bold text-slate-700">کەشف و وردبینی</span>
                            </div>
                            <div class="space-y-1">
                                <div class="w-7 h-7 mx-auto rounded-full bg-amber-100 text-amber-700 border border-amber-300 flex items-center justify-center text-xs font-black animate-pulse">
                                    <i class="fa-solid fa-clock"></i>
                                </div>
                                <span class="block text-[10px] font-bold text-amber-700">پارەدان (چاوەڕوانە)</span>
                            </div>
                            <div class="space-y-1">
                                <div class="w-7 h-7 mx-auto rounded-full bg-indigo-600 text-white flex items-center justify-center text-xs font-black shadow-sm shadow-indigo-500/30">
                                    <i class="fa-solid fa-book"></i>
                                </div>
                                <span class="block text-[10px] font-bold text-indigo-700">چاپی دەفتەر</span>
                            </div>
                        </div>

                        <div class="p-3.5 rounded-2xl bg-indigo-50/70 border border-indigo-200 text-xs text-slate-700 leading-relaxed font-semibold space-y-1.5">
                            <p>
                                ئەم مامەڵەیە لە ئێستادا لە بەشی <strong class="text-amber-700">وەسڵ و پارەدان (خەزنە)</strong> چاوەڕوانی پارەدانە.
                            </p>
                            <p class="text-[11px] text-slate-600">
                                <i class="fa-solid fa-circle-info text-indigo-500 ml-1"></i>
                                بۆ خێراکردنی کاری هاووڵاتی دەتوانیت پێشوەختە دەفتەرەکە ئامادە بکەیت، بەڵام <strong>پێش ڕادەستکردن</strong> دڵنیابەرەوە کە پسوولەی پارەدان بڕدرابێت.
                            </p>
                        </div>
                    </div>
                </template>

                <!-- Strict Stage Order Warning (All Other Stages) -->
                <template x-if="!stageOrderIsParallelBooklet">
                    <div class="space-y-3.5">
                        <p class="text-xs font-bold text-slate-600 text-center" x-show="stageOrderAttempted">
                            ئەم مامەڵەیە هێشتا نەگەیشتووەتە قۆناغی (<strong class="text-slate-900" x-text="stageOrderAttempted"></strong>)
                        </p>

                        <div class="p-4 rounded-2xl bg-amber-50/80 border border-amber-200 flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-white border border-amber-300 text-amber-600 flex items-center justify-center shrink-0 shadow-sm">
                                <i class="fa-solid fa-arrow-left text-sm"></i>
                            </div>
                            <div class="min-w-0">
                                <span class="text-[10px] font-bold text-amber-700/90 block">لە ئێستادا سەرەی ئەم بەشەیە:</span>
                                <span class="text-sm font-black text-slate-900 block truncate" x-text="stageOrderCurrentSection"></span>
                            </div>
                        </div>

                        <p class="text-[11px] font-semibold text-slate-500 leading-relaxed text-center px-2">
                            تکایە پێش هەر کارێک دەبێت <strong class="text-slate-800" x-text="stageOrderCurrentSection"></strong> کارەکەی خۆی تەواو بکات، پاشان مامەڵەکە دەگوازرێتەوە بۆ قۆناغەکانی دواتر.
                        </p>
                    </div>
                </template>

                <!-- Dismiss Button -->
                <button type="button" @click="showStageOrderModal = false"
                        class="w-full py-2.5 text-white font-black text-xs rounded-xl shadow-lg transition active:scale-[0.98] cursor-pointer flex items-center justify-center gap-2"
                        :class="stageOrderIsParallelBooklet ? 'bg-gradient-to-l from-indigo-600 to-sky-600 hover:from-indigo-500 hover:to-sky-500 shadow-indigo-500/25' : 'bg-gradient-to-l from-amber-600 to-orange-500 hover:from-amber-500 hover:to-orange-400 shadow-amber-500/25'">
                    <i class="fa-solid fa-check"></i>
                    <span>باشە، تێگەیشتم</span>
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL: Legal Block / Admin Alert Popup on Screen -->
    @if($activeLegalBlocks->count() > 0)
    <div x-show="showLegalAlertPopup" x-cloak class="fixed inset-0 bg-slate-50/85 backdrop-blur-md z-[170] flex items-center justify-center p-4">
        <div class="bg-white dark:bg-white border-2 border-rose-500 rounded-2xl max-w-lg w-full p-6 space-y-4 shadow-2xl text-right ring-4 ring-rose-500/25" @click.away="showLegalAlertPopup = false">
            <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-200 pb-3">
                <h3 class="text-base font-black text-rose-600 dark:text-rose-600 flex items-center gap-2">
                    <i class="fa-solid fa-shield-exclamation text-lg"></i>
                    <span>ئاگاداری فەرمی ئەدمین لەسەر ئەم ئۆتۆمبێلە / هاووڵاتییە!</span>
                </h3>
                <button type="button" @click="showLegalAlertPopup = false" class="text-slate-600 hover:text-slate-800"><i class="fa-solid fa-xmark text-lg"></i></button>
            </div>
            <div class="space-y-2.5 text-xs">
                @foreach($activeLegalBlocks as $lb)
                    <div class="p-3.5 rounded-xl border-2 {{ $lb->block_type === 'block' ? 'bg-rose-50 dark:bg-rose-50 border-rose-500/70 text-rose-900 dark:text-rose-800' : 'bg-amber-50 dark:bg-amber-50 border-amber-500/70 text-amber-900 dark:text-amber-900' }} space-y-1">
                        <div class="font-black text-sm">{{ $lb->block_type === 'block' ? '⛔ ڕاگرتنی یاسایی (بلۆک)' : '⚠️ تێبینی ئاگادارکردنەوە' }}</div>
                        <p class="font-bold leading-relaxed">{{ $lb->reason }}</p>
                        <div class="text-[10px] opacity-80">لەلایەن: {{ $lb->created_by }} ({{ $lb->created_at?->format('Y-m-d') }})</div>
                    </div>
                @endforeach
            </div>
            <button type="button" @click="showLegalAlertPopup = false" class="w-full py-2.5 bg-rose-600 hover:bg-rose-500 text-white font-black text-xs rounded-xl shadow-lg cursor-pointer">
                تێگەیشتم (داخستن)
            </button>
        </div>
    </div>
    @endif

    <!-- MODAL: Admin Create Legal Block / Alert -->
    @if(auth()->check() && auth()->user()->isAdmin())
    <div x-show="showLegalBlockModal" x-cloak class="fixed inset-0 bg-slate-50/85 backdrop-blur-md z-[175] flex items-center justify-center p-4">
        <form action="{{ route('legal_blocks.store') }}" method="POST" class="bg-white dark:bg-white border-2 border-rose-500/80 rounded-2xl max-w-lg w-full p-6 space-y-4 shadow-2xl text-right" @click.away="showLegalBlockModal = false">
            @csrf
            <input type="hidden" name="transaction_id" value="{{ $transaction->id }}">
            <input type="hidden" name="chassis_number" value="{{ $transaction->chassis_number }}">
            <input type="hidden" name="plate_number" value="{{ $transaction->plate_number }}">
            <input type="hidden" name="visitor_name" value="{{ $transaction->visitor_name }}">
            <input type="hidden" name="phone_number" value="{{ $transaction->phone_number }}">
            <input type="hidden" name="passport_number" value="{{ $transaction->passport_number }}">

            <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-200 pb-3">
                <h3 class="text-base font-black text-rose-600 dark:text-rose-600 flex items-center gap-2">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span>دانانی ڕاگرتنی یاسایی / تێبینی ئەدمین</span>
                </h3>
                <button type="button" @click="showLegalBlockModal = false" class="text-slate-600 hover:text-slate-800"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <div class="p-3 rounded-xl bg-slate-100 dark:bg-slate-50 border border-slate-200 dark:border-slate-200 text-xs space-y-1">
                <div>هاووڵاتی: <strong class="text-slate-900 dark:text-slate-900">{{ $transaction->visitor_name }}</strong></div>
                <div>ئۆتۆمبێل: <strong class="font-mono text-sky-600 dark:text-sky-600">{{ $transaction->plate_number }} | {{ $transaction->chassis_number }}</strong></div>
            </div>

            <div class="space-y-3 text-xs">
                <div>
                    <label class="block font-bold text-slate-700 dark:text-slate-700 mb-1">جۆری ڕێکار *</label>
                    <select name="block_type" class="w-full bg-slate-50 dark:bg-slate-50 border border-slate-300 dark:border-slate-300 rounded-xl px-3 py-2 font-bold text-slate-900 dark:text-slate-900">
                        <option value="block">ڕاگرتنی تەواو (قەدەغەکردنی دەفتەر و مامەڵەی نوێ)</option>
                        <option value="alert">تەنها تێبینی و ئاگادارکردنەوە لەسەر شاشە</option>
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-slate-700 dark:text-slate-700 mb-1">هۆکار / تێبینی ئەدمین *</label>
                    <textarea name="reason" rows="3" required placeholder="هۆکاری یاسایی یان تێبینی بنووسە کە پێش هەر کارێک بێتە سەر شاشە..." class="w-full bg-slate-50 dark:bg-slate-50 border border-slate-300 dark:border-slate-300 rounded-xl p-3 text-slate-900 dark:text-slate-900"></textarea>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-200 dark:border-slate-200">
                <button type="button" @click="showLegalBlockModal = false" class="px-4 py-2 bg-slate-200 dark:bg-slate-100 text-slate-700 dark:text-slate-700 text-xs font-bold rounded-xl">پاشگەزبوونەوە</button>
                <button type="submit" class="px-5 py-2 bg-rose-600 hover:bg-rose-500 text-white text-xs font-black rounded-xl shadow-lg cursor-pointer">پاشەکەوتکردن</button>
            </div>
        </form>
    </div>
    @endif
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        JsBarcode("#showBarcodeSvg", "{{ $transaction->barcode }}", {
            format: "CODE128",
            lineColor: "#000",
            width: 1.4,
            height: 26,
            displayValue: false
        });
    });
</script>
@endsection
