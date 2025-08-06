<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceRendered extends Model
{
    use HasFactory;

    protected $table = 'service_rendered';

    protected $fillable = [
        'client_id',
        'discount_amount',
        'discount_percentage',
        'total_amount',
        'total_amount_payable',
        'is_fully_paid',
        'description',
        'date'
    ];
    
    public function client() {
        return $this->belongsTo(Client::class);
    }

    public function services() {
        return $this->belongsToMany(Service::class, 'service_rendered_services')
            ->using(ServiceRenderedService::class);
    }

    public function payments() {
        return $this->hasMany(Payment::class);
    }

    public function clientLatestPayment() {
        return $this->hasOne(Payment::class)->latest();
    }
}
