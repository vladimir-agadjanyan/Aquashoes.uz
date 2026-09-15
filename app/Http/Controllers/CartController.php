<?php

namespace App\Http\Controllers;

use App\DTO\Cart\AddCartItemData;
use App\DTO\Cart\UpdateCartItemData;
use App\Http\Requests\Cart\AddCartItemRequest;
use App\Models\CartItem;
use App\Services\Cart\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(
        private readonly CartService $cartService,
    ) {}

    public function index(Request $request): View
    {
        $cart = $this->cartService->getCart($request->user()->id);

        return view('pages.cart.index', compact('cart'));
    }

    public function store(AddCartItemRequest $request): RedirectResponse
    {
        $data = new AddCartItemData(
            productVariantId: $request->integer('product_variant_id'),
            quantity: $request->integer('quantity'),
        );

        $this->cartService->addItem(
            $request->user()->id,
            $data,
        );

        return back()->with(
            'success',
            'Товар добавлен в корзину.'
        );
    }

}