<?php

namespace Ffhs\FfhsUtils\Contracts\Rules;

use BackedEnum;
use Ffhs\FfhsUtils\Contracts\Type;

interface EventType extends Type
{
    public function handle(
        string|BackedEnum $action,
        EmbedRule $rule,
        mixed &$target,
        array $arguments = [],
    ): mixed;

    public function getConfigurationSchema(): array;
}
