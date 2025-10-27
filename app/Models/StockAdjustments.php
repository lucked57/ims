<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockAdjustments extends Model
{
    use HasFactory;

    protected $table = 'stock_adjustments';

    protected $fillable = [
        'product_id',
        'warehouse_id',
        'order_id',
        'order_number',
        'type',
        'quantity',
        'reason',
        'adjustment_date',
        'created_at',
        'updated_at',
    ];
}