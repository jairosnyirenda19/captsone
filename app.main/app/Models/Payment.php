<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Payment extends Model
{
    use HasFactory, HasUuid;

        /**
    * The attributes that are mass assignable.
    *
    * @var array<int, string>
    */
    protected $fillable = [
        'uuid',
        'service_rendered_id',
        'reference_no',
        'description',
        'total_amount',
        'amount',
        'balance',
        'date',
        'is_installment',
        'received_by_id',
    ];

    protected $casts = [
        'is_installment' => 'boolean',
        'total_amount'  => 'float',
        'amount'        => 'float',
        'balance'       => 'float'
    ];

    public function services () : Attribute {
        return Attribute::make(
            get: function() {
                $services = $this->serviceRendered?->services;
                return $services?->pluck('name')?->implode(', ');
            }
        );
    }

    public function serviceRendered() {
        return $this->belongsTo(ServiceRendered::class);
    }

    public function receipt() {
        return $this->morphOne(Receipt::class, 'receiptable');
    }

    public function receiver() {
        return $this->belongsTo(User::class, 'received_by_id');
    }
}
