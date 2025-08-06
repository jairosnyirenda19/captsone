<?php

namespace App\Filament\Admin\Resources\TraditionalAuthorityResource\Pages;

use App\Filament\Admin\Resources\TraditionalAuthorityResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageTraditionalAuthorities extends ManageRecords
{
    protected static string $resource = TraditionalAuthorityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
