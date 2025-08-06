<?php

namespace App\Http\Controllers;

use App\Models\PlotPayment;

class GeneratePlotPaymentReceiptController extends Controller
{
    public function  __invoke(PlotPayment $plotPayment)
    {
        $receipt = $plotPayment->receipt;
        if($receipt) {
            $filename = $receipt?->receipt;
            $path     = env('DIR_RECEIPTS') .'/'. $filename;
            return s3FileDownload($path, $filename);
        }

        $plotPurchase = $plotPayment->plotPurchase;
        $client       = $plotPurchase->client;
        $clientPlots  = $plotPurchase->clientPlots;
        $askingPrice  = 0;
        $plots = [];
        foreach ($clientPlots as $clientPlot) {
            $plots[]      = $clientPlot?->plot?->code ?? "N/A";
            $askingPrice += $clientPlot?->plot?->asking_price ?? 0;
        }

        $plotsString = implodeArrayToSentence($plots);
        return \App\Actions\PlotPayments\GenerateReceiptAction::execute($client, $plotsString, $askingPrice, $plotPayment);
    }
}