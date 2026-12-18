<?php

namespace App\Models\Catalog;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;


#[Fillable(['name', 'description', 'image', 'is_active'])]

class Category extends Model
{
    //
    use HasUuids, SoftDeletes;

    protected $table = 'categories';
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = true;


    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
