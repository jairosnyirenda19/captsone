<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TraditionalAuthority extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = [
        'uuid',
        'district_id',
        'name',
    ];
    
    public function district() {
        return $this->belongsTo(District::class);
    }
}
