<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductColorTranslation extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_color_id',
        'locale',
        'name',
    ];

    public function productColor(): BelongsTo
    {
        return $this->beLongsTo(ProductColor::class);
    }
}
