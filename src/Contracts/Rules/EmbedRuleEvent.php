<?php

namespace Ffhs\FfhsUtils\Contracts\Rules;

interface EmbedRuleEvent
{
    public function getRule(): EmbedRule;
}
