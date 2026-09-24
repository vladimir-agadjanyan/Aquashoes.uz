<?php

namespace App\DTO\User;

final readonly class UpdateProfileData
{
    public function __construct(
        public string $name,
        public string $phone,
        public string $email,
    ) {}
}
