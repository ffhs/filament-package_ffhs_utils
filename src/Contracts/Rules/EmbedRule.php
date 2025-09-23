<?php

namespace Ffhs\FfhsUtils\Contracts\Rules;

use Illuminate\Support\Collection;

interface EmbedRule
{
    public function isOrTriggers(): bool;

    public function getTriggers(): Collection;

    public function getEvents(): Collection;

    public function handle(string|\BackedEnum $action, array $arguments, mixed $target): mixed;

    public function getTriggersCallback(mixed $target, array $arguments): RuleTriggersCallback;
}
