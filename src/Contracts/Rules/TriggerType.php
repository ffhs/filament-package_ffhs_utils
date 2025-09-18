<?php

namespace Ffhs\FfhsUtils\Contracts\Rules;

use Ffhs\FfhsUtils\Contracts\Type;

interface TriggerType extends Type
{
    public function isTrigger(array $arguments, mixed &$target, EmbedRuleTrigger $trigger): bool;

    public function getConfigurationSchema(): array;
}
