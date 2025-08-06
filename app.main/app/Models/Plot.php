<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Plot extends Model
{
    use HasFactory, HasUuid;

    /**
    * The attributes that are mass assignable.
    *
    * @var array<int, string>
    */
    protected $fillable = [
        'uuid',
        'site_id',
        'code',
        'asking_price',
        'dimension',
        'latitude',
        'longitude',
        'geometry',
        'is_available'
    ];

    public function district(): Attribute {
        return Attribute::get(fn() => $this->site?->district?->name ?? "N/A");
    }

    public function coordinates(): Attribute {
        if($this->latitude && $this->longitude) {
            return Attribute::get(fn() => "{$this->latitude},{$this->longitude}");
        } else {
            return Attribute::get(fn() => null);
        }
    }

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_available' => 'boolean',
        'asking_price' => 'float'
    ];

    public function site() {
        return $this->belongsTo(Site::class);
    }

    public function clientPlot() {
        return $this->hasOne(ClientPlot::class);
    }

    public function scopeAvailable($query)
    {
        return $query->where('is_available', true);
    }

    public function scopeAssigned($query, $clientPlotId)
    {
        return $query->WhereHas('clientPlot', function ($query) use ($clientPlotId) {
            $query->where('client_plots.id', $clientPlotId);
        });
    }
}
