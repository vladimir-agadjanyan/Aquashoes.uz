<?php

namespace App\Http\Controllers;

use App\DTO\Review\CreateReviewData;
use App\Http\Requests\Review\CreateReviewRequest;
use App\Models\Product;
use App\Services\Review\ReviewService;
use Illuminate\Http\RedirectResponse;

class ReviewController extends Controller
{
    public function __construct(private readonly ReviewService $reviewService)
    {}

    public function store(CreateReviewRequest $request, Product $product): RedirectResponse
    {
        $data = new CreateReviewData(
            productId: $product->id,
            userId: $request->user()->id,
            rating: $request->integer('rating'),
            text: $request->string('text')->toString(),
        );

        $this->reviewService->create($data);

        return back()->with(
            'success',
            'Ваш отзыв отправлен на модерацию.'
        );
    }
}
