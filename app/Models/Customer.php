<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'last_purchase_at',
        'assigned_user_id'
    ];

    protected $casts = [
        'last_purchase_at' => 'datetime',
    ];

    public function scopeInactive($query, $days = 90) {
        $cutoff = now()->subDays($days);
        return $query->where('last_purchase_at', '<', $cutoff)->orWhereNull('last_purchase_at');
    }

    public function assignedEmployee() {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }

    public function sales() {
        return $this->hasMany(Sale::class);
    }
}
