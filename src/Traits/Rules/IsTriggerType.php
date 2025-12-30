<?php

namespace Ffhs\FfhsUtils\Traits\Rules;

use Ffhs\FfhsUtils\Facades\FfhsRules;
use Ffhs\FfhsUtils\Traits\HasStaticMake;

/**
 * @phpstan-ignore trait.unused
 */
trait IsTriggerType
{
    use HasStaticMake;

    public static function identifier(): string
    {
        return static::$identifier;
    }

    public static function getTypeFromIdentifier(string $identifier): ?static
    {
        return FfhsRules::getTriggerTypeFromIdentifier($identifier);
    }

    public static function getAllTypes(): array
    {
        return FfhsRules::getTriggerTypes();
    }
}
