<?php

namespace App\Models\Order;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'order_id',
    'product_id',
    'quantity',
    'total',
])]
class OrderItem extends Model
{
    //
}
