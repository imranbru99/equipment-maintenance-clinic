<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\EquipmentMaintenanceClinicRecord;
use App\Models\EquipmentMaintenanceClinicParty;
use App\Models\EquipmentMaintenanceClinicCash;
use App\Models\EquipmentMaintenanceClinicCrew;
use App\Models\EquipmentMaintenanceClinicSupply;
use App\Models\EquipmentMaintenanceClinicDiary;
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
                'name' => 'Hearthandco Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5600000334',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@equipment-maintenance-clinic.test'],
            [
                'name' => 'Mateo Santos Hearthandco',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+56000003341',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@equipment-maintenance-clinic.test'],
            [
                'name' => 'Sofia Oliveira Hearthandco',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+56000003342',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Hearthandco',
            'legal_name' => 'Hearthandco Equipment Maintenance Clinic',
            'tagline' => 'Equipment Maintenance Clinic in Santiago',
            'brand_color' => '#0e7490',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Chile',
            'city' => 'Santiago',
            'currency' => 'CLP',
            'address' => '434 Avenida Providencia, Santiago, Chile',
            'timezone' => 'America/Santiago',
            'locale' => 'es_CL',
            'company_phone' => '+5600000334',
            'company_email' => 'hello@equipment-maintenance-clinic.test',
            'whatsapp' => '5600000334',
            'service_area' => 'Santiago, Chile',
            'tax_name' => 'IVA',
            'tax_rate' => '19',
            'invoice_prefix' => 'HEAR-0334',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                EquipmentMaintenanceClinicRecord::query()->updateOrCreate(
            ['asset_code' => 'Equipment Maintenance Clinic record 1 · Mateo Santos Hearthandco · Hearthandco'],
            [
                'asset_code' => 'Equipment Maintenance Clinic record 1 · Mateo Santos Hearthandco · Hearthandco',
                'fault_title' => 'Santiago Fault 1',
                'downtime_hr' => 66,
                'repair_cost' => 1586.00,
                'fee_amount' => 1586.00,
                'balance_due' => 1586.00
            ]
        );
        EquipmentMaintenanceClinicRecord::query()->updateOrCreate(
            ['asset_code' => 'Equipment Maintenance Clinic record 2 · Sofia Oliveira Hearthandco · Hearthandco'],
            [
                'asset_code' => 'Equipment Maintenance Clinic record 2 · Sofia Oliveira Hearthandco · Hearthandco',
                'fault_title' => 'Santiago Fault 2',
                'downtime_hr' => 71,
                'repair_cost' => 1610.00,
                'fee_amount' => 1610.00,
                'balance_due' => 1610.00
            ]
        );
        EquipmentMaintenanceClinicRecord::query()->updateOrCreate(
            ['asset_code' => 'Equipment Maintenance Clinic record 3 · Camila Santos Hearthandco · Hearthandco'],
            [
                'asset_code' => 'Equipment Maintenance Clinic record 3 · Camila Santos Hearthandco · Hearthandco',
                'fault_title' => 'Santiago Fault 3',
                'downtime_hr' => 76,
                'repair_cost' => 1634.00,
                'fee_amount' => 1634.00,
                'balance_due' => 1634.00
            ]
        );
        EquipmentMaintenanceClinicRecord::query()->updateOrCreate(
            ['asset_code' => 'Equipment Maintenance Clinic record 4 · Andre Oliveira Hearthandco · Hearthandco'],
            [
                'asset_code' => 'Equipment Maintenance Clinic record 4 · Andre Oliveira Hearthandco · Hearthandco',
                'fault_title' => 'Santiago Fault 4',
                'downtime_hr' => 81,
                'repair_cost' => 1658.00,
                'fee_amount' => 1658.00,
                'balance_due' => 1658.00
            ]
        );
        EquipmentMaintenanceClinicParty::query()->updateOrCreate(
            ['patient_name' => 'Equipment Maintenance Clinic party 1 · Lucia Santos Hearthandco · Hearthandco'],
            [
                'patient_name' => 'Equipment Maintenance Clinic party 1 · Lucia Santos Hearthandco · Hearthandco',
                'chart_no' => 'Santiago Chart 1',
                'visit_count' => 66,
                'next_visit' => '2026-12-11',
                'external_ref' => 'Santiago External reference 1',
                'renewal_on' => '2026-12-11'
            ]
        );
        EquipmentMaintenanceClinicParty::query()->updateOrCreate(
            ['patient_name' => 'Equipment Maintenance Clinic party 2 · Diego Oliveira Hearthandco · Hearthandco'],
            [
                'patient_name' => 'Equipment Maintenance Clinic party 2 · Diego Oliveira Hearthandco · Hearthandco',
                'chart_no' => 'Santiago Chart 2',
                'visit_count' => 71,
                'next_visit' => '2026-12-12',
                'external_ref' => 'Santiago External reference 2',
                'renewal_on' => '2026-12-12'
            ]
        );
        EquipmentMaintenanceClinicParty::query()->updateOrCreate(
            ['patient_name' => 'Equipment Maintenance Clinic party 3 · Valentina Santos Hearthandco · Hearthandco'],
            [
                'patient_name' => 'Equipment Maintenance Clinic party 3 · Valentina Santos Hearthandco · Hearthandco',
                'chart_no' => 'Santiago Chart 3',
                'visit_count' => 76,
                'next_visit' => '2026-12-13',
                'external_ref' => 'Santiago External reference 3',
                'renewal_on' => '2026-12-13'
            ]
        );
        EquipmentMaintenanceClinicParty::query()->updateOrCreate(
            ['patient_name' => 'Equipment Maintenance Clinic party 4 · Noah Oliveira Hearthandco · Hearthandco'],
            [
                'patient_name' => 'Equipment Maintenance Clinic party 4 · Noah Oliveira Hearthandco · Hearthandco',
                'chart_no' => 'Santiago Chart 4',
                'visit_count' => 81,
                'next_visit' => '2026-12-14',
                'external_ref' => 'Santiago External reference 4',
                'renewal_on' => '2026-12-14'
            ]
        );
        EquipmentMaintenanceClinicCash::query()->updateOrCreate(
            ['currency_code' => 'Equipment Maintenance Clinic cash 1 · Isabella Santos Hearthandco · Hearthandco'],
            [
                'currency_code' => 'Equipment Maintenance Clinic cash 1 · Isabella Santos Hearthandco · Hearthandco',
                'approved_flag' => true,
                'issued_on' => '2026-12-11',
                'tax_amount' => 1608.00,
                'method_name' => 'cash',
                'money_state' => 'draft'
            ]
        );
        EquipmentMaintenanceClinicCash::query()->updateOrCreate(
            ['currency_code' => 'Equipment Maintenance Clinic cash 2 · Leo Oliveira Hearthandco · Hearthandco'],
            [
                'currency_code' => 'Equipment Maintenance Clinic cash 2 · Leo Oliveira Hearthandco · Hearthandco',
                'approved_flag' => false,
                'issued_on' => '2026-12-12',
                'tax_amount' => 1632.00,
                'method_name' => 'card',
                'money_state' => 'sent'
            ]
        );
        EquipmentMaintenanceClinicCash::query()->updateOrCreate(
            ['currency_code' => 'Equipment Maintenance Clinic cash 3 · Maya Santos Hearthandco · Hearthandco'],
            [
                'currency_code' => 'Equipment Maintenance Clinic cash 3 · Maya Santos Hearthandco · Hearthandco',
                'approved_flag' => true,
                'issued_on' => '2026-12-13',
                'tax_amount' => 1656.00,
                'method_name' => 'transfer',
                'money_state' => 'partial'
            ]
        );
        EquipmentMaintenanceClinicCash::query()->updateOrCreate(
            ['currency_code' => 'Equipment Maintenance Clinic cash 4 · Owen Oliveira Hearthandco · Hearthandco'],
            [
                'currency_code' => 'Equipment Maintenance Clinic cash 4 · Owen Oliveira Hearthandco · Hearthandco',
                'approved_flag' => false,
                'issued_on' => '2026-12-14',
                'tax_amount' => 1680.00,
                'method_name' => 'credit',
                'money_state' => 'paid'
            ]
        );
        EquipmentMaintenanceClinicCrew::query()->updateOrCreate(
            ['station_name' => 'Equipment Maintenance Clinic crew 1 · Mateo Santos Hearthandco · Hearthandco'],
            [
                'station_name' => 'Equipment Maintenance Clinic crew 1 · Mateo Santos Hearthandco · Hearthandco',
                'overtime_ok' => true,
                'language_name' => 'Mateo Santos Hearthandco',
                'shift_name' => 'open',
                'hours_week' => 66,
                'active_crew' => true
            ]
        );
        EquipmentMaintenanceClinicCrew::query()->updateOrCreate(
            ['station_name' => 'Equipment Maintenance Clinic crew 2 · Sofia Oliveira Hearthandco · Hearthandco'],
            [
                'station_name' => 'Equipment Maintenance Clinic crew 2 · Sofia Oliveira Hearthandco · Hearthandco',
                'overtime_ok' => false,
                'language_name' => 'Sofia Oliveira Hearthandco',
                'shift_name' => 'mid',
                'hours_week' => 71,
                'active_crew' => false
            ]
        );
        EquipmentMaintenanceClinicCrew::query()->updateOrCreate(
            ['station_name' => 'Equipment Maintenance Clinic crew 3 · Camila Santos Hearthandco · Hearthandco'],
            [
                'station_name' => 'Equipment Maintenance Clinic crew 3 · Camila Santos Hearthandco · Hearthandco',
                'overtime_ok' => true,
                'language_name' => 'Camila Santos Hearthandco',
                'shift_name' => 'close',
                'hours_week' => 76,
                'active_crew' => true
            ]
        );
        EquipmentMaintenanceClinicCrew::query()->updateOrCreate(
            ['station_name' => 'Equipment Maintenance Clinic crew 4 · Andre Oliveira Hearthandco · Hearthandco'],
            [
                'station_name' => 'Equipment Maintenance Clinic crew 4 · Andre Oliveira Hearthandco · Hearthandco',
                'overtime_ok' => false,
                'language_name' => 'Andre Oliveira Hearthandco',
                'shift_name' => 'night',
                'hours_week' => 81,
                'active_crew' => false
            ]
        );
        EquipmentMaintenanceClinicSupply::query()->updateOrCreate(
            ['sku_code' => 'Equipment Maintenance Clinic supply 1 · Lucia Santos Hearthandco · Hearthandco'],
            [
                'sku_code' => 'Equipment Maintenance Clinic supply 1 · Lucia Santos Hearthandco · Hearthandco',
                'preferred' => true,
                'contact_name' => 'Lucia Santos Hearthandco',
                'contract_until' => '2026-12-11',
                'warehouse_name' => 'Lucia Santos Hearthandco',
                'supply_note' => 'Equipment Maintenance Clinic supply 1 · Lucia Santos Hearthandco · Hearthandco is a healthcare row for Hearthandco in Santiago, Chile. The amount on this row is 1630.00 CLP. It belongs on the Suppliers · Equipment Maintenance Clinic book and is not reused by another application.'
            ]
        );
        EquipmentMaintenanceClinicSupply::query()->updateOrCreate(
            ['sku_code' => 'Equipment Maintenance Clinic supply 2 · Diego Oliveira Hearthandco · Hearthandco'],
            [
                'sku_code' => 'Equipment Maintenance Clinic supply 2 · Diego Oliveira Hearthandco · Hearthandco',
                'preferred' => false,
                'contact_name' => 'Diego Oliveira Hearthandco',
                'contract_until' => '2026-12-12',
                'warehouse_name' => 'Diego Oliveira Hearthandco',
                'supply_note' => 'Equipment Maintenance Clinic supply 2 · Diego Oliveira Hearthandco · Hearthandco is a healthcare row for Hearthandco in Santiago, Chile. The amount on this row is 1654.00 CLP. It belongs on the Suppliers · Equipment Maintenance Clinic book and is not reused by another application.'
            ]
        );
        EquipmentMaintenanceClinicSupply::query()->updateOrCreate(
            ['sku_code' => 'Equipment Maintenance Clinic supply 3 · Valentina Santos Hearthandco · Hearthandco'],
            [
                'sku_code' => 'Equipment Maintenance Clinic supply 3 · Valentina Santos Hearthandco · Hearthandco',
                'preferred' => true,
                'contact_name' => 'Valentina Santos Hearthandco',
                'contract_until' => '2026-12-13',
                'warehouse_name' => 'Valentina Santos Hearthandco',
                'supply_note' => 'Equipment Maintenance Clinic supply 3 · Valentina Santos Hearthandco · Hearthandco is a healthcare row for Hearthandco in Santiago, Chile. The amount on this row is 1678.00 CLP. It belongs on the Suppliers · Equipment Maintenance Clinic book and is not reused by another application.'
            ]
        );
        EquipmentMaintenanceClinicSupply::query()->updateOrCreate(
            ['sku_code' => 'Equipment Maintenance Clinic supply 4 · Noah Oliveira Hearthandco · Hearthandco'],
            [
                'sku_code' => 'Equipment Maintenance Clinic supply 4 · Noah Oliveira Hearthandco · Hearthandco',
                'preferred' => false,
                'contact_name' => 'Noah Oliveira Hearthandco',
                'contract_until' => '2026-12-14',
                'warehouse_name' => 'Noah Oliveira Hearthandco',
                'supply_note' => 'Equipment Maintenance Clinic supply 4 · Noah Oliveira Hearthandco · Hearthandco is a healthcare row for Hearthandco in Santiago, Chile. The amount on this row is 1702.00 CLP. It belongs on the Suppliers · Equipment Maintenance Clinic book and is not reused by another application.'
            ]
        );
        EquipmentMaintenanceClinicDiary::query()->updateOrCreate(
            ['owner_name' => 'Equipment Maintenance Clinic diary 1 · Isabella Santos Hearthandco · Hearthandco'],
            [
                'owner_name' => 'Equipment Maintenance Clinic diary 1 · Isabella Santos Hearthandco · Hearthandco',
                'location_name' => 'Isabella Santos Hearthandco',
                'follow_up_on' => '2026-12-11',
                'closed_flag' => true,
                'attachment_ref' => 'Santiago File reference 1',
                'next_step' => 'Santiago Next step 1'
            ]
        );
        EquipmentMaintenanceClinicDiary::query()->updateOrCreate(
            ['owner_name' => 'Equipment Maintenance Clinic diary 2 · Leo Oliveira Hearthandco · Hearthandco'],
            [
                'owner_name' => 'Equipment Maintenance Clinic diary 2 · Leo Oliveira Hearthandco · Hearthandco',
                'location_name' => 'Leo Oliveira Hearthandco',
                'follow_up_on' => '2026-12-12',
                'closed_flag' => false,
                'attachment_ref' => 'Santiago File reference 2',
                'next_step' => 'Santiago Next step 2'
            ]
        );
        EquipmentMaintenanceClinicDiary::query()->updateOrCreate(
            ['owner_name' => 'Equipment Maintenance Clinic diary 3 · Maya Santos Hearthandco · Hearthandco'],
            [
                'owner_name' => 'Equipment Maintenance Clinic diary 3 · Maya Santos Hearthandco · Hearthandco',
                'location_name' => 'Maya Santos Hearthandco',
                'follow_up_on' => '2026-12-13',
                'closed_flag' => true,
                'attachment_ref' => 'Santiago File reference 3',
                'next_step' => 'Santiago Next step 3'
            ]
        );
        EquipmentMaintenanceClinicDiary::query()->updateOrCreate(
            ['owner_name' => 'Equipment Maintenance Clinic diary 4 · Owen Oliveira Hearthandco · Hearthandco'],
            [
                'owner_name' => 'Equipment Maintenance Clinic diary 4 · Owen Oliveira Hearthandco · Hearthandco',
                'location_name' => 'Owen Oliveira Hearthandco',
                'follow_up_on' => '2026-12-14',
                'closed_flag' => false,
                'attachment_ref' => 'Santiago File reference 4',
                'next_step' => 'Santiago Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'equipment-maintenance-clinic-open'],
            [
                'title' => 'How Hearthandco opens Equipment Maintenance Clinic',
                'excerpt' => 'Santiago is where Hearthandco put Equipment Maintenance Clinic. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Hearthandco in Santiago runs Equipment Maintenance Clinic from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'equipment-maintenance-clinic-monday'],
            [
                'title' => 'Equipment Maintenance Clinic Monday checklist',
                'category' => 'healthcare',
                'body' => 'Open Equipment Maintenance Clinic, then Money · Hearthandco, then Diary · Hearthandco. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
