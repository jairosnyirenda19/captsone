<?php

namespace App\Actions\Receipts;

use App\Models\Client;
use App\Models\Payment;
use App\Models\Receipt;
use Carbon\Carbon;
use LaravelDaily\Invoices\Invoice;
use LaravelDaily\Invoices\Classes\Party;
use LaravelDaily\Invoices\Classes\InvoiceItem;

class GenerateReceiptAction {
    public static function execute(Client $recipient, Payment $payment) {
        $client = new Party([
            'name'          => $recipient->name,
            'phone'         => $recipient->contact,
            'custom_fields' => [
                'email'            => $recipient->email ?? "Not Applicable",
                'Address'          => $recipient->address ?? "Not Applicable",
                'Residential Area' => $recipient->residential_area ?? "Not Applicable",
            ],
        ]);

        $isInstallment = $payment->is_installment && $payment->balance > 0;
        $services = $payment->services;
        $generateDescription = function() use($payment, $services, $isInstallment) {
            $paidAmount    = number_format($payment->amount, 2);
            $balanceAmount = number_format($payment->balance, 2);
            return match($isInstallment) {
                true    => "Installment for {$services} - amounting to MWK {$paidAmount}. The remaining balance amounts to MWK {$balanceAmount}",
                false   => "Full payment for {$services} - amounting to MWK {$paidAmount}. The remaining balance amounts to MWK {$balanceAmount}",
                default => "Payment for {$services} - amounting to MWK {$paidAmount}. The remaining balance amounts to MWK {$balanceAmount}"
            };
        };

        $items = [
            (new InvoiceItem())
                ->title("Service(s) - {$services}")
                ->description($generateDescription())
                ->units($services)
                ->pricePerUnit($payment->serviceRendered->total_amount_payable)
                ->subTotalPrice((float) $payment->amount)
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
            ->date(Carbon::parse($payment->date ?? $payment->created_at))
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
        $receipt->paid_amount = $payment->total_amount;
        $receipt->receipt     = $filename;

        $payment->receipt()->save($receipt);
        
        $path     = env('DIR_RECEIPTS') .'/'. $filename;
        return s3FileDownload($path, $filename);
    }
}