<?php

namespace Database\Seeders;

use App\Models\ClientPlot;
use App\Models\PlotPurchase;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PlotPurchaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /*
        ClientPlot::chunk(200, function (Collection $clientPlots) {
            foreach ($clientPlots as $clientPlot) {
                $plotPurchase = PlotPurchase::create([
                    'client_id'     => $clientPlot->client_id,
                    'date'          => Carbon::parse($clientPlot->created_at)->format('Y-m-d'),
                    'is_fully_paid' => $clientPlot->is_fully_paid
                ]);
                $clientPlot->plot_purchase_id = $plotPurchase->id;
                $clientPlot->save();

                $payments = $clientPlot->payments;
                foreach ($payments as $payment) {
                    $payment->plot_purchase_id = $plotPurchase->id;
                    $payment->save();
                }
            }
        });
        */
        
        /*
        PlotPurchase::chunk(200, function (Collection $plotPurchases) {
            foreach ($plotPurchases as $plotPurchase) {
                $clientPlots = $plotPurchase->clientPlots;
                $totalAmount = 0;
                foreach($clientPlots as $clientPlot) {
                    $plot = $clientPlot->plot;
                    $totalAmount += $plot?->asking_price ?? 0;
                }
                $plotPurchase->total_amount = $totalAmount;
                $plotPurchase->discount_percentage = 0.00;
                $plotPurchase->save();
            }
        });
        */
    }
}
