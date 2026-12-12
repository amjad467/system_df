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
            <h2 class="text-2xl font-black text-white flex items-center gap-2">
                <i class="fa-solid fa-users-gear text-indigo-400"></i>
                <span>بەڕێوەبردنی ئەکاونتی فەرمانبەران و بەشەکان</span>
            </h2>
            <p class="text-xs text-slate-400 mt-0.5">دروستکردن، گواستنەوەی بەش، مێژووی کار و بەڕێوەبردنی فەرمانبەران بە شێوەی گروپ.</p>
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
    <div class="bg-slate-900/90 border border-slate-700/80 rounded-2xl p-3.5 sm:p-4 shadow-xl space-y-3">
        <div class="flex flex-col lg:flex-row items-stretch lg:items-center gap-3">
            <!-- Global Search Input -->
            <div class="relative flex-1">
                <i class="fa-solid fa-magnifying-glass absolute right-3.5 top-1/2 -translate-y-1/2 text-sky-400 text-sm"></i>
                <input type="text"
                       x-model="searchQuery"
                       placeholder="گەڕان لە هەموو بەشەکاندا بە ناوی فەرمانبەر، یوزەرنەیم، ئیمەیڵ، یان بەڕێوەبەرایەتی..."
                       class="w-full bg-slate-950 border border-slate-700 focus:border-sky-500 rounded-xl pr-10 pl-10 py-2.5 text-sm text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500/20">
                <button type="button" x-show="searchQuery.length > 0" @click="searchQuery = ''" x-cloak
                        class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-white text-xs">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- Status Filters + Expand/Collapse -->
            <div class="flex items-center flex-wrap gap-2 justify-between lg:justify-end">
                <div class="inline-flex rounded-xl bg-slate-950 p-1 border border-slate-800 text-xs font-bold">
                    <button type="button" @click="statusFilter = 'all'"
                            :class="statusFilter === 'all' ? 'bg-indigo-600 text-white shadow' : 'text-slate-400 hover:text-white'"
                            class="px-3 py-1.5 rounded-lg transition">
                        هەموو ({{ $users->count() }})
                    </button>
                    <button type="button" @click="statusFilter = 'active'"
                            :class="statusFilter === 'active' ? 'bg-emerald-600 text-white shadow' : 'text-slate-400 hover:text-white'"
                            class="px-3 py-1.5 rounded-lg transition">
                        چالاک ({{ $users->where('is_active', true)->count() }})
                    </button>
                    <button type="button" @click="statusFilter = 'inactive'"
                            :class="statusFilter === 'inactive' ? 'bg-rose-600 text-white shadow' : 'text-slate-400 hover:text-white'"
                            class="px-3 py-1.5 rounded-lg transition">
                        ڕاگیراو ({{ $users->where('is_active', false)->count() }})
                    </button>
                </div>

                <div class="flex items-center gap-1.5 text-xs">
                    <button type="button" @click="expandAll()" class="px-3 py-2 bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 rounded-xl font-bold transition flex items-center gap-1.5">
                        <i class="fa-solid fa-angles-down text-sky-400 text-[11px]"></i>
                        <span>کردنەوەی هەمووی</span>
                    </button>
                    <button type="button" @click="collapseAll()" class="px-3 py-2 bg-slate-800 hover:bg-slate-700 text-slate-300 border border-slate-700 rounded-xl font-bold transition flex items-center gap-1.5">
                        <i class="fa-solid fa-angles-up text-slate-400 text-[11px]"></i>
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

            <div class="bg-slate-900/85 border border-slate-700/80 rounded-2xl shadow-lg overflow-hidden transition"
                 x-data="{
                    groupUsers: @js($groupUsersJson),
                    get matchCount() {
                        return this.groupUsers.filter(u => matchesUser(u.blob, u.is_active)).length;
                    }
                 }"
                 x-show="(searchQuery.trim() === '' && statusFilter === 'all') || matchCount > 0">

                <!-- Group Header (Clickable Accordion) -->
                <div @click="toggleGroup('{{ $group['role'] }}')"
                     class="px-4 py-3.5 bg-slate-950/70 hover:bg-slate-800/70 border-b border-slate-800/80 flex flex-wrap items-center justify-between gap-3 cursor-pointer select-none transition">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-{{ $color }}-500/15 border border-{{ $color }}-500/35 text-{{ $color }}-400 flex items-center justify-center text-base shrink-0">
                            <i class="{{ $group['icon'] }}"></i>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-sm sm:text-base font-black text-white truncate">{{ $group['title'] }}</h3>
                            <div class="flex items-center gap-2 text-[11px] text-slate-400 mt-0.5">
                                <span>کۆی فەرمانبەر: <strong class="text-slate-200">{{ $group['total'] }}</strong></span>
                                <span class="text-slate-600">•</span>
                                <span class="text-emerald-400 font-bold">چالاک: {{ $group['active_count'] }}</span>
                                @if($group['inactive_count'] > 0)
                                    <span class="text-slate-600">•</span>
                                    <span class="text-rose-400 font-bold">ڕاگیراو: {{ $group['inactive_count'] }}</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <span x-show="searchQuery.trim() !== '' || statusFilter !== 'all'" x-cloak
                              class="px-2.5 py-1 rounded-lg bg-sky-500/20 text-sky-300 border border-sky-500/30 text-xs font-black">
                            دۆزراوە: <span x-text="matchCount"></span>
                        </span>

                        <button type="button"
                                @click.stop="newUserRole = '{{ $group['role'] }}'; showUserModal = true"
                                class="px-3 py-1.5 bg-{{ $color }}-600/20 hover:bg-{{ $color }}-600 text-{{ $color }}-300 hover:text-white border border-{{ $color }}-500/40 rounded-xl text-xs font-bold transition flex items-center gap-1.5">
                            <i class="fa-solid fa-plus text-[10px]"></i>
                            <span class="hidden sm:inline">زیادکردن بۆ ئەم بەشە</span>
                        </button>

                        <span class="w-8 h-8 rounded-lg bg-slate-800 border border-slate-700 text-slate-300 flex items-center justify-center transition-transform duration-200"
                              :class="isGroupOpen('{{ $group['role'] }}', matchCount) ? 'rotate-180 bg-indigo-600/30 text-indigo-300 border-indigo-500/40' : ''">
                            <i class="fa-solid fa-chevron-down text-xs"></i>
                        </span>
                    </div>
                </div>

                <!-- Group Users Table -->
                <div x-show="isGroupOpen('{{ $group['role'] }}', matchCount)" x-cloak class="overflow-x-auto">
                    @if($group['users']->count() === 0)
                        <div class="p-6 text-center text-xs text-slate-400">
                            هیچ فەرمانبەرێک لەم بەشەدا تۆمارنەکراوە.
                        </div>
                    @else
                        <table class="w-full text-right text-sm text-slate-200">
                            <thead class="bg-slate-950/60 text-slate-400 text-[11px] uppercase border-b border-slate-800">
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
                            <tbody class="divide-y divide-slate-800/70">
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
                                        class="hover:bg-slate-800/45 transition">
                                        <td class="p-3 font-mono text-xs text-slate-500">{{ $user->id }}</td>
                                        <td class="p-3">
                                            <div class="font-bold text-slate-100">{{ $user->name }}</div>
                                            <div class="flex items-center gap-1.5 flex-wrap mt-0.5">
                                                @if(!empty($user->custom_permissions))
                                                    <span class="text-[10px] text-amber-400 bg-amber-500/10 border border-amber-500/30 px-1.5 py-0.5 rounded">
                                                        <i class="fa-solid fa-sliders"></i> پێرمشنی تایبەت
                                                    </span>
                                                @endif
                                                @if($transferCount > 0)
                                                    <button type="button" @click="openHistory({{ $user->id }})"
                                                            class="text-[10px] text-sky-300 bg-sky-500/10 hover:bg-sky-500/20 border border-sky-500/30 px-1.5 py-0.5 rounded font-bold transition">
                                                        <i class="fa-solid fa-clock-rotate-left"></i> گواستنەوەی بەش ({{ $transferCount }})
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="p-3 font-mono text-xs text-sky-400 font-semibold">{{ $user->user_login ?? '-' }}</td>
                                        <td class="p-3 font-mono text-xs text-slate-300" dir="ltr">{{ $user->email }}</td>
                                        <td class="p-3 text-xs text-slate-400">{{ $user->trafficDirectorate->name_kurdish ?? 'گشتی' }}</td>
                                        <td class="p-3 text-center">
                                            @if($user->is_active)
                                                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">چالاکە</span>
                                            @else
                                                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-rose-500/10 text-rose-400 border border-rose-500/20">ڕاگیراوە</span>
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

    <!-- Create User Modal -->
    <div x-show="showUserModal" x-cloak class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="bg-slate-900 border border-slate-700 rounded-2xl max-w-lg w-full p-6 space-y-4 shadow-2xl">
            <h3 class="text-lg font-bold text-white flex items-center justify-between border-b border-slate-700 pb-3">
                <span class="flex items-center"><i class="fa-solid fa-user-plus ml-2 text-indigo-400"></i> دروستکردنی ئەکاونتی فەرمانبەر</span>
                <button type="button" @click="showUserModal = false" class="text-slate-400 hover:text-slate-200"><i class="fa-solid fa-xmark"></i></button>
            </h3>

            <form action="{{ route('users.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">ناوی کاملی فەرمانبەر *</label>
                        <input type="text" name="name" required placeholder="نمونە: کاروان جلال" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-3 py-2 text-sm text-slate-100">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">ناوی لۆگین (Username) *</label>
                        <input type="text" name="user_login" required placeholder="نمونە: karwan2027" dir="ltr" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-3 py-2 text-sm text-slate-100 font-mono">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">ئیمەیڵ *</label>
                        <input type="email" name="email" required placeholder="karwan@customs.gov.krd" dir="ltr" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-3 py-2 text-sm text-slate-100 font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">پاسوۆرد (کەمترین ٦ پیت) *</label>
                        <input type="password" name="password" required minlength="6" dir="ltr" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-3 py-2 text-sm text-slate-100 font-mono">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">بەش / دەسەڵاتی کارکردن *</label>
                        <select name="role" x-model="newUserRole" required class="w-full bg-slate-800 border border-slate-700 rounded-xl px-3 py-2 text-sm text-slate-100">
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
                        <label class="block text-xs font-semibold text-slate-300 mb-1">بەڕێوەبەرایەتی</label>
                        <select name="traffic_directorate_id" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-3 py-2 text-sm text-slate-100">
                            <option value="">گشتی (All)</option>
                            @foreach($directorates as $dir)
                                <option value="{{ $dir->id }}">{{ $dir->name_kurdish }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="flex justify-end space-x-2 space-x-reverse pt-2">
                    <button type="button" @click="showUserModal = false" class="px-4 py-2 bg-slate-800 text-slate-400 text-xs font-bold rounded-xl">پاشگەزبوونەوە</button>
                    <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold rounded-xl shadow-lg">تۆمارکردن</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit User & Transfer Modal -->
    <div x-show="showEditModal" x-cloak class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="bg-slate-900 border border-slate-700 rounded-2xl max-w-lg w-full p-6 space-y-4 shadow-2xl max-h-[90vh] overflow-y-auto">
            <h3 class="text-lg font-bold text-white flex items-center justify-between border-b border-slate-700 pb-3">
                <span class="flex items-center"><i class="fa-solid fa-user-pen ml-2 text-amber-400"></i> دەستکاریکردنی فەرمانبەر & گواستنەوەی بەش</span>
                <button type="button" @click="showEditModal = false" class="text-slate-400 hover:text-slate-200"><i class="fa-solid fa-xmark"></i></button>
            </h3>

            <form :action="'/users/' + editingUser.id" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">ناوی کاملی فەرمانبەر *</label>
                        <input type="text" name="name" x-model="editingUser.name" required class="w-full bg-slate-800 border border-slate-700 rounded-xl px-3 py-2 text-sm text-slate-100">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">ناوی لۆگین (Username)</label>
                        <input type="text" name="user_login" x-model="editingUser.user_login" dir="ltr" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-3 py-2 text-sm text-slate-100 font-mono">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1">ئیمەیڵ (Email) *</label>
                    <input type="text" name="email" x-model="editingUser.email" required dir="ltr" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-3 py-2 text-sm text-slate-100 font-mono">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">بەش / دەسەڵاتی کارکردن *</label>
                        <select name="role" x-model="editingUser.role" required class="w-full bg-slate-800 border border-slate-700 rounded-xl px-3 py-2 text-sm text-slate-100">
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
                        <label class="block text-xs font-semibold text-slate-300 mb-1">بەڕێوەبەرایەتی</label>
                        <select name="traffic_directorate_id" x-model="editingUser.traffic_directorate_id" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-3 py-2 text-sm text-slate-100">
                            <option value="">گشتی (All)</option>
                            @foreach($directorates as $dir)
                                <option value="{{ $dir->id }}">{{ $dir->name_kurdish }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Role Transfer Options (Appears automatically when changing section/role) -->
                <div x-show="editingUser.role && editingUser.original_role && editingUser.role !== editingUser.original_role" x-cloak
                     class="bg-sky-950/40 border border-sky-500/40 rounded-xl p-3.5 space-y-2.5">
                    <div class="text-xs font-black text-sky-300 flex items-center gap-1.5">
                        <i class="fa-solid fa-right-left"></i>
                        <span>تۆمارکردنی گواستنەوەی بەش لە مێژوودا</span>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-300 mb-1">هۆکار یان ژمارەی فەرمانی گواستنەوە (ئارەزوومەندانە)</label>
                        <input type="text" name="transfer_note" placeholder="نمونە: فەرمانی کارگێڕی ژمارە ..." class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-xs text-slate-100">
                    </div>
                    <label class="flex items-center gap-2 text-xs text-amber-300 font-bold cursor-pointer">
                        <input type="checkbox" name="reset_custom_permissions" value="1" checked class="rounded border-slate-600 text-amber-500">
                        <span>پاککردنەوەی پێرمشنە تایبەتە کۆنەکان (تا دەسەڵاتی بەشی پێشوو نەمێنێتەوە)</span>
                    </label>
                </div>

                <!-- Password Reset Field -->
                <div class="bg-slate-800/60 p-4 rounded-xl border border-slate-700 space-y-2">
                    <label class="block text-xs font-bold text-amber-400">گۆڕینی پاسوۆردی فەرمانبەر (ئارەزوومەندانە)</label>
                    <input type="password" name="password" placeholder="پاسوۆردی نوێ بنووسە ئەگەر دەتەوێت بیگۆڕیت..." dir="ltr" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-sm text-slate-100 font-mono">
                    <span class="text-[11px] text-slate-400 block">ئەگەر بە بەتاڵی جێی بهێڵیت، پاسوۆردە کۆنەکەی دەمێنێتەوە.</span>
                </div>

                <div class="flex justify-end space-x-2 space-x-reverse pt-2">
                    <button type="button" @click="showEditModal = false" class="px-4 py-2 bg-slate-800 text-slate-400 text-xs font-bold rounded-xl">پاشگەزبوونەوە</button>
                    <button type="submit" class="px-5 py-2 bg-amber-600 hover:bg-amber-500 text-white text-xs font-bold rounded-xl shadow-lg">پاشەکەوتکردن</button>
                </div>
            </form>
        </div>
    </div>

    <!-- User Section History & Work Activity Modal -->
    <div x-show="showHistoryModal" x-cloak class="fixed inset-0 bg-slate-950/85 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="bg-slate-900 border border-slate-700 rounded-2xl max-w-2xl w-full p-6 space-y-5 shadow-2xl max-h-[90vh] overflow-y-auto" @click.away="showHistoryModal = false">
            <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                <div>
                    <h3 class="text-lg font-black text-white flex items-center gap-2">
                        <i class="fa-solid fa-clock-rotate-left text-sky-400"></i>
                        <span>مێژووی بەشەکان و کاری فەرمانبەر</span>
                    </h3>
                    <p class="text-xs text-slate-400 mt-0.5">
                        <strong class="text-white" x-text="historyUser.name"></strong>
                        (<span class="font-mono text-sky-400" x-text="historyUser.user_login"></span>) —
                        <span class="text-emerald-400 font-bold" x-text="historyUser.current_role_label"></span>
                    </p>
                </div>
                <button type="button" @click="showHistoryModal = false" class="text-slate-400 hover:text-white"><i class="fa-solid fa-xmark text-lg"></i></button>
            </div>

            <!-- 1. Work Activity Across Sections -->
            <div class="space-y-2">
                <h4 class="text-xs font-black text-emerald-400 flex items-center gap-1.5">
                    <i class="fa-solid fa-chart-simple"></i>
                    <span>ئەو بەشانەی لە مامەڵەکاندا کاری تێدا کردووە (ژمارەی مامەڵەکان):</span>
                </h4>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 text-xs">
                    <div class="p-2.5 rounded-xl bg-slate-950 border border-slate-800 flex items-center justify-between">
                        <span class="text-slate-400">١. داتا ئەنتەری</span>
                        <span class="font-mono font-black text-sky-400" x-text="historyUser.work_stats.data_entry ?? 0"></span>
                    </div>
                    <div class="p-2.5 rounded-xl bg-slate-950 border border-slate-800 flex items-center justify-between">
                        <span class="text-slate-400">٢. کەشف و تەخمین</span>
                        <span class="font-mono font-black text-orange-400" x-text="historyUser.work_stats.inspector ?? 0"></span>
                    </div>
                    <div class="p-2.5 rounded-xl bg-slate-950 border border-slate-800 flex items-center justify-between">
                        <span class="text-slate-400">٣. وردبینی</span>
                        <span class="font-mono font-black text-purple-400" x-text="historyUser.work_stats.auditor ?? 0"></span>
                    </div>
                    <div class="p-2.5 rounded-xl bg-slate-950 border border-slate-800 flex items-center justify-between">
                        <span class="text-slate-400">٤. وەسڵ و پارەدان</span>
                        <span class="font-mono font-black text-emerald-400" x-text="historyUser.work_stats.cashier ?? 0"></span>
                    </div>
                    <div class="p-2.5 rounded-xl bg-slate-950 border border-slate-800 flex items-center justify-between">
                        <span class="text-slate-400">٥. دەفتەر</span>
                        <span class="font-mono font-black text-blue-400" x-text="historyUser.work_stats.booklet ?? 0"></span>
                    </div>
                    <div class="p-2.5 rounded-xl bg-slate-950 border border-slate-800 flex items-center justify-between">
                        <span class="text-slate-400">٦. ئەرشیف</span>
                        <span class="font-mono font-black text-teal-400" x-text="historyUser.work_stats.archiver ?? 0"></span>
                    </div>
                </div>
            </div>

            <!-- 2. Role Transfer Timeline -->
            <div class="space-y-2">
                <h4 class="text-xs font-black text-sky-400 flex items-center gap-1.5">
                    <i class="fa-solid fa-timeline"></i>
                    <span>مێژووی گواستنەوەی بەشەکان (Timeline):</span>
                </h4>

                <template x-if="!historyUser.transfers || historyUser.transfers.length === 0">
                    <div class="p-4 rounded-xl bg-slate-950 border border-slate-800 text-xs text-slate-400 text-center">
                        هێشتا هیچ گواستنەوەیەکی بەش بۆ ئەم فەرمانبەرە تۆمارنەکراوە (هەر گۆڕانکارییەک لەمەودوا لێرە دەردەکەوێت).
                    </div>
                </template>

                <div class="space-y-2" x-show="historyUser.transfers && historyUser.transfers.length > 0">
                    <template x-for="(item, idx) in historyUser.transfers" :key="idx">
                        <div class="p-3 rounded-xl bg-slate-950 border border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                            <div class="space-y-1">
                                <div class="flex items-center gap-2 flex-wrap font-bold">
                                    <span class="text-slate-400" x-text="item.from_label"></span>
                                    <i class="fa-solid fa-arrow-left text-sky-400 text-[10px]"></i>
                                    <span class="text-emerald-400 font-black" x-text="item.to_label"></span>
                                </div>
                                <div class="text-[11px] text-slate-400" x-show="item.note">
                                    <i class="fa-regular fa-note-sticky text-amber-400 ml-1"></i>
                                    <span x-text="item.note"></span>
                                </div>
                            </div>
                            <div class="text-left sm:text-left shrink-0 space-y-0.5 text-[11px]">
                                <div class="font-mono text-sky-300 font-bold" x-text="item.changed_at"></div>
                                <div class="text-slate-500">لەلایەن: <span class="text-slate-300 font-bold" x-text="item.changed_by"></span></div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <div class="flex justify-end pt-2 border-t border-slate-800">
                <button type="button" @click="showHistoryModal = false" class="px-5 py-2 bg-slate-800 hover:bg-slate-700 text-white text-xs font-bold rounded-xl transition">داخستن</button>
            </div>
        </div>
    </div>
</div>
@endsection
