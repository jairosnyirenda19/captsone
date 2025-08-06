<?php

namespace App\Traits;

use Illuminate\Support\Facades\Cache;

trait HasAdvanceRouteBinding
{
    protected static function bootHasAdvanceRouteBinding()
    {
    }

    protected static function is_uuid($value) : bool
    {
        return preg_match('/^[0-9A-F]{8}-[0-9A-F]{4}-4[0-9A-F]{3}-[89AB][0-9A-F]{3}-[0-9A-F]{12}$/i', $value);
    }

    public function resolveRouteBinding($value, $field = null)
    {
        $KeyField = $field ?? $this->getRouteKeyName();
        if($this->is_uuid($value)) $KeyField = 'uuid';
        return $this->resolveRouteBindingQuery($this, $value, $KeyField)->first();
    }
}
