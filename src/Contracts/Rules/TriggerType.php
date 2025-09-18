<?php

namespace Ffhs\FfhsUtils\Contracts\Rules;

use Ffhs\FfhsUtils\Contracts\Type;
use Ffhs\FfhsUtilsModels\Rules\RuleTrigger;

interface TriggerType extends Type
{
    public function isTrigger(array $arguments, mixed &$target, RuleTrigger $rule): bool;

    public function getDisplayName(): string;

    public function getFormSchema(): array;
}
