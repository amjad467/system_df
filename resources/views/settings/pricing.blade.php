@extends('layouts.app')

@section('title', 'ڕێکخستنەکانی سیستەم - بەڕێوەبەر و نرخەکان')

@section('content')
<div class="w-full max-w-[1600px] mx-auto space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-slate-900/80 p-5 rounded-2xl border border-slate-800 shadow-xl">
        <div>
            <h2 class="text-xl sm:text-2xl font-black text-white flex items-center gap-2">
                <i class="fa-solid fa-sliders text-amber-400"></i>
                <span>ڕێکخستنەکانی سیستەم (سۆپەر ئەدمین)</span>
            </h2>
            <p class="text-xs sm:text-sm text-slate-400 mt-1">دیاریکردنی بەڕێوەبەری سەرەکی بۆ نووسراوە فەرمییەکان، دەستکاریکردنی بڕی رسومات، پول، فۆڕم و کەشف.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('settings.lookups', ['tab' => 'directors']) }}" class="px-3.5 py-2 bg-indigo-600/20 hover:bg-indigo-600/30 text-indigo-300 border border-indigo-500/30 text-xs font-bold rounded-xl transition flex items-center gap-1.5">
                <i class="fa-solid fa-user-tie"></i> لیستی سەرجەم بەڕێوەبەران
            </a>
            <a href="{{ route('dashboard') }}" class="px-3.5 py-2 bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-bold rounded-xl border border-slate-700 transition flex items-center gap-1">
                <i class="fa-solid fa-arrow-right ml-1"></i> گەڕانەوە
            </a>
        </div>
    </div>

    <!-- Main Settings Form -->
    <form action="{{ route('settings.pricing.update') }}" method="POST" class="space-y-6">
        @csrf

        <!-- ==========================================
             SECTION 1: DIRECTOR SELECTION (ڕێکخستنی هەڵبژاردنی بەڕێوەبەر)
             ========================================== -->
        <div class="bg-gradient-to-br from-slate-900 via-slate-850 to-indigo-950/60 border-2 border-indigo-500/50 rounded-2xl shadow-2xl p-5 sm:p-6 space-y-4 relative overflow-hidden">
            <div class="absolute -top-12 -left-12 w-36 h-36 bg-indigo-600/10 rounded-full blur-2xl pointer-events-none"></div>

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-slate-700/80 pb-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-indigo-500/20 text-indigo-400 flex items-center justify-center text-lg border border-indigo-500/30 shadow-inner">
                        <i class="fa-solid fa-stamp"></i>
                    </div>
                    <div>
                        <h3 class="text-sm sm:text-base font-black text-white flex items-center gap-2">
                            <span>ڕێکخستنی هەڵبژاردنی بەڕێوەبەر بۆ نووسراوە فەرمییەکان</span>
                            <span class="text-[10px] px-2 py-0.5 rounded-full bg-indigo-500/20 text-indigo-300 font-bold">داواکراو</span>
                        </h3>
                        <p class="text-xs text-slate-400">ناوی ئەو بەڕێوەبەرەی لێرە دیاری دەکەیت، لەسەر هەموو نووسراوەکان دەردەکەوێت (قەدەغەکردنی هاتووچۆ، پووچەڵکردنەوە، پشکنین، بەڵێننامە).</p>
                    </div>
                </div>

                @if($activeDirector)
                    <div class="flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-emerald-500/20 border border-emerald-500/40 text-emerald-300 text-xs font-black shadow">
                        <i class="fa-solid fa-circle-check text-emerald-400"></i>
                        <span>بەڕێوەبەری سەرەکی ئێستا:</span>
                        <span class="text-white underline">{{ $activeDirector->name }}</span>
                    </div>
                @endif
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-end pt-2">
                <!-- Dropdown Selector -->
                <div class="lg:col-span-7 space-y-1.5">
                    <label class="block text-xs font-bold text-slate-200 flex items-center gap-1.5">
                        <i class="fa-solid fa-user-tie text-indigo-400"></i>
                        <span>هەڵبژاردنی بەڕێوەبەر لە لیستەکە:</span>
                    </label>
                    <div class="relative">
                        <select name="active_director_id" class="w-full bg-slate-900 border-2 border-indigo-500/60 focus:border-indigo-400 rounded-xl px-3.5 py-2.5 text-sm font-bold text-white focus:outline-none transition shadow-inner">
                            @foreach($directors as $dir)
                                <option value="{{ $dir->id }}" {{ $dir->is_active ? 'selected' : '' }}>
                                    {{ $dir->name }} {{ $dir->is_active ? ' ★ (بەڕێوەبەری سەرەکی چالاک)' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Quick Add New Director Name -->
                <div class="lg:col-span-5 space-y-1.5">
                    <label class="block text-xs font-bold text-slate-300 flex items-center gap-1.5">
                        <i class="fa-solid fa-user-plus text-emerald-400"></i>
                        <span>یان ناوی بەڕێوەبەری نوێ بنووسە:</span>
                    </label>
                    <div class="flex gap-2">
                        <input type="text" name="new_director_name" placeholder="بۆ نموونە: عەمید هێمن مامەند"
                               class="flex-1 bg-slate-900 border border-slate-700 focus:border-emerald-500 rounded-xl px-3.5 py-2.5 text-xs text-white placeholder-slate-500 focus:outline-none transition">
                        <label class="flex items-center gap-1 px-2.5 bg-slate-800 border border-slate-700 rounded-xl text-[11px] text-slate-300 cursor-pointer select-none" title="ئەگەر چێک بکرێت، یەکسەر دەبێتە بەڕێوەبەری سەرەکی چالاک">
                            <input type="checkbox" name="make_new_director_active" value="1" checked class="rounded border-slate-700 text-indigo-600 focus:ring-0">
                            <span>چالاکبێت</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="pt-2 flex items-center justify-between text-[11px] text-slate-400 border-t border-slate-800">
                <span class="flex items-center gap-1.5 text-indigo-300">
                    <i class="fa-solid fa-circle-info"></i>
                    دەتوانیت دوگمەی خوارەوە دابگریت بۆ پاشەکەوتکردنی بەڕێوەبەر و نرخەکان بەیەکەوە.
                </span>
                <a href="{{ route('settings.lookups', ['tab' => 'directors']) }}" class="text-xs text-indigo-400 hover:text-indigo-300 font-bold underline">
                    بەڕێوەبردنی تەواوی لیستەکە و سڕینەوە ←
                </a>
            </div>
        </div>

        <!-- ==========================================
             SECTION 2: TRANSACTION FEES (ڕسوومات و نرخەکان)
             ========================================== -->
        <div class="bg-slate-800/80 border border-slate-700/80 rounded-2xl shadow-xl overflow-hidden p-4 sm:p-5 space-y-5">
            <div class="flex items-center justify-between border-b border-slate-700 pb-3">
                <h3 class="text-sm sm:text-base font-bold text-white flex items-center gap-2">
                    <i class="fa-solid fa-money-bill-wave text-amber-400"></i>
                    <span>بڕی رسومات، فۆڕم، پول و کەشفی جۆرەکانی مامەڵە</span>
                </h3>
                <span class="text-xs text-slate-400 font-mono">بە دیناری عێراقی (IQD)</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-right text-sm text-slate-200">
                    <thead class="bg-slate-900/90 text-slate-400 text-[11px] uppercase border-b border-slate-700">
                        <tr>
                            <th class="px-2.5 py-2.5 text-right whitespace-nowrap">جۆری مامەڵە</th>
                            <th class="px-1.5 py-2.5 text-center whitespace-nowrap">١ ساڵ (د.ع)</th>
                            <th class="px-1.5 py-2.5 text-center whitespace-nowrap">٢ ساڵ (د.ع)</th>
                            <th class="px-1.5 py-2.5 text-center whitespace-nowrap">٣ ساڵ (د.ع)</th>
                            <th class="px-1.5 py-2.5 text-center whitespace-nowrap">پول (د.ع)</th>
                            <th class="px-1.5 py-2.5 text-center whitespace-nowrap">فۆڕم (د.ع)</th>
                            <th class="px-1.5 py-2.5 text-center whitespace-nowrap text-emerald-400">ڕەسمی پوول</th>
                            <th class="px-1.5 py-2.5 text-center whitespace-nowrap text-emerald-400">ڕەسمی تەسدیق</th>
                            <th class="px-1.5 py-2.5 text-center whitespace-nowrap">سزا (د.ع)</th>
                            <th class="px-1.5 py-2.5 text-center whitespace-nowrap">کەشف (د.ع)</th>
                            <th class="px-1.5 py-2.5 text-center whitespace-nowrap">کەشفى پاس</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-700/50">
                        @foreach($transactionTypes as $tt)
                            <tr class="hover:bg-slate-700/30 transition">
                                <td class="px-2.5 py-2 font-bold text-sky-400 whitespace-nowrap">
                                    {{ $tt->name_kurdish }}
                                    <span class="block text-[10px] text-slate-500 font-mono">{{ $tt->name_english }}</span>
                                </td>
                                <td class="px-1.5 py-2 text-center">
                                    <input type="number" name="prices[{{ $tt->id }}][pay_1_year]" value="{{ (int)$tt->pay_1_year }}" class="w-20 bg-slate-900 border border-slate-700 rounded-lg px-2 py-1 text-xs font-mono text-center text-slate-100">
                                </td>
                                <td class="px-1.5 py-2 text-center">
                                    <input type="number" name="prices[{{ $tt->id }}][pay_2_year]" value="{{ (int)$tt->pay_2_year }}" class="w-20 bg-slate-900 border border-slate-700 rounded-lg px-2 py-1 text-xs font-mono text-center text-slate-100">
                                </td>
                                <td class="px-1.5 py-2 text-center">
                                    <input type="number" name="prices[{{ $tt->id }}][pay_3_year]" value="{{ (int)$tt->pay_3_year }}" class="w-20 bg-slate-900 border border-slate-700 rounded-lg px-2 py-1 text-xs font-mono text-center text-slate-100">
                                </td>
                                @php $isPledgeRow = ($tt->id == 6 || str_contains($tt->name_kurdish, 'بەڵێننامە')); @endphp
                                <td class="px-1.5 py-2 text-center">
                                    @if($isPledgeRow)
                                        <input type="hidden" name="prices[{{ $tt->id }}][stamp_pay]" value="0">
                                        <span class="text-slate-600 font-mono text-xs">—</span>
                                    @else
                                        <input type="number" name="prices[{{ $tt->id }}][stamp_pay]" value="{{ (int)$tt->stamp_pay }}" class="w-[72px] bg-slate-900 border border-slate-700 rounded-lg px-1.5 py-1 text-xs font-mono text-center text-slate-100">
                                    @endif
                                </td>
                                <td class="px-1.5 py-2 text-center">
                                    <input type="number" name="prices[{{ $tt->id }}][form_pay]" value="{{ (int)$tt->form_pay }}" class="w-[72px] bg-slate-900 border border-slate-700 rounded-lg px-1.5 py-1 text-xs font-mono text-center text-slate-100">
                                </td>
                                <td class="px-1.5 py-2 text-center">
                                    @if($isPledgeRow)
                                        <input type="number" name="prices[{{ $tt->id }}][pledge_stamp_pay]" value="{{ (int)($tt->pledge_stamp_pay ?? $tt->stamp_pay ?? 4000) }}" class="w-[72px] bg-slate-900 border border-emerald-500/60 rounded-lg px-1.5 py-1 text-xs font-mono text-center text-emerald-300 font-bold">
                                    @else
                                        <input type="hidden" name="prices[{{ $tt->id }}][pledge_stamp_pay]" value="0">
                                        <span class="text-slate-600 font-mono text-xs">—</span>
                                    @endif
                                </td>
                                <td class="px-1.5 py-2 text-center">
                                    @if($isPledgeRow)
                                        <input type="number" name="prices[{{ $tt->id }}][pledge_tasdiq_pay]" value="{{ (int)($tt->pledge_tasdiq_pay ?? 3000) }}" class="w-[72px] bg-slate-900 border border-emerald-500/60 rounded-lg px-1.5 py-1 text-xs font-mono text-center text-emerald-300 font-bold">
                                    @else
                                        <input type="hidden" name="prices[{{ $tt->id }}][pledge_tasdiq_pay]" value="0">
                                        <span class="text-slate-600 font-mono text-xs">—</span>
                                    @endif
                                </td>
                                <td class="px-1.5 py-2 text-center">
                                    <input type="number" name="prices[{{ $tt->id }}][fine_pay]" value="{{ (int)$tt->fine_pay }}" class="w-20 bg-slate-900 border border-slate-700 rounded-lg px-2 py-1 text-xs font-mono text-center text-amber-400">
                                </td>
                                <td class="px-1.5 py-2 text-center">
                                    <input type="number" name="prices[{{ $tt->id }}][inspection_pay]" value="{{ (int)$tt->inspection_pay }}" class="w-20 bg-slate-900 border border-slate-700 rounded-lg px-2 py-1 text-xs font-mono text-center text-indigo-300">
                                </td>
                                <td class="px-1.5 py-2 text-center">
                                    <input type="number" name="prices[{{ $tt->id }}][bus_inspection_pay]" value="{{ (int)$tt->bus_inspection_pay }}" class="w-20 bg-slate-900 border border-slate-700 rounded-lg px-2 py-1 text-xs font-mono text-center text-indigo-300">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-between gap-3 border-t border-slate-700 pt-4">
                <div class="text-xs text-slate-400 flex items-center gap-1.5">
                    <i class="fa-solid fa-shield-halved text-emerald-400"></i>
                    <span>سەرجەم گۆڕانکارییەکان لە لۆگی سیستەمدا بە ناوی ئەدمین تۆمار دەکرێن.</span>
                </div>
                <button type="submit" class="w-full sm:w-auto px-8 py-3 bg-gradient-to-r from-amber-600 to-amber-500 hover:from-amber-500 hover:to-amber-400 text-white font-bold text-sm rounded-xl shadow-xl shadow-amber-600/30 transition flex items-center justify-center gap-2">
                    <i class="fa-solid fa-floppy-disk text-lg"></i>
                    <span>پاشەکەوتکردن و نوێکردنەوەی تەواوی ڕێکخستنەکان</span>
                </button>
            </div>
        </div>
    </form>

    <!-- ==========================================
         SECTION 3: FREE WHATSAPP API (Evolution API / QR Code)
         ========================================== -->
    @if(auth()->user()->isAdmin())
    <div class="bg-slate-800/80 border border-emerald-500/40 rounded-2xl shadow-xl p-6 space-y-5" x-data="{
        waStatus: '...',
        waConnected: false,
        waError: '',
        qrBase64: '',
        loadingQr: false,
        testPhone: '',
        testMsg: '',
        async checkStatus() {
            this.waError = '';
            try {
                let r = await fetch('{{ route('settings.whatsapp.status') }}', { headers: { 'Accept': 'application/json' } });
                let d = await r.json();
                this.waConnected = Boolean(d.connected);
                this.waStatus = d.connected ? 'پەیوەستە (Connected)' : (d.state || 'پەیوەست نییە');
                if (d.error) this.waError = d.error;
            } catch(e) { this.waError = 'هەڵە لە پشکنینی دۆخ'; }
        },
        async loadQr() {
            this.loadingQr = true;
            this.waError = '';
            this.qrBase64 = '';
            try {
                let r = await fetch('{{ route('settings.whatsapp.qr') }}', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
                });
                let d = await r.json();
                if (d.connected) {
                    this.waConnected = true;
                    this.waStatus = 'پەیوەستە (Connected)';
                } else if (d.base64) {
                    this.qrBase64 = d.base64;
                } else if (d.error) {
                    this.waError = d.error;
                }
            } catch(e) { this.waError = 'هەڵە لە دروستکردنی QR Code'; }
            this.loadingQr = false;
        },
        async logoutWa() {
            if (!confirm('ئایا دڵنیایت لە پچڕاندنی ژمارەی ئێستا بۆ ئەوەی ژمارەیەکی تر سکان بکەیت؟')) return;
            let r = await fetch('{{ route('settings.whatsapp.logout') }}', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
            });
            let d = await r.json();
            alert(d.message || 'تەواو');
            this.waConnected = false;
            this.qrBase64 = '';
            this.checkStatus();
        },
        async sendTest() {
            if (!this.testPhone) return alert('ژمارەی مۆبایل بنووسە');
            this.testMsg = 'خەریکی ناردنە...';
            let r = await fetch('{{ route('settings.whatsapp.test') }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                body: JSON.stringify({ phone: this.testPhone })
            });
            let d = await r.json();
            this.testMsg = d.success ? '✅ نامەکە بە سەرکەوتوویی نێردرا!' : ('❌ ' + (d.error || 'هەڵە'));
        }
    }" x-init="checkStatus()">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-700 pb-3">
            <div>
                <h3 class="text-base font-black text-emerald-400 flex items-center gap-2">
                    <i class="fa-brands fa-whatsapp text-xl"></i>
                    <span>بەستنەوەی واتسئەپی بێ‌بەرامبەر (ناردنی ئۆتۆماتیکی وەجبە)</span>
                </h3>
                <p class="text-xs text-slate-400 mt-0.5">بۆ ناردنی دەیان نامە بە یەک کلیک بەبێ کردنەوەی پەنجەرە — لە هەر کاتدا دەتوانیت ژمارەکە بگۆڕیت.</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="px-3 py-1 rounded-full text-xs font-black border"
                      :class="waConnected ? 'bg-emerald-500/20 text-emerald-300 border-emerald-500/50' : 'bg-amber-500/20 text-amber-300 border-amber-500/40'"
                      x-text="waStatus"></span>
                <button type="button" @click="checkStatus()" class="px-2.5 py-1 rounded-lg bg-slate-700 hover:bg-slate-600 text-xs text-white font-bold">نوێکردنەوە</button>
            </div>
        </div>

        <form action="{{ route('settings.whatsapp.update') }}" method="POST" class="space-y-4">
            @csrf
            <label class="flex items-center gap-2.5 p-3 rounded-xl bg-slate-900/80 border border-slate-700 cursor-pointer">
                <input type="checkbox" name="whatsapp_enabled" value="1" {{ ($whatsappConfig['enabled'] ?? false) ? 'checked' : '' }} class="w-4 h-4 rounded border-emerald-500 text-emerald-500 bg-slate-950">
                <span class="text-xs font-black text-white">چالاککردنی ناردنی ئۆتۆماتیکی لە ڕێگەی WhatsApp API</span>
            </label>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1">ناونیشانی سێرڤەر (API URL)</label>
                    <input type="text" name="whatsapp_api_url" value="{{ $whatsappConfig['api_url'] ?? 'http://172.17.0.1:8081' }}" dir="ltr" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-xs font-mono text-white">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1">کلیلی نهێنی (API Key)</label>
                    <input type="text" name="whatsapp_api_key" value="{{ $whatsappConfig['api_key'] ?? 'customs_secret_key_2026' }}" dir="ltr" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-xs font-mono text-white">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1">ناوی دانیشتن (Instance Name)</label>
                    <input type="text" name="whatsapp_instance_name" value="{{ $whatsappConfig['instance'] ?? 'customs_bot' }}" dir="ltr" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-xs font-mono text-white">
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" @click="loadQr()" :disabled="loadingQr" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-black rounded-xl shadow transition flex items-center gap-1.5">
                        <i class="fa-solid fa-qrcode"></i>
                        <span x-text="loadingQr ? 'ئامادەکردن...' : 'پیشاندانی QR Code بۆ بەستنەوە'"></span>
                    </button>
                    <button type="button" @click="logoutWa()" class="px-4 py-2 bg-rose-950/70 hover:bg-rose-900 border border-rose-500/40 text-rose-300 text-xs font-bold rounded-xl transition flex items-center gap-1.5">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <span>پچڕاندن / گۆڕینی ژمارە</span>
                    </button>
                </div>
                <button type="submit" class="px-6 py-2 bg-sky-600 hover:bg-sky-500 text-white text-xs font-black rounded-xl shadow transition">
                    پاشەکەوتکردنی ڕێکخستنی WhatsApp
                </button>
            </div>
        </form>

        <template x-if="waError">
            <div class="p-3 rounded-xl bg-rose-950/50 border border-rose-500/40 text-xs text-rose-300 font-bold" x-text="waError"></div>
        </template>

        <template x-if="qrBase64">
            <div class="p-4 rounded-2xl bg-white text-center max-w-xs mx-auto space-y-2 shadow-xl">
                <img :src="qrBase64.startsWith('data:') ? qrBase64 : ('data:image/png;base64,' + qrBase64)" class="w-56 h-56 mx-auto" alt="WhatsApp QR Code">
                <p class="text-xs font-black text-slate-900">لە مۆبایلەکەت WhatsApp -> Linked Devices بکەرەوە و ئەم کۆدە سکان بکە</p>
            </div>
        </template>

        <div class="pt-3 border-t border-slate-700/70 flex flex-col sm:flex-row items-center gap-2">
            <input type="text" x-model="testPhone" dir="ltr" placeholder="ژمارە بۆ تاقیکردنەوە: 07701234567" class="w-full sm:w-64 bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-xs font-mono text-white">
            <button type="button" @click="sendTest()" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold rounded-xl transition">ناردنی نامەی تاقیکردنەوە</button>
            <span class="text-xs font-bold text-emerald-300" x-text="testMsg"></span>
        </div>
    </div>
    @endif
</div>
@endsection
