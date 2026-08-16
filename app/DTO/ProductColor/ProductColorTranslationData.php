<?php

namespace App\DTO\ProductColor;

final readonly class ProductColorTranslationData
{
    public function __construct(
        public string $locale,
        public string $name,
    ) {}
}
