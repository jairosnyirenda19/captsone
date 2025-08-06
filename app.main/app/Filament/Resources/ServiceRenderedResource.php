<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Service;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Support\RawJs;
use App\Models\ServiceRendered;
use Filament\Resources\Resource;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Illuminate\Database\Eloquent\Model;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\ToggleButtons;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\ServiceRenderedResource\Pages;
use App\Filament\Resources\ServiceRenderedResource\RelationManagers;

class ServiceRenderedResource extends Resource
{
    protected static ?string $model = ServiceRendered::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Services Rendered';

    protected static ?string $modelLabel = 'Services Rendered';

    protected static ?string $pluralModelLabel = 'Services Rendered';

    protected static ?string $navigationGroup = 'Purchases';

    protected static ?string $slug = 'services-rendered';

    public static function canEdit(Model $record): bool
    {
        return auth()->user()->{'isAdmin'}();
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()->{'isAdmin'}();
    }

    public static function form(Form $form): Form
    {
        $record = $form->getRecord();
        
        return $form
            ->schema([
                Forms\Components\Group::make()
                ->schema([
                    Forms\Components\Section::make('Service Information')
                        ->schema([
                            Select::make('client_id')
                                ->label('Client')
                                ->helperText('Clients are searchable by name, national id, email or contact')
                                ->placeholder('Select Client...')
                                ->relationship(name: 'client', titleAttribute: 'name')
                                ->searchable(['name', 'national_id', 'email', 'contact'])
                                ->required()
                                ->preload()
                                ->disabled($record !== null)
                                ->columnSpanFull(),

                                Select::make('services')
                                    ->label('Services')
                                    ->placeholder('Select Services...')
                                    ->searchable()
                                    ->disabled($record !== null)
                                    //->options(Service::all()->pluck('name', 'id'))
                                    ->relationship(name: 'services', titleAttribute: 'name')
                                    ->multiple()
                                    ->preload()
                                    ->required(),

                                DatePicker::make('date')
                                    ->label('Date')
                                    ->required(),

                                Textarea::make('description')
                                    ->label('Description')
                                    ->placeholder('Enter a description...')
                                    ->disabled($record !== null),
                                    
                                ToggleButtons::make('is_fully_paid')
                                    ->label('Has client made a full payment?')
                                    ->required()
                                    ->options([
                                        true  => 'Full Payment',
                                        false => 'Pending Full Payment',
                                    ])
                                    ->colors([
                                        false => 'warning',
                                        true  => 'success',
                                    ])
                                    ->icons([
                                        false => 'heroicon-o-clock',
                                        true => 'heroicon-o-check-circle',
                                    ])
                                    ->inline()

                        ]
                    )
                    ->collapsible(),                    
                ])->columnSpan(['lg' => 2]),

                Forms\Components\Group::make()
                ->schema([
                    Forms\Components\Section::make('Service Payment Information')
                    ->schema([
                        TextInput::make('total_amount')
                            ->label('Total Amount')
                            ->placeholder('e.g: 100,000')
                            ->numeric()
                            ->mask(RawJs::make('$money($input)'))
                            ->stripCharacters(',')
                            ->step(.01)
                            ->rules('min:0|decimal:0,2')
                            ->required()
                            ->disabled($record !== null)
                            ->columnSpanFull(),

                        TextInput::make('discount_amount')
                            ->label('Discount Amount')
                            ->placeholder('e.g: 10,000')
                            ->helperText('Applying the discount will generate a new total payable amount.')
                            ->numeric()
                            ->mask(RawJs::make('$money($input)'))
                            ->stripCharacters(',')
                            ->step(.01)
                            ->rules('min:0|decimal:0,2')
                            ->default('0.00')
                            ->disabled($record !== null)
                            ->columnSpanFull(),
                    ]),
                ])
                ->columnSpan(['lg' => 1]),    
            ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('client.name')
                    ->label('Client')
                    ->searchable(['name', 'national_id', 'email', 'contact'])
                    ->sortable(),
                Tables\Columns\TextColumn::make('services.name')
                    ->label('Services')
                    ->searchable(['name']),
                Tables\Columns\TextColumn::make('is_fully_paid')->badge()->label('Payment Status')->sortable()
                    ->colors([
                        'warning'  => fn (bool $state): bool => $state === false,
                        'success' => fn (bool $state): bool => $state === true,
                    ])->formatStateUsing(fn (bool $state): string => __(!$state ? 'PENDING FULL PAYMENT' : 'FULLY PAID')),

                Tables\Columns\TextColumn::make('description')
                    ->label('Description')
                    ->searchable()
                    ->placeholder('-')
                    ->limit(50)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                
                        if (strlen($state) <= $column->getCharacterLimit()) {
                            return null;
                        }
                
                        // Only render the tooltip if the column content exceeds the length limit.
                        return $state;
                    }),
                Tables\Columns\TextColumn::make('discount_amount')
                    ->label('Discount Amount')
                    ->money(currency: 'MWK')
                    ->sortable(),
                Tables\Columns\TextColumn::make('discount_percentage')
                    ->label('Discount Percentage')
                    ->formatStateUsing(fn (string $state): string => $state . '%')
                    ->placeholder('0%')
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_amount')
                    ->label('Total Amount')
                    ->money(currency: 'MWK')
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_amount_payable')
                    ->label('Total Amount Payable')
                    ->money(currency: 'MWK')
                    ->sortable(),
                Tables\Columns\TextColumn::make('date')
                    ->label('Date')
                    ->sortable(),
            ])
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
            RelationManagers\PaymentsRelationManager::class
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListServiceRendereds::route('/'),
            'create' => Pages\CreateServiceRendered::route('/create'),
            'edit' => Pages\EditServiceRendered::route('/{record}/edit'),
        ];
    }
}
