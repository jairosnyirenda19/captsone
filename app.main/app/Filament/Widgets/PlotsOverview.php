<?php

namespace App\Filament\Widgets;

use App\Models\Plot;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PlotsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $humanReadable = new \NumberFormatter(
            'en_US', 
            \NumberFormatter::PADDING_POSITION
        );

        $plotsCount             = $humanReadable->format(Plot::all()->count());
        $plotsAvailableCount    = $humanReadable->format(Plot::where('is_available', true)->count());
        $plotsNotAvailableCount = $humanReadable->format(Plot::where('is_available', false)->count());

        return [
            Stat::make('Plots Registered', $plotsCount)
                ->description('Total plots registered'),

            Stat::make('Plots Available', $plotsAvailableCount)
                ->description('Total available plots registered')
                ->color('success'),

            Stat::make('Plots Not Available', $plotsNotAvailableCount)
                ->description('Total non-available plots registered')
                ->color('danger'),
        ];
    }
}
