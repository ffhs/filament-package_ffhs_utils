<?php

namespace Ffhs\FfhsUtils\Filament\Components;

use Closure;
use Filament\Forms\Components\Concerns\CanDisableOptions;
use Filament\Forms\Components\Concerns\CanLimitItemsLength;
use Filament\Forms\Components\Concerns\HasOptions;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\Select;

class PrioritizeSelect extends Field
{
    use HasOptions;
    use CanDisableOptions;
    use CanLimitItemsLength {
        CanLimitItemsLength::getMinItems as protected parentGetMinItems;
        CanLimitItemsLength::getMaxItems as parentGetMaxItems;
    }

    protected string $view = 'filament-package_ffhs_utils::filament.components.prioritized-select';
    protected bool|Closure $dynamic = false;
    protected Closure $mutateSelectUsing;
    protected string|Closure $preKey = 'prioritized_';
    protected array|Closure|string $prioritizedLabels;

    public function minItems(int|Closure|null $count): static
    {
        $this->required();
        $this->minItems = $count;

        return $this;
    }

    public function maxItems(int|Closure|null $count): static
    {
        $this->maxItems = $count;

        return $this;
    }

    public function dynamic(Closure|bool $dynamic = true): static
    {
        $this->dynamic = $dynamic;

        return $this;
    }

    public function preKey(Closure|string $preKey = 'prioritized_'): static
    {
        $this->preKey = $preKey;

        return $this;
    }

    public function getMaxItems(): ?int
    {
        $optionAmounts = count($this->getEnabledOptions());
        $minItems = $this->parentGetMaxItems() ?? 0;

        return $minItems > $optionAmounts ? $optionAmounts : $minItems;
    }

    public function getPreKey(): string
    {
        return $this->evaluate($this->preKey);
    }

    public function getMinItems(): ?int
    {
        $optionAmounts = count($this->getEnabledOptions());
        $minItems = $this->parentGetMinItems() ?? 0;

        return $minItems > $optionAmounts ? $optionAmounts : $minItems;
    }

    public function isDynamic(): bool
    {
        return $this->evaluate($this->dynamic);
    }

    public function getPrioritizedLabel(int $selectId): string
    {
        $labels = $this->evaluate($this->prioritizedLabels, ['selectId' => $selectId]);

        if (is_array($labels)) {
            return $labels[$selectId] ?? '';
        }

        return $labels ?? '';
    }

    public function mutateSelect(Select $select, int $selectId): Select
    {
        return $this->evaluate($this->mutateSelectUsing, ['selectId' => $selectId, 'select' => $select]);
    }

    public function mutateSelectUsing(Closure $mutateSelectUsing): static
    {
        $this->mutateSelectUsing = $mutateSelectUsing;

        return $this;
    }

    public function prioritizedLabels(array|Closure|string $prioritizedLabels): static
    {
        $this->prioritizedLabels = $prioritizedLabels;

        return $this;
    }

    public function countSelectedOptions(): int
    {
        return collect($this->getRawState())->filter(fn($state) => !is_null($state))->count();
    }

    protected function getSelectComponents(): array
    {
        return once(function (): array {
            $maxSelect = $this->getMaxItems();
            if ($maxSelect === 0) {
                $maxSelect = $this->countSelectedOptions() + 1;
                $maxOptions = count($this->getEnabledOptions());
                $maxSelect = min($maxSelect, $maxOptions);
            }

            $selects = [];

            for ($selectId = 0; $selectId < $maxSelect; $selectId++) {
                $select = $this->getSingleSelect($selectId);
                $selects[] = $this->mutateSelect($select, $selectId);
            }

            return $selects;
        });
    }

    protected function getSingleSelect(int $selectId): Select
    {
        $id = $this->getPreKey() . $selectId;

        $select = Select::make($id)->options($this->getOptions(...));
        $select = $this->configureSingleSelectRequired($select, $selectId);
        $select = $this->configureSingleSelectDisableOptionWhen($select, $selectId);
        $select = $this->configureDynamicSelectReset($select, $selectId);
        $select = $this->configureLabel($select, $selectId);

        return $this->configureDynamicSelectVisibility($select, $selectId);
    }

    protected function configureSingleSelectRequired(Select $select, int $selectId): Select
    {
        return $select->required(function () use ($selectId) {
            if (!$this->isRequired() || $this->getMinItems() === 0) {
                return true;
            }

            return $this->getMinItems() > $selectId;
        });
    }

    protected function configureSingleSelectDisableOptionWhen(Select $select, int $selectId): Select
    {
        return $select->disableOptionWhen(function ($get, $value, $label) use ($selectId): bool {
            if ($this->isOptionDisabled($value, $label)) {
                return true;
            }

            for ($i = 0; $i < $this->countSelectedOptions(); $i++) {
                if ($i === $selectId) {
                    continue;
                }

                if ($get($this->getPreKey() . $i) === $value) {
                    return true;
                }
            }

            return false;
        });
    }

    protected function configureDynamicSelectReset(Select $select, int $selectId): Select
    {
        return $select->afterStateUpdated(function ($set, $state) use ($selectId) {
            if (!is_null($state)
                || $this->getMinItems() - 1 > $selectId
                || !$this->isDynamic()) {
                return;
            }

            for ($i = $selectId, $iMax = count($this->getRawState()); $i < $iMax; $i++) {
                if ($this->getMinItems() <= $i) {
                    $set($this->getPreKey() . $i, null);
                }
            }
        });
    }

    protected function configureLabel(Select $select, int $selectId): Select
    {
        return $select->label($this->getPrioritizedLabel($selectId));
    }

    protected function configureDynamicSelectVisibility(Select $select, int $selectId): Select
    {
        return $select->visible(function ($get) use ($selectId) {
            if ($selectId === 0 || $this->getMinItems() > $selectId || !$this->isDynamic()) {
                return true;
            }

            return $get($this->getPreKey() . $selectId - 1);
        });
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->prioritizedLabels(fn($selectId) => $selectId + 1 . '. selection')
            ->mutateSelectUsing(fn(Select $select) => $select)
            ->schema($this->getSelectComponents(...));
    }
}
