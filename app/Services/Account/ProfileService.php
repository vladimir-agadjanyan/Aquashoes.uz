<?php

namespace App\Services\Account;

use App\DTO\User\UpdateProfileData;
use App\Models\User;
use App\Repositories\UserRepository;

class ProfileService
{
    public function __construct(
        private readonly UserRepository $userRepository,
    ) {}

    public function update(User $user, UpdateProfileData $data): User
    {
        return $this->userRepository->update(
            $user,
            [
                'name' => $data->name,
                'phone' => $data->phone,
                'email' => $data->email,
            ],
        );
    }
}
