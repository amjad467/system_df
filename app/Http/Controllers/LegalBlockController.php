<?php

namespace App\Http\Controllers;

use App\Models\LegalBlock;
use App\Services\AuditLogger;
use Illuminate\Http\Request;

class LegalBlockController extends Controller
{
    public function index(Request $request)
    {
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            abort(403, 'تەنها ئەدمین دەتوانێت ڕاگرتن و تێبینییە یاساییەکان بەڕێوەببات.');
        }

        $query = LegalBlock::with('transaction')->latest('id');

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('chassis_number', 'like', "%{$s}%")
                  ->orWhere('plate_number', 'like', "%{$s}%")
                  ->orWhere('visitor_name', 'like', "%{$s}%")
                  ->orWhere('phone_number', 'like', "%{$s}%")
                  ->orWhere('passport_number', 'like', "%{$s}%")
                  ->orWhere('reason', 'like', "%{$s}%");
            });
        }

        if ($request->filled('status') && in_array($request->status, ['active', 'lifted'])) {
            $query->where('is_active', $request->status === 'active');
        }

        $blocks = $query->paginate(20)->withQueryString();
        $activeCount = LegalBlock::where('is_active', true)->count();

        return view('legal_blocks.index', compact('blocks', 'activeCount'));
    }

    public function store(Request $request)
    {
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            abort(403, 'تەنها ئەدمین دەسەڵاتی دانانی ڕاگرتن و تێبینی هەیە.');
        }

        $validated = $request->validate([
            'transaction_id' => 'nullable|integer|exists:transactions,id',
            'block_type' => 'required|in:block,alert',
            'chassis_number' => 'nullable|string|max:100',
            'plate_number' => 'nullable|string|max:100',
            'visitor_name' => 'nullable|string|max:255',
            'phone_number' => 'nullable|string|max:50',
            'passport_number' => 'nullable|string|max:100',
            'reason' => 'required|string|max:2000',
        ]);

        $cleanChassis = !empty($validated['chassis_number']) ? strtoupper(preg_replace('/[\s\-\_\/]+/', '', trim($validated['chassis_number']))) : null;
        if ($cleanChassis === '-') $cleanChassis = null;

        $cleanPlate = !empty($validated['plate_number']) ? strtoupper(preg_replace('/[\s\-\_\/]+/', '', trim($validated['plate_number']))) : null;
        if ($cleanPlate === '-') $cleanPlate = null;

        $cleanPhone = !empty($validated['phone_number']) ? preg_replace('/\s+/', '', trim($validated['phone_number'])) : null;
        $cleanPassport = !empty($validated['passport_number']) ? strtoupper(trim($validated['passport_number'])) : null;
        $cleanName = !empty($validated['visitor_name']) ? trim($validated['visitor_name']) : null;

        if (!$cleanChassis && !$cleanPlate && !$cleanName && !$cleanPhone && !$cleanPassport) {
            return redirect()->back()->withInput()->with('error', 'تکایە لایەنی کەم یەک زانیاری دیاری بکە (شاسی، تابلۆ، ناو، مۆبایل، یان پاسپۆرت)!');
        }

        $block = LegalBlock::create([
            'transaction_id' => $validated['transaction_id'] ?? null,
            'block_type' => $validated['block_type'],
            'chassis_number' => $cleanChassis,
            'plate_number' => $cleanPlate,
            'visitor_name' => $cleanName,
            'phone_number' => $cleanPhone,
            'passport_number' => $cleanPassport,
            'reason' => trim($validated['reason']),
            'is_active' => true,
            'created_by' => auth()->user()->name ?? 'ئەدمین',
        ]);

        $label = $block->block_type === 'block' ? 'ڕاگرتنی یاسایی (بلۆک)' : 'تێبینی و ئاگادارکردنەوەی ئەدمین';
        AuditLogger::log($label, LegalBlock::class, $block->id, "هۆکار: {$block->reason}");

        return redirect()->back()->with('success', "{$label} بە سەرکەوتوویی تۆمارکرا.");
    }

    public function toggle(LegalBlock $legalBlock)
    {
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            abort(403);
        }

        $newState = !$legalBlock->is_active;
        $legalBlock->update([
            'is_active' => $newState,
            'lifted_by' => $newState ? null : (auth()->user()->name ?? 'ئەدمین'),
            'lifted_at' => $newState ? null : now(),
        ]);

        AuditLogger::log(
            $newState ? 'کاراکردنەوەی ڕاگرتنی یاسایی' : 'لابردنی ڕاگرتنی یاسایی',
            LegalBlock::class,
            $legalBlock->id,
            "هۆکار: {$legalBlock->reason}"
        );

        return redirect()->back()->with('success', $newState ? 'ڕاگرتنەکە دووبارە چالاک کرایەوە.' : 'ڕاگرتن/تێبینییەکە بە سەرکەوتوویی لابرا.');
    }

    public function destroy(Request $request, LegalBlock $legalBlock)
    {
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            abort(403);
        }

        if (!\App\Services\SecurityService::verifyDeletePasswordFromRequest($request)) {
            return redirect()->back()->with('error', 'پاسۆردی سڕینەوە هەڵەیە! تۆمارەکە نەسڕایەوە.');
        }

        $legalBlock->delete();
        return redirect()->back()->with('success', 'تۆمارەکە سڕایەوە.');
    }
}
