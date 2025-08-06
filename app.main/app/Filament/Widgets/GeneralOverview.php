<?php

namespace App\Filament\Widgets;

use App\Models\Client;
use App\Models\Payment;
use App\Models\Plot;
use App\Models\Site;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class GeneralOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $humanReadable = new \NumberFormatter(
            'en_US', 
            \NumberFormatter::PADDING_POSITION
        );

        $sitesCount     = $humanReadable->format(Site::all()->count());
        $clientsCount   = $humanReadable->format(Client::all()->count());
        // $totalPayments  = $humanReadable->format(PlotPayment::sum('amount'));

        // $totalPayments  = (new \NumberFormatter(
        //     'en_MW', 
        //     \NumberFormatter::MONETARY_SEPARATOR_SYMBOL
        // ))->format(PlotPayment::sum('amount'));
        


        return [
            Stat::make('Acquired Sites', $sitesCount)
                ->description('Total sites acquired'),

            Stat::make('Clients', $clientsCount)
                ->description('Total registered clients'),

            // Stat::make('RECEIVED PAYMENTS', $totalPayments)
            //     ->description('Total received payments from plot purchases.')
            //     ->color('success'),
        ];
    }
}
