<?php

namespace App\Modules\Identity\Domain\Enums;

enum UserRole: string
{
    case Customer = 'customer';
    case Agent = 'agent';
    case Admin = 'admin';
    case Owner = 'owner';

    public function defaultRedirectRoute(): string
    {
        return match ($this) {
            self::Admin, self::Owner => '/admin',
            self::Customer, self::Agent => '/',
        };
    }
}
