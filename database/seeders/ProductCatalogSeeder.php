<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductColor;
use App\Models\ProductMedia;
use App\Models\ProductPrice;
use App\Models\ProductSize;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $categories = $this->createCategories();

        $colors = $this->createColors();

        $sizes = $this->createSizes();

        $this->createProducts(
            categories: $categories,
            colors: $colors,
            sizes: $sizes,
        );
    }

    private function createCategories(): array
    {
        $categories = [
            [
                'slug' => 'men',
                'ru' => 'Для мужчин',
                'uz' => 'Erkaklar uchun',
                'en' => 'For men',
            ],
            [
                'slug' => 'women',
                'ru' => 'Для женщин',
                'uz' => 'Ayollar uchun',
                'en' => 'For women',
            ],
            [
                'slug' => 'children',
                'ru' => 'Для детей',
                'uz' => 'Bolalar uchun',
                'en' => 'For children',
            ],
            [
                'slug' => 'sport',
                'ru' => 'Для спорта',
                'uz' => 'Sport uchun',
                'en' => 'For sport',
            ],
            [
                'slug' => 'beach',
                'ru' => 'Для пляжа',
                'uz' => 'Plyaj uchun',
                'en' => 'For beach',
            ],
        ];

        $result = [];

        foreach ($categories as $sortOrder => $data) {
            $category = Category::create([
                'slug' => $data['slug'],
                'is_active' => true,
                'sort_order' => $sortOrder,
            ]);

            foreach (['ru', 'uz', 'en'] as $locale) {
                $category->translations()->create([
                    'locale' => $locale,
                    'name' => $data[$locale],
                    'description' => null,
                ]);
            }

            $result[] = $category;
        }

        return $result;
    }

    private function createColors(): array
    {
        $colors = [
            [
                'slug' => 'black',
                'hex' => '#171717',
                'ru' => 'Чёрный',
                'uz' => 'Qora',
                'en' => 'Black',
            ],
            [
                'slug' => 'blue',
                'hex' => '#2878C8',
                'ru' => 'Синий',
                'uz' => 'Ko‘k',
                'en' => 'Blue',
            ],
            [
                'slug' => 'turquoise',
                'hex' => '#35B9B0',
                'ru' => 'Бирюзовый',
                'uz' => 'Feruza',
                'en' => 'Turquoise',
            ],
            [
                'slug' => 'pink',
                'hex' => '#E98CA8',
                'ru' => 'Розовый',
                'uz' => 'Pushti',
                'en' => 'Pink',
            ],
            [
                'slug' => 'gray',
                'hex' => '#8B8B8B',
                'ru' => 'Серый',
                'uz' => 'Kulrang',
                'en' => 'Gray',
            ],
            [
                'slug' => 'yellow',
                'hex' => '#E8C63C',
                'ru' => 'Жёлтый',
                'uz' => 'Sariq',
                'en' => 'Yellow',
            ],
        ];

        $result = [];

        foreach ($colors as $sortOrder => $data) {
            $color = ProductColor::create([
                'slug' => $data['slug'],
                'hex' => $data['hex'],
                'is_active' => true,
                'sort_order' => $sortOrder,
            ]);

            foreach (['ru', 'uz', 'en'] as $locale) {
                $color->translations()->create([
                    'locale' => $locale,
                    'name' => $data[$locale],
                ]);
            }

            $result[] = $color;
        }

        return $result;
    }

    private function createSizes(): array
    {
        $result = [];

        foreach (range(36, 45) as $sortOrder => $size) {
            $result[] = ProductSize::create([
                'name' => (string) $size,
                'is_active' => true,
                'sort_order' => $sortOrder,
            ]);
        }

        return $result;
    }

    private function createProducts(
        array $categories,
        array $colors,
        array $sizes,
    ): void {
        $products = [
            [
                'men',
                'Аквашузы мужские Ocean',
                'Мужские аквашузы для пляжа, бассейна и активного отдыха.',
            ],
            [
                'men',
                'Аквашузы мужские Sport',
                'Лёгкие аквашузы для спорта и тренировок.',
            ],
            [
                'men',
                'Аквашузы мужские Wave',
                'Удобная модель с гибкой подошвой.',
            ],
            [
                'women',
                'Аквашузы женские Aqua',
                'Лёгкие женские аквашузы для воды и пляжа.',
            ],
            [
                'women',
                'Аквашузы женские Wave',
                'Стильная модель для отдыха у воды.',
            ],
            [
                'women',
                'Аквашузы женские Sport',
                'Комфортная модель для активного отдыха.',
            ],
            [
                'children',
                'Детские аквашузы Ocean',
                'Удобные аквашузы для детей.',
            ],
            [
                'children',
                'Детские аквашузы Beach',
                'Защита ног ребёнка на пляже.',
            ],
            [
                'children',
                'Детские аквашузы Aqua',
                'Лёгкая модель для бассейна и моря.',
            ],
            [
                'sport',
                'Аквашузы Fitness',
                'Модель для фитнеса, йоги и тренировок.',
            ],
            [
                'sport',
                'Аквашузы Active',
                'Надёжная фиксация и комфорт при движении.',
            ],
            [
                'beach',
                'Аквашузы Beach',
                'Удобная модель для пляжа и моря.',
            ],
        ];

        foreach (
            $products as $index => [$categorySlug, $name, $description]
        ) {
            $category = collect($categories)
                ->first(
                    fn (Category $category) => $category->slug === $categorySlug
                );

            if (! $category) {
                continue;
            }

            $product = Product::create([
                'category_id' => $category->id,
                'slug' => Str::slug($name).'-'.($index + 1),
                'is_active' => true,
                'sort_order' => $index,
            ]);

            $product->translations()->createMany([
                [
                    'locale' => 'ru',
                    'name' => $name,
                    'short_description' => $description,
                    'description' => "<p>{$description}</p>",
                    'characteristics' => <<<'HTML'
<ul>
    <li><strong>Материал:</strong> эластичный текстиль</li>
    <li><strong>Подошва:</strong> гибкая резиновая</li>
    <li><strong>Назначение:</strong> пляж, бассейн, море</li>
    <li><strong>Особенности:</strong> быстро сохнут</li>
</ul>
HTML,
                ],
                [
                    'locale' => 'uz',
                    'name' => $name.' UZ',
                    'short_description' => $description,
                    'description' => "<p>{$description}</p>",
                    'characteristics' => <<<'HTML'
<ul>
    <li><strong>Material:</strong> elastik to‘qimachilik</li>
    <li><strong>Tovon:</strong> egiluvchan rezina</li>
    <li><strong>Maqsad:</strong> plyaj, basseyn, dengiz</li>
    <li><strong>Xususiyatlari:</strong> tez quriydi</li>
</ul>
HTML,
                ],
                [
                    'locale' => 'en',
                    'name' => $name.' EN',
                    'short_description' => $description,
                    'description' => "<p>{$description}</p>",
                    'characteristics' => <<<'HTML'
<ul>
    <li><strong>Material:</strong> elastic textile</li>
    <li><strong>Sole:</strong> flexible rubber</li>
    <li><strong>Purpose:</strong> beach, pool, sea</li>
    <li><strong>Features:</strong> quick drying</li>
</ul>
HTML,
                ],
            ]);

            $this->createPrices(
                product: $product,
                index: $index,
            );

            $this->createDemoMedia(
                product: $product,
                index: $index,
            );

            $this->createVariants(
                product: $product,
                colors: $colors,
                sizes: $sizes,
                productIndex: $index,
            );
        }
    }

    private function createPrices(
        Product $product,
        int $index,
    ): void {
        $price = 189000 + ($index * 10000);

        ProductPrice::create([
            'product_id' => $product->id,
            'min_quantity' => 1,
            'max_quantity' => 10,
            'price' => $price,
            'sale_price' => null,
            'is_active' => true,
            'sort_order' => 0,
        ]);

        ProductPrice::create([
            'product_id' => $product->id,
            'min_quantity' => 11,
            'max_quantity' => null,
            'price' => $price - 20000,
            'sale_price' => null,
            'is_active' => true,
            'sort_order' => 1,
        ]);
    }

    private function createMedia(
        Product $product,
        int $index,
    ): void {
        ProductMedia::create([
            'product_id' => $product->id,
            'type' => 'image',
            'path' => 'products/demo/product-'.(($index % 8) + 1).'.jpg',
            'sort_order' => 0,
            'is_main' => true,
        ]);

        ProductMedia::create([
            'product_id' => $product->id,
            'type' => 'image',
            'path' => 'products/demo/product-'.(($index % 8) + 1).'-2.jpg',
            'sort_order' => 1,
            'is_main' => false,
        ]);
    }

    private function createVariants(
        Product $product,
        array $colors,
        array $sizes,
        int $productIndex,
    ): void {
        $color = $colors[$productIndex % count($colors)];

        foreach (array_slice($sizes, 0, 5) as $sizeIndex => $size) {
            ProductVariant::create([
                'product_id' => $product->id,
                'product_color_id' => $color->id,
                'product_size_id' => $size->id,
                'sku' => 'AQ-'.str_pad(
                    (string) ($product->id * 100 + $sizeIndex + 1),
                    5,
                    '0',
                    STR_PAD_LEFT
                ),
                'stock' => 10 + ($sizeIndex * 5),
                'is_active' => true,
                'sort_order' => $sizeIndex,
            ]);
        }
    }

    private function createDemoMedia(
        Product $product,
        int $index,
    ): void {
        $images = [
            'products/1/blue-1.png',
            'products/1/pink-1.png',
            'products/1/gray-1.png',
        ];

        ProductMedia::create([
            'product_id' => $product->id,
            'product_color_id' => null,
            'type' => 'image',
            'path' => $images[$index % count($images)],
            'sort_order' => 0,
            'is_main' => true,
        ]);
    }

    private function createRealMedia(
        Product $product,
        array $colors,
    ): void {
        $blue = collect($colors)
            ->first(fn ($color) => $color->slug === 'blue');

        $pink = collect($colors)
            ->first(fn ($color) => $color->slug === 'pink');

        $gray = collect($colors)
            ->first(fn ($color) => $color->slug === 'gray');

        $media = [
            [
                'color' => $blue,
                'path' => 'products/1/blue-1.png',
            ],
            [
                'color' => $blue,
                'path' => 'products/1/blue-2.png',
            ],
            [
                'color' => $blue,
                'path' => 'products/1/blue-3.png',
            ],
            [
                'color' => $pink,
                'path' => 'products/1/pink-1.png',
            ],
            [
                'color' => $pink,
                'path' => 'products/1/pink-2.png',
            ],
            [
                'color' => $gray,
                'path' => 'products/1/gray-1.png',
            ],
            [
                'color' => $gray,
                'path' => 'products/1/gray-2.png',
            ],
            [
                'color' => $gray,
                'path' => 'products/1/gray-3.png',
            ],
        ];

        foreach ($media as $sortOrder => $item) {
            ProductMedia::create([
                'product_id' => $product->id,
                'product_color_id' => $item['color']->id,
                'type' => 'image',
                'path' => $item['path'],
                'sort_order' => $sortOrder,
                'is_main' => $sortOrder === 0,
            ]);
        }
    }
}
