<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ItSupportTicketRecord;
use App\Models\ItSupportTicketParty;
use App\Models\ItSupportTicketCash;
use App\Models\ItSupportTicketCrew;
use App\Models\ItSupportTicketSupply;
use App\Models\ItSupportTicketDiary;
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
                'name' => 'Harborhall Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+9000000852',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@it-support-ticket.test'],
            [
                'name' => 'Omar Farouk Harborhall',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+90000008521',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@it-support-ticket.test'],
            [
                'name' => 'Layla Rahal Harborhall',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+90000008522',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Harborhall',
            'legal_name' => 'Harborhall IT Support Ticket',
            'tagline' => 'IT Support Ticket in Istanbul',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Turkey',
            'city' => 'Istanbul',
            'currency' => 'TRY',
            'address' => '952 Istiklal Caddesi, Istanbul, Turkey',
            'timezone' => 'Europe/Istanbul',
            'locale' => 'tr_TR',
            'company_phone' => '+9000000852',
            'company_email' => 'hello@it-support-ticket.test',
            'whatsapp' => '9000000852',
            'service_area' => 'Istanbul, Turkey',
            'tax_name' => 'KDV',
            'tax_rate' => '20',
            'invoice_prefix' => 'HARB-0852',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ItSupportTicketRecord::query()->updateOrCreate(
            ['job_title' => 'IT Support Ticket record 1 · Omar Farouk Harborhall · Harborhall'],
            [
                'job_title' => 'IT Support Ticket record 1 · Omar Farouk Harborhall · Harborhall',
                'booked_for' => '2026-12-16 08:15:00',
                'charge_amt' => 1828.00,
                'due_on' => '2026-12-16',
                'reference_code' => 'Istanbul Reference 1',
                'handler_name' => 'Omar Farouk Harborhall'
            ]
        );
        ItSupportTicketRecord::query()->updateOrCreate(
            ['job_title' => 'IT Support Ticket record 2 · Layla Rahal Harborhall · Harborhall'],
            [
                'job_title' => 'IT Support Ticket record 2 · Layla Rahal Harborhall · Harborhall',
                'booked_for' => '2026-12-17 09:15:00',
                'charge_amt' => 1852.00,
                'due_on' => '2026-12-17',
                'reference_code' => 'Istanbul Reference 2',
                'handler_name' => 'Layla Rahal Harborhall'
            ]
        );
        ItSupportTicketRecord::query()->updateOrCreate(
            ['job_title' => 'IT Support Ticket record 3 · Hassan Farouk Harborhall · Harborhall'],
            [
                'job_title' => 'IT Support Ticket record 3 · Hassan Farouk Harborhall · Harborhall',
                'booked_for' => '2026-12-18 10:15:00',
                'charge_amt' => 1876.00,
                'due_on' => '2026-12-18',
                'reference_code' => 'Istanbul Reference 3',
                'handler_name' => 'Hassan Farouk Harborhall'
            ]
        );
        ItSupportTicketRecord::query()->updateOrCreate(
            ['job_title' => 'IT Support Ticket record 4 · Yara Rahal Harborhall · Harborhall'],
            [
                'job_title' => 'IT Support Ticket record 4 · Yara Rahal Harborhall · Harborhall',
                'booked_for' => '2026-12-19 11:15:00',
                'charge_amt' => 1900.00,
                'due_on' => '2026-12-19',
                'reference_code' => 'Istanbul Reference 4',
                'handler_name' => 'Yara Rahal Harborhall'
            ]
        );
        ItSupportTicketParty::query()->updateOrCreate(
            ['account_name' => 'IT Support Ticket party 1 · Karim Farouk Harborhall · Harborhall'],
            [
                'account_name' => 'IT Support Ticket party 1 · Karim Farouk Harborhall · Harborhall',
                'contact_name' => 'Karim Farouk Harborhall',
                'money_amount' => 1839.00,
                'balance_due' => 1839.00,
                'renewal_on' => '2026-12-16',
                'sequence_no' => 44
            ]
        );
        ItSupportTicketParty::query()->updateOrCreate(
            ['account_name' => 'IT Support Ticket party 2 · Hiba Rahal Harborhall · Harborhall'],
            [
                'account_name' => 'IT Support Ticket party 2 · Hiba Rahal Harborhall · Harborhall',
                'contact_name' => 'Hiba Rahal Harborhall',
                'money_amount' => 1863.00,
                'balance_due' => 1863.00,
                'renewal_on' => '2026-12-17',
                'sequence_no' => 49
            ]
        );
        ItSupportTicketParty::query()->updateOrCreate(
            ['account_name' => 'IT Support Ticket party 3 · Samir Farouk Harborhall · Harborhall'],
            [
                'account_name' => 'IT Support Ticket party 3 · Samir Farouk Harborhall · Harborhall',
                'contact_name' => 'Samir Farouk Harborhall',
                'money_amount' => 1887.00,
                'balance_due' => 1887.00,
                'renewal_on' => '2026-12-18',
                'sequence_no' => 54
            ]
        );
        ItSupportTicketParty::query()->updateOrCreate(
            ['account_name' => 'IT Support Ticket party 4 · Dina Rahal Harborhall · Harborhall'],
            [
                'account_name' => 'IT Support Ticket party 4 · Dina Rahal Harborhall · Harborhall',
                'contact_name' => 'Dina Rahal Harborhall',
                'money_amount' => 1911.00,
                'balance_due' => 1911.00,
                'renewal_on' => '2026-12-19',
                'sequence_no' => 59
            ]
        );
        ItSupportTicketCash::query()->updateOrCreate(
            ['currency_code' => 'IT Support Ticket cash 1 · Rashid Farouk Harborhall · Harborhall'],
            [
                'currency_code' => 'IT Support Ticket cash 1 · Rashid Farouk Harborhall · Harborhall',
                'late_fee' => 1850.00,
                'due_on' => '2026-12-16',
                'tax_amount' => 1850.00,
                'method_name' => 'cash',
                'money_state' => 'draft'
            ]
        );
        ItSupportTicketCash::query()->updateOrCreate(
            ['currency_code' => 'IT Support Ticket cash 2 · Salma Rahal Harborhall · Harborhall'],
            [
                'currency_code' => 'IT Support Ticket cash 2 · Salma Rahal Harborhall · Harborhall',
                'late_fee' => 1874.00,
                'due_on' => '2026-12-17',
                'tax_amount' => 1874.00,
                'method_name' => 'card',
                'money_state' => 'sent'
            ]
        );
        ItSupportTicketCash::query()->updateOrCreate(
            ['currency_code' => 'IT Support Ticket cash 3 · Farid Farouk Harborhall · Harborhall'],
            [
                'currency_code' => 'IT Support Ticket cash 3 · Farid Farouk Harborhall · Harborhall',
                'late_fee' => 1898.00,
                'due_on' => '2026-12-18',
                'tax_amount' => 1898.00,
                'method_name' => 'transfer',
                'money_state' => 'partial'
            ]
        );
        ItSupportTicketCash::query()->updateOrCreate(
            ['currency_code' => 'IT Support Ticket cash 4 · Amira Rahal Harborhall · Harborhall'],
            [
                'currency_code' => 'IT Support Ticket cash 4 · Amira Rahal Harborhall · Harborhall',
                'late_fee' => 1922.00,
                'due_on' => '2026-12-19',
                'tax_amount' => 1922.00,
                'method_name' => 'credit',
                'money_state' => 'paid'
            ]
        );
        ItSupportTicketCrew::query()->updateOrCreate(
            ['station_name' => 'IT Support Ticket crew 1 · Omar Farouk Harborhall · Harborhall'],
            [
                'station_name' => 'IT Support Ticket crew 1 · Omar Farouk Harborhall · Harborhall',
                'emergency_name' => 'Omar Farouk Harborhall',
                'language_name' => 'Omar Farouk Harborhall',
                'hourly_rate' => 1861.00,
                'hours_week' => 44,
                'active_crew' => true
            ]
        );
        ItSupportTicketCrew::query()->updateOrCreate(
            ['station_name' => 'IT Support Ticket crew 2 · Layla Rahal Harborhall · Harborhall'],
            [
                'station_name' => 'IT Support Ticket crew 2 · Layla Rahal Harborhall · Harborhall',
                'emergency_name' => 'Layla Rahal Harborhall',
                'language_name' => 'Layla Rahal Harborhall',
                'hourly_rate' => 1885.00,
                'hours_week' => 49,
                'active_crew' => false
            ]
        );
        ItSupportTicketCrew::query()->updateOrCreate(
            ['station_name' => 'IT Support Ticket crew 3 · Hassan Farouk Harborhall · Harborhall'],
            [
                'station_name' => 'IT Support Ticket crew 3 · Hassan Farouk Harborhall · Harborhall',
                'emergency_name' => 'Hassan Farouk Harborhall',
                'language_name' => 'Hassan Farouk Harborhall',
                'hourly_rate' => 1909.00,
                'hours_week' => 54,
                'active_crew' => true
            ]
        );
        ItSupportTicketCrew::query()->updateOrCreate(
            ['station_name' => 'IT Support Ticket crew 4 · Yara Rahal Harborhall · Harborhall'],
            [
                'station_name' => 'IT Support Ticket crew 4 · Yara Rahal Harborhall · Harborhall',
                'emergency_name' => 'Yara Rahal Harborhall',
                'language_name' => 'Yara Rahal Harborhall',
                'hourly_rate' => 1933.00,
                'hours_week' => 59,
                'active_crew' => false
            ]
        );
        ItSupportTicketSupply::query()->updateOrCreate(
            ['contact_name' => 'IT Support Ticket supply 1 · Karim Farouk Harborhall · Harborhall'],
            [
                'contact_name' => 'IT Support Ticket supply 1 · Karim Farouk Harborhall · Harborhall',
                'quality_ok' => true,
                'warehouse_name' => 'Karim Farouk Harborhall',
                'supply_note' => 'IT Support Ticket supply 1 · Karim Farouk Harborhall · Harborhall is a local business row for Harborhall in Istanbul, Turkey. The amount on this row is 1872.00 TRY. It belongs on the Suppliers · IT Support Ticket book and is not reused by another application.',
                'pack_qty' => 44,
                'preferred' => true
            ]
        );
        ItSupportTicketSupply::query()->updateOrCreate(
            ['contact_name' => 'IT Support Ticket supply 2 · Hiba Rahal Harborhall · Harborhall'],
            [
                'contact_name' => 'IT Support Ticket supply 2 · Hiba Rahal Harborhall · Harborhall',
                'quality_ok' => false,
                'warehouse_name' => 'Hiba Rahal Harborhall',
                'supply_note' => 'IT Support Ticket supply 2 · Hiba Rahal Harborhall · Harborhall is a local business row for Harborhall in Istanbul, Turkey. The amount on this row is 1896.00 TRY. It belongs on the Suppliers · IT Support Ticket book and is not reused by another application.',
                'pack_qty' => 49,
                'preferred' => false
            ]
        );
        ItSupportTicketSupply::query()->updateOrCreate(
            ['contact_name' => 'IT Support Ticket supply 3 · Samir Farouk Harborhall · Harborhall'],
            [
                'contact_name' => 'IT Support Ticket supply 3 · Samir Farouk Harborhall · Harborhall',
                'quality_ok' => true,
                'warehouse_name' => 'Samir Farouk Harborhall',
                'supply_note' => 'IT Support Ticket supply 3 · Samir Farouk Harborhall · Harborhall is a local business row for Harborhall in Istanbul, Turkey. The amount on this row is 1920.00 TRY. It belongs on the Suppliers · IT Support Ticket book and is not reused by another application.',
                'pack_qty' => 54,
                'preferred' => true
            ]
        );
        ItSupportTicketSupply::query()->updateOrCreate(
            ['contact_name' => 'IT Support Ticket supply 4 · Dina Rahal Harborhall · Harborhall'],
            [
                'contact_name' => 'IT Support Ticket supply 4 · Dina Rahal Harborhall · Harborhall',
                'quality_ok' => false,
                'warehouse_name' => 'Dina Rahal Harborhall',
                'supply_note' => 'IT Support Ticket supply 4 · Dina Rahal Harborhall · Harborhall is a local business row for Harborhall in Istanbul, Turkey. The amount on this row is 1944.00 TRY. It belongs on the Suppliers · IT Support Ticket book and is not reused by another application.',
                'pack_qty' => 59,
                'preferred' => false
            ]
        );
        ItSupportTicketDiary::query()->updateOrCreate(
            ['location_name' => 'IT Support Ticket diary 1 · Rashid Farouk Harborhall · Harborhall'],
            [
                'location_name' => 'IT Support Ticket diary 1 · Rashid Farouk Harborhall · Harborhall',
                'follow_up_on' => '2026-12-16',
                'closed_flag' => true,
                'severity' => 'info',
                'witness_name' => 'Rashid Farouk Harborhall',
                'cost_impact' => 1883.00
            ]
        );
        ItSupportTicketDiary::query()->updateOrCreate(
            ['location_name' => 'IT Support Ticket diary 2 · Salma Rahal Harborhall · Harborhall'],
            [
                'location_name' => 'IT Support Ticket diary 2 · Salma Rahal Harborhall · Harborhall',
                'follow_up_on' => '2026-12-17',
                'closed_flag' => false,
                'severity' => 'watch',
                'witness_name' => 'Salma Rahal Harborhall',
                'cost_impact' => 1907.00
            ]
        );
        ItSupportTicketDiary::query()->updateOrCreate(
            ['location_name' => 'IT Support Ticket diary 3 · Farid Farouk Harborhall · Harborhall'],
            [
                'location_name' => 'IT Support Ticket diary 3 · Farid Farouk Harborhall · Harborhall',
                'follow_up_on' => '2026-12-18',
                'closed_flag' => true,
                'severity' => 'act',
                'witness_name' => 'Farid Farouk Harborhall',
                'cost_impact' => 1931.00
            ]
        );
        ItSupportTicketDiary::query()->updateOrCreate(
            ['location_name' => 'IT Support Ticket diary 4 · Amira Rahal Harborhall · Harborhall'],
            [
                'location_name' => 'IT Support Ticket diary 4 · Amira Rahal Harborhall · Harborhall',
                'follow_up_on' => '2026-12-19',
                'closed_flag' => false,
                'severity' => 'stop',
                'witness_name' => 'Amira Rahal Harborhall',
                'cost_impact' => 1955.00
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'it-support-ticket-open'],
            [
                'title' => 'How Harborhall opens IT Support Ticket',
                'excerpt' => 'IT Support Ticket at Harborhall is how a Istanbul desk opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Harborhall in Istanbul runs IT Support Ticket from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'it-support-ticket-monday'],
            [
                'title' => 'IT Support Ticket Monday checklist',
                'category' => 'local business',
                'body' => 'Open IT Support Ticket, then Money · Harborhall, then Diary · Harborhall. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
