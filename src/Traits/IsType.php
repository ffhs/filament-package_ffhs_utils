<?php

namespace Ffhs\FfhsUtils\Traits;

use Ffhs\FfhsUtils\Contracts\Type;
use Illuminate\Support\Collection;


/** @phpstan-ignore trait.unused */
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

    public static function getTypeIdentifierNameList(): array
    {
        return once(function () {
            $list = [];
            foreach (static::getTypeListConfig() as $typeClass) {
                /** @var Type $typeClass */
                $list[$typeClass::identifier()] = $typeClass::displayname();
            }
            return $list;
        });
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


    /**
     * @return array<string, class-string<static>>
     */
    public static function getAllTypes(): array
    {
        return once(static function (): array {
            $allTypes = static::getTypeListConfig();
            $output = [];

            foreach ($allTypes as $type) {
                $output[$type::identifier()] = $type;
            }

            return $output;
        });
    }
}
