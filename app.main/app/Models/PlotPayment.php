<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PlotPayment extends Model
{
    use HasFactory, HasUuid;

    /**
    * The attributes that are mass assignable.
    *
    * @var array<int, string>
    */
    protected $fillable = [
        'uuid',
        'client_plot_id',
        'plot_purchase_id',
        'reference_no',
        'total_amount',
        'amount',
        'balance',
        'is_installment',
        'received_by_id'
    ];

    protected $casts = [
        'is_installment' => 'boolean',
        'total_amount'   => 'float',
        'amount'         => 'float',
        'balance'        => 'float'
    ];

    public function plotPurchase() {
        return $this->belongsTo(PlotPurchase::class);
    }

    public function clientPlot() {
        return $this->belongsTo(ClientPlot::class);
    }

    public function receiver() {
        return $this->belongsTo(User::class, 'received_by_id');
    }

    public function receipt() {
        return $this->morphOne(Receipt::class, 'receiptable');
    }
}
