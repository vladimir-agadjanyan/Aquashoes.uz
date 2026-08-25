<?php

namespace App\View\Components\Catalog;

use App\Models\Category;
use App\Models\ProductColor;
use App\Models\ProductSize;
use Illuminate\Support\Collection;

class CatalogView
{
    public readonly Collection $categories;
    public readonly Collection $sizes;
    public readonly Collection $colors;

    public function __construct(Collection $categories, Collection $sizes, Collection $colors) {
        $this->categories = $categories
            ->map(fn (Category $category) => [
                'name' => $category->translations
                    ->firstWhere('locale', 'ru')
                    ?->name,

                'url' => route('catalog', [
                    'category' => $category->slug,
                ]),

                'active' => request('category') === $category->slug,
            ])
            ->filter(fn (array $category) => $category['name'] !== null)
            ->values();

        $this->sizes = $sizes
            ->map(fn (ProductSize $size) => [
                'name' => $size->name,

                'url' => route('catalog', [
                    ...request()->query(),
                    'size' => $size->name,
                ]),

                'active' => (string) request('size') === (string) $size->name,
            ])
            ->values();

            $this->colors = $colors
            ->map(fn (ProductColor $color) => [
                'slug' => $color->slug,

                'name' => $color->translations
                    ->firstWhere('locale', 'ru')
                    ?->name,

                'hex' => $color->hex,

                'url' => route('catalog', [
                    ...request()->query(),
                    'color' => $color->slug,
                ]),

                'active' => request('color') === $color->slug,
            ])
            ->filter(fn (array $color) => $color['name'] !== null)
            ->values();
    }
}