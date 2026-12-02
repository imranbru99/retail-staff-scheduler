<?php

namespace App\Filament\DeskWidgets;

use App\Models\RetailStaffSchedulerRecord;
use App\Models\RetailStaffSchedulerParty;
use App\Models\RetailStaffSchedulerCash;
use App\Models\RetailStaffSchedulerCrew;
use App\Models\RetailStaffSchedulerSupply;
use App\Models\RetailStaffSchedulerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Retail Staff Scheduler', (string) RetailStaffSchedulerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Retail Staff Scheduler', (string) RetailStaffSchedulerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Quietlane', (string) RetailStaffSchedulerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Berlin', (string) RetailStaffSchedulerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Retail Staff Scheduler', (string) RetailStaffSchedulerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Quietlane', (string) RetailStaffSchedulerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
