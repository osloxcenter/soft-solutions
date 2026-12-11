<?php

namespace App\Enums;

enum UserRole: string
{
    case User = 'user';
    case Manager = 'manager';
    case Admin = 'admin';

    public function canManageCatalog(): bool
    {
        return in_array($this, [self::Admin, self::Manager], true);
    }

    public function isAdmin(): bool
    {
        return $this === self::Admin;
    }
}