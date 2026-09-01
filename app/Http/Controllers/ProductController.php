<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductColor;
use App\Models\ProductSize;
use App\Services\Product\ProductService;
use App\View\Components\Products\ProductsView;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(
        private readonly ProductService $productService,
    ) {}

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

            'newest' => $query
                ->orderByDesc('created_at')
                ->orderByDesc('id'),

            default => $query
                ->orderByDesc('id'),
        };

        $products = $query
            ->paginate(8)
            ->withQueryString();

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

        $productsView = new ProductsView(
            categories: $categories,
            sizes: $sizes,
            colors: $colors,
        );

        return view('pages.products.index', [
            'products' => $products,
            'productsView' => $productsView,
        ]);
    }

    public function show(Product $product): View
    {
        $data = $this->productService->getShowData($product);

        return view('pages.products.show', [
            'data' => $data,
        ]);
    }
}
