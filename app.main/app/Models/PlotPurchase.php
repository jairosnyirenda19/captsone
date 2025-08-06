<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PlotPurchase extends Model
{
    use HasFactory, HasUuid;

    /**
    * The attributes that are mass assignable.
    *
    * @var array<int, string>
    */
    protected $fillable = [
        'uuid',
        'client_id',
        'discount_amount',
        'discount_percentage',
        'total_amount',
        'total_amount_payable',
        'is_fully_paid',
        'offer_letter',
        'land_sale_agreement',
        'land_ownership',
        'date'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'discount_percentage'  => 'float',
        'total_amount'         => 'float',
        'total_amount_payable' => 'float',
        'is_fully_paid'        => 'boolean',
    ];

    public function plots(): Attribute {
        $clientPlots = $this?->clientPlots;
        $plots = [];
        foreach($clientPlots as $clientPlot) {
            $plots[] = $clientPlot?->plot?->code ?? "N/A";
        }
        return Attribute::get(fn() => $plots);
    }


    public function purchased(): Attribute {
        return Attribute::get(function () {
            $clientPlots = $this?->clientPlots;
            $plots = [];
            foreach($clientPlots as $clientPlot) {
                $plots[] = $clientPlot?->plot?->code ?? "N/A";
            }

            return implode(', ', $plots);
        });
    }

    public function client() {
        return $this->belongsTo(Client::class);
    }

    public function clientPlots() {
        return $this->hasMany(ClientPlot::class);
    }

    public function payments() {
        return $this->hasMany(PlotPayment::class);
    }

    public function clientLatestPayment() {
        return $this->hasOne(PlotPayment::class)->latest();
    }
}
