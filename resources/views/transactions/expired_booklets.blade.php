@extends('layouts.app')

@section('content')
<div class="space-y-6" x-data="{
    selectedIds: [],
    selectAll: false,
    showBatchModal: false,
    selectingUnnotified: false,
    channel: 'whatsapp',
    batchName: 'وەجبەی ' + new Date().toISOString().slice(0, 10),
    messageTemplate: 'سڵاو بەڕێز {ناو}،\nئاگادارتان دەکەینەوە لە بەڕێوەبەرایەتی گومرگی سلێمانی کە دەفتەری گومرگی ئۆتۆمبێلەکەتان بە تابلۆی ({تابلۆ}) و ژمارەی دەفتەری ({دەفتەر}) لە بەرواری ({بەروار}) بەسەرچووە.\nتکایە بە زووترین کات سەردانی بەڕێوەبەرایەتی گومرگی سلێمانی بکەن بۆ تازەکردنەوە یان پووچەڵکردنەوەی دەفتەرەکەتان، تاکو دووچاری سزای یاسایی و دارایی نەبنەوە.\n\n— بەڕێوەبەرایەتی گومرگی سلێمانی',
    batchSending: false,
    batchResult: null,
    activeQueueIndex: 0,
    apiEnabled: {{ \App\Services\WhatsAppService::isEnabled() ? 'true' : 'false' }},
    apiSending: false,
    apiProgress: 0,
    apiTotal: 0,
    includeGuarantorApi: true,

    pageIds: {{ json_encode($transactions->pluck('id')) }},

    toggleSelectAll() {
        if (this.selectAll) {
            this.selectedIds = [...new Set([...this.selectedIds, ...this.pageIds])];
        } else {
            this.selectedIds = this.selectedIds.filter(id => !this.pageIds.includes(id));
        }
    },

    async selectNext100() {
        this.selectingUnnotified = true;
        try {
            let res = await fetch('{{ route('booklet_notices.select_unnotified') }}?limit=100');
            let data = await res.json();
            if (data.success && data.ids.length > 0) {
                this.selectedIds = data.ids;
                alert('سەرکەوتوو بوو! (' + data.count + ') هاووڵاتی نەنێردراو لە کۆنترین دەفتەرە بەسەرچووەکان دەستنیشانکران.');
            } else {
                alert('هیچ دەفتەرێکی بەسەرچووی نەنێردراو نەدۆزرایەوە!');
            }
        } catch(e) {
            alert('هەڵەیەک ڕوویدا لە کاتی هەڵبژاردنی نەنێردراوەکان');
        } finally {
            this.selectingUnnotified = false;
        }
    },

    openBatchModal() {
        if (this.selectedIds.length === 0) {
            alert('تکایە سەرەتا یەک یان چەند هاووڵاتییەک دیاری بکە بۆ ناردنی وەجبە.');
            return;
        }
        this.batchResult = null;
        this.activeQueueIndex = 0;
        this.showBatchModal = true;
    },

    async commitBatch() {
        this.batchSending = true;
        try {
            let ids = this.selectedIds.map(id => parseInt(id, 10)).filter(id => !isNaN(id));
            let res = await fetch('{{ route('booklet_notices.store_batch') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    transaction_ids: ids,
                    channel: this.channel,
                    batch_name: this.batchName,
                    message_template: this.messageTemplate
                })
            });
            let data = await res.json();
            if (data.success) {
                this.batchResult = data;
            } else {
                alert(data.message || 'هەڵەیەک ڕوویدا');
            }
        } catch(e) {
            alert('هەڵەیەک لە پەیوەندی بە سێرڤەر ڕوویدا');
        } finally {
            this.batchSending = false;
        }
    },

    sendQueueItem(index) {
        if (!this.batchResult || !this.batchResult.notices[index]) return;
        let item = this.batchResult.notices[index];
        let url = (this.channel === 'whatsapp' ? item.whatsapp_url : item.viber_url);
        if (url) {
            window.open(url, '_blank');
            if (index + 1 < this.batchResult.notices.length) {
                this.activeQueueIndex = index + 1;
            }
        } else {
            alert('ئەم هاووڵاتییە ژمارەی تەلەفۆنی دروستی نییە: ' + item.visitor_name);
        }
    },

    sendAllBatch() {
        if (!this.batchResult || !this.batchResult.notices.length) return;
        const items = this.batchResult.notices.filter(it => (this.channel === 'whatsapp' ? it.whatsapp_url : it.viber_url));
        if (items.length === 0) {
            alert('هیچ ژمارە تەلەفۆنێکی دروست لەم لیستەدا نییە.');
            return;
        }
        let blockedAlerted = false;
        items.forEach((item, idx) => {
            const url = (this.channel === 'whatsapp' ? item.whatsapp_url : item.viber_url);
            setTimeout(() => {
                const win = window.open(url, '_blank');
                if ((!win || win.closed || typeof win.closed === 'undefined') && !blockedAlerted) {
                    blockedAlerted = true;
                    alert('وێبگەڕەکەت (Browser) ڕێگری لە کردنەوەی باقی پەنجەرەکان کرد (Pop-up Blocked)!\n\nبۆ ئەوەی هەموویان پێکەوە بکرێنەوە:\n١. لە سەرەوەی وێبگەڕەکە (لای ناونیشانی سایتەکە) کلیک لەسەر نیشانەی (Pop-up blocked) بکە و هەڵبژێرە: Always allow pop-ups and redirects.\n٢. یان لە لیستەکەی خوارەوە یەک بە یەک کلیکیان لێ بکە، یان WhatsApp API بێبەرامبەر چالاک بکە.');
                }
            }, idx * 450);
        });
    },

    async sendAllViaApi() {
        if (!this.batchResult || !this.batchResult.notices.length || this.apiSending) return;
        this.apiSending = true;
        this.apiProgress = 0;
        this.apiTotal = this.batchResult.notices.length;

        for (let i = 0; i < this.batchResult.notices.length; i++) {
            let item = this.batchResult.notices[i];
            item.apiStatus = 'sending';
            try {
                let res = await fetch('{{ route('booklet_notices.send_api') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        notice_id: item.id,
                        include_guarantor: this.includeGuarantorApi
                    })
                });
                let d = await res.json();
                item.apiStatus = d.success ? 'sent' : (d.no_whatsapp ? 'no_whatsapp' : 'error');
                item.apiError = d.error || '';
            } catch (e) {
                item.apiStatus = 'error';
                item.apiError = 'هەڵەی پەیوەندی';
            }
            this.apiProgress = i + 1;
            if (i + 1 < this.batchResult.notices.length) {
                await new Promise(r => setTimeout(r, 3500));
            }
        }

        this.apiSending = false;
    }
}">

    <!-- Top Navigation Tabs (Expired Booklets vs Batch Analytics) -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-200 dark:border-slate-200 pb-3">
        <div class="flex items-center gap-2">
            <a href="{{ route('transactions.expired_booklets') }}" 
               class="px-4 py-2 bg-rose-600 text-white rounded-xl text-xs font-black shadow-md shadow-rose-600/30 flex items-center gap-2">
                <i class="fa-solid fa-calendar-xmark"></i>
                <span>لیستی دەفتەرە بەسەرچووەکان</span>
            </a>
            <a href="{{ route('booklet_notices.index') }}" 
               class="px-4 py-2 bg-white dark:bg-white text-slate-700 dark:text-slate-700 hover:text-sky-600 dark:hover:text-slate-900 rounded-xl text-xs font-bold border border-slate-300 dark:border-slate-200 transition flex items-center gap-2 shadow-sm">
                <i class="fa-solid fa-chart-pie text-sky-600 dark:text-sky-600"></i>
                <span>ئامار و بەدواداچوونی وەجبەکان</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] bg-sky-100 dark:bg-sky-100 text-sky-800 dark:text-sky-800 font-mono font-bold">WhatsApp/Viber</span>
            </a>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('transactions.create') }}" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold rounded-xl shadow transition flex items-center gap-1.5">
                <i class="fa-solid fa-plus-circle"></i>
                <span>تۆمارکردنی نوێ</span>
            </a>
            <a href="{{ route('transactions.index') }}" class="px-4 py-2 bg-slate-200 hover:bg-slate-300 dark:bg-slate-100 dark:hover:bg-slate-200 text-slate-800 dark:text-slate-800 text-xs font-bold rounded-xl border border-slate-300 dark:border-slate-300 transition flex items-center gap-1.5">
                <i class="fa-solid fa-list-check"></i>
                <span>گشت مامەڵەکان</span>
            </a>
        </div>
    </div>

    <!-- Quick Stats Cards (High-contrast dual theme) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Expired Count -->
        <a href="{{ route('transactions.expired_booklets', ['status' => 'expired', 'search' => request('search'), 'notice_status' => request('notice_status'), 'guarantor_filter' => $guarantorFilter ?? 'all']) }}" 
           class="p-5 rounded-2xl border transition {{ $status === 'expired' ? 'bg-rose-50 dark:bg-rose-50 border-rose-500 ring-2 ring-rose-500/50 shadow-md' : 'bg-white dark:bg-white border-slate-200 dark:border-slate-200 hover:border-rose-400' }}">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold text-rose-700 dark:text-rose-600 block mb-1">بەسەرچووەکان (دەستبەجێ پێویست بە تازەکردنەوە)</span>
                    <span class="text-3xl font-black text-rose-600 dark:text-rose-600 font-mono">{{ number_format($expiredCount) }}</span>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-rose-100 dark:bg-rose-100 text-rose-600 dark:text-rose-700 flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
            </div>
            <span class="text-[11px] text-slate-500 dark:text-slate-600 mt-2 block">بەرواری بەسەرچوونیان پێش ئەمڕۆ بووە</span>
        </a>

        <!-- Expiring Soon Count -->
        <a href="{{ route('transactions.expired_booklets', ['status' => 'expiring_soon', 'search' => request('search'), 'notice_status' => request('notice_status'), 'guarantor_filter' => $guarantorFilter ?? 'all']) }}" 
           class="p-5 rounded-2xl border transition {{ $status === 'expiring_soon' ? 'bg-amber-50 dark:bg-amber-50 border-amber-500 ring-2 ring-amber-500/50 shadow-md' : 'bg-white dark:bg-white border-slate-200 dark:border-slate-200 hover:border-amber-400' }}">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold text-amber-700 dark:text-amber-600 block mb-1">لە ٣٠ ڕۆژی داهاتوودا بەسەردەچن</span>
                    <span class="text-3xl font-black text-amber-600 dark:text-amber-600 font-mono">{{ number_format($expiringSoonCount) }}</span>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-amber-100 dark:bg-amber-100 text-amber-600 dark:text-amber-700 flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-clock"></i>
                </div>
            </div>
            <span class="text-[11px] text-slate-500 dark:text-slate-600 mt-2 block">ئاگاداری بۆ تازەکردنەوەی پێشوەختە</span>
        </a>

        <!-- Total Count -->
        <a href="{{ route('transactions.expired_booklets', ['status' => 'all', 'search' => request('search'), 'notice_status' => request('notice_status'), 'guarantor_filter' => $guarantorFilter ?? 'all']) }}" 
           class="p-5 rounded-2xl border transition {{ $status === 'all' && ($guarantorFilter ?? 'all') !== 'guarantor_only' ? 'bg-sky-50 dark:bg-sky-50 border-sky-500 ring-2 ring-sky-500/50 shadow-md' : 'bg-white dark:bg-white border-slate-200 dark:border-slate-200 hover:border-sky-400' }}">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold text-sky-700 dark:text-sky-600 block mb-1">کۆی گشتی بەدواداچوون</span>
                    <span class="text-3xl font-black text-sky-600 dark:text-sky-600 font-mono">{{ number_format($totalCount) }}</span>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-sky-100 dark:bg-sky-100 text-sky-600 dark:text-sky-700 flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-book-bookmark"></i>
                </div>
            </div>
            <span class="text-[11px] text-slate-500 dark:text-slate-600 mt-2 block">بەسەرچوو + لە ٣٠ ڕۆژدا بەسەرچوو</span>
        </a>

        <!-- Guarantor Expirations Dedicated Card -->
        <a href="{{ route('transactions.expired_booklets', ['status' => $status, 'search' => request('search'), 'notice_status' => request('notice_status'), 'guarantor_filter' => ($guarantorFilter ?? 'all') === 'guarantor_only' ? 'all' : 'guarantor_only']) }}" 
           class="p-5 rounded-2xl border transition {{ ($guarantorFilter ?? 'all') === 'guarantor_only' ? 'bg-indigo-50 dark:bg-indigo-50 border-indigo-500 ring-2 ring-indigo-500/60 shadow-lg' : 'bg-white dark:bg-white border-indigo-300/60 dark:border-indigo-800/70 hover:border-indigo-500' }}">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-black text-indigo-700 dark:text-indigo-700 block mb-1">بەسەرچوونی دەفتەرە کەفیلدارەکان</span>
                    <span class="text-3xl font-black text-indigo-600 dark:text-indigo-600 font-mono">{{ number_format($guarantorExpiredCount ?? 0) }}</span>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-indigo-100 dark:bg-indigo-100 text-indigo-600 dark:text-indigo-700 flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-user-shield"></i>
                </div>
            </div>
            <span class="text-[11px] text-indigo-600/80 dark:text-indigo-700/80 mt-2 block font-bold">بە جیا + واتسئەپ و ڤایبەری کەفیل</span>
        </a>
    </div>

    <!-- Notice Campaign Filter Bar (ئاگادارکراو / نەنێردراو) -->
    <div class="bg-white dark:bg-white border border-slate-200 dark:border-slate-200 rounded-2xl p-4 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-3">
        <div class="flex items-center gap-2 flex-wrap">
            <span class="text-xs font-black text-slate-700 dark:text-slate-700 ml-1">
                <i class="fa-solid fa-paper-plane text-sky-600 dark:text-sky-600"></i> فلتەری نامەکان:
            </span>

            <a href="{{ route('transactions.expired_booklets', ['status' => $status, 'search' => request('search'), 'year' => request('year'), 'notice_status' => 'all', 'guarantor_filter' => $guarantorFilter ?? 'all']) }}" 
               class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ ($noticeStatus ?? 'all') === 'all' ? 'bg-slate-100 text-slate-900 dark:bg-white dark:text-slate-900 shadow' : 'bg-slate-100 dark:bg-slate-100 text-slate-700 dark:text-slate-700 hover:bg-slate-200' }}">
                گشت دەفتەرەکان ({{ $totalCount }})
            </a>

            <!-- Unnotified Leads (Fresh) -->
            <a href="{{ route('transactions.expired_booklets', ['status' => $status, 'search' => request('search'), 'year' => request('year'), 'notice_status' => 'unnotified', 'guarantor_filter' => $guarantorFilter ?? 'all']) }}" 
               class="px-3 py-1.5 rounded-xl text-xs font-black transition flex items-center gap-1.5 {{ ($noticeStatus ?? '') === 'unnotified' ? 'bg-sky-600 text-white shadow' : 'bg-sky-50 dark:bg-sky-50 text-sky-700 dark:text-sky-700 border border-sky-300 dark:border-sky-800 hover:bg-sky-100' }}">
                <i class="fa-solid fa-sparkles"></i>
                <span>نەنێردراوەکان / نوێ ({{ $unnotifiedCount }})</span>
            </a>

            <!-- Notified -->
            <a href="{{ route('transactions.expired_booklets', ['status' => $status, 'search' => request('search'), 'year' => request('year'), 'notice_status' => 'notified', 'guarantor_filter' => $guarantorFilter ?? 'all']) }}" 
               class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ ($noticeStatus ?? '') === 'notified' ? 'bg-indigo-600 text-white shadow' : 'bg-indigo-50 dark:bg-indigo-50 text-indigo-700 dark:text-indigo-700 border border-indigo-300 dark:border-indigo-800 hover:bg-indigo-100' }}">
                ئاگادارکراوەکان ({{ $notifiedCount }})
            </a>

            <!-- Attended (Green) -->
            <a href="{{ route('transactions.expired_booklets', ['status' => $status, 'search' => request('search'), 'year' => request('year'), 'notice_status' => 'attended', 'guarantor_filter' => $guarantorFilter ?? 'all']) }}" 
               class="px-3 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1 {{ ($noticeStatus ?? '') === 'attended' ? 'bg-emerald-600 text-white shadow' : 'bg-emerald-50 dark:bg-emerald-50 text-emerald-700 dark:text-emerald-700 border border-emerald-300 dark:border-emerald-800 hover:bg-emerald-100' }}">
                <i class="fa-solid fa-circle-check"></i>
                <span>هاتووە 🟢 ({{ $attendedNoticesCount }})</span>
            </a>

            <!-- Unattended (Red) -->
            <a href="{{ route('transactions.expired_booklets', ['status' => $status, 'search' => request('search'), 'year' => request('year'), 'notice_status' => 'unattended', 'guarantor_filter' => $guarantorFilter ?? 'all']) }}" 
               class="px-3 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1 {{ ($noticeStatus ?? '') === 'unattended' ? 'bg-rose-600 text-white shadow' : 'bg-rose-50 dark:bg-rose-50 text-rose-700 dark:text-rose-700 border border-rose-300 dark:border-rose-800 hover:bg-rose-100' }}">
                <i class="fa-solid fa-clock"></i>
                <span>نەهاتووە 🔴 ({{ $unattendedNoticesCount }})</span>
            </a>

            <!-- No WhatsApp (Amber) -->
            <a href="{{ route('transactions.expired_booklets', ['status' => $status, 'search' => request('search'), 'year' => request('year'), 'notice_status' => 'no_whatsapp', 'guarantor_filter' => $guarantorFilter ?? 'all']) }}" 
               class="px-3 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1 {{ ($noticeStatus ?? '') === 'no_whatsapp' ? 'bg-amber-600 text-white shadow' : 'bg-amber-50 dark:bg-amber-50 text-amber-800 dark:text-amber-800 border border-amber-300 dark:border-amber-700 hover:bg-amber-100' }}">
                <i class="fa-solid fa-phone-slash"></i>
                <span>وەتس ئەپیان نیە 📵 ({{ $noWhatsappCount ?? 0 }})</span>
            </a>
        </div>

        <!-- Guarantor Separation Tabs (جیاکردنەوەی دەفتەرە کەفیلدارەکان لە ئاساییەکان) -->
        <div class="flex items-center gap-2 flex-wrap border-t md:border-t-0 pt-2 md:pt-0 border-slate-200 dark:border-slate-200">
            <span class="text-xs font-black text-indigo-700 dark:text-indigo-600 ml-1">
                <i class="fa-solid fa-user-shield"></i> جۆری دەفتەر:
            </span>
            <a href="{{ route('transactions.expired_booklets', ['status' => $status, 'search' => request('search'), 'year' => request('year'), 'notice_status' => $noticeStatus, 'guarantor_filter' => 'all']) }}" 
               class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ ($guarantorFilter ?? 'all') === 'all' ? 'bg-slate-100 text-slate-900 dark:bg-white dark:text-slate-900 shadow' : 'bg-slate-100 dark:bg-slate-100 text-slate-700 dark:text-slate-700' }}">
                هەمووی
            </a>
            <a href="{{ route('transactions.expired_booklets', ['status' => $status, 'search' => request('search'), 'year' => request('year'), 'notice_status' => $noticeStatus, 'guarantor_filter' => 'guarantor_only']) }}" 
               class="px-3 py-1.5 rounded-xl text-xs font-black transition flex items-center gap-1.5 {{ ($guarantorFilter ?? '') === 'guarantor_only' ? 'bg-indigo-600 text-white shadow-lg ring-2 ring-indigo-400' : 'bg-indigo-50 dark:bg-indigo-50 text-indigo-700 dark:text-indigo-800 border-2 border-indigo-400/60 hover:bg-indigo-100' }}">
                <i class="fa-solid fa-user-shield"></i>
                <span>تەنها کەفیلدارەکان ({{ $guarantorExpiredCount ?? 0 }})</span>
            </a>
            <a href="{{ route('transactions.expired_booklets', ['status' => $status, 'search' => request('search'), 'year' => request('year'), 'notice_status' => $noticeStatus, 'guarantor_filter' => 'normal_only']) }}" 
               class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ ($guarantorFilter ?? '') === 'normal_only' ? 'bg-slate-200 text-white shadow' : 'bg-slate-100 dark:bg-slate-100 text-slate-700 dark:text-slate-900' }}">
                ئاساییەکان ({{ $normalExpiredCount ?? 0 }})
            </a>
        </div>

        <!-- Batch Dispatch Actions -->
        <div class="flex items-center gap-2 flex-wrap">
            <button type="button" @click="selectNext100()" :disabled="selectingUnnotified"
                    class="px-3.5 py-1.5 bg-gradient-to-r from-sky-600 to-indigo-600 hover:from-sky-500 hover:to-indigo-500 text-white text-xs font-black rounded-xl shadow-md transition flex items-center gap-1.5 cursor-pointer disabled:opacity-50">
                <i class="fa-solid fa-bolt" :class="selectingUnnotified ? 'animate-bounce' : ''"></i>
                <span x-text="selectingUnnotified ? 'دیاریکردن...' : '⚡ دەستنیشانکردنی ١٠٠ کەسی نوێ'"></span>
            </button>

            <button type="button" @click="openBatchModal()" 
                    class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-black rounded-xl shadow-md transition flex items-center gap-1.5 cursor-pointer"
                    :class="selectedIds.length > 0 ? 'ring-2 ring-emerald-400 ring-offset-2' : ''">
                <i class="fa-brands fa-whatsapp"></i>
                <span>ناردنی وەجبە</span>
                <span class="px-1.5 py-0.2 rounded-full bg-white/20 text-slate-900 font-mono" x-text="selectedIds.length"></span>
            </button>
        </div>
    </div>

    <!-- Search and Filter Bar -->
    <div class="bg-white dark:bg-white border border-slate-200 dark:border-slate-200 rounded-2xl p-4 shadow-sm flex flex-col lg:flex-row items-center justify-between gap-4">
        <!-- Status Tabs -->
        <div class="flex items-center gap-2 w-full lg:w-auto overflow-x-auto pb-1 lg:pb-0">
            <a href="{{ route('transactions.expired_booklets', ['status' => 'expired', 'search' => request('search'), 'year' => request('year'), 'year_type' => request('year_type'), 'notice_status' => request('notice_status')]) }}" 
               class="px-3.5 py-2 rounded-xl text-xs font-bold transition flex items-center gap-1.5 whitespace-nowrap {{ $status === 'expired' ? 'bg-rose-600 text-white shadow-lg shadow-rose-600/30' : 'bg-slate-100 dark:bg-slate-100 text-slate-700 dark:text-slate-900 hover:text-sky-700 border border-slate-300 dark:border-slate-300' }}">
                <i class="fa-solid fa-circle-exclamation text-xs"></i> بەسەرچووەکان ({{ $expiredCount }})
            </a>
            <a href="{{ route('transactions.expired_booklets', ['status' => 'expiring_soon', 'search' => request('search'), 'year' => request('year'), 'year_type' => request('year_type'), 'notice_status' => request('notice_status')]) }}" 
               class="px-3.5 py-2 rounded-xl text-xs font-bold transition flex items-center gap-1.5 whitespace-nowrap {{ $status === 'expiring_soon' ? 'bg-amber-600 text-white shadow-lg shadow-amber-600/30' : 'bg-slate-100 dark:bg-slate-100 text-slate-700 dark:text-slate-900 hover:text-sky-700 border border-slate-300 dark:border-slate-300' }}">
                <i class="fa-solid fa-clock text-xs"></i> لە ٣٠ ڕۆژدا ({{ $expiringSoonCount }})
            </a>
            <a href="{{ route('transactions.expired_booklets', ['status' => 'all', 'search' => request('search'), 'year' => request('year'), 'year_type' => request('year_type'), 'notice_status' => request('notice_status')]) }}" 
               class="px-3.5 py-2 rounded-xl text-xs font-bold transition flex items-center gap-1.5 whitespace-nowrap {{ $status === 'all' ? 'bg-sky-600 text-white shadow-lg shadow-sky-600/30' : 'bg-slate-100 dark:bg-slate-100 text-slate-700 dark:text-slate-900 hover:text-sky-700 border border-slate-300 dark:border-slate-300' }}">
                <i class="fa-solid fa-layer-group text-xs"></i> هەمووی ({{ $totalCount }})
            </a>
        </div>

        <!-- Filter Form (Search + Year + Year Type) -->
        <form action="{{ route('transactions.expired_booklets') }}" method="GET" class="w-full lg:w-auto flex flex-wrap items-center gap-2">
            <input type="hidden" name="status" value="{{ $status }}">
            <input type="hidden" name="notice_status" value="{{ $noticeStatus }}">

            <!-- Year select -->
            <select name="year" onchange="this.form.submit()" class="bg-slate-100 dark:bg-slate-100 text-xs text-slate-800 dark:text-slate-800 rounded-xl border border-slate-300 dark:border-slate-300 px-3 py-2.5 focus:border-sky-500 focus:outline-none">
                <option value="">هەموو ساڵەکان</option>
                @foreach(['2026', '2025', '2024', '2023'] as $y)
                    <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>ساڵی {{ $y }}</option>
                @endforeach
            </select>

            <!-- Year Type Toggle -->
            <select name="year_type" onchange="this.form.submit()" class="bg-slate-100 dark:bg-slate-100 text-xs text-slate-800 dark:text-slate-800 rounded-xl border border-slate-300 dark:border-slate-300 px-3 py-2.5 focus:border-sky-500 focus:outline-none">
                <option value="end_date" {{ request('year_type', 'end_date') == 'end_date' ? 'selected' : '' }}>بەپێی بەرواری کۆتا (بەسەرچوون)</option>
                <option value="transaction_date" {{ request('year_type') == 'transaction_date' ? 'selected' : '' }}>بەپێی بەرواری سەرەتا (دەرهێنان)</option>
            </select>

            <div class="relative flex-1 sm:w-64">
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="گەڕان (تابلۆ، هاووڵاتی، شاسی، دەفتەر)..." 
                       class="w-full bg-slate-100 dark:bg-slate-100 text-xs text-slate-900 dark:text-slate-900 placeholder-slate-500 rounded-xl border border-slate-300 dark:border-slate-300 pr-9 pl-3 py-2.5 focus:border-sky-500 focus:outline-none">
                <i class="fa-solid fa-magnifying-glass absolute right-3 top-3 text-xs text-slate-600"></i>
            </div>
            
            <button type="submit" class="px-3.5 py-2.5 bg-sky-600 hover:bg-sky-500 text-white text-xs font-bold rounded-xl shadow transition">
                بگەڕێ
            </button>
            @if(request('search') || request('year') || request('notice_status'))
                <a href="{{ route('transactions.expired_booklets', ['status' => $status]) }}" class="px-3 py-2.5 bg-slate-200 dark:bg-slate-200 hover:bg-slate-300 dark:hover:bg-slate-600 text-slate-800 dark:text-slate-100 text-xs font-bold rounded-xl transition">
                    پاککردنەوە
                </a>
            @endif
        </form>
    </div>

    <!-- Results Table with Checkbox & WhatsApp Integration -->
    <div class="bg-white dark:bg-white border border-slate-200 dark:border-slate-200 rounded-2xl shadow-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-right text-xs text-slate-800 dark:text-slate-700">
                <thead class="bg-slate-100 dark:bg-slate-50 text-slate-700 dark:text-slate-600 uppercase border-b border-slate-200 dark:border-slate-200 text-[11px] font-black">
                    <tr>
                        <th class="p-3.5 text-center w-10">
                            <input type="checkbox" x-model="selectAll" @change="toggleSelectAll()" class="w-4 h-4 rounded text-sky-600 focus:ring-sky-500 cursor-pointer">
                        </th>
                        <th class="p-3.5"># بارکۆد</th>
                        <th class="p-3.5">هاووڵاتی</th>
                        <th class="p-3.5">ژمارەی تابلۆ</th>
                        <th class="p-3.5">جۆری ئۆتۆمبێل / مۆدێل</th>
                        <th class="p-3.5">ژمارەی دەفتەر</th>
                        <th class="p-3.5">بەرواری بەسەرچوون</th>
                        <th class="p-3.5">ڕەوش و ماوە</th>
                        <th class="p-3.5 text-center">دۆخی ئاگادارکردنەوە</th>
                        <th class="p-3.5 text-center">کرداری خێرا</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-200 font-medium">
                    @forelse($transactions as $tx)
                        @php
                            $todayDay = now()->startOfDay();
                            $endDay = $tx->end_date ? $tx->end_date->startOfDay() : null;
                            $rawDiff = $endDay ? (int)$todayDay->diffInDays($endDay, false) : 0;
                            $isPast = $endDay && $endDay->lt($todayDay);
                            $isToday = $endDay && $endDay->isSameDay($todayDay);
                            $daysDiff = abs($rawDiff);
                            $normPhone = \App\Models\BookletNotice::normalizePhoneNumber($tx->phone_number);
                            $waMsg = urlencode(\App\Models\BookletNotice::generateDefaultMessage($tx->visitor_name ?? '', $tx->plate_number ?? '', $tx->booklet_number, $tx->end_date?->format('Y-m-d')));
                            $normGuarantorPhone = \App\Models\BookletNotice::normalizePhoneNumber($tx->guarantor_phone);
                            $waGuarantorMsg = urlencode("بەڕێز ({$tx->guarantor_name}) وەک کەفیلی هاووڵاتی ({$tx->visitor_name})، دەفتەری ئۆتۆمبێلی ژمارە ({$tx->plate_number}) ژمارە دەفتەر ({$tx->booklet_number}) لە بەرواری ({$tx->end_date?->format('Y-m-d')}) بەسەرچووە؛ تکایە بە زووترین کات پابەندبن بە گەڕاندنەوەی ئۆتۆمبێلەکە بۆ بەڕێوەبەرایەتی گومرگی سلێمانی.");
                        @endphp
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-100/40 transition" :class="selectedIds.includes({{ $tx->id }}) ? 'bg-sky-50/70 dark:bg-sky-50' : ''">
                            <!-- Checkbox -->
                            <td class="p-3.5 text-center">
                                <input type="checkbox" value="{{ $tx->id }}" x-model="selectedIds" class="w-4 h-4 rounded text-sky-600 focus:ring-sky-500 cursor-pointer">
                            </td>

                            <!-- Barcode -->
                            <td class="p-3.5 font-mono text-sky-700 dark:text-sky-600 font-bold whitespace-nowrap">
                                <a href="{{ route('transactions.show', $tx->id) }}" class="hover:underline flex items-center gap-1">
                                    <i class="fa-solid fa-barcode text-xs"></i>
                                    <span>{{ $tx->barcode }}</span>
                                </a>
                            </td>

                            <!-- Visitor Name -->
                            <td class="p-3.5">
                                <div class="font-black text-slate-950 dark:text-slate-900">{{ $tx->visitor_name }}</div>
                                @if($tx->visitor_name_eng)
                                    <div class="text-[11px] text-slate-500 dark:text-slate-600 font-mono" dir="ltr">{{ $tx->visitor_name_eng }}</div>
                                @endif
                                @if($tx->phone_number)
                                    <div class="text-[11px] text-emerald-700 dark:text-emerald-600 font-mono flex items-center gap-1 font-bold mt-0.5" dir="ltr">
                                        <i class="fa-solid fa-phone text-[9px]"></i> {{ $tx->phone_number }}
                                    </div>
                                @endif
                                @if($tx->has_guarantor || $tx->guarantor_name)
                                    <div class="mt-1 inline-flex items-center gap-1 px-2 py-0.5 rounded-lg bg-indigo-100 dark:bg-indigo-100 text-indigo-800 dark:text-indigo-800 border border-indigo-400/50 text-[10px] font-black">
                                        <i class="fa-solid fa-user-shield"></i>
                                        <span>کەفیل: {{ $tx->guarantor_name ?: '-' }} ({{ $tx->citizen_country ?: '-' }})</span>
                                    </div>
                                    @if($tx->guarantor_phone)
                                        <div class="text-[10px] text-indigo-600 dark:text-indigo-700 font-mono flex items-center gap-1 font-bold mt-0.5" dir="ltr">
                                            <i class="fa-solid fa-phone text-[9px]"></i> {{ $tx->guarantor_phone }}
                                        </div>
                                    @endif
                                @endif
                            </td>

                            <!-- Plate -->
                            <td class="p-3.5 whitespace-nowrap">
                                <span class="font-mono font-black text-slate-900 dark:text-emerald-600 bg-slate-100 dark:bg-emerald-50 border border-slate-300 dark:border-emerald-500/30 px-2 py-0.5 rounded text-xs">
                                    {{ $tx->plate_number }}
                                </span>
                                <span class="text-[11px] text-slate-600 dark:text-slate-600 block mt-0.5">{{ $tx->plateType->name_kurdish ?? '' }}</span>
                            </td>

                            <!-- Car Make / Model -->
                            <td class="p-3.5">
                                <div class="font-bold text-slate-900 dark:text-slate-800">{{ $tx->carMake->name_kurdish ?? '-' }}</div>
                                <div class="text-[11px] text-slate-600 dark:text-slate-600 font-mono">مۆدێل: {{ $tx->model_year ?? '-' }}</div>
                            </td>

                            <!-- Booklet Number -->
                            <td class="p-3.5 font-mono font-black text-amber-700 dark:text-amber-600 whitespace-nowrap">
                                {{ $tx->booklet_number ?? 'تۆمارنەکراوە' }}
                            </td>

                            <!-- End Date -->
                            <td class="p-3.5 font-mono text-xs whitespace-nowrap">
                                @if($tx->end_date)
                                    <div class="font-bold {{ $isPast ? 'text-rose-700 dark:text-rose-600' : 'text-amber-700 dark:text-amber-600' }}">
                                        {{ $tx->end_date->format('Y-m-d') }}
                                    </div>
                                    <div class="text-[10px] text-slate-500">
                                        دەستپێکردن: {{ $tx->start_date ? $tx->start_date->format('Y-m-d') : '-' }}
                                    </div>
                                @else
                                    <span class="text-slate-500">-</span>
                                @endif
                            </td>

                            <!-- Status Badge -->
                            <td class="p-3.5 whitespace-nowrap">
                                @if($isPast)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-100 dark:bg-rose-100 text-rose-800 dark:text-rose-800 border border-rose-300 dark:border-rose-500/30">
                                        <i class="fa-solid fa-triangle-exclamation text-[10px]"></i> بەسەرچووە ({{ $daysDiff }} ڕۆژ)
                                    </span>
                                @elseif($isToday)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-100 dark:bg-amber-100 text-amber-800 dark:text-amber-800 border border-amber-300 dark:border-amber-500/30">
                                        <i class="fa-solid fa-clock text-[10px]"></i> ئەمڕۆ بەسەردەچێت
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-100 dark:bg-emerald-100 text-emerald-800 dark:text-emerald-800 border border-emerald-300 dark:border-emerald-500/30">
                                        <i class="fa-solid fa-calendar-check text-[10px]"></i> ماوە: {{ $daysDiff }} ڕۆژ
                                    </span>
                                @endif
                            </td>

                            <!-- Notice Status Tracking Column -->
                            <td class="p-3.5 text-center whitespace-nowrap">
                                @if($tx->latestBookletNotice)
                                    @if($tx->latestBookletNotice->status === 'attended' || $tx->latestBookletNotice->attended_at)
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-emerald-100 dark:bg-emerald-100 text-emerald-800 dark:text-emerald-800 border border-emerald-300 dark:border-emerald-500/40 inline-flex items-center gap-1" 
                                              title="سەردانی کردووە بەرواری: {{ $tx->latestBookletNotice->attended_at?->format('Y-m-d') }}">
                                            <i class="fa-solid fa-circle-check"></i> هاتووە
                                        </span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-rose-100 dark:bg-rose-100 text-rose-800 dark:text-rose-800 border border-rose-300 dark:border-rose-500/40 inline-flex items-center gap-1"
                                              title="نامەی بۆ چووە لە بەرواری: {{ $tx->latestBookletNotice->sent_at?->format('Y-m-d') }}">
                                            <i class="fa-solid fa-clock"></i> نەهاتووە
                                        </span>
                                    @endif
                                    <div class="text-[9px] text-slate-500 font-mono mt-0.5 max-w-[120px] truncate mx-auto">
                                        {{ $tx->latestBookletNotice->batch_name ?: $tx->latestBookletNotice->batch_code }}
                                    </div>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 dark:bg-slate-100 text-slate-600 dark:text-slate-600 border border-slate-300 dark:border-slate-300">
                                        نەنێردراو
                                    </span>
                                @endif
                            </td>

                            <!-- Quick Action Buttons -->
                            <td class="p-3.5 text-center whitespace-nowrap">
                                <div class="flex items-center justify-center gap-1.5 flex-wrap">
                                    <!-- One-Click WhatsApp & Viber Direct (Citizen) -->
                                    @if($normPhone)
                                        <a href="https://wa.me/{{ $normPhone }}?text={{ $waMsg }}" target="_blank"
                                           title="ناردنی نامەی واتسئەپ بۆ هاووڵاتی" 
                                           class="w-7 h-7 rounded-lg bg-emerald-500 hover:bg-emerald-400 text-white flex items-center justify-center shadow transition text-xs">
                                            <i class="fa-brands fa-whatsapp"></i>
                                        </a>
                                        <a href="viber://chat?number=%2B{{ $normPhone }}" target="_blank"
                                           title="ناردنی نامەی ڤایبەر بۆ هاووڵاتی" 
                                           class="w-7 h-7 rounded-lg bg-purple-600 hover:bg-purple-500 text-white flex items-center justify-center shadow transition text-xs">
                                            <i class="fa-brands fa-viber"></i>
                                        </a>
                                    @endif

                                    <!-- One-Click WhatsApp & Viber Direct (Guarantor / کەفیل) -->
                                    @if($normGuarantorPhone)
                                        <a href="https://wa.me/{{ $normGuarantorPhone }}?text={{ $waGuarantorMsg }}" target="_blank"
                                           title="واتسئەپ بۆ کەفیل ({{ $tx->guarantor_name }})" 
                                           class="px-1.5 h-7 rounded-lg bg-emerald-700 hover:bg-emerald-600 border border-indigo-400/70 text-white flex items-center justify-center gap-1 shadow transition text-[10px] font-bold">
                                            <i class="fa-brands fa-whatsapp text-xs"></i>
                                            <span>کەفیل</span>
                                        </a>
                                        <a href="viber://chat?number=%2B{{ $normGuarantorPhone }}" target="_blank"
                                           title="ڤایبەر بۆ کەفیل ({{ $tx->guarantor_name }})" 
                                           class="px-1.5 h-7 rounded-lg bg-indigo-700 hover:bg-indigo-600 border border-purple-400/70 text-white flex items-center justify-center gap-1 shadow transition text-[10px] font-bold">
                                            <i class="fa-brands fa-viber text-xs"></i>
                                            <span>کەفیل</span>
                                        </a>
                                    @endif

                                    <!-- Renew (تازەکردنەوە - Type 2) -->
                                    <a href="{{ route('transactions.create', ['from_transaction' => $tx->id, 'target_type' => 2]) }}" 
                                       title="تازەکردنەوەی دەفتەر بە زانیاری پێشوو" 
                                       class="px-2.5 py-1.5 bg-sky-600 hover:bg-sky-500 text-white rounded-lg text-xs font-bold transition flex items-center gap-1 shadow">
                                        <i class="fa-solid fa-rotate-right"></i>
                                        <span>تازەکردنەوە</span>
                                    </a>

                                    <!-- Cancel (پووچەڵکردنەوە - Type 5) -->
                                    <a href="{{ route('transactions.create', ['from_transaction' => $tx->id, 'target_type' => 5]) }}" 
                                       title="پووچەڵکردنەوەی دەفتەر بە زانیاری پێشوو" 
                                       class="px-2.5 py-1.5 bg-rose-600 hover:bg-rose-500 text-white rounded-lg text-xs font-bold transition flex items-center gap-1 shadow">
                                        <i class="fa-solid fa-ban"></i>
                                        <span>پووچەڵکردنەوە</span>
                                    </a>

                                    <a href="{{ route('transactions.show', $tx->id) }}" 
                                       title="بینینی تەواوی مامەڵە" 
                                       class="px-2 py-1.5 bg-slate-200 dark:bg-slate-200 hover:bg-slate-300 dark:hover:bg-slate-600 text-slate-800 dark:text-slate-100 rounded-lg text-xs transition">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="p-8 text-center text-slate-500">
                                <div class="w-16 h-16 rounded-full bg-slate-100 dark:bg-slate-100 mx-auto flex items-center justify-center text-2xl text-slate-500 mb-3">
                                    <i class="fa-solid fa-circle-check"></i>
                                </div>
                                <span class="font-bold block text-sm text-slate-700 dark:text-slate-700">هیچ دەفتەرێکی بەسەرچوو نەدۆزرایەوە!</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($transactions->hasPages())
            <div class="p-4 border-t border-slate-200 dark:border-slate-200 bg-slate-50 dark:bg-slate-50/60">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>

    <!-- ============================================== -->
    <!-- Batch Dispatch Modal (ناردنی وەجبە بە واتسئەپ و ڤایبەر) -->
    <!-- ============================================== -->
    <div x-show="showBatchModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-50/80 backdrop-blur-sm">
        <div class="bg-white dark:bg-white border border-slate-200 dark:border-slate-200 rounded-3xl max-w-2xl w-full p-6 shadow-2xl space-y-4 animate-in fade-in zoom-in duration-200 max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-200 pb-3">
                <div class="flex items-center gap-2">
                    <div class="w-9 h-9 rounded-xl bg-emerald-500 text-white flex items-center justify-center text-lg shadow-sm">
                        <i class="fa-brands fa-whatsapp"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-black text-slate-900 dark:text-slate-900">ئامادەکردنی ناردنی وەجبەی نوێ</h3>
                        <p class="text-[11px] text-slate-500 dark:text-slate-600">ناردنی ئاگادارکردنەوە بۆ دەفتەرە بەسەرچووەکان و چاودێری هاتنیان</p>
                    </div>
                </div>
                <button type="button" @click="showBatchModal = false" class="w-8 h-8 rounded-xl bg-slate-100 dark:bg-slate-100 text-slate-500 hover:text-slate-900 dark:hover:text-slate-900 flex items-center justify-center">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- Settings Form (Before Commit) -->
            <template x-if="!batchResult">
                <div class="space-y-4">
                    <div class="bg-sky-50 dark:bg-sky-50 border border-sky-200 dark:border-sky-800 p-3 rounded-2xl flex items-center justify-between text-xs text-sky-800 dark:text-sky-700">
                        <span class="font-bold flex items-center gap-1.5">
                            <i class="fa-solid fa-users"></i> ژمارەی هاووڵاتیانی دەستنیشانکراو:
                        </span>
                        <strong class="font-mono text-base font-black" x-text="selectedIds.length + ' کەس'"></strong>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-700 mb-1">ناوی وەجبە:</label>
                            <input type="text" x-model="batchName" class="w-full bg-slate-100 dark:bg-slate-100 border border-slate-300 dark:border-slate-300 rounded-xl px-3 py-2 text-xs font-bold text-slate-900 dark:text-slate-900 focus:outline-none focus:border-sky-500">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-700 mb-1">کەناڵی پەیوەندی:</label>
                            <select x-model="channel" class="w-full bg-slate-100 dark:bg-slate-100 border border-slate-300 dark:border-slate-300 rounded-xl px-3 py-2 text-xs font-bold text-slate-900 dark:text-slate-900 focus:outline-none focus:border-sky-500">
                                <option value="whatsapp">واتسئەپ (WhatsApp Web / App)</option>
                                <option value="viber">ڤایبەر (Viber App)</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="text-xs font-bold text-slate-700 dark:text-slate-700">دەقی نامەی فەرمی:</label>
                            <span class="text-[10px] text-slate-500">تاگەکان بە خۆکار لە نامەکەدا دەگۆڕدرێن</span>
                        </div>
                        <textarea x-model="messageTemplate" rows="5" class="w-full bg-slate-100 dark:bg-slate-100 border border-slate-300 dark:border-slate-300 rounded-xl p-3 text-xs text-slate-900 dark:text-slate-900 leading-relaxed focus:outline-none focus:border-sky-500"></textarea>
                    </div>

                    <div class="pt-2 flex items-center justify-end gap-2 border-t border-slate-200 dark:border-slate-200">
                        <button type="button" @click="showBatchModal = false" class="px-4 py-2 bg-slate-200 dark:bg-slate-100 hover:bg-slate-300 dark:hover:bg-slate-200 text-slate-800 dark:text-slate-800 text-xs font-bold rounded-xl transition">
                            داخستن
                        </button>
                        <button type="button" @click="commitBatch()" :disabled="batchSending"
                                class="px-5 py-2 bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-black rounded-xl shadow-lg shadow-emerald-600/30 transition flex items-center gap-2 disabled:opacity-50">
                            <i class="fa-solid fa-check-double" :class="batchSending ? 'fa-spin' : ''"></i>
                            <span x-text="batchSending ? 'تۆمارکردن...' : 'تۆمارکردن و دەستپێکردنی ناردن'"></span>
                        </button>
                    </div>
                </div>
            </template>

            <!-- Interactive Queue Dispatch (After Commit) -->
            <template x-if="batchResult">
                <div class="space-y-4 animate-in fade-in duration-200">
                    <div class="p-4 bg-emerald-50 dark:bg-emerald-50 border border-emerald-300 dark:border-emerald-800 rounded-2xl">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-circle-check text-emerald-600 dark:text-emerald-600 text-lg"></i>
                                <div>
                                    <h4 class="text-xs font-black text-emerald-900 dark:text-emerald-800">وەجبەکە لە سیستەم تۆمارکرا و کۆدی وەرگرت!</h4>
                                    <span class="font-mono text-[10px] text-emerald-700 dark:text-emerald-600" x-text="batchResult.batch_code"></span>
                                </div>
                            </div>
                            <span class="text-xs font-black text-emerald-800 dark:text-emerald-700 font-mono" x-text="batchResult.notices.length + ' کەس'"></span>
                        </div>
                    </div>

                    <!-- Step-by-step Fast Dispatcher -->
                    <div class="bg-slate-50 dark:bg-slate-50 p-4 rounded-2xl border border-slate-200 dark:border-slate-200 text-center space-y-3">
                        <span class="text-xs font-bold text-slate-600 dark:text-slate-600 block">
                            پێشکەوتنی ناردنی خێرا (Step-by-step Queue):
                        </span>
                        
                        <div class="text-lg font-black text-slate-900 dark:text-slate-900" x-text="'کەسی ' + (activeQueueIndex + 1) + ' لە ' + batchResult.notices.length"></div>

                        <template x-if="batchResult.notices[activeQueueIndex]">
                            <div class="p-3 bg-white dark:bg-white rounded-xl border border-slate-200 dark:border-slate-200 inline-block text-xs text-right min-w-[280px]">
                                <div>ناو: <strong class="text-slate-900 dark:text-slate-900" x-text="batchResult.notices[activeQueueIndex].visitor_name"></strong></div>
                                <div>تابلۆ: <span class="font-mono font-bold text-sky-600" x-text="batchResult.notices[activeQueueIndex].plate_number"></span></div>
                                <div>تەلەفۆن: <span class="font-mono font-bold text-emerald-600" dir="ltr" x-text="batchResult.notices[activeQueueIndex].phone_number || 'نییە'"></span></div>
                            </div>
                        </template>

                        <div class="flex items-center justify-center gap-2 pt-2 flex-wrap">
                            <template x-if="apiEnabled">
                                <button type="button" @click="sendAllViaApi()" :disabled="apiSending"
                                        class="px-5 py-2.5 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-black text-xs rounded-xl shadow-lg shadow-emerald-600/30 transition flex items-center gap-2 cursor-pointer disabled:opacity-60">
                                    <i class="fa-brands fa-whatsapp text-sm" :class="apiSending ? 'animate-spin' : ''"></i>
                                    <span x-text="apiSending ? ('ناردنی ئۆتۆماتیکی (' + apiProgress + ' / ' + apiTotal + ')...') : '⚡ ناردنی ئۆتۆماتیکی هەموویان (WhatsApp API)'"></span>
                                </button>
                            </template>
                            <button type="button" @click="sendQueueItem(activeQueueIndex)" 
                                    class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-500 text-white font-black text-xs rounded-xl shadow-lg shadow-emerald-600/30 transition flex items-center gap-2 cursor-pointer">
                                <i class="fa-brands fa-whatsapp text-sm"></i>
                                <span>ناردن بۆ ئەم کەسە 🚀</span>
                            </button>
                            <button type="button" @click="sendAllBatch()" 
                                    class="px-5 py-2.5 bg-sky-600 hover:bg-sky-500 text-white font-black text-xs rounded-xl shadow-lg shadow-sky-600/30 transition flex items-center gap-2 cursor-pointer"
                                    title="کردنەوەی هەموویان بە دوای یەکدا (Allow Pop-ups چالاک بکە)">
                                <i class="fa-solid fa-paper-plane text-xs"></i>
                                <span>ناردن بۆ هەموویان پێکەوە</span>
                            </button>
                            <button type="button" @click="activeQueueIndex = Math.min(activeQueueIndex + 1, batchResult.notices.length - 1)" 
                                    class="px-3.5 py-2.5 bg-slate-200 dark:bg-slate-100 hover:bg-slate-300 dark:hover:bg-slate-200 text-slate-700 dark:text-slate-900 text-xs font-bold rounded-xl transition">
                                تێپەڕاندن (Next)
                            </button>
                        </div>

                        <template x-if="apiEnabled">
                            <div class="pt-2 flex items-center justify-center gap-3 text-[11px]">
                                <label class="inline-flex items-center gap-1.5 font-bold text-indigo-600 cursor-pointer">
                                    <input type="checkbox" x-model="includeGuarantorApi" class="w-3.5 h-3.5 rounded border-indigo-500 text-indigo-600">
                                    <span>ناردن بۆ مۆبایلی کەفیلیش بە ئۆتۆماتیکی</span>
                                </label>
                                <span x-show="apiTotal > 0" class="font-mono font-black text-emerald-600" x-text="apiProgress + ' / ' + apiTotal"></span>
                            </div>
                        </template>

                        <!-- Full List of Selected People with Direct WhatsApp / Viber (Citizen + Guarantor) -->
                        <div class="mt-3 pt-3 border-t border-slate-200 dark:border-slate-200 text-right max-h-56 overflow-y-auto space-y-1.5">
                            <template x-for="(item, idx) in batchResult.notices" :key="item.id">
                                <div class="flex items-center justify-between gap-2 p-2 rounded-xl bg-white dark:bg-white border border-slate-200 dark:border-slate-200 text-[11px]">
                                    <div>
                                        <span class="font-mono text-slate-600 ml-1" x-text="(idx + 1) + '.'"></span>
                                        <strong class="text-slate-900 dark:text-slate-900" x-text="item.visitor_name"></strong>
                                        <span class="font-mono text-sky-500 mr-1" x-text="'(' + item.plate_number + ')'"></span>
                                        <template x-if="item.guarantor_name">
                                            <span class="block text-[10px] text-indigo-600 font-bold" x-text="'کەفیل: ' + item.guarantor_name + (item.guarantor_phone ? ' - ' + item.guarantor_phone : '')"></span>
                                        </template>
                                    </div>
                                    <div class="flex items-center gap-1 shrink-0">
                                        <template x-if="item.whatsapp_url">
                                            <a :href="item.whatsapp_url" target="_blank" class="px-2 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-bold flex items-center gap-1"><i class="fa-brands fa-whatsapp"></i></a>
                                        </template>
                                        <template x-if="item.viber_url">
                                            <a :href="item.viber_url" target="_blank" class="px-2 py-1 rounded-lg bg-purple-600 hover:bg-purple-500 text-white font-bold flex items-center gap-1"><i class="fa-brands fa-viber"></i></a>
                                        </template>
                                        <template x-if="item.guarantor_whatsapp_url">
                                            <a :href="item.guarantor_whatsapp_url" target="_blank" class="px-2 py-1 rounded-lg bg-emerald-800 hover:bg-emerald-700 border border-indigo-400/50 text-white font-bold flex items-center gap-1 text-[10px]"><i class="fa-brands fa-whatsapp"></i> کەفیل</a>
                                        </template>
                                        <template x-if="item.guarantor_viber_url">
                                            <a :href="item.guarantor_viber_url" target="_blank" class="px-2 py-1 rounded-lg bg-indigo-700 hover:bg-indigo-600 text-white font-bold flex items-center gap-1 text-[10px]"><i class="fa-brands fa-viber"></i> کەفیل</a>
                                        </template>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <div class="pt-2 flex items-center justify-between border-t border-slate-200 dark:border-slate-200">
                        <a :href="'{{ route('booklet_notices.index') }}?batch=' + batchResult.batch_code" 
                           class="px-4 py-2 bg-sky-600 hover:bg-sky-500 text-white text-xs font-bold rounded-xl shadow transition flex items-center gap-1.5">
                            <i class="fa-solid fa-chart-pie"></i>
                            <span>بڕۆ بۆ پەڕەی ئاماری ئەم وەجبەیە</span>
                        </a>
                        <button type="button" @click="showBatchModal = false; window.location.reload();" 
                                class="px-4 py-2 bg-slate-200 dark:bg-slate-100 text-slate-700 dark:text-slate-700 text-xs font-bold rounded-xl">
                            تەواو و نوێکردنەوەی پەڕە
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </div>

</div>
@endsection
