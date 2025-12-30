<?php

namespace Ffhs\FfhsUtils\Models;

use Ffhs\FfhsUtils\Contracts\Rules\EmbedRuleTrigger;
use Ffhs\FfhsUtils\Contracts\Rules\TriggerType;
use Ffhs\FfhsUtils\Facades\FfhsRules;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 *
 *
 * @property int $id
 * @property bool $is_inverted
 * @property int $order
 * @property string $type
 * @property array<array-key, mixed>|null $data
 * @property int $rule_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read string $cache_key_for
 * @property-read Rule $rule
 * @method static Builder<static>|RuleTrigger newModelQuery()
 * @method static Builder<static>|RuleTrigger newQuery()
 * @method static Builder<static>|RuleTrigger query()
 * @method static Builder<static>|RuleTrigger whereCreatedAt($value)
 * @method static Builder<static>|RuleTrigger whereData($value)
 * @method static Builder<static>|RuleTrigger whereId($value)
 * @method static Builder<static>|RuleTrigger whereIsInverted($value)
 * @method static Builder<static>|RuleTrigger whereOrder($value)
 * @method static Builder<static>|RuleTrigger whereRuleId($value)
 * @method static Builder<static>|RuleTrigger whereType($value)
 * @method static Builder<static>|RuleTrigger whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class RuleTrigger extends Model implements EmbedRuleTrigger
{
    protected $fillable = [
        'rule_id',
        'is_inverted',
        'order',
        'type',
        'data',
    ];

    protected $casts = [
        'data' => 'array',
    ];

    public function rule(): BelongsTo
    {
        return $this->belongsTo(Rule::class);
    }

    public function getType(): TriggerType
    {
        return FfhsRules::getTriggerTypeFromIdentifier($this->type);
    }

    public function getRule(): Rule
    {
        return $this->rule;
    }

    public function isInverted(): bool
    {
        return $this->is_inverted;
    }
}
