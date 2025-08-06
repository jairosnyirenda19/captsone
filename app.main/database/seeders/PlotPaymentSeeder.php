<?php

namespace Database\Seeders;

use App\Models\PlotPurchase;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PlotPaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PlotPurchase::chunk(200, function (Collection $plotPurchases) {
            foreach ($plotPurchases as $plotPurchase) {

                $payments           = $plotPurchase->payments;
                $totalPayableAmount = $plotPurchase->total_amount_payable;
                foreach($payments as $payment) {
                    $payment->total_amount = $totalPayableAmount;
                    $payment->balance      = $totalPayableAmount - $payment->amount;
                    $payment->save();
                }
            }
        });
    }
}
