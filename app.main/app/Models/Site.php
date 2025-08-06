<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Site extends Model
{
    use HasFactory, HasUuid;

    /**
    * The attributes that are mass assignable.
    *
    * @var array<int, string>
    */
    protected $fillable = [
        'uuid',
        'district_id',
        'traditional_authority_id',
        'name',
        'code',
        'description',
        'latitude',
        'longitude',
        'gis_file',
    ];

    public function coordinates(): Attribute {
        if($this->latitude && $this->longitude) {
            return Attribute::get(fn() => "{$this->latitude},{$this->longitude}");
        } else {
            return Attribute::get(fn() => null);
        }
    }

    public function district() {
        return $this->belongsTo(District::class);
    }

    public function traditionalAuthority() {
        return $this->belongsTo(TraditionalAuthority::class);
    }

    public function vendors() {
        return $this->hasMany(Vendor::class);
    }

    public function plots() {
        return $this->hasMany(Plot::class);
    }
}
