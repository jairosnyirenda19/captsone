<?php

namespace App\Actions\PlotPayments;

use App\Models\PlotPayment;
use App\Models\PlotPurchase;
use Illuminate\Support\Facades\DB;

class SynchronizePlotPaymentBalanceAction {

    public static function exectute(PlotPurchase $plotPurchase) {
        DB::transaction(function () use($plotPurchase) {
            // Get all related payments
            $payments = PlotPayment::where('plot_purchase_id', $plotPurchase->id)
                ->orderBy('created_at')
                ->get();

            $totalPaidAmount = 0;
            foreach ($payments as $payment) {
                $totalPaidAmount += $payment->amount;
                $remainingBalance = $payment->total_amount - $totalPaidAmount;
                $payment->update(['balance' => $remainingBalance]);

                $receipt = $payment->receipt;
                $receipt?->delete();
            }
        });
    }


}