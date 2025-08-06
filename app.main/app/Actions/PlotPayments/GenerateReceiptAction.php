<?php

namespace App\Actions\PlotPayments;

use App\Models\Client;
use App\Models\PlotPayment;
use App\Models\Receipt;
use Carbon\Carbon;
use LaravelDaily\Invoices\Invoice;
use LaravelDaily\Invoices\Classes\Party;
use LaravelDaily\Invoices\Classes\InvoiceItem;

class GenerateReceiptAction {
    public static function execute(Client $recipient, string $plots, float $askingPrice, PlotPayment $plotPayment) {
        $client = new Party([
            'name'          => $recipient->name,
            'phone'         => $recipient->contact,
            'custom_fields' => [
                'email'            => $recipient->email ?? "Not Applicable",
                'Address'          => $recipient->address ?? "Not Applicable",
                'Residential Area' => $recipient->residential_area ?? "Not Applicable",
            ],
        ]);

        $isInstallment = $plotPayment->is_installment && $plotPayment->balance > 0;

        $generateDescription = function() use($plotPayment, $plots, $isInstallment) {
            $paidAmount    = number_format($plotPayment->amount, 2);
            $balanceAmount = number_format($plotPayment->balance, 2);
            return match($isInstallment) {
                true    => "Installment for {$plots} - amounting to MWK {$paidAmount}. The remaining balance amounts to MWK {$balanceAmount}",
                false   => "Full payment for {$plots} - amounting to MWK {$paidAmount}. The remaining balance amounts to MWK {$balanceAmount}",
                default => "Payment for {$plots} - amounting to MWK {$paidAmount}. The remaining balance amounts to MWK {$balanceAmount}"
            };
        };

        $items = [
            (new InvoiceItem())
                ->title("Plot(s) - {$plots}")
                ->description($generateDescription())
                ->units($plots)
                ->pricePerUnit($askingPrice)
                ->subTotalPrice((float) $plotPayment->amount)
        ];

        $notes = [
            'This is a receipt acknowledging your payment.',
        ];

        $notes    = implode("<br>", $notes);
        $series   = "CAPSTONE-PROPERTIES-".strtoupper(generateReferenceNo(6));
        $sequence = (Receipt::orderBy('id', 'desc')?->first()?->sequence ?? 0) + 1;
        $name     = "{$series}-{$sequence}";
        $filename = env('DIR_RECEIPTS') ."/{$name}";

        $generatedReceipt = Invoice::make($isInstallment ? "INSTALLMENT PAYMENT RECEIPT" : "FULL PAYMENT RECEIPT")
            ->template('receipt')
            ->series($series)
            ->date(Carbon::parse($plotPayment->date ?? $plotPayment->created_at))
            ->status("PAID")
            ->sequence($sequence)
            ->buyer($client)
            ->addItems($items)
            ->notes($notes)
            ->logo(public_path('dist/images/logos/logo.png'))
            ->filename($filename)
            ->save(env('FILAMENT_FILESYSTEM_DISK'));

        $filename = "{$name}.pdf";

        $receipt = new Receipt();
        $receipt->serial_no   = $series;
        $receipt->sequence    = $sequence;
        $receipt->paid_amount = $plotPayment->amount;
        $receipt->receipt     = $filename;

        $plotPayment->receipt()->save($receipt);
        
        $path     = env('DIR_RECEIPTS') .'/'. $filename;
        return s3FileDownload($path, $filename);
    }
}