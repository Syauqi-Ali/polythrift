<?php

namespace App\Enums;

enum UserLevelEnum: string
{
    case ADMIN = 'admin';
    case USER = 'user';
    case TOKO = 'toko';

    public function label(): string
    {
        return match ($this) {
            UserLevelEnum::ADMIN => 'Admin',
            UserLevelEnum::USER => 'Pengguna',
            UserLevelEnum::TOKO => 'Pengelola Toko',
        };
    }

    public function color(): string
    {
        return match ($this) {
            UserLevelEnum::ADMIN => 'primary',
            UserLevelEnum::USER => 'info',
            UserLevelEnum::TOKO => 'warning',
        };
    }
}
