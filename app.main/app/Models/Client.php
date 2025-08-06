<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Client extends Model
{
    use HasFactory, HasUuid;

    /**
    * The attributes that are mass assignable.
    *
    * @var array<int, string>
    */
    protected $fillable = [
        'uuid',
        'name',
        'national_id',
        'email',
        'contact',
        'emergency_contact_name',
        'emergency_contact',
        'address',
        'residential_area',

    ];

    public function plotsOwned(): Attribute {
        return Attribute::get(fn() => $this->clientPlots()->count());
    }

    public function clientPlots() {
        return $this->hasMany(ClientPlot::class);
    }

    public function payments() {
        return $this->hasMany(Payment::class);
    }
}
