<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

class ServiceRenderedService extends Pivot
{
    //pivot table

    use HasFactory;

    protected $table = 'service_rendered_services';

    protected $fillable = [
        'service_rendered_id',
        'service_id',
    ];

    public function serviceRendered() {
        return $this->belongsTo(ServiceRendered::class);
    }

    public function service() {
        return $this->belongsTo(Service::class);
    }
}
