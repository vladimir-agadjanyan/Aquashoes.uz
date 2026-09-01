<?php

namespace App\View\Components\Products;

use App\Models\Category;
use App\Models\ProductColor;
use App\Models\ProductSize;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\View\Component;

class ProductsView extends Component
{
    public readonly Collection $categories;

    public readonly Collection $sizes;

    public readonly Collection $colors;

    public function __construct(Collection $categories, Collection $sizes, Collection $colors)
    {
        $this->categories = $categories
            ->map(fn (Category $category) => [
                'name' => $category->translations
                    ->firstWhere('locale', 'ru')
                    ?->name,

                'url' => route('products.index', [
                    'category' => $category->slug,
                ]),

                'active' => request('category') === $category->slug,
            ])
            ->filter(fn (array $category) => $category['name'] !== null)
            ->values();

        $this->sizes = $sizes
            ->map(fn (ProductSize $size) => [
                'name' => $size->name,

                'url' => route('products.index', [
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

                'url' => route('products.index', [
                    ...request()->query(),
                    'color' => $color->slug,
                ]),

                'active' => request('color') === $color->slug,
            ])
            ->filter(fn (array $color) => $color['name'] !== null)
            ->values();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.products.products-view');
    }
}
