<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
    'name',
    'email',
    'password',
    'role',
    'phone',
    'address',
    'points_balance',
    'is_active',
    'registration_status'
    ];
    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'points_balance' => 'integer',
            'is_active' => 'boolean'
        ];
    }

    public function deposits() { return $this->hasMany(Deposit::class); }
    public function redemptions() { return $this->hasMany(Redemption::class); }
    public function isAdmin(): bool { return $this->role === 'admin'; }
}
