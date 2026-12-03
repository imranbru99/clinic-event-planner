<?php

namespace App\Filament\DeskWidgets;

use App\Models\ClinicEventPlannerRecord;
use App\Models\ClinicEventPlannerParty;
use App\Models\ClinicEventPlannerCash;
use App\Models\ClinicEventPlannerCrew;
use App\Models\ClinicEventPlannerSupply;
use App\Models\ClinicEventPlannerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Clinic Event Planner', (string) ClinicEventPlannerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Clinic Event Planner', (string) ClinicEventPlannerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live party rows')->color('primary'),            Stat::make('Money · Groveandco', (string) ClinicEventPlannerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Buenos Aires', (string) ClinicEventPlannerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Clinic Event Planner', (string) ClinicEventPlannerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Groveandco', (string) ClinicEventPlannerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live diary rows')->color('primary'),
        ];
    }
}
