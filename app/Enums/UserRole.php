<?php

namespace App\Enums;

enum UserRole: string
{
    case Citizen = 'citizen';
    case Cs = 'cs';
    case Agency = 'agency';
    case SuperAdmin = 'super_admin';

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_map(static fn (self $role): string => $role->value, self::cases());
    }

    /**
     * @return list<string>
     */
    public static function staffValues(): array
    {
        return [
            self::SuperAdmin->value,
            self::Cs->value,
            self::Agency->value,
        ];
    }

    public function label(?string $agencyName = null): string
    {
        return match ($this) {
            self::SuperAdmin => 'Super Admin',
            self::Cs => 'CS / Moderator',
            self::Agency => $agencyName ?: 'Instansi Pengawas',
            self::Citizen => 'Warga',
        };
    }
}
