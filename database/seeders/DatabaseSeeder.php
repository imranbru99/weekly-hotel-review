<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\WeeklyHotelReviewRecord;
use App\Models\WeeklyHotelReviewParty;
use App\Models\WeeklyHotelReviewCash;
use App\Models\WeeklyHotelReviewCrew;
use App\Models\WeeklyHotelReviewSupply;
use App\Models\WeeklyHotelReviewDiary;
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
                'name' => 'Clearmill Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4700000574',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@weekly-hotel-review.test'],
            [
                'name' => 'Elena Moreau Clearmill',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+47000005741',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@weekly-hotel-review.test'],
            [
                'name' => 'Jonas Costa Clearmill',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+47000005742',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Clearmill',
            'legal_name' => 'Clearmill Weekly Hotel Review',
            'tagline' => 'Weekly Hotel Review in Oslo',
            'brand_color' => '#0e7490',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Norway',
            'city' => 'Oslo',
            'currency' => 'NOK',
            'address' => '674 Karl Johans gate, Oslo, Norway',
            'timezone' => 'Europe/Oslo',
            'locale' => 'nb_NO',
            'company_phone' => '+4700000574',
            'company_email' => 'hello@weekly-hotel-review.test',
            'whatsapp' => '4700000574',
            'service_area' => 'Oslo, Norway',
            'tax_name' => 'MVA',
            'tax_rate' => '25',
            'invoice_prefix' => 'CLEA-0574',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                WeeklyHotelReviewRecord::query()->updateOrCreate(
            ['folio_no' => 'Weekly Hotel Review record 1 · Elena Moreau Clearmill · Clearmill'],
            [
                'folio_no' => 'Weekly Hotel Review record 1 · Elena Moreau Clearmill · Clearmill',
                'room_code' => 'Oslo Room 1',
                'checked_in' => true,
                'priority_band' => 'low',
                'window_start' => '2026-12-08 08:15:00',
                'renewal_on' => '2026-12-08'
            ]
        );
        WeeklyHotelReviewRecord::query()->updateOrCreate(
            ['folio_no' => 'Weekly Hotel Review record 2 · Jonas Costa Clearmill · Clearmill'],
            [
                'folio_no' => 'Weekly Hotel Review record 2 · Jonas Costa Clearmill · Clearmill',
                'room_code' => 'Oslo Room 2',
                'checked_in' => false,
                'priority_band' => 'normal',
                'window_start' => '2026-12-09 09:15:00',
                'renewal_on' => '2026-12-09'
            ]
        );
        WeeklyHotelReviewRecord::query()->updateOrCreate(
            ['folio_no' => 'Weekly Hotel Review record 3 · Ines Moreau Clearmill · Clearmill'],
            [
                'folio_no' => 'Weekly Hotel Review record 3 · Ines Moreau Clearmill · Clearmill',
                'room_code' => 'Oslo Room 3',
                'checked_in' => true,
                'priority_band' => 'high',
                'window_start' => '2026-12-10 10:15:00',
                'renewal_on' => '2026-12-10'
            ]
        );
        WeeklyHotelReviewRecord::query()->updateOrCreate(
            ['folio_no' => 'Weekly Hotel Review record 4 · Hugo Costa Clearmill · Clearmill'],
            [
                'folio_no' => 'Weekly Hotel Review record 4 · Hugo Costa Clearmill · Clearmill',
                'room_code' => 'Oslo Room 4',
                'checked_in' => false,
                'priority_band' => 'urgent',
                'window_start' => '2026-12-11 11:15:00',
                'renewal_on' => '2026-12-11'
            ]
        );
        WeeklyHotelReviewParty::query()->updateOrCreate(
            ['guest_name' => 'Weekly Hotel Review party 1 · Greta Moreau Clearmill · Clearmill'],
            [
                'guest_name' => 'Weekly Hotel Review party 1 · Greta Moreau Clearmill · Clearmill',
                'folio_no' => 'Oslo Folio 1',
                'nights' => 36,
                'priority_band' => 'low',
                'location_name' => 'Greta Moreau Clearmill',
                'handler_name' => 'Greta Moreau Clearmill'
            ]
        );
        WeeklyHotelReviewParty::query()->updateOrCreate(
            ['guest_name' => 'Weekly Hotel Review party 2 · Luca Costa Clearmill · Clearmill'],
            [
                'guest_name' => 'Weekly Hotel Review party 2 · Luca Costa Clearmill · Clearmill',
                'folio_no' => 'Oslo Folio 2',
                'nights' => 41,
                'priority_band' => 'normal',
                'location_name' => 'Luca Costa Clearmill',
                'handler_name' => 'Luca Costa Clearmill'
            ]
        );
        WeeklyHotelReviewParty::query()->updateOrCreate(
            ['guest_name' => 'Weekly Hotel Review party 3 · Freya Moreau Clearmill · Clearmill'],
            [
                'guest_name' => 'Weekly Hotel Review party 3 · Freya Moreau Clearmill · Clearmill',
                'folio_no' => 'Oslo Folio 3',
                'nights' => 46,
                'priority_band' => 'high',
                'location_name' => 'Freya Moreau Clearmill',
                'handler_name' => 'Freya Moreau Clearmill'
            ]
        );
        WeeklyHotelReviewParty::query()->updateOrCreate(
            ['guest_name' => 'Weekly Hotel Review party 4 · Mateo Costa Clearmill · Clearmill'],
            [
                'guest_name' => 'Weekly Hotel Review party 4 · Mateo Costa Clearmill · Clearmill',
                'folio_no' => 'Oslo Folio 4',
                'nights' => 51,
                'priority_band' => 'urgent',
                'location_name' => 'Mateo Costa Clearmill',
                'handler_name' => 'Mateo Costa Clearmill'
            ]
        );
        WeeklyHotelReviewCash::query()->updateOrCreate(
            ['money_title' => 'Weekly Hotel Review cash 1 · Clara Moreau Clearmill · Clearmill'],
            [
                'money_title' => 'Weekly Hotel Review cash 1 · Clara Moreau Clearmill · Clearmill',
                'due_on' => '2026-12-08',
                'tax_amount' => 1368.00,
                'receipt_sent' => true,
                'late_fee' => 1368.00,
                'money_note' => 'Weekly Hotel Review cash 1 · Clara Moreau Clearmill · Clearmill is a hospitality row for Clearmill in Oslo, Norway. The amount on this row is 1368.00 NOK. It belongs on the Money · Clearmill book and is not reused by another application.'
            ]
        );
        WeeklyHotelReviewCash::query()->updateOrCreate(
            ['money_title' => 'Weekly Hotel Review cash 2 · Soren Costa Clearmill · Clearmill'],
            [
                'money_title' => 'Weekly Hotel Review cash 2 · Soren Costa Clearmill · Clearmill',
                'due_on' => '2026-12-09',
                'tax_amount' => 1392.00,
                'receipt_sent' => false,
                'late_fee' => 1392.00,
                'money_note' => 'Weekly Hotel Review cash 2 · Soren Costa Clearmill · Clearmill is a hospitality row for Clearmill in Oslo, Norway. The amount on this row is 1392.00 NOK. It belongs on the Money · Clearmill book and is not reused by another application.'
            ]
        );
        WeeklyHotelReviewCash::query()->updateOrCreate(
            ['money_title' => 'Weekly Hotel Review cash 3 · Petra Moreau Clearmill · Clearmill'],
            [
                'money_title' => 'Weekly Hotel Review cash 3 · Petra Moreau Clearmill · Clearmill',
                'due_on' => '2026-12-10',
                'tax_amount' => 1416.00,
                'receipt_sent' => true,
                'late_fee' => 1416.00,
                'money_note' => 'Weekly Hotel Review cash 3 · Petra Moreau Clearmill · Clearmill is a hospitality row for Clearmill in Oslo, Norway. The amount on this row is 1416.00 NOK. It belongs on the Money · Clearmill book and is not reused by another application.'
            ]
        );
        WeeklyHotelReviewCash::query()->updateOrCreate(
            ['money_title' => 'Weekly Hotel Review cash 4 · Nolan Costa Clearmill · Clearmill'],
            [
                'money_title' => 'Weekly Hotel Review cash 4 · Nolan Costa Clearmill · Clearmill',
                'due_on' => '2026-12-11',
                'tax_amount' => 1440.00,
                'receipt_sent' => false,
                'late_fee' => 1440.00,
                'money_note' => 'Weekly Hotel Review cash 4 · Nolan Costa Clearmill · Clearmill is a hospitality row for Clearmill in Oslo, Norway. The amount on this row is 1440.00 NOK. It belongs on the Money · Clearmill book and is not reused by another application.'
            ]
        );
        WeeklyHotelReviewCrew::query()->updateOrCreate(
            ['crew_name' => 'Weekly Hotel Review crew 1 · Elena Moreau Clearmill · Clearmill'],
            [
                'crew_name' => 'Weekly Hotel Review crew 1 · Elena Moreau Clearmill · Clearmill',
                'hourly_rate' => 1379.00,
                'active_crew' => true,
                'review_on' => '2026-12-08',
                'badge_code' => 'Oslo Badge 1',
                'emergency_name' => 'Elena Moreau Clearmill'
            ]
        );
        WeeklyHotelReviewCrew::query()->updateOrCreate(
            ['crew_name' => 'Weekly Hotel Review crew 2 · Jonas Costa Clearmill · Clearmill'],
            [
                'crew_name' => 'Weekly Hotel Review crew 2 · Jonas Costa Clearmill · Clearmill',
                'hourly_rate' => 1403.00,
                'active_crew' => false,
                'review_on' => '2026-12-09',
                'badge_code' => 'Oslo Badge 2',
                'emergency_name' => 'Jonas Costa Clearmill'
            ]
        );
        WeeklyHotelReviewCrew::query()->updateOrCreate(
            ['crew_name' => 'Weekly Hotel Review crew 3 · Ines Moreau Clearmill · Clearmill'],
            [
                'crew_name' => 'Weekly Hotel Review crew 3 · Ines Moreau Clearmill · Clearmill',
                'hourly_rate' => 1427.00,
                'active_crew' => true,
                'review_on' => '2026-12-10',
                'badge_code' => 'Oslo Badge 3',
                'emergency_name' => 'Ines Moreau Clearmill'
            ]
        );
        WeeklyHotelReviewCrew::query()->updateOrCreate(
            ['crew_name' => 'Weekly Hotel Review crew 4 · Hugo Costa Clearmill · Clearmill'],
            [
                'crew_name' => 'Weekly Hotel Review crew 4 · Hugo Costa Clearmill · Clearmill',
                'hourly_rate' => 1451.00,
                'active_crew' => false,
                'review_on' => '2026-12-11',
                'badge_code' => 'Oslo Badge 4',
                'emergency_name' => 'Hugo Costa Clearmill'
            ]
        );
        WeeklyHotelReviewSupply::query()->updateOrCreate(
            ['supplier_name' => 'Weekly Hotel Review supply 1 · Greta Moreau Clearmill · Clearmill'],
            [
                'supplier_name' => 'Weekly Hotel Review supply 1 · Greta Moreau Clearmill · Clearmill',
                'last_cost' => 1390.00,
                'lead_days' => 36,
                'preferred' => true,
                'min_order' => 36,
                'supply_note' => 'Weekly Hotel Review supply 1 · Greta Moreau Clearmill · Clearmill is a hospitality row for Clearmill in Oslo, Norway. The amount on this row is 1390.00 NOK. It belongs on the Suppliers · Weekly Hotel Review book and is not reused by another application.'
            ]
        );
        WeeklyHotelReviewSupply::query()->updateOrCreate(
            ['supplier_name' => 'Weekly Hotel Review supply 2 · Luca Costa Clearmill · Clearmill'],
            [
                'supplier_name' => 'Weekly Hotel Review supply 2 · Luca Costa Clearmill · Clearmill',
                'last_cost' => 1414.00,
                'lead_days' => 41,
                'preferred' => false,
                'min_order' => 41,
                'supply_note' => 'Weekly Hotel Review supply 2 · Luca Costa Clearmill · Clearmill is a hospitality row for Clearmill in Oslo, Norway. The amount on this row is 1414.00 NOK. It belongs on the Suppliers · Weekly Hotel Review book and is not reused by another application.'
            ]
        );
        WeeklyHotelReviewSupply::query()->updateOrCreate(
            ['supplier_name' => 'Weekly Hotel Review supply 3 · Freya Moreau Clearmill · Clearmill'],
            [
                'supplier_name' => 'Weekly Hotel Review supply 3 · Freya Moreau Clearmill · Clearmill',
                'last_cost' => 1438.00,
                'lead_days' => 46,
                'preferred' => true,
                'min_order' => 46,
                'supply_note' => 'Weekly Hotel Review supply 3 · Freya Moreau Clearmill · Clearmill is a hospitality row for Clearmill in Oslo, Norway. The amount on this row is 1438.00 NOK. It belongs on the Suppliers · Weekly Hotel Review book and is not reused by another application.'
            ]
        );
        WeeklyHotelReviewSupply::query()->updateOrCreate(
            ['supplier_name' => 'Weekly Hotel Review supply 4 · Mateo Costa Clearmill · Clearmill'],
            [
                'supplier_name' => 'Weekly Hotel Review supply 4 · Mateo Costa Clearmill · Clearmill',
                'last_cost' => 1462.00,
                'lead_days' => 51,
                'preferred' => false,
                'min_order' => 51,
                'supply_note' => 'Weekly Hotel Review supply 4 · Mateo Costa Clearmill · Clearmill is a hospitality row for Clearmill in Oslo, Norway. The amount on this row is 1462.00 NOK. It belongs on the Suppliers · Weekly Hotel Review book and is not reused by another application.'
            ]
        );
        WeeklyHotelReviewDiary::query()->updateOrCreate(
            ['entry_title' => 'Weekly Hotel Review diary 1 · Clara Moreau Clearmill · Clearmill'],
            [
                'entry_title' => 'Weekly Hotel Review diary 1 · Clara Moreau Clearmill · Clearmill',
                'location_name' => 'Clara Moreau Clearmill',
                'closed_flag' => true,
                'witness_name' => 'Clara Moreau Clearmill',
                'minutes_spent' => 36,
                'diary_note' => 'Weekly Hotel Review diary 1 · Clara Moreau Clearmill · Clearmill is a hospitality row for Clearmill in Oslo, Norway. The amount on this row is 1401.00 NOK. It belongs on the Diary · Clearmill book and is not reused by another application.'
            ]
        );
        WeeklyHotelReviewDiary::query()->updateOrCreate(
            ['entry_title' => 'Weekly Hotel Review diary 2 · Soren Costa Clearmill · Clearmill'],
            [
                'entry_title' => 'Weekly Hotel Review diary 2 · Soren Costa Clearmill · Clearmill',
                'location_name' => 'Soren Costa Clearmill',
                'closed_flag' => false,
                'witness_name' => 'Soren Costa Clearmill',
                'minutes_spent' => 41,
                'diary_note' => 'Weekly Hotel Review diary 2 · Soren Costa Clearmill · Clearmill is a hospitality row for Clearmill in Oslo, Norway. The amount on this row is 1425.00 NOK. It belongs on the Diary · Clearmill book and is not reused by another application.'
            ]
        );
        WeeklyHotelReviewDiary::query()->updateOrCreate(
            ['entry_title' => 'Weekly Hotel Review diary 3 · Petra Moreau Clearmill · Clearmill'],
            [
                'entry_title' => 'Weekly Hotel Review diary 3 · Petra Moreau Clearmill · Clearmill',
                'location_name' => 'Petra Moreau Clearmill',
                'closed_flag' => true,
                'witness_name' => 'Petra Moreau Clearmill',
                'minutes_spent' => 46,
                'diary_note' => 'Weekly Hotel Review diary 3 · Petra Moreau Clearmill · Clearmill is a hospitality row for Clearmill in Oslo, Norway. The amount on this row is 1449.00 NOK. It belongs on the Diary · Clearmill book and is not reused by another application.'
            ]
        );
        WeeklyHotelReviewDiary::query()->updateOrCreate(
            ['entry_title' => 'Weekly Hotel Review diary 4 · Nolan Costa Clearmill · Clearmill'],
            [
                'entry_title' => 'Weekly Hotel Review diary 4 · Nolan Costa Clearmill · Clearmill',
                'location_name' => 'Nolan Costa Clearmill',
                'closed_flag' => false,
                'witness_name' => 'Nolan Costa Clearmill',
                'minutes_spent' => 51,
                'diary_note' => 'Weekly Hotel Review diary 4 · Nolan Costa Clearmill · Clearmill is a hospitality row for Clearmill in Oslo, Norway. The amount on this row is 1473.00 NOK. It belongs on the Diary · Clearmill book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'weekly-hotel-review-open'],
            [
                'title' => 'How Clearmill opens Weekly Hotel Review',
                'excerpt' => 'Oslo is where Clearmill put Weekly Hotel Review. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Clearmill in Oslo runs Weekly Hotel Review from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'weekly-hotel-review-monday'],
            [
                'title' => 'Weekly Hotel Review Monday checklist',
                'category' => 'hospitality',
                'body' => 'Open Weekly Hotel Review, then Money · Clearmill, then Diary · Clearmill. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
