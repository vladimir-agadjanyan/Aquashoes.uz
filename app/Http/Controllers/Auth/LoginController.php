<?php

namespace App\Http\Controllers\Auth;

use App\DTO\Auth\LoginData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\Auth\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function __construct(
        private readonly AuthService $authService,
    ) {}

    public function create(): View
    {
        return view('pages.auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $data = new LoginData(
            email: $request->string('email')->toString(),
            password: $request->string('password')->toString(),
        );

        $authenticated = $this->authService->login($data);

        if (! $authenticated) {
            return back()
                ->withErrors(['email' => 'Указанные данные для входа неверны.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()
            ->route('products.index')
            ->with('success', 'Вы успешно вошли в систему.');
    }
}
