<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Dekan = 'dekan';
    case ZamDekan = 'zam_dekan';
    case Kurator = 'kurator';
    case Teacher = 'teacher';
    case Student = 'student';
    case User = 'user';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrator',
            self::Dekan => 'Dekan',
            self::ZamDekan => 'Dekan o\'rinbosari',
            self::Kurator => 'Kurator',
            self::Teacher => 'O\'qituvchi',
            self::Student => 'Talaba',
            self::User => 'Foydalanuvchi',
        };
    }
}
