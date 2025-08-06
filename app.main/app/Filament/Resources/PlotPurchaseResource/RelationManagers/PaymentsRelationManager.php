<?php

namespace App\Filament\Resources\PlotPurchaseResource\RelationManagers;

use Closure;
use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\PlotPayment;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Hidden;
use Illuminate\Database\Eloquent\Model;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\Placeholder;
use Filament\Tables\Columns\Summarizers\Sum;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Resources\RelationManagers\RelationManager;

class PaymentsRelationManager extends RelationManager
{
    protected static string $relationship = 'payments';

    protected function canEdit(Model $record): bool
    {
        return auth()->user()->{'isAdmin'}();
    }

    protected function canDelete(Model $record): bool
    {
        return auth()->user()->{'isAdmin'}();
    }

    public function form(Form $form): Form
    {
        $plotPurchase        = $this->ownerRecord;
        $balance             = 0;
        $clientLatestPayment = $plotPurchase->clientLatestPayment;
        $totalAmountPayable  = (float) $plotPurchase?->total_amount_payable ?? 0;

        if($clientLatestPayment) {
            $balance = (float) $clientLatestPayment->balance;
        } else {
            $balance = $totalAmountPayable;
        }

        $referenceNo = generateReferenceNo(9);
        $receivedBy  = auth()->user();

        $numberCurrencyFormatter = (new \NumberFormatter('en_MW', \NumberFormatter::MONETARY_SEPARATOR_SYMBOL));
        
        return $form
            ->schema([
                Hidden::make('received_by_id')
                    ->required()
                    ->default($receivedBy->id),

                TextInput::make('reference_no')
                    ->required()
                    ->readOnly()
                    ->default($referenceNo)
                    ->columnSpan([
                        'sm' => 1
                    ]),

                TextInput::make('total_amount')
                    ->required()
                    ->readOnly()
                    ->default($totalAmountPayable)
                    ->columnSpan([
                        'sm' => 2
                    ]),

                TextInput::make('amount')
                    ->label('Paid Amount')
                    ->required()
                    ->minValue(0)
                    ->default(0)
                    ->numeric()
                    ->reactive()
                    ->afterStateUpdated(function (Set $set, $state) use($balance) {
                        $set('balance', ($balance - (float) $state ?? 0));
                    })
                    ->columnSpanFull()
                    ->live(onBlur: true),

                TextInput::make('balance')
                    ->label('Remaining Balance')
                    ->default($balance)
                    ->required()
                    ->minValue(0)
                    ->readOnly()
                    ->columnSpanFull(),

                Radio::make('is_installment')
                    ->label('Is this payment an installment?')
                    ->boolean(
                        trueLabel: "Installment",
                        falseLabel: "Full Payment"
                    )
                    ->default(true)
                    ->inline()
                    ->required()
                    ->inlineLabel(false)
                    ->columnSpanFull(),

                DatePicker::make('date')
                    ->label('Payment Date')
                    ->required()
                    ->columnSpanFull(),

                Placeholder::make('total_initial_amount')
                    ->label('Initial Total Amount')
                    ->content($numberCurrencyFormatter->format($plotPurchase->total_amount))
                    ->columnSpanFull(),

                Placeholder::make('discount_amount')
                    ->label('Discount Amount')
                    ->content($numberCurrencyFormatter->format($plotPurchase->discount_amount))
                    ->columnSpan([
                        'sm' => 1
                    ]),

                Placeholder::make('discount_percentage')
                    ->label('Discount Percentage Applied')
                    ->content("{$plotPurchase->discount_percentage}%")
                    ->columnSpan([
                        'sm' => 1
                    ]),

                Placeholder::make('total_current_amount')
                    ->label('Payable Total Amount')
                    ->content($numberCurrencyFormatter->format($plotPurchase->total_amount_payable))
                    ->columnSpanFull(),

                Placeholder::make('payment_received_by')
                    ->label('Payment Received By')
                    ->content($receivedBy->fullName)
                    ->columnSpanFull(),
            ])->columns(3);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('reference_no')
            ->columns([
                Tables\Columns\TextColumn::make('reference_no')->searchable(),
                Tables\Columns\TextColumn::make('total_amount')->label('Total Amount (MWK)')
                    ->formatStateUsing(fn (float $state) : string => number_format($state, 2)),
                Tables\Columns\TextColumn::make('amount')->label('Amount Paid (MWK)')
                    ->summarize(Sum::make()->label('Total Amount Paid (MWK)'))
                    ->formatStateUsing(fn (float $state) : string => number_format($state, 2)),
                Tables\Columns\TextColumn::make('balance')->label('Remaining Balance (MWK)')
                    ->formatStateUsing(fn (float $state) : string => number_format($state, 2)),
                Tables\Columns\TextColumn::make('is_installment')->label('Is Installment?')
                ->formatStateUsing(fn (bool $state) : string => 
                    match($state) {
                        true    => "Installment",
                        false   => "Full Payment",
                        default => "Not Applicable"
                    }
                ),
                Tables\Columns\TextColumn::make('receiver.fullName')->label('Received By'),
                Tables\Columns\TextColumn::make('date')->label('Paid At'),
                Tables\Columns\TextColumn::make('created_at')->label('Created At'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\Action::make('generate-invoice')
                    ->label('Download Receipt')
                    ->color('warning')
                    ->icon('heroicon-o-document-text')
                    ->url(fn (PlotPayment $record): string => route('plot-payments.generate-receipt', $record->uuid))
                    ->openUrlInNewTab(),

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
