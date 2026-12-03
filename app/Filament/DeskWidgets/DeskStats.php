<?php

namespace App\Filament\DeskWidgets;

use App\Models\EquipmentMaintenanceClinicRecord;
use App\Models\EquipmentMaintenanceClinicParty;
use App\Models\EquipmentMaintenanceClinicCash;
use App\Models\EquipmentMaintenanceClinicCrew;
use App\Models\EquipmentMaintenanceClinicSupply;
use App\Models\EquipmentMaintenanceClinicDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Equipment Maintenance Clinic', (string) EquipmentMaintenanceClinicRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Equipment Maintenance Clinic', (string) EquipmentMaintenanceClinicParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live party rows')->color('primary'),            Stat::make('Money · Hearthandco', (string) EquipmentMaintenanceClinicCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Santiago', (string) EquipmentMaintenanceClinicCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Equipment Maintenance Clinic', (string) EquipmentMaintenanceClinicSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Hearthandco', (string) EquipmentMaintenanceClinicDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live diary rows')->color('primary'),
        ];
    }
}
