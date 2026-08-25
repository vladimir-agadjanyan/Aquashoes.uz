<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductSize;
use App\Models\ProductColor;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\View\Components\Catalog\CatalogView;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::query()
        ->where('is_active', true)
        ->with([
            'translations',
            'media',
            'prices',
            'category',
            'variants',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Фильтр по категории
        |--------------------------------------------------------------------------
        */

        if ($request->filled('category')) {
            $query->whereHas('category', function ($query) use ($request) {
                $query->where('slug', $request->category);
            });
        }

        if ($request->filled('size')) {
            $query->whereHas('variants.productSize', function ($query) use ($request) {
                $query->where('name', $request->size);
            });
        }

        if ($request->filled('color')) {
            $query->whereHas('variants', function ($query) use ($request) {
                $query
                    ->where('is_active', true)
                    ->whereHas('productColor', function ($query) use ($request) {
                        $query->where('slug', $request->color);
                    });
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Сортировка
        |--------------------------------------------------------------------------
        */

        match ($request->get('sort')) {
            'price_asc' => $query->orderBy(
                Product::query()
                    ->select('price')
                    ->from('product_prices')
                    ->whereColumn('product_prices.product_id', 'products.id')
                    ->where('is_active', true)
                    ->orderBy('price')
                    ->limit(1)
            ),

            'price_desc' => $query->orderByDesc(
                Product::query()
                    ->select('price')
                    ->from('product_prices')
                    ->whereColumn('product_prices.product_id', 'products.id')
                    ->where('is_active', true)
                    ->orderByDesc('price')
                    ->limit(1)
            ),

            'newest' => $query->latest(),

            default => $query->orderBy('sort_order'),
        };

        $products = $query
            ->paginate(8)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | Категории
        |--------------------------------------------------------------------------
        */

        $categories = Category::query()
            ->where('is_active', true)
            ->with('translations')
            ->orderBy('sort_order')
            ->get();

        $sizes = ProductSize::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $colors = ProductColor::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $catalog = new CatalogView(
            categories: $categories,
            sizes: $sizes,
            colors: $colors,
        );


        return view('pages.catalog.index', [
                'products' => $products,
                'catalog' => $catalog,
            ]);
        }
}