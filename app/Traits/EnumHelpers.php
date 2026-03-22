<?php

namespace App\Traits;

trait EnumHelpers
{
    // public static function default(): self
    // {
    //     // $default = static::$default ?? null;
    //     $default = constant(static::class . '::DEFAULT');

    //     if (!in_array($default, array_column(self::cases(), 'name'), true)) {
    //         throw new \UnexpectedValueException("Invalid default value '$default' in enum " . static::class);
    //     }

    //     return constant(static::class . '::' . $default);
    // }
    /**
     * @return static
     * @throws \LogicException Si la constante DEFAULT no está definida en el enum.
     */
    public static function default(): self
    {
        $class = static::class;

        if (!defined("$class::DEFAULT")) {
            throw new \LogicException("Missing DEFAULT constant in enum $class");
        }

        return constant("$class::DEFAULT");
    }

    /**
     * Get all values as an array for migration
     */
    public static function forMigration(): array
    {
        return collect(self::cases())
            // ->map(function ($enum) {
            //     return $enum->value;
            // })
            // o
            ->map(fn($enum) => $enum->value)
            // ->values() // Este VALUES no es necesario
            ->toArray();
    }
}
