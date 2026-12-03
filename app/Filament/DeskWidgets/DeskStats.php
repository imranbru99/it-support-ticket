<?php

namespace App\Filament\DeskWidgets;

use App\Models\ItSupportTicketRecord;
use App\Models\ItSupportTicketParty;
use App\Models\ItSupportTicketCash;
use App\Models\ItSupportTicketCrew;
use App\Models\ItSupportTicketSupply;
use App\Models\ItSupportTicketDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('IT Support Ticket', (string) ItSupportTicketRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live record rows')->color('primary'),            Stat::make('Accounts · IT Support Ticket', (string) ItSupportTicketParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live party rows')->color('primary'),            Stat::make('Money · Harborhall', (string) ItSupportTicketCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Istanbul', (string) ItSupportTicketCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · IT Support Ticket', (string) ItSupportTicketSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Harborhall', (string) ItSupportTicketDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live diary rows')->color('primary'),
        ];
    }
}
