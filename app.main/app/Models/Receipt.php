<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Receipt extends Model
{
    use HasFactory, HasUuid;

    /**
    * The attributes that are mass assignable.
    *
    * @var array<int, string>
    */
    protected $fillable = [
        'uuid',
        'payment_id',
        'serial_no',
        'sequence',
        'paid_amount',
        'receipt',
    ];

    public function receiptable()
    {
        return $this->morphTo();
    }
}
