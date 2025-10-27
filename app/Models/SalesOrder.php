<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesOrder extends Model
{
    use HasFactory;

    protected $table = 'sales_orders';

    protected $fillable = [
        'customer_id',
        'order_date',
        'status',
        'total_price',
        'created_by',
        'payment_status',
        'payment_date',
    ];
}