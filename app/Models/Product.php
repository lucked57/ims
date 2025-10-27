<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';

    protected $fillable = [
        'sku',
        'name',
        'description',
        'brand_id',
        'category_id',
        'unit_id',
        'cost_price',
        'selling_price',
        'stock_quantity',
        'is_active',
    ];
}