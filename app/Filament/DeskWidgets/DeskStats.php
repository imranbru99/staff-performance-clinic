<?php

namespace App\Filament\DeskWidgets;

use App\Models\StaffPerformanceClinicRecord;
use App\Models\StaffPerformanceClinicParty;
use App\Models\StaffPerformanceClinicCash;
use App\Models\StaffPerformanceClinicCrew;
use App\Models\StaffPerformanceClinicSupply;
use App\Models\StaffPerformanceClinicDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Staff Performance Clinic', (string) StaffPerformanceClinicRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Staff Performance Clinic', (string) StaffPerformanceClinicParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live party rows')->color('primary'),            Stat::make('Money · Stoneandco', (string) StaffPerformanceClinicCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Busan', (string) StaffPerformanceClinicCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Staff Performance Clinic', (string) StaffPerformanceClinicSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Stoneandco', (string) StaffPerformanceClinicDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live diary rows')->color('primary'),
        ];
    }
}
