<?php

namespace Ffhs\FfhsUtils\Rules;

use Ffhs\FfhsUtils\Contracts\Rules\EventType;
use Ffhs\FfhsUtils\Contracts\Rules\TriggerType;

class FfhsRules
{
    public function getEventTypeFromIdentifier(string $identifier): ?EventType
    {
        return $this->getEventTypes()[$identifier] ?? null;
    }

    public function getTriggerTypeFromIdentifier(string $identifier): ?TriggerType
    {
        return $this->getTriggerTypes()[$identifier] ?? null;
    }

    public function config(string $key, mixed $default = null): mixed
    {
        return config('ffhs-rules.' . $key, $default);
    }

    /**
     * @return array<TriggerType>
     */
    public function getTriggerTypes(): array
    {
        return once(function (): array {
            $types = [];
            foreach ($this->config('rules.rule_triggers') as $type) {
                /**@var class-string<TriggerType> $type */
                $types[$type::identifier()] = $type::make();
            }
            return $types;
        });
    }

    /**
     * @return array<EventType>
     */
    public function getEventTypes(): array
    {
        return once(function (): array {
            $types = [];
            foreach ($this->config('rules.rule_events') as $type) {
                /**@var class-string<EventType> $type */
                $types[$type::identifier()] = $type::make();
            }
            return $types;
        });
    }
}
