<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductPrice extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'min_quantity',
        'max_quantity',
        'price',
        'sale_price',
        'is_active',
        'sort_order',
    ];

    public function product(): BelongsTo
    {
        return $this->beLongsTo(Product::class);
    }
}
