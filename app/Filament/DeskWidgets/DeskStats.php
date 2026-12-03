<?php

namespace App\Filament\DeskWidgets;

use App\Models\WeeklyHotelReviewRecord;
use App\Models\WeeklyHotelReviewParty;
use App\Models\WeeklyHotelReviewCash;
use App\Models\WeeklyHotelReviewCrew;
use App\Models\WeeklyHotelReviewSupply;
use App\Models\WeeklyHotelReviewDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Weekly Hotel Review', (string) WeeklyHotelReviewRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Weekly Hotel Review', (string) WeeklyHotelReviewParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live party rows')->color('primary'),            Stat::make('Money · Clearmill', (string) WeeklyHotelReviewCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Oslo', (string) WeeklyHotelReviewCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Weekly Hotel Review', (string) WeeklyHotelReviewSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Clearmill', (string) WeeklyHotelReviewDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live diary rows')->color('primary'),
        ];
    }
}
