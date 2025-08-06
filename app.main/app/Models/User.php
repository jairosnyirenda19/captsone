<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Traits\HasUuid;
use Laravel\Sanctum\HasApiTokens;
use Filament\Models\Contracts\HasName;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Fortify\TwoFactorAuthenticatable;

class User extends Authenticatable implements HasName
{
    use HasApiTokens, 
        HasFactory, 
        Notifiable, 
        HasUuid;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'uuid',
        'firstname',
        'lastname',
        'phone',
        'email',
        'password',
        'is_admin',
        'last_login_at',
        'record_activity',
        'notifiable',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at'      => 'datetime',
        'password'               => 'hashed',
        'is_admin'               => 'boolean',
        'last_login_at'          => 'datetime',
        'record_activity'        => 'boolean',
        'notifiable'             => 'boolean',
        'fullName'               => 'string',
    ];

    public function isAdmin() {
        return $this->is_admin;
    }

    public function getFilamentName(): string {
        return "{$this->firstname} {$this->lastname}";
    }

    public function fullName(): Attribute {
        return Attribute::get(fn() => "{$this->firstname} {$this->lastname}");
    }

    public function name(): Attribute {
        return Attribute::get(fn() => "{$this->firstname} {$this->lastname}");
    }
}
