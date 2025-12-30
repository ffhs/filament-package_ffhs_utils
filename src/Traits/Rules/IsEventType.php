<?php

namespace Ffhs\FfhsUtils\Traits\Rules;


use BackedEnum;
use Ffhs\FfhsUtils\Contracts\Rules\EmbedRuleEvent;
use Ffhs\FfhsUtils\Facades\FfhsRules;
use Ffhs\FfhsUtils\Traits\HasStaticMake;
use Illuminate\Support\Str;

/**
 * @property static|string $identifier
 * @phpstan-ignore trait.unused
 */
trait IsEventType
{
    use HasStaticMake;

    public static function identifier(): string
    {
        return static::$identifier;
    }

    public static function getTypeFromIdentifier(string $identifier): ?static
    {
        return FfhsRules::getEventTypeFromIdentifier($identifier);
    }

    public static function getAllTypes(): array
    {
        return FfhsRules::getEventTypes();
    }

    public function handle(
        string|BackedEnum $action,
        EmbedRuleEvent $ruleEvent,
        mixed &$target,
        array $arguments = [],
    ): mixed {
        if ($action instanceof BackedEnum) {
            $action = $action->value;
        }

        $action = Str::studly($action);
        $handleMethode = 'handle' . $action;

        if (!method_exists($this, $handleMethode)) {
            return $target;
        }

        $triggerCallback = $ruleEvent->getRule()->getTriggersCallback($target, $arguments);

        if (!$triggerCallback($arguments)) {
            return $target;
        }

        return $this->$handleMethode($ruleEvent, $target, $arguments);
    }
}
