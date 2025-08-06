<?php

namespace App\Actions\Receipts;

use App\Models\Receipt;
use Illuminate\Support\Facades\Storage;

class DeleteReceiptFileAction {

    public static function exectute(?Receipt $receipt) {
        if($receipt == null) {
            return false;
        }
        $path = env('DIR_RECEIPTS') ."/{$receipt->receipt}";
        return Storage::delete($path);
    }
}