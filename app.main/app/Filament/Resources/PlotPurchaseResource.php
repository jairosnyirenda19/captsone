<?php

namespace App\Filament\Resources;

use Carbon\Carbon;
use Filament\Forms;
use App\Models\Plot;
use Filament\Tables;
use Filament\Forms\Get;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\PlotPurchase;
use App\Enums\DocumentationType;
use Filament\Resources\Resource;
use Rmunate\Utilities\SpellNumber;
use Filament\Forms\Components\Select;
use App\Services\DocumentationService;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Model;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Actions\DeleteAction;
use Filament\Forms\Components\ToggleButtons;
use App\Actions\Plots\SynchronizePlotStatusAction;
use App\Filament\Resources\PlotPurchaseResource\Pages;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use App\Filament\Resources\PlotPurchaseResource\RelationManagers;

class PlotPurchaseResource extends Resource
{
    protected static ?string $model = PlotPurchase::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Purchases';

    protected static ?int $navigationSort = -2;

    public static function getGloballySearchableAttributes(): array
    {
        return ['client.name', 'client.national_id'];
    }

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
        
        $clientPlots = $record?->clientPlots ?? NULL;

        $plots = Plot::available()
            ->get()
            ->pluck('code', 'id')
            ->toArray();

        if($clientPlots) { 
            foreach($clientPlots as $clientPlot)
            {
                $assignedPlot = Plot::assigned($clientPlot->id)
                    ->get()
                    ->first();
                $plots[$assignedPlot->id] = $assignedPlot->code;
            }
        }

        return $form
            ->schema([
                Forms\Components\Group::make()
                ->schema([
                    Forms\Components\Section::make('Purchase Information')
                        ->schema([
                            Select::make('client_id')
                                ->label('Client')
                                ->helperText('Clients are searchable by name, national id, email or contact')
                                ->placeholder('Select Client...')
                                ->relationship(name: 'client', titleAttribute: 'name')
                                ->searchable(['name', 'national_id', 'email', 'contact'])
                                ->required()
                                ->disabled($record !== null)
                                ->columnSpanFull(),

                                Select::make('plot_id')
                                    ->label('Plot(s)')
                                    ->placeholder('Select Plot(s)...')
                                    ->searchable()
                                    ->disabled($record !== null)
                                    ->options(function () use($plots) {
                                        return $plots;
                                    })
                                    ->multiple()
                                    ->required(),

                                DatePicker::make('date')
                                    ->label('Purchase Date')
                                    ->required(),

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

                    Forms\Components\Section::make('Documentations')
                        ->schema([
                            FileUpload::make('offer_letter')
                                ->label('Offer Letter')
                                ->helperText("Upload a filled in offer letter. File should not exceed 12MB.")
                                ->disk(env('FILAMENT_FILESYSTEM_DISK'))
                                ->directory(env('DIR_OFFER_LETTER'))
                                ->visibility('private')
                                ->getUploadedFileNameForStorageUsing(
                                    fn (TemporaryUploadedFile $file): string => (string) str(randHash(12))
                                        ->prepend('offer-letter-')
                                        ->append('.' . $file->guessExtension())
                                )
                                ->columnSpan('full'),

                            FileUpload::make('land_sale_agreement')
                                ->label('Land Sale Agreement')
                                ->helperText("Upload a filled in land sale agreement. File should not exceed 12MB.")
                                ->disk(env('FILAMENT_FILESYSTEM_DISK'))
                                ->directory(env('DIR_LAND_SALE_AGREEMENT'))
                                ->visibility('private')
                                ->getUploadedFileNameForStorageUsing(
                                    fn (TemporaryUploadedFile $file): string => (string) str(randHash(12))
                                        ->prepend('land-sale-agreement-')
                                        ->append('.' . $file->guessExtension())
                                )
                                ->columnSpan('full'),

                            FileUpload::make('land_ownership')
                                ->label('Land Ownership Confirmation')
                                ->helperText("Upload a filled in land ownership confirmation. File should not exceed 12MB.")
                                ->disk(env('FILAMENT_FILESYSTEM_DISK'))
                                ->directory(env('DIR_LAND_OWNERSHIP'))
                                ->visibility('private')
                                ->getUploadedFileNameForStorageUsing(
                                    fn (TemporaryUploadedFile $file): string => (string) str(randHash(12))
                                        ->prepend('land-ownership-confirmation-')
                                        ->append('.' . $file->guessExtension())
                                )
                                ->columnSpan('full')
                        ])->collapsible()
                    
                ])->columnSpan(['lg' => 2]),

                Forms\Components\Group::make()
                ->schema([
                    Forms\Components\Section::make('Discount Application')
                    ->schema([
                        TextInput::make('discount_amount')
                            ->label('Discount Amount')
                            ->placeholder('e.g: 100000')
                            ->helperText('Applying the discount will generate a new total payable amount.')
                            ->numeric()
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
                TextColumn::make('client.name')->label('Client Name')->sortable()->searchable(),
                TextColumn::make('client.national_id')->label('Client National Id')->sortable()->searchable(),
                TextColumn::make('plots')->label('Plots'),
                TextColumn::make('is_fully_paid')->badge()->label('Payment Status')->sortable()
                ->colors([
                    'warning'  => fn (bool $state): bool => $state === false,
                    'success' => fn (bool $state): bool => $state === true,
                ])->formatStateUsing(fn (bool $state): string => __(!$state ? 'PENDING FULL PAYMENT' : 'FULLY PAID')),

                Tables\Columns\TextColumn::make('offer_letter')->label('Offer Letter')->url(function (PlotPurchase $record) {
                    if($record->offer_letter === null) return null;
                    $rawFilename            = explode("/", $record->offer_letter);
                    $filename               = $rawFilename[2];
                    $fileDownloadLinkHashed = generateDownloadHash($record->offer_letter, $filename, env('FILAMENT_FILESYSTEM_DISK'));                  
                    return route('download', ['file' => $fileDownloadLinkHashed]);;
                }, true)
                ->formatStateUsing(function($state){
                    return "Download Offer Letter";
                }), 

                Tables\Columns\TextColumn::make('land_sale_agreement')->label('Land Sale Agreement')->url(function (PlotPurchase $record) {
                    if($record->land_sale_agreement === null) return null;
                    $rawFilename            = explode("/", $record->land_sale_agreement);
                    $filename               = $rawFilename[2];
                    $fileDownloadLinkHashed = generateDownloadHash($record->land_sale_agreement, $filename, env('FILAMENT_FILESYSTEM_DISK'));                 
                    return route('download', ['file' => $fileDownloadLinkHashed]);
                }, true)
                ->formatStateUsing(function($state){
                    return "Download Land Sale Agreement";
                }), 

                Tables\Columns\TextColumn::make('land_ownership')->label('Land Ownership Confirmation')->url(function (PlotPurchase $record) {
                    if($record->land_ownership === null) return null;
                    $rawFilename            = explode("/", $record->land_ownership);
                    $filename               = $rawFilename[2];
                    $fileDownloadLinkHashed = generateDownloadHash($record->land_ownership, $filename, env('FILAMENT_FILESYSTEM_DISK'));                   
                    return route('download', ['file' => $fileDownloadLinkHashed]);;
                }, true)
                ->formatStateUsing(function($state){
                    return "Download Land Ownership Confirmation";
                }), 

                TextColumn::make('date')->label('Purchased At')->sortable()->searchable()->dateTime('d-M-Y'),
                TextColumn::make('created_at')->label('Created At')->sortable()->searchable()->dateTime('d-M-Y'),
            ])
            ->defaultSort('created_at', 'DESC')
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('documentation')
                    ->label("Generate Documentation")
                    ->color("info")
                    ->icon("heroicon-o-document-text")
                    ->requiresConfirmation()
                    ->form([                        
                        Select::make('documentationType')
                            ->label('Documentation Type')
                            ->placeholder("Select Documentation Type...")
                            ->options([ ...DocumentationType::toAssociativeArray(key: 'name') ])
                            ->live()
                            ->required(),

                        DatePicker::make('offerLetterDate')
                            ->label('Offer Letter Date')
                            ->default(now())
                            ->visible(fn (Get $get):  bool => $get('documentationType') === DocumentationType::OFFER_LETTER->value)
                            ->required(fn (Get $get): bool => $get('documentationType') === DocumentationType::OFFER_LETTER->value),

                        DatePicker::make('offerLetterValidity')
                            ->label('Validity')
                            ->default(now()->addMonth())
                            ->visible(fn (Get $get):  bool => $get('documentationType') === DocumentationType::OFFER_LETTER->value)
                            ->required(fn (Get $get): bool => $get('documentationType') === DocumentationType::OFFER_LETTER->value),
                    
                    
                        DatePicker::make('landOwnershipDate')
                            ->label('Land Ownership Confirmation Date')
                            ->default(now())
                            ->visible(fn (Get $get):  bool => ($get('documentationType') === DocumentationType::LAND_OWNERSHIP->value || $get('documentationType') === DocumentationType::LAND_OWNERSHIP_NO_GVH->value))
                            ->required(fn (Get $get): bool => ($get('documentationType') === DocumentationType::LAND_OWNERSHIP->value || $get('documentationType') === DocumentationType::LAND_OWNERSHIP_NO_GVH->value)),
                    ])
                    ->action(function (array $data, PlotPurchase $record) {

                        if($data['documentationType'] === DocumentationType::LAND_SALE_AGREEMENT->value) {
                            \Filament\Notifications\Notification::make('underDevelopment')
                                ->title('Under Development')
                                ->body("Land Sale Agreement documentation is still under development, please try again later.")
                                ->warning()
                                ->send();
                            return;
                        }

                        $documentData = [];

                        // Offer letter
                        if($data['documentationType'] === DocumentationType::OFFER_LETTER->value) {
                            $clientPlots = $record->clientPlots;
                            $plots       = [];
                            $districts   = [];
                            foreach ($clientPlots as $clientPlot) {
                                $plots[]      = $clientPlot?->plot?->code ?? "N/A";
                                $districts[]  = $clientPlot?->plot?->district;
                            }

                            $amountLetters = numberToWord($record->total_amount_payable);
                            $amountFormatted = env('CURRENCY_SYMBOL') . " " .number_format($record->total_amount_payable, 2);
                            $documentData = [
                                'plots'     => implodeArrayToSentence($plots),
                                'districts' => implodeArrayToSentence($districts),
                                'recipient' => $record->client?->name ?? "N/A",
                                'recipient_address' => $record->client?->address ?? "N/A",
                                'date'      => Carbon::parse($data['offerLetterDate'])->format('jS F, Y'),
                                'validity'  => Carbon::parse($data['offerLetterValidity'])->format('jS F, Y'),
                                'amount'    => "{$amountFormatted} ({$amountLetters} Kwacha Only)"
                            ];
                        }

                        // Land Ownership
                        if($data['documentationType'] === DocumentationType::LAND_OWNERSHIP->value || $data['documentationType'] === DocumentationType::LAND_OWNERSHIP_NO_GVH->value) {
                            $clientPlots = $record->clientPlots;
                            $plots       = [];
                            $sites       = [];

                            foreach ($clientPlots as $clientPlot) {
                                $plots[] = $clientPlot?->plot?->code ?? "N/A";
                                $sites[] = $clientPlot?->plot?->site?->name ?? "N/A";
                            }

                            $documentData = [
                                'plots'     => implodeArrayToSentence($plots),
                                'sites'     => implodeArrayToSentence($sites),
                                'recipient' => $record->client?->name ?? "N/A",
                                'recipient_address' => $record->client?->address ?? "N/A",
                                'date'      => Carbon::parse($data['landOwnershipDate'])->format('jS F, Y'),
                            ];
                        }
                        // Land Sale Agreement


                        $response = DocumentationService::generateDocument($data['documentationType'], $documentData);
                        
                        if(!$response['status']) {
                            \Filament\Notifications\Notification::make('documentGenerationError')
                                ->danger()
                                ->title('Error')
                                ->body($response['message'] ?? "Document generation service failed. Please try again later.")
                                ->send();
                            return;
                        }

                        $downloadURL = env('DOCUMENT_GENERATOR_API_HOST') . "/download?sso={$response['data']['token']}&filename={$response['data']['filename']}";

                        \Filament\Notifications\Notification::make('documentGenerationSuccess')
                            ->success()
                            ->title('Generated Successfully')
                            ->body('Document generated successfully. This is a one time download link that expires after being used.')
                            ->persistent()
                            ->actions([
                                \Filament\Notifications\Actions\Action::make('downloadDocument')
                                    ->button()
                                    ->label('Download Document')
                                    ->color('success')
                                    ->url($downloadURL, shouldOpenInNewTab: true),
                            ])
                            ->send();
                    }),
                
                    Tables\Actions\DeleteAction::make()
                    ->before(function (PlotPurchase $record, DeleteAction $action) {
                        if ($record->payments) {
                            \Filament\Notifications\Notification::make()
                                ->danger()
                                ->title('You cannot delete this record')
                                ->body('Before deleting this record, please make sure that all payments associated have been deleted to synchronize all payment records.')
                                ->persistent()
                                ->actions([
                                    \Filament\Notifications\Actions\Action::make('deletePayments')
                                        ->button()
                                        ->label('Delete Associated Payments')
                                        ->color('danger')
                                        ->url(route('filament.app.resources.plot-purchases.edit', ['record' => $record->id]), shouldOpenInNewTab: true),
                                ])
                                ->send();
                        
                            return $action->halt();
                        }

                        $clientPlots = $record->clientPlots;
                        foreach($clientPlots as $clientPlot) {
                            $plot = Plot::find($clientPlot->plot_id);
                            SynchronizePlotStatusAction::exectute(plot: $plot, isAvailable: true);
                        }
                    }),
                
            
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
            RelationManagers\PaymentsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPlotPurchases::route('/'),
            'create' => Pages\CreatePlotPurchase::route('/create'),
            'edit' => Pages\EditPlotPurchase::route('/{record}/edit'),
        ];
    }
}
