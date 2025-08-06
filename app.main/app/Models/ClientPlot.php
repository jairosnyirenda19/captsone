<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class ClientPlot extends Model
{
    use HasFactory, HasUuid;

    /**
    * The attributes that are mass assignable.
    *
    * @var array<int, string>
    */
    protected $fillable = [
        'uuid',
        'plot_purchase_id',
        'client_id',
        'plot_id',
        'is_fully_paid'
    ];

    public function name(): Attribute {
        return Attribute::get(fn() => "Plot Purchase");

        // $name = $this->client()->name ?? 'N/A'; 0883007007
        // $plot = $this->plot()->code ?? 'N/A';
        // return Attribute::get(fn() => "{$name} - {$plot}");
    }

    public function client() {
        return $this->belongsTo(Client::class);
    }

    public function plot() {
        return $this->belongsTo(Plot::class);
    }

    public function payments() {
        return $this->hasMany(PlotPayment::class);
    }

    public function clientLatestPayment() {
        return $this->hasOne(PlotPayment::class)->latest();
    }

    public function plotPurchase() {
        return $this->belongsTo(PlotPurchase::class);
    }
}
