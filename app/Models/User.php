<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'phone', 'address', 'is_admin', 'bonus_balance',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_admin' => 'boolean',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function addBonus($amount)
    {
        $this->bonus_balance += $amount;
        $this->save();
        return $this;
    }

    public function deductBonus($amount)
    {
        if ($this->bonus_balance >= $amount) {
            $this->bonus_balance -= $amount;
            $this->save();
            return true;
        }
        return false;
    }

    public function getMaxBonusUsage($subtotal)
    {
        $maxBonus = floor($subtotal * 0.1);
        return min($maxBonus, $this->bonus_balance);
    }
}