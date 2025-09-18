<?php

namespace Ffhs\FfhsUtils\Models;

use Ffhs\FfhsUtils\Contracts\Rules\EmbedRule;
use Ffhs\FfhsUtils\Contracts\Rules\RuleTriggersCallback;
use Ffhs\FfhsUtils\Facades\FfhsUtils;
use Ffhs\FfhsUtils\Rules\DefaultRuleTriggersCallback;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $is_or_mode
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read string $cache_key_for
 * @property-read Collection<int, RuleEvent> $ruleEvents
 * @property-read int|null $rule_events_count
 * @property-read Collection<int, RuleTrigger> $ruleTriggers
 * @property-read int|null $rule_triggers_count
 * @method static Builder<static>|Rule newModelQuery()
 * @method static Builder<static>|Rule newQuery()
 * @method static Builder<static>|Rule query()
 * @method static Builder<static>|Rule whereCreatedAt($value)
 * @method static Builder<static>|Rule whereId($value)
 * @method static Builder<static>|Rule whereIsOrMode($value)
 * @method static Builder<static>|Rule whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Rule extends Model implements EmbedRule
{
    protected $fillable = [
        'is_or_mode',
    ];
    protected ?DefaultRuleTriggersCallback $triggerCallback = null;

    public static function __(...$args): string
    {
        return FfhsUtils::__('models.rule.' . implode('.', $args));
    }

    public function handle(string|\BackedEnum $action, array $arguments, mixed $target): mixed
    {
        $events = $this->ruleEvents;
        $events = $events->sortBy('order');

        foreach ($events as $event) {
            /**@var RuleEvent $event */
            $targetResult = $event
                ->getType()
                ->handle($action, $event, $target, $arguments);

            if (!is_null($targetResult)) {
                $target = $targetResult;
            }
        }

        return $target;
    }

    public function getTriggersCallback(mixed $target, array $arguments): RuleTriggersCallback
    {
        if ($this->triggerCallback) {
            return $this->triggerCallback;
        }
        
        return $this->triggerCallback = new DefaultRuleTriggersCallback($this, $target, $arguments);
    }

    public function ruleTriggers(): HasMany
    {
        return $this->hasMany(RuleTrigger::class);
    }

    public function ruleEvents(): HasMany
    {
        return $this->hasMany(RuleEvent::class);
    }

    public function isOrTriggers(): bool
    {
        return $this->is_or_mode;
    }

    public function getTriggers(): \Illuminate\Support\Collection
    {
        return $this->ruleTriggers;
    }

    public function getEvents(): \Illuminate\Support\Collection
    {
        return $this->ruleTriggers;
    }
}
