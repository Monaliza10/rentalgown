<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RentalOrder extends Model
{
    protected $primaryKey = 'order_id';

    protected $fillable = [
        'user_id',
        'order_date',
        'rental_start_date',
        'rental_end_date',
        'status',
        'total_amount',
        'amount_paid',
        'remaining_balance',
        'payment_type',
    ];

    protected $casts = [
        'order_date' => 'date',
        'rental_start_date' => 'date',
        'rental_end_date' => 'date',
        'total_amount' => 'decimal:2',
        'amount_paid' => 'decimal:2',
        'remaining_balance' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function items()
    {
        return $this->hasMany(RentalItem::class, 'order_id', 'order_id');
    }

    public function payments()
    {
        return $this->hasMany(PaymentDetail::class, 'order_id', 'order_id');
    }

    public function returnDetails()
    {
        return $this->hasOne(ReturnDetail::class, 'order_id', 'order_id');
    }
}
