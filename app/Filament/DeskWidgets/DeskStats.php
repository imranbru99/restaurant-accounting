<?php

namespace App\Filament\DeskWidgets;

use App\Models\RestaurantAccountingRecord;
use App\Models\RestaurantAccountingParty;
use App\Models\RestaurantAccountingCash;
use App\Models\RestaurantAccountingCrew;
use App\Models\RestaurantAccountingSupply;
use App\Models\RestaurantAccountingDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Restaurant Accounting', (string) RestaurantAccountingRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Restaurant Accounting', (string) RestaurantAccountingParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live party rows')->color('primary'),            Stat::make('Money · Sableworks', (string) RestaurantAccountingCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Karachi', (string) RestaurantAccountingCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Restaurant Accounting', (string) RestaurantAccountingSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Sableworks', (string) RestaurantAccountingDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live diary rows')->color('primary'),
        ];
    }
}
