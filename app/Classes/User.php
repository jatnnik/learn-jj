<?php

declare(strict_types=1);

namespace App\Classes;

final class User
{
    public readonly string $uid;

    public function __construct(
        public protected(set) string $firstName,
        public protected(set) string $lastName,
        public protected(set) string $email,
    ) {
        $this->uid = uniqid('user_');
    }
}
