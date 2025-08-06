<?php

namespace App\Filament\Resources\ClientPlotResource\Pages;

use App\Filament\Resources\ClientPlotResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListClientPlots extends ListRecords
{
    protected static string $resource = ClientPlotResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
