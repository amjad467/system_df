<!DOCTYPE html>
<html lang="ckb" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, viewport-fit=cover">
    <title>سیستەمی دەرهێنانی دەفتەری ئۆتۆمبێلی گەشتیاری - بەڕێوەبەرایەتی گومرگی سلێمانی</title>
    
    <!-- PWA & Mobile Capabilities -->
    <link rel="manifest" href="/manifest.json">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="دەفتەری گومرگ">
    <meta name="application-name" content="دەفتەری گومرگ">
    <meta name="format-detection" content="telephone=no">
    <meta name="theme-color" content="#0284c7" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#0f172a" media="(prefers-color-scheme: dark)">

    <!-- Icons -->
    <link rel="icon" type="image/png" sizes="32x32" href="/icons/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="192x192" href="/icons/icon-192x192.png">
    <link rel="apple-touch-icon" href="/icons/apple-touch-icon.png">

    <!-- Local Fonts & Preconnect -->
    <link rel="preload" href="/vendor/fonts/Vazirmatn-Variable.woff2" as="font" type="font/woff2" crossorigin>
    <link href="/vendor/fonts/vazirmatn.css" rel="stylesheet">
    <link rel="preconnect" href="/vendor/tailwind/tailwindcss.js" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="dns-prefetch" href="/vendor/tailwind/tailwindcss.js">
    <link rel="dns-prefetch" href="https://cdnjs.cloudflare.com">
    <link rel="dns-prefetch" href="https://cdn.jsdelivr.net">
    
    <!-- Theme Init Script: Unified Executive Light Theme -->
    <script>
        document.documentElement.classList.remove('dark');
        try { localStorage.removeItem('color-theme'); } catch (e) {}
        window.__pwaInstallPrompt = null;
        window.addEventListener('beforeinstallprompt', function(e) {
            e.preventDefault();
            window.__pwaInstallPrompt = e;
        });
    </script>

    <!-- Tailwind CSS CDN -->
    <script src="/vendor/tailwind/tailwindcss.js"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Vazirmatn', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            500: '#0284c7',
                            600: '#0369a1',
                            700: '#075985',
                            800: '#0c4a6e',
                            900: '#0f172a',
                        }
                    }
                }
            }
        }
    </script>
    <!-- Alpine.js & FontAwesome -->
    <script defer src="/vendor/alpine/alpine.min.js"></script>
    <link rel="stylesheet" href="/vendor/fontawesome/css/all.min.css">
    
    <style>
        body { 
            font-family: 'Vazirmatn', sans-serif;
            padding-top: env(safe-area-inset-top, 0px);
        }
        [x-cloak] { display: none !important; }
        
        /* Mobile Safe Area Padding */
        .safe-pb {
            padding-bottom: calc(7.5rem + env(safe-area-inset-bottom, 0px));
        }
        .safe-bottom-bar {
            padding-bottom: max(0.4rem, env(safe-area-inset-bottom, 0px));
        }

        /* Smooth, accessible scrolling & visible custom scrollbars */
        html {
            overflow-x: auto;
            overflow-y: scroll;
        }
        body {
            min-width: 100%;
        }

        /* Modern Visible Custom Scrollbars (Light Institutional Palette) */
        ::-webkit-scrollbar {
            width: 10px;
            height: 10px;
        }
        ::-webkit-scrollbar-track {
            background: #e2e8f0;
            border-radius: 6px;
        }
        ::-webkit-scrollbar-thumb {
            background: #0284c7;
            border-radius: 6px;
            border: 2px solid #e2e8f0;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #0369a1;
        }
        * {
            scrollbar-width: thin;
            scrollbar-color: #0284c7 #e2e8f0;
        }

        /* Smooth touch scrolling */
        .touch-scroll {
            -webkit-overflow-scrolling: touch;
        }
    </style>
</head>
<body x-data="{ 
    showMyPasswordModal: false, 
    mobileMenuOpen: false,
    showMobileBarcodeModal: false,
    deferredPrompt: null,
    showIosModal: false,
    canInstall: false,
    isInstalled: (window.matchMedia && window.matchMedia('(display-mode: standalone)').matches) || window.navigator.standalone === true,
    isIos: /iPad|iPhone|iPod/.test(navigator.userAgent) && !window.MSStream,
    showInstallBanner: false,
    initPwa() {
        if (window.__pwaInstallPrompt) {
            this.deferredPrompt = window.__pwaInstallPrompt;
            this.canInstall = true;
            if (!localStorage.getItem('pwa_banner_dismissed') && !this.isInstalled) {
                this.showInstallBanner = true;
            }
        }
        window.addEventListener('beforeinstallprompt', (e) => {
            e.preventDefault();
            window.__pwaInstallPrompt = e;
            this.deferredPrompt = e;
            this.canInstall = true;
            if (!localStorage.getItem('pwa_banner_dismissed') && !this.isInstalled) {
                this.showInstallBanner = true;
            }
        });
        window.addEventListener('appinstalled', () => {
            this.isInstalled = true;
            this.showInstallBanner = false;
            this.canInstall = false;
            this.deferredPrompt = null;
        });
        if (this.isIos && !this.isInstalled && !localStorage.getItem('pwa_banner_dismissed')) {
            this.showInstallBanner = true;
        }
    },
    async promptInstall() {
        if (this.deferredPrompt) {
            this.deferredPrompt.prompt();
            const { outcome } = await this.deferredPrompt.userChoice;
            if (outcome === 'accepted') {
                this.isInstalled = true;
                this.showInstallBanner = false;
            }
            this.deferredPrompt = null;
        } else if (this.isIos) {
            this.showIosModal = true;
        } else {
            alert('بۆ دابەزاندنی ئەم ئەپە، تکایە لە مێنۆی براوسەرەکەت (سێ خاڵەکە) کلیک لە [Install App / Add to Home screen] بکە.');
        }
    },
    dismissBanner() {
        this.showInstallBanner = false;
        localStorage.setItem('pwa_banner_dismissed', '1');
    }
}" x-init="initPwa()" class="bg-[#f1f5f9] text-slate-800 min-h-screen flex flex-col font-sans antialiased selection:bg-sky-500 selection:text-white">

    <!-- PWA Install Banner for Mobile & Tablet (Admin ONLY) -->
    @if(auth()->check() && auth()->user()->isAdmin())
    <div x-show="showInstallBanner && !isInstalled" x-cloak x-transition.duration.300ms
         class="bg-gradient-to-r from-sky-100 via-indigo-100 to-slate-50 text-slate-900 border-b border-sky-500/40 px-3 py-2.5 shadow-xl relative z-50">
        <div class="max-w-7xl mx-auto flex items-center justify-between gap-3 text-xs">
            <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-8 h-8 rounded-xl bg-gradient-to-tr from-sky-500 to-indigo-600 flex items-center justify-center shrink-0 shadow-md">
                    <i class="fa-solid fa-mobile-screen-button text-sm text-slate-900"></i>
                </div>
                <div class="min-w-0">
                    <strong class="font-black text-sky-700 block truncate">ئەپی دەفتەری گومرگی سلێمانی (PWA)</strong>
                    <span class="text-[11px] text-slate-700 block truncate">ئەپەکە دابەزێنە بۆ سەر شاشەی مۆبایل و تابلێتت بۆ خێرایی زیاتر</span>
                </div>
            </div>
            <div class="flex items-center gap-1.5 shrink-0">
                <button type="button" @click="promptInstall()" class="px-3 py-1.5 bg-sky-500 hover:bg-sky-400 text-white font-extrabold text-xs rounded-xl shadow-lg shadow-sky-500/30 transition flex items-center gap-1">
                    <i class="fa-solid fa-download text-[11px]"></i>
                    <span>دامەزراندن</span>
                </button>
                <button type="button" @click="dismissBanner()" class="w-7 h-7 rounded-lg bg-slate-100/80 hover:bg-sky-600 text-slate-700 hover:text-white flex items-center justify-center transition">
                    <i class="fa-solid fa-xmark text-xs"></i>
                </button>
            </div>
        </div>
    </div>
    @endif

    <!-- iOS Install Helper Modal -->
    <div x-show="showIosModal" x-cloak class="fixed inset-0 bg-slate-50/85 backdrop-blur-md z-50 flex items-center justify-center p-4">
        <div class="bg-white border border-slate-300 rounded-3xl max-w-sm w-full p-6 text-center space-y-4 shadow-2xl animate-in fade-in zoom-in duration-200">
            <div class="w-14 h-14 rounded-2xl bg-sky-100 border border-sky-500/40 text-sky-700 flex items-center justify-center mx-auto text-2xl shadow-inner">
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
            <button type="button" @click="showIosModal = false" class="w-full py-2.5 bg-slate-100 hover:bg-slate-200 text-white font-bold text-xs rounded-xl transition">
                تێگەیشتم (داخستن)
            </button>
        </div>
    </div>

    <!-- Mobile Fast Barcode Modal -->
    <div x-show="showMobileBarcodeModal" x-cloak class="fixed inset-0 bg-slate-50/85 backdrop-blur-md z-50 flex items-center justify-center p-4">
        <div class="bg-white border border-slate-300 rounded-3xl max-w-sm w-full p-5 space-y-4 shadow-2xl">
            <div class="flex items-center justify-between border-b border-slate-200 pb-2.5">
                <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-barcode text-sky-600"></i>
                    <span>سکانی خێرای بارکۆد</span>
                </h3>
                <button type="button" @click="showMobileBarcodeModal = false" class="text-slate-600 hover:text-slate-900">
                    <i class="fa-solid fa-xmark text-base"></i>
                </button>
            </div>
            <form action="{{ route('transactions.scan') }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">ژمارەی بارکۆدی ١٠ ڕەقەمی بنووسە یان سڕەوشت بکە:</label>
                    <input type="text" name="barcode" required autofocus placeholder="وەک: 2611030001" dir="ltr"
                           class="w-full bg-slate-50 border-2 border-sky-500 rounded-2xl px-4 py-3 text-base text-slate-900 font-mono text-center tracking-widest focus:outline-none focus:ring-2 focus:ring-sky-400">
                </div>
                <button type="submit" class="w-full py-3 bg-gradient-to-r from-sky-600 to-indigo-600 hover:from-sky-500 hover:to-indigo-500 text-white font-extrabold text-sm rounded-xl shadow-lg shadow-sky-600/30 transition flex items-center justify-center gap-2">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <span>دۆزینەوە و کردنەوەی مامەڵە</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Top Navigation Bar -->
    <header class="bg-white border-t-[3px] border-t-sky-600 border-b border-slate-200 backdrop-blur-md sticky top-0 z-[45] shadow-sm">
        <div class="max-w-[1680px] w-full mx-auto px-3 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-14 sm:h-16 gap-2">
                <!-- Logo & Brand -->
                <div class="flex items-center space-x-2 sm:space-x-3 space-x-reverse min-w-0 shrink-0">
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="lg:hidden p-2 rounded-xl bg-white dark:bg-slate-100 text-slate-800 dark:text-slate-700 hover:text-black dark:hover:text-slate-900 border border-slate-300 dark:border-slate-300 shrink-0 shadow-sm">
                        <i class="fa-solid" :class="mobileMenuOpen ? 'fa-xmark' : 'fa-bars'"></i>
                    </button>
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 sm:gap-3 group">
                        <div class="w-9 h-9 sm:w-11 sm:h-11 rounded-2xl bg-gradient-to-tr from-sky-500 via-indigo-600 to-sky-600 flex items-center justify-center shadow-lg shadow-sky-500/20 shrink-0 group-hover:scale-105 transition">
                            <i class="fa-solid fa-passport text-slate-900 text-base sm:text-xl"></i>
                        </div>
                        <div class="min-w-0">
                            <h1 class="text-xs sm:text-base lg:text-lg font-black text-slate-900 dark:text-slate-900 leading-tight truncate">
                                بەڕێوەبەرایەتی گومرگی سلێمانی
                            </h1>
                            <p class="text-[10px] sm:text-xs font-bold text-sky-700 dark:text-sky-600 truncate leading-tight">
                                سیستەمی ئەلیکترۆنی دەفتەری ئۆتۆمبێل
                            </p>
                        </div>
                    </a>
                </div>

                <!-- Live Clock & Date Display (Prominent & Real-time) -->
                <div class="hidden 2xl:flex items-center gap-2 px-3 py-1.5 rounded-2xl bg-white dark:bg-slate-50/80 border border-slate-300 dark:border-slate-200 shadow-sm shrink-0" title="بەروار و کاتی ڕاستەوخۆی کۆمپیوتەرەکەت">
                    <i class="fa-regular fa-calendar-days text-sky-600 dark:text-sky-600 text-xs"></i>
                    <span class="app-live-date text-xs font-mono font-bold text-slate-800 dark:text-slate-700">{{ now()->format('Y-m-d') }}</span>
                    <span class="text-slate-600 dark:text-slate-600 font-bold">•</span>
                    <i class="fa-regular fa-clock text-emerald-600 dark:text-emerald-600 text-xs"></i>
                    <span class="app-live-clock text-xs font-mono font-black text-emerald-700 dark:text-emerald-600 tracking-wider">{{ now()->format('H:i:s') }}</span>
                </div>

                <!-- Fast Barcode Scanner Form (Desktop / Tablet - دیزاینی زۆر دیار و پرۆفشناڵ) -->
                @if(!request()->routeIs('dashboard') && !request()->routeIs('transactions.index'))
                <form action="{{ route('transactions.scan') }}" method="POST" class="hidden md:flex items-center relative shrink-0">
                    @csrf
                    <div class="relative flex items-center group">
                        <!-- Glowing Pulse Barcode Icon -->
                        <div class="absolute right-3 pointer-events-none text-sky-600 dark:text-sky-600 flex items-center gap-1.5 z-10">
                            <i class="fa-solid fa-barcode text-base group-focus-within:text-sky-500 transition-colors"></i>
                        </div>

                        <input type="text" name="barcode" id="globalDesktopBarcodeInput" placeholder="سکانی بارکۆد... (F2)" 
                               class="w-56 sm:w-64 lg:w-80 xl:w-96 h-11 bg-white dark:bg-slate-50/95 text-base text-slate-900 dark:text-slate-900 placeholder-slate-500 dark:placeholder-slate-400 placeholder:font-sans placeholder:tracking-normal placeholder:font-bold rounded-2xl border-2 border-sky-600 ring-2 ring-sky-500/20 hover:border-sky-700 focus:border-sky-700 pr-10 pl-16 py-2 focus:outline-none focus:ring-4 focus:ring-sky-500/35 transition-all font-mono font-black shadow-md shadow-sky-500/10 tracking-wider"
                               autocomplete="off"
                               title="تێکست بۆکسی لێدانی بارکۆد (یاخود کلیلی F2 داگرە)">

                        <!-- Left Shortcut Badge & Submit Arrow -->
                        <div class="absolute left-2 flex items-center gap-1 z-10">
                            <kbd class="hidden sm:inline-block px-1.5 py-0.5 rounded-md bg-slate-100 dark:bg-sky-50 text-slate-800 dark:text-sky-700 border border-slate-300 dark:border-sky-500/40 font-mono text-[10px] font-black shadow-sm pointer-events-none">F2</kbd>
                            <button type="submit" class="w-6 h-6 flex items-center justify-center rounded-lg bg-sky-600 hover:bg-sky-500 text-white transition text-[11px] shadow active:scale-95" title="گەڕان بەپێی بارکۆد">
                                <i class="fa-solid fa-arrow-left"></i>
                            </button>
                        </div>
                    </div>
                </form>
                @endif

                <!-- Navigation Links (Desktop - Single Line Non-Wrapping) -->
                <nav class="hidden lg:flex items-center space-x-1.5 space-x-reverse min-w-0 shrink-0">
                    <a href="{{ route('dashboard') }}" class="px-2.5 py-1.5 rounded-xl text-xs sm:text-[13px] font-black transition flex items-center gap-1.5 {{ request()->routeIs('dashboard') ? 'bg-sky-100 text-sky-900 border border-sky-300 dark:bg-sky-500/15 dark:text-sky-700 dark:border-sky-500/30 shadow-sm' : 'text-slate-800 font-extrabold hover:text-sky-700 hover:bg-white hover:border-slate-300 border border-transparent shadow-none hover:shadow-sm dark:text-slate-900 dark:hover:text-white dark:hover:bg-sky-600 dark:hover:border-slate-300' }}">
                        <i class="fa-solid fa-chart-pie text-xs opacity-90 text-sky-600 dark:text-sky-600"></i>
                        <span>داشبۆرد</span>
                    </a>
                    @if(auth()->check())
                        <a href="{{ route('transactions.index') }}" class="px-2.5 py-1.5 rounded-xl text-xs sm:text-[13px] font-extrabold transition flex items-center gap-1.5 {{ request()->routeIs('transactions.index') ? 'bg-sky-100 text-sky-900 border border-sky-300 dark:bg-sky-500/15 dark:text-sky-700 dark:border-sky-500/30 shadow-sm' : 'text-slate-800 font-extrabold hover:text-sky-700 hover:bg-white hover:border-slate-300 border border-transparent shadow-none hover:shadow-sm dark:text-slate-900 dark:hover:text-white dark:hover:bg-sky-600 dark:hover:border-slate-300' }}">
                            <i class="fa-solid fa-list-check text-xs opacity-80 text-sky-600 dark:text-sky-600"></i>
                            <span>مامەڵەکان</span>
                        </a>
                    @endif

                    <!-- چاپی نوسراوەکان (Allowed via Permission) -->
                    @if(auth()->check() && (auth()->user()->isAdmin() || auth()->user()->hasPermission('prints.official_index')))
                        <a href="{{ route('transactions.official_prints') }}" class="px-2.5 py-1.5 rounded-xl text-xs sm:text-[13px] font-extrabold transition flex items-center gap-1.5 {{ request()->routeIs('transactions.official_prints') ? 'bg-sky-100 text-sky-900 border border-sky-300 dark:bg-sky-500/15 dark:text-sky-700 dark:border-sky-500/30 shadow-sm' : 'text-slate-800 font-extrabold hover:text-sky-700 hover:bg-white hover:border-slate-300 border border-transparent shadow-none hover:shadow-sm dark:text-slate-900 dark:hover:text-white dark:hover:bg-sky-600 dark:hover:border-slate-300' }}">
                            <i class="fa-solid fa-print text-xs opacity-80 text-sky-600 dark:text-sky-600"></i>
                            <span>نوسراوەکان</span>
                        </a>
                    @endif

                    <!-- Reports Dropdown: محاسبة ٦٦ & دەفتەرە بەسەرچووەکان (تەنها بۆ ئەدمین و ئەرشیف) -->
                    @if(auth()->check() && (auth()->user()->isAdmin() || auth()->user()->role === 'archiver'))
                        <div class="relative" x-data="{ openReportsMenu: false }">
                            <button @click="openReportsMenu = !openReportsMenu" type="button" 
                                    class="px-2.5 py-1.5 rounded-xl text-xs sm:text-[13px] font-extrabold transition flex items-center gap-1.5 {{ request()->routeIs('reports.*') || request()->routeIs('transactions.expired_booklets') ? 'bg-sky-100 text-sky-900 border border-sky-300 dark:bg-sky-500/15 dark:text-sky-700 dark:border-sky-500/30 shadow-sm' : 'text-slate-800 font-extrabold hover:text-sky-700 hover:bg-white hover:border-slate-300 border border-transparent shadow-none hover:shadow-sm dark:text-slate-900 dark:hover:text-white dark:hover:bg-sky-600 dark:hover:border-slate-300' }}">
                                <i class="fa-solid fa-chart-line text-xs text-sky-600 dark:text-sky-600"></i>
                                <span>ڕاپۆرتەکان</span>
                                <i class="fa-solid fa-chevron-down text-[8px] transition-transform duration-200" :class="openReportsMenu ? 'rotate-180' : ''"></i>
                            </button>

                            <div x-show="openReportsMenu" @click.away="openReportsMenu = false" x-cloak 
                                 x-transition.origin.top.right.duration.150ms
                                 class="absolute right-0 mt-2 w-52 bg-white dark:bg-white border border-slate-200 dark:border-slate-300 rounded-2xl shadow-2xl p-1.5 z-50 space-y-1">
                                @if(auth()->user()->isAdmin() || auth()->user()->hasPermission('reports.accounting_66'))
                                    <a href="{{ route('reports.accounting_66') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold transition {{ request()->routeIs('reports.accounting_66*') ? 'bg-emerald-600 text-white' : 'text-slate-700 dark:text-slate-900 hover:bg-sky-600 dark:hover:bg-sky-600 hover:text-slate-900 dark:hover:text-white' }}">
                                        <i class="fa-solid fa-file-invoice-dollar w-4 text-center text-emerald-600 dark:text-emerald-600"></i>
                                        <span>محاسبة ٦٦</span>
                                    </a>
                                @endif
                                <a href="{{ route('transactions.expired_booklets') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold transition {{ request()->routeIs('transactions.expired_booklets') ? 'bg-rose-600 text-white' : 'text-rose-700 dark:text-rose-800 hover:bg-rose-50 dark:hover:bg-rose-500/10' }}">
                                    <i class="fa-solid fa-calendar-xmark w-4 text-center text-rose-600 dark:text-rose-600"></i>
                                    <span>دەفتەرە بەسەرچووەکان</span>
                                </a>
                                <a href="{{ route('reports.unreturned_mrur') }}" class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-bold transition {{ request()->routeIs('reports.unreturned_mrur*') ? 'bg-amber-500 text-slate-900' : 'text-amber-700 dark:text-amber-700 hover:bg-amber-50 dark:hover:bg-amber-500/10' }}">
                                    <div class="flex items-center gap-2.5">
                                        <i class="fa-solid fa-file-circle-question w-4 text-center text-amber-500"></i>
                                        <span>نووسراوە بێ مرورەکان</span>
                                    </div>
                                    <span class="text-[10px] bg-amber-100 text-amber-600 dark:text-amber-800 px-1.5 py-0.5 rounded-md font-mono font-bold">
                                        {{ \Illuminate\Support\Facades\Cache::remember('nav_badge_unreturned_mrur', 60, fn() => \App\Models\Transaction::where('transaction_type_id', 1)->whereNull('cancelled_at')->where(fn($q) => $q->whereNull('no_nusraw_mrur')->orWhere('no_nusraw_mrur', '0')->orWhere('no_nusraw_mrur', ''))->count()) }}
                                    </span>
                                </a>
                                <a href="{{ route('reports.citizens_multiple_cars') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold transition {{ request()->routeIs('reports.citizens_multiple_cars*') ? 'bg-indigo-600 text-white' : 'text-indigo-700 dark:text-indigo-700 hover:bg-indigo-50 dark:hover:bg-indigo-500/10' }}">
                                    <i class="fa-solid fa-users-viewfinder w-4 text-center text-indigo-500"></i>
                                    <span>هاوڵاتیانی فرە ئۆتۆمبێل</span>
                                </a>
                                <a href="{{ route('reports.cancelled_transactions') }}" class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-bold transition {{ request()->routeIs('reports.cancelled_transactions*') ? 'bg-rose-600 text-white' : 'text-rose-700 dark:text-rose-700 hover:bg-rose-50 dark:hover:bg-rose-500/10' }}">
                                    <div class="flex items-center gap-2.5">
                                        <i class="fa-solid fa-ban w-4 text-center text-rose-500"></i>
                                        <span>مامەڵە هەڵوەشاوەکان</span>
                                    </div>
                                    <span class="text-[10px] bg-rose-100 text-rose-600 dark:text-rose-800 px-1.5 py-0.5 rounded-md font-mono font-bold">
                                        {{ \Illuminate\Support\Facades\Cache::remember('nav_badge_cancelled_tx', 60, fn() => \App\Models\Transaction::withoutCompanionPledges()->where(fn($q) => $q->whereNotNull('cancelled_at')->orWhere('is_cancelled', true))->where(fn($q) => $q->whereNull('cancellation_code')->orWhere('cancellation_code', '!=', 'ACC-PUCHAL'))->where(fn($q) => $q->whereNull('cancelled_by')->orWhere('cancelled_by', '!=', 'سیستەمی ئەکسس'))->count()) }}
                                    </span>
                                </a>
                            </div>
                        </div>
                    @elseif(auth()->check() && auth()->user()->hasPermission('reports.accounting_66'))
                        <a href="{{ route('reports.accounting_66') }}"
                           class="px-2.5 py-1.5 rounded-xl text-xs sm:text-[13px] font-extrabold transition flex items-center gap-1.5 {{ request()->routeIs('reports.accounting_66*') ? 'bg-emerald-600 text-white shadow-sm' : 'text-emerald-800 bg-emerald-50 hover:bg-emerald-600 hover:text-white border border-emerald-300 shadow-sm' }}">
                            <i class="fa-solid fa-file-invoice-dollar text-xs"></i>
                            <span>ڕاپۆرتی محاسبە ٦٦</span>
                        </a>
                    @endif

                    <!-- Admin Dropdown Menu -->
                    @php
                        $canSeeAdminMenu = auth()->check() && (auth()->user()->isAdmin() 
                            || auth()->user()->hasPermission('users.manage') 
                            || auth()->user()->hasPermission('settings.pricing') 
                            || auth()->user()->hasPermission('settings.lookups') 
                            || auth()->user()->hasPermission('logs.view') 
                            || auth()->user()->hasPermission('transactions.restore'));
                    @endphp
                    @if($canSeeAdminMenu)
                        <div class="relative" x-data="{ openAdminMenu: false }">
                            <button @click="openAdminMenu = !openAdminMenu" type="button" 
                                    class="px-2.5 py-1.5 rounded-xl text-xs sm:text-[13px] font-extrabold transition flex items-center gap-1.5 {{ request()->routeIs('settings.*') || request()->routeIs('users.*') || request()->routeIs('logs.*') || request()->routeIs('transactions.trash') || request()->routeIs('security.*') ? 'bg-indigo-100 text-indigo-900 border border-indigo-300 dark:bg-indigo-500/15 dark:text-indigo-700 dark:border-indigo-500/30 shadow-sm' : 'text-slate-800 font-extrabold hover:text-indigo-700 hover:bg-white hover:border-slate-300 border border-transparent shadow-none hover:shadow-sm dark:text-slate-900 dark:hover:text-white dark:hover:bg-sky-600 dark:hover:border-slate-300' }}">
                                <i class="fa-solid fa-gear text-indigo-600 dark:text-indigo-600 text-xs"></i>
                                <span>کارگێڕی</span>
                                <i class="fa-solid fa-chevron-down text-[8px] transition-transform duration-200" :class="openAdminMenu ? 'rotate-180' : ''"></i>
                            </button>

                            <div x-show="openAdminMenu" @click.away="openAdminMenu = false" x-cloak 
                                 x-transition.origin.top.right.duration.150ms
                                 class="absolute right-0 mt-2 w-56 bg-white dark:bg-white border border-slate-200 dark:border-slate-300 rounded-2xl shadow-2xl p-2 z-50 space-y-1">
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('settings.permissions') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold transition {{ request()->routeIs('settings.permissions*') ? 'bg-purple-600 text-white' : 'text-purple-700 dark:text-purple-800 hover:bg-purple-50 dark:hover:bg-purple-500/10' }}">
                                        <i class="fa-solid fa-user-shield w-4 text-center"></i>
                                        <span>خشتەی پێرمشنەکان</span>
                                    </a>
                                @endif
                                @if(auth()->user()->isAdmin() || auth()->user()->hasPermission('users.manage'))
                                    <a href="{{ route('users.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold transition {{ request()->routeIs('users.index') ? 'bg-indigo-600 text-white' : 'text-indigo-700 dark:text-indigo-800 hover:bg-indigo-50 dark:hover:bg-indigo-500/10' }}">
                                        <i class="fa-solid fa-users-gear w-4 text-center"></i>
                                        <span>فەرمانبەران</span>
                                    </a>
                                @endif
                                @if(auth()->user()->isAdmin() || auth()->user()->hasPermission('settings.lookups'))
                                    <a href="{{ route('settings.lookups', ['tab' => 'directors']) }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold transition {{ request()->routeIs('settings.lookups') && request('tab') == 'directors' ? 'bg-indigo-600 text-white' : 'text-indigo-700 dark:text-indigo-800 hover:bg-indigo-50 dark:hover:bg-indigo-500/10' }}">
                                        <i class="fa-solid fa-user-tie w-4 text-center"></i>
                                        <span>ڕێکخستنی بەڕێوەبەر</span>
                                    </a>
                                    <a href="{{ route('settings.lookups') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold transition {{ request()->routeIs('settings.lookups') && request('tab') != 'directors' ? 'bg-teal-600 text-white' : 'text-teal-700 dark:text-teal-800 hover:bg-teal-50 dark:hover:bg-teal-500/10' }}">
                                        <i class="fa-solid fa-folder-tree w-4 text-center"></i>
                                        <span>پێناسەکان</span>
                                    </a>
                                @endif
                                @if(auth()->user()->isAdmin() || auth()->user()->hasPermission('settings.pricing'))
                                    <a href="{{ route('settings.pricing') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold transition {{ request()->routeIs('settings.pricing') ? 'bg-amber-600 text-white' : 'text-amber-700 dark:text-amber-800 hover:bg-amber-50 dark:hover:bg-amber-500/10' }}">
                                        <i class="fa-solid fa-sliders w-4 text-center"></i>
                                        <span>نرخەکان</span>
                                    </a>
                                @endif
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('legal_blocks.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold transition {{ request()->routeIs('legal_blocks.*') ? 'bg-rose-600 text-white' : 'text-rose-700 dark:text-rose-800 hover:bg-rose-50 dark:hover:bg-rose-500/10' }}">
                                        <i class="fa-solid fa-ban w-4 text-center"></i>
                                        <span>ڕاگرتنی یاسایی / لیستی ڕەش</span>
                                    </a>
                                @endif
                                @if(auth()->user()->isAdmin() || auth()->user()->hasPermission('transactions.restore'))
                                    <div class="border-t border-slate-200 dark:border-slate-200 my-1"></div>
                                    <a href="{{ route('transactions.trash') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold transition {{ request()->routeIs('transactions.trash') ? 'bg-rose-600 text-white' : 'text-rose-700 dark:text-rose-800 hover:bg-rose-50 dark:hover:bg-rose-500/10' }}">
                                        <i class="fa-solid fa-trash-can w-4 text-center"></i>
                                        <span>مامەڵە سڕاوەکان</span>
                                    </a>
                                @endif
                                @if(auth()->user()->isAdmin() || auth()->user()->hasPermission('logs.view'))
                                    <a href="{{ route('logs.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold transition {{ request()->routeIs('logs.index') ? 'bg-sky-600 text-white' : 'text-slate-700 dark:text-slate-900 hover:bg-slate-100 dark:hover:bg-slate-100' }}">
                                        <i class="fa-solid fa-clock-rotate-left w-4 text-center"></i>
                                        <span>لۆگی سیستم</span>
                                    </a>
                                @endif
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('security.hub') }}" class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-bold transition {{ request()->routeIs('security.*') ? 'bg-red-600 text-white' : 'text-red-700 dark:text-red-700 hover:bg-red-50 dark:hover:bg-red-500/10' }}">
                                        <div class="flex items-center gap-2.5">
                                            <i class="fa-solid fa-shield-halved w-4 text-center"></i>
                                            <span>ئاسایش و مۆنیتەرینگ</span>
                                        </div>
                                        @php $unresCount = \App\Models\SecurityIncident::unresolvedCount(); @endphp
                                        @if($unresCount > 0)
                                            <span class="bg-red-500 text-white text-[10px] px-1.5 py-0.5 rounded-full font-mono font-black animate-pulse">
                                                {{ $unresCount }}
                                            </span>
                                        @endif
                                    </a>
                                    <div class="border-t border-slate-200 dark:border-slate-200 my-1"></div>
                                    <a href="{{ route('settings.backup.download') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold transition text-sky-700 dark:text-sky-800 hover:bg-sky-50 dark:hover:bg-sky-500/10" title="داگرتنی کۆپی یەدەگی داتابەیس">
                                        <i class="fa-solid fa-database w-4 text-center text-sky-600 dark:text-sky-600"></i>
                                        <span>باک ئەپی داتابەیس (Backup)</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif

                    <!-- مامەڵەی نوێ (Compact & Clean Button) -->
                    @if(auth()->check() && (auth()->user()->isAdmin() || auth()->user()->hasPermission('transactions.create')) && auth()->user()->role !== 'inspector')
                        <a href="{{ route('transactions.create') }}" class="px-3.5 py-1.5 rounded-xl text-xs font-black bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white shadow-md shadow-emerald-600/30 flex items-center gap-1.5 transition active:scale-95 shrink-0">
                            <i class="fa-solid fa-plus-circle text-xs"></i>
                            <span>تۆماری نوێ</span>
                        </a>
                    @endif
                </nav>

                <!-- Action Section: Notifications & Unified Profile Dropdown -->
                <div class="flex items-center space-x-2 space-x-reverse shrink-0">
                    <!-- Mobile Barcode Quick Trigger -->
                    <button type="button" @click="showMobileBarcodeModal = true" class="md:hidden p-2 rounded-xl bg-white dark:bg-slate-100 text-sky-700 dark:text-sky-600 border border-slate-300 dark:border-slate-300 shadow-sm" title="سکانی خێرای بارکۆد">
                        <i class="fa-solid fa-barcode text-sm"></i>
                    </button>

                    @auth
                        @php
                            $unreadNotifications = \App\Services\NotificationService::getUnreadForCurrentUser();
                        @endphp

                        <!-- Notification Bell -->
                        <div class="relative" x-data="{ openNotifs: false }">
                            <button @click="openNotifs = !openNotifs" type="button" class="relative p-2 rounded-xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 dark:bg-slate-100/90 dark:text-slate-700 dark:hover:text-slate-900 dark:hover:bg-slate-200 dark:border-slate-300 shadow-sm transition" title="ئاگادارییەکان">
                                <i class="fa-solid fa-bell text-sm text-sky-600 dark:text-sky-600"></i>
                                @if($unreadNotifications->count() > 0)
                                    <span class="absolute -top-1 -right-1 w-4 h-4 bg-rose-600 text-white rounded-full text-[9px] font-black flex items-center justify-center animate-pulse shadow">
                                        {{ $unreadNotifications->count() }}
                                    </span>
                                @endif
                            </button>

                            <div x-show="openNotifs" @click.away="openNotifs = false" x-cloak 
                                 x-transition.origin.top.left.duration.150ms
                                 class="absolute left-0 mt-2 w-72 sm:w-80 bg-white dark:bg-white border border-slate-200 dark:border-slate-300 rounded-2xl shadow-2xl p-3 z-50 space-y-2 text-right">
                                <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-200 pb-2">
                                    <h4 class="text-xs font-bold text-sky-700 dark:text-sky-600 flex items-center gap-1.5">
                                        <i class="fa-solid fa-bell"></i>
                                        <span>ئاگادارییەکان</span>
                                        <span class="text-[10px] px-1.5 py-0.5 rounded-full bg-sky-500/10 text-sky-700 dark:text-sky-700 font-mono font-bold">{{ $unreadNotifications->count() }} نوێ</span>
                                    </h4>
                                    @if($unreadNotifications->count() > 0)
                                        <form action="{{ route('notifications.mark_all_read') }}" method="POST">
                                            @csrf
                                            <button type="submit" class="text-[10px] text-sky-700 dark:text-sky-600 hover:text-sky-800 font-bold hover:underline flex items-center gap-1">
                                                <i class="fa-solid fa-check-double text-[9px]"></i>
                                                <span>هەمووی وەک بینراو</span>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                                <div class="max-h-60 overflow-y-auto space-y-1.5 touch-scroll">
                                    @forelse($unreadNotifications as $notif)
                                        <a href="{{ route('notifications.read', $notif->id) }}" class="block p-2 bg-slate-50 dark:bg-slate-100/80 hover:bg-slate-100 dark:hover:bg-slate-100 rounded-xl border border-slate-200 dark:border-slate-300 transition">
                                            <span class="text-xs font-bold text-slate-900 dark:text-slate-900 block">{{ $notif->title }}</span>
                                            <span class="text-[11px] text-slate-600 dark:text-slate-700 block mt-0.5">{{ $notif->message }}</span>
                                            <span class="text-[9px] text-sky-600 dark:text-sky-600 font-mono block mt-1">{{ $notif->created_at->diffForHumans() }}</span>
                                        </a>
                                    @empty
                                        <p class="text-xs text-slate-500 text-center py-3">هیچ ئاگادارییەکی نوێت نییە.</p>
                                    @endforelse
                                </div>
                            </div>
                        </div>

                        <!-- Unified Executive User Profile Menu -->
                        <div class="relative" x-data="{ openUserDropdown: false }">
                            <button @click="openUserDropdown = !openUserDropdown" type="button"
                                    class="flex items-center gap-2 px-2.5 py-1.5 rounded-xl bg-white hover:bg-slate-50 border border-slate-300 text-slate-900 dark:bg-slate-100/90 dark:hover:bg-slate-200 dark:border-slate-300 dark:text-slate-900 text-right transition shadow-sm active:scale-95"
                                    title="پڕۆفایل و ڕێکخستنی ئەکاونت">
                                <div class="w-7 h-7 rounded-lg bg-sky-100 text-sky-700 dark:text-sky-700 flex items-center justify-center text-xs shrink-0 font-bold">
                                    <i class="fa-solid fa-user-gear"></i>
                                </div>
                                <div class="hidden sm:block min-w-0 pr-0.5 text-right leading-tight">
                                    <span class="text-xs font-black text-slate-900 dark:text-slate-900 block truncate max-w-[120px]">{{ auth()->user()->clean_name }}</span>
                                    <span class="text-[9px] text-sky-700 dark:text-sky-600 font-bold block truncate">{{ auth()->user()->clean_role_name }}</span>
                                </div>
                                <i class="fa-solid fa-chevron-down text-[8px] text-slate-500 dark:text-slate-600 transition-transform duration-200" :class="openUserDropdown ? 'rotate-180' : ''"></i>
                            </button>

                            <div x-show="openUserDropdown" @click.away="openUserDropdown = false" x-cloak 
                                 x-transition.origin.top.left.duration.150ms
                                 class="absolute left-0 mt-2 w-60 bg-white dark:bg-white border border-slate-200 dark:border-slate-300 rounded-2xl shadow-2xl p-2 z-50 space-y-1 text-right">
                                <div class="px-3 py-2 border-b border-slate-200 dark:border-slate-200 mb-1">
                                    <span class="text-xs font-bold text-slate-900 dark:text-slate-900 block">{{ auth()->user()->name }}</span>
                                    <span class="text-[10px] text-sky-700 dark:text-sky-600 font-bold block">{{ auth()->user()->role_name_kurdish }}</span>
                                    <span class="text-[9px] font-mono text-slate-500 dark:text-slate-600 block mt-0.5">{{ auth()->user()->email }}</span>
                                </div>

                                <!-- Change Password -->
                                <button type="button" @click="showMyPasswordModal = true; openUserDropdown = false;" 
                                        class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold text-amber-700 dark:text-amber-800 hover:bg-amber-50 dark:hover:bg-amber-500/10 transition text-right">
                                    <i class="fa-solid fa-key w-4 text-center text-amber-600 dark:text-amber-600"></i>
                                    <span>گۆڕینی وشەی نهێنی (پاسۆرد)</span>
                                </button>

                                <!-- PWA Install (Admin Only) -->
                                @if(auth()->user()->isAdmin())
                                    <button type="button" x-show="!isInstalled" @click="promptInstall(); openUserDropdown = false;" 
                                            class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold text-sky-700 dark:text-sky-800 hover:bg-sky-50 dark:hover:bg-sky-500/10 transition text-right">
                                        <i class="fa-solid fa-cloud-arrow-down w-4 text-center text-sky-600 dark:text-sky-600"></i>
                                        <span>داگرتنی سیستەم وەک ئەپ</span>
                                    </button>
                                @endif

                                <div class="border-t border-slate-200 dark:border-slate-200 my-1"></div>

                                <!-- Logout -->
                                <form action="{{ route('logout') }}" method="POST" class="block">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold text-rose-700 dark:text-rose-700 hover:bg-rose-50 dark:hover:bg-rose-500/10 transition text-right">
                                        <i class="fa-solid fa-power-off w-4 text-center text-rose-600 dark:text-rose-500"></i>
                                        <span>چوونەدەرەوە لە سیستەم</span>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Direct 1-Click Logout Icon Button (Prominent & Accessible) -->
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" 
                                    class="px-2.5 py-1.5 sm:px-3 sm:py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-300 dark:bg-rose-500/15 dark:hover:bg-rose-500/25 dark:text-rose-800 dark:border-rose-500/40 flex items-center gap-1.5 text-xs font-bold transition shadow-sm active:scale-95" 
                                    title="چوونەدەرەوە لە سیستەم">
                                <i class="fa-solid fa-power-off text-xs text-rose-600 dark:text-rose-600"></i>
                                <span class="hidden xl:inline text-xs font-black">چوونەدەرەوە</span>
                            </button>
                        </form>
                    @endauth
                </div>
            </div>

            <!-- Mobile Navigation Drawer -->
            <div x-show="mobileMenuOpen" x-cloak class="lg:hidden py-4 border-t border-slate-200 space-y-3">
                @auth
                    <!-- User Profile Card in Drawer -->
                    <div class="p-3 rounded-2xl bg-slate-50 dark:bg-white border border-slate-200 dark:border-slate-300 flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <div class="w-10 h-10 rounded-xl bg-sky-600/20 text-sky-700 flex items-center justify-center font-bold text-base">
                                <i class="fa-solid fa-user-shield"></i>
                            </div>
                            <div>
                                <span class="font-bold text-slate-900 dark:text-slate-900 text-xs block">{{ auth()->user()->clean_name }}</span>
                                <span class="text-[10px] text-sky-600 dark:text-sky-600 font-semibold block">{{ auth()->user()->clean_role_name }}</span>
                            </div>
                        </div>
                        @if(auth()->user()->isAdmin())
                            <button type="button" @click="promptInstall()" x-show="!isInstalled" class="px-2.5 py-1 bg-sky-600 text-white rounded-lg text-[10px] font-bold flex items-center gap-1 shadow">
                                <i class="fa-solid fa-download"></i> PWA ئەپ
                            </button>
                        @endif
                    </div>
                @endauth

                <!-- Fast Scanner Barcode Form for Mobile -->
                <form action="{{ route('transactions.scan') }}" method="POST" class="flex items-center relative">
                    @csrf
                    <input type="text" name="barcode" placeholder="سکانی بارکۆد بکە..." 
                           class="w-full bg-slate-50 dark:bg-white text-xs text-slate-800 dark:text-slate-800 placeholder-slate-400 dark:placeholder-slate-500 rounded-xl border border-slate-200 dark:border-slate-300 pr-9 pl-3 py-2.5 focus:outline-none focus:border-sky-500 font-mono">
                    <button type="submit" class="absolute right-3 text-slate-600">
                        <i class="fa-solid fa-barcode"></i>
                    </button>
                </form>

                @if(auth()->check() && auth()->user()->isAdmin())
                    <!-- PWA Install Button inside Mobile Drawer (Admin ONLY) -->
                    <button type="button" x-show="!isInstalled" @click="promptInstall()" class="w-full p-2.5 rounded-xl bg-gradient-to-r from-sky-600 via-indigo-600 to-sky-700 hover:from-sky-500 hover:to-indigo-500 text-white flex items-center justify-between text-xs font-black shadow-lg shadow-sky-600/30 transition active:scale-[0.98]">
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 rounded-lg bg-white/20 flex items-center justify-center">
                                <i class="fa-solid fa-mobile-screen-button text-sm"></i>
                            </div>
                            <span>دابەزاندنی سیستەم وەک ئەپ (Install App)</span>
                        </div>
                        <span class="px-2 py-0.5 bg-white/20 rounded-md text-[10px] font-bold">دابەزاندن</span>
                    </button>
                @endif

                <div class="grid grid-cols-2 gap-2 text-xs font-bold">
                    <a href="{{ route('dashboard') }}" class="p-2.5 rounded-xl bg-white dark:bg-white border border-slate-200 dark:border-slate-300 flex items-center justify-center text-slate-700 dark:text-slate-100 hover:bg-sky-600 hover:text-white">
                        <i class="fa-solid fa-chart-pie ml-1.5 text-sky-500"></i> داشبۆرد
                    </a>
                    @if(auth()->check() && (auth()->user()->isAdmin() || auth()->user()->role === 'archiver'))
                        <a href="{{ route('transactions.index') }}" class="p-2.5 rounded-xl bg-white dark:bg-white border border-slate-200 dark:border-slate-300 flex items-center justify-center text-slate-700 dark:text-slate-100 hover:bg-sky-600 hover:text-white">
                            <i class="fa-solid fa-list-check ml-1.5 text-emerald-500"></i> مامەڵەکان
                        </a>
                    @endif

                    <!-- چاپی نوسراوەکان (Allowed via Permission) -->
                    @if(auth()->check() && (auth()->user()->isAdmin() || auth()->user()->hasPermission('prints.official_index')))
                        <a href="{{ route('transactions.official_prints') }}" class="p-2.5 rounded-xl bg-white dark:bg-white border border-slate-200 dark:border-slate-300 flex items-center justify-center text-amber-600 dark:text-amber-300 hover:bg-amber-600 hover:text-white">
                            <i class="fa-solid fa-print ml-1.5 text-amber-500"></i> چاپی نوسراوەکان
                        </a>
                    @endif

                    <!-- ڕاپۆرتەکان (دەفتەرە بەسەرچووەکان، بێ مرور، فرە ئۆتۆمبێل) - تەنها بۆ ئەدمین و ئەرشیف -->
                    @if(auth()->check() && (auth()->user()->isAdmin() || auth()->user()->role === 'archiver'))
                        <a href="{{ route('transactions.expired_booklets') }}" class="p-2.5 rounded-xl bg-white dark:bg-white border border-rose-300 dark:border-rose-500/40 text-rose-600 dark:text-rose-300 hover:bg-rose-600 hover:text-white flex items-center justify-center">
                            <i class="fa-solid fa-calendar-xmark ml-1.5 text-rose-500"></i> بەسەرچووەکان
                        </a>

                        <a href="{{ route('reports.unreturned_mrur') }}" class="p-2.5 rounded-xl bg-white dark:bg-white border border-amber-400 dark:border-amber-500/40 text-amber-600 dark:text-amber-300 hover:bg-amber-600 hover:text-white flex items-center justify-center gap-1.5">
                            <i class="fa-solid fa-file-circle-question text-amber-500"></i> بێ مرور ({{ \Illuminate\Support\Facades\Cache::remember('nav_badge_unreturned_mrur', 60, fn() => \App\Models\Transaction::where('transaction_type_id', 1)->whereNull('cancelled_at')->where(fn($q) => $q->whereNull('no_nusraw_mrur')->orWhere('no_nusraw_mrur', '0')->orWhere('no_nusraw_mrur', ''))->count()) }})
                        </a>

                        <a href="{{ route('reports.citizens_multiple_cars') }}" class="p-2.5 rounded-xl bg-white dark:bg-white border border-indigo-300 dark:border-indigo-500/40 text-indigo-600 dark:text-indigo-300 hover:bg-indigo-600 hover:text-white flex items-center justify-center gap-1.5">
                            <i class="fa-solid fa-users-viewfinder text-indigo-500"></i> فرە ئۆتۆمبێل
                        </a>

                        <a href="{{ route('reports.cancelled_transactions') }}" class="p-2.5 rounded-xl bg-white dark:bg-white border border-rose-300 dark:border-rose-500/40 text-rose-600 dark:text-rose-300 hover:bg-rose-600 hover:text-white flex items-center justify-center gap-1.5">
                            <i class="fa-solid fa-ban text-rose-500"></i> هەڵوەشاوەکان ({{ \Illuminate\Support\Facades\Cache::remember('nav_badge_cancelled_tx', 60, fn() => \App\Models\Transaction::withoutCompanionPledges()->where(fn($q) => $q->whereNotNull('cancelled_at')->orWhere('is_cancelled', true))->where(fn($q) => $q->whereNull('cancellation_code')->orWhere('cancellation_code', '!=', 'ACC-PUCHAL'))->where(fn($q) => $q->whereNull('cancelled_by')->orWhere('cancelled_by', '!=', 'سیستەمی ئەکسس'))->count()) }})
                        </a>
                    @endif

                    <!-- محاسبة ٦٦ (Allowed via Permission) -->
                    @if(auth()->check() && (auth()->user()->isAdmin() || auth()->user()->hasPermission('reports.accounting_66')))
                        <a href="{{ route('reports.accounting_66') }}" class="p-2.5 rounded-xl bg-white dark:bg-white border border-amber-300 dark:border-amber-500/40 text-amber-600 dark:text-amber-300 hover:bg-amber-600 hover:text-white flex items-center justify-center">
                            <i class="fa-solid fa-file-invoice-dollar ml-1.5 text-amber-500"></i> محاسبة ٦٦
                        </a>
                    @endif

                    <!-- مامەڵەی نوێ (Allowed via Permission) -->
                    @if(auth()->check() && (auth()->user()->isAdmin() || auth()->user()->hasPermission('transactions.create')))
                        <a href="{{ route('transactions.create') }}" class="p-2.5 rounded-xl bg-emerald-600 text-white flex items-center justify-center shadow">
                            <i class="fa-solid fa-plus-circle ml-1.5"></i> مامەڵەی نوێ
                        </a>
                    @endif

                    @if(auth()->check() && (auth()->user()->isAdmin() || auth()->user()->hasPermission('settings.lookups')))
                        <a href="{{ route('settings.lookups', ['tab' => 'directors']) }}" class="p-2.5 rounded-xl bg-white dark:bg-white border border-indigo-300 dark:border-indigo-500/40 text-indigo-600 dark:text-indigo-700 flex items-center justify-center font-bold">
                            <i class="fa-solid fa-user-tie ml-1.5"></i> بەڕێوەبەر
                        </a>
                        <a href="{{ route('settings.lookups') }}" class="p-2.5 rounded-xl bg-white dark:bg-white border border-teal-300 dark:border-teal-500/40 text-teal-600 dark:text-teal-700 flex items-center justify-center">
                            <i class="fa-solid fa-folder-tree ml-1.5"></i> پێناسەکان
                        </a>
                    @endif
                    @if(auth()->check() && (auth()->user()->isAdmin() || auth()->user()->hasPermission('users.manage')))
                        <a href="{{ route('users.index') }}" class="p-2.5 rounded-xl bg-white dark:bg-white border border-indigo-300 dark:border-indigo-500/40 text-indigo-600 dark:text-indigo-700 flex items-center justify-center">
                            <i class="fa-solid fa-users-gear ml-1.5"></i> فەرمانبەران
                        </a>
                    @endif
                    @if(auth()->check() && auth()->user()->isAdmin())
                        <a href="{{ route('settings.permissions') }}" class="p-2.5 rounded-xl bg-white dark:bg-white border border-purple-300 dark:border-purple-500/40 text-purple-600 dark:text-purple-700 flex items-center justify-center">
                            <i class="fa-solid fa-user-shield ml-1.5"></i> پێرمشنەکان
                        </a>
                    @endif
                    @if(auth()->check() && (auth()->user()->isAdmin() || auth()->user()->hasPermission('settings.pricing')))
                        <a href="{{ route('settings.pricing') }}" class="p-2.5 rounded-xl bg-white dark:bg-white border border-amber-300 dark:border-amber-500/40 text-amber-600 dark:text-amber-700 flex items-center justify-center">
                            <i class="fa-solid fa-sliders ml-1.5"></i> نرخەکان
                        </a>
                    @endif
                    @if(auth()->check() && (auth()->user()->isAdmin() || auth()->user()->hasPermission('transactions.restore')))
                        <a href="{{ route('transactions.trash') }}" class="p-2.5 rounded-xl bg-white dark:bg-white border border-rose-300 dark:border-rose-500/40 text-rose-600 dark:text-rose-700 flex items-center justify-center">
                            <i class="fa-solid fa-trash-can ml-1.5"></i> سڕاوەکان
                        </a>
                    @endif
                    @if(auth()->check() && (auth()->user()->isAdmin() || auth()->user()->hasPermission('logs.view')))
                        <a href="{{ route('logs.index') }}" class="p-2.5 rounded-xl bg-white dark:bg-white border border-slate-200 dark:border-slate-300 flex items-center justify-center text-slate-700 dark:text-slate-700">
                            <i class="fa-solid fa-clock-rotate-left ml-1.5 text-slate-500"></i> لۆگ
                        </a>
                    @endif
                    @if(auth()->check() && auth()->user()->isAdmin())
                        <a href="{{ route('security.hub') }}" class="p-2.5 rounded-xl bg-red-500/10 border border-red-500/30 flex items-center justify-center text-red-500 dark:text-red-700 font-bold">
                            <i class="fa-solid fa-shield-halved ml-1.5"></i> ئاسایش
                        </a>
                        <a href="{{ route('settings.backup.download') }}" class="p-2.5 rounded-xl bg-sky-500/10 border border-sky-500/30 flex items-center justify-center text-sky-600 dark:text-sky-700 font-bold">
                            <i class="fa-solid fa-database ml-1.5"></i> باک ئەپ (Backup)
                        </a>
                    @endif
                </div>

                @auth
                    <div class="pt-3 border-t border-slate-200 dark:border-slate-300 flex items-center justify-between text-xs">
                        <button type="button" @click="showMyPasswordModal = true" class="px-3 py-2 bg-amber-100 text-amber-600 dark:text-amber-800 rounded-xl font-bold flex items-center">
                            <i class="fa-solid fa-key ml-1"></i> گۆڕینی پاسوۆرد
                        </button>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="px-4 py-2 bg-rose-600 hover:bg-rose-500 text-white rounded-xl font-bold flex items-center shadow">
                                <i class="fa-solid fa-power-off ml-1"></i> دەربچۆ
                            </button>
                        </form>
                    </div>
                @endauth
            </div>
        </div>
    </header>

    <!-- Personal Password Change Modal -->
    <div x-show="showMyPasswordModal" x-cloak class="fixed inset-0 bg-slate-50/80 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="bg-white border border-slate-300 rounded-2xl max-w-md w-full p-6 space-y-4 shadow-2xl">
            <h3 class="text-base font-bold text-slate-900 flex items-center justify-between border-b border-slate-300 pb-3">
                <span><i class="fa-solid fa-key ml-2 text-amber-600"></i> گۆڕینی وشەی نهێنی (پاسوۆرد)</span>
                <button @click="showMyPasswordModal = false" class="text-slate-600 hover:text-slate-800"><i class="fa-solid fa-xmark"></i></button>
            </h3>
            <form action="{{ route('profile.password') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">پاسوۆردی ئێستات *</label>
                    <input type="password" name="current_password" required placeholder="••••••••" dir="ltr" class="w-full bg-slate-100 border border-slate-300 rounded-xl px-3 py-2 text-sm text-slate-900 font-mono">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">پاسوۆردی نوێ *</label>
                    <input type="password" name="new_password" required placeholder="••••••••" dir="ltr" class="w-full bg-slate-100 border border-slate-300 rounded-xl px-3 py-2 text-sm text-slate-900 font-mono">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">دووبارەکردنەوەی پاسوۆردی نوێ *</label>
                    <input type="password" name="new_password_confirmation" required placeholder="••••••••" dir="ltr" class="w-full bg-slate-100 border border-slate-300 rounded-xl px-3 py-2 text-sm text-slate-900 font-mono">
                </div>
                <div class="flex items-center justify-end space-x-2 space-x-reverse pt-2">
                    <button type="button" @click="showMyPasswordModal = false" class="px-4 py-2 bg-slate-100 text-slate-600 text-xs font-bold rounded-xl">پاشگەزبوونەوە</button>
                    <button type="submit" class="px-5 py-2 bg-amber-600 hover:bg-amber-500 text-white text-xs font-bold rounded-xl shadow-lg">پاشەکەوتکردن</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Flash Notifications -->
    <div class="max-w-[1680px] mx-auto px-3 sm:px-6 lg:px-8 mt-3 sm:mt-4 w-full">
        @if (session('success'))
            <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-500 dark:text-emerald-700 px-4 py-3 rounded-xl shadow-lg flex items-center justify-between mb-4 text-xs sm:text-sm">
                <div class="flex items-center">
                    <i class="fa-solid fa-circle-check text-lg sm:text-xl ml-3"></i>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if (session('warning'))
            <div class="bg-amber-500/10 border border-amber-500/30 text-amber-500 dark:text-amber-800 px-4 py-3 rounded-xl shadow-lg flex items-center justify-between mb-4 text-xs sm:text-sm">
                <div class="flex items-center">
                    <i class="fa-solid fa-triangle-exclamation text-lg sm:text-xl ml-3"></i>
                    <span>{{ session('warning') }}</span>
                </div>
            </div>
        @endif

        @if (session('error') || session('duplicate_error'))
            <div x-data="{ openErrorModal: true }" 
                 x-show="openErrorModal" 
                 x-cloak 
                 class="fixed inset-0 bg-slate-50/85 backdrop-blur-md z-50 flex items-center justify-center p-4 transition-all">
                
                <div class="bg-white border-2 border-rose-500/70 rounded-3xl max-w-lg w-full p-6 shadow-2xl shadow-rose-950/80 space-y-5 text-center relative animate-in fade-in zoom-in duration-200">
                    
                    <button type="button" @click="openErrorModal = false" class="absolute left-4 top-4 text-slate-600 hover:text-slate-900 transition w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center">
                        <i class="fa-solid fa-xmark text-lg"></i>
                    </button>

                    <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-rose-100 border-2 border-rose-500/50 flex items-center justify-center mx-auto text-rose-700 text-3xl sm:text-4xl shadow-inner">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>

                    <div>
                        <h3 class="text-lg sm:text-xl font-black text-rose-600">
                            ئاگاداری / ئەم ژمارەیە کارپێنەکراوە!
                        </h3>
                        <p class="text-xs text-slate-600 mt-1">
                            تکایە بە وردی زانیارییەکانی خوارەوە بخوێنەرەوە
                        </p>
                    </div>

                    <div class="bg-slate-50/90 border border-slate-200 rounded-2xl p-4 text-right text-xs sm:text-sm text-slate-800 leading-relaxed font-semibold shadow-inner">
                        <div class="flex items-start">
                            <i class="fa-solid fa-circle-info text-rose-600 text-base ml-2.5 mt-0.5 shrink-0"></i>
                            <div>
                                {{ session('duplicate_error') ?? session('error') }}
                            </div>
                        </div>
                    </div>

                    <div class="pt-2">
                        <button type="button" 
                                @click="openErrorModal = false" 
                                class="w-full py-3 bg-gradient-to-r from-rose-600 to-rose-700 hover:from-rose-500 hover:to-rose-600 text-white font-extrabold text-xs sm:text-sm rounded-2xl shadow-lg shadow-rose-600/30 transition flex items-center justify-center space-x-2 space-x-reverse">
                            <i class="fa-solid fa-xmark text-base"></i>
                            <span>داخستن (لابردنی پەیامەکە)</span>
                        </button>
                    </div>
                </div>
            </div>

            <div x-data="{ showErr: true }" x-show="showErr" x-cloak 
                 class="bg-rose-50 border border-rose-500/50 text-rose-800 px-4 py-3 rounded-2xl shadow-xl flex items-center justify-between mb-4 text-xs sm:text-sm backdrop-blur-md">
                <div class="flex items-center gap-2.5">
                    <i class="fa-solid fa-circle-xmark text-lg text-rose-600 shrink-0"></i>
                    <span class="font-bold">{{ session('duplicate_error') ?? session('error') }}</span>
                </div>
                <button type="button" @click="showErr = false" class="text-rose-600 hover:text-slate-900 p-1 rounded-lg transition" title="داخستن">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>
        @endif
    </div>

    <!-- Main Content -->
    <main class="flex-1 {{ request()->routeIs('transactions.create') ? 'w-full px-2 sm:px-4' : 'max-w-[1680px] w-full mx-auto px-3 sm:px-6 lg:px-8' }} py-3 sm:py-5 safe-pb md:pb-8">
        @yield('content')
    </main>

    <!-- Mobile Bottom Navigation Bar (PWA App Bar) -->
    @auth
        <nav class="md:hidden fixed bottom-0 left-0 right-0 z-40 bg-white dark:bg-white backdrop-blur-lg border-t border-slate-200 dark:border-slate-200 shadow-[0_-4px_20px_rgba(0,0,0,0.15)] safe-bottom-bar">
            <div class="grid grid-cols-5 items-center text-center py-1">
                <!-- 1. داشبۆرد -->
                <a href="{{ route('dashboard') }}" class="flex flex-col items-center justify-center py-1.5 text-[10px] font-bold transition {{ request()->routeIs('dashboard') ? 'text-sky-600 dark:text-sky-600' : 'text-slate-500 dark:text-slate-600 hover:text-slate-900 dark:hover:text-slate-900' }}">
                    <i class="fa-solid fa-chart-pie text-base mb-0.5"></i>
                    <span>داشبۆرد</span>
                </a>

                <!-- 2. مامەڵەکان (تەنها بۆ ئەدمین و ئەرشیف) -->
                @if(auth()->check() && (auth()->user()->isAdmin() || auth()->user()->role === 'archiver'))
                    <a href="{{ route('transactions.index') }}" class="flex flex-col items-center justify-center py-1.5 text-[10px] font-bold transition {{ request()->routeIs('transactions.index*') ? 'text-sky-600 dark:text-sky-600' : 'text-slate-500 dark:text-slate-600 hover:text-slate-900 dark:hover:text-slate-900' }}">
                        <i class="fa-solid fa-list-check text-base mb-0.5"></i>
                        <span>مامەڵەکان</span>
                    </a>
                @else
                    <button type="button" @click="showMobileBarcodeModal = true" class="flex flex-col items-center justify-center py-1.5 text-[10px] font-bold text-sky-600 dark:text-sky-600">
                        <i class="fa-solid fa-barcode text-base mb-0.5"></i>
                        <span>سکان</span>
                    </button>
                @endif

                <!-- 3. ناوەند: مامەڵەی نوێ یان سکانەر (Raised Center Action) -->
                @if((auth()->user()->isAdmin() || auth()->user()->hasPermission('transactions.create')) && auth()->user()->role !== 'inspector')
                    <a href="{{ route('transactions.create') }}" class="flex flex-col items-center justify-center -mt-4 group">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-emerald-500 to-teal-600 text-white flex items-center justify-center shadow-lg shadow-emerald-500/40 group-active:scale-95 transition">
                            <i class="fa-solid fa-plus text-xl"></i>
                        </div>
                        <span class="text-[9px] font-black text-emerald-600 dark:text-emerald-600 mt-1">تۆماری نوێ</span>
                    </a>
                @else
                    <button type="button" @click="showMobileBarcodeModal = true" class="flex flex-col items-center justify-center -mt-4 group">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-sky-500 to-indigo-600 text-white flex items-center justify-center shadow-lg shadow-sky-500/40 group-active:scale-95 transition">
                            <i class="fa-solid fa-barcode text-xl"></i>
                        </div>
                        <span class="text-[9px] font-black text-sky-600 dark:text-sky-600 mt-1">سکان</span>
                    </button>
                @endif

                <!-- 4. نوسراوەکان یان بەشەکەت -->
                @if(auth()->user()->isAdmin() || auth()->user()->hasPermission('prints.official_index'))
                    <a href="{{ route('transactions.official_prints') }}" class="flex flex-col items-center justify-center py-1.5 text-[10px] font-bold transition {{ request()->routeIs('transactions.official_prints*') ? 'text-amber-500 dark:text-amber-600' : 'text-slate-500 dark:text-slate-600 hover:text-slate-900 dark:hover:text-slate-900' }}">
                        <i class="fa-solid fa-print text-base mb-0.5"></i>
                        <span>نوسراوەکان</span>
                    </a>
                @elseif(auth()->user()->hasPermission('reports.accounting_66'))
                    <a href="{{ route('reports.accounting_66') }}" class="flex flex-col items-center justify-center py-1.5 text-[10px] font-bold transition {{ request()->routeIs('reports.accounting_66*') ? 'text-amber-500 dark:text-amber-600' : 'text-slate-500 dark:text-slate-600 hover:text-slate-900 dark:hover:text-slate-900' }}">
                        <i class="fa-solid fa-file-invoice-dollar text-base mb-0.5"></i>
                        <span>محاسبة ٦٦</span>
                    </a>
                @else
                    <button type="button" @click="showMobileBarcodeModal = true" class="flex flex-col items-center justify-center py-1.5 text-[10px] font-bold text-slate-500 dark:text-slate-600 hover:text-slate-900 dark:hover:text-slate-900">
                        <i class="fa-solid fa-barcode text-base mb-0.5"></i>
                        <span>سکان</span>
                    </button>
                @endif

                <!-- 5. مێنۆ و زیاتر -->
                <button type="button" @click="mobileMenuOpen = !mobileMenuOpen" class="flex flex-col items-center justify-center py-1.5 text-[10px] font-bold transition" :class="mobileMenuOpen ? 'text-sky-600 dark:text-sky-600' : 'text-slate-500 dark:text-slate-600 hover:text-slate-900 dark:hover:text-slate-900'">
                    <i class="fa-solid text-base mb-0.5" :class="mobileMenuOpen ? 'fa-xmark' : 'fa-bars'"></i>
                    <span>مێنۆ</span>
                </button>
            </div>
        </nav>
    @endauth

    <!-- Footer (Desktop) -->
    <footer class="hidden md:block bg-slate-100/60 border-t border-slate-200 py-4 text-center text-xs text-slate-500">
        <p>سیستەمی یەکگرتووی بەڕێوەبردنی دەرهێنانی دەفتەری ئۆتۆمبێلی گەشتیاری &copy; {{ date('Y') }} - دروستکراوە  له‌لايه‌ن فه‌رمانبه‌رى ئاتى  امجد صالح عبدالله</p>
    </footer>

    <!-- Service Worker Registration for PWA -->
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js').then((registration) => {
                    console.log('[PWA] ServiceWorker registered with scope:', registration.scope);
                }).catch((error) => {
                    console.log('[PWA] ServiceWorker registration failed:', error);
                });
            });
        }
    </script>
    <!-- Smart Bi-Directional Kurdish/English Standard Keyboard Converter & Transliteration Engine -->
    <script>
        window.LangConvert = {
            // Standard Kurdish & Arabic QWERTY Keyboard Mapping (Direct 1-to-1 physical key match)
            kuToEnMap: {
                'q': 'Q', 'ق': 'Q',
                'w': 'W', 'و': 'W',
                'e': 'E', 'ە': 'E', 'ێ': 'E', 'ث': 'E',
                'r': 'R', 'ر': 'R', 'ڕ': 'R',
                't': 'T', 'ت': 'T', 'ط': 'T',
                'y': 'Y', 'ی': 'Y', 'ي': 'Y',
                'u': 'U', 'ع': 'U',
                'i': 'I',
                'o': 'O', 'ۆ': 'O',
                'p': 'P', 'پ': 'P', 'ح': 'P',
                'a': 'A', 'ا': 'A', 'آ': 'A', 'أ': 'A', 'ئ': 'A', 'ش': 'A',
                's': 'S', 'س': 'S', 'ص': 'S',
                'd': 'D', 'د': 'D', 'ض': 'D',
                'f': 'F', 'ف': 'F',
                'g': 'G', 'گ': 'G', 'غ': 'G',
                'h': 'H', 'ه': 'H', 'ح': 'H', 'ھ': 'H',
                'j': 'J', 'ژ': 'J', 'ج': 'J',
                'k': 'K', 'ک': 'K', 'ك': 'K',
                'l': 'L', 'ل': 'L', 'ڵ': 'L',
                'z': 'Z', 'ز': 'Z', 'ظ': 'Z', 'ذ': 'Z',
                'x': 'X', 'خ': 'X', 'ء': 'X',
                'c': 'C', 'چ': 'C', 'ؤ': 'C',
                'v': 'V', 'ڤ': 'V',
                'b': 'B', 'ب': 'B', 'لا': 'B',
                'n': 'N', 'ن': 'N', 'ى': 'Y',
                'm': 'M', 'م': 'M', 'ة': 'M',
                '٠': '0', '١': '1', '٢': '2', '٣': '3', '٤': '4',
                '٥': '5', '٦': '6', '٧': '7', '٨': '8', '٩': '9',
                '۰': '0', '۱': '1', '۲': '2', '۳': '3', '۴': '4',
                '۵': '5', '۶': '6', '۷': '7', '۸': '8', '۹': '9'
            },
            enToAr101Map: {
                'q': 'ض', 'w': 'ص', 'e': 'ث', 'r': 'ق', 't': 'ف', 'y': 'غ', 'u': 'ع', 'i': 'ه', 'o': 'خ', 'p': 'ح', '[': 'ج', ']': 'د',
                'a': 'ش', 's': 'س', 'd': 'ي', 'f': 'ب', 'g': 'ل', 'h': 'ا', 'j': 'ت', 'k': 'ن', 'l': 'م', ';': 'ك', '\'': 'ط',
                'z': 'ئ', 'x': 'ء', 'c': 'ؤ', 'v': 'ر', 'b': 'لا', 'n': 'ى', 'm': 'ة', ',': 'و', '.': 'ز', '/': 'ظ', '`': 'ذ',
                'Q': 'ض', 'W': 'ص', 'E': 'ث', 'R': 'ق', 'T': 'ف', 'Y': 'غ', 'U': 'ع', 'I': 'ه', 'O': 'خ', 'P': 'ح',
                'A': 'ش', 'S': 'س', 'D': 'ي', 'F': 'ب', 'G': 'ل', 'H': 'ا', 'J': 'ت', 'K': 'ن', 'L': 'م',
                'Z': 'ئ', 'X': 'ء', 'C': 'ؤ', 'V': 'ر', 'B': 'لا', 'N': 'ى', 'M': 'ة'
            },
            enToKuPhoneticMap: {
                'a': 'ا', 'b': 'ب', 'c': 'چ', 'd': 'د', 'e': 'ە', 'f': 'ف', 'g': 'گ', 'h': 'ه', 'i': 'ی', 'j': 'ژ',
                'k': 'ک', 'l': 'ل', 'm': 'م', 'n': 'ن', 'o': 'ۆ', 'p': 'پ', 'q': 'ق', 'r': 'ر', 's': 'س', 't': 'ت',
                'u': 'و', 'v': 'ڤ', 'w': 'و', 'x': 'خ', 'y': 'ی', 'z': 'ز',
                'A': 'ا', 'B': 'ب', 'C': 'چ', 'D': 'د', 'E': 'ێ', 'F': 'ف', 'G': 'گ', 'H': 'ح', 'I': 'ی', 'J': 'ژ',
                'K': 'ک', 'L': 'ڵ', 'M': 'م', 'N': 'ن', 'O': 'ۆ', 'P': 'پ', 'Q': 'ق', 'R': 'ڕ', 'S': 'ص', 'T': 'ط',
                'U': 'ع', 'V': 'ڤ', 'W': 'وو', 'X': 'خ', 'Y': 'ی', 'Z': 'ز'
            },
            nameDict: {
                // Standard Iraqi Passport (Official Anglo-Arabic) Spellings for Kurdish and Iraqi Names
                'محمد': 'MOHAMMED', 'محەمەد': 'MOHAMMED', 'محەممەد': 'MOHAMMED', 'مەحەمەد': 'MOHAMMED',
                'احمد': 'AHMED', 'ئەحمەد': 'AHMED', 'ئەحمد': 'AHMED',
                'علی': 'ALI', 'عەلی': 'ALI', 'على': 'ALI', 'علي': 'ALI',
                'شادی': 'SHADI', 'شادى': 'SHADI', 'شادي': 'SHADI',
                'سامان': 'SAMAN',
                'حسن': 'HASAN', 'حەسەن': 'HASAN',
                'حسین': 'HUSSEIN', 'حوسێن': 'HUSSEIN', 'حسێن': 'HUSSEIN',
                'عثمان': 'OSMAN', 'عوسمان': 'OSMAN',
                'عمر': 'OMAR', 'عومەر': 'OMAR',
                'بکر': 'BAKR', 'بەکر': 'BAKR',
                'صالح': 'SALIH', 'ساڵح': 'SALIH',
                'قادر': 'QADIR', 'فتاح': 'FATTAH', 'فەتاح': 'FATTAH',
                'رحمان': 'RAHMAN', 'رەحمان': 'RAHMAN',
                'کمال': 'KAMAL', 'کەمال': 'KAMAL', 'كمال': 'KAMAL',
                'جمال': 'JAMAL', 'جەمال': 'JAMAL',
                'خالد': 'KHALID', 'خالید': 'KHALID',
                'هادی': 'HADI', 'هادى': 'HADI', 'هادي': 'HADI',
                'مهدی': 'MAHDI', 'مهدى': 'MAHDI', 'مهدي': 'MAHDI',
                'سامی': 'SAMI', 'سامى': 'SAMI', 'سامي': 'SAMI',
                'حبیب': 'HABIB', 'حەبیب': 'HABIB',
                'فاروق': 'FAROOQ', 'فارووق': 'FAROOQ',
                'عبدالله': 'ABDULLAH', 'عەبدوڵڵا': 'ABDULLAH', 'عبد الله': 'ABDULLAH', 'عەبدوڵا': 'ABDULLAH',
                'عبدالرحمن': 'ABDULRAHMAN', 'عەبدولڕەحمان': 'ABDULRAHMAN', 'عبد الرحمن': 'ABDULRAHMAN',
                'عبدالکریم': 'ABDULKARIM', 'عەبدولکەریم': 'ABDULKARIM',
                'عبدالخالق': 'ABDULKHALIQ', 'عەبدولخالق': 'ABDULKHALIQ',
                'عبدالقادر': 'ABDULQADIR', 'عەبدولقادر': 'ABDULQADIR',
                'عبدالستار': 'ABDULSTAR', 'عەبدولستار': 'ABDULSTAR',
                'عبدالعزیز': 'ABDULAZIZ', 'عەبدولعەزیز': 'ABDULAZIZ',
                'عبدالرزاق': 'ABDULRAZZAQ', 'عەبدولڕەزاق': 'ABDULRAZZAQ',
                'عبدالسلام': 'ABDULSALAM', 'عەبدولسەلام': 'ABDULSALAM',
                'عبدالجبار': 'ABDULJABBAR', 'عەبدولجەبار': 'ABDULJABBAR',
                'عبدالمجید': 'ABDULMAJID', 'عەبدولمەجید': 'ABDULMAJID',
                'عبدالواحد': 'ABDULWAHID', 'عەبدولواحید': 'ABDULWAHID',
                'عبدالهادی': 'ABDULHADI', 'عەبدولهادی': 'ABDULHADI',
                'عبدالوهاب': 'ABDULWAHAB', 'عەبدولوەهاب': 'ABDULWAHAB',
                'عبدالباسط': 'ABDULBASIT', 'عەبدولباسیت': 'ABDULBASIT',
                'عبدالغفور': 'ABDULGHAFOOR', 'عەبدولغەفوور': 'ABDULGHAFOOR',
                'ابراهیم': 'IBRAHIM', 'ئیبراهیم': 'IBRAHIM',
                'اسماعیل': 'ISMAIL', 'ئیسماعیل': 'ISMAIL',
                'یوسف': 'YOUSIF', 'یووسف': 'YOUSIF',
                'یعقوب': 'YAQOOB', 'مەحمود': 'MAHMOOD', 'محمود': 'MAHMOOD', 'مەحموود': 'MAHMOOD',
                'امجد': 'AMJAD', 'ئەمجەد': 'AMJAD',
                'ئامانج': 'AMANJ', 'دانا': 'DANA', 'هێمن': 'HEMIN', 'هیمن': 'HEMIN',
                'ئاراس': 'ARAS', 'سەردار': 'SARDAR', 'ڕێبوار': 'REBWAR', 'دیار': 'DIYAR',
                'بەرهەم': 'BARHAM', 'شاخەوان': 'SHAKHAWAN', 'زانا': 'ZANA', 'گۆران': 'GORAN',
                'هۆشیار': 'HOSHYAR', 'ئاسۆ': 'ASO', 'شوان': 'SHWAN', 'کاروان': 'KARWAN',
                'هێرش': 'HERISH', 'هیوا': 'HIWA', 'بەختیار': 'BAKHTIYAR', 'شەماڵ': 'SHAMAL',
                'کامەران': 'KAMARAN', 'ڕەوان': 'RAWAN', 'نەبەز': 'NABAZ', 'نەوزاد': 'NAWZAD',
                'هیدایەت': 'HIDAYAT', 'فەرهاد': 'FARHAD', 'سەباح': 'SABAH', 'صباح': 'SABAH',
                'تەها': 'TAHA', 'طه': 'TAHA', 'جەعفەر': 'JAFAR', 'سەعید': 'SAEED', 'هاوڕێ': 'HAWRE',
                'شیروان': 'SHIRWAN', 'سەروەت': 'SARWAT', 'ئازاد': 'AZAD', 'رزگار': 'RIZGAR',
                'ڕزگار': 'RIZGAR', 'وریا': 'WRYA', 'سۆران': 'SORAN', 'پشتیوان': 'PISHTIWAN',
                'بژار': 'BZHAR', 'فەریاد': 'FARYAD', 'فریاد': 'FARYAD', 'بلند': 'BLND',
                'کاوە': 'KAWA', 'ڕێبین': 'REBIN', 'شێرزاد': 'SHERZAD', 'سیروان': 'SIRWAN',
                'ڕەنجدەر': 'RANJDAR', 'هاوکار': 'HAWKAR', 'بێستوون': 'BESTUN', 'بێستون': 'BESTUN', 'کارۆخ': 'KAROKH',
                'هەڵکەوت': 'HALKAWT', 'لوقمان': 'LUQMAN', 'مەریوان': 'MARIWAN', 'نەژاد': 'NAZHAD',
                'ڕۆژگار': 'ROZHGAR', 'ئاریان': 'ARYAN', 'ئاری': 'ARI', 'دڵشاد': 'DILSHAD',
                'دڵزار': 'DILZAR', 'سەنگەر': 'SANGAR', 'سەربەست': 'SARBAST', 'پەیمان': 'PAYMAN',
                'تاریق': 'TARIQ', 'طارق': 'TARIQ', 'تەلار': 'TALAR', 'هەندرێن': 'HANDREN',
                'ئارام': 'ARAM', 'بڕوا': 'BRWA', 'ئەیووب': 'AYUB', 'ئەیوب': 'AYUB', 'ایوب': 'AYUB',
                'یونس': 'YUNIS', 'مستەفا': 'MUSTAFA', 'مصطفی': 'MUSTAFA', 'مەهدی': 'MAHDI',
                'مەجید': 'MAJID', 'جەمیل': 'JAMIL', 'جەبار': 'JABBAR', 'ستار': 'STAR',
                'شەریف': 'SHARIF', 'شێخ': 'SHEIKH', 'شەهاب': 'SHAHAB', 'ناسر': 'NASIR',
                'سەلمان': 'SALMAN', 'سولەیمان': 'SULAIMAN', 'بەهزاد': 'BAHZAD', 'پیرۆت': 'PIROT',
                'ڕێوار': 'REWAR', 'هۆزان': 'HOZAN', 'ژیار': 'ZHYAR', 'ژیر': 'ZHIR',
                'فەیسەڵ': 'FAYSAL', 'شەوکەت': 'SHAWKAT', 'حاکم': 'HAKIM', 'عەزیز': 'AZIZ',
                'ئیدریس': 'IDRIS', 'ئەنوەر': 'ANWAR', 'ئەشرەف': 'ASHRAF', 'ئەکرەم': 'AKRAM',
                'نەریمان': 'NARIMAN', 'بەهادین': 'BAHADEEN', 'جیهاد': 'JIHAD', 'عیماد': 'EMAD', 'عماد': 'EMAD',
                'مەولود': 'MAWLUD', 'یادگار': 'YADGAR', 'پێشەوا': 'PESHAWA', 'پێشڕەو': 'PESHRAW',
                'هەردی': 'HARDI', 'شەهید': 'SHAHID', 'ئەرسەلان': 'ARSLAN',
                'فازیل': 'FADHIL', 'فاضل': 'FADHIL', 'نازم': 'NAZIM', 'ناظم': 'NAZIM',
                'کازم': 'KADHIM', 'کاظم': 'KADHIM', 'عادل': 'ADIL',
                'موزەفەر': 'MUZAFFAR', 'ڕەفیق': 'RAFIQ', 'جەلال': 'JALAL', 'زەردەشت': 'ZARDASHT',
                'شۆڕش': 'SHORSH', 'ئاکۆ': 'AKO', 'هەڵمەت': 'HALMAT', 'بەهرۆز': 'BAHROZ',
                'شیرین': 'SHIRIN', 'سارا': 'SARA', 'فاتیمە': 'FATIMA', 'فاطمة': 'FATIMA',
                'زەینەب': 'ZAINAB', 'زینب': 'ZAINAB', 'مریەم': 'MARYAM', 'مریم': 'MARYAM',
                'ڕۆژین': 'ROZHIN', 'ئەوین': 'AWIN', 'شنیار': 'SHNYAR', 'دڵنیا': 'DILNYA',
                'خەندە': 'KHANDA', 'لاڤین': 'LAVIN', 'سۆما': 'SOMA', 'نیاز': 'NYAZ',
                'نیشتمان': 'NISHTMAN', 'سەیران': 'SAYRAN', 'ئاڤان': 'AVAN', 'چنوور': 'CHNUR', 'لانە': 'LANA',
                'یاسین': 'YASSIN', 'ئومێد': 'OMID', 'ڕەوەند': 'RAWAND', 'ئاوات': 'AWAT',
                'بەرزان': 'BARZAN', 'هەورام': 'HAWRAM', 'ڕێباز': 'REBAZ', 'ئەمیر': 'AMIR', 'امیر': 'AMIR',
                'ئەمین': 'AMIN', 'امین': 'AMIN', 'حەیدەر': 'HAIDAR', 'حیدر': 'HAIDAR',
                'عەدنان': 'ADNAN', 'عدنان': 'ADNAN', 'عیزەت': 'IZZAT', 'عزت': 'IZZAT',
                'خەبات': 'KHABAT', 'کۆسار': 'KOSAR', 'کۆچەر': 'KOCHAR', 'فەرهەنگ': 'FARHANG',
                'کەریم': 'KARIM', 'كریم': 'KARIM', 'ڕەحیم': 'RAHIM', 'رحیم': 'RAHIM',
                'حەمید': 'HAMID', 'حمید': 'HAMID', 'وەحید': 'WAHID', 'وحید': 'WAHID',
                'فەرید': 'FARID', 'فرید': 'FARID', 'وەلید': 'WALID', 'ولید': 'WALID',
                'سادق': 'SADIQ', 'صادق': 'SADIQ', 'فایەق': 'FAYIQ', 'فایق': 'FAYIQ',
                'سەفین': 'SAFIN', 'دەرباز': 'DARBAZ', 'ڕۆستەم': 'ROSTAM', 'داود': 'DAWOOD', 'داوود': 'DAWOOD',
                'موسا': 'MUSA', 'موسى': 'MUSA', 'عیسا': 'ISA', 'عيسى': 'ISA', 'یەحیا': 'YAHYA', 'يحيى': 'YAHYA',
                'زەکەریا': 'ZAKARIYA', 'زكريا': 'ZAKARIYA'
            },
            // Fast standard keyboard typing converter (ensures physical key M produces M, L produces L, etc.)
            toEnglish(str) {
                if (!str) return '';
                return str.split('').map(ch => this.kuToEnMap[ch] || this.kuToEnMap[ch.toLowerCase()] || ch).join('').toUpperCase();
            },
            // Convert English keyboard keystrokes to Arabic/Kurdish characters if typed in wrong layout
            toArabic(str, mode = 'ar101') {
                if (!str) return '';
                const map = (mode === 'kurdish') ? this.enToKuPhoneticMap : this.enToAr101Map;
                return str.split('').map(ch => map[ch] || ch).join('');
            },
            // Intelligent phonetic transliterator for full names matching Official Iraqi Passport Conventions
            transliterate(str) {
                if (!str) return '';
                
                // Clean input and normalize spaces
                let cleaned = str.trim().replace(/\s+/g, ' ');
                
                // Handle multi-word compound names first
                cleaned = cleaned.replace(/عبد\s+الله/g, 'عبدالله')
                                 .replace(/عەبدول\s+ڵا/g, 'عبدالله')
                                 .replace(/عەبدول\s+ڕەحمان/g, 'عبدالرحمن')
                                 .replace(/عبد\s+الرحمن/g, 'عبدالرحمن')
                                 .replace(/عەبدول\s+کەریم/g, 'عبدالکریم')
                                 .replace(/عبد\s+الکریم/g, 'عبدالکریم')
                                 .replace(/عەبدول\s+قادر/g, 'عبدالقادر')
                                 .replace(/عبد\s+القادر/g, 'عبدالقادر')
                                 .replace(/عەبدول\s+خالق/g, 'عبدالخالق')
                                 .replace(/عبد\s+الخالق/g, 'عبدالخالق')
                                 .replace(/عەبدول\s+ستار/g, 'عبدالستار')
                                 .replace(/عبد\s+الستار/g, 'عبدالستار')
                                 .replace(/عەبدول\s+عەزیز/g, 'عبدالعزیز')
                                 .replace(/عبد\s+العزیز/g, 'عبدالعزیز')
                                 .replace(/عەبدول\s+سەلام/g, 'عبدالسلام')
                                 .replace(/عبد\s+السلام/g, 'عبدالسلام');

                const charMap = {
                    'ا': 'A', 'آ': 'A', 'أ': 'A', 'إ': 'I', 'ئ': 'A', 'ء': '',
                    'ب': 'B', 'پ': 'P', 'ت': 'T', 'ث': 'TH', 'ج': 'J', 'چ': 'CH',
                    'ح': 'H', 'خ': 'KH', 'د': 'D', 'ذ': 'DH', 'ر': 'R', 'ڕ': 'R',
                    'ز': 'Z', 'ژ': 'ZH', 'س': 'S', 'ش': 'SH', 'ص': 'S', 'ض': 'DH',
                    'ط': 'T', 'ظ': 'Z', 'ع': 'A', 'غ': 'GH', 'ف': 'F', 'ڤ': 'V',
                    'ق': 'Q', 'ک': 'K', 'ك': 'K', 'گ': 'G', 'ل': 'L', 'ڵ': 'L',
                    'م': 'M', 'ن': 'N', 'و': 'W', 'ۆ': 'O', 'ه': 'H', 'ھ': 'H', 
                    'ە': 'A', // Iraqi Passport: Fatha/ە is transliterated as 'A' (e.g. Sardar, Ahmed, Kawa), NOT Latin Kurdish 'E'
                    'ی': 'I', 'ي': 'I', 'ى': 'I', 'ۍ': 'I', 'ې': 'I', 'ێ': 'E', 'ة': 'A'
                };

                const isYeh = ch => ['ی', 'ي', 'ى', 'ۍ', 'ې'].includes(ch);
                const isVowel = ch => ['ا', 'آ', 'أ', 'إ', 'ە', 'ۆ', 'و', 'ێ'].includes(ch);

                return cleaned.split(' ').map(w => {
                    const normW = w.replace(/[\u064A\u0649\u06D0\u06D2]/g, '\u06CC')
                                   .replace(/\u0643/g, '\u06A9')
                                   .replace(/\u06BE/g, '\u0647');
                    if (this.nameDict[w]) return this.nameDict[w];
                    if (this.nameDict[normW]) return this.nameDict[normW];
                    
                    // Phonetic transliteration matching Iraqi passport standard
                    let res = '';
                    for (let i = 0; i < w.length; i++) {
                        const curr = w[i];
                        const next = w[i + 1] || '';
                        const prev = w[i - 1] || '';

                        // Initial 'ئە' -> 'A' (e.g. ئەنوەر -> ANWAR, ئەحمەد -> AHMED)
                        if (curr === 'ئ' && next === 'ە') {
                            res += 'A';
                            i++;
                            continue;
                        }
                        // Initial 'ئی' / 'ئى' -> 'I' (e.g. ئیبراهیم -> IBRAHIM, ئیدریس -> IDRIS)
                        if (curr === 'ئ' && isYeh(next)) {
                            res += 'I';
                            i++;
                            continue;
                        }
                        // Initial 'ئو' -> 'U' or 'O'
                        if (curr === 'ئ' && next === 'و') {
                            res += 'U';
                            i++;
                            continue;
                        }
                        // Initial 'ئا' -> 'A'
                        if (curr === 'ئ' && next === 'ا') {
                            res += 'A';
                            i++;
                            continue;
                        }
                        // Initial 'عە' -> 'A' (e.g. عەلی -> ALI, عەدنان -> ADNAN)
                        if (curr === 'ع' && next === 'ە') {
                            res += 'A';
                            i++;
                            continue;
                        }
                        // Initial 'عو' -> 'O' (e.g. عومەر -> OMAR, عوسمان -> OSMAN)
                        if (curr === 'ع' && next === 'و') {
                            res += 'O';
                            i++;
                            continue;
                        }
                        // Initial 'عی' / 'عى' -> 'I' (e.g. عیماد -> IMAD, عیسا -> ISA)
                        if (curr === 'ع' && isYeh(next)) {
                            res += 'I';
                            i++;
                            continue;
                        }
                        // Double 'وو' -> 'U' (e.g. داوود -> DAWOOD / DAUD)
                        if (curr === 'و' && next === 'و') {
                            res += 'U';
                            i++;
                            continue;
                        }
                        // Final 'ە' or 'ـە' -> 'A' (e.g. کاوە -> KAWA, لانە -> LANA)
                        if (curr === 'ە' && i === w.length - 1) {
                            res += 'A';
                            continue;
                        }

                        // Intelligent Yeh / Alef Maksura (ی / ي / ى) handling
                        if (isYeh(curr)) {
                            // At word start -> Y (e.g. یاسین -> YASIN, یوسف -> YOUSIF, یاسر -> YASIR)
                            if (i === 0) {
                                res += 'Y';
                                continue;
                            }
                            // At word end -> I (e.g. شادی / شادى -> SHADI, علی / على -> ALI, هادی / هادى -> HADI, مەهدی / مهدى -> MAHDI)
                            if (i === w.length - 1) {
                                res += 'I';
                                continue;
                            }
                            // Preceded by consonant and followed by vowel -> 'IY' (e.g. دیار -> DIYAR, شنیار -> SHNYAR)
                            if (!isVowel(prev) && isVowel(next)) {
                                res += 'IY';
                                continue;
                            }
                            // Preceded or followed by vowel -> 'Y' (e.g. شایان -> SHAYAN, هۆشیار -> HOSHYAR, پەیمان -> PAYMAN)
                            if (isVowel(prev) || isVowel(next)) {
                                res += 'Y';
                                continue;
                            }
                            // Between consonants -> I (e.g. سیروان -> SIRWAN, کەریم -> KARIM, حەمید -> HAMID, خالید -> KHALID)
                            res += 'I';
                            continue;
                        }

                        res += charMap[curr] || curr;
                    }
                    return res;
                }).join(' ').toUpperCase();
            }
        };

        // Hardware-level Keyboard Interceptor for English Fields:
        // Regardless of whether Windows is set to Kurdish or Arabic keyboard layout,
        // typing physical keys (M, A, B, 1, 2, etc.) directly types standard English uppercase letters
        // WITHOUT needing the user to switch languages with Alt+Shift!
        window.handleEnglishFieldKeydown = function(e) {
            // Let control keys & system shortcuts pass through (Ctrl+C, Ctrl+V, Ctrl+A, Tab, Enter, Arrows, etc.)
            if (e.ctrlKey || e.altKey || e.metaKey) return;
            if (['Backspace', 'Delete', 'Tab', 'Enter', 'Escape', 
                 'ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown', 
                 'Home', 'End', 'PageUp', 'PageDown'].includes(e.key)) {
                return;
            }

            let char = null;
            if (e.code && e.code.startsWith('Key')) {
                char = e.code.slice(3).toUpperCase();
            } else if (e.code && e.code.startsWith('Digit') && !e.shiftKey) {
                char = e.code.slice(5);
            } else if (e.code && e.code.startsWith('Numpad') && !isNaN(e.code.slice(6))) {
                char = e.code.slice(6);
            } else if (e.code === 'Space') {
                char = ' ';
            } else if (e.code === 'Minus' || e.code === 'NumpadSubtract') {
                char = '-';
            } else if (e.code === 'Slash' || e.code === 'NumpadDivide') {
                char = '/';
            }

            if (char !== null) {
                e.preventDefault();
                const input = e.target;
                const start = (input.selectionStart !== null && input.selectionStart !== undefined) ? input.selectionStart : input.value.length;
                const end = (input.selectionEnd !== null && input.selectionEnd !== undefined) ? input.selectionEnd : input.value.length;
                const oldVal = input.value || '';
                const newVal = oldVal.slice(0, start) + char + oldVal.slice(end);
                
                input.value = newVal;
                const nextPos = start + char.length;
                if (input.setSelectionRange) {
                    input.setSelectionRange(nextPos, nextPos);
                }
                
                // Dispatch input event for Alpine.js x-model and vanilla listeners
                input.dispatchEvent(new Event('input', { bubbles: true }));
            }
        };

        // Capture-phase global delegation: intercepts on all designated English inputs across the system
        document.addEventListener('keydown', function(e) {
            const el = e.target;
            if (!el || el.tagName !== 'INPUT') return;
            
            const isEnglishField = el.matches(
                '[name="visitor_name_eng"], [name="second_driver_name_eng"], [name="chassis_number"], [name="passport_number"], [data-english-field="true"], .english-hardware-keyboard'
            );
            
            if (isEnglishField) {
                window.handleEnglishFieldKeydown(e);
            }
        }, true);

        // Global F2 keyboard shortcut to quickly focus the barcode scanner textbox
        window.addEventListener('keydown', function(e) {
            if (e.key === 'F2') {
                e.preventDefault();
                const barcodeInput = document.getElementById('dashBarcodeInput') || document.getElementById('globalDesktopBarcodeInput');
                if (barcodeInput) {
                    barcodeInput.focus();
                    barcodeInput.select();
                }
            }
        });

        // Global Real-time Live Clock matching User's Computer Clock
        function updateAppLiveClock() {
            const now = new Date();
            const year = now.getFullYear();
            const month = String(now.getMonth() + 1).padStart(2, '0');
            const day = String(now.getDate()).padStart(2, '0');
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');

            const dateStr = `${year}-${month}-${day}`;
            const timeStr = `${hours}:${minutes}:${seconds}`;

            document.querySelectorAll('.app-live-date, #dashLiveDate').forEach(el => el.textContent = dateStr);
            document.querySelectorAll('.app-live-clock, #dashLiveClock').forEach(el => el.textContent = timeStr);
        }
        updateAppLiveClock();
        setInterval(updateAppLiveClock, 1000);

        // Global Kurdish Form Validation (replaces browser English "Please fill out this field.")
        (function() {
            let lastInvalidFocusTime = 0;

            function getKurdishValidationMessage(el) {
                if (el.dataset && el.dataset.kurdishError) {
                    return el.dataset.kurdishError;
                }
                const v = el.validity;
                if (v.valueMissing) {
                    if (el.tagName === 'SELECT') return 'تکایە یەکێک لە بژاردەکان هەڵبژێرە';
                    if (el.type === 'checkbox' || el.type === 'radio') return 'تکایە ئەم بژاردەیە دیاری بکە';
                    return 'تکایە ئەم خانەیە پڕ بکەرەوە، نابێت بەتاڵ بێت';
                }
                if (v.typeMismatch) {
                    if (el.type === 'email') return 'تکایە ناونیشانی ئیمەیڵ بە دروستی بنووسە';
                    return 'تکایە شێوازی نووسینەکە بە دروستی بنووسە';
                }
                if (v.tooShort) return `تکایە لانیکەم ${el.minLength} پیت یان ژمارە بنووسە`;
                if (v.rangeUnderflow) return `تکایە ژمارەیەک بنووسە کە کەمتر نەبێت لە ${el.min}`;
                if (v.rangeOverflow) return `تکایە ژمارەیەک بنووسە کە زیاتر نەبێت لە ${el.max}`;
                if (v.patternMismatch) return 'تکایە زانیارییەکە بە شێوەی دروست بنووسە';
                return 'تکایە ئەم خانەیە بە دروستی پڕ بکەرەوە';
            }

            function clearValidationUI(el) {
                el.classList.remove('!border-rose-500', 'ring-2', 'ring-rose-500/40');
                const parent = el.parentElement;
                if (parent) {
                    const existing = parent.querySelector(':scope > .kurdish-validation-msg');
                    if (existing) existing.remove();
                }
                const next = el.nextElementSibling;
                if (next && next.classList.contains('kurdish-validation-msg')) {
                    next.remove();
                }
            }

            document.addEventListener('invalid', function(e) {
                const el = e.target;
                if (!el || !el.matches('input, select, textarea')) return;

                // Suppress browser's default English popup
                e.preventDefault();

                clearValidationUI(el);
                el.classList.add('!border-rose-500', 'ring-2', 'ring-rose-500/40');

                const msg = getKurdishValidationMessage(el);
                const badge = document.createElement('div');
                badge.className = 'kurdish-validation-msg mt-1.5 px-2.5 py-1.5 rounded-lg bg-rose-950/90 border border-rose-500/70 text-rose-200 text-[11px] font-bold flex items-center gap-1.5 shadow-lg animate-pulse';
                badge.innerHTML = '<i class="fa-solid fa-triangle-exclamation text-rose-600 shrink-0"></i><span></span>';
                badge.querySelector('span').textContent = msg;

                el.insertAdjacentElement('afterend', badge);

                const now = Date.now();
                if (now - lastInvalidFocusTime > 120) {
                    lastInvalidFocusTime = now;
                    el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    setTimeout(() => el.focus({ preventScroll: true }), 150);
                }
            }, true);

            ['input', 'change'].forEach(evt => {
                document.addEventListener(evt, function(e) {
                    const el = e.target;
                    if (el && el.matches && el.matches('input, select, textarea')) {
                        if (el.checkValidity()) {
                            clearValidationUI(el);
                        }
                    }
                }, true);
            });
        })();

        // Session & CSRF Keep-Alive (refreshes token every 15 min & when tab regains focus to prevent 419 Page Expired)
        (function() {
            const refreshCsrfToken = () => {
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

            setInterval(refreshCsrfToken, 15 * 60 * 1000);
            document.addEventListener('visibilitychange', function() {
                if (document.visibilityState === 'visible') {
                    refreshCsrfToken();
                }
            });
        })();
    </script>

    <!-- Global Delete Password Confirmation Modal -->
    <div id="globalDeletePasswordModal" class="hidden fixed inset-0 z-[9999] bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4" dir="rtl">
        <div class="w-full max-w-md bg-white border-2 border-rose-500/50 rounded-2xl shadow-2xl overflow-hidden">
            <div class="px-5 py-3.5 bg-rose-50 border-b border-rose-200 flex items-center justify-between">
                <div class="flex items-center gap-2.5 text-rose-800 font-black text-sm">
                    <span class="w-8 h-8 rounded-xl bg-rose-600 text-white flex items-center justify-center">
                        <i class="fa-solid fa-lock"></i>
                    </span>
                    <span>دڵنیابوونەوە لە سڕینەوە بە پاسۆرد</span>
                </div>
                <button type="button" id="deletePwdCancelTop" class="text-slate-500 hover:text-rose-600 text-base">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div class="p-5 space-y-4">
                <p class="text-xs font-bold text-slate-700 leading-relaxed">
                    بۆ ئەنجامدانی ئەم سڕینەوەیە، تکایە <strong class="text-rose-700">پاسۆردی سڕینەوە</strong> بنووسە:
                </p>
                <div>
                    <input type="password" id="globalDeletePasswordInput"
                           placeholder="پاسۆردی سڕینەوە بنووسە..."
                           autocomplete="current-password"
                           class="w-full bg-slate-50 border-2 border-slate-300 focus:border-rose-500 rounded-xl px-3.5 py-2.5 text-sm font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-rose-500/20">
                    <p id="globalDeletePasswordError" class="hidden text-xs font-bold text-rose-600 mt-1.5"></p>
                </div>
                <div class="flex items-center justify-end gap-2 pt-1">
                    <button type="button" id="deletePwdCancelBtn" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition">
                        پاشگەزبوونەوە
                    </button>
                    <button type="button" id="deletePwdConfirmBtn" class="px-5 py-2 bg-rose-600 hover:bg-rose-500 text-white rounded-xl text-xs font-black shadow-lg shadow-rose-600/25 transition flex items-center gap-1.5">
                        <i class="fa-solid fa-trash-can"></i>
                        <span>دڵنیاکردنەوە و سڕینەوە</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function() {
            const modal = document.getElementById('globalDeletePasswordModal');
            const input = document.getElementById('globalDeletePasswordInput');
            const errBox = document.getElementById('globalDeletePasswordError');
            const confirmBtn = document.getElementById('deletePwdConfirmBtn');
            const cancelBtn = document.getElementById('deletePwdCancelBtn');
            const cancelTop = document.getElementById('deletePwdCancelTop');

            let pendingResolver = null;

            function closeModal(value) {
                modal.classList.add('hidden');
                errBox.classList.add('hidden');
                errBox.textContent = '';
                const r = pendingResolver;
                pendingResolver = null;
                if (r) r(value);
            }

            window.requestDeletePassword = function() {
                return new Promise(resolve => {
                    pendingResolver = resolve;
                    input.value = '';
                    errBox.classList.add('hidden');
                    modal.classList.remove('hidden');
                    setTimeout(() => input.focus(), 30);
                });
            };

            function submitPassword() {
                const pwd = (input.value || '').trim();
                if (!pwd) {
                    errBox.textContent = 'تکایە پاسۆردی سڕینەوە بنووسە!';
                    errBox.classList.remove('hidden');
                    input.focus();
                    return;
                }
                closeModal(pwd);
            }

            confirmBtn?.addEventListener('click', submitPassword);
            cancelBtn?.addEventListener('click', () => closeModal(null));
            cancelTop?.addEventListener('click', () => closeModal(null));
            input?.addEventListener('keydown', e => {
                if (e.key === 'Enter') { e.preventDefault(); submitPassword(); }
                if (e.key === 'Escape') { closeModal(null); }
            });
            modal?.addEventListener('click', e => {
                if (e.target === modal) closeModal(null);
            });

            // Intercept HTML DELETE forms globally (except IP unblock)
            document.addEventListener('submit', function(e) {
                const form = e.target;
                if (!(form instanceof HTMLFormElement)) return;
                const methodInput = form.querySelector('input[name="_method"]');
                if (!methodInput || String(methodInput.value).toUpperCase() !== 'DELETE') return;
                const action = form.getAttribute('action') || '';
                if (action.includes('/security/unblock-ip/')) return;
                if (form.dataset.deletePwdVerified === '1') {
                    delete form.dataset.deletePwdVerified;
                    return;
                }

                e.preventDefault();
                e.stopImmediatePropagation();

                window.requestDeletePassword().then(pwd => {
                    if (!pwd) return;
                    let pwdInput = form.querySelector('input[name="delete_password"]');
                    if (!pwdInput) {
                        pwdInput = document.createElement('input');
                        pwdInput.type = 'hidden';
                        pwdInput.name = 'delete_password';
                        form.appendChild(pwdInput);
                    }
                    pwdInput.value = pwd;
                    form.dataset.deletePwdVerified = '1';
                    form.submit();
                });
            }, true);

            // Intercept fetch DELETE calls targeting lookup/settings endpoints
            const origFetch = window.fetch;
            window.fetch = function(resource, options) {
                const method = String((options && options.method) || 'GET').toUpperCase();
                const url = typeof resource === 'string' ? resource : (resource && resource.url) || '';
                const needsPwd = method === 'DELETE' && (url.includes('/lookup/') || url.includes('/settings/lookups/'));
                if (!needsPwd) return origFetch.apply(this, arguments);

                const headers = new Headers((options && options.headers) || {});
                if (headers.get('X-Delete-Password')) {
                    return origFetch.apply(this, arguments);
                }

                return window.requestDeletePassword().then(pwd => {
                    if (!pwd) {
                        return new Response(JSON.stringify({ success: false, message: 'سڕینەوە هەڵوەشێنرایەوە.' }), {
                            status: 499,
                            headers: { 'Content-Type': 'application/json' }
                        });
                    }
                    headers.set('X-Delete-Password', pwd);
                    const nextOpts = Object.assign({}, options || {}, { headers });
                    return origFetch.call(this, resource, nextOpts);
                });
            };
        })();
    </script>
</body>
</html>
