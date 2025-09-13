<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone_number',
        'image'
    ];
    public function products()
    {
        return $this->belongsTo(Product::class);
    }
}
