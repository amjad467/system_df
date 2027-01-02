<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserRoleHistory;
use App\Models\TrafficDirectorate;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    protected function checkUserManagePermission(): void
    {
        if (!auth()->user()->isAdmin() && !auth()->user()->hasPermission('users.manage')) {
            abort(403, 'دەسەڵاتی بەڕێوەبردنی ئەکاونت و فەرمانبەرانت نییە بەپێی پێرمشنەکان!');
        }
    }

    public function index()
    {
        $this->checkUserManagePermission();

        $users = User::with(['trafficDirectorate', 'roleHistories'])->orderBy('id')->get();
        $directorates = TrafficDirectorate::all();

        // Fast aggregate counts of transactions handled per employee across all 6 workflow stages
        $stageColumns = [
            'data_entry' => 'user_input',
            'inspector'  => 'inspected_by',
            'auditor'    => 'audited_by',
            'cashier'    => 'paid_by',
            'booklet'    => 'booklet_by',
            'archiver'   => 'submitted_by',
        ];

        $stageCounts = [];
        foreach ($stageColumns as $stageKey => $col) {
            $stageCounts[$stageKey] = DB::table('transactions')
                ->whereNull('deleted_at')
                ->whereNotNull($col)
                ->where($col, '!=', '')
                ->select($col . ' as staff_name', DB::raw('COUNT(*) as total'))
                ->groupBy($col)
                ->pluck('total', 'staff_name')
                ->toArray();
        }

        $userWorkStats = [];
        foreach ($users as $u) {
            $stats = [];
            foreach ($stageColumns as $stageKey => $col) {
                $stats[$stageKey] = (int)($stageCounts[$stageKey][$u->name] ?? 0);
            }
            $userWorkStats[$u->id] = $stats;
        }

        $sectionDefinitions = [
            'admin'      => ['title' => 'کارگێڕی گشتی / سەرپەرشتیار (Admin)', 'icon' => 'fa-solid fa-shield-halved', 'color' => 'indigo'],
            'data_entry' => ['title' => '١. بەشی داتا ئەنتەری (Step 1)', 'icon' => 'fa-solid fa-keyboard', 'color' => 'sky'],
            'inspector'  => ['title' => '٢. بەشی کەشف و تەخمین (Step 2)', 'icon' => 'fa-solid fa-magnifying-glass', 'color' => 'orange'],
            'auditor'    => ['title' => '٣. بەشی وردبینی (Step 3)', 'icon' => 'fa-solid fa-clipboard-check', 'color' => 'purple'],
            'cashier'    => ['title' => '٤. بەشی ژمێریاری و وەسڵبڕ (Step 4)', 'icon' => 'fa-solid fa-receipt', 'color' => 'emerald'],
            'booklet'    => ['title' => '٥. بەشی دەفتەر (Step 5)', 'icon' => 'fa-solid fa-passport', 'color' => 'blue'],
            'legal'      => ['title' => 'بەشی یاسایی (بەڵێننامە)', 'icon' => 'fa-solid fa-scale-balanced', 'color' => 'amber'],
            'archiver'   => ['title' => '٦. بەشی ئەرشیف و سەپمیت (Step 6)', 'icon' => 'fa-solid fa-box-archive', 'color' => 'teal'],
        ];

        $usersByRole = $users->groupBy('role');
        $sectionGroups = [];
        foreach ($sectionDefinitions as $roleKey => $meta) {
            $groupUsers = $usersByRole->get($roleKey, collect());
            $sectionGroups[] = [
                'role' => $roleKey,
                'title' => $meta['title'],
                'icon' => $meta['icon'],
                'color' => $meta['color'],
                'users' => $groupUsers,
                'total' => $groupUsers->count(),
                'active_count' => $groupUsers->where('is_active', true)->count(),
                'inactive_count' => $groupUsers->where('is_active', false)->count(),
            ];
        }

        // Any custom/unknown roles not in $sectionDefinitions
        foreach ($usersByRole as $roleKey => $groupUsers) {
            if (!array_key_exists($roleKey, $sectionDefinitions)) {
                $sectionGroups[] = [
                    'role' => $roleKey,
                    'title' => (string)$roleKey,
                    'icon' => 'fa-solid fa-users',
                    'color' => 'slate',
                    'users' => $groupUsers,
                    'total' => $groupUsers->count(),
                    'active_count' => $groupUsers->where('is_active', true)->count(),
                    'inactive_count' => $groupUsers->where('is_active', false)->count(),
                ];
            }
        }

        return view('users.index', compact('users', 'directorates', 'sectionGroups', 'userWorkStats'));
    }

    public function store(Request $request)
    {
        $this->checkUserManagePermission();
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'user_login' => 'required|string|max:100|unique:users,user_login',
            'email' => 'nullable|email|unique:users,email',
            'password' => 'required|min:6',
            'role' => 'required|string',
            'traffic_directorate_id' => 'nullable|exists:traffic_directorates,id',
        ], [
            'password.min' => 'وشەی تێپەڕ نابێت لە ٦ پیت یان ژمارە کەمتر بێت.',
            'user_login.unique' => 'ئەم ناوی لۆگینە پێشتر بەکارهاتووە.',
        ]);

        $email = $validated['email'] ?? null;
        if (empty($email)) {
            $base = strtolower(preg_replace('/[^A-Za-z0-9._-]/', '', $validated['user_login'])) ?: ('user' . time());
            $email = $base . '@customs.gov.krd';
            $counter = 1;
            while (User::where('email', $email)->exists()) {
                $email = $base . $counter . '@customs.gov.krd';
                $counter++;
            }
        }

        $user = User::create([
            'name' => $validated['name'],
            'user_login' => $validated['user_login'],
            'email' => $email,
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'traffic_directorate_id' => $validated['traffic_directorate_id'] ?? null,
            'is_active' => true,
        ]);

        UserRoleHistory::create([
            'user_id' => $user->id,
            'from_role' => null,
            'to_role' => $user->role,
            'changed_by_id' => auth()->id(),
            'changed_by' => auth()->user()?->name,
            'note' => 'دروستکردنی ئەکاونت',
            'changed_at' => now(),
        ]);

        AuditLogger::log('دروستکردنی بەکارهێنەری نوێ', User::class, $user->id, "ناوی کارمەند: {$user->name} - دەسەڵات: {$user->role}");

        return redirect()->back()->with('success', 'بەکار‌هێنەر/فەرمانبەری نوێ بە سەرکەوتوویی دروستکرا.');
    }

    public function update(Request $request, User $user)
    {
        $this->checkUserManagePermission();
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'user_login' => 'nullable|string|max:100|unique:users,user_login,' . $user->id,
            'email' => 'nullable|string|unique:users,email,' . $user->id,
            'role' => 'required|string',
            'traffic_directorate_id' => 'nullable|exists:traffic_directorates,id',
            'password' => 'nullable|min:6',
        ], [
            'password.min' => 'وشەی تێپەڕ نابێت لە ٦ پیت یان ژمارە کەمتر بێت.',
            'user_login.unique' => 'ئەم ناوی لۆگینە پێشتر بەکارهاتووە.',
        ]);

        $oldRole = $user->role;
        $roleChanged = $oldRole !== $validated['role'];

        $data = [
            'name' => $validated['name'],
            'email' => !empty($validated['email']) ? $validated['email'] : $user->email,
            'role' => $validated['role'],
            'traffic_directorate_id' => $validated['traffic_directorate_id'] ?? null,
        ];

        if ($roleChanged && $request->boolean('reset_custom_permissions')) {
            $data['custom_permissions'] = null;
        }

        if (!empty($validated['user_login'])) {
            $data['user_login'] = $validated['user_login'];
        }

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        if ($roleChanged) {
            UserRoleHistory::create([
                'user_id' => $user->id,
                'from_role' => $oldRole,
                'to_role' => $validated['role'],
                'changed_by_id' => auth()->id(),
                'changed_by' => auth()->user()?->name,
                'note' => $request->input('transfer_note') ? trim((string)$request->input('transfer_note')) : null,
                'changed_at' => now(),
            ]);
        }

        AuditLogger::log('دەستکاریکردنی بەکارهێنەر', User::class, $user->id, "ناوی کارمەند: {$user->name}");

        return redirect()->back()->with('success', 'زانیاری و پاسوۆردی بەکارهێنەر بە سەرکەوتوویی نوێکرایەوە.');
    }

    public function changeMyPassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ], [
            'new_password.confirmed' => 'پاسوۆردە نوێییەکە لەگەڵ دووبارەکردنەوەکەیدا یەکناگرێتەوە!',
            'new_password.min' => 'پاسوۆردی نوێ دەبێت لانیکەم ٦ پیت یان ژمارە بێت.'
        ]);

        if (!Hash::check($request->current_password, auth()->user()->password)) {
            return redirect()->back()->with('error', 'پاسوۆردی ئێستات هەڵەیە!');
        }

        auth()->user()->update([
            'password' => Hash::make($request->new_password)
        ]);

        AuditLogger::log('گۆڕینی پاسوۆردی کەسی', User::class, auth()->id(), "بەکارهێنەر پاسوۆردی خۆی گۆڕی");

        return redirect()->back()->with('success', 'پاسوۆردەکەت بە سەرکەوتوویی گۆڕدرا.');
    }

    public function toggleStatus(User $user)
    {
        $this->checkUserManagePermission();
        $newStatus = !$user->is_active;
        $user->is_active = $newStatus;
        if (!$newStatus) {
            $user->setRememberToken(null);
        }
        $user->save();

        AuditLogger::log('گۆڕینی باری بەکارهێنەر', User::class, $user->id, "ناوی کارمەند: {$user->name} (" . ($newStatus ? 'چالاک' : 'ڕاگیراو') . ")");
        return redirect()->back()->with('success', 'باری بەکار‌هێنەر دەستکاری کرا.');
    }
}

