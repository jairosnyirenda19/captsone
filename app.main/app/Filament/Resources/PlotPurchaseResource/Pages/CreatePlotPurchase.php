<?php

namespace App\Filament\Resources\PlotPurchaseResource\Pages;

use App\Models\Plot;
use Filament\Actions;
use App\Models\ClientPlot;
use Illuminate\Database\Eloquent\Model;
use Filament\Resources\Pages\CreateRecord;
use App\Filament\Resources\PlotPurchaseResource;


class CreatePlotPurchase extends CreateRecord
{
    protected static string $resource = PlotPurchaseResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $plotPurchase = static::getModel()::create($data);
        $totalAmount  = 0;
        foreach ($data['plot_id'] as $plotId) {
            ClientPlot::create([
                'client_id'        => $data['client_id'],
                'plot_id'          => $plotId,
                'plot_purchase_id' => $plotPurchase->id
            ]);

            $plot = Plot::find($plotId);
            $plot->is_available = false;
            $plot->save();

            $totalAmount += $plot->asking_price ?? 0;
        }

        $plotPurchase->total_amount = $totalAmount;
        $plotPurchase->save();

        return $plotPurchase;
    }
}
