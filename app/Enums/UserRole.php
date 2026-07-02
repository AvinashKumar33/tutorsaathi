<?php

namespace App\Enums;

enum UserRole: string
{
    case Student = 'student';
    case Tutor = 'tutor';
    case Admin = 'admin';

    public function label(): string
    {
        return match ($this) {
            self::Student => 'Student / Parent',
            self::Tutor => 'Tutor',
            self::Admin => 'Admin',
        };
    }
}
