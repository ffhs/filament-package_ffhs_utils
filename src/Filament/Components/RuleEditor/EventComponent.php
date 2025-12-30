<?php

namespace Ffhs\FfhsUtils\Filament\Components\RuleEditor;

use Ffhs\FfhsUtils\Contracts\Rules\EventType;
use Ffhs\FfhsUtils\Filament\Components\DragDrop\DragDropGroup;
use Ffhs\FfhsUtils\Filament\Components\ElevatedActions;
use Ffhs\FfhsUtils\Traits\CanLoadDefaultFromComponents;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Group;

class EventComponent extends DragDropGroup
{
    use HasRuleEvents;
    use CanLoadDefaultFromComponents;

    protected function setUp(): void
    {
        parent::setUp();

        $this->label('Ausführung'); //ToDo Translate
        $this->itemLabel(fn($itemState) => empty($itemState['type']) ? '' : $this
            ->getEvent($itemState['type'])
            ?->displayname() ?? ''
        );

        $this->schema([
            ElevatedActions::make([
                RuleRemoveAction::make(),
            ]),
            Select::make('type')
                ->options($this->getEventOptions(...))
                ->selectablePlaceholder()
                ->nullable(false)
                ->hiddenLabel()
                ->required()
                ->live()
                ->afterStateUpdated(function ($set, $state) {
                    $components = $this->getEvent($state)?->getConfigurationSchema() ?? [];
                    $default = $this->loadDefaultFromComponents($components, null);
                    $set('data', $default);
                }),

            Group::make()
                ->schema(fn($get) => $this->getEvent($get('type'))?->getConfigurationSchema() ?? [])
                ->statePath('data')
                ->live()
        ]);
    }

    protected function getEventOptions(): array
    {
        return collect($this->getEvents())
            ->map(fn(EventType $events) => [
                'identifier' => $events::identifier(),
                'label' => $events->displayname(),
            ])
            ->pluck('label', 'identifier')
            ->toArray();
    }


}
