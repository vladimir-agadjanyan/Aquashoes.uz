<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductColor extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'hex',
        'is_active',
        'sort_order',
    ];

    public function translations(): HasMany
    {
        return $this->hasMany(ProductColorTranslation::class);
    }

    public function productVariant(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function products()
    {
        return $this->belongsToMany(
            Product::class,
            'product_variants',
            'product_color_id',
            'product_id'
        )->distinct();
    }

    public function media()
    {
        return $this->hasMany(ProductMedia::class);
    }
}
