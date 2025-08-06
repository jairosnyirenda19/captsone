<?php namespace App\Observers;

use App\Models\Receipt;
use App\Actions\Receipts\DeleteReceiptFileAction;

class ReceiptObserver {

    /**
     * Listen to the Receipt saving event.
     *
     * @param  \App\Models\Receipt $receipt
     * @return void
     */
    public function saving(Receipt $receipt) {}

    /**
     * Listen to the Receipt saved event.
     *
     * @param  \App\Models\Receipt $receipt
     * @return void
     */

    public function saved(Receipt $receipt) {}

    /**
     * Listen to the Receipt updating event.
     *
     * @param  \App\Models\Receipt $receipt
     * @return void
     */
    public function updating(Receipt $receipt) {}

    /**
     * Listen to the Receipt updated event.
     *
     * @param  \App\Models\Receipt $receipt
     * @return void
     */
    public function updated(Receipt $receipt) {
        DeleteReceiptFileAction::exectute($receipt);
    }

    /**
     * Listen to the Receipt creating event.
     *
     * @param  \App\Models\Receipt $receipt
     * @return void
     */
    public function creating(Receipt $receipt) {}

    /**
     * Listen to the Receipt created event.
     *
     * @param  \App\Models\Receipt $receipt
     * @return void
     */
    public function created(Receipt $receipt) {}

    /**
     * Listen to the Receipt deleting event.
     *
     * @param  \App\Models\Receipt $receipt
     * @return void
     */
    public function deleting(Receipt $receipt) {}

    /**
     * Listen to the Receipt deleted event.
     *
     * @param  \App\Models\Receipt $receipt
     * @return void
     */
    public function deleted(Receipt $receipt) {
        DeleteReceiptFileAction::exectute($receipt);
    }

    /**
     * Listen to the Receipt restoring event.
     *
     * @param  \App\Models\Receipt $receipt
     * @return void
     */
    public function restoring(Receipt $receipt) {}

    /**
     * Listen to the Receipt restored event.
     *
     * @param  \App\Models\Receipt $receipt
     * @return void
     */
    public function restored(Receipt $receipt) {}
}