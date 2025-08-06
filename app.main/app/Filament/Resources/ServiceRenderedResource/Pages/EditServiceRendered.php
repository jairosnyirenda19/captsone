<?php

namespace App\Filament\Resources\ServiceRenderedResource\Pages;

use Filament\Actions;
use Illuminate\Database\Eloquent\Model;
use Filament\Resources\Pages\EditRecord;
use App\Filament\Resources\ServiceRenderedResource;

class EditServiceRendered extends EditRecord
{
    protected static string $resource = ServiceRenderedResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $record->update($data);
        $record->services()->sync($data['services']);
        return $record;
    }
}
