<?php

namespace App\Filament\Resources;

use Filament\Forms;
use App\Models\Plot;
use Filament\Tables;
use App\Models\Client;
use Filament\Forms\Form;
use App\Models\ClientPlot;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\ToggleButtons;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\ClientPlotResource\Pages;
use App\Filament\Resources\ClientPlotResource\RelationManagers;

class ClientPlotResource extends Resource
{
    protected static ?string $model = ClientPlot::class;

    protected static ?string $navigationGroup = 'Clients Management';

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?int $navigationSort = 0;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';

    public static function getGloballySearchableAttributes(): array
    {
        return ['client.name', 'plot.code'];
    }

    public static function canCreate() : bool 
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function form(Form $form): Form
    {
        $record = $form->getRecord();
        $plot   = $record === null ? null : $record->plot;
        $plots  = Plot::where('is_available', true)->get()->pluck('code', 'id')->toArray();

        if($plot) {
            $plots[$plot->id] = $plot->code;
        }

        return $form
            ->schema([
                Forms\Components\Group::make()
                ->schema([
                    Forms\Components\Section::make('Purchase Information')
                        ->schema([
                            Select::make('client_id')
                                ->label('Client')
                                ->placeholder('Select Client...')
                                ->searchable()
                                ->options(Client::all()->pluck('name', 'id'))
                                ->required()
                                ->columnSpanFull(),

                            Select::make('plot_id')
                                ->label('Plot')
                                ->placeholder('Select Plot...')
                                ->searchable()
                                ->options($plots)
                                ->required()
                                ->columnSpanFull(),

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
                    ->collapsible()
                ])->columnSpanFull()
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('client.name')->label('Client Name')->sortable()->searchable(),
                TextColumn::make('client.national_id')->label('Client National Id')->sortable()->searchable(),
                TextColumn::make('plot.code')->label('Plot')->sortable()->searchable(),
                TextColumn::make('plotPurchase.is_fully_paid')->badge()->label('Payment Status')->sortable()
                ->colors([
                    'warning'  => fn (bool $state): bool => $state === false,
                    'success' => fn (bool $state): bool => $state === true,
                ])->formatStateUsing(fn (bool $state): string => __(!$state ? 'PENDING FULL PAYMENT' : 'FULLY PAID')),
                TextColumn::make('created_at')->label('Purchased At')->sortable()->searchable()->dateTime('d-M-Y'),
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
                    //Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [

        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListClientPlots::route('/'),
            'create' => Pages\CreateClientPlot::route('/create'),
            'edit' => Pages\EditClientPlot::route('/{record}/edit'),
        ];
    }
}
