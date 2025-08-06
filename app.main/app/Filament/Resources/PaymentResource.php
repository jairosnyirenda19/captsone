<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Payment;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Support\RawJs;
use Filament\Resources\Resource;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Model;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\PaymentResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\PaymentResource\RelationManagers;

class PaymentResource extends Resource
{
    protected static ?string $model = Payment::class;

    protected static ?string $navigationIcon = 'heroicon-o-currency-dollar';

    protected static ?string $navigationGroup = 'Accounting';

    protected static ?string $navigationLabel = 'General Payments';

    protected static ?string $recordTitleAttribute = 'reference_no';

    public static function getGloballySearchableAttributes(): array
    {
        return ['reference_no'];
    }

    public static function canCreate(): bool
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
        return $form
            ->schema([
                Group::make()
                ->schema([
                    Section::make('Payment Details')
                    ->schema([
                        Select::make('client_id')
                            ->label('Client')
                            ->relationship('client', 'name')
                            ->placeholder('Select Client...')
                            ->searchable(['name', 'email', 'contact', 'national_id'])
                            ->preload()
                            ->required(),

                        Select::make('payment_type_id')
                            ->label('Service Rendered')
                            ->placeholder('Select Service...')
                            ->relationship('paymentType', 'name')
                            ->searchable(['name'])
                            ->preload()
                            ->required(),

                        TextInput::make('total_amount')
                            ->label('Total Amount')
                            ->placeholder('e.g: 10000')
                            ->mask(RawJs::make('$money($input)'))
                            ->stripCharacters(',')
                            ->numeric()
                            ->required()
                    ]),

                    Section::make('Payment Description')
                    ->schema([
                        Textarea::make('description')
                            ->label('Description')
                            ->placeholder('e.g: Payment for...')
                            ->required(),
                    ])
                ])
                ->columnSpan(['lg' => 2]),

                Group::make()
                ->schema([
                    Section::make('KYC Clients')
                    ->schema([
                        Toggle::make('is_for_client')
                            ->label('For Client')
                            ->disabled()
                            ->default(true),
                    ]),

                    Section::make('Payment Date')
                    ->schema([
                        DatePicker::make('date')
                            ->label('Date')
                            ->required()
                            ->default(now()->format('Y-m-d')),
                    ])
                ])
                ->columnSpan(['lg' => 1])
            ])
            ->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('serviceRendered.client.name')->label('Client')->searchable(['name', 'email', 'contact', 'national_id']),
                Tables\Columns\TextColumn::make('services')->label('Services')
                    ->searchable()
                    ->limit(50)
                    ->tooltip(function (TextColumn $column): ?string {
                        $state = $column->getState();
                        if (strlen($state) <= $column->getCharacterLimit()) {
                            return null;
                        }
                        // Only render the tooltip if the column content exceeds the length limit.
                        return $state;
                    }),
                Tables\Columns\TextColumn::make('reference_no')->label('Reference No')->searchable(),
                Tables\Columns\TextColumn::make('total_amount')->label('Total Amount')
                    ->sortable()
                    ->money('MWK'),
                Tables\Columns\TextColumn::make('date')->label('Date')->dateTime('d-m-Y'),
                Tables\Columns\TextColumn::make('created_at')->label('Created At')->dateTime('d-m-Y H:i:s'),
                Tables\Columns\TextColumn::make('updated_at')->label('Updated At')->dateTime('d-m-Y H:i:s'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\Action::make('generate-invoice')
                    ->label('Download Receipt')
                    ->color('success')
                    ->icon('heroicon-o-document-text')
                    ->url(fn (Payment $record): string => route('payments.generate-receipt', $record->uuid))
                    ->openUrlInNewTab(),

                Tables\Actions\EditAction::make()
                    ->hidden(fn(Payment $record): bool => $record->receipt !== null),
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
            'index' => Pages\ListPayments::route('/'),
            'create' => Pages\CreatePayment::route('/create'),
            'edit' => Pages\EditPayment::route('/{record}/edit'),
        ];
    }
}
