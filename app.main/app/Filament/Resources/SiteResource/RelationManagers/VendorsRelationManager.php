<?php

namespace App\Filament\Resources\SiteResource\RelationManagers;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Resources\RelationManagers\RelationManager;

class VendorsRelationManager extends RelationManager
{
    protected static string $relationship = 'vendors';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Group::make()
                ->schema([
                    Forms\Components\Section::make('Vendor Information')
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

                    Forms\Components\Section::make('Amount Payable')
                    ->schema([
                        TextInput::make('amount')
                        ->label('Amount')
                        ->placeholder('e.g: 800000')
                        ->numeric()
                        ->min(0)
                        ->nullable()
                        ->columnSpanFull(),
                    ]
                )
                ->collapsible()
                ->columns(2),
                ])->columnSpanFull()
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                Tables\Columns\TextColumn::make('name'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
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
}
