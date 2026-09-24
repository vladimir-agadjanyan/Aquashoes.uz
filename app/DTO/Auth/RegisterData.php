<?php

namespace App\DTO\Auth;

readonly class RegisterData
{
    public function __construct(
        public string $name,
        public string $email,
        public string $phone,
        public string $password,
    ) {}
}
