<?php

namespace App\Filament\Resources\PlotPurchaseResource\Pages;

use App\Filament\Resources\PlotPurchaseResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPlotPurchases extends ListRecords
{
    protected static string $resource = PlotPurchaseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
