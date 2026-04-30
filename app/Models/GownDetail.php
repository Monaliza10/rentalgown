<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GownDetail extends Model
{
    protected $table = 'gown_details';

    protected $primaryKey = 'gown_id';

    protected $fillable = [
        'name',
        'description',
        'size',
        'color',
        'rental_price',
        'availability_status',
        'stock',
        'image_url',
        'category_id',
        'supplier_id',
    ];

    protected $casts = [
        'availability_status' => 'boolean',
        'stock' => 'integer',
        'rental_price' => 'decimal:2',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'category_id');
    }

    public function supplier()
    {
        return $this->belongsTo(SupplierDetail::class, 'supplier_id', 'supplier_id');
    }
}
