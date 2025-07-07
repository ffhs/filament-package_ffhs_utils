<?php

namespace Ffhs\FfhsUtils\Traits;

use Illuminate\Support\Collection;

trait IsType
{
    use HasStaticMake;

    public static function getTypeFromIdentifier(string $identifier): ?static
    {
        $class = static::getTypeClassFromIdentifier($identifier);

        if (is_null($class)) {
            return null;
        }

        return static::getTypeClassFromIdentifier($identifier)::make();
    }

    public static function getTypeClassFromIdentifier(string $identifier): ?string
    {
        /** @var Collection $allTypes
         */
        $allTypes = once(function () {
            return collect(static::getTypeListConfig())
                ->keyBy(fn($class) => $class::identifier());
        });

        return $allTypes->get($identifier);
    }

    abstract public static function getTypeListConfig(): array;


    public static function getAllTypes(): ?array
    {
        $allTypes = static::getTypeListConfig();
        $output = [];

        foreach ($allTypes as $type) {
            $output[$type::identifier()] = $type;
        }

        return $output;
    }
}
