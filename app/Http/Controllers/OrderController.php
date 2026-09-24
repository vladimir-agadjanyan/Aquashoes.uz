<?php

namespace App\Http\Controllers;

use App\DTO\Order\CreateOrderData;
use App\Http\Requests\Order\CreateOrderRequest;
use App\Services\Cart\CartService;
use App\Services\Order\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderService $orderService,
        private readonly CartService $cartService,
    ) {}

    public function index(Request $request): View
    {
        $orders = $this->orderService->getUserOrders(
            $request->user()->id,
        );

        return view('pages.order.index', [
            'orders' => $orders,
        ]);
    }

    public function create(Request $request): View
    {
        $cart = $this->cartService->getCartViewData(
            $request->user()->id,
        );

        return view('pages.order.checkout', [
            'cart' => $cart,
            'user' => $request->user(),
        ]);
    }

    public function show(Request $request, string $orderNumber): View
    {
        $data = $this->orderService->getUserOrder(
            $request->user()->id,
            $orderNumber,
        );

        return view('pages.order.show', [
            'data' => $data,
        ]);
    }

    public function store(CreateOrderRequest $request): RedirectResponse
    {
        $order = $this->orderService->create(
            new CreateOrderData(
                userId: $request->user()->id,
                customerName: $request->validated('customer_name'),
                customerPhone: $request->validated('customer_phone'),
                customerEmail: $request->validated('customer_email'),
                deliveryMethod: $request->validated('delivery_method'),
                deliveryAddress: $request->validated('delivery_address'),
                paymentMethod: $request->validated('payment_method'),
                comment: $request->validated('comment'),
            )
        );

        return redirect()
            ->route('orders.success', $order->order_number)
            ->with('success', 'Заказ успешно оформлен.');
    }

    public function success(string $orderNumber): View
    {
        $order = $this->orderService->findByOrderNumber(
            $orderNumber,
        );

        abort_unless(
            $order->user_id === request()->user()->id,
            404,
        );

        return view('pages.order.success', [
            'order' => $order,
        ]);
    }
}
