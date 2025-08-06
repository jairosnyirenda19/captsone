<?php

namespace App\Filament\Resources\PlotPaymentResource\Pages;

use App\Filament\Resources\PlotPaymentResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPlotPayment extends EditRecord
{
    protected static string $resource = PlotPaymentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
