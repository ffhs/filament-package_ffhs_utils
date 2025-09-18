<?php

namespace Ffhs\FfhsUtils\Traits\Rules;


use BackedEnum;
use Ffhs\FfhsUtils\Contracts\Rules\EmbedRule;
use Ffhs\FfhsUtils\Facades\FfhsRules;
use Ffhs\FfhsUtils\Traits\HasStaticMake;
use Illuminate\Support\Str;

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
        EmbedRule $rule,
        mixed &$target,
        array $arguments = [],
    ): mixed {

        $triggerCallback = $rule->getTriggersCallback($target, $arguments);

        if (!$triggerCallback($arguments)) {
            return $target;
        }

        if ($action instanceof BackedEnum) {
            $action = $action->value;
        }
        $action = Str::studly($action);
        $handleMethode = 'handle' . $action;
        if (!method_exists($this, $handleMethode)) {
            return $target;
        }

        return $this->$handleMethode($rule, $target, $arguments);
    }
}
