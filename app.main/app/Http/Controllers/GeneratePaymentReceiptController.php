<?php

namespace App\Http\Controllers;

use App\Models\Payment;

class GeneratePaymentReceiptController extends Controller
{
    public function  __invoke(Payment $payment)
    {
        $receipt = $payment->receipt;
        if($receipt) {
            $filename = $receipt?->receipt;
            $path     = env('DIR_RECEIPTS') .'/'. $filename;
            return s3FileDownload($path, $filename);
        }

        $client = $payment->serviceRendered?->client;
        if (!$client) {
            return abort(404);
        }
        return \App\Actions\Receipts\GenerateReceiptAction::execute($client, $payment);
    }
}