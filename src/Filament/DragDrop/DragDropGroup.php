<?php

namespace Ffhs\FfhsUtils\Filament\DragDrop;

use Ffhs\FfhsUtils\Traits\CanBeSort;
use Ffhs\FfhsUtils\Traits\HasChildComponentNewRow;
use Ffhs\FfhsUtils\Traits\HasGroup;
use Ffhs\FfhsUtils\Traits\HasItemColumn;
use Ffhs\FfhsUtils\Traits\HasItemSize;
use Filament\Forms\Components\Field;
use Filament\Schemas\Components\Group;

class DragDropGroup extends Field
{
    protected string $view = 'filament-package_ffhs_utils::filament.components.drag-drop';
    protected \Closure|string|null $itemLabel = null;

    use HasItemSize;
    use HasChildComponentNewRow;
    use HasGroup;
    use CanBeSort;
    use HasItemColumn;

    public function getDefaultChildSchemas(): array
    {
        $states = $this->getRawState() ?? [];
        $schemas = [];

        foreach ($states as $key => $state) {
            $schemas[$key] = $this
                ->getChildSchema()
                ->statePath($key)
                ->components([
                    Group::make()
                        ->columnSpanFull()
                        ->columns(1)
                        ->schema($this->getDefaultChildComponents())
                        ->extraAttributes(['class' => 'ignore-drag'])
                        ->hiddenWhenAllChildComponentsHidden()
                ])
                ->inlineLabel(false)
                ->constantState($state['data'] ?? [])
                ->getClone();
        }

        return $schemas;
    }

    public function itemLabel(\Closure|string|null $itemLabel = null): static
    {
        $this->itemLabel = $itemLabel;
        return $this;
    }

    public function getItemLabel(string $key, array $item): ?string
    {
        if (is_string($this->itemLabel)) {
            return $item[$this->itemLabel];
        }
        return $this->evaluate($this->itemLabel, ['value' => $key, 'itemState' => $item]);
    }
}
