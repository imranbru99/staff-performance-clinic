<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\StaffPerformanceClinicRecord;
use App\Models\StaffPerformanceClinicParty;
use App\Models\StaffPerformanceClinicCash;
use App\Models\StaffPerformanceClinicCrew;
use App\Models\StaffPerformanceClinicSupply;
use App\Models\StaffPerformanceClinicDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Stoneandco Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+8200000312',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@staff-performance-clinic.test'],
            [
                'name' => 'Hana Nguyen Stoneandco',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+82000003121',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@staff-performance-clinic.test'],
            [
                'name' => 'Kenji Tran Stoneandco',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+82000003122',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Stoneandco',
            'legal_name' => 'Stoneandco Staff Performance Clinic',
            'tagline' => 'Staff Performance Clinic in Busan',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'South Korea',
            'city' => 'Busan',
            'currency' => 'KRW',
            'address' => '412 Haeundae Beach Road, Busan, South Korea',
            'timezone' => 'Asia/Seoul',
            'locale' => 'ko_KR',
            'company_phone' => '+8200000312',
            'company_email' => 'hello@staff-performance-clinic.test',
            'whatsapp' => '8200000312',
            'service_area' => 'Busan, South Korea',
            'tax_name' => 'VAT',
            'tax_rate' => '10',
            'invoice_prefix' => 'STON-0312',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                StaffPerformanceClinicRecord::query()->updateOrCreate(
            ['chart_no' => 'Staff Performance Clinic record 1 · Hana Nguyen Stoneandco · Stoneandco'],
            [
                'chart_no' => 'Staff Performance Clinic record 1 · Hana Nguyen Stoneandco · Stoneandco',
                'clinician_name' => 'Hana Nguyen Stoneandco',
                'fee_amount' => 1168.00,
                'opened_on' => '2026-12-16',
                'due_on' => '2026-12-16',
                'tax_amount' => 1168.00
            ]
        );
        StaffPerformanceClinicRecord::query()->updateOrCreate(
            ['chart_no' => 'Staff Performance Clinic record 2 · Kenji Tran Stoneandco · Stoneandco'],
            [
                'chart_no' => 'Staff Performance Clinic record 2 · Kenji Tran Stoneandco · Stoneandco',
                'clinician_name' => 'Kenji Tran Stoneandco',
                'fee_amount' => 1192.00,
                'opened_on' => '2026-12-17',
                'due_on' => '2026-12-17',
                'tax_amount' => 1192.00
            ]
        );
        StaffPerformanceClinicRecord::query()->updateOrCreate(
            ['chart_no' => 'Staff Performance Clinic record 3 · Mei Nguyen Stoneandco · Stoneandco'],
            [
                'chart_no' => 'Staff Performance Clinic record 3 · Mei Nguyen Stoneandco · Stoneandco',
                'clinician_name' => 'Mei Nguyen Stoneandco',
                'fee_amount' => 1216.00,
                'opened_on' => '2026-12-18',
                'due_on' => '2026-12-18',
                'tax_amount' => 1216.00
            ]
        );
        StaffPerformanceClinicRecord::query()->updateOrCreate(
            ['chart_no' => 'Staff Performance Clinic record 4 · Sora Tran Stoneandco · Stoneandco'],
            [
                'chart_no' => 'Staff Performance Clinic record 4 · Sora Tran Stoneandco · Stoneandco',
                'clinician_name' => 'Sora Tran Stoneandco',
                'fee_amount' => 1240.00,
                'opened_on' => '2026-12-19',
                'due_on' => '2026-12-19',
                'tax_amount' => 1240.00
            ]
        );
        StaffPerformanceClinicParty::query()->updateOrCreate(
            ['patient_name' => 'Staff Performance Clinic party 1 · Minh Nguyen Stoneandco · Stoneandco'],
            [
                'patient_name' => 'Staff Performance Clinic party 1 · Minh Nguyen Stoneandco · Stoneandco',
                'chart_no' => 'Busan Chart 1',
                'visit_count' => 44,
                'next_visit' => '2026-12-16',
                'consent_on_file' => true,
                'external_ref' => 'Busan External reference 1'
            ]
        );
        StaffPerformanceClinicParty::query()->updateOrCreate(
            ['patient_name' => 'Staff Performance Clinic party 2 · Aya Tran Stoneandco · Stoneandco'],
            [
                'patient_name' => 'Staff Performance Clinic party 2 · Aya Tran Stoneandco · Stoneandco',
                'chart_no' => 'Busan Chart 2',
                'visit_count' => 49,
                'next_visit' => '2026-12-17',
                'consent_on_file' => false,
                'external_ref' => 'Busan External reference 2'
            ]
        );
        StaffPerformanceClinicParty::query()->updateOrCreate(
            ['patient_name' => 'Staff Performance Clinic party 3 · Wei Nguyen Stoneandco · Stoneandco'],
            [
                'patient_name' => 'Staff Performance Clinic party 3 · Wei Nguyen Stoneandco · Stoneandco',
                'chart_no' => 'Busan Chart 3',
                'visit_count' => 54,
                'next_visit' => '2026-12-18',
                'consent_on_file' => true,
                'external_ref' => 'Busan External reference 3'
            ]
        );
        StaffPerformanceClinicParty::query()->updateOrCreate(
            ['patient_name' => 'Staff Performance Clinic party 4 · Haruto Tran Stoneandco · Stoneandco'],
            [
                'patient_name' => 'Staff Performance Clinic party 4 · Haruto Tran Stoneandco · Stoneandco',
                'chart_no' => 'Busan Chart 4',
                'visit_count' => 59,
                'next_visit' => '2026-12-19',
                'consent_on_file' => false,
                'external_ref' => 'Busan External reference 4'
            ]
        );
        StaffPerformanceClinicCash::query()->updateOrCreate(
            ['reference_code' => 'Staff Performance Clinic cash 1 · Linh Nguyen Stoneandco · Stoneandco'],
            [
                'reference_code' => 'Staff Performance Clinic cash 1 · Linh Nguyen Stoneandco · Stoneandco',
                'receipt_sent' => true,
                'late_fee' => 1190.00,
                'issued_on' => '2026-12-16',
                'net_amount' => 1190.00,
                'tax_amount' => 1190.00
            ]
        );
        StaffPerformanceClinicCash::query()->updateOrCreate(
            ['reference_code' => 'Staff Performance Clinic cash 2 · Jiwoo Tran Stoneandco · Stoneandco'],
            [
                'reference_code' => 'Staff Performance Clinic cash 2 · Jiwoo Tran Stoneandco · Stoneandco',
                'receipt_sent' => false,
                'late_fee' => 1214.00,
                'issued_on' => '2026-12-17',
                'net_amount' => 1214.00,
                'tax_amount' => 1214.00
            ]
        );
        StaffPerformanceClinicCash::query()->updateOrCreate(
            ['reference_code' => 'Staff Performance Clinic cash 3 · An Nguyen Stoneandco · Stoneandco'],
            [
                'reference_code' => 'Staff Performance Clinic cash 3 · An Nguyen Stoneandco · Stoneandco',
                'receipt_sent' => true,
                'late_fee' => 1238.00,
                'issued_on' => '2026-12-18',
                'net_amount' => 1238.00,
                'tax_amount' => 1238.00
            ]
        );
        StaffPerformanceClinicCash::query()->updateOrCreate(
            ['reference_code' => 'Staff Performance Clinic cash 4 · Riku Tran Stoneandco · Stoneandco'],
            [
                'reference_code' => 'Staff Performance Clinic cash 4 · Riku Tran Stoneandco · Stoneandco',
                'receipt_sent' => false,
                'late_fee' => 1262.00,
                'issued_on' => '2026-12-19',
                'net_amount' => 1262.00,
                'tax_amount' => 1262.00
            ]
        );
        StaffPerformanceClinicCrew::query()->updateOrCreate(
            ['phone_no' => 'Staff Performance Clinic crew 1 · Hana Nguyen Stoneandco · Stoneandco'],
            [
                'phone_no' => 'Staff Performance Clinic crew 1 · Hana Nguyen Stoneandco · Stoneandco',
                'hours_week' => 44,
                'skill_name' => 'Hana Nguyen Stoneandco',
                'badge_code' => 'Busan Badge 1',
                'language_name' => 'Hana Nguyen Stoneandco',
                'shift_name' => 'open'
            ]
        );
        StaffPerformanceClinicCrew::query()->updateOrCreate(
            ['phone_no' => 'Staff Performance Clinic crew 2 · Kenji Tran Stoneandco · Stoneandco'],
            [
                'phone_no' => 'Staff Performance Clinic crew 2 · Kenji Tran Stoneandco · Stoneandco',
                'hours_week' => 49,
                'skill_name' => 'Kenji Tran Stoneandco',
                'badge_code' => 'Busan Badge 2',
                'language_name' => 'Kenji Tran Stoneandco',
                'shift_name' => 'mid'
            ]
        );
        StaffPerformanceClinicCrew::query()->updateOrCreate(
            ['phone_no' => 'Staff Performance Clinic crew 3 · Mei Nguyen Stoneandco · Stoneandco'],
            [
                'phone_no' => 'Staff Performance Clinic crew 3 · Mei Nguyen Stoneandco · Stoneandco',
                'hours_week' => 54,
                'skill_name' => 'Mei Nguyen Stoneandco',
                'badge_code' => 'Busan Badge 3',
                'language_name' => 'Mei Nguyen Stoneandco',
                'shift_name' => 'close'
            ]
        );
        StaffPerformanceClinicCrew::query()->updateOrCreate(
            ['phone_no' => 'Staff Performance Clinic crew 4 · Sora Tran Stoneandco · Stoneandco'],
            [
                'phone_no' => 'Staff Performance Clinic crew 4 · Sora Tran Stoneandco · Stoneandco',
                'hours_week' => 59,
                'skill_name' => 'Sora Tran Stoneandco',
                'badge_code' => 'Busan Badge 4',
                'language_name' => 'Sora Tran Stoneandco',
                'shift_name' => 'night'
            ]
        );
        StaffPerformanceClinicSupply::query()->updateOrCreate(
            ['sku_code' => 'Staff Performance Clinic supply 1 · Minh Nguyen Stoneandco · Stoneandco'],
            [
                'sku_code' => 'Staff Performance Clinic supply 1 · Minh Nguyen Stoneandco · Stoneandco',
                'last_cost' => 1212.00,
                'min_order' => 44,
                'warehouse_name' => 'Minh Nguyen Stoneandco',
                'supply_note' => 'Staff Performance Clinic supply 1 · Minh Nguyen Stoneandco · Stoneandco is a healthcare row for Stoneandco in Busan, South Korea. The amount on this row is 1212.00 KRW. It belongs on the Suppliers · Staff Performance Clinic book and is not reused by another application.',
                'tax_number' => 'Busan Tax number 1'
            ]
        );
        StaffPerformanceClinicSupply::query()->updateOrCreate(
            ['sku_code' => 'Staff Performance Clinic supply 2 · Aya Tran Stoneandco · Stoneandco'],
            [
                'sku_code' => 'Staff Performance Clinic supply 2 · Aya Tran Stoneandco · Stoneandco',
                'last_cost' => 1236.00,
                'min_order' => 49,
                'warehouse_name' => 'Aya Tran Stoneandco',
                'supply_note' => 'Staff Performance Clinic supply 2 · Aya Tran Stoneandco · Stoneandco is a healthcare row for Stoneandco in Busan, South Korea. The amount on this row is 1236.00 KRW. It belongs on the Suppliers · Staff Performance Clinic book and is not reused by another application.',
                'tax_number' => 'Busan Tax number 2'
            ]
        );
        StaffPerformanceClinicSupply::query()->updateOrCreate(
            ['sku_code' => 'Staff Performance Clinic supply 3 · Wei Nguyen Stoneandco · Stoneandco'],
            [
                'sku_code' => 'Staff Performance Clinic supply 3 · Wei Nguyen Stoneandco · Stoneandco',
                'last_cost' => 1260.00,
                'min_order' => 54,
                'warehouse_name' => 'Wei Nguyen Stoneandco',
                'supply_note' => 'Staff Performance Clinic supply 3 · Wei Nguyen Stoneandco · Stoneandco is a healthcare row for Stoneandco in Busan, South Korea. The amount on this row is 1260.00 KRW. It belongs on the Suppliers · Staff Performance Clinic book and is not reused by another application.',
                'tax_number' => 'Busan Tax number 3'
            ]
        );
        StaffPerformanceClinicSupply::query()->updateOrCreate(
            ['sku_code' => 'Staff Performance Clinic supply 4 · Haruto Tran Stoneandco · Stoneandco'],
            [
                'sku_code' => 'Staff Performance Clinic supply 4 · Haruto Tran Stoneandco · Stoneandco',
                'last_cost' => 1284.00,
                'min_order' => 59,
                'warehouse_name' => 'Haruto Tran Stoneandco',
                'supply_note' => 'Staff Performance Clinic supply 4 · Haruto Tran Stoneandco · Stoneandco is a healthcare row for Stoneandco in Busan, South Korea. The amount on this row is 1284.00 KRW. It belongs on the Suppliers · Staff Performance Clinic book and is not reused by another application.',
                'tax_number' => 'Busan Tax number 4'
            ]
        );
        StaffPerformanceClinicDiary::query()->updateOrCreate(
            ['witness_name' => 'Staff Performance Clinic diary 1 · Linh Nguyen Stoneandco · Stoneandco'],
            [
                'witness_name' => 'Staff Performance Clinic diary 1 · Linh Nguyen Stoneandco · Stoneandco',
                'minutes_spent' => 44,
                'next_step' => 'Busan Next step 1',
                'happened_at' => '2026-12-16 08:15:00',
                'follow_up_on' => '2026-12-16',
                'entry_body' => 'Staff Performance Clinic diary 1 · Linh Nguyen Stoneandco · Stoneandco is a healthcare row for Stoneandco in Busan, South Korea. The amount on this row is 1223.00 KRW. It belongs on the Diary · Stoneandco book and is not reused by another application.'
            ]
        );
        StaffPerformanceClinicDiary::query()->updateOrCreate(
            ['witness_name' => 'Staff Performance Clinic diary 2 · Jiwoo Tran Stoneandco · Stoneandco'],
            [
                'witness_name' => 'Staff Performance Clinic diary 2 · Jiwoo Tran Stoneandco · Stoneandco',
                'minutes_spent' => 49,
                'next_step' => 'Busan Next step 2',
                'happened_at' => '2026-12-17 09:15:00',
                'follow_up_on' => '2026-12-17',
                'entry_body' => 'Staff Performance Clinic diary 2 · Jiwoo Tran Stoneandco · Stoneandco is a healthcare row for Stoneandco in Busan, South Korea. The amount on this row is 1247.00 KRW. It belongs on the Diary · Stoneandco book and is not reused by another application.'
            ]
        );
        StaffPerformanceClinicDiary::query()->updateOrCreate(
            ['witness_name' => 'Staff Performance Clinic diary 3 · An Nguyen Stoneandco · Stoneandco'],
            [
                'witness_name' => 'Staff Performance Clinic diary 3 · An Nguyen Stoneandco · Stoneandco',
                'minutes_spent' => 54,
                'next_step' => 'Busan Next step 3',
                'happened_at' => '2026-12-18 10:15:00',
                'follow_up_on' => '2026-12-18',
                'entry_body' => 'Staff Performance Clinic diary 3 · An Nguyen Stoneandco · Stoneandco is a healthcare row for Stoneandco in Busan, South Korea. The amount on this row is 1271.00 KRW. It belongs on the Diary · Stoneandco book and is not reused by another application.'
            ]
        );
        StaffPerformanceClinicDiary::query()->updateOrCreate(
            ['witness_name' => 'Staff Performance Clinic diary 4 · Riku Tran Stoneandco · Stoneandco'],
            [
                'witness_name' => 'Staff Performance Clinic diary 4 · Riku Tran Stoneandco · Stoneandco',
                'minutes_spent' => 59,
                'next_step' => 'Busan Next step 4',
                'happened_at' => '2026-12-19 11:15:00',
                'follow_up_on' => '2026-12-19',
                'entry_body' => 'Staff Performance Clinic diary 4 · Riku Tran Stoneandco · Stoneandco is a healthcare row for Stoneandco in Busan, South Korea. The amount on this row is 1295.00 KRW. It belongs on the Diary · Stoneandco book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'staff-performance-clinic-open'],
            [
                'title' => 'How Stoneandco opens Staff Performance Clinic',
                'excerpt' => 'For healthcare in Busan, Stoneandco uses Staff Performance Clinic instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Stoneandco in Busan runs Staff Performance Clinic from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'staff-performance-clinic-monday'],
            [
                'title' => 'Staff Performance Clinic Monday checklist',
                'category' => 'healthcare',
                'body' => 'Open Staff Performance Clinic, then Money · Stoneandco, then Diary · Stoneandco. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
