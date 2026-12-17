<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'category_id',
    'name',
    'description',
    'image',
    'price',
    'is_available',
    'is_featured'
])]
class Product extends Model
{
    //
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }   

  
}
