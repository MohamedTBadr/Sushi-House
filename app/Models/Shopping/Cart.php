<?php

namespace App\Models\Shopping;

use App\Models\Catalog\Product;
use App\Models\Identity\User;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'product_id',
    'quantity',
])]
class Cart extends Model
{
    //
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function totalPrice(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->quantity * $this->product->price,
        );
    }
}
