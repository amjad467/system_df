<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Transaction;
use App\Services\FeeCalculatorService;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 0. Seed Enterprise Permissions
        \App\Services\PermissionService::seedDefaults();

        // 1. Security Levels

        $securityLevels = ['کارمەند (Data Entry)', 'لێپرسراوی تەخمین (Inspector)', 'وردبینیکار (Auditor)', 'ژمێریار / وەسڵبڕ (Cashier)', 'بەشی دەفتەر (Booklet Section)', 'ئەرشیف و سەپمیت (Archiver)', 'بەڕێوەبەر (Admin)'];
        foreach ($securityLevels as $level) {
            DB::table('security_levels')->updateOrInsert(['name' => $level]);
        }

        // 2. Traffic Directorates
        $directorates = [
            ['name_kurdish' => 'بەڕێوەبەرایەتی هاتوچۆی پارێزگای هەولێر', 'name_english' => 'Erbil Traffic Directorate'],
            ['name_kurdish' => 'بەڕێوەبەرایەتی هاتوچۆی پارێزگای سلێمانی', 'name_english' => 'Sulaymaniyah Traffic Directorate'],
            ['name_kurdish' => 'بەڕێوەبەرایەتی هاتوچۆی پارێزگای دهۆک', 'name_english' => 'Duhok Traffic Directorate'],
            ['name_kurdish' => 'بەڕێوەبەرایەتی هاتوچۆی پارێزگای هەڵەبجە', 'name_english' => 'Halabja Traffic Directorate'],
        ];
        foreach ($directorates as $d) {
            DB::table('traffic_directorates')->updateOrInsert(['name_kurdish' => $d['name_kurdish']], $d);
        }

        // 3. Directors
        $directors = ['عەمید هێمن مامەند', 'عەقید ئارام عەلی', 'سەرکەوت قادر'];
        foreach ($directors as $dir) {
            DB::table('directors')->updateOrInsert(['name' => $dir]);
        }

        // 4. Plate Types
        $plateTypes = [
            1 => ['name_kurdish' => 'تایبەت', 'name_english' => 'Private'],
            2 => ['name_kurdish' => 'بار', 'name_english' => 'Cargo/Truck'],
            3 => ['name_kurdish' => 'کرێ', 'name_english' => 'Taxi/Commercial'],
            4 => ['name_kurdish' => 'پاسی نەفەر', 'name_english' => 'Passenger Bus'],
        ];
        foreach ($plateTypes as $id => $pt) {
            DB::table('plate_types')->updateOrInsert(['id' => $id], array_merge(['id' => $id], $pt));
        }

        // 5. Car Makes
        $carMakes = [
            ['name_kurdish' => 'تۆیۆتا', 'name_english' => 'Toyota'],
            ['name_kurdish' => 'نیسان', 'name_english' => 'Nissan'],
            ['name_kurdish' => 'هیۆندای', 'name_english' => 'Hyundai'],
            ['name_kurdish' => 'کیا', 'name_english' => 'Kia'],
            ['name_kurdish' => 'میڕسیدس', 'name_english' => 'Mercedes-Benz'],
            ['name_kurdish' => 'بی ئێم دەبلیو', 'name_english' => 'BMW'],
            ['name_kurdish' => 'شۆفرلێت', 'name_english' => 'Chevrolet'],
            ['name_kurdish' => 'فۆرد', 'name_english' => 'Ford'],
            ['name_kurdish' => 'لێکسس', 'name_english' => 'Lexus'],
        ];
        foreach ($carMakes as $cm) {
            DB::table('car_makes')->updateOrInsert(['name_kurdish' => $cm['name_kurdish']], $cm);
        }

        // 6. Car Colors
        $carColors = [
            1 => ['name_kurdish' => 'سپی', 'name_english' => 'White'],
            2 => ['name_kurdish' => 'ڕەش', 'name_english' => 'Black'],
            3 => ['name_kurdish' => 'شین / نیلی', 'name_english' => 'Blue'],
            4 => ['name_kurdish' => 'زەرد / زێڕی', 'name_english' => 'Yellow / Gold'],
            5 => ['name_kurdish' => 'زیوی / ڕەساسی', 'name_english' => 'Silver / Grey'],
            6 => ['name_kurdish' => 'سوور', 'name_english' => 'Red'],
            7 => ['name_kurdish' => 'سەوز', 'name_english' => 'Green'],
        ];
        foreach ($carColors as $id => $cc) {
            DB::table('car_colors')->updateOrInsert(['id' => $id], array_merge(['id' => $id], $cc));
        }

        // 7. Transaction Types
        $txTypes = [
            ['id' => 1, 'name_kurdish' => 'دەرهێنانی دەفتەر (نوێ)', 'name_english' => 'New Booklet Issue'],
            ['id' => 2, 'name_kurdish' => 'تازەکردنەوەی دەفتەر', 'name_english' => 'Booklet Renewal'],
            ['id' => 3, 'name_kurdish' => 'ناوگۆڕینی دەفتەر', 'name_english' => 'Name Change', 'pay_1_year' => 0, 'stamp_pay' => 4000, 'form_pay' => 5000, 'fine_pay' => 25000, 'inspection_pay' => 0],
            ['id' => 4, 'name_kurdish' => 'دەفتەر گۆڕین', 'name_english' => 'Booklet Replacement', 'pay_1_year' => 0, 'stamp_pay' => 4000, 'form_pay' => 5000, 'fine_pay' => 25000, 'inspection_pay' => 0],
            ['id' => 5, 'name_kurdish' => 'پووچەڵکردنەوەی دەفتەر', 'name_english' => 'Booklet Cancellation'],
            ['id' => 6, 'name_kurdish' => 'بەڵێننامە', 'name_english' => 'Pledge Form', 'pay_1_year' => 0, 'stamp_pay' => 4000, 'form_pay' => 5000, 'pledge_stamp_pay' => 4000, 'pledge_tasdiq_pay' => 3000, 'fine_pay' => 0, 'inspection_pay' => 0],
            ['id' => 7, 'name_kurdish' => 'ناوگۆڕین و دەفتەرگۆڕین', 'name_english' => 'Name & Booklet Change', 'pay_1_year' => 0, 'stamp_pay' => 4000, 'form_pay' => 5000, 'fine_pay' => 50000, 'inspection_pay' => 0],
            ['id' => 8, 'name_kurdish' => 'پشکنین', 'name_english' => 'Inspection'],
        ];
        foreach ($txTypes as $tt) {
            DB::table('transaction_types')->updateOrInsert(['id' => $tt['id']], $tt);
        }

        // 8. Employee Demo Users per Role
        $users = [
            ['name' => 'كارمەند ئازاد (داتا ئەنتەری)', 'user_login' => 'dataentry', 'email' => 'dataentry@customs.gov.krd', 'password' => Hash::make('123456'), 'role' => 'data_entry', 'is_active' => true],
            ['name' => 'ئەندازیار کەمال (تەخمین)', 'user_login' => 'inspector', 'email' => 'inspector@customs.gov.krd', 'password' => Hash::make('123456'), 'role' => 'inspector', 'is_active' => true],
            ['name' => 'وردبین هۆشیار (وردبینی)', 'user_login' => 'auditor', 'email' => 'auditor@customs.gov.krd', 'password' => Hash::make('123456'), 'role' => 'auditor', 'is_active' => true],
            ['name' => 'ژمێریار دیار (وەسڵبڕ)', 'user_login' => 'cashier', 'email' => 'cashier@customs.gov.krd', 'password' => Hash::make('123456'), 'role' => 'cashier', 'is_active' => true],
            ['name' => 'کارمەند سەربەست (بەشی دەفتەر)', 'user_login' => 'booklet', 'email' => 'booklet@customs.gov.krd', 'password' => Hash::make('123456'), 'role' => 'booklet', 'is_active' => true],
            ['name' => 'کارمەند ئاراس (ئەرشیف و سەپمیت)', 'user_login' => 'archiver', 'email' => 'archiver@customs.gov.krd', 'password' => Hash::make('123456'), 'role' => 'archiver', 'is_active' => true],
            ['name' => 'یاساناس سامان (فەرمانبەری یاسایی)', 'user_login' => 'legal', 'email' => 'legal@customs.gov.krd', 'password' => Hash::make('123456'), 'role' => 'legal', 'is_active' => true],
            ['name' => 'کارگێڕی گشتی (Admin)', 'user_login' => 'admin', 'email' => 'admin@customs.gov.krd', 'password' => Hash::make('123456'), 'role' => 'admin', 'is_active' => true],
            ['name' => 'امجد صالح (Admin)', 'user_login' => 'amjad', 'email' => 'amjad@customs.gov.krd', 'password' => Hash::make('123456'), 'role' => 'admin', 'is_active' => true],
        ];

        foreach ($users as $u) {
            User::updateOrCreate(['user_login' => $u['user_login']], $u);
        }

        // 9. Disabled legacy test dataset restore so old test records are never re-inserted on boot
        // \App\Services\DataRestoreService::restoreAll();
    }
}
