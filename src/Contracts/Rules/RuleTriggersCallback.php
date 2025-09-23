<?php

namespace Ffhs\FfhsUtils\Contracts\Rules;

interface RuleTriggersCallback
{
    public function __invoke($extraArguments = []): bool;
}
