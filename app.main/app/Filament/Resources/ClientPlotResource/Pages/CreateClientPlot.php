<?php

namespace App\Filament\Resources\ClientPlotResource\Pages;

use Filament\Actions;
use Illuminate\Database\Eloquent\Model;
use Filament\Resources\Pages\CreateRecord;
use App\Filament\Resources\ClientPlotResource;

class CreateClientPlot extends CreateRecord
{
    protected static string $resource = ClientPlotResource::class;


    protected function handleRecordCreation(array $data): Model
    {
        $plot = \App\Models\Plot::find($data['plot_id']);
        $plot->is_available = false;
        $plot->save();
        
        return static::getModel()::create($data);
    }
}
