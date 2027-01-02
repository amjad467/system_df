<!DOCTYPE html>
<html lang="ckb" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>چوونەژوورەوەی فەرمانبەران - بەڕێوەبەرایەتی گومرگی سلێمانی</title>

    <!-- PWA Meta Tags & Icons -->
    <link rel="manifest" href="/manifest.json">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="دەفتەری گومرگ">
    <meta name="theme-color" content="#0f172a">
    <link rel="icon" type="image/png" sizes="32x32" href="/icons/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="192x192" href="/icons/icon-192x192.png">
    <link rel="apple-touch-icon" href="/icons/apple-touch-icon.png">

    <!-- Local Fonts -->
    <link rel="preload" href="/vendor/fonts/Vazirmatn-Variable.woff2" as="font" type="font/woff2" crossorigin>
    <link href="/vendor/fonts/vazirmatn.css" rel="stylesheet">

    <script>
        window.__pwaInstallPrompt = null;
        window.addEventListener('beforeinstallprompt', function(e) {
            e.preventDefault();
            window.__pwaInstallPrompt = e;
        });
    </script>
    <script src="/vendor/tailwind/tailwindcss.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Vazirmatn', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <script defer src="/vendor/alpine/alpine.min.js"></script>
    <link rel="stylesheet" href="/vendor/fontawesome/css/all.min.css">
    <style>
        body {
            font-family: 'Vazirmatn', sans-serif;
            padding-top: env(safe-area-inset-top, 0px);
            padding-bottom: env(safe-area-inset-bottom, 0px);
        }
        [x-cloak] { display: none !important; }
        .academic-grid {
            background-image:
                radial-gradient(circle at 15% 20%, rgba(14, 165, 233, 0.08) 0%, transparent 45%),
                radial-gradient(circle at 85% 80%, rgba(30, 58, 138, 0.08) 0%, transparent 45%),
                linear-gradient(to right, rgba(15, 23, 42, 0.025) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(15, 23, 42, 0.025) 1px, transparent 1px);
            background-size: 100% 100%, 100% 100%, 36px 36px, 36px 36px;
        }
    </style>
</head>
<body x-data="{
    deferredPrompt: null,
    showIosModal: false,
    showPassword: false,
    canInstall: false,
    isInstalled: (window.matchMedia && window.matchMedia('(display-mode: standalone)').matches) || window.navigator.standalone === true,
    isIos: /iPad|iPhone|iPod/.test(navigator.userAgent) && !window.MSStream,
    initPwa() {
        if (window.__pwaInstallPrompt) {
            this.deferredPrompt = window.__pwaInstallPrompt;
            this.canInstall = true;
        }
        window.addEventListener('beforeinstallprompt', (e) => {
            e.preventDefault();
            window.__pwaInstallPrompt = e;
            this.deferredPrompt = e;
            this.canInstall = true;
        });
        window.addEventListener('appinstalled', () => {
            this.isInstalled = true;
            this.canInstall = false;
            window.__pwaInstallPrompt = null;
        });
    },
    async promptInstall() {
        const prompt = this.deferredPrompt || window.__pwaInstallPrompt;
        if (prompt) {
            prompt.prompt();
            const { outcome } = await prompt.userChoice;
            if (outcome === 'accepted') {
                this.isInstalled = true;
            }
            this.deferredPrompt = null;
            window.__pwaInstallPrompt = null;
        } else if (this.isIos) {
            this.showIosModal = true;
        } else if (window.location.protocol !== 'https:' && window.location.hostname !== 'localhost' && window.location.hostname !== '127.0.0.1') {
            alert('بۆ دابەزاندنی ئەپەکە لەسەر کۆمپیوتەر، پێویستە سایتەکە بە HTTPS بکەیتەوە (https://gumrgsulaimani.com).');
        } else {
            alert('بۆ دابەزاندنی ئەپەکە لەسەر کۆمپیوتەر (Chrome / Edge):\n١. لە بەشی سەرەوەی لای چەپ/ڕاستی ئەدرێس بارەکە کلیک لە ئایکۆنی دابەزاندن (Install) بکە، یان\n٢. لە مێنۆی سێ خاڵەکە (⋮) بچۆرە سەر [Cast, save, and share] -> [Install page as app...].');
        }
    }
}" x-init="initPwa()" class="bg-slate-100 academic-grid min-h-screen flex flex-col items-center justify-center p-4 sm:p-6 selection:bg-sky-600 selection:text-white">

    <!-- iOS Install Helper Modal -->
    <div x-show="showIosModal" x-cloak class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="bg-white border border-slate-200 rounded-3xl max-w-sm w-full p-6 text-center space-y-4 shadow-2xl">
            <div class="w-14 h-14 rounded-2xl bg-sky-50 border border-sky-200 text-sky-700 flex items-center justify-center mx-auto text-2xl">
                <i class="fa-brands fa-apple"></i>
            </div>
            <div>
                <h3 class="text-base font-black text-slate-900">دامەزراندن لەسەر iPhone و iPad</h3>
                <p class="text-xs text-slate-600 mt-1">بۆ کارپێکردن وەک ئەپی سەربەخۆ لەسەر مۆبایلەکەت:</p>
            </div>
            <div class="bg-slate-50 border border-slate-200 rounded-2xl p-3.5 text-right space-y-3 text-xs text-slate-800">
                <div class="flex items-start gap-2.5">
                    <span class="w-5 h-5 rounded-full bg-sky-600 text-white flex items-center justify-center font-bold text-[10px] shrink-0 mt-0.5">١</span>
                    <span>لە بنی وێبگەڕی Safari کلیک لە دوگمەی <strong>هاوبەشکردن (Share <i class="fa-solid fa-arrow-up-from-bracket text-sky-600"></i>)</strong> بکە.</span>
                </div>
                <div class="flex items-start gap-2.5">
                    <span class="w-5 h-5 rounded-full bg-sky-600 text-white flex items-center justify-center font-bold text-[10px] shrink-0 mt-0.5">٢</span>
                    <span>بڕۆ خوارەوە و کلیک لە <strong>زیادکردن بۆ شاشەی سەرەکی (Add to Home Screen <i class="fa-regular fa-square-plus text-emerald-600"></i>)</strong> بکە.</span>
                </div>
                <div class="flex items-start gap-2.5">
                    <span class="w-5 h-5 rounded-full bg-sky-600 text-white flex items-center justify-center font-bold text-[10px] shrink-0 mt-0.5">٣</span>
                    <span>لە سەرەوە کلیک لە <strong>Add</strong> بکە. پیرۆزە، وەک ئەپ زیاد بوو!</span>
                </div>
            </div>
            <button type="button" @click="showIosModal = false" class="w-full py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-xl transition cursor-pointer">
                تێگەیشتم (داخستن)
            </button>
        </div>
    </div>

    <!-- Main Academic & Institutional Login Container -->
    <div class="w-full max-w-4xl space-y-4">

        <!-- Unified Two-Column Executive Card -->
        <div class="bg-white rounded-3xl shadow-[0_24px_60px_-15px_rgba(15,23,42,0.22)] border border-slate-200/90 overflow-hidden grid grid-cols-1 lg:grid-cols-12">

            <!-- Institutional Crest Panel (Top on mobile, Left on desktop RTL) -->
            <div class="order-1 lg:order-2 lg:col-span-5 bg-gradient-to-br from-slate-900 via-sky-950 to-slate-900 text-white p-7 sm:p-9 flex flex-col justify-between relative overflow-hidden">
                <!-- Subtle Decorative Crest Watermark & Rings -->
                <div class="absolute -top-20 -left-20 w-64 h-64 rounded-full bg-sky-500/10 blur-2xl pointer-events-none"></div>
                <div class="absolute -bottom-24 -right-24 w-72 h-72 rounded-full bg-amber-500/10 blur-3xl pointer-events-none"></div>
                <div class="absolute inset-0 opacity-[0.04] pointer-events-none" style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 20px 20px;"></div>

                <!-- Top Institutional Hierarchy -->
                <div class="relative z-10 text-center space-y-4">
                    <div class="inline-flex items-center justify-center w-24 h-24 sm:w-28 sm:h-28 rounded-3xl bg-white/10 backdrop-blur-md border border-amber-300/30 shadow-2xl p-3 mx-auto">
                        <img src="{{ asset('images/krg_logo.png') }}" alt="لۆگۆی حکومەتی هەرێمی کوردستان" class="w-full h-full object-contain drop-shadow-lg">
                    </div>

                    <div class="space-y-1">
                        <p class="text-[11px] font-bold tracking-wide text-amber-300/95">حکومەتی هەرێمی کوردستان • عێراق</p>
                        <p class="text-xs font-semibold text-sky-200/90">وەزارەتی دارایی و ئابوری • بەڕێوەبەرایەتی گشتی گومرگ</p>
                        <h1 class="text-xl sm:text-2xl font-black text-white pt-1 leading-snug">
                            بەڕێوەبەرایەتی گومرگی سلێمانی
                        </h1>
                    </div>

                    <div class="w-16 h-0.5 bg-gradient-to-r from-transparent via-amber-400/80 to-transparent mx-auto"></div>

                    <div class="bg-white/5 border border-white/10 rounded-2xl px-4 py-3 backdrop-blur-sm">
                        <span class="text-[10px] font-bold text-sky-300 block mb-0.5">پۆرتاڵی فەرمی ئەلیکترۆنی</span>
                        <p class="text-xs sm:text-sm font-black text-white leading-relaxed">
                            سیستەمی دەرهێنانی دەفتەری ئۆتۆمبێلی گەشتیاری
                        </p>
                    </div>
                </div>

                <!-- Bottom Academic/Security Footer -->
                <div class="relative z-10 hidden lg:flex items-center justify-between pt-6 mt-6 border-t border-white/10 text-[11px] text-slate-300">
                    <span class="flex items-center gap-1.5">
                        <i class="fa-solid fa-shield-halved text-emerald-400"></i>
                        <span>پارێزراو و چاودێریکراو</span>
                    </span>
                    <span class="font-mono text-sky-300/90 font-bold">v2.0 • {{ date('Y') }}</span>
                </div>
            </div>

            <!-- Login Form Panel (Bottom on mobile, Right on desktop RTL) -->
            <div class="order-2 lg:order-1 lg:col-span-7 p-6 sm:p-10 flex flex-col justify-center space-y-5 bg-white">
                <!-- Form Heading -->
                <div class="space-y-1 border-b border-slate-200 pb-4">
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="text-lg sm:text-xl font-black text-slate-900 flex items-center gap-2.5">
                            <span class="w-9 h-9 rounded-xl bg-sky-50 border border-sky-200 text-sky-700 flex items-center justify-center text-sm shrink-0">
                                <i class="fa-solid fa-right-to-bracket fa-flip-horizontal"></i>
                            </span>
                            <span>چوونەژوورەوەی فەرمانبەران</span>
                        </h2>
                        <span class="hidden sm:inline-flex items-center gap-1.5 text-[11px] font-bold px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 border border-slate-200">
                            <i class="fa-solid fa-lock text-sky-600 text-[10px]"></i>
                            دەستپێگەیشتنی ڕێگەپێدراو
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 pr-11">تکایە ناوی بەکارهێنەر و وشەی تێپەڕی تایبەت بە خۆت بنووسە</p>
                </div>

                <!-- Flash & Validation Messages -->
                @if(session('success'))
                    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl text-xs font-bold flex items-center gap-2.5">
                        <i class="fa-solid fa-circle-check text-emerald-600 text-base shrink-0"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-2xl text-xs font-bold space-y-1">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-circle-exclamation text-rose-600 text-base shrink-0"></i>
                            <span>{{ $errors->first() }}</span>
                        </div>
                        @if(app()->environment('local'))
                            <div class="text-[11px] text-amber-700 font-normal pr-6">بۆ چوونەژوورەوەی ڕاستەوخۆ دەتوانیت لە خوارەوە یەکێک لە ئەکاونتەکان کلیک بکەیت.</div>
                        @endif
                    </div>
                @endif

                <!-- Login Form -->
                <form action="{{ route('login') }}" method="POST" class="space-y-4" id="loginForm">
                    @csrf
                    <div>
                        <label for="emailInput" class="block text-xs font-black text-slate-700 mb-1.5">
                            ناوی بەکارهێنەر / ئیمەیڵ <span class="text-slate-400 font-semibold">(Username / Email)</span>
                        </label>
                        <div class="relative">
                            <input type="text" id="emailInput" name="email" required
                                   placeholder="admin یان admin@customs.gov.krd" dir="ltr"
                                   autocapitalize="none" autocomplete="username" spellcheck="false"
                                   value="{{ old('email') }}"
                                   class="w-full h-12 bg-slate-50 border border-slate-300 rounded-xl pr-11 pl-4 text-sm font-semibold text-slate-900 placeholder-slate-400 focus:bg-white focus:border-sky-600 focus:ring-4 focus:ring-sky-500/15 focus:outline-none transition">
                            <i class="fa-solid fa-user absolute right-3.5 top-4 text-slate-400 text-sm pointer-events-none"></i>
                        </div>
                    </div>

                    <div>
                        <label for="passwordInput" class="block text-xs font-black text-slate-700 mb-1.5">
                            وشەی تێپەڕ <span class="text-slate-400 font-semibold">(Password)</span>
                        </label>
                        <div class="relative">
                            <input :type="showPassword ? 'text' : 'password'" id="passwordInput" name="password" required
                                   placeholder="••••••••" dir="ltr"
                                   autocomplete="current-password"
                                   class="w-full h-12 bg-slate-50 border border-slate-300 rounded-xl pr-11 pl-11 text-sm font-semibold text-slate-900 placeholder-slate-400 focus:bg-white focus:border-sky-600 focus:ring-4 focus:ring-sky-500/15 focus:outline-none transition">
                            <i class="fa-solid fa-lock absolute right-3.5 top-4 text-slate-400 text-sm pointer-events-none"></i>
                            <button type="button" @click="showPassword = !showPassword"
                                    class="absolute left-3 top-3 w-7 h-7 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-200/70 flex items-center justify-center transition cursor-pointer"
                                    :title="showPassword ? 'شاردنەوەی وشەی تێپەڕ' : 'پیشاندانی وشەی تێپەڕ'">
                                <i class="fa-solid text-xs" :class="showPassword ? 'fa-eye-slash' : 'fa-eye'"></i>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between text-xs text-slate-600 pt-0.5">
                        <label class="inline-flex items-center gap-2 cursor-pointer select-none font-semibold">
                            <input type="checkbox" name="remember" checked class="w-4 h-4 rounded border-slate-300 text-sky-600 focus:ring-sky-500 accent-sky-600">
                            <span>لەبیرمهێنانەوە لەم ئامێرەدا</span>
                        </label>
                    </div>

                    <button type="submit"
                            class="w-full h-12 bg-gradient-to-r from-slate-900 via-sky-900 to-indigo-900 hover:from-sky-800 hover:to-indigo-800 text-white font-black text-sm rounded-xl shadow-lg shadow-slate-900/20 transition flex items-center justify-center gap-2 active:scale-[0.99] cursor-pointer">
                        <i class="fa-solid fa-right-to-bracket fa-flip-horizontal"></i>
                        <span>چوونەژوورەوە بۆ سیستەم</span>
                    </button>
                </form>

                <!-- Compact PWA Install Strip -->
                <div x-show="!isInstalled" x-cloak class="pt-3 border-t border-slate-200 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <img src="/icons/icon-192x192.png" alt="لۆگۆی ئەپ" class="w-9 h-9 rounded-xl border border-slate-200 shadow-sm shrink-0 object-cover">
                        <div class="min-w-0">
                            <span class="text-xs font-black text-slate-800 block truncate">دابەزاندنی ئەپڵیکەیشن (App)</span>
                            <span class="text-[10px] text-slate-500 block truncate">بۆ کارپێکردنی خێرا لەسەر مۆبایل و کۆمپیوتەر</span>
                        </div>
                    </div>
                    <button type="button" @click="promptInstall()"
                            class="px-3.5 py-2 bg-sky-50 hover:bg-sky-600 text-sky-700 hover:text-white border border-sky-200 font-black text-xs rounded-xl transition flex items-center gap-1.5 shrink-0 cursor-pointer">
                        <i class="fa-solid fa-download text-xs"></i>
                        <span>دابەزاندن</span>
                    </button>
                </div>

                @if(app()->environment('local'))
                <!-- Quick Auto-Fill / 1-Click Role Logins (Local Development Only) -->
                <div class="pt-3 border-t border-slate-200 space-y-2">
                    <div class="text-[11px] font-bold text-slate-600 flex items-center justify-between">
                        <span><i class="fa-solid fa-bolt text-amber-600 ml-1"></i> چوونەژوورەوەی خێرا (Local Dev):</span>
                        <span class="font-mono text-emerald-700">پاسۆرد: 123456</span>
                    </div>

                    <div class="grid grid-cols-2 gap-2 text-xs">
                        <a href="{{ route('quick_login', 'admin') }}" class="p-2 bg-indigo-50 hover:bg-indigo-100 border border-indigo-200 text-indigo-800 rounded-xl font-bold flex items-center justify-center gap-1.5 transition">
                            <i class="fa-solid fa-shield-halved text-indigo-600"></i>
                            <span>ئەدمین (Admin)</span>
                        </a>
                        <a href="{{ route('quick_login', 'amjad') }}" class="p-2 bg-sky-50 hover:bg-sky-100 border border-sky-200 text-sky-800 rounded-xl font-bold flex items-center justify-center gap-1.5 transition">
                            <i class="fa-solid fa-user-gear text-sky-600"></i>
                            <span>ئەمجەد (Amjad)</span>
                        </a>
                    </div>

                    <div class="grid grid-cols-4 sm:grid-cols-7 gap-1.5 text-[11px]">
                        <a href="{{ route('quick_login', 'data_entry') }}" class="py-1.5 px-1 bg-slate-50 hover:bg-slate-200 border border-slate-200 text-slate-800 rounded-lg text-center transition font-semibold">داتائەنتەری</a>
                        <a href="{{ route('quick_login', 'inspector') }}" class="py-1.5 px-1 bg-slate-50 hover:bg-slate-200 border border-slate-200 text-slate-800 rounded-lg text-center transition font-semibold">تەخمین</a>
                        <a href="{{ route('quick_login', 'legal') }}" class="py-1.5 px-1 bg-amber-50 hover:bg-amber-100 border border-amber-200 text-amber-800 rounded-lg text-center transition font-bold">یاسایی</a>
                        <a href="{{ route('quick_login', 'auditor') }}" class="py-1.5 px-1 bg-slate-50 hover:bg-slate-200 border border-slate-200 text-slate-800 rounded-lg text-center transition font-semibold">وردبینی</a>
                        <a href="{{ route('quick_login', 'cashier') }}" class="py-1.5 px-1 bg-slate-50 hover:bg-slate-200 border border-slate-200 text-slate-800 rounded-lg text-center transition font-semibold">وەسڵبڕ</a>
                        <a href="{{ route('quick_login', 'booklet') }}" class="py-1.5 px-1 bg-slate-50 hover:bg-slate-200 border border-slate-200 text-slate-800 rounded-lg text-center transition font-semibold">دەفتەر</a>
                        <a href="{{ route('quick_login', 'archiver') }}" class="py-1.5 px-1 bg-slate-50 hover:bg-slate-200 border border-slate-200 text-slate-800 rounded-lg text-center transition font-semibold">ئەرشیف</a>
                    </div>
                </div>
                @endif
            </div>

        </div>

        <!-- Footer Help -->
        <div class="text-center text-[11px] font-semibold text-slate-500">
            سیستەمی یەکگرتووی هاتوچۆ و گومرگی دەرهێنانی دەفتەری ئۆتۆمبێل &copy; {{ date('Y') }} — بەڕێوەبەرایەتی گومرگی سلێمانی
        </div>
    </div>

    <!-- Service Worker Registration for PWA -->
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js').catch(() => {});
            });
        }

        // Refresh CSRF token periodically & on tab focus to prevent 419 Page Expired on idle login tabs
        (function() {
            const refreshLoginToken = () => {
                fetch('{{ route('keep_alive') }}', {
                    method: 'GET',
                    credentials: 'same-origin',
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(r => r.ok ? r.json() : null)
                .then(data => {
                    if (!data || !data.token) return;
                    const meta = document.querySelector('meta[name="csrf-token"]');
                    if (meta) meta.setAttribute('content', data.token);
                    document.querySelectorAll('input[name="_token"]').forEach(el => {
                        el.value = data.token;
                    });
                })
                .catch(() => {});
            };

            setInterval(refreshLoginToken, 15 * 60 * 1000);
            document.addEventListener('visibilitychange', function() {
                if (document.visibilityState === 'visible') {
                    refreshLoginToken();
                }
            });
        })();
    </script>
</body>
</html>
