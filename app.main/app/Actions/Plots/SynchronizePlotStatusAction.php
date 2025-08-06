<?php

namespace App\Actions\Plots;

use App\Models\Plot;

class SynchronizePlotStatusAction {

    public static function exectute(?Plot $plot, bool $isAvailable) {
        if (!$plot) {
            return false;
        }
        $plot->is_available = $isAvailable;
        return $plot->save();
    }
}