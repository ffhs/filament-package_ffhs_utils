<?php

namespace Ffhs\FfhsUtils\Filament\Components\DragDrop;

use Ffhs\FfhsUtils\Traits\CanBeSort;
use Ffhs\FfhsUtils\Traits\HasGroup;
use Ffhs\FfhsUtils\Traits\HasItemColumn;
use Ffhs\FfhsUtils\Traits\HasItemIcon;
use Ffhs\FfhsUtils\Traits\HasItemLabel;
use Ffhs\FfhsUtils\Traits\HasItemSize;
use Filament\Forms\Components\Field;
use Filament\Schemas\Components\Group;

class DragDropGroup extends Field
{
    protected string $view = 'filament-package_ffhs_utils::filament.components.drag-drop';

    use HasItemSize;
    use HasItemColumn;
    use HasItemLabel;
    use HasItemIcon;
    use HasGroup;
    use CanBeSort;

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
}
