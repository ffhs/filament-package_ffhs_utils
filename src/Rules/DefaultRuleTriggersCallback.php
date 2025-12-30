<?php

namespace Ffhs\FfhsUtils\Rules;

use Ffhs\FfhsUtils\Contracts\Rules\EmbedRule;
use Ffhs\FfhsUtils\Contracts\Rules\EmbedRuleTrigger;
use Ffhs\FfhsUtils\Contracts\Rules\RuleTriggersCallback;

class DefaultRuleTriggersCallback implements RuleTriggersCallback
{
    public function __construct(protected EmbedRule $rule, protected mixed $target, protected array $arguments)
    {
    }


    public function __invoke($extraArguments = []): bool
    {
        $argumentsFinal = array_merge($this->arguments, $extraArguments);
        $triggers = $this->rule->getTriggers()->sortBy('order');
        $isOrMode = $this->rule->isOrTriggers();


//        if ($triggers->map(fn(EmbedRuleTrigger $trigger) => $trigger->getType()->identifier())->filter(fn($type
//        ) => 'infolist_view')) {
////            dump($this->target);
//        }


        foreach ($triggers as $trigger) {
            /**@var EmbedRuleTrigger $trigger */
            $triggered = $trigger
                ->getType()
                ->isTrigger($argumentsFinal, $this->target, $trigger);

            if ($trigger->isInverted()) {
                $triggered = !$triggered;
            }

            //OR
            if ($isOrMode && $triggered) {
                return true;
            }

            //AND Wenn nicht oder und nicht getriggert dann falsch
            if (!$isOrMode && !$triggered) {
                return false;
            }
        }

        return !$isOrMode;
    }
}
