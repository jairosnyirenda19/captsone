<?php

namespace App\Filament\Admin\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\District;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use App\Models\TraditionalAuthority;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Admin\Resources\TraditionalAuthorityResource\Pages;
use App\Filament\Admin\Resources\TraditionalAuthorityResource\RelationManagers;

class TraditionalAuthorityResource extends Resource
{
    protected static ?string $model = TraditionalAuthority::class;

    protected static ?string $navigationGroup = 'Database Definition';

    protected static ?string $navigationIcon = 'heroicon-o-at-symbol';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                    ->label('Traditional Authority Name')
                    ->placeholder('e.g: Kapeni')
                    ->maxLength(255)
                    ->minLength(2)
                    ->required()
                    ->columnSpanFull(),

                Select::make('district_id')
                    ->label('District')
                    ->placeholder('Select District...')
                    ->searchable()
                    ->required()
                    ->options(District::all()->pluck('name', 'id'))
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Traditional Authority')->sortable()->searchable(),
                TextColumn::make('district.name')->label('District')->sortable()->searchable(),
                TextColumn::make('created_at')->sortable()->searchable()->dateTime('d-M-Y'),
                TextColumn::make('updated_at')->sortable()->searchable()->dateTime('d-M-Y'),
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

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageTraditionalAuthorities::route('/'),
        ];
    }
}
