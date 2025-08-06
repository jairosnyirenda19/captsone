<?php

namespace Database\Seeders;

use App\Models\PlotPurchase;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class MigrateToDiscountAmountPlotPurchaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PlotPurchase::chunk(200, function (Collection $plotPurchases) {
            foreach ($plotPurchases as $plotPurchase) {
                $plotPurchase->discount_amount = $plotPurchase->total_amount - $plotPurchase->total_amount_payable;
                $plotPurchase->save();
            }
        });
    }
}
