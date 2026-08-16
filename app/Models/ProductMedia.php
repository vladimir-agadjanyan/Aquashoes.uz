<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductMedia extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_variant_id',
        'type',
        'path',
        'sort_order',
        'is_main',
    ];

    public function productVariant(): BelongsTo
    {
        return $this->beLongsTo(ProductVariant::class);
    }
}
