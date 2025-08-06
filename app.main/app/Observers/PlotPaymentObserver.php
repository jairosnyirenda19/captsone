<?php namespace App\Observers;

use App\Actions\PlotPayments\SynchronizePlotPaymentBalanceAction;
use App\Models\PlotPayment;

class PlotPaymentObserver {

    /**
     * Listen to the PlotPayment saving event.
     *
     * @param  \App\Models\PlotPayment $plotPayment
     * @return void
     */
    public function saving(PlotPayment $plotPayment) {}

    /**
     * Listen to the PlotPayment saved event.
     *
     * @param  \App\Models\PlotPayment $plotPayment
     * @return void
     */

    public function saved(PlotPayment $plotPayment) {}

    /**
     * Listen to the PlotPayment updating event.
     *
     * @param  \App\Models\PlotPayment $plotPayment
     * @return void
     */
    public function updating(PlotPayment $plotPayment) {}

    /**
     * Listen to the PlotPayment updated event.
     *
     * @param  \App\Models\PlotPayment $plotPayment
     * @return void
     */
    public function updated(PlotPayment $plotPayment) {
        $plotPurchase = $plotPayment->plotPurchase;
        SynchronizePlotPaymentBalanceAction::exectute($plotPurchase);
    }

    /**
     * Listen to the PlotPayment creating event.
     *
     * @param  \App\Models\PlotPayment $plotPayment
     * @return void
     */
    public function creating(PlotPayment $plotPayment) {}

    /**
     * Listen to the PlotPayment created event.
     *
     * @param  \App\Models\PlotPayment $plotPayment
     * @return void
     */
    public function created(PlotPayment $plotPayment) {}

    /**
     * Listen to the PlotPayment deleting event.
     *
     * @param  \App\Models\PlotPayment $plotPayment
     * @return void
     */
    public function deleting(PlotPayment $plotPayment) {}

    /**
     * Listen to the PlotPayment deleted event.
     *
     * @param  \App\Models\PlotPayment $plotPayment
     * @return void
     */
    public function deleted(PlotPayment $plotPayment) {
        $plotPurchase = $plotPayment->plotPurchase;
        SynchronizePlotPaymentBalanceAction::exectute($plotPurchase);
    }

    /**
     * Listen to the PlotPayment restoring event.
     *
     * @param  \App\Models\PlotPayment $plotPayment
     * @return void
     */
    public function restoring(PlotPayment $plotPayment) {}

    /**
     * Listen to the PlotPayment restored event.
     *
     * @param  \App\Models\PlotPayment $plotPayment
     * @return void
     */
    public function restored(PlotPayment $plotPayment) {}
}