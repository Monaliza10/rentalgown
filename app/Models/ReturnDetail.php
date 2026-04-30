<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReturnDetail extends Model
{
    protected $table = 'return_details';

    protected $primaryKey = 'return_id';

    protected $fillable = [
        'order_id',
        'actual_return_date',
        'condition',
        'late_fee',
        'damage_fee',
        'status',
    ];

    protected $casts = [
        'actual_return_date' => 'date',
        'late_fee' => 'decimal:2',
        'damage_fee' => 'decimal:2',
    ];

    public function order()
    {
        return $this->belongsTo(RentalOrder::class, 'order_id', 'order_id');
    }
}
