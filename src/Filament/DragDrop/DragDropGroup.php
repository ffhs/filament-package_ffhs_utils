<?php

namespace Ffhs\FfhsUtils\Filament\DragDrop;

use Ffhs\FfhsUtils\Traits\CanBeSort;
use Ffhs\FfhsUtils\Traits\HasChildComponentNewRow;
use Ffhs\FfhsUtils\Traits\HasChildComponentSizeUsing;
use Ffhs\FfhsUtils\Traits\HasGroup;
use Filament\Forms\Components\Concerns\CanGenerateUuids;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Group;

class DragDropGroup extends Field
{
    protected string $view = 'filament-package_ffhs_utils::filament.components.drag-drop';

    use HasChildComponentSizeUsing;
    use HasChildComponentNewRow;
    use HasGroup;
    use CanGenerateUuids;
    use CanBeSort;

    public function getRawState(): mixed
    {
        return [
            'test1' => [
                'name' => 'test1',
            ],
            'test2' => [
                'name' => 'test2',
            ]
        ];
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

    protected function setUp(): void
    {
        parent::setUp();
        $this->columns(2);
        $this->columnSpanFull();
        $this->schema([
            TextInput::make('name'),
        ]);
    }
}
