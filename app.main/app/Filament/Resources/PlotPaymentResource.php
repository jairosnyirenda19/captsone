<?php

namespace App\Filament\Resources;

use Carbon\Carbon;
use Filament\Tables;
use App\Models\PlotPayment;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Model;
use Filament\Tables\Columns\Summarizers\Sum;
use App\Filament\Resources\PlotPaymentResource\Pages;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;

class PlotPaymentResource extends Resource
{
    protected static ?string $model = PlotPayment::class;

    protected static ?string $navigationIcon = 'heroicon-o-currency-dollar';

    protected static ?string $navigationGroup = 'Accounting';

    protected static ?string $recordTitleAttribute = 'reference_no';

    public static function getGloballySearchableAttributes(): array
    {
        return ['reference_no'];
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
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('reference_no')->searchable(),
                TextColumn::make('plotPurchase.client.name')->label('Client Name')->sortable()->searchable(),
                TextColumn::make('plotPurchase.purchased')
                    ->label('Plots')
                    ->limit(50)
                    ->tooltip(function (TextColumn $column): ?string {
                        $state = $column->getState();
                        if (strlen($state) <= $column->getCharacterLimit()) {
                            return null;
                        }
                        // Only render the tooltip if the column content exceeds the length limit.
                        return $state;
                    }),
                TextColumn::make('total_amount')->label('Total Amount (MWK)')
                    ->formatStateUsing(fn (float $state) : string => number_format($state, 2)),
                TextColumn::make('amount')->label('Amount Paid (MWK)')
                    ->summarize(Sum::make()->label('Total Amount Paid (MWK)'))
                    ->formatStateUsing(fn (float $state) : string => number_format($state, 2)),
                TextColumn::make('balance')->label('Remaining Balance (MWK)')
                    ->formatStateUsing(fn (float $state) : string => number_format($state, 2)),
                TextColumn::make('is_installment')->label('Is Installment?')
                ->formatStateUsing(fn (bool $state) : string => 
                    match($state) {
                        true    => "Installment",
                        false   => "Full Payment",
                        default => "Not Applicable"
                    }
                ),
                TextColumn::make('receiver.fullName')->label('Received By'),
                TextColumn::make('created_at')->label('Paid At'),
            ])
            ->defaultSort('created_at', 'DESC')
            ->filters([
                Filter::make('created_at')
                ->form([
                    DatePicker::make('payments_from'),
                    DatePicker::make('payments_until'),
                ])
                ->query(function (Builder $query, array $data): Builder {
                    return $query
                        ->when(
                            $data['payments_from'],
                            fn (Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                        )
                        ->when(
                            $data['payments_until'],
                            fn (Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                        );
                })
            ])
            ->actions([
                //Tables\Actions\EditAction::make(),

                Tables\Actions\Action::make('generate-invoice')
                ->label('Download Receipt')
                ->color('success')
                ->icon('heroicon-o-document-text')
                ->url(fn (PlotPayment $record): string => route('plot-payments.generate-receipt', $record->uuid))
                ->openUrlInNewTab(),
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
            'index' => Pages\ListPlotPayments::route('/'),
            'create' => Pages\CreatePlotPayment::route('/create'),
            'edit' => Pages\EditPlotPayment::route('/{record}/edit'),
        ];
    }
}
