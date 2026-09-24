<?php

namespace App\Http\Controllers;

use App\DTO\User\UpdateProfileData;
use App\Http\Requests\Account\UpdateProfileRequest;
use App\Services\Account\ProfileService;
use App\Services\Order\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function __construct(
        private readonly OrderService $orderService,
        private readonly ProfileService $profileService,
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();

        $orders = $this->orderService->getUserOrders(
            $user->id,
            5,
        );

        $ordersCount = $this->orderService->getUserOrdersCount(
            $user->id,
        );

        return view('pages.account.index', [
            'user' => $user,
            'orders' => $orders,
            'ordersCount' => $ordersCount,
        ]);
    }

    public function profile(Request $request): View
    {
        return view('pages.account.profile', [
            'user' => $request->user(),
        ]);
    }

    public function updateProfile(UpdateProfileRequest $request): RedirectResponse
    {
        $user = $request->user();

        $this->profileService->update(
            $user,
            new UpdateProfileData(
                name: $request->validated('name'),
                phone: $request->validated('phone'),
                email: $request->validated('email'),
            ),
        );

        return redirect()
            ->route('account.profile')
            ->with('success', 'Профиль успешно обновлён.');
    }
}
