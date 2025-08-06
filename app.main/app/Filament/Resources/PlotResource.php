<?php

namespace App\Filament\Resources;

use Filament\Forms;
use App\Models\Plot;
use App\Models\Site;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Filters\TernaryFilter;
use App\Filament\Resources\PlotResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\PlotResource\RelationManagers;

class PlotResource extends Resource
{
    protected static ?string $model = Plot::class;

    protected static ?string $recordTitleAttribute = 'code';

    protected static ?string $navigationGroup = 'Properties Management';

    protected static ?string $navigationIcon = 'heroicon-o-map-pin';

    public static function form(Form $form): Form
    {
        $record = $form->getRecord();
        return $form
            ->schema([
                Forms\Components\Group::make()
                    ->schema([
                        Forms\Components\Section::make('Plot Information')
                            ->schema([
                                TextInput::make('code')
                                    ->label('Code')
                                    ->placeholder('e.g: S001/21/PL01')
                                    ->maxLength(255)
                                    ->minLength(2)
                                    ->unique(ignoreRecord: true)
                                    ->required()
                                    ->columnSpanFull(),

                                Select::make('site_id')
                                    ->label('Site')
                                    ->placeholder('e.g: Select Site...')
                                    ->searchable()
                                    ->options(Site::all()->pluck('name', 'id'))
                                    ->required()
                                    ->columnSpanFull(),

                                TextInput::make('dimension')
                                    ->label('Dimension')
                                    ->placeholder('e.g: 15 x 30')
                                    ->maxLength(255)
                                    ->minLength(2)
                                    ->columnSpanFull(),

                                TextInput::make('asking_price')
                                    ->label('Asking Price')
                                    ->placeholder('e.g: 1500000')
                                    ->helperText('The amount (value) of the plot')
                                    ->numeric()
                                    ->required()
                                    ->columnSpanFull(),
                            ])
                            ->collapsible(),

                        Forms\Components\Section::make('Geographic Information')
                            ->schema([
                                TextInput::make('latitude')
                                    ->label('Latitude')
                                    ->placeholder('e.g: -13.345678')
                                    ->numeric()
                                    ->columnSpan([
                                        'sm' => 1,
                                    ]),

                                TextInput::make('longitude')
                                    ->label('Longitude')
                                    ->placeholder('e.g: 35.345678')
                                    ->requiredWith('latitude')
                                    ->numeric()
                                    ->columnSpan([
                                        'sm' => 1,
                                    ]), 

                                RichEditor::make('geometry')
                                    ->label('Geometry (GeoJSON)')
                                    ->validationAttribute('geometry (GeoJSON)')
                                    ->helperText('Geometry (GeoJSON) of the site if available')
                                    ->toolbarButtons([
                                        'redo',
                                        'undo',
                                    ])
                                    ->columnSpanFull()
                            ])
                            ->collapsible()
                    ])
                    ->columnSpan([
                        'sm' => 2,
                    ]),


                    Forms\Components\Group::make()
                    ->schema([
                        Forms\Components\Section::make('Availability')
                            ->schema([
                                Toggle::make('is_available')
                                    ->required()
                                    ->helperText('Is the plot available for purchase?')
                                    ->default(true)
                                    ->onColor('success')
                                    ->offColor('danger')
                                    ->disabled(function() use($record): bool {
                                        if($record === null) return true;
                                        if($record->clientPlot !== null) return true;
                                        if($record->clientPlot === null) return false;
                                        return true;
                                    })
                            ])
                    ])
                    ->columnSpan([
                        'sm' => 1,
                    ]),
            ])
            ->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')->label('Code')->sortable()->searchable(),
                TextColumn::make('asking_price')->label('Asking Price (MWK)')
                ->formatStateUsing(fn (float $state) : string => number_format($state, 2))
                ->sortable()
                ->searchable(),
                TextColumn::make('dimension')->label('Dimension')->sortable()->searchable(),
                TextColumn::make('site.name')->label('Site')->sortable()->searchable(),
                TextColumn::make('site.district.name')->label('District')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('site.traditionalAuthority.name')->label('Traditional Authority')->sortable()->searchable(),
                TextColumn::make('coordinates')->label('Google Maps')
                ->url(function (Plot $record) { 
                    if($record->coordinates) {
                        $googleMapLink = "https://maps.google.com/?q={$record->coordinates}";
                        return $googleMapLink;
                    }
                    return "";   
                }, true)
                ->formatStateUsing(function($state) {
                    if($state) {
                        return "Open Google Map";
                    }
                    return "";
                }), 
                TextColumn::make('is_available')->badge()->label('Availability')->sortable()
                ->colors([
                    'danger'  => fn (bool $state): bool => $state === false,
                    'success' => fn (bool $state): bool => $state === true,
                ])->formatStateUsing(fn (bool $state): string => __(!$state ? 'SOLD' : 'AVAILABLE')),
                TextColumn::make('created_at')->sortable()->searchable()->dateTime('d-M-Y'),
                TextColumn::make('updated_at')->sortable()->searchable()->dateTime('d-M-Y'),
            ])
            ->defaultSort('created_at', 'DESC')
            ->filters([
                TernaryFilter::make('is_available')->label('Is Available'),
                SelectFilter::make('site')
                ->relationship('site', 'name')
                ->searchable()
                ->preload()
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPlots::route('/'),
            'create' => Pages\CreatePlot::route('/create'),
            'edit' => Pages\EditPlot::route('/{record}/edit'),
        ];
    }
}
