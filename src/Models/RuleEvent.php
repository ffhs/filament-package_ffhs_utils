<?php

namespace Ffhs\FfhsUtils\Models;

use Eloquent;
use Ffhs\FfhsUtils\Contracts\Rules\EmbedRuleEvent;
use Ffhs\FfhsUtils\Contracts\Rules\EventType;
use Ffhs\FfhsUtils\Facades\FfhsRules;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $order
 * @property string $type
 * @property array<array-key, mixed>|null $data
 * @property int $rule_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read string $cache_key_for
 * @property-read Rule $rule
 * @method static Builder<static>|RuleEvent newModelQuery()
 * @method static Builder<static>|RuleEvent newQuery()
 * @method static Builder<static>|RuleEvent query()
 * @method static Builder<static>|RuleEvent whereCreatedAt($value)
 * @method static Builder<static>|RuleEvent whereData($value)
 * @method static Builder<static>|RuleEvent whereId($value)
 * @method static Builder<static>|RuleEvent whereOrder($value)
 * @method static Builder<static>|RuleEvent whereRuleId($value)
 * @method static Builder<static>|RuleEvent whereType($value)
 * @method static Builder<static>|RuleEvent whereUpdatedAt($value)
 * @mixin Eloquent
 */
class RuleEvent extends Model implements EmbedRuleEvent
{
    protected $fillable = [
        'rule_id',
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

    public function getType(): EventType
    {
        return FfhsRules::getEventTypeFromIdentifier($this->type);
    }

    public function getRule(): Rule
    {
        return $this->rule;
    }
}
