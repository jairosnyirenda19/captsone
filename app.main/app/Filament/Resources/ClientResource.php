<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Client;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\ClientResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\ClientResource\RelationManagers;

class ClientResource extends Resource
{
    protected static ?string $model = Client::class;

    protected static ?string $navigationGroup = 'Clients Management';

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    public static function getGloballySearchableAttributes(): array
    {
        return ['name', 'national_id', 'email', 'contact', 'emergency_contact_name', 'emergency_contact', 'address','residential_area'];
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Group::make()
                ->schema([
                    Forms\Components\Section::make('Client Information')
                        ->schema([
                            TextInput::make('name')
                                ->label('Name')
                                ->placeholder('e.g: John Banda')
                                ->maxLength(255)
                                ->minLength(2)
                                ->required()
                                ->columnSpanFull(),

                            TextInput::make('national_id')
                                ->label('National Id')
                                ->placeholder('e.g: XXXXXXXX')
                                ->maxLength(8)
                                ->minLength(8)
                                ->unique(ignoreRecord: true)
                                ->nullable()
                                ->columnSpanFull(),

                            TextInput::make('email')
                                ->label('Email')
                                ->placeholder('e.g: john.banda@domain.xyz')
                                ->email()
                                ->unique(ignoreRecord: true)
                                ->nullable()
                                ->columnSpan([
                                    'sm' => 1
                                ]),

                            TextInput::make('contact')
                                ->label('Contact')
                                ->placeholder('e.g: +26599XXXXXXXX')
                                ->unique(ignoreRecord: true)
                                ->required()
                                ->columnSpan([
                                    'sm' => 1
                                ]),

                            Textarea::make('address')
                                ->label('Address')
                                ->placeholder('e.g: P.O. Box 321...')
                                ->nullable()
                                ->columnSpanFull(),

                            Textarea::make('residential_area')
                                ->label('Residential Area Details')
                                ->placeholder('e.g: Area 49...')
                                ->required()
                                ->columnSpanFull(),
                        ]
                    )
                    ->collapsible()
                    ->columns(2),

                    Forms\Components\Section::make('Emergency Contact Information')
                    ->schema([
                        TextInput::make('emergency_contact_name')
                            ->label('Emergency Contact Name')
                            ->placeholder('e.g: Mary Banda')
                            ->nullable()
                            ->columnSpanFull(),

                        TextInput::make('emergency_contact')
                            ->label('Emergency Contact')
                            ->placeholder('e.g: +26599XXXXXXXX')
                            ->nullable()
                            ->columnSpanFull(),
                    ]
                )
                ->collapsible()
                ->columns(2),
                ])->columnSpanFull()
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Client Name')->sortable()->searchable(),
                TextColumn::make('email')->label('Email')->sortable()->searchable(),
                TextColumn::make('contact')->label('Contact')->sortable()->searchable(),
                TextColumn::make('emergency_contact_name')->label('Emergency Contact Name')->sortable()->searchable(),
                TextColumn::make('emergency_contact')->label('Emergency Contact')->sortable()->searchable(),
                TextColumn::make('address')->label('Address')->searchable(),
                TextColumn::make('residential_area')->label('Residential Area')->searchable(),
                TextColumn::make('plotsOwned')
                    ->label('Category')
                    ->badge()
                    ->colors([
                        'success' => fn (int $state): bool => $state > 0,
                        'warning' => fn (int $state): bool => $state == 0,
                    ])->formatStateUsing(fn (int $state): string => __($state > 0 ? "Purchased Plot(s): {$state}" : 'Potential Client')),
            ])
            ->defaultSort('created_at', 'DESC')
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListClients::route('/'),
            'create' => Pages\CreateClient::route('/create'),
            'edit' => Pages\EditClient::route('/{record}/edit'),
        ];
    }
}
