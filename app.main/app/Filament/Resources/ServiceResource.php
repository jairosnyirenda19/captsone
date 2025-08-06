<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\Service;
use Filament\Resources\Resource;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\ServiceResource\Pages;
use App\Filament\Resources\ServiceResource\RelationManagers;

class ServiceResource extends Resource
{
    protected static ?string $model = Service::class;

    protected static ?string $recordTitleAttribute = "name";

    protected static ?string $navigationIcon = 'heroicon-o-cube';

    protected static ?string $navigationGroup = 'Miscellaneous';

    protected static ?string $modelLabel = "Service";

    protected static ?string $navigationLabel = "Services";

    protected static ?string $pluralModelLabel = "Services";

    //protected static ?string $recordTitleAttribute = null;

    protected static ?string $slug = 'services';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Service Details')
                ->schema([
                    TextInput::make('name')
                        ->label('Name')
                        ->placeholder('e.g: Land Survey')
                        ->required(),

                    Textarea::make('description')
                        ->label('Description')
                        ->placeholder('e.g: Land Survey Service...'),
                ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Name')->searchable(),
                Tables\Columns\TextColumn::make('description')->label('Description')->searchable()
                ->limit(50)
                ->placeholder('-')
                ->tooltip(function (TextColumn $column): ?string {
                    $state = $column->getState();
                    if (strlen($state) <= $column->getCharacterLimit()) {
                        return null;
                    }
                    // Only render the tooltip if the column content exceeds the length limit.
                    return $state;
                }),
                Tables\Columns\TextColumn::make('created_at')->label('Created At')->dateTime('d-m-Y H:i:s'),
                Tables\Columns\TextColumn::make('updated_at')->label('Updated At')->dateTime('d-m-Y H:i:S'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListServices::route('/'),
            'create' => Pages\CreateService::route('/create'),
            'edit' => Pages\EditService::route('/{record}/edit'),
        ];
    }
}
