<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RestaurantAccountingRecord;
use App\Models\RestaurantAccountingParty;
use App\Models\RestaurantAccountingCash;
use App\Models\RestaurantAccountingCrew;
use App\Models\RestaurantAccountingSupply;
use App\Models\RestaurantAccountingDiary;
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
                'name' => 'Sableworks Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+9200000095',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@restaurant-accounting.test'],
            [
                'name' => 'Amina Akter Sableworks',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+92000000951',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@restaurant-accounting.test'],
            [
                'name' => 'Yusuf Ali Sableworks',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+92000000952',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Sableworks',
            'legal_name' => 'Sableworks Restaurant Accounting',
            'tagline' => 'Restaurant Accounting in Karachi',
            'brand_color' => '#be123c',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Pakistan',
            'city' => 'Karachi',
            'currency' => 'PKR',
            'address' => '195 Shahrah-e-Faisal, Karachi, Pakistan',
            'timezone' => 'Asia/Karachi',
            'locale' => 'en_PK',
            'company_phone' => '+9200000095',
            'company_email' => 'hello@restaurant-accounting.test',
            'whatsapp' => '9200000095',
            'service_area' => 'Karachi, Pakistan',
            'tax_name' => 'GST',
            'tax_rate' => '18',
            'invoice_prefix' => 'SABL-0095',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                RestaurantAccountingRecord::query()->updateOrCreate(
            ['ticket_no' => 'Restaurant Accounting record 1 · Amina Akter Sableworks · Sableworks'],
            [
                'ticket_no' => 'Restaurant Accounting record 1 · Amina Akter Sableworks · Sableworks',
                'table_code' => 'Karachi Table 1',
                'cover_count' => 7,
                'opened_on' => '2026-12-15',
                'tax_amount' => 1845.00,
                'sequence_no' => 7
            ]
        );
        RestaurantAccountingRecord::query()->updateOrCreate(
            ['ticket_no' => 'Restaurant Accounting record 2 · Yusuf Ali Sableworks · Sableworks'],
            [
                'ticket_no' => 'Restaurant Accounting record 2 · Yusuf Ali Sableworks · Sableworks',
                'table_code' => 'Karachi Table 2',
                'cover_count' => 12,
                'opened_on' => '2026-12-16',
                'tax_amount' => 1869.00,
                'sequence_no' => 12
            ]
        );
        RestaurantAccountingRecord::query()->updateOrCreate(
            ['ticket_no' => 'Restaurant Accounting record 3 · Noor Akter Sableworks · Sableworks'],
            [
                'ticket_no' => 'Restaurant Accounting record 3 · Noor Akter Sableworks · Sableworks',
                'table_code' => 'Karachi Table 3',
                'cover_count' => 17,
                'opened_on' => '2026-12-17',
                'tax_amount' => 1893.00,
                'sequence_no' => 17
            ]
        );
        RestaurantAccountingRecord::query()->updateOrCreate(
            ['ticket_no' => 'Restaurant Accounting record 4 · Farid Ali Sableworks · Sableworks'],
            [
                'ticket_no' => 'Restaurant Accounting record 4 · Farid Ali Sableworks · Sableworks',
                'table_code' => 'Karachi Table 4',
                'cover_count' => 22,
                'opened_on' => '2026-12-18',
                'tax_amount' => 1917.00,
                'sequence_no' => 22
            ]
        );
        RestaurantAccountingParty::query()->updateOrCreate(
            ['guest_name' => 'Restaurant Accounting party 1 · Hana Akter Sableworks · Sableworks'],
            [
                'guest_name' => 'Restaurant Accounting party 1 · Hana Akter Sableworks · Sableworks',
                'favourite_dish' => 'Karachi Favourite dish 1',
                'cover_count' => 7,
                'house_account' => true,
                'quantity_count' => 7,
                'balance_due' => 1856.00
            ]
        );
        RestaurantAccountingParty::query()->updateOrCreate(
            ['guest_name' => 'Restaurant Accounting party 2 · Imran Ali Sableworks · Sableworks'],
            [
                'guest_name' => 'Restaurant Accounting party 2 · Imran Ali Sableworks · Sableworks',
                'favourite_dish' => 'Karachi Favourite dish 2',
                'cover_count' => 12,
                'house_account' => false,
                'quantity_count' => 12,
                'balance_due' => 1880.00
            ]
        );
        RestaurantAccountingParty::query()->updateOrCreate(
            ['guest_name' => 'Restaurant Accounting party 3 · Sadia Akter Sableworks · Sableworks'],
            [
                'guest_name' => 'Restaurant Accounting party 3 · Sadia Akter Sableworks · Sableworks',
                'favourite_dish' => 'Karachi Favourite dish 3',
                'cover_count' => 17,
                'house_account' => true,
                'quantity_count' => 17,
                'balance_due' => 1904.00
            ]
        );
        RestaurantAccountingParty::query()->updateOrCreate(
            ['guest_name' => 'Restaurant Accounting party 4 · Rahim Ali Sableworks · Sableworks'],
            [
                'guest_name' => 'Restaurant Accounting party 4 · Rahim Ali Sableworks · Sableworks',
                'favourite_dish' => 'Karachi Favourite dish 4',
                'cover_count' => 22,
                'house_account' => false,
                'quantity_count' => 22,
                'balance_due' => 1928.00
            ]
        );
        RestaurantAccountingCash::query()->updateOrCreate(
            ['money_title' => 'Restaurant Accounting cash 1 · Lamia Akter Sableworks · Sableworks'],
            [
                'money_title' => 'Restaurant Accounting cash 1 · Lamia Akter Sableworks · Sableworks',
                'due_on' => '2026-12-15',
                'net_amount' => 1867.00,
                'reference_code' => 'Karachi Reference 1',
                'approved_flag' => true,
                'money_note' => 'Restaurant Accounting cash 1 · Lamia Akter Sableworks · Sableworks is a restaurant row for Sableworks in Karachi, Pakistan. The amount on this row is 1867.00 PKR. It belongs on the Money · Sableworks book and is not reused by another application.'
            ]
        );
        RestaurantAccountingCash::query()->updateOrCreate(
            ['money_title' => 'Restaurant Accounting cash 2 · Kabir Ali Sableworks · Sableworks'],
            [
                'money_title' => 'Restaurant Accounting cash 2 · Kabir Ali Sableworks · Sableworks',
                'due_on' => '2026-12-16',
                'net_amount' => 1891.00,
                'reference_code' => 'Karachi Reference 2',
                'approved_flag' => false,
                'money_note' => 'Restaurant Accounting cash 2 · Kabir Ali Sableworks · Sableworks is a restaurant row for Sableworks in Karachi, Pakistan. The amount on this row is 1891.00 PKR. It belongs on the Money · Sableworks book and is not reused by another application.'
            ]
        );
        RestaurantAccountingCash::query()->updateOrCreate(
            ['money_title' => 'Restaurant Accounting cash 3 · Nusrat Akter Sableworks · Sableworks'],
            [
                'money_title' => 'Restaurant Accounting cash 3 · Nusrat Akter Sableworks · Sableworks',
                'due_on' => '2026-12-17',
                'net_amount' => 1915.00,
                'reference_code' => 'Karachi Reference 3',
                'approved_flag' => true,
                'money_note' => 'Restaurant Accounting cash 3 · Nusrat Akter Sableworks · Sableworks is a restaurant row for Sableworks in Karachi, Pakistan. The amount on this row is 1915.00 PKR. It belongs on the Money · Sableworks book and is not reused by another application.'
            ]
        );
        RestaurantAccountingCash::query()->updateOrCreate(
            ['money_title' => 'Restaurant Accounting cash 4 · Tariq Ali Sableworks · Sableworks'],
            [
                'money_title' => 'Restaurant Accounting cash 4 · Tariq Ali Sableworks · Sableworks',
                'due_on' => '2026-12-18',
                'net_amount' => 1939.00,
                'reference_code' => 'Karachi Reference 4',
                'approved_flag' => false,
                'money_note' => 'Restaurant Accounting cash 4 · Tariq Ali Sableworks · Sableworks is a restaurant row for Sableworks in Karachi, Pakistan. The amount on this row is 1939.00 PKR. It belongs on the Money · Sableworks book and is not reused by another application.'
            ]
        );
        RestaurantAccountingCrew::query()->updateOrCreate(
            ['crew_name' => 'Restaurant Accounting crew 1 · Amina Akter Sableworks · Sableworks'],
            [
                'crew_name' => 'Restaurant Accounting crew 1 · Amina Akter Sableworks · Sableworks',
                'hourly_rate' => 1878.00,
                'hired_on' => '2026-12-15',
                'overtime_ok' => true,
                'badge_code' => 'Karachi Badge 1',
                'crew_note' => 'Restaurant Accounting crew 1 · Amina Akter Sableworks · Sableworks is a restaurant row for Sableworks in Karachi, Pakistan. The amount on this row is 1878.00 PKR. It belongs on the Crew · Karachi book and is not reused by another application.'
            ]
        );
        RestaurantAccountingCrew::query()->updateOrCreate(
            ['crew_name' => 'Restaurant Accounting crew 2 · Yusuf Ali Sableworks · Sableworks'],
            [
                'crew_name' => 'Restaurant Accounting crew 2 · Yusuf Ali Sableworks · Sableworks',
                'hourly_rate' => 1902.00,
                'hired_on' => '2026-12-16',
                'overtime_ok' => false,
                'badge_code' => 'Karachi Badge 2',
                'crew_note' => 'Restaurant Accounting crew 2 · Yusuf Ali Sableworks · Sableworks is a restaurant row for Sableworks in Karachi, Pakistan. The amount on this row is 1902.00 PKR. It belongs on the Crew · Karachi book and is not reused by another application.'
            ]
        );
        RestaurantAccountingCrew::query()->updateOrCreate(
            ['crew_name' => 'Restaurant Accounting crew 3 · Noor Akter Sableworks · Sableworks'],
            [
                'crew_name' => 'Restaurant Accounting crew 3 · Noor Akter Sableworks · Sableworks',
                'hourly_rate' => 1926.00,
                'hired_on' => '2026-12-17',
                'overtime_ok' => true,
                'badge_code' => 'Karachi Badge 3',
                'crew_note' => 'Restaurant Accounting crew 3 · Noor Akter Sableworks · Sableworks is a restaurant row for Sableworks in Karachi, Pakistan. The amount on this row is 1926.00 PKR. It belongs on the Crew · Karachi book and is not reused by another application.'
            ]
        );
        RestaurantAccountingCrew::query()->updateOrCreate(
            ['crew_name' => 'Restaurant Accounting crew 4 · Farid Ali Sableworks · Sableworks'],
            [
                'crew_name' => 'Restaurant Accounting crew 4 · Farid Ali Sableworks · Sableworks',
                'hourly_rate' => 1950.00,
                'hired_on' => '2026-12-18',
                'overtime_ok' => false,
                'badge_code' => 'Karachi Badge 4',
                'crew_note' => 'Restaurant Accounting crew 4 · Farid Ali Sableworks · Sableworks is a restaurant row for Sableworks in Karachi, Pakistan. The amount on this row is 1950.00 PKR. It belongs on the Crew · Karachi book and is not reused by another application.'
            ]
        );
        RestaurantAccountingSupply::query()->updateOrCreate(
            ['supplier_name' => 'Restaurant Accounting supply 1 · Hana Akter Sableworks · Sableworks'],
            [
                'supplier_name' => 'Restaurant Accounting supply 1 · Hana Akter Sableworks · Sableworks',
                'pack_qty' => 7,
                'preferred' => true,
                'contract_until' => '2026-12-15',
                'quality_ok' => true,
                'supply_note' => 'Restaurant Accounting supply 1 · Hana Akter Sableworks · Sableworks is a restaurant row for Sableworks in Karachi, Pakistan. The amount on this row is 1889.00 PKR. It belongs on the Suppliers · Restaurant Accounting book and is not reused by another application.'
            ]
        );
        RestaurantAccountingSupply::query()->updateOrCreate(
            ['supplier_name' => 'Restaurant Accounting supply 2 · Imran Ali Sableworks · Sableworks'],
            [
                'supplier_name' => 'Restaurant Accounting supply 2 · Imran Ali Sableworks · Sableworks',
                'pack_qty' => 12,
                'preferred' => false,
                'contract_until' => '2026-12-16',
                'quality_ok' => false,
                'supply_note' => 'Restaurant Accounting supply 2 · Imran Ali Sableworks · Sableworks is a restaurant row for Sableworks in Karachi, Pakistan. The amount on this row is 1913.00 PKR. It belongs on the Suppliers · Restaurant Accounting book and is not reused by another application.'
            ]
        );
        RestaurantAccountingSupply::query()->updateOrCreate(
            ['supplier_name' => 'Restaurant Accounting supply 3 · Sadia Akter Sableworks · Sableworks'],
            [
                'supplier_name' => 'Restaurant Accounting supply 3 · Sadia Akter Sableworks · Sableworks',
                'pack_qty' => 17,
                'preferred' => true,
                'contract_until' => '2026-12-17',
                'quality_ok' => true,
                'supply_note' => 'Restaurant Accounting supply 3 · Sadia Akter Sableworks · Sableworks is a restaurant row for Sableworks in Karachi, Pakistan. The amount on this row is 1937.00 PKR. It belongs on the Suppliers · Restaurant Accounting book and is not reused by another application.'
            ]
        );
        RestaurantAccountingSupply::query()->updateOrCreate(
            ['supplier_name' => 'Restaurant Accounting supply 4 · Rahim Ali Sableworks · Sableworks'],
            [
                'supplier_name' => 'Restaurant Accounting supply 4 · Rahim Ali Sableworks · Sableworks',
                'pack_qty' => 22,
                'preferred' => false,
                'contract_until' => '2026-12-18',
                'quality_ok' => false,
                'supply_note' => 'Restaurant Accounting supply 4 · Rahim Ali Sableworks · Sableworks is a restaurant row for Sableworks in Karachi, Pakistan. The amount on this row is 1961.00 PKR. It belongs on the Suppliers · Restaurant Accounting book and is not reused by another application.'
            ]
        );
        RestaurantAccountingDiary::query()->updateOrCreate(
            ['entry_title' => 'Restaurant Accounting diary 1 · Lamia Akter Sableworks · Sableworks'],
            [
                'entry_title' => 'Restaurant Accounting diary 1 · Lamia Akter Sableworks · Sableworks',
                'location_name' => 'Lamia Akter Sableworks',
                'follow_up_on' => '2026-12-15',
                'entry_body' => 'Restaurant Accounting diary 1 · Lamia Akter Sableworks · Sableworks is a restaurant row for Sableworks in Karachi, Pakistan. The amount on this row is 1900.00 PKR. It belongs on the Diary · Sableworks book and is not reused by another application.',
                'severity' => 'info',
                'diary_note' => 'Restaurant Accounting diary 1 · Lamia Akter Sableworks · Sableworks is a restaurant row for Sableworks in Karachi, Pakistan. The amount on this row is 1900.00 PKR. It belongs on the Diary · Sableworks book and is not reused by another application.'
            ]
        );
        RestaurantAccountingDiary::query()->updateOrCreate(
            ['entry_title' => 'Restaurant Accounting diary 2 · Kabir Ali Sableworks · Sableworks'],
            [
                'entry_title' => 'Restaurant Accounting diary 2 · Kabir Ali Sableworks · Sableworks',
                'location_name' => 'Kabir Ali Sableworks',
                'follow_up_on' => '2026-12-16',
                'entry_body' => 'Restaurant Accounting diary 2 · Kabir Ali Sableworks · Sableworks is a restaurant row for Sableworks in Karachi, Pakistan. The amount on this row is 1924.00 PKR. It belongs on the Diary · Sableworks book and is not reused by another application.',
                'severity' => 'watch',
                'diary_note' => 'Restaurant Accounting diary 2 · Kabir Ali Sableworks · Sableworks is a restaurant row for Sableworks in Karachi, Pakistan. The amount on this row is 1924.00 PKR. It belongs on the Diary · Sableworks book and is not reused by another application.'
            ]
        );
        RestaurantAccountingDiary::query()->updateOrCreate(
            ['entry_title' => 'Restaurant Accounting diary 3 · Nusrat Akter Sableworks · Sableworks'],
            [
                'entry_title' => 'Restaurant Accounting diary 3 · Nusrat Akter Sableworks · Sableworks',
                'location_name' => 'Nusrat Akter Sableworks',
                'follow_up_on' => '2026-12-17',
                'entry_body' => 'Restaurant Accounting diary 3 · Nusrat Akter Sableworks · Sableworks is a restaurant row for Sableworks in Karachi, Pakistan. The amount on this row is 1948.00 PKR. It belongs on the Diary · Sableworks book and is not reused by another application.',
                'severity' => 'act',
                'diary_note' => 'Restaurant Accounting diary 3 · Nusrat Akter Sableworks · Sableworks is a restaurant row for Sableworks in Karachi, Pakistan. The amount on this row is 1948.00 PKR. It belongs on the Diary · Sableworks book and is not reused by another application.'
            ]
        );
        RestaurantAccountingDiary::query()->updateOrCreate(
            ['entry_title' => 'Restaurant Accounting diary 4 · Tariq Ali Sableworks · Sableworks'],
            [
                'entry_title' => 'Restaurant Accounting diary 4 · Tariq Ali Sableworks · Sableworks',
                'location_name' => 'Tariq Ali Sableworks',
                'follow_up_on' => '2026-12-18',
                'entry_body' => 'Restaurant Accounting diary 4 · Tariq Ali Sableworks · Sableworks is a restaurant row for Sableworks in Karachi, Pakistan. The amount on this row is 1972.00 PKR. It belongs on the Diary · Sableworks book and is not reused by another application.',
                'severity' => 'stop',
                'diary_note' => 'Restaurant Accounting diary 4 · Tariq Ali Sableworks · Sableworks is a restaurant row for Sableworks in Karachi, Pakistan. The amount on this row is 1972.00 PKR. It belongs on the Diary · Sableworks book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'restaurant-accounting-open'],
            [
                'title' => 'How Sableworks opens Restaurant Accounting',
                'excerpt' => 'Sableworks\'s Restaurant Accounting is the restaurant record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Sableworks in Karachi runs Restaurant Accounting from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'restaurant-accounting-monday'],
            [
                'title' => 'Restaurant Accounting Monday checklist',
                'category' => 'restaurant',
                'body' => 'Open Restaurant Accounting, then Money · Sableworks, then Diary · Sableworks. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
