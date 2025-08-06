<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Service extends Model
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
        'description'
    ];

    public function payments() {
        return $this->hasMany(Payment::class);
    }

    public function serviceRendereds() {
        return $this->belongsToMany(ServiceRendered::class)
            ->using(ServiceRenderedService::class);
    }
}
