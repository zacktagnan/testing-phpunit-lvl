<?php

namespace App\Enums;

use App\Traits\EnumHelpers;

enum UserRole: string
{
    use EnumHelpers;

    case SUPER_ADMIN = 'super_admin';
    case ADMIN = 'admin';
    case EDITOR = 'editor';
    case BASIC = 'basic';

    // ¡¡ATENCIÓN!!
    // No está permitido el uso de propiedades estáticas en enums
    // protected static string $default = 'BASIC';
    // Pero si se permite el uso de constantes
    public const DEFAULT = self::BASIC;
}
