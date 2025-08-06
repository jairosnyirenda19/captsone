<?php

namespace App\Traits;

trait HasUuid
{
    use HasAdvanceRouteBinding;

    protected static function bootHasUuid()
    {
        static::creating(function($model){
            if($model->uuid == null)
                $model->uuid = \Illuminate\Support\Str::uuid();
        });
    }
}
