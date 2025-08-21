<?php

namespace App\Core\User\Application\Command\ActivateUser;

class ActivateUserCommand
{
    public function __construct(
        public readonly string $email,
        public readonly bool $isActive
    ) {
    }
}
