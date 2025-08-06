<?php

namespace App\Filament\Resources;

use Filament\Forms;
use App\Models\Site;
use Filament\Tables;
use Filament\Forms\Get;
use App\Models\District;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Illuminate\Support\Collection;
use App\Models\TraditionalAuthority;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\SiteResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\SiteResource\RelationManagers;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class SiteResource extends Resource
{
    protected static ?string $model = Site::class;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $navigationGroup = 'Properties Management';

    protected static ?int $navigationSort = -3;

    protected static ?string $navigationIcon = 'heroicon-o-map';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Group::make()
                ->schema([
                    Forms\Components\Section::make('Site Information')
                        ->schema([
                            TextInput::make('name')
                                ->label('Site Name')
                                ->validationAttribute('site name')
                                ->placeholder('e.g: Site 1')
                                ->maxLength(255)
                                ->minLength(2)
                                ->required()
                                ->columnSpan('3'),

                            TextInput::make('code')
                                ->label('Code')
                                ->placeholder('e.g: S001/21')
                                ->maxLength(255)
                                ->minLength(2)
                                ->unique(ignoreRecord: true)
                                ->required()
                                ->columnSpan('1'),

                            Select::make('district_id')
                                ->label('District')
                                ->placeholder('Select District...')
                                ->searchable()
                                ->options(District::all()->pluck('name', 'id'))
                                ->required()
                                ->columnSpan([
                                    'sm' => '2',
                                ]),

                                Select::make('traditional_authority_id')
                                ->label('Traditional Authority')
                                ->validationAttribute('traditional authority')
                                ->placeholder('Select Traditional Authority...')
                                ->searchable()
                                ->options(fn (Get $get): Collection => TraditionalAuthority::query()
                                ->where('district_id', $get('district_id'))
                                ->pluck('name', 'id'))
                                ->required()
                                ->columnSpan([
                                    'sm' => '2',
                                ]),
                            
                            Textarea::make('description')
                                ->label('Description')
                                ->placeholder('e.g: This site...')
                                ->minLength(2)
                                ->columnSpan('full'), 
                        ]
                    )
                    ->collapsible()
                    ->columns(4),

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

                        FileUpload::make('gis_file')
                            ->label('Geomtry File (KML, GPX, GeoJSON)')
                            ->disk(env('FILAMENT_FILESYSTEM_DISK'))
                            ->directory(env('DIR_GIS'))
                            ->visibility('private')
                            ->getUploadedFileNameForStorageUsing(
                                fn (TemporaryUploadedFile $file): string => (string) str(randHash(12))
                                    ->prepend('gis-site-')
                                    ->append('.' . $file->guessExtension())
                            )
                            ->columnSpan('full')

                    ])
                    ->columns(2)
                    ->collapsible(),
                ])->columnSpanFull()
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Site')->sortable()->searchable(),
                TextColumn::make('code')->label('Code')->sortable()->searchable(),
                TextColumn::make('district.name')->label('District')->sortable()->searchable(),
                TextColumn::make('traditionalAuthority.name')->label('Traditional Authority')->sortable()->searchable(),
                TextColumn::make('description')->label('Description')
                    ->limit(50)
                    ->tooltip(function (TextColumn $column): ?string {
                        $state = $column->getState();
                        if (strlen($state) <= $column->getCharacterLimit()) {
                            return null;
                        }
                        return $state;
                    })
                    ->searchable(),
                TextColumn::make('coordinates')->label('Google Maps')
                ->url(function (Site $record) { 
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
                TextColumn::make('created_at')->sortable()->searchable()->dateTime('d-M-Y'),
                TextColumn::make('updated_at')->sortable()->searchable()->dateTime('d-M-Y'),
            ])
            ->defaultSort('created_at', 'DESC')
            ->filters([
                //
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
            RelationManagers\VendorsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSites::route('/'),
            'create' => Pages\CreateSite::route('/create'),
            'edit' => Pages\EditSite::route('/{record}/edit'),
        ];
    }
}
