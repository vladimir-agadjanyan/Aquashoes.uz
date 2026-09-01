<?php

namespace App\View\Components\Shop;

use App\Models\Product;
use App\Models\ProductMedia;
use App\Models\ProductPrice;
use App\Models\ProductTranslation;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ProductCard extends Component
{
    public ?ProductTranslation $translation;

    public ?ProductMedia $mainImage;

    public ?ProductPrice $price;

    public function __construct(public Product $product)
    {
        $this->translation = $product->translations
            ->firstWhere('locale', 'ru');

        $this->mainImage = $product->media
            ->firstWhere('is_main', true)
            ?? $product->media->first();

        $this->price = $product->prices
            ->where('is_active', true)
            ->first(function (ProductPrice $price) {
                return $price->min_quantity <= 1
                    && (
                        $price->max_quantity === null
                        || $price->max_quantity >= 1
                    );
            });
    }

    public function render(): View
    {
        return view('components.shop.product-card');
    }
}
