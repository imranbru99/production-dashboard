<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ProductionDashboardRecord;
use App\Models\ProductionDashboardParty;
use App\Models\ProductionDashboardCash;
use App\Models\ProductionDashboardCrew;
use App\Models\ProductionDashboardSupply;
use App\Models\ProductionDashboardDiary;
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
                'name' => 'Copperhouse Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+3900000157',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@production-dashboard.test'],
            [
                'name' => 'Elena Vogel Copperhouse',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+39000001571',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@production-dashboard.test'],
            [
                'name' => 'Jonas Novak Copperhouse',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+39000001572',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Copperhouse',
            'legal_name' => 'Copperhouse Production Dashboard',
            'tagline' => 'Production Dashboard in Rome',
            'brand_color' => '#1e3a8a',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Italy',
            'city' => 'Rome',
            'currency' => 'EUR',
            'address' => '257 Via del Corso, Rome, Italy',
            'timezone' => 'Europe/Rome',
            'locale' => 'it_IT',
            'company_phone' => '+3900000157',
            'company_email' => 'hello@production-dashboard.test',
            'whatsapp' => '3900000157',
            'service_area' => 'Rome, Italy',
            'tax_name' => 'IVA',
            'tax_rate' => '22',
            'invoice_prefix' => 'COPP-0157',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ProductionDashboardRecord::query()->updateOrCreate(
            ['work_order_no' => 'Production Dashboard record 1 · Elena Vogel Copperhouse · Copperhouse'],
            [
                'work_order_no' => 'Production Dashboard record 1 · Elena Vogel Copperhouse · Copperhouse',
                'batch_code' => 'Rome Batch 1',
                'qty_good' => 69,
                'unit_cost' => 3023.00,
                'due_on' => '2026-12-23',
                'money_amount' => 3023.00
            ]
        );
        ProductionDashboardRecord::query()->updateOrCreate(
            ['work_order_no' => 'Production Dashboard record 2 · Jonas Novak Copperhouse · Copperhouse'],
            [
                'work_order_no' => 'Production Dashboard record 2 · Jonas Novak Copperhouse · Copperhouse',
                'batch_code' => 'Rome Batch 2',
                'qty_good' => 74,
                'unit_cost' => 3047.00,
                'due_on' => '2026-12-24',
                'money_amount' => 3047.00
            ]
        );
        ProductionDashboardRecord::query()->updateOrCreate(
            ['work_order_no' => 'Production Dashboard record 3 · Ines Vogel Copperhouse · Copperhouse'],
            [
                'work_order_no' => 'Production Dashboard record 3 · Ines Vogel Copperhouse · Copperhouse',
                'batch_code' => 'Rome Batch 3',
                'qty_good' => 79,
                'unit_cost' => 3071.00,
                'due_on' => '2026-12-25',
                'money_amount' => 3071.00
            ]
        );
        ProductionDashboardRecord::query()->updateOrCreate(
            ['work_order_no' => 'Production Dashboard record 4 · Hugo Novak Copperhouse · Copperhouse'],
            [
                'work_order_no' => 'Production Dashboard record 4 · Hugo Novak Copperhouse · Copperhouse',
                'batch_code' => 'Rome Batch 4',
                'qty_good' => 84,
                'unit_cost' => 3095.00,
                'due_on' => '2026-12-26',
                'money_amount' => 3095.00
            ]
        );
        ProductionDashboardParty::query()->updateOrCreate(
            ['account_name' => 'Production Dashboard party 1 · Greta Vogel Copperhouse · Copperhouse'],
            [
                'account_name' => 'Production Dashboard party 1 · Greta Vogel Copperhouse · Copperhouse',
                'contact_name' => 'Greta Vogel Copperhouse',
                'city_name' => 'Greta Vogel Copperhouse',
                'since_on' => '2026-12-23',
                'source_name' => 'Greta Vogel Copperhouse',
                'sequence_no' => 69
            ]
        );
        ProductionDashboardParty::query()->updateOrCreate(
            ['account_name' => 'Production Dashboard party 2 · Luca Novak Copperhouse · Copperhouse'],
            [
                'account_name' => 'Production Dashboard party 2 · Luca Novak Copperhouse · Copperhouse',
                'contact_name' => 'Luca Novak Copperhouse',
                'city_name' => 'Luca Novak Copperhouse',
                'since_on' => '2026-12-24',
                'source_name' => 'Luca Novak Copperhouse',
                'sequence_no' => 74
            ]
        );
        ProductionDashboardParty::query()->updateOrCreate(
            ['account_name' => 'Production Dashboard party 3 · Freya Vogel Copperhouse · Copperhouse'],
            [
                'account_name' => 'Production Dashboard party 3 · Freya Vogel Copperhouse · Copperhouse',
                'contact_name' => 'Freya Vogel Copperhouse',
                'city_name' => 'Freya Vogel Copperhouse',
                'since_on' => '2026-12-25',
                'source_name' => 'Freya Vogel Copperhouse',
                'sequence_no' => 79
            ]
        );
        ProductionDashboardParty::query()->updateOrCreate(
            ['account_name' => 'Production Dashboard party 4 · Mateo Novak Copperhouse · Copperhouse'],
            [
                'account_name' => 'Production Dashboard party 4 · Mateo Novak Copperhouse · Copperhouse',
                'contact_name' => 'Mateo Novak Copperhouse',
                'city_name' => 'Mateo Novak Copperhouse',
                'since_on' => '2026-12-26',
                'source_name' => 'Mateo Novak Copperhouse',
                'sequence_no' => 84
            ]
        );
        ProductionDashboardCash::query()->updateOrCreate(
            ['money_title' => 'Production Dashboard cash 1 · Clara Vogel Copperhouse · Copperhouse'],
            [
                'money_title' => 'Production Dashboard cash 1 · Clara Vogel Copperhouse · Copperhouse',
                'method_name' => 'cash',
                'reference_code' => 'Rome Reference 1',
                'chase_on' => '2026-12-23',
                'receipt_sent' => true,
                'approved_flag' => true
            ]
        );
        ProductionDashboardCash::query()->updateOrCreate(
            ['money_title' => 'Production Dashboard cash 2 · Soren Novak Copperhouse · Copperhouse'],
            [
                'money_title' => 'Production Dashboard cash 2 · Soren Novak Copperhouse · Copperhouse',
                'method_name' => 'card',
                'reference_code' => 'Rome Reference 2',
                'chase_on' => '2026-12-24',
                'receipt_sent' => false,
                'approved_flag' => false
            ]
        );
        ProductionDashboardCash::query()->updateOrCreate(
            ['money_title' => 'Production Dashboard cash 3 · Petra Vogel Copperhouse · Copperhouse'],
            [
                'money_title' => 'Production Dashboard cash 3 · Petra Vogel Copperhouse · Copperhouse',
                'method_name' => 'transfer',
                'reference_code' => 'Rome Reference 3',
                'chase_on' => '2026-12-25',
                'receipt_sent' => true,
                'approved_flag' => true
            ]
        );
        ProductionDashboardCash::query()->updateOrCreate(
            ['money_title' => 'Production Dashboard cash 4 · Nolan Novak Copperhouse · Copperhouse'],
            [
                'money_title' => 'Production Dashboard cash 4 · Nolan Novak Copperhouse · Copperhouse',
                'method_name' => 'credit',
                'reference_code' => 'Rome Reference 4',
                'chase_on' => '2026-12-26',
                'receipt_sent' => false,
                'approved_flag' => false
            ]
        );
        ProductionDashboardCrew::query()->updateOrCreate(
            ['role_title' => 'Production Dashboard crew 1 · Elena Vogel Copperhouse · Copperhouse'],
            [
                'role_title' => 'Production Dashboard crew 1 · Elena Vogel Copperhouse · Copperhouse',
                'shift_name' => 'open',
                'hourly_rate' => 3056.00,
                'phone_no' => 'Rome Phone 1',
                'review_on' => '2026-12-23',
                'crew_note' => 'Production Dashboard crew 1 · Elena Vogel Copperhouse · Copperhouse is a manufacturing row for Copperhouse in Rome, Italy. The amount on this row is 3056.00 EUR. It belongs on the Crew · Rome book and is not reused by another application.'
            ]
        );
        ProductionDashboardCrew::query()->updateOrCreate(
            ['role_title' => 'Production Dashboard crew 2 · Jonas Novak Copperhouse · Copperhouse'],
            [
                'role_title' => 'Production Dashboard crew 2 · Jonas Novak Copperhouse · Copperhouse',
                'shift_name' => 'mid',
                'hourly_rate' => 3080.00,
                'phone_no' => 'Rome Phone 2',
                'review_on' => '2026-12-24',
                'crew_note' => 'Production Dashboard crew 2 · Jonas Novak Copperhouse · Copperhouse is a manufacturing row for Copperhouse in Rome, Italy. The amount on this row is 3080.00 EUR. It belongs on the Crew · Rome book and is not reused by another application.'
            ]
        );
        ProductionDashboardCrew::query()->updateOrCreate(
            ['role_title' => 'Production Dashboard crew 3 · Ines Vogel Copperhouse · Copperhouse'],
            [
                'role_title' => 'Production Dashboard crew 3 · Ines Vogel Copperhouse · Copperhouse',
                'shift_name' => 'close',
                'hourly_rate' => 3104.00,
                'phone_no' => 'Rome Phone 3',
                'review_on' => '2026-12-25',
                'crew_note' => 'Production Dashboard crew 3 · Ines Vogel Copperhouse · Copperhouse is a manufacturing row for Copperhouse in Rome, Italy. The amount on this row is 3104.00 EUR. It belongs on the Crew · Rome book and is not reused by another application.'
            ]
        );
        ProductionDashboardCrew::query()->updateOrCreate(
            ['role_title' => 'Production Dashboard crew 4 · Hugo Novak Copperhouse · Copperhouse'],
            [
                'role_title' => 'Production Dashboard crew 4 · Hugo Novak Copperhouse · Copperhouse',
                'shift_name' => 'night',
                'hourly_rate' => 3128.00,
                'phone_no' => 'Rome Phone 4',
                'review_on' => '2026-12-26',
                'crew_note' => 'Production Dashboard crew 4 · Hugo Novak Copperhouse · Copperhouse is a manufacturing row for Copperhouse in Rome, Italy. The amount on this row is 3128.00 EUR. It belongs on the Crew · Rome book and is not reused by another application.'
            ]
        );
        ProductionDashboardSupply::query()->updateOrCreate(
            ['item_name' => 'Production Dashboard supply 1 · Greta Vogel Copperhouse · Copperhouse'],
            [
                'item_name' => 'Production Dashboard supply 1 · Greta Vogel Copperhouse · Copperhouse',
                'sku_code' => 'Rome Supplier SKU 1',
                'pack_qty' => 69,
                'contact_name' => 'Greta Vogel Copperhouse',
                'contract_until' => '2026-12-23',
                'tax_number' => 'Rome Tax number 1'
            ]
        );
        ProductionDashboardSupply::query()->updateOrCreate(
            ['item_name' => 'Production Dashboard supply 2 · Luca Novak Copperhouse · Copperhouse'],
            [
                'item_name' => 'Production Dashboard supply 2 · Luca Novak Copperhouse · Copperhouse',
                'sku_code' => 'Rome Supplier SKU 2',
                'pack_qty' => 74,
                'contact_name' => 'Luca Novak Copperhouse',
                'contract_until' => '2026-12-24',
                'tax_number' => 'Rome Tax number 2'
            ]
        );
        ProductionDashboardSupply::query()->updateOrCreate(
            ['item_name' => 'Production Dashboard supply 3 · Freya Vogel Copperhouse · Copperhouse'],
            [
                'item_name' => 'Production Dashboard supply 3 · Freya Vogel Copperhouse · Copperhouse',
                'sku_code' => 'Rome Supplier SKU 3',
                'pack_qty' => 79,
                'contact_name' => 'Freya Vogel Copperhouse',
                'contract_until' => '2026-12-25',
                'tax_number' => 'Rome Tax number 3'
            ]
        );
        ProductionDashboardSupply::query()->updateOrCreate(
            ['item_name' => 'Production Dashboard supply 4 · Mateo Novak Copperhouse · Copperhouse'],
            [
                'item_name' => 'Production Dashboard supply 4 · Mateo Novak Copperhouse · Copperhouse',
                'sku_code' => 'Rome Supplier SKU 4',
                'pack_qty' => 84,
                'contact_name' => 'Mateo Novak Copperhouse',
                'contract_until' => '2026-12-26',
                'tax_number' => 'Rome Tax number 4'
            ]
        );
        ProductionDashboardDiary::query()->updateOrCreate(
            ['location_name' => 'Production Dashboard diary 1 · Clara Vogel Copperhouse · Copperhouse'],
            [
                'location_name' => 'Production Dashboard diary 1 · Clara Vogel Copperhouse · Copperhouse',
                'entry_body' => 'Production Dashboard diary 1 · Clara Vogel Copperhouse · Copperhouse is a manufacturing row for Copperhouse in Rome, Italy. The amount on this row is 3078.00 EUR. It belongs on the Diary · Copperhouse book and is not reused by another application.',
                'severity' => 'info',
                'cost_impact' => 3078.00,
                'happened_on' => '2026-12-23',
                'happened_at' => '2026-12-23 08:15:00'
            ]
        );
        ProductionDashboardDiary::query()->updateOrCreate(
            ['location_name' => 'Production Dashboard diary 2 · Soren Novak Copperhouse · Copperhouse'],
            [
                'location_name' => 'Production Dashboard diary 2 · Soren Novak Copperhouse · Copperhouse',
                'entry_body' => 'Production Dashboard diary 2 · Soren Novak Copperhouse · Copperhouse is a manufacturing row for Copperhouse in Rome, Italy. The amount on this row is 3102.00 EUR. It belongs on the Diary · Copperhouse book and is not reused by another application.',
                'severity' => 'watch',
                'cost_impact' => 3102.00,
                'happened_on' => '2026-12-24',
                'happened_at' => '2026-12-24 09:15:00'
            ]
        );
        ProductionDashboardDiary::query()->updateOrCreate(
            ['location_name' => 'Production Dashboard diary 3 · Petra Vogel Copperhouse · Copperhouse'],
            [
                'location_name' => 'Production Dashboard diary 3 · Petra Vogel Copperhouse · Copperhouse',
                'entry_body' => 'Production Dashboard diary 3 · Petra Vogel Copperhouse · Copperhouse is a manufacturing row for Copperhouse in Rome, Italy. The amount on this row is 3126.00 EUR. It belongs on the Diary · Copperhouse book and is not reused by another application.',
                'severity' => 'act',
                'cost_impact' => 3126.00,
                'happened_on' => '2026-12-25',
                'happened_at' => '2026-12-25 10:15:00'
            ]
        );
        ProductionDashboardDiary::query()->updateOrCreate(
            ['location_name' => 'Production Dashboard diary 4 · Nolan Novak Copperhouse · Copperhouse'],
            [
                'location_name' => 'Production Dashboard diary 4 · Nolan Novak Copperhouse · Copperhouse',
                'entry_body' => 'Production Dashboard diary 4 · Nolan Novak Copperhouse · Copperhouse is a manufacturing row for Copperhouse in Rome, Italy. The amount on this row is 3150.00 EUR. It belongs on the Diary · Copperhouse book and is not reused by another application.',
                'severity' => 'stop',
                'cost_impact' => 3150.00,
                'happened_on' => '2026-12-26',
                'happened_at' => '2026-12-26 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'production-dashboard-open'],
            [
                'title' => 'How Copperhouse opens Production Dashboard',
                'excerpt' => 'Open Copperhouse when the plant in Rome needs Production Dashboard handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Copperhouse in Rome runs Production Dashboard from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'production-dashboard-monday'],
            [
                'title' => 'Production Dashboard Monday checklist',
                'category' => 'manufacturing',
                'body' => 'Open Production Dashboard, then Money · Copperhouse, then Diary · Copperhouse. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
