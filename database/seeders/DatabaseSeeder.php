<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RetailStaffSchedulerRecord;
use App\Models\RetailStaffSchedulerParty;
use App\Models\RetailStaffSchedulerCash;
use App\Models\RetailStaffSchedulerCrew;
use App\Models\RetailStaffSchedulerSupply;
use App\Models\RetailStaffSchedulerDiary;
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
                'name' => 'Quietlane Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4900000015',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@retail-staff-scheduler.test'],
            [
                'name' => 'Elena Silva Quietlane',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+49000000151',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@retail-staff-scheduler.test'],
            [
                'name' => 'Jonas Horvat Quietlane',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+49000000152',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Quietlane',
            'legal_name' => 'Quietlane Retail Staff Scheduler',
            'tagline' => 'Retail Staff Scheduler in Berlin',
            'brand_color' => '#9a3412',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Germany',
            'city' => 'Berlin',
            'currency' => 'EUR',
            'address' => '115 Friedrichstrasse, Berlin, Germany',
            'timezone' => 'Europe/Berlin',
            'locale' => 'de_DE',
            'company_phone' => '+4900000015',
            'company_email' => 'hello@retail-staff-scheduler.test',
            'whatsapp' => '4900000015',
            'service_area' => 'Berlin, Germany',
            'tax_name' => 'MwSt',
            'tax_rate' => '19',
            'invoice_prefix' => 'QUIE-0015',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                RetailStaffSchedulerRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Staff Scheduler record 1 · Elena Silva · Quietlane'],
            [
                'counter_name' => 'Retail Staff Scheduler record 1 · Elena Silva · Quietlane',
                'sku_code' => 'Berlin SKU 1',
                'aisle_code' => 'Berlin Aisle 1',
                'on_hand' => 17,
                'window_start' => '2026-12-16 08:15:00',
                'source_name' => 'Elena Silva'
            ]
        );
        RetailStaffSchedulerRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Staff Scheduler record 2 · Jonas Horvat · Quietlane'],
            [
                'counter_name' => 'Retail Staff Scheduler record 2 · Jonas Horvat · Quietlane',
                'sku_code' => 'Berlin SKU 2',
                'aisle_code' => 'Berlin Aisle 2',
                'on_hand' => 22,
                'window_start' => '2026-12-17 09:15:00',
                'source_name' => 'Jonas Horvat'
            ]
        );
        RetailStaffSchedulerRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Staff Scheduler record 3 · Ines Silva · Quietlane'],
            [
                'counter_name' => 'Retail Staff Scheduler record 3 · Ines Silva · Quietlane',
                'sku_code' => 'Berlin SKU 3',
                'aisle_code' => 'Berlin Aisle 3',
                'on_hand' => 27,
                'window_start' => '2026-12-18 10:15:00',
                'source_name' => 'Ines Silva'
            ]
        );
        RetailStaffSchedulerRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Staff Scheduler record 4 · Hugo Horvat · Quietlane'],
            [
                'counter_name' => 'Retail Staff Scheduler record 4 · Hugo Horvat · Quietlane',
                'sku_code' => 'Berlin SKU 4',
                'aisle_code' => 'Berlin Aisle 4',
                'on_hand' => 32,
                'window_start' => '2026-12-19 11:15:00',
                'source_name' => 'Hugo Horvat'
            ]
        );
        RetailStaffSchedulerParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Staff Scheduler party 1 · Greta Silva · Quietlane'],
            [
                'shopper_name' => 'Retail Staff Scheduler party 1 · Greta Silva · Quietlane',
                'loyalty_code' => 'Berlin Loyalty code 1',
                'visit_count' => 17,
                'lifetime_spend' => 336.00,
                'due_on' => '2026-12-16',
                'balance_due' => 336.00
            ]
        );
        RetailStaffSchedulerParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Staff Scheduler party 2 · Luca Horvat · Quietlane'],
            [
                'shopper_name' => 'Retail Staff Scheduler party 2 · Luca Horvat · Quietlane',
                'loyalty_code' => 'Berlin Loyalty code 2',
                'visit_count' => 22,
                'lifetime_spend' => 360.00,
                'due_on' => '2026-12-17',
                'balance_due' => 360.00
            ]
        );
        RetailStaffSchedulerParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Staff Scheduler party 3 · Freya Silva · Quietlane'],
            [
                'shopper_name' => 'Retail Staff Scheduler party 3 · Freya Silva · Quietlane',
                'loyalty_code' => 'Berlin Loyalty code 3',
                'visit_count' => 27,
                'lifetime_spend' => 384.00,
                'due_on' => '2026-12-18',
                'balance_due' => 384.00
            ]
        );
        RetailStaffSchedulerParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Staff Scheduler party 4 · Mateo Horvat · Quietlane'],
            [
                'shopper_name' => 'Retail Staff Scheduler party 4 · Mateo Horvat · Quietlane',
                'loyalty_code' => 'Berlin Loyalty code 4',
                'visit_count' => 32,
                'lifetime_spend' => 408.00,
                'due_on' => '2026-12-19',
                'balance_due' => 408.00
            ]
        );
        RetailStaffSchedulerCash::query()->updateOrCreate(
            ['money_title' => 'Retail Staff Scheduler cash 1 · Clara Silva · Quietlane'],
            [
                'money_title' => 'Retail Staff Scheduler cash 1 · Clara Silva · Quietlane',
                'payer_name' => 'Clara Silva',
                'due_on' => '2026-12-16',
                'receipt_sent' => true,
                'late_fee' => 347.00,
                'money_note' => 'Retail Staff Scheduler cash 1 · Clara Silva · Quietlane is a retail row for Quietlane in Berlin, Germany. The amount on this row is 347.00 EUR. It belongs on the Money · Quietlane book and is not reused by another application.'
            ]
        );
        RetailStaffSchedulerCash::query()->updateOrCreate(
            ['money_title' => 'Retail Staff Scheduler cash 2 · Soren Horvat · Quietlane'],
            [
                'money_title' => 'Retail Staff Scheduler cash 2 · Soren Horvat · Quietlane',
                'payer_name' => 'Soren Horvat',
                'due_on' => '2026-12-17',
                'receipt_sent' => false,
                'late_fee' => 371.00,
                'money_note' => 'Retail Staff Scheduler cash 2 · Soren Horvat · Quietlane is a retail row for Quietlane in Berlin, Germany. The amount on this row is 371.00 EUR. It belongs on the Money · Quietlane book and is not reused by another application.'
            ]
        );
        RetailStaffSchedulerCash::query()->updateOrCreate(
            ['money_title' => 'Retail Staff Scheduler cash 3 · Petra Silva · Quietlane'],
            [
                'money_title' => 'Retail Staff Scheduler cash 3 · Petra Silva · Quietlane',
                'payer_name' => 'Petra Silva',
                'due_on' => '2026-12-18',
                'receipt_sent' => true,
                'late_fee' => 395.00,
                'money_note' => 'Retail Staff Scheduler cash 3 · Petra Silva · Quietlane is a retail row for Quietlane in Berlin, Germany. The amount on this row is 395.00 EUR. It belongs on the Money · Quietlane book and is not reused by another application.'
            ]
        );
        RetailStaffSchedulerCash::query()->updateOrCreate(
            ['money_title' => 'Retail Staff Scheduler cash 4 · Nolan Horvat · Quietlane'],
            [
                'money_title' => 'Retail Staff Scheduler cash 4 · Nolan Horvat · Quietlane',
                'payer_name' => 'Nolan Horvat',
                'due_on' => '2026-12-19',
                'receipt_sent' => false,
                'late_fee' => 419.00,
                'money_note' => 'Retail Staff Scheduler cash 4 · Nolan Horvat · Quietlane is a retail row for Quietlane in Berlin, Germany. The amount on this row is 419.00 EUR. It belongs on the Money · Quietlane book and is not reused by another application.'
            ]
        );
        RetailStaffSchedulerCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Staff Scheduler crew 1 · Elena Silva Quietlane · Quietlane'],
            [
                'crew_name' => 'Retail Staff Scheduler crew 1 · Elena Silva Quietlane · Quietlane',
                'role_title' => 'Berlin Role title 1',
                'phone_no' => 'Berlin Phone 1',
                'station_name' => 'Elena Silva Quietlane',
                'badge_code' => 'Berlin Badge 1',
                'emergency_name' => 'Elena Silva Quietlane'
            ]
        );
        RetailStaffSchedulerCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Staff Scheduler crew 2 · Jonas Horvat Quietlane · Quietlane'],
            [
                'crew_name' => 'Retail Staff Scheduler crew 2 · Jonas Horvat Quietlane · Quietlane',
                'role_title' => 'Berlin Role title 2',
                'phone_no' => 'Berlin Phone 2',
                'station_name' => 'Jonas Horvat Quietlane',
                'badge_code' => 'Berlin Badge 2',
                'emergency_name' => 'Jonas Horvat Quietlane'
            ]
        );
        RetailStaffSchedulerCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Staff Scheduler crew 3 · Ines Silva Quietlane · Quietlane'],
            [
                'crew_name' => 'Retail Staff Scheduler crew 3 · Ines Silva Quietlane · Quietlane',
                'role_title' => 'Berlin Role title 3',
                'phone_no' => 'Berlin Phone 3',
                'station_name' => 'Ines Silva Quietlane',
                'badge_code' => 'Berlin Badge 3',
                'emergency_name' => 'Ines Silva Quietlane'
            ]
        );
        RetailStaffSchedulerCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Staff Scheduler crew 4 · Hugo Horvat Quietlane · Quietlane'],
            [
                'crew_name' => 'Retail Staff Scheduler crew 4 · Hugo Horvat Quietlane · Quietlane',
                'role_title' => 'Berlin Role title 4',
                'phone_no' => 'Berlin Phone 4',
                'station_name' => 'Hugo Horvat Quietlane',
                'badge_code' => 'Berlin Badge 4',
                'emergency_name' => 'Hugo Horvat Quietlane'
            ]
        );
        RetailStaffSchedulerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Staff Scheduler supply 1 · Greta Silva Quietlane · Quietlane'],
            [
                'supplier_name' => 'Retail Staff Scheduler supply 1 · Greta Silva Quietlane · Quietlane',
                'item_name' => 'Greta Silva Quietlane',
                'lead_days' => 17,
                'min_order' => 17,
                'quality_ok' => true,
                'supply_note' => 'Retail Staff Scheduler supply 1 · Greta Silva Quietlane · Quietlane is a retail row for Quietlane in Berlin, Germany. The amount on this row is 369.00 EUR. It belongs on the Suppliers · Retail Staff Scheduler book and is not reused by another application.'
            ]
        );
        RetailStaffSchedulerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Staff Scheduler supply 2 · Luca Horvat Quietlane · Quietlane'],
            [
                'supplier_name' => 'Retail Staff Scheduler supply 2 · Luca Horvat Quietlane · Quietlane',
                'item_name' => 'Luca Horvat Quietlane',
                'lead_days' => 22,
                'min_order' => 22,
                'quality_ok' => false,
                'supply_note' => 'Retail Staff Scheduler supply 2 · Luca Horvat Quietlane · Quietlane is a retail row for Quietlane in Berlin, Germany. The amount on this row is 393.00 EUR. It belongs on the Suppliers · Retail Staff Scheduler book and is not reused by another application.'
            ]
        );
        RetailStaffSchedulerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Staff Scheduler supply 3 · Freya Silva Quietlane · Quietlane'],
            [
                'supplier_name' => 'Retail Staff Scheduler supply 3 · Freya Silva Quietlane · Quietlane',
                'item_name' => 'Freya Silva Quietlane',
                'lead_days' => 27,
                'min_order' => 27,
                'quality_ok' => true,
                'supply_note' => 'Retail Staff Scheduler supply 3 · Freya Silva Quietlane · Quietlane is a retail row for Quietlane in Berlin, Germany. The amount on this row is 417.00 EUR. It belongs on the Suppliers · Retail Staff Scheduler book and is not reused by another application.'
            ]
        );
        RetailStaffSchedulerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Staff Scheduler supply 4 · Mateo Horvat Quietlane · Quietlane'],
            [
                'supplier_name' => 'Retail Staff Scheduler supply 4 · Mateo Horvat Quietlane · Quietlane',
                'item_name' => 'Mateo Horvat Quietlane',
                'lead_days' => 32,
                'min_order' => 32,
                'quality_ok' => false,
                'supply_note' => 'Retail Staff Scheduler supply 4 · Mateo Horvat Quietlane · Quietlane is a retail row for Quietlane in Berlin, Germany. The amount on this row is 441.00 EUR. It belongs on the Suppliers · Retail Staff Scheduler book and is not reused by another application.'
            ]
        );
        RetailStaffSchedulerDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Staff Scheduler diary 1 · Clara Silva Quietlane · Quietlane'],
            [
                'entry_title' => 'Retail Staff Scheduler diary 1 · Clara Silva Quietlane · Quietlane',
                'happened_on' => '2026-12-16',
                'entry_body' => 'Retail Staff Scheduler diary 1 · Clara Silva Quietlane · Quietlane is a retail row for Quietlane in Berlin, Germany. The amount on this row is 380.00 EUR. It belongs on the Diary · Quietlane book and is not reused by another application.',
                'severity' => 'info',
                'public_flag' => true,
                'next_step' => 'Berlin Next step 1'
            ]
        );
        RetailStaffSchedulerDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Staff Scheduler diary 2 · Soren Horvat Quietlane · Quietlane'],
            [
                'entry_title' => 'Retail Staff Scheduler diary 2 · Soren Horvat Quietlane · Quietlane',
                'happened_on' => '2026-12-17',
                'entry_body' => 'Retail Staff Scheduler diary 2 · Soren Horvat Quietlane · Quietlane is a retail row for Quietlane in Berlin, Germany. The amount on this row is 404.00 EUR. It belongs on the Diary · Quietlane book and is not reused by another application.',
                'severity' => 'watch',
                'public_flag' => false,
                'next_step' => 'Berlin Next step 2'
            ]
        );
        RetailStaffSchedulerDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Staff Scheduler diary 3 · Petra Silva Quietlane · Quietlane'],
            [
                'entry_title' => 'Retail Staff Scheduler diary 3 · Petra Silva Quietlane · Quietlane',
                'happened_on' => '2026-12-18',
                'entry_body' => 'Retail Staff Scheduler diary 3 · Petra Silva Quietlane · Quietlane is a retail row for Quietlane in Berlin, Germany. The amount on this row is 428.00 EUR. It belongs on the Diary · Quietlane book and is not reused by another application.',
                'severity' => 'act',
                'public_flag' => true,
                'next_step' => 'Berlin Next step 3'
            ]
        );
        RetailStaffSchedulerDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Staff Scheduler diary 4 · Nolan Horvat Quietlane · Quietlane'],
            [
                'entry_title' => 'Retail Staff Scheduler diary 4 · Nolan Horvat Quietlane · Quietlane',
                'happened_on' => '2026-12-19',
                'entry_body' => 'Retail Staff Scheduler diary 4 · Nolan Horvat Quietlane · Quietlane is a retail row for Quietlane in Berlin, Germany. The amount on this row is 452.00 EUR. It belongs on the Diary · Quietlane book and is not reused by another application.',
                'severity' => 'stop',
                'public_flag' => false,
                'next_step' => 'Berlin Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'retail-staff-scheduler-open'],
            [
                'title' => 'How Quietlane opens Retail Staff Scheduler',
                'excerpt' => 'Quietlane\'s Retail Staff Scheduler is the retail record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Quietlane in Berlin runs Retail Staff Scheduler from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'retail-staff-scheduler-monday'],
            [
                'title' => 'Retail Staff Scheduler Monday checklist',
                'category' => 'retail',
                'body' => 'Open Retail Staff Scheduler, then Money · Quietlane, then Diary · Quietlane. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
