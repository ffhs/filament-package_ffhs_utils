<?php

namespace Ffhs\FfhsUtils\Contracts\Rules;

interface EmbedRuleTrigger
{
    public function getType(): TriggerType;

    public function getRule(): EmbedRule;

    public function isInverted(): bool;

}
