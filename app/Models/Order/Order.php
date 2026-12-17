<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'user_id',
    'address',
    'status',
    'payment_method',
    'payment_status',
    'total',
    // 'delivery_fee',

])]
class Order extends Model
{
    //
}
