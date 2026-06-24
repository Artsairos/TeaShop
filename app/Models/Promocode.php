<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promocode extends Model
{
    protected $fillable = [
        'code', 'discount', 'expires_at', 'max_uses', 'used_count', 'is_active'
    ];

    protected $casts = [
        'expires_at' => 'date',
        'is_active' => 'boolean',
    ];

    public function isValid()
    {
        if (!$this->is_active) return false;
        if ($this->expires_at && $this->expires_at->isPast()) return false;
        return true;
    }

    public function applyDiscount($total)
    {
        $discountAmount = ($total * $this->discount) / 100;
        return round($discountAmount, 2);
    }
}