<?php

namespace App\Filament\Resources\ServiceRenderedResource\Pages;

use App\Filament\Resources\ServiceRenderedResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListServiceRendereds extends ListRecords
{
    protected static string $resource = ServiceRenderedResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
