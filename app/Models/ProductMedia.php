<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductMedia extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'type',
        'path',
        'sort_order',
        'is_main',
    ];

    public function product(): BelongsTo
    {
        return $this->beLongsTo(Product::class);
    }

    public function color()
    {
        return $this->belongsTo(
            ProductColor::class,
            'product_color_id'
        );
    }
}
