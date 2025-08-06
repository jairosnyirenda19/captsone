<?php

namespace Database\Seeders;

use App\Models\Receipt;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ReceiptSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Receipt::chunk(100, function (Collection $receipts) {
            foreach ($receipts as $receipt) {
                $receipt->receiptable_type = "App\Models\PlotPayment";
                $receipt->receiptable_id = $receipt?->payment_id ?? 0;
                $receipt->save();
            }
        });
    }
}
