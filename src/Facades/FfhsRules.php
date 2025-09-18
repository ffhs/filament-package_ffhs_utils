<?php

namespace Ffhs\FfhsUtils\Facades;

use Ffhs\FfhsUtils\Contracts\Rules\EventType;
use Ffhs\FfhsUtils\Contracts\Rules\TriggerType;
use Illuminate\Support\Facades\Facade;

/**
 * @see \Ffhs\FfhsUtils\Rules\FfhsRules
 * @method static mixed config(string $key, mixed $default = null)
 * @method static EventType getEventTypeFromIdentifier(string $type)
 * @method static TriggerType getTriggerTypeFromIdentifier(string $type)
 * @method static array<EventType> getEventTypes()
 * @method static array<TriggerType> getTriggerTypes()
 *
 */
class FfhsRules extends Facade
{

    protected static function getFacadeAccessor(): string
    {
        return \Ffhs\FfhsUtils\Rules\FfhsRules::class;
    }
}
