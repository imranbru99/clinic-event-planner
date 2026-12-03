<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ClinicEventPlannerRecord;
use App\Models\ClinicEventPlannerParty;
use App\Models\ClinicEventPlannerCash;
use App\Models\ClinicEventPlannerCrew;
use App\Models\ClinicEventPlannerSupply;
use App\Models\ClinicEventPlannerDiary;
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
                'name' => 'Groveandco Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5400000333',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@clinic-event-planner.test'],
            [
                'name' => 'Mateo Ibarra Groveandco',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+54000003331',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@clinic-event-planner.test'],
            [
                'name' => 'Sofia Fernandes Groveandco',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+54000003332',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Groveandco',
            'legal_name' => 'Groveandco Clinic Event Planner',
            'tagline' => 'Clinic Event Planner in Buenos Aires',
            'brand_color' => '#6d28d9',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Argentina',
            'city' => 'Buenos Aires',
            'currency' => 'ARS',
            'address' => '433 Avenida Corrientes, Buenos Aires, Argentina',
            'timezone' => 'America/Argentina/Buenos_Aires',
            'locale' => 'es_AR',
            'company_phone' => '+5400000333',
            'company_email' => 'hello@clinic-event-planner.test',
            'whatsapp' => '5400000333',
            'service_area' => 'Buenos Aires, Argentina',
            'tax_name' => 'IVA',
            'tax_rate' => '21',
            'invoice_prefix' => 'GROV-0333',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ClinicEventPlannerRecord::query()->updateOrCreate(
            ['chart_no' => 'Clinic Event Planner record 1 · Mateo Ibarra Groveandco · Groveandco'],
            [
                'chart_no' => 'Clinic Event Planner record 1 · Mateo Ibarra Groveandco · Groveandco',
                'clinician_name' => 'Mateo Ibarra Groveandco',
                'fee_amount' => 1567.00,
                'channel_name' => 'Mateo Ibarra Groveandco',
                'location_name' => 'Mateo Ibarra Groveandco',
                'window_end' => '2026-12-10 08:15:00'
            ]
        );
        ClinicEventPlannerRecord::query()->updateOrCreate(
            ['chart_no' => 'Clinic Event Planner record 2 · Sofia Fernandes Groveandco · Groveandco'],
            [
                'chart_no' => 'Clinic Event Planner record 2 · Sofia Fernandes Groveandco · Groveandco',
                'clinician_name' => 'Sofia Fernandes Groveandco',
                'fee_amount' => 1591.00,
                'channel_name' => 'Sofia Fernandes Groveandco',
                'location_name' => 'Sofia Fernandes Groveandco',
                'window_end' => '2026-12-11 09:15:00'
            ]
        );
        ClinicEventPlannerRecord::query()->updateOrCreate(
            ['chart_no' => 'Clinic Event Planner record 3 · Camila Ibarra Groveandco · Groveandco'],
            [
                'chart_no' => 'Clinic Event Planner record 3 · Camila Ibarra Groveandco · Groveandco',
                'clinician_name' => 'Camila Ibarra Groveandco',
                'fee_amount' => 1615.00,
                'channel_name' => 'Camila Ibarra Groveandco',
                'location_name' => 'Camila Ibarra Groveandco',
                'window_end' => '2026-12-12 10:15:00'
            ]
        );
        ClinicEventPlannerRecord::query()->updateOrCreate(
            ['chart_no' => 'Clinic Event Planner record 4 · Andre Fernandes Groveandco · Groveandco'],
            [
                'chart_no' => 'Clinic Event Planner record 4 · Andre Fernandes Groveandco · Groveandco',
                'clinician_name' => 'Andre Fernandes Groveandco',
                'fee_amount' => 1639.00,
                'channel_name' => 'Andre Fernandes Groveandco',
                'location_name' => 'Andre Fernandes Groveandco',
                'window_end' => '2026-12-13 11:15:00'
            ]
        );
        ClinicEventPlannerParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Event Planner party 1 · Lucia Ibarra Groveandco · Groveandco'],
            [
                'patient_name' => 'Clinic Event Planner party 1 · Lucia Ibarra Groveandco · Groveandco',
                'chart_no' => 'Buenos Aires Chart 1',
                'visit_count' => 65,
                'next_visit' => '2026-12-10',
                'window_end' => '2026-12-10 08:15:00',
                'external_ref' => 'Buenos Aires External reference 1'
            ]
        );
        ClinicEventPlannerParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Event Planner party 2 · Diego Fernandes Groveandco · Groveandco'],
            [
                'patient_name' => 'Clinic Event Planner party 2 · Diego Fernandes Groveandco · Groveandco',
                'chart_no' => 'Buenos Aires Chart 2',
                'visit_count' => 70,
                'next_visit' => '2026-12-11',
                'window_end' => '2026-12-11 09:15:00',
                'external_ref' => 'Buenos Aires External reference 2'
            ]
        );
        ClinicEventPlannerParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Event Planner party 3 · Valentina Ibarra Groveandco · Groveandco'],
            [
                'patient_name' => 'Clinic Event Planner party 3 · Valentina Ibarra Groveandco · Groveandco',
                'chart_no' => 'Buenos Aires Chart 3',
                'visit_count' => 75,
                'next_visit' => '2026-12-12',
                'window_end' => '2026-12-12 10:15:00',
                'external_ref' => 'Buenos Aires External reference 3'
            ]
        );
        ClinicEventPlannerParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Event Planner party 4 · Noah Fernandes Groveandco · Groveandco'],
            [
                'patient_name' => 'Clinic Event Planner party 4 · Noah Fernandes Groveandco · Groveandco',
                'chart_no' => 'Buenos Aires Chart 4',
                'visit_count' => 80,
                'next_visit' => '2026-12-13',
                'window_end' => '2026-12-13 11:15:00',
                'external_ref' => 'Buenos Aires External reference 4'
            ]
        );
        ClinicEventPlannerCash::query()->updateOrCreate(
            ['currency_code' => 'Clinic Event Planner cash 1 · Isabella Ibarra Groveandco · Groveandco'],
            [
                'currency_code' => 'Clinic Event Planner cash 1 · Isabella Ibarra Groveandco · Groveandco',
                'money_note' => 'Clinic Event Planner cash 1 · Isabella Ibarra Groveandco · Groveandco is a healthcare row for Groveandco in Buenos Aires, Argentina. The amount on this row is 1589.00 ARS. It belongs on the Money · Groveandco book and is not reused by another application.',
                'issued_on' => '2026-12-10',
                'tax_amount' => 1589.00,
                'paid_amount' => 1589.00,
                'receipt_sent' => true
            ]
        );
        ClinicEventPlannerCash::query()->updateOrCreate(
            ['currency_code' => 'Clinic Event Planner cash 2 · Leo Fernandes Groveandco · Groveandco'],
            [
                'currency_code' => 'Clinic Event Planner cash 2 · Leo Fernandes Groveandco · Groveandco',
                'money_note' => 'Clinic Event Planner cash 2 · Leo Fernandes Groveandco · Groveandco is a healthcare row for Groveandco in Buenos Aires, Argentina. The amount on this row is 1613.00 ARS. It belongs on the Money · Groveandco book and is not reused by another application.',
                'issued_on' => '2026-12-11',
                'tax_amount' => 1613.00,
                'paid_amount' => 1613.00,
                'receipt_sent' => false
            ]
        );
        ClinicEventPlannerCash::query()->updateOrCreate(
            ['currency_code' => 'Clinic Event Planner cash 3 · Maya Ibarra Groveandco · Groveandco'],
            [
                'currency_code' => 'Clinic Event Planner cash 3 · Maya Ibarra Groveandco · Groveandco',
                'money_note' => 'Clinic Event Planner cash 3 · Maya Ibarra Groveandco · Groveandco is a healthcare row for Groveandco in Buenos Aires, Argentina. The amount on this row is 1637.00 ARS. It belongs on the Money · Groveandco book and is not reused by another application.',
                'issued_on' => '2026-12-12',
                'tax_amount' => 1637.00,
                'paid_amount' => 1637.00,
                'receipt_sent' => true
            ]
        );
        ClinicEventPlannerCash::query()->updateOrCreate(
            ['currency_code' => 'Clinic Event Planner cash 4 · Owen Fernandes Groveandco · Groveandco'],
            [
                'currency_code' => 'Clinic Event Planner cash 4 · Owen Fernandes Groveandco · Groveandco',
                'money_note' => 'Clinic Event Planner cash 4 · Owen Fernandes Groveandco · Groveandco is a healthcare row for Groveandco in Buenos Aires, Argentina. The amount on this row is 1661.00 ARS. It belongs on the Money · Groveandco book and is not reused by another application.',
                'issued_on' => '2026-12-13',
                'tax_amount' => 1661.00,
                'paid_amount' => 1661.00,
                'receipt_sent' => false
            ]
        );
        ClinicEventPlannerCrew::query()->updateOrCreate(
            ['badge_code' => 'Clinic Event Planner crew 1 · Mateo Ibarra Groveandco · Groveandco'],
            [
                'badge_code' => 'Clinic Event Planner crew 1 · Mateo Ibarra Groveandco · Groveandco',
                'emergency_name' => 'Mateo Ibarra Groveandco',
                'language_name' => 'Mateo Ibarra Groveandco',
                'shift_name' => 'open',
                'hired_on' => '2026-12-10',
                'overtime_ok' => true
            ]
        );
        ClinicEventPlannerCrew::query()->updateOrCreate(
            ['badge_code' => 'Clinic Event Planner crew 2 · Sofia Fernandes Groveandco · Groveandco'],
            [
                'badge_code' => 'Clinic Event Planner crew 2 · Sofia Fernandes Groveandco · Groveandco',
                'emergency_name' => 'Sofia Fernandes Groveandco',
                'language_name' => 'Sofia Fernandes Groveandco',
                'shift_name' => 'mid',
                'hired_on' => '2026-12-11',
                'overtime_ok' => false
            ]
        );
        ClinicEventPlannerCrew::query()->updateOrCreate(
            ['badge_code' => 'Clinic Event Planner crew 3 · Camila Ibarra Groveandco · Groveandco'],
            [
                'badge_code' => 'Clinic Event Planner crew 3 · Camila Ibarra Groveandco · Groveandco',
                'emergency_name' => 'Camila Ibarra Groveandco',
                'language_name' => 'Camila Ibarra Groveandco',
                'shift_name' => 'close',
                'hired_on' => '2026-12-12',
                'overtime_ok' => true
            ]
        );
        ClinicEventPlannerCrew::query()->updateOrCreate(
            ['badge_code' => 'Clinic Event Planner crew 4 · Andre Fernandes Groveandco · Groveandco'],
            [
                'badge_code' => 'Clinic Event Planner crew 4 · Andre Fernandes Groveandco · Groveandco',
                'emergency_name' => 'Andre Fernandes Groveandco',
                'language_name' => 'Andre Fernandes Groveandco',
                'shift_name' => 'night',
                'hired_on' => '2026-12-13',
                'overtime_ok' => false
            ]
        );
        ClinicEventPlannerSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Event Planner supply 1 · Lucia Ibarra Groveandco · Groveandco'],
            [
                'sku_code' => 'Clinic Event Planner supply 1 · Lucia Ibarra Groveandco · Groveandco',
                'preferred' => true,
                'contact_name' => 'Lucia Ibarra Groveandco',
                'min_order' => 65,
                'contract_until' => '2026-12-10',
                'supply_note' => 'Clinic Event Planner supply 1 · Lucia Ibarra Groveandco · Groveandco is a healthcare row for Groveandco in Buenos Aires, Argentina. The amount on this row is 1611.00 ARS. It belongs on the Suppliers · Clinic Event Planner book and is not reused by another application.'
            ]
        );
        ClinicEventPlannerSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Event Planner supply 2 · Diego Fernandes Groveandco · Groveandco'],
            [
                'sku_code' => 'Clinic Event Planner supply 2 · Diego Fernandes Groveandco · Groveandco',
                'preferred' => false,
                'contact_name' => 'Diego Fernandes Groveandco',
                'min_order' => 70,
                'contract_until' => '2026-12-11',
                'supply_note' => 'Clinic Event Planner supply 2 · Diego Fernandes Groveandco · Groveandco is a healthcare row for Groveandco in Buenos Aires, Argentina. The amount on this row is 1635.00 ARS. It belongs on the Suppliers · Clinic Event Planner book and is not reused by another application.'
            ]
        );
        ClinicEventPlannerSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Event Planner supply 3 · Valentina Ibarra Groveandco · Groveandco'],
            [
                'sku_code' => 'Clinic Event Planner supply 3 · Valentina Ibarra Groveandco · Groveandco',
                'preferred' => true,
                'contact_name' => 'Valentina Ibarra Groveandco',
                'min_order' => 75,
                'contract_until' => '2026-12-12',
                'supply_note' => 'Clinic Event Planner supply 3 · Valentina Ibarra Groveandco · Groveandco is a healthcare row for Groveandco in Buenos Aires, Argentina. The amount on this row is 1659.00 ARS. It belongs on the Suppliers · Clinic Event Planner book and is not reused by another application.'
            ]
        );
        ClinicEventPlannerSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Event Planner supply 4 · Noah Fernandes Groveandco · Groveandco'],
            [
                'sku_code' => 'Clinic Event Planner supply 4 · Noah Fernandes Groveandco · Groveandco',
                'preferred' => false,
                'contact_name' => 'Noah Fernandes Groveandco',
                'min_order' => 80,
                'contract_until' => '2026-12-13',
                'supply_note' => 'Clinic Event Planner supply 4 · Noah Fernandes Groveandco · Groveandco is a healthcare row for Groveandco in Buenos Aires, Argentina. The amount on this row is 1683.00 ARS. It belongs on the Suppliers · Clinic Event Planner book and is not reused by another application.'
            ]
        );
        ClinicEventPlannerDiary::query()->updateOrCreate(
            ['owner_name' => 'Clinic Event Planner diary 1 · Isabella Ibarra Groveandco · Groveandco'],
            [
                'owner_name' => 'Clinic Event Planner diary 1 · Isabella Ibarra Groveandco · Groveandco',
                'location_name' => 'Isabella Ibarra Groveandco',
                'follow_up_on' => '2026-12-10',
                'closed_flag' => true,
                'entry_body' => 'Clinic Event Planner diary 1 · Isabella Ibarra Groveandco · Groveandco is a healthcare row for Groveandco in Buenos Aires, Argentina. The amount on this row is 1622.00 ARS. It belongs on the Diary · Groveandco book and is not reused by another application.',
                'diary_note' => 'Clinic Event Planner diary 1 · Isabella Ibarra Groveandco · Groveandco is a healthcare row for Groveandco in Buenos Aires, Argentina. The amount on this row is 1622.00 ARS. It belongs on the Diary · Groveandco book and is not reused by another application.'
            ]
        );
        ClinicEventPlannerDiary::query()->updateOrCreate(
            ['owner_name' => 'Clinic Event Planner diary 2 · Leo Fernandes Groveandco · Groveandco'],
            [
                'owner_name' => 'Clinic Event Planner diary 2 · Leo Fernandes Groveandco · Groveandco',
                'location_name' => 'Leo Fernandes Groveandco',
                'follow_up_on' => '2026-12-11',
                'closed_flag' => false,
                'entry_body' => 'Clinic Event Planner diary 2 · Leo Fernandes Groveandco · Groveandco is a healthcare row for Groveandco in Buenos Aires, Argentina. The amount on this row is 1646.00 ARS. It belongs on the Diary · Groveandco book and is not reused by another application.',
                'diary_note' => 'Clinic Event Planner diary 2 · Leo Fernandes Groveandco · Groveandco is a healthcare row for Groveandco in Buenos Aires, Argentina. The amount on this row is 1646.00 ARS. It belongs on the Diary · Groveandco book and is not reused by another application.'
            ]
        );
        ClinicEventPlannerDiary::query()->updateOrCreate(
            ['owner_name' => 'Clinic Event Planner diary 3 · Maya Ibarra Groveandco · Groveandco'],
            [
                'owner_name' => 'Clinic Event Planner diary 3 · Maya Ibarra Groveandco · Groveandco',
                'location_name' => 'Maya Ibarra Groveandco',
                'follow_up_on' => '2026-12-12',
                'closed_flag' => true,
                'entry_body' => 'Clinic Event Planner diary 3 · Maya Ibarra Groveandco · Groveandco is a healthcare row for Groveandco in Buenos Aires, Argentina. The amount on this row is 1670.00 ARS. It belongs on the Diary · Groveandco book and is not reused by another application.',
                'diary_note' => 'Clinic Event Planner diary 3 · Maya Ibarra Groveandco · Groveandco is a healthcare row for Groveandco in Buenos Aires, Argentina. The amount on this row is 1670.00 ARS. It belongs on the Diary · Groveandco book and is not reused by another application.'
            ]
        );
        ClinicEventPlannerDiary::query()->updateOrCreate(
            ['owner_name' => 'Clinic Event Planner diary 4 · Owen Fernandes Groveandco · Groveandco'],
            [
                'owner_name' => 'Clinic Event Planner diary 4 · Owen Fernandes Groveandco · Groveandco',
                'location_name' => 'Owen Fernandes Groveandco',
                'follow_up_on' => '2026-12-13',
                'closed_flag' => false,
                'entry_body' => 'Clinic Event Planner diary 4 · Owen Fernandes Groveandco · Groveandco is a healthcare row for Groveandco in Buenos Aires, Argentina. The amount on this row is 1694.00 ARS. It belongs on the Diary · Groveandco book and is not reused by another application.',
                'diary_note' => 'Clinic Event Planner diary 4 · Owen Fernandes Groveandco · Groveandco is a healthcare row for Groveandco in Buenos Aires, Argentina. The amount on this row is 1694.00 ARS. It belongs on the Diary · Groveandco book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'clinic-event-planner-open'],
            [
                'title' => 'How Groveandco opens Clinic Event Planner',
                'excerpt' => 'Open Groveandco when the clinic in Buenos Aires needs Clinic Event Planner handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Groveandco in Buenos Aires runs Clinic Event Planner from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'clinic-event-planner-monday'],
            [
                'title' => 'Clinic Event Planner Monday checklist',
                'category' => 'healthcare',
                'body' => 'Open Clinic Event Planner, then Money · Groveandco, then Diary · Groveandco. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
