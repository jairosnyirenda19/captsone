<?php

namespace App\Filament\Resources\ServiceRenderedResource\Pages;

use Filament\Actions;
use Illuminate\Database\Eloquent\Model;
use Filament\Resources\Pages\CreateRecord;
use App\Filament\Resources\ServiceRenderedResource;
use App\Models\ServiceRendered;

class CreateServiceRendered extends CreateRecord
{
    protected static string $resource = ServiceRenderedResource::class;

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return $data;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function handleRecordCreation(array $data): Model
    {
        $record = new ServiceRendered($data);
        $record->save();
        // sync with service_rendered_services pivot table
        $record->services()->sync($data['services']);
        return $record;
    }
}
