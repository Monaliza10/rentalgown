<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RentalItem extends Model
{
    protected $primaryKey = 'rental_item_id';

    protected $fillable = [
        'order_id',
        'gown_id',
        'quantity',
        'price_per_day',
    ];

    protected $casts = [
        'price_per_day' => 'decimal:2',
    ];

    public function order()
    {
        return $this->belongsTo(RentalOrder::class, 'order_id', 'order_id');
    }

    public function gown()
    {
        return $this->belongsTo(GownDetail::class, 'gown_id', 'gown_id');
    }
}
