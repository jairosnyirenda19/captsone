<?php

namespace App\Filament\Resources\PlotPurchaseResource\Pages;

use App\Actions\Plots\SynchronizePlotStatusAction;
use App\Models\Plot;
use App\Models\ClientPlot;
use App\Models\PlotPurchase;
use Filament\Actions\DeleteAction;
use Illuminate\Database\Eloquent\Model;
use Filament\Resources\Pages\EditRecord;
use App\Filament\Resources\PlotPurchaseResource;

class EditPlotPurchase extends EditRecord
{
    protected static string $resource = PlotPurchaseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
            ->before(function (PlotPurchase $record, DeleteAction $action) {
                if ($record->payments->count() > 0) {
                    \Filament\Notifications\Notification::make()
                        ->danger()
                        ->title('You cannot delete this record')
                        ->body('Before deleting this record, please make sure that all payments associated have been deleted to synchronize all payment records.')
                        ->persistent()
                        ->send();                
                    return $action->halt();
                }
                $clientPlots = $record->clientPlots;
                foreach($clientPlots as $clientPlot) {
                    $plot = Plot::find($clientPlot->plot_id);
                    SynchronizePlotStatusAction::exectute(plot: $plot, isAvailable: true);
                }
            }),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $plotPurchase = PlotPurchase::find($data['id']);
        $clientPlots  = $plotPurchase->clientPlots;
        $plotIds      = [];

        if($clientPlots) { 
            foreach($clientPlots as $clientPlot)
            {
                $assignedPlot = Plot::assigned($clientPlot->id)
                    ->get()
                    ->first();
                $plotIds[] = $assignedPlot->id;
            }
        }
        $data['plot_id'] = $plotIds;
    
        return $data;
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $record->update($data);
        if(!isset($data['plot_id']) || !isset($data['client_id'])) {
            return $record;
        }

        $plotPurchase = $record;
        $plotIds      = $data['plot_id'];
        $totalAmount  = 0;

        foreach($plotIds as $plotId) {
            $clientPlot = ClientPlot::where('plot_purchase_id', $plotPurchase->id)
                ->where('plot_id', $plotId)
                ->get()
                ->first();

            if($clientPlot) {
                $plot         = $clientPlot->plot;
                $totalAmount += $plot->asking_price ?? 0;
                continue;
            }
            ClientPlot::create([
                'client_id'        => $data['client_id'],
                'plot_id'          => $plotId,
                'plot_purchase_id' => $plotPurchase->id
            ]);

            $plot               = Plot::find($plotId);
            $plot->is_available = false;
            $totalAmount       += $plot->asking_price ?? 0;

            $plot->save();
        }

        $plotPurchase->load('clientPlots');
        $clientPlots  = $plotPurchase->clientPlots;

        foreach ($clientPlots as $clientPlot) {
            $plotId = $clientPlot->id;
            if(!in_array($plotId, $plotIds)) { 
                $plot               = $clientPlot->plot;
                $plot->is_available = true;
                $totalAmount       -= $plot->asking_price ?? 0;
                $plot->save();
                
                $clientPlot->delete();
            }
        }

        $plotPurchase->total_amount = $totalAmount;
        $plotPurchase->save();

        return $plotPurchase;
    }
}
