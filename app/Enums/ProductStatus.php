<?php

namespace App\Enums;

use App\Traits\EnumHelpers;

enum ProductStatus: string
{
    use EnumHelpers;

    case AVAILABLE = 'available';
    case UNAVAILABLE = 'unavailable';

    // ¡¡ATENCIÓN!!
    // No está permitido el uso de propiedades estáticas en enums
    // protected static string $default = 'AVAILABLE';
    // Pero si se permite el uso de constantes
    public const DEFAULT = self::AVAILABLE;
}
