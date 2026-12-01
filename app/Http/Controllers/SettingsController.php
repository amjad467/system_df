<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TransactionType;
use App\Models\Director;
use App\Services\AuditLogger;
use Illuminate\Support\Facades\Cache;

class SettingsController extends Controller
{
    public function pricing()
    {
        if (!auth()->user()->isAdmin() && !auth()->user()->hasPermission('settings.pricing')) {
            return redirect()->route('dashboard')->with('error', 'دەسەڵاتی دەستکاریکردنی نرخەکانت نییە بەپێی پێرمشنەکان!');
        }

        $transactionTypes = TransactionType::orderBy('id', 'asc')->get();
        $directors = Director::orderBy('id', 'asc')->get();
        $activeDirector = Director::getActiveDirector();
        $whatsappConfig = \App\Services\WhatsAppService::getConfig();

        return view('settings.pricing', compact('transactionTypes', 'directors', 'activeDirector', 'whatsappConfig'));
    }

    public function updatePricing(Request $request)
    {
        if (!auth()->user()->isAdmin() && !auth()->user()->hasPermission('settings.pricing')) {
            return redirect()->route('dashboard')->with('error', 'دەسەڵاتی دەستکاریکردنی نرخەکانت نییە بەپێی پێرمشنەکان!');
        }
        // 1. Update Active Director if selected
        if ($request->filled('active_director_id')) {
            Director::query()->update(['is_active' => false]);
            $activeDir = Director::find($request->active_director_id);
            if ($activeDir) {
                $activeDir->update(['is_active' => true]);
                Cache::forget('all_directors');
                Cache::forget('active_director');
                AuditLogger::log('دیاریکردنی بەڕێوەبەری سەرەکی بۆ نووسراوەکان', Director::class, $activeDir->id, $activeDir->name);
            }
        }

        // 2. Add New Director if name entered
        if ($request->filled('new_director_name')) {
            $newName = trim($request->new_director_name);
            if (!empty($newName)) {
                $makeActive = $request->boolean('make_new_director_active') || !Director::where('is_active', true)->exists();
                if ($makeActive) {
                    Director::query()->update(['is_active' => false]);
                }
                $newDir = Director::create([
                    'name' => $newName,
                    'is_active' => $makeActive,
                ]);
                Cache::forget('all_directors');
                Cache::forget('active_director');
                AuditLogger::log('زیادکردنی بەڕێوەبەری نوێ لە فۆڕمی ڕێکخستن', Director::class, $newDir->id, $newDir->name);
            }
        }

        $prices = $request->input('prices', []);

        foreach ($prices as $id => $data) {
            $txType = TransactionType::find($id);
            if ($txType) {
                $txType->update([
                    'pay_1_year' => isset($data['pay_1_year']) && $data['pay_1_year'] !== '' ? (float)$data['pay_1_year'] : 0,
                    'pay_2_year' => isset($data['pay_2_year']) && $data['pay_2_year'] !== '' ? (float)$data['pay_2_year'] : 0,
                    'pay_3_year' => isset($data['pay_3_year']) && $data['pay_3_year'] !== '' ? (float)$data['pay_3_year'] : 0,
                    'stamp_pay' => isset($data['stamp_pay']) && $data['stamp_pay'] !== '' ? (float)$data['stamp_pay'] : 0,
                    'form_pay' => isset($data['form_pay']) && $data['form_pay'] !== '' ? (float)$data['form_pay'] : 0,
                    'pledge_stamp_pay' => isset($data['pledge_stamp_pay']) && $data['pledge_stamp_pay'] !== '' ? (float)$data['pledge_stamp_pay'] : 0,
                    'pledge_tasdiq_pay' => isset($data['pledge_tasdiq_pay']) && $data['pledge_tasdiq_pay'] !== '' ? (float)$data['pledge_tasdiq_pay'] : 0,
                    'fine_pay' => isset($data['fine_pay']) && $data['fine_pay'] !== '' ? (float)$data['fine_pay'] : 0,
                    'inspection_pay' => isset($data['inspection_pay']) && $data['inspection_pay'] !== '' ? (float)$data['inspection_pay'] : 0,
                    'bus_inspection_pay' => isset($data['bus_inspection_pay']) && $data['bus_inspection_pay'] !== '' ? (float)$data['bus_inspection_pay'] : 0,
                ]);
            }
        }

        // Forget cached transaction types so create and edit forms immediately reflect fresh prices
        Cache::forget('all_transaction_types');
        \Illuminate\Support\Facades\Artisan::call('cache:clear');
        \Illuminate\Support\Facades\Artisan::call('view:clear');

        AuditLogger::log('دەستکاریکردنی نرخی مامەڵەکان لایەن سۆپەر ئەدمین', null, null, 'گۆڕانکاری لە سزاکان، ڕسوومات و نرخەکان کرا');

        return redirect()->back()->with('success', 'ڕێکخستنەکان (بەڕێوەبەری سەرەکی نووسراوەکان و نرخەکان) بە سەرکەوتوویی پاشەکەوتکران و تەواوی نرخەکان نوێکرانەوە.');
    }

    public function lookups()
    {
        if (!auth()->user()->isAdmin() && !auth()->user()->hasPermission('settings.lookups')) {
            return redirect()->route('dashboard')->with('error', 'دەسەڵاتی بەڕێوەبردنی پێناسە و لیستەکانت نییە بەپێی پێرمشنەکان!');
        }

        $transactionTypes = TransactionType::all();
        $directorates = \App\Models\TrafficDirectorate::all();
        $directors = \App\Models\Director::all();
        $plateTypes = \App\Models\PlateType::all();
        $passportIssuePlaces = \App\Models\PassportIssuePlace::orderBy('name')->get();
        $carMakes = \App\Models\CarMake::orderBy('name_kurdish')->get();
        $carColors = \App\Models\CarColor::orderBy('id')->get();

        return view('settings.lookups', compact('transactionTypes', 'directorates', 'directors', 'plateTypes', 'passportIssuePlaces', 'carMakes', 'carColors'));
    }

    /**
     * Download database backup (Admin ONLY).
     */
    public function backupDownload()
    {
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            abort(403, 'تەنها سەرپەرشتیاری گشتی (Admin) دەسەڵاتی داگرتنی کۆپی یەدەگ و باک ئەپی داتابەیسی هەیە!');
        }

        $dbPath = database_path('database.sqlite');
        if (!file_exists($dbPath)) {
            return redirect()->back()->with('error', 'فایلی داتابەیس نەدۆزرایەوە!');
        }

        $timestamp = now()->format('Y-m-d_H-i-s');
        $fileName = "customs_database_backup_{$timestamp}.sqlite";

        AuditLogger::log('داگرتنی باک ئەپی داتابەیس', null, null, "ئەدمین کۆپییەکی یەدەگی داتابەیسی داگرت: {$fileName}");

        return response()->download($dbPath, $fileName, [
            'Content-Type' => 'application/x-sqlite3',
        ]);
    }

    public function updateWhatsapp(Request $request)
    {
        if (!auth()->user()->isAdmin()) {
            return redirect()->back()->with('error', 'تەنها ئەدمین دەسەڵاتی ڕێکخستنی WhatsAppی هەیە.');
        }

        \App\Models\SecuritySetting::set('whatsapp_enabled', $request->boolean('whatsapp_enabled') ? '1' : '0', 'Enable free WhatsApp API');
        \App\Models\SecuritySetting::set('whatsapp_api_url', trim((string)$request->input('whatsapp_api_url', 'http://127.0.0.1:8080')), 'Evolution API URL');
        \App\Models\SecuritySetting::set('whatsapp_api_key', trim((string)$request->input('whatsapp_api_key', 'customs_secret_key_2026')), 'Evolution API Key');
        \App\Models\SecuritySetting::set('whatsapp_instance_name', trim((string)$request->input('whatsapp_instance_name', 'customs_bot')), 'Evolution Instance Name');

        AuditLogger::log('نوێکردنەوەی ڕێکخستنی WhatsApp API', null, null, 'ڕێکخستنی بەستنەوەی واتسئەپی بێ‌بەرامبەر نوێکرایەوە');

        return redirect()->back()->with('success', 'ڕێکخستنی WhatsApp API بە سەرکەوتوویی پاشەکەوتکرا.');
    }

    public function whatsappStatus()
    {
        if (!auth()->user()->isAdmin()) {
            return response()->json(['connected' => false, 'error' => 'Unauthorized'], 403);
        }
        return response()->json(\App\Services\WhatsAppService::getStatus());
    }

    public function whatsappQr()
    {
        if (!auth()->user()->isAdmin()) {
            return response()->json(['success' => false, 'error' => 'Unauthorized'], 403);
        }
        return response()->json(\App\Services\WhatsAppService::getQrCode());
    }

    public function whatsappLogout()
    {
        if (!auth()->user()->isAdmin()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }
        return response()->json(\App\Services\WhatsAppService::logout());
    }

    public function whatsappTest(Request $request)
    {
        if (!auth()->user()->isAdmin()) {
            return response()->json(['success' => false, 'error' => 'Unauthorized'], 403);
        }
        $request->validate(['phone' => 'required|string|max:30']);
        $res = \App\Services\WhatsAppService::sendText(
            $request->input('phone'),
            "تاقیکردنەوەی سەرکەوتوو ✅\nئەم نامەیە لە سیستەمی گومرگی سلێمانییەوە بە شێوەی ئۆتۆماتیکی نێردرا."
        );
        return response()->json($res);
    }
}
