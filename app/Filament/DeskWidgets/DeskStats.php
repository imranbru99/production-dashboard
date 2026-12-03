<?php

namespace App\Filament\DeskWidgets;

use App\Models\ProductionDashboardRecord;
use App\Models\ProductionDashboardParty;
use App\Models\ProductionDashboardCash;
use App\Models\ProductionDashboardCrew;
use App\Models\ProductionDashboardSupply;
use App\Models\ProductionDashboardDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Production Dashboard', (string) ProductionDashboardRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Production Dashboard', (string) ProductionDashboardParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Copperhouse', (string) ProductionDashboardCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Rome', (string) ProductionDashboardCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Production Dashboard', (string) ProductionDashboardSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Copperhouse', (string) ProductionDashboardDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
