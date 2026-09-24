<?php

namespace App\Services\Auth;

use App\DTO\Auth\LoginData;
use App\DTO\Auth\RegisterData;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function register(RegisterData $data): User
    {
        $customerRole = Role::query()
            ->where('name', 'customer')
            ->firstOrFail();

        $user = User::create([
            'name' => $data->name,
            'email' => $data->email,
            'phone' => $data->phone,
            'password' => Hash::make($data->password),
            'role_id' => $customerRole->id,
        ]);

        Auth::login($user);

        return $user;
    }

    public function login(LoginData $data): bool
    {
        return Auth::attempt([
            'email' => $data->email,
            'password' => $data->password,
        ]);
    }
}
