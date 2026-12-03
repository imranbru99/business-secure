<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\BusinessSecureRecord;
use App\Models\BusinessSecureParty;
use App\Models\BusinessSecureCash;
use App\Models\BusinessSecureCrew;
use App\Models\BusinessSecureSupply;
use App\Models\BusinessSecureDiary;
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
                'name' => 'Crownwest Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4400000979',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@business-secure.test'],
            [
                'name' => 'Elena Costa Crownwest',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+44000009791',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@business-secure.test'],
            [
                'name' => 'Jonas Moreau Crownwest',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+44000009792',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Crownwest',
            'legal_name' => 'Crownwest Business Secure',
            'tagline' => 'Business Secure in London',
            'brand_color' => '#b45309',
            'logo_path' => 'brand/logo.svg',
            'country' => 'United Kingdom',
            'city' => 'London',
            'currency' => 'GBP',
            'address' => '1079 High Street, London, United Kingdom',
            'timezone' => 'Europe/London',
            'locale' => 'en_GB',
            'company_phone' => '+4400000979',
            'company_email' => 'hello@business-secure.test',
            'whatsapp' => '4400000979',
            'service_area' => 'London, United Kingdom',
            'tax_name' => 'VAT',
            'tax_rate' => '20',
            'invoice_prefix' => 'CROW-0979',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                BusinessSecureRecord::query()->updateOrCreate(
            ['job_title' => 'Business Secure record 1 · Elena Costa Crownwest · Crownwest'],
            [
                'job_title' => 'Business Secure record 1 · Elena Costa Crownwest · Crownwest',
                'booked_for' => '2026-12-08 08:15:00',
                'due_on' => '2026-12-08',
                'opened_on' => '2026-12-08',
                'channel_name' => 'Elena Costa Crownwest',
                'location_name' => 'Elena Costa Crownwest'
            ]
        );
        BusinessSecureRecord::query()->updateOrCreate(
            ['job_title' => 'Business Secure record 2 · Jonas Moreau Crownwest · Crownwest'],
            [
                'job_title' => 'Business Secure record 2 · Jonas Moreau Crownwest · Crownwest',
                'booked_for' => '2026-12-09 09:15:00',
                'due_on' => '2026-12-09',
                'opened_on' => '2026-12-09',
                'channel_name' => 'Jonas Moreau Crownwest',
                'location_name' => 'Jonas Moreau Crownwest'
            ]
        );
        BusinessSecureRecord::query()->updateOrCreate(
            ['job_title' => 'Business Secure record 3 · Ines Costa Crownwest · Crownwest'],
            [
                'job_title' => 'Business Secure record 3 · Ines Costa Crownwest · Crownwest',
                'booked_for' => '2026-12-10 10:15:00',
                'due_on' => '2026-12-10',
                'opened_on' => '2026-12-10',
                'channel_name' => 'Ines Costa Crownwest',
                'location_name' => 'Ines Costa Crownwest'
            ]
        );
        BusinessSecureRecord::query()->updateOrCreate(
            ['job_title' => 'Business Secure record 4 · Hugo Moreau Crownwest · Crownwest'],
            [
                'job_title' => 'Business Secure record 4 · Hugo Moreau Crownwest · Crownwest',
                'booked_for' => '2026-12-11 11:15:00',
                'due_on' => '2026-12-11',
                'opened_on' => '2026-12-11',
                'channel_name' => 'Hugo Moreau Crownwest',
                'location_name' => 'Hugo Moreau Crownwest'
            ]
        );
        BusinessSecureParty::query()->updateOrCreate(
            ['account_name' => 'Business Secure party 1 · Greta Costa Crownwest · Crownwest'],
            [
                'account_name' => 'Business Secure party 1 · Greta Costa Crownwest · Crownwest',
                'phone_no' => 'London Phone 1',
                'city_name' => 'Greta Costa Crownwest',
                'money_amount' => 4252.00,
                'handler_name' => 'Greta Costa Crownwest',
                'balance_due' => 4252.00
            ]
        );
        BusinessSecureParty::query()->updateOrCreate(
            ['account_name' => 'Business Secure party 2 · Luca Moreau Crownwest · Crownwest'],
            [
                'account_name' => 'Business Secure party 2 · Luca Moreau Crownwest · Crownwest',
                'phone_no' => 'London Phone 2',
                'city_name' => 'Luca Moreau Crownwest',
                'money_amount' => 4276.00,
                'handler_name' => 'Luca Moreau Crownwest',
                'balance_due' => 4276.00
            ]
        );
        BusinessSecureParty::query()->updateOrCreate(
            ['account_name' => 'Business Secure party 3 · Freya Costa Crownwest · Crownwest'],
            [
                'account_name' => 'Business Secure party 3 · Freya Costa Crownwest · Crownwest',
                'phone_no' => 'London Phone 3',
                'city_name' => 'Freya Costa Crownwest',
                'money_amount' => 4300.00,
                'handler_name' => 'Freya Costa Crownwest',
                'balance_due' => 4300.00
            ]
        );
        BusinessSecureParty::query()->updateOrCreate(
            ['account_name' => 'Business Secure party 4 · Mateo Moreau Crownwest · Crownwest'],
            [
                'account_name' => 'Business Secure party 4 · Mateo Moreau Crownwest · Crownwest',
                'phone_no' => 'London Phone 4',
                'city_name' => 'Mateo Moreau Crownwest',
                'money_amount' => 4324.00,
                'handler_name' => 'Mateo Moreau Crownwest',
                'balance_due' => 4324.00
            ]
        );
        BusinessSecureCash::query()->updateOrCreate(
            ['money_title' => 'Business Secure cash 1 · Clara Costa Crownwest · Crownwest'],
            [
                'money_title' => 'Business Secure cash 1 · Clara Costa Crownwest · Crownwest',
                'payer_name' => 'Clara Costa Crownwest',
                'paid_amount' => 4263.00,
                'currency_code' => 'London Currency 1',
                'late_fee' => 4263.00,
                'money_note' => 'Business Secure cash 1 · Clara Costa Crownwest · Crownwest is a local business row for Crownwest in London, United Kingdom. The amount on this row is 4263.00 GBP. It belongs on the Money · Crownwest book and is not reused by another application.'
            ]
        );
        BusinessSecureCash::query()->updateOrCreate(
            ['money_title' => 'Business Secure cash 2 · Soren Moreau Crownwest · Crownwest'],
            [
                'money_title' => 'Business Secure cash 2 · Soren Moreau Crownwest · Crownwest',
                'payer_name' => 'Soren Moreau Crownwest',
                'paid_amount' => 4287.00,
                'currency_code' => 'London Currency 2',
                'late_fee' => 4287.00,
                'money_note' => 'Business Secure cash 2 · Soren Moreau Crownwest · Crownwest is a local business row for Crownwest in London, United Kingdom. The amount on this row is 4287.00 GBP. It belongs on the Money · Crownwest book and is not reused by another application.'
            ]
        );
        BusinessSecureCash::query()->updateOrCreate(
            ['money_title' => 'Business Secure cash 3 · Petra Costa Crownwest · Crownwest'],
            [
                'money_title' => 'Business Secure cash 3 · Petra Costa Crownwest · Crownwest',
                'payer_name' => 'Petra Costa Crownwest',
                'paid_amount' => 4311.00,
                'currency_code' => 'London Currency 3',
                'late_fee' => 4311.00,
                'money_note' => 'Business Secure cash 3 · Petra Costa Crownwest · Crownwest is a local business row for Crownwest in London, United Kingdom. The amount on this row is 4311.00 GBP. It belongs on the Money · Crownwest book and is not reused by another application.'
            ]
        );
        BusinessSecureCash::query()->updateOrCreate(
            ['money_title' => 'Business Secure cash 4 · Nolan Moreau Crownwest · Crownwest'],
            [
                'money_title' => 'Business Secure cash 4 · Nolan Moreau Crownwest · Crownwest',
                'payer_name' => 'Nolan Moreau Crownwest',
                'paid_amount' => 4335.00,
                'currency_code' => 'London Currency 4',
                'late_fee' => 4335.00,
                'money_note' => 'Business Secure cash 4 · Nolan Moreau Crownwest · Crownwest is a local business row for Crownwest in London, United Kingdom. The amount on this row is 4335.00 GBP. It belongs on the Money · Crownwest book and is not reused by another application.'
            ]
        );
        BusinessSecureCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Secure crew 1 · Elena Costa Crownwest · Crownwest'],
            [
                'crew_name' => 'Business Secure crew 1 · Elena Costa Crownwest · Crownwest',
                'shift_name' => 'open',
                'hourly_rate' => 4274.00,
                'phone_no' => 'London Phone 1',
                'hired_on' => '2026-12-08',
                'station_name' => 'Elena Costa Crownwest'
            ]
        );
        BusinessSecureCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Secure crew 2 · Jonas Moreau Crownwest · Crownwest'],
            [
                'crew_name' => 'Business Secure crew 2 · Jonas Moreau Crownwest · Crownwest',
                'shift_name' => 'mid',
                'hourly_rate' => 4298.00,
                'phone_no' => 'London Phone 2',
                'hired_on' => '2026-12-09',
                'station_name' => 'Jonas Moreau Crownwest'
            ]
        );
        BusinessSecureCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Secure crew 3 · Ines Costa Crownwest · Crownwest'],
            [
                'crew_name' => 'Business Secure crew 3 · Ines Costa Crownwest · Crownwest',
                'shift_name' => 'close',
                'hourly_rate' => 4322.00,
                'phone_no' => 'London Phone 3',
                'hired_on' => '2026-12-10',
                'station_name' => 'Ines Costa Crownwest'
            ]
        );
        BusinessSecureCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Secure crew 4 · Hugo Moreau Crownwest · Crownwest'],
            [
                'crew_name' => 'Business Secure crew 4 · Hugo Moreau Crownwest · Crownwest',
                'shift_name' => 'night',
                'hourly_rate' => 4346.00,
                'phone_no' => 'London Phone 4',
                'hired_on' => '2026-12-11',
                'station_name' => 'Hugo Moreau Crownwest'
            ]
        );
        BusinessSecureSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Secure supply 1 · Greta Costa Crownwest · Crownwest'],
            [
                'supplier_name' => 'Business Secure supply 1 · Greta Costa Crownwest · Crownwest',
                'sku_code' => 'London Supplier SKU 1',
                'pack_qty' => 81,
                'next_delivery' => '2026-12-08',
                'supply_note' => 'Business Secure supply 1 · Greta Costa Crownwest · Crownwest is a local business row for Crownwest in London, United Kingdom. The amount on this row is 4285.00 GBP. It belongs on the Suppliers · Business Secure book and is not reused by another application.',
                'tax_number' => 'London Tax number 1'
            ]
        );
        BusinessSecureSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Secure supply 2 · Luca Moreau Crownwest · Crownwest'],
            [
                'supplier_name' => 'Business Secure supply 2 · Luca Moreau Crownwest · Crownwest',
                'sku_code' => 'London Supplier SKU 2',
                'pack_qty' => 86,
                'next_delivery' => '2026-12-09',
                'supply_note' => 'Business Secure supply 2 · Luca Moreau Crownwest · Crownwest is a local business row for Crownwest in London, United Kingdom. The amount on this row is 4309.00 GBP. It belongs on the Suppliers · Business Secure book and is not reused by another application.',
                'tax_number' => 'London Tax number 2'
            ]
        );
        BusinessSecureSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Secure supply 3 · Freya Costa Crownwest · Crownwest'],
            [
                'supplier_name' => 'Business Secure supply 3 · Freya Costa Crownwest · Crownwest',
                'sku_code' => 'London Supplier SKU 3',
                'pack_qty' => 91,
                'next_delivery' => '2026-12-10',
                'supply_note' => 'Business Secure supply 3 · Freya Costa Crownwest · Crownwest is a local business row for Crownwest in London, United Kingdom. The amount on this row is 4333.00 GBP. It belongs on the Suppliers · Business Secure book and is not reused by another application.',
                'tax_number' => 'London Tax number 3'
            ]
        );
        BusinessSecureSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Secure supply 4 · Mateo Moreau Crownwest · Crownwest'],
            [
                'supplier_name' => 'Business Secure supply 4 · Mateo Moreau Crownwest · Crownwest',
                'sku_code' => 'London Supplier SKU 4',
                'pack_qty' => 6,
                'next_delivery' => '2026-12-11',
                'supply_note' => 'Business Secure supply 4 · Mateo Moreau Crownwest · Crownwest is a local business row for Crownwest in London, United Kingdom. The amount on this row is 4357.00 GBP. It belongs on the Suppliers · Business Secure book and is not reused by another application.',
                'tax_number' => 'London Tax number 4'
            ]
        );
        BusinessSecureDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Secure diary 1 · Clara Costa Crownwest · Crownwest'],
            [
                'entry_title' => 'Business Secure diary 1 · Clara Costa Crownwest · Crownwest',
                'happened_at' => '2026-12-08 08:15:00',
                'location_name' => 'Clara Costa Crownwest',
                'follow_up_on' => '2026-12-08',
                'next_step' => 'London Next step 1',
                'diary_note' => 'Business Secure diary 1 · Clara Costa Crownwest · Crownwest is a local business row for Crownwest in London, United Kingdom. The amount on this row is 4296.00 GBP. It belongs on the Diary · Crownwest book and is not reused by another application.'
            ]
        );
        BusinessSecureDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Secure diary 2 · Soren Moreau Crownwest · Crownwest'],
            [
                'entry_title' => 'Business Secure diary 2 · Soren Moreau Crownwest · Crownwest',
                'happened_at' => '2026-12-09 09:15:00',
                'location_name' => 'Soren Moreau Crownwest',
                'follow_up_on' => '2026-12-09',
                'next_step' => 'London Next step 2',
                'diary_note' => 'Business Secure diary 2 · Soren Moreau Crownwest · Crownwest is a local business row for Crownwest in London, United Kingdom. The amount on this row is 4320.00 GBP. It belongs on the Diary · Crownwest book and is not reused by another application.'
            ]
        );
        BusinessSecureDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Secure diary 3 · Petra Costa Crownwest · Crownwest'],
            [
                'entry_title' => 'Business Secure diary 3 · Petra Costa Crownwest · Crownwest',
                'happened_at' => '2026-12-10 10:15:00',
                'location_name' => 'Petra Costa Crownwest',
                'follow_up_on' => '2026-12-10',
                'next_step' => 'London Next step 3',
                'diary_note' => 'Business Secure diary 3 · Petra Costa Crownwest · Crownwest is a local business row for Crownwest in London, United Kingdom. The amount on this row is 4344.00 GBP. It belongs on the Diary · Crownwest book and is not reused by another application.'
            ]
        );
        BusinessSecureDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Secure diary 4 · Nolan Moreau Crownwest · Crownwest'],
            [
                'entry_title' => 'Business Secure diary 4 · Nolan Moreau Crownwest · Crownwest',
                'happened_at' => '2026-12-11 11:15:00',
                'location_name' => 'Nolan Moreau Crownwest',
                'follow_up_on' => '2026-12-11',
                'next_step' => 'London Next step 4',
                'diary_note' => 'Business Secure diary 4 · Nolan Moreau Crownwest · Crownwest is a local business row for Crownwest in London, United Kingdom. The amount on this row is 4368.00 GBP. It belongs on the Diary · Crownwest book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'business-secure-open'],
            [
                'title' => 'How Crownwest opens Business Secure',
                'excerpt' => 'Crownwest keeps Business Secure on one screen so a local business team in London can see jobs, stock, and cash together.',
                'body' => 'Crownwest in London runs Business Secure from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'business-secure-monday'],
            [
                'title' => 'Business Secure Monday checklist',
                'category' => 'local business',
                'body' => 'Open Business Secure, then Money · Crownwest, then Diary · Crownwest. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
