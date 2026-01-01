<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Products extends Model
{
    protected $table = 'products';

    protected $fillable = [
        'name',
        'description',
        'price'
    ];
    public function stocks()
    {
        return $this->hasMany(Stocks::class, 'product_id', 'id');
    }
}
