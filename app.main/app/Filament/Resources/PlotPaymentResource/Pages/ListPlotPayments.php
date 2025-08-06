<?php

namespace App\Filament\Resources\PlotPaymentResource\Pages;

use App\Filament\Resources\PlotPaymentResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPlotPayments extends ListRecords
{
    protected static string $resource = PlotPaymentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
