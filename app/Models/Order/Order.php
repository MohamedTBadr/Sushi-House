<?php

namespace App\Models\Order;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use App\Models\Identity\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;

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
    use HasUuids, SoftDeletes;

    public function user(){
        return $this->belongsTo(User::class);
    }
}
