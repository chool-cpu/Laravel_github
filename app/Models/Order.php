<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\OrderItem;
use App\Models\User;

class Order extends Model
{
    use HasFactory;

    /**
     * @property-read string $formatted_total
     */
    
    protected $fillable = [
        'user_id',
        'full_name',
        'address',
        'city',
        'province',
        'zip_code',
        'phone',
        'total_price',
        'status',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getFormattedTotalAttribute()
    {
        return '₱' . number_format($this->total_price, 2);
    }

    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }
}
