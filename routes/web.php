<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\LookupController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\AccountingReportController;
use App\Http\Controllers\BookletNoticeController;

// Auth Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/quick-login/{role}', [LoginController::class, 'quickLogin'])->name('quick_login');

// دروستکردن و چاکسازی خێرای ئەدمین و ئەکاونتە سەرەکییەکان
Route::get('/create-admin', function () {
    \App\Http\Controllers\Auth\LoginController::ensureDefaultUsersExist();
    return response('<h3>سەرکەوتوو بوو! هەموو ئەکاونتەکان بە وشەی تێپەڕی 123456 ئامادەکران:</h3><ul><li>ئەدمین: <strong>admin</strong> | پاسۆرد: <strong>123456</strong></li><li>داتا ئەنتەری: <strong>dataentry</strong> | پاسۆرد: <strong>123456</strong></li><li>تەخمین: <strong>inspector</strong> | پاسۆرد: <strong>123456</strong></li><li>وردبینی: <strong>auditor</strong> | پاسۆرد: <strong>123456</strong></li><li>وەسڵبڕ: <strong>cashier</strong> | پاسۆرد: <strong>123456</strong></li><li>دەفتەر: <strong>booklet</strong> | پاسۆرد: <strong>123456</strong></li></ul><br><a href="/login" style="padding:10px 20px;background:#0284c7;color:#fff;text-decoration:none;border-radius:8px;font-weight:bold;">بڕۆ بۆ پەڕەی چوونەژوورەوە</a>', 200, ['Content-Type' => 'text/html; charset=UTF-8']);
});

// هاوردەکردن و گەڕاندنەوەی سەرجەم داتاکان (84 تۆمار و ئەکسێس)
Route::get('/restore-records', function () {
    \App\Http\Controllers\Auth\LoginController::ensureDefaultUsersExist();
    $stats = \App\Services\DataRestoreService::restoreAll();
    
    if (!empty($stats['errors'])) {
        $firstErr = $stats['errors'][0];
        return redirect()->route('transactions.index', ['date_filter' => 'all'])
            ->with('warning', "گەڕێنرانەوە: {$stats['transactions']} تۆمار. تێبینی: " . $firstErr);
    }

    return redirect()->route('transactions.index', ['date_filter' => 'all'])
        ->with('success', "سەرکەوتوو بوو! هەموو {$stats['transactions']} تۆمارەکە (تۆمارە کۆنەکان و داتاکانی ئەکسێس) بە سەرکەوتوویی گەڕێنرانەوە بۆ سیستەم.");
})->name('restore_records');

Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return redirect()->route('dashboard');
    });

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Transactions
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/official-prints', [TransactionController::class, 'officialPrintIndex'])->name('transactions.official_prints');
    Route::get('/transactions/trash/bin', [TransactionController::class, 'trashIndex'])->name('transactions.trash');
    Route::get('/transactions/reports/expired-booklets', [TransactionController::class, 'expiredBookletsReport'])->name('transactions.expired_booklets');
    Route::get('/transactions/reports/expired-booklets/batches', [BookletNoticeController::class, 'index'])->name('booklet_notices.index');
    Route::post('/transactions/reports/expired-booklets/batches', [BookletNoticeController::class, 'storeBatch'])->name('booklet_notices.store_batch');
    Route::post('/transactions/reports/expired-booklets/send-api', [BookletNoticeController::class, 'sendSingleApi'])->name('booklet_notices.send_api');
    Route::get('/transactions/reports/expired-booklets/select-unnotified', [BookletNoticeController::class, 'selectUnnotified'])->name('booklet_notices.select_unnotified');
    Route::get('/transactions/reports/expired-booklets/batches/{batch}/print-no-shows', [BookletNoticeController::class, 'printNoShows'])->name('booklet_notices.print_no_shows');
    Route::post('/transactions/reports/expired-booklets/sync-attendance', [BookletNoticeController::class, 'syncAttendance'])->name('booklet_notices.sync');
    Route::get('/reports/unreturned-traffic-letters', [TransactionController::class, 'unreturnedTrafficLettersReport'])->name('reports.unreturned_mrur');
    Route::get('/reports/cancelled-transactions', [TransactionController::class, 'cancelledTransactionsReport'])->name('reports.cancelled_transactions');
    Route::post('/transactions/{transaction}/update-traffic-letter', [TransactionController::class, 'updateTrafficLetter'])->name('transactions.update_traffic_letter');
    Route::post('/transactions/{transaction}/update-customs-letter', [TransactionController::class, 'updateCustomsLetter'])->name('transactions.update_customs_letter');
    Route::get('/reports/citizens-multiple-cars', [TransactionController::class, 'citizensMultipleCarsReport'])->name('reports.citizens_multiple_cars');
    Route::get('/reports/citizens-multiple-cars/details', [TransactionController::class, 'citizenCarsDetailsApi'])->name('reports.citizens_multiple_cars.details');
    Route::get('/reports/citizens-multiple-cars/export', [TransactionController::class, 'exportCitizensMultipleCarsCsv'])->name('reports.citizens_multiple_cars.export');
    Route::get('/reports/accounting-66', [AccountingReportController::class, 'index'])->name('reports.accounting_66');
    Route::get('/reports/accounting-66/print', [AccountingReportController::class, 'print'])->name('reports.accounting_66.print');
    Route::get('/reports/accounting-66/export', [AccountingReportController::class, 'exportCsv'])->name('reports.accounting_66.export');
    Route::get('/transactions/api/lookup-previous', [TransactionController::class, 'lookupPreviousApi'])->name('transactions.lookup_previous_api');
    Route::get('/transactions/create', [TransactionController::class, 'create'])->name('transactions.create');
    Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');
    Route::get('/transactions/{transaction}/edit', [TransactionController::class, 'edit'])->name('transactions.edit');
    Route::put('/transactions/{transaction}', [TransactionController::class, 'update'])->name('transactions.update');

    Route::post('/transactions/scan', [TransactionController::class, 'scanBarcode'])->name('transactions.scan');
    Route::get('/transactions/api/calculate-fee', [TransactionController::class, 'calculateApi'])->name('transactions.calculate_api');
    Route::get('/transactions/api/lookup', [TransactionController::class, 'apiLookup'])->name('transactions.api_lookup');

    Route::get('/transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');
    Route::post('/transactions/{transaction}/inspect', [TransactionController::class, 'inspect'])->name('transactions.inspect');
    Route::post('/transactions/{transaction}/audit', [TransactionController::class, 'audit'])->name('transactions.audit');
    Route::post('/transactions/{transaction}/pay', [TransactionController::class, 'pay'])->name('transactions.pay');
    Route::post('/transactions/{transaction}/complete-booklet', [TransactionController::class, 'completeBooklet'])->name('transactions.complete_booklet');
    Route::post('/transactions/{transaction}/submit', [TransactionController::class, 'submitArchive'])->name('transactions.submit');
    Route::post('/transactions/{transaction}/cancel', [TransactionController::class, 'cancel'])->name('transactions.cancel');
Route::post('/transactions/{transaction}/correct-official-numbers', [TransactionController::class, 'correctOfficialNumbers'])->name('transactions.correct_official_numbers');

    Route::post('/transactions/{transaction}/return', [TransactionController::class, 'returnTransaction'])->name('transactions.return');
    Route::post('/transactions/{transaction}/revert-inspection', [TransactionController::class, 'revertInspection'])->name('transactions.revert_inspection');
    Route::post('/transactions/{transaction}/revert-audit', [TransactionController::class, 'revertAudit'])->name('transactions.revert_audit');
    Route::post('/transactions/{transaction}/revert-step', [TransactionController::class, 'revertStep'])->name('transactions.revert_step');
    Route::post('/transactions/{transaction}/create-pledge', [TransactionController::class, 'createRelatedPledge'])->name('transactions.create_pledge');
    Route::post('/transactions/{transaction}/update-lost-booklet', [TransactionController::class, 'updateLostBooklet'])->name('transactions.update_lost_booklet');
    Route::delete('/transactions/{transaction}', [TransactionController::class, 'destroy'])->name('transactions.destroy');
    Route::post('/transactions/{id}/restore', [TransactionController::class, 'restore'])->name('transactions.restore');
    Route::delete('/transactions/{id}/force-delete', [TransactionController::class, 'forceDelete'])->name('transactions.force_delete');

    // Notifications
    Route::get('/notifications/read/{notification}', function (\App\Models\Notification $notification) {
        $notification->update(['is_read' => true]);
        return redirect($notification->link ?? route('dashboard'));
    })->name('notifications.read');

    Route::post('/notifications/mark-all-read', function () {
        \App\Services\NotificationService::markAllAsReadForCurrentUser();
        return redirect()->back()->with('success', 'سەرجەم ئاگادارییەکان وەک بینراو دیاری کران.');
    })->name('notifications.mark_all_read');

    // Print views & Official Reports Actions
    Route::post('/transactions/{transaction}/mark-printed', [TransactionController::class, 'markPrinted'])->name('transactions.mark_printed');
    Route::get('/transactions/{transaction}/print-data-entry', [TransactionController::class, 'printDataEntry'])->name('transactions.print_data_entry');
    Route::get('/transactions/{transaction}/print-receipt', [TransactionController::class, 'printReceipt'])->name('transactions.print_receipt');
    Route::get('/transactions/{transaction}/print-payment-receipt', [TransactionController::class, 'printPaymentReceipt'])->name('transactions.print_payment_receipt');
    Route::get('/transactions/{transaction}/print-booklet', [TransactionController::class, 'printBooklet'])->name('transactions.print_booklet');
    Route::post('/transactions/save-booklet-template', [TransactionController::class, 'saveBookletTemplate'])->name('transactions.save_booklet_template');
    Route::post('/transactions/reset-booklet-template', [TransactionController::class, 'resetBookletTemplate'])->name('transactions.reset_booklet_template');
    Route::get('/transactions/{transaction}/print-pledge', [TransactionController::class, 'printPledge'])->name('transactions.print_pledge');
    Route::get('/transactions/{transaction}/print-cancellation', [TransactionController::class, 'printCancellation'])->name('transactions.print_cancellation');
    Route::get('/transactions/{transaction}/print-restriction', [TransactionController::class, 'printRestriction'])->name('transactions.print_restriction');
    Route::get('/transactions/{transaction}/print-inspection-letter', [TransactionController::class, 'printInspectionLetter'])->name('transactions.print_inspection_letter');

    // Inline Lookup Additions & Updates
    Route::post('/lookup/directorate', [LookupController::class, 'storeDirectorate'])->name('lookup.directorate');
    Route::put('/lookup/directorate/{directorate}', [LookupController::class, 'updateDirectorate'])->name('lookup.directorate.update');

    Route::post('/lookup/director', [LookupController::class, 'storeDirector'])->name('lookup.director');
    Route::post('/lookup/director/set-active-dropdown', [LookupController::class, 'setActiveDirectorDropdown'])->name('lookup.director.set_active_dropdown');
    Route::post('/settings/director/set-active', [LookupController::class, 'setActiveDirectorDropdown'])->name('settings.director.set_active');
    Route::post('/lookup/director/{director}/set-active', [LookupController::class, 'setActiveDirector'])->name('lookup.director.set_active');
    Route::put('/lookup/director/{director}', [LookupController::class, 'updateDirector'])->name('lookup.director.update');
    Route::delete('/lookup/director/{director}', [LookupController::class, 'destroyDirector'])->name('lookup.director.destroy');

    Route::post('/lookup/plate-type', [LookupController::class, 'storePlateType'])->name('lookup.plate_type');
    Route::put('/lookup/plate-type/{plateType}', [LookupController::class, 'updatePlateType'])->name('lookup.plate_type.update');
    Route::delete('/lookup/plate-type/{plateType}', [LookupController::class, 'destroyPlateType'])->name('lookup.plate_type.destroy');
    Route::delete('/settings/lookups/plate-types/{plateType}', [LookupController::class, 'destroyPlateType'])->name('settings.lookups.plate_types.destroy');

    Route::post('/lookup/car-make', [LookupController::class, 'storeCarMake'])->name('lookup.car_make');
    Route::post('/settings/lookups/car-makes', [LookupController::class, 'storeCarMake'])->name('settings.lookups.car_makes.store');
    Route::put('/lookup/car-make/{carMake}', [LookupController::class, 'updateCarMake'])->name('lookup.car_make.update');
    Route::put('/settings/lookups/car-makes/{carMake}', [LookupController::class, 'updateCarMake'])->name('settings.lookups.car_makes.update');
    Route::delete('/lookup/car-make/{carMake}', [LookupController::class, 'destroyCarMake'])->name('lookup.car_make.destroy');
    Route::delete('/settings/lookups/car-makes/{carMake}', [LookupController::class, 'destroyCarMake'])->name('settings.lookups.car_makes.destroy');

    Route::post('/lookup/car-color', [LookupController::class, 'storeCarColor'])->name('lookup.car_color');
    Route::post('/settings/lookups/car-colors', [LookupController::class, 'storeCarColor'])->name('settings.lookups.car_colors.store');
    Route::put('/lookup/car-color/{carColor}', [LookupController::class, 'updateCarColor'])->name('lookup.car_color.update');
    Route::put('/settings/lookups/car-colors/{carColor}', [LookupController::class, 'updateCarColor'])->name('settings.lookups.car_colors.update');
    Route::delete('/lookup/car-color/{carColor}', [LookupController::class, 'destroyCarColor'])->name('lookup.car_color.destroy');
    Route::delete('/settings/lookups/car-colors/{carColor}', [LookupController::class, 'destroyCarColor'])->name('settings.lookups.car_colors.destroy');

    Route::post('/lookup/transaction-type', [LookupController::class, 'storeTransactionType'])->name('lookup.transaction_type');
    Route::put('/lookup/transaction-type/{transactionType}', [LookupController::class, 'updateTransactionType'])->name('lookup.transaction_type.update');

    Route::post('/lookup/passport-issue-place', [LookupController::class, 'storePassportIssuePlace'])->name('lookup.passport_issue_place');
    Route::put('/lookup/passport-issue-place/{passportIssuePlace}', [LookupController::class, 'updatePassportIssuePlace'])->name('lookup.passport_issue_place.update');
    Route::delete('/lookup/passport-issue-place/{passportIssuePlace}', [LookupController::class, 'destroyPassportIssuePlace'])->name('lookup.passport_issue_place.destroy');

    // Super Admin Settings & User Management
    Route::get('/legal-blocks', [\App\Http\Controllers\LegalBlockController::class, 'index'])->name('legal_blocks.index');
    Route::post('/legal-blocks', [\App\Http\Controllers\LegalBlockController::class, 'store'])->name('legal_blocks.store');
    Route::post('/legal-blocks/{legalBlock}/toggle', [\App\Http\Controllers\LegalBlockController::class, 'toggle'])->name('legal_blocks.toggle');
    Route::delete('/legal-blocks/{legalBlock}', [\App\Http\Controllers\LegalBlockController::class, 'destroy'])->name('legal_blocks.destroy');

    Route::get('/settings/backup/download', [SettingsController::class, 'backupDownload'])->name('settings.backup.download');
    Route::get('/settings/pricing', [SettingsController::class, 'pricing'])->name('settings.pricing');
    Route::post('/settings/pricing', [SettingsController::class, 'updatePricing'])->name('settings.pricing.update');
    Route::post('/settings/whatsapp', [SettingsController::class, 'updateWhatsapp'])->name('settings.whatsapp.update');
    Route::get('/settings/whatsapp/status', [SettingsController::class, 'whatsappStatus'])->name('settings.whatsapp.status');
    Route::post('/settings/whatsapp/qr', [SettingsController::class, 'whatsappQr'])->name('settings.whatsapp.qr');
    Route::post('/settings/whatsapp/logout', [SettingsController::class, 'whatsappLogout'])->name('settings.whatsapp.logout');
    Route::post('/settings/whatsapp/test', [SettingsController::class, 'whatsappTest'])->name('settings.whatsapp.test');
    Route::get('/settings/lookups', [SettingsController::class, 'lookups'])->name('settings.lookups');

    // Permissions Matrix & Access Control (Admin ONLY)
    Route::get('/settings/permissions', [\App\Http\Controllers\PermissionController::class, 'index'])->name('settings.permissions');
    Route::post('/settings/permissions/roles', [\App\Http\Controllers\PermissionController::class, 'updateRolePermissions'])->name('settings.permissions.roles');
    Route::post('/settings/permissions/user/{user}', [\App\Http\Controllers\PermissionController::class, 'updateUserPermissions'])->name('settings.permissions.user');
    Route::post('/settings/permissions/reset', [\App\Http\Controllers\PermissionController::class, 'resetDefaults'])->name('settings.permissions.reset');

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::post('/users/{user}/toggle', [UserController::class, 'toggleStatus'])->name('users.toggle');
    Route::post('/profile/password', [UserController::class, 'changeMyPassword'])->name('profile.password');

    // Activity Logs
    Route::get('/logs', [ActivityLogController::class, 'index'])->name('logs.index');

    // Security & Monitoring Hub (Admin ONLY)
    Route::get('/security', [\App\Http\Controllers\SecurityHubController::class, 'index'])->name('security.hub');
    Route::post('/security/resolve/{incident}', [\App\Http\Controllers\SecurityHubController::class, 'resolve'])->name('security.resolve');
    Route::post('/security/resolve-all', [\App\Http\Controllers\SecurityHubController::class, 'resolveAll'])->name('security.resolve_all');
    Route::post('/security/block-ip', [\App\Http\Controllers\SecurityHubController::class, 'blockIpManual'])->name('security.block_ip');
    Route::delete('/security/unblock-ip/{blockedIp}', [\App\Http\Controllers\SecurityHubController::class, 'unblockIp'])->name('security.unblock_ip');
    Route::post('/security/settings', [\App\Http\Controllers\SecurityHubController::class, 'updateSettings'])->name('security.settings.update');
    Route::post('/security/test-telegram', [\App\Http\Controllers\SecurityHubController::class, 'testTelegram'])->name('security.test_telegram');
});
