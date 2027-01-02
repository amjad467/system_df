@extends('layouts.app')

@section('content')
@php
    $historyDataByUser = [];
    foreach ($users as $u) {
        $historyDataByUser[$u->id] = [
            'id' => $u->id,
            'name' => $u->name,
            'user_login' => $u->user_login,
            'current_role_label' => \App\Models\UserRoleHistory::roleLabel($u->role),
            'work_stats' => $userWorkStats[$u->id] ?? [],
            'transfers' => $u->roleHistories->map(function ($h) {
                return [
                    'from_label' => \App\Models\UserRoleHistory::roleLabel($h->from_role),
                    'to_label' => \App\Models\UserRoleHistory::roleLabel($h->to_role),
                    'changed_by' => $h->changed_by ?: 'سیستەم',
                    'note' => $h->note,
                    'changed_at' => $h->changed_at ? $h->changed_at->format('Y-m-d H:i') : ($h->created_at ? $h->created_at->format('Y-m-d H:i') : '-'),
                ];
            })->values()->all(),
        ];
    }
@endphp

<div class="max-w-7xl mx-auto space-y-5"
     x-data="{
        showUserModal: false,
        newUserRole: 'data_entry',
        showEditModal: false,
        showHistoryModal: false,
        historyUser: { id: '', name: '', user_login: '', current_role_label: '', work_stats: {}, transfers: [] },
        editingUser: { id: '', name: '', user_login: '', email: '', role: '', original_role: '', traffic_directorate_id: '' },
        searchQuery: '',
        statusFilter: 'all',
        openGroups: {},
        allHistory: @js($historyDataByUser),
        toggleGroup(role) {
            this.openGroups[role] = !this.openGroups[role];
        },
        expandAll() {
            @foreach($sectionGroups as $g)
                this.openGroups['{{ $g['role'] }}'] = true;
            @endforeach
        },
        collapseAll() {
            @foreach($sectionGroups as $g)
                this.openGroups['{{ $g['role'] }}'] = false;
            @endforeach
        },
        matchesUser(searchBlob, isActive) {
            if (this.statusFilter === 'active' && !isActive) return false;
            if (this.statusFilter === 'inactive' && isActive) return false;
            const q = this.searchQuery.trim().toLowerCase();
            if (!q) return true;
            return searchBlob.toLowerCase().includes(q);
        },
        isGroupOpen(role, matchCount) {
            if (this.searchQuery.trim() !== '' || this.statusFilter !== 'all') {
                return matchCount > 0;
            }
            return !!this.openGroups[role];
        },
        openHistory(userId) {
            if (this.allHistory[userId]) {
                this.historyUser = this.allHistory[userId];
                this.showHistoryModal = true;
            }
        }
     }">

    <!-- Header -->
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-2xl font-black text-slate-900 flex items-center gap-2">
                <i class="fa-solid fa-users-gear text-indigo-600"></i>
                <span>بەڕێوەبردنی ئەکاونتی فەرمانبەران و بەشەکان</span>
            </h2>
            <p class="text-xs text-slate-600 mt-0.5">دروستکردن، گواستنەوەی بەش، مێژووی کار و بەڕێوەبردنی فەرمانبەران بە شێوەی گروپ.</p>
        </div>
        <div class="flex items-center gap-2.5 flex-wrap">
            <a href="{{ route('settings.permissions') }}" class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs sm:text-sm rounded-xl shadow-lg shadow-emerald-600/25 transition flex items-center gap-2">
                <i class="fa-solid fa-shield-halved"></i>
                <span>خشتەی پێرمشنەکان</span>
            </a>
            <button type="button" @click="newUserRole = 'data_entry'; showUserModal = true" class="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs sm:text-sm rounded-xl shadow-lg shadow-indigo-600/25 transition flex items-center gap-2">
                <i class="fa-solid fa-user-plus"></i>
                <span>دروستکردنی فەرمانبەری نوێ</span>
            </button>
        </div>
    </div>

    <!-- Top Global Search & Filter Bar -->
    <div class="bg-white border border-slate-300 rounded-2xl p-3.5 sm:p-4 shadow-xl space-y-3">
        <div class="flex flex-col lg:flex-row items-stretch lg:items-center gap-3">
            <!-- Global Search Input -->
            <div class="relative flex-1">
                <i class="fa-solid fa-magnifying-glass absolute right-3.5 top-1/2 -translate-y-1/2 text-sky-600 text-sm"></i>
                <input type="text"
                       x-model="searchQuery"
                       placeholder="گەڕان لە هەموو بەشەکاندا بە ناوی فەرمانبەر، یوزەرنەیم، ئیمەیڵ، یان بەڕێوەبەرایەتی..."
                       class="w-full bg-slate-50 border border-slate-300 focus:border-sky-500 rounded-xl pr-10 pl-10 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500/20">
                <button type="button" x-show="searchQuery.length > 0" @click="searchQuery = ''" x-cloak
                        class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-600 hover:text-slate-900 text-xs">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- Status Filters + Expand/Collapse -->
            <div class="flex items-center flex-wrap gap-2 justify-between lg:justify-end">
                <div class="inline-flex rounded-xl bg-slate-50 p-1 border border-slate-200 text-xs font-bold">
                    <button type="button" @click="statusFilter = 'all'"
                            :class="statusFilter === 'all' ? 'bg-indigo-600 text-white shadow' : 'text-slate-700 hover:text-sky-700'"
                            class="px-3 py-1.5 rounded-lg transition">
                        هەموو ({{ $users->count() }})
                    </button>
                    <button type="button" @click="statusFilter = 'active'"
                            :class="statusFilter === 'active' ? 'bg-emerald-600 text-white shadow' : 'text-slate-700 hover:text-sky-700'"
                            class="px-3 py-1.5 rounded-lg transition">
                        چالاک ({{ $users->where('is_active', true)->count() }})
                    </button>
                    <button type="button" @click="statusFilter = 'inactive'"
                            :class="statusFilter === 'inactive' ? 'bg-rose-600 text-white shadow' : 'text-slate-700 hover:text-sky-700'"
                            class="px-3 py-1.5 rounded-lg transition">
                        ڕاگیراو ({{ $users->where('is_active', false)->count() }})
                    </button>
                </div>

                <div class="flex items-center gap-1.5 text-xs">
                    <button type="button" @click="expandAll()" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-800 border border-slate-300 rounded-xl font-bold transition flex items-center gap-1.5">
                        <i class="fa-solid fa-angles-down text-sky-600 text-[11px]"></i>
                        <span>کردنەوەی هەمووی</span>
                    </button>
                    <button type="button" @click="collapseAll()" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-900 border border-slate-300 rounded-xl font-bold transition flex items-center gap-1.5">
                        <i class="fa-solid fa-angles-up text-slate-600 text-[11px]"></i>
                        <span>داخستنی هەمووی</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Department / Section Groups -->
    <div class="space-y-3">
        @foreach($sectionGroups as $group)
            @php
                $color = $group['color'];
                $groupUsersJson = $group['users']->map(function ($u) use ($group) {
                    $blob = implode(' ', [
                        $u->name,
                        $u->user_login,
                        $u->email,
                        $u->trafficDirectorate->name_kurdish ?? 'گشتی',
                        $group['title'],
                    ]);
                    return [
                        'id' => $u->id,
                        'blob' => $blob,
                        'is_active' => (bool)$u->is_active,
                    ];
                })->values();
            @endphp

            <div class="bg-white border border-slate-300 rounded-2xl shadow-lg overflow-hidden transition"
                 x-data="{
                    groupUsers: @js($groupUsersJson),
                    get matchCount() {
                        return this.groupUsers.filter(u => matchesUser(u.blob, u.is_active)).length;
                    }
                 }"
                 x-show="(searchQuery.trim() === '' && statusFilter === 'all') || matchCount > 0">

                <!-- Group Header (Clickable Accordion) -->
                <div @click="toggleGroup('{{ $group['role'] }}')"
                     class="px-4 py-3.5 bg-slate-50/70 hover:bg-slate-100/70 border-b border-slate-200 flex flex-wrap items-center justify-between gap-3 cursor-pointer select-none transition">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-{{ $color }}-500/15 border border-{{ $color }}-500/35 text-{{ $color }}-400 flex items-center justify-center text-base shrink-0">
                            <i class="{{ $group['icon'] }}"></i>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-sm sm:text-base font-black text-slate-900 truncate">{{ $group['title'] }}</h3>
                            <div class="flex items-center gap-2 text-[11px] text-slate-600 mt-0.5">
                                <span>کۆی فەرمانبەر: <strong class="text-slate-800">{{ $group['total'] }}</strong></span>
                                <span class="text-slate-600">•</span>
                                <span class="text-emerald-600 font-bold">چالاک: {{ $group['active_count'] }}</span>
                                @if($group['inactive_count'] > 0)
                                    <span class="text-slate-600">•</span>
                                    <span class="text-rose-600 font-bold">ڕاگیراو: {{ $group['inactive_count'] }}</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <span x-show="searchQuery.trim() !== '' || statusFilter !== 'all'" x-cloak
                              class="px-2.5 py-1 rounded-lg bg-sky-100 text-sky-800 border border-sky-500/30 text-xs font-black">
                            دۆزراوە: <span x-text="matchCount"></span>
                        </span>

                        <button type="button"
                                @click.stop="newUserRole = '{{ $group['role'] }}'; showUserModal = true"
                                class="px-3 py-1.5 bg-{{ $color }}-600/20 hover:bg-{{ $color }}-600 text-{{ $color }}-300 hover:text-slate-900 border border-{{ $color }}-500/40 rounded-xl text-xs font-bold transition flex items-center gap-1.5">
                            <i class="fa-solid fa-plus text-[10px]"></i>
                            <span class="hidden sm:inline">زیادکردن بۆ ئەم بەشە</span>
                        </button>

                        <span class="w-8 h-8 rounded-lg bg-slate-100 border border-slate-300 text-slate-700 flex items-center justify-center transition-transform duration-200"
                              :class="isGroupOpen('{{ $group['role'] }}', matchCount) ? 'rotate-180 bg-indigo-600/30 text-indigo-800 border-indigo-500/40' : ''">
                            <i class="fa-solid fa-chevron-down text-xs"></i>
                        </span>
                    </div>
                </div>

                <!-- Group Users Table -->
                <div x-show="isGroupOpen('{{ $group['role'] }}', matchCount)" x-cloak class="overflow-x-auto">
                    @if($group['users']->count() === 0)
                        <div class="p-6 text-center text-xs text-slate-600">
                            هیچ فەرمانبەرێک لەم بەشەدا تۆمارنەکراوە.
                        </div>
                    @else
                        <table class="w-full text-right text-sm text-slate-800">
                            <thead class="bg-slate-50/60 text-slate-600 text-[11px] uppercase border-b border-slate-200">
                                <tr>
                                    <th class="p-3">#</th>
                                    <th class="p-3">ناوی فەرمانبەر</th>
                                    <th class="p-3">ناوی لۆگین</th>
                                    <th class="p-3">ئیمەیڵ</th>
                                    <th class="p-3">بەڕێوەبەرایەتی</th>
                                    <th class="p-3 text-center">باری ئەکاونت</th>
                                    <th class="p-3 text-center">کردارەکان</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200">
                                @foreach($group['users'] as $user)
                                    @php
                                        $searchBlob = implode(' ', [
                                            $user->name,
                                            $user->user_login,
                                            $user->email,
                                            $user->trafficDirectorate->name_kurdish ?? 'گشتی',
                                            $group['title'],
                                        ]);
                                        $transferCount = $user->roleHistories->whereNotNull('from_role')->count();
                                    @endphp
                                    <tr x-show="matchesUser(@js($searchBlob), {{ $user->is_active ? 'true' : 'false' }})"
                                        class="hover:bg-slate-100/45 transition">
                                        <td class="p-3 font-mono text-xs text-slate-500">{{ $user->id }}</td>
                                        <td class="p-3">
                                            <div class="font-bold text-slate-900">{{ $user->name }}</div>
                                            <div class="flex items-center gap-1.5 flex-wrap mt-0.5">
                                                @if(!empty($user->custom_permissions))
                                                    <span class="text-[10px] text-amber-700 bg-amber-500/10 border border-amber-500/30 px-1.5 py-0.5 rounded">
                                                        <i class="fa-solid fa-sliders"></i> پێرمشنی تایبەت
                                                    </span>
                                                @endif
                                                @if($transferCount > 0)
                                                    <button type="button" @click="openHistory({{ $user->id }})"
                                                            class="text-[10px] text-sky-800 bg-sky-500/10 hover:bg-sky-100 border border-sky-500/30 px-1.5 py-0.5 rounded font-bold transition">
                                                        <i class="fa-solid fa-clock-rotate-left"></i> گواستنەوەی بەش ({{ $transferCount }})
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="p-3 font-mono text-xs text-sky-600 font-semibold">{{ $user->user_login ?? '-' }}</td>
                                        <td class="p-3 font-mono text-xs text-slate-700" dir="ltr">{{ $user->email }}</td>
                                        <td class="p-3 text-xs text-slate-600">{{ $user->trafficDirectorate->name_kurdish ?? 'گشتی' }}</td>
                                        <td class="p-3 text-center">
                                            @if($user->is_active)
                                                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-500/10 text-emerald-700 border border-emerald-500/20">چالاکە</span>
                                            @else
                                                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-rose-500/10 text-rose-700 border border-rose-500/20">ڕاگیراوە</span>
                                            @endif
                                        </td>
                                        <td class="p-3 text-center">
                                            <div class="flex items-center justify-center gap-1.5 flex-wrap">
                                                <button type="button" @click="openHistory({{ $user->id }})"
                                                        class="px-2.5 py-1 bg-sky-600/20 hover:bg-sky-600 text-sky-300 hover:text-white border border-sky-500/30 text-xs font-bold rounded-lg transition flex items-center gap-1"
                                                        title="مێژووی کار و گواستنەوەی بەشەکان">
                                                    <i class="fa-solid fa-clock-rotate-left text-[11px]"></i> مێژوو
                                                </button>
                                                <a href="{{ route('settings.permissions', ['user_id' => $user->id, 'tab' => 'user']) }}"
                                                   class="px-2.5 py-1 bg-indigo-600/20 hover:bg-indigo-600 text-indigo-300 hover:text-white border border-indigo-500/30 text-xs font-bold rounded-lg transition flex items-center gap-1"
                                                   title="ڕێکخستنی دەسەڵاتە تایبەتەکان">
                                                    <i class="fa-solid fa-shield-halved text-[11px]"></i> پێرمشن
                                                </a>
                                                <button type="button"
                                                        @click="editingUser = { id: {{ $user->id }}, name: @js($user->name), user_login: @js($user->user_login), email: @js($user->email), role: @js($user->role), original_role: @js($user->role), traffic_directorate_id: @js((string)($user->traffic_directorate_id ?? '')) }; showEditModal = true;"
                                                        class="px-2.5 py-1 bg-amber-600 hover:bg-amber-500 text-white text-xs font-bold rounded-lg transition flex items-center gap-1">
                                                    <i class="fa-solid fa-user-pen"></i> دەستکاری
                                                </button>
                                                <form action="{{ route('users.toggle', $user->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit" class="px-2.5 py-1 {{ $user->is_active ? 'bg-rose-700/80 hover:bg-rose-600 text-white' : 'bg-emerald-700/80 hover:bg-emerald-600 text-white' }} text-xs font-semibold rounded-lg transition">
                                                        {{ $user->is_active ? 'ڕاگرتن' : 'چالاککردن' }}
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <!-- Create User Modal (Academic & Executive Design) -->
    <div x-show="showUserModal" x-cloak x-transition.opacity.duration.200ms
         class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div x-data="{ showCreatePass: false }"
             @click.away="showUserModal = false"
             class="bg-white border border-slate-200 rounded-3xl max-w-xl w-full overflow-hidden shadow-2xl max-h-[92vh] flex flex-col">

            <!-- Academic Top Header -->
            <div class="bg-gradient-to-l from-slate-900 via-sky-950 to-slate-900 text-white px-6 py-4 flex items-center justify-between gap-3 shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-white/10 border border-amber-300/30 flex items-center justify-center text-amber-300 shadow-inner shrink-0">
                        <i class="fa-solid fa-user-plus text-base"></i>
                    </div>
                    <div>
                        <h3 class="text-base sm:text-lg font-black leading-tight">تۆمارکردنی فەرمانبەری نوێ</h3>
                        <p class="text-[11px] text-sky-200/90 font-semibold">بەڕێوەبەرایەتی گومرگی سلێمانی • دروستکردنی ئەکاونتی فەرمی</p>
                    </div>
                </div>
                <button type="button" @click="showUserModal = false"
                        class="w-8 h-8 rounded-xl bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition cursor-pointer shrink-0">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>

            <!-- Form Body -->
            <form action="{{ route('users.store') }}" method="POST" autocomplete="off" class="p-6 space-y-5 overflow-y-auto">
                @csrf

                <!-- Section 1: Personal & Login Identity -->
                <div class="space-y-3.5">
                    <div class="text-[11px] font-black text-sky-800 flex items-center gap-1.5 border-b border-slate-200 pb-1.5">
                        <i class="fa-solid fa-id-card text-sky-600"></i>
                        <span>١. ناسنامە و زانیاری چوونەژوورەوە</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-xs font-black text-slate-700 mb-1.5">ناوى ته‌واوى فه‌رمانبه‌ر <span class="text-rose-600">*</span></label>
                            <div class="relative">
                                <input type="text" name="name" required placeholder="امجد صالح" autocomplete="off"
                                       class="w-full h-11 bg-slate-50 border border-slate-300 rounded-xl pr-9 pl-3 text-sm font-semibold text-slate-900 placeholder-slate-400 focus:bg-white focus:border-sky-600 focus:ring-4 focus:ring-sky-500/15 focus:outline-none transition">
                                <i class="fa-solid fa-user absolute right-3 top-3.5 text-slate-400 text-xs pointer-events-none"></i>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-black text-slate-700 mb-1.5">ناوی لۆگین (Username) <span class="text-rose-600">*</span></label>
                            <div class="relative">
                                <input type="text" name="user_login" required placeholder="نموونە: amjad2027" dir="ltr" autocomplete="off" autocapitalize="none" spellcheck="false"
                                       class="w-full h-11 bg-slate-50 border border-slate-300 rounded-xl pr-9 pl-3 text-sm font-mono font-bold text-slate-900 placeholder-slate-400 focus:bg-white focus:border-sky-600 focus:ring-4 focus:ring-sky-500/15 focus:outline-none transition">
                                <i class="fa-solid fa-at absolute right-3 top-3.5 text-slate-400 text-xs pointer-events-none"></i>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-black text-slate-700 mb-1.5">وشەی تێپەڕ (کەمترین ٦ پیت یان ژمارە) <span class="text-rose-600">*</span></label>
                        <div class="relative">
                            <input :type="showCreatePass ? 'text' : 'password'" name="password" required minlength="6" placeholder="••••••••" dir="ltr" autocomplete="new-password"
                                   class="w-full h-11 bg-slate-50 border border-slate-300 rounded-xl pr-9 pl-10 text-sm font-mono font-bold text-slate-900 placeholder-slate-400 focus:bg-white focus:border-sky-600 focus:ring-4 focus:ring-sky-500/15 focus:outline-none transition">
                            <i class="fa-solid fa-lock absolute right-3 top-3.5 text-slate-400 text-xs pointer-events-none"></i>
                            <button type="button" @click="showCreatePass = !showCreatePass"
                                    class="absolute left-2.5 top-2 w-7 h-7 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-200/70 flex items-center justify-center transition cursor-pointer">
                                <i class="fa-solid text-xs" :class="showCreatePass ? 'fa-eye-slash' : 'fa-eye'"></i>
                            </button>
                        </div>
                        <p class="text-[10px] text-slate-500 mt-1 flex items-center gap-1">
                            <i class="fa-solid fa-circle-info text-sky-600"></i>
                            <span>وشەی تێپەڕ نابێت لە ٦ پیت یان ژمارە کەمتر بێت.</span>
                        </p>
                    </div>
                </div>

                <!-- Section 2: Role & Directorate -->
                <div class="space-y-3.5">
                    <div class="text-[11px] font-black text-sky-800 flex items-center gap-1.5 border-b border-slate-200 pb-1.5">
                        <i class="fa-solid fa-sitemap text-sky-600"></i>
                        <span>٢. دەسەڵات و شوێنی کارکردن</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-xs font-black text-slate-700 mb-1.5">بەش / دەسەڵاتی کارکردن <span class="text-rose-600">*</span></label>
                            <select name="role" x-model="newUserRole" required
                                    class="w-full h-11 bg-slate-50 border border-slate-300 rounded-xl px-3 text-xs sm:text-sm font-bold text-slate-900 focus:bg-white focus:border-sky-600 focus:ring-4 focus:ring-sky-500/15 focus:outline-none cursor-pointer transition">
                                <option value="data_entry">١. کارمەندی داتا ئەنتەری (Step 1)</option>
                                <option value="inspector">٢. ئەندازیار / کەشف و تەخمین (Step 2)</option>
                                <option value="auditor">٣. کارمەندی وردبینی (Step 3)</option>
                                <option value="cashier">٤. ژمێریار / وەسڵبڕ (Step 4)</option>
                                <option value="booklet">٥. بەشی دەفتەر (Step 5)</option>
                                <option value="archiver">٦. کارمەندی ئەرشیف و سەپمیت (Step 6)</option>
                                <option value="legal">فەرمانبەری یاسایی (بەڵێننامە)</option>
                                <option value="admin">سەرپەرشتیار / کارگێڕی (Admin)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-black text-slate-700 mb-1.5">بەڕێوەبەرایەتی</label>
                            <input type="hidden" name="traffic_directorate_id" value="">
                            <div class="w-full h-11 bg-sky-50/70 border border-sky-200 rounded-xl px-3 text-xs sm:text-sm font-black text-sky-900 flex items-center gap-2">
                                <i class="fa-solid fa-building-shield text-sky-600"></i>
                                <span class="truncate">بەڕێوەبەرایەتی گومرگی سلێمانی</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Buttons -->
                <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-200">
                    <button type="button" @click="showUserModal = false"
                            class="h-11 px-5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl border border-slate-300 transition cursor-pointer">
                        پاشگەزبوونەوە
                    </button>
                    <button type="submit"
                            class="h-11 px-6 bg-gradient-to-r from-slate-900 via-sky-900 to-indigo-900 hover:from-sky-800 hover:to-indigo-800 text-white text-xs sm:text-sm font-black rounded-xl shadow-lg shadow-slate-900/20 transition flex items-center gap-2 cursor-pointer active:scale-[0.98]">
                        <i class="fa-solid fa-check-circle"></i>
                        <span>تۆمارکردنی فەرمانبەر</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit User & Transfer Modal -->
    <div x-show="showEditModal" x-cloak x-transition.opacity.duration.200ms
         class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div @click.away="showEditModal = false"
             class="bg-white border border-slate-200 rounded-3xl max-w-xl w-full overflow-hidden shadow-2xl max-h-[92vh] flex flex-col">
            <div class="bg-gradient-to-l from-slate-900 via-sky-950 to-slate-900 text-white px-6 py-4 flex items-center justify-between gap-3 shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-white/10 border border-amber-300/30 flex items-center justify-center text-amber-300 shadow-inner shrink-0">
                        <i class="fa-solid fa-user-pen text-base"></i>
                    </div>
                    <div>
                        <h3 class="text-base sm:text-lg font-black leading-tight">دەستکاریکردنی فەرمانبەر و گواستنەوەی بەش</h3>
                        <p class="text-[11px] text-sky-200/90 font-semibold">نوێکردنەوەی زانیاری، دەسەڵات یان وشەی تێپەڕ</p>
                    </div>
                </div>
                <button type="button" @click="showEditModal = false"
                        class="w-8 h-8 rounded-xl bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition cursor-pointer shrink-0">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>

            <form :action="'/users/' + editingUser.id" method="POST" class="p-6 space-y-4 overflow-y-auto">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label class="block text-xs font-black text-slate-700 mb-1.5">ناوى ته‌واوى فه‌رمانبه‌ر <span class="text-rose-600">*</span></label>
                        <input type="text" name="name" x-model="editingUser.name" required
                               class="w-full h-11 bg-slate-50 border border-slate-300 rounded-xl px-3 text-sm font-semibold text-slate-900 focus:bg-white focus:border-sky-600 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-black text-slate-700 mb-1.5">ناوی لۆگین (Username)</label>
                        <input type="text" name="user_login" x-model="editingUser.user_login" dir="ltr"
                               class="w-full h-11 bg-slate-50 border border-slate-300 rounded-xl px-3 text-sm font-mono font-bold text-slate-900 focus:bg-white focus:border-sky-600 focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label class="block text-xs font-black text-slate-700 mb-1.5">بەش / دەسەڵاتی کارکردن <span class="text-rose-600">*</span></label>
                        <select name="role" x-model="editingUser.role" required
                                class="w-full h-11 bg-slate-50 border border-slate-300 rounded-xl px-3 text-xs sm:text-sm font-bold text-slate-900 focus:bg-white focus:border-sky-600 focus:outline-none cursor-pointer">
                            <option value="data_entry">١. کارمەندی داتا ئەنتەری (Step 1)</option>
                            <option value="inspector">٢. ئەندازیار / کەشف و تەخمین (Step 2)</option>
                            <option value="auditor">٣. کارمەندی وردبینی (Step 3)</option>
                            <option value="cashier">٤. ژمێریار / وەسڵبڕ (Step 4)</option>
                            <option value="booklet">٥. بەشی دەفتەر (Step 5)</option>
                            <option value="archiver">٦. کارمەندی ئەرشیف و سەپمیت (Step 6)</option>
                            <option value="legal">فەرمانبەری یاسایی (بەڵێننامە)</option>
                            <option value="admin">سەرپەرشتیار / کارگێڕی (Admin)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-black text-slate-700 mb-1.5">بەڕێوەبەرایەتی</label>
                        <input type="hidden" name="traffic_directorate_id" value="">
                        <div class="w-full h-11 bg-sky-50/70 border border-sky-200 rounded-xl px-3 text-xs sm:text-sm font-black text-sky-900 flex items-center gap-2">
                            <i class="fa-solid fa-building-shield text-sky-600"></i>
                            <span class="truncate">بەڕێوەبەرایەتی گومرگی سلێمانی</span>
                        </div>
                    </div>
                </div>

                <!-- Role Transfer Options (Appears automatically when changing section/role) -->
                <div x-show="editingUser.role && editingUser.original_role && editingUser.role !== editingUser.original_role" x-cloak
                     class="bg-sky-50 border border-sky-500/40 rounded-xl p-3.5 space-y-2.5">
                    <div class="text-xs font-black text-sky-700 flex items-center gap-1.5">
                        <i class="fa-solid fa-right-left"></i>
                        <span>تۆمارکردنی گواستنەوەی بەش لە مێژوودا</span>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">هۆکار یان ژمارەی فەرمانی گواستنەوە (ئارەزوومەندانە)</label>
                        <input type="text" name="transfer_note" placeholder="نمونە: فەرمانی کارگێڕی ژمارە ..." class="w-full bg-white border border-slate-300 rounded-xl px-3 py-2 text-xs text-slate-900">
                    </div>
                    <label class="flex items-center gap-2 text-xs text-amber-700 font-bold cursor-pointer">
                        <input type="checkbox" name="reset_custom_permissions" value="1" checked class="rounded border-slate-600 text-amber-500">
                        <span>پاککردنەوەی پێرمشنە تایبەتە کۆنەکان (تا دەسەڵاتی بەشی پێشوو نەمێنێتەوە)</span>
                    </label>
                </div>

                <!-- Password Reset Field -->
                <div class="bg-slate-50 p-4 rounded-2xl border border-slate-200 space-y-2">
                    <label class="block text-xs font-black text-amber-700">گۆڕینی وشەی تێپەڕ (ئارەزوومەندانە — کەمترین ٦ پیت)</label>
                    <input type="password" name="password" minlength="6" autocomplete="new-password" placeholder="پاسوۆردی نوێ بنووسە ئەگەر دەتەوێت بیگۆڕیت..." dir="ltr" class="w-full h-11 bg-white border border-slate-300 rounded-xl px-3 text-sm text-slate-900 font-mono">
                    <span class="text-[11px] text-slate-600 block">ئەگەر بە بەتاڵی جێی بهێڵیت، پاسوۆردە کۆنەکەی دەمێنێتەوە.</span>
                </div>

                <div class="flex justify-end space-x-2 space-x-reverse pt-2">
                    <button type="button" @click="showEditModal = false" class="px-4 py-2 bg-slate-100 text-slate-600 text-xs font-bold rounded-xl">پاشگەزبوونەوە</button>
                    <button type="submit" class="px-5 py-2 bg-amber-600 hover:bg-amber-500 text-white text-xs font-bold rounded-xl shadow-lg">پاشەکەوتکردن</button>
                </div>
            </form>
        </div>
    </div>

    <!-- User Section History & Work Activity Modal -->
    <div x-show="showHistoryModal" x-cloak class="fixed inset-0 bg-slate-50/85 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="bg-white border border-slate-300 rounded-2xl max-w-2xl w-full p-6 space-y-5 shadow-2xl max-h-[90vh] overflow-y-auto" @click.away="showHistoryModal = false">
            <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                <div>
                    <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                        <i class="fa-solid fa-clock-rotate-left text-sky-600"></i>
                        <span>مێژووی بەشەکان و کاری فەرمانبەر</span>
                    </h3>
                    <p class="text-xs text-slate-600 mt-0.5">
                        <strong class="text-slate-900" x-text="historyUser.name"></strong>
                        (<span class="font-mono text-sky-600" x-text="historyUser.user_login"></span>) —
                        <span class="text-emerald-600 font-bold" x-text="historyUser.current_role_label"></span>
                    </p>
                </div>
                <button type="button" @click="showHistoryModal = false" class="text-slate-600 hover:text-slate-900"><i class="fa-solid fa-xmark text-lg"></i></button>
            </div>

            <!-- 1. Work Activity Across Sections -->
            <div class="space-y-2">
                <h4 class="text-xs font-black text-emerald-600 flex items-center gap-1.5">
                    <i class="fa-solid fa-chart-simple"></i>
                    <span>ئەو بەشانەی لە مامەڵەکاندا کاری تێدا کردووە (ژمارەی مامەڵەکان):</span>
                </h4>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 text-xs">
                    <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between">
                        <span class="text-slate-600">١. داتا ئەنتەری</span>
                        <span class="font-mono font-black text-sky-600" x-text="historyUser.work_stats.data_entry ?? 0"></span>
                    </div>
                    <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between">
                        <span class="text-slate-600">٢. کەشف و تەخمین</span>
                        <span class="font-mono font-black text-orange-600" x-text="historyUser.work_stats.inspector ?? 0"></span>
                    </div>
                    <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between">
                        <span class="text-slate-600">٣. وردبینی</span>
                        <span class="font-mono font-black text-purple-600" x-text="historyUser.work_stats.auditor ?? 0"></span>
                    </div>
                    <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between">
                        <span class="text-slate-600">٤. وەسڵ و پارەدان</span>
                        <span class="font-mono font-black text-emerald-600" x-text="historyUser.work_stats.cashier ?? 0"></span>
                    </div>
                    <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between">
                        <span class="text-slate-600">٥. دەفتەر</span>
                        <span class="font-mono font-black text-blue-600" x-text="historyUser.work_stats.booklet ?? 0"></span>
                    </div>
                    <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between">
                        <span class="text-slate-600">٦. ئەرشیف</span>
                        <span class="font-mono font-black text-teal-600" x-text="historyUser.work_stats.archiver ?? 0"></span>
                    </div>
                </div>
            </div>

            <!-- 2. Role Transfer Timeline -->
            <div class="space-y-2">
                <h4 class="text-xs font-black text-sky-600 flex items-center gap-1.5">
                    <i class="fa-solid fa-timeline"></i>
                    <span>مێژووی گواستنەوەی بەشەکان (Timeline):</span>
                </h4>

                <template x-if="!historyUser.transfers || historyUser.transfers.length === 0">
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-600 text-center">
                        هێشتا هیچ گواستنەوەیەکی بەش بۆ ئەم فەرمانبەرە تۆمارنەکراوە (هەر گۆڕانکارییەک لەمەودوا لێرە دەردەکەوێت).
                    </div>
                </template>

                <div class="space-y-2" x-show="historyUser.transfers && historyUser.transfers.length > 0">
                    <template x-for="(item, idx) in historyUser.transfers" :key="idx">
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                            <div class="space-y-1">
                                <div class="flex items-center gap-2 flex-wrap font-bold">
                                    <span class="text-slate-600" x-text="item.from_label"></span>
                                    <i class="fa-solid fa-arrow-left text-sky-600 text-[10px]"></i>
                                    <span class="text-emerald-600 font-black" x-text="item.to_label"></span>
                                </div>
                                <div class="text-[11px] text-slate-600" x-show="item.note">
                                    <i class="fa-regular fa-note-sticky text-amber-600 ml-1"></i>
                                    <span x-text="item.note"></span>
                                </div>
                            </div>
                            <div class="text-left sm:text-left shrink-0 space-y-0.5 text-[11px]">
                                <div class="font-mono text-sky-700 font-bold" x-text="item.changed_at"></div>
                                <div class="text-slate-500">لەلایەن: <span class="text-slate-700 font-bold" x-text="item.changed_by"></span></div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <div class="flex justify-end pt-2 border-t border-slate-200">
                <button type="button" @click="showHistoryModal = false" class="px-5 py-2 bg-slate-100 hover:bg-slate-200 text-white text-xs font-bold rounded-xl transition">داخستن</button>
            </div>
        </div>
    </div>
</div>
@endsection
