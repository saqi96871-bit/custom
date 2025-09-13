<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaleItem extends Model
{
    protected $fillable = [
        'sale_id',
        'product_id',
        'quantity',
        'price',
        'total'
    ];

    public function sale()
    {
        return $this->hasMany(Sale::class);
    }
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
