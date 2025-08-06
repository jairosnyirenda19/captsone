<?php

namespace App\Filament\Resources\ClientPlotResource\Pages;

use Filament\Actions;
use Illuminate\Database\Eloquent\Model;
use Filament\Resources\Pages\EditRecord;
use App\Filament\Resources\ClientPlotResource;

class EditClientPlot extends EditRecord
{
    protected static string $resource = ClientPlotResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $plot = $record->plot;
        if($plot->id != $data['plot_id']) { 
            $plot->is_available = true;
            $plot->save();
        }

        $record->update($data);
        return $record;
    }
}
