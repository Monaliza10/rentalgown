<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierDetail extends Model
{
    protected $table = 'supplier_details';

    protected $primaryKey = 'supplier_id';

    protected $fillable = [
        'name',
        'contact_email',
        'phone',
        'address',
        'user_id',
    ];

    public function gowns()
    {
        return $this->hasMany(GownDetail::class, 'supplier_id', 'supplier_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
