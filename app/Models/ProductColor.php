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
}
