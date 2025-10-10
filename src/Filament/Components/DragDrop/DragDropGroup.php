<?php

namespace Ffhs\FfhsUtils\Filament\Components\DragDrop;

use Ffhs\FfhsUtils\Traits\CanBeSort;
use Ffhs\FfhsUtils\Traits\HasGroup;
use Ffhs\FfhsUtils\Traits\HasItemColumn;
use Ffhs\FfhsUtils\Traits\HasItemIcon;
use Ffhs\FfhsUtils\Traits\HasItemLabel;
use Ffhs\FfhsUtils\Traits\HasItemSize;
use Ffhs\FfhsUtils\Traits\HasOrderKey;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\Hidden;
use Filament\Schemas\Components\Group;

class DragDropGroup extends Field
{
    protected string $view = 'filament-package_ffhs_utils::filament.components.drag-drop';

    use HasItemSize;
    use HasItemColumn;
    use HasItemLabel;
    use HasItemIcon;
    use HasGroup;
    use HasOrderKey;
    use CanBeSort;

    public function getRawState(): mixed
    {
        $rawState = parent::getRawState();
        $orderKey = $this->getOrderKey();

        if (is_null($rawState)) {
            return [];
        }

        $withKey = array_filter($rawState, static fn($item) => isset($item[$orderKey]));
        $withoutKey = array_filter($rawState, static fn($item) => !isset($item[$orderKey]));

        // Sort only items with the key
        uasort($withKey, static fn($a, $b) => $a[$orderKey] <=> $b[$orderKey]);

        // Merge back (or append $withoutKey to $withKey depending on desired behavior)
        $rawState = $withKey + $withoutKey; // Preserves keys
        $order = 0;

        foreach ($rawState as $key => $state) {
            $state[$orderKey] = $order;
            $rawState[$key] = $state;
            $order++;
        }

        $this->rawState($rawState);


        return $rawState;
    }


    public function getDefaultChildSchemas(): array
    {
        $states = $this->getRawState() ?? [];
        $schemas = [];

        foreach ($states as $key => $state) {
            $schemas[$key] = $this
                ->getChildSchema()
                ->statePath($key)
                ->components([
                    Group::make(fn() => [Hidden::make($this->getOrderKey())]),
                    Group::make()
                        ->columnSpanFull()
                        ->columns(1)
                        ->schema($this->getDefaultChildComponents())
                        ->extraAttributes(['class' => 'drag_drop--item'])
                        ->hiddenWhenAllChildComponentsHidden()
                ])
                ->inlineLabel(false)
                ->constantState($state['data'] ?? [])
                ->getClone();
        }

        return $schemas;
    }
}
