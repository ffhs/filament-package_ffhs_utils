<?php

namespace Ffhs\FfhsUtils\Filament\Components\RuleEditor;

use Ffhs\FfhsUtils\Contracts\Rules\TriggerType;
use Ffhs\FfhsUtils\Filament\Components\DragDrop\DragDropGroup;
use Ffhs\FfhsUtils\Filament\Components\ElevatedActions;
use Ffhs\FfhsUtils\Traits\CanLoadDefaultFromComponents;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Group;

class TriggerComponent extends DragDropGroup
{
    use HasRuleTriggers;
    use CanLoadDefaultFromComponents;

    protected function setUp(): void
    {
        parent::setUp();

        $this->label('Auslöser'); //ToDo Translate
        $this->itemLabel(fn($itemState) => empty($itemState['type']) ? '' : $this
            ->getTrigger($itemState['type'])
            ?->displayname() ?? ''
        );

        $this->schema([
            ElevatedActions::make([
                RuleRemoveAction::make(),
                $this->getTriggerInvertAction(),
            ]),
            Select::make('type')
                ->options($this->getTriggerOptions(...))
                ->selectablePlaceholder()
                ->nullable(false)
                ->hiddenLabel()
                ->required()
                ->live()
                ->afterStateUpdated(function ($set, $state) {
                    $components = $this->getTrigger($state)?->getConfigurationSchema() ?? [];
                    $default = $this->loadDefaultFromComponents($components, null);
                    $set('data', $default);
                }),
            Group::make()
                ->statePath('data')
                ->schema(fn($get) => $this->getTrigger($get('type'))?->getConfigurationSchema() ?? [])
        ]);
    }

    protected function getTriggerOptions(array $state): array
    {
        return collect($this->getTriggers())
            ->map(fn(TriggerType $trigger) => [
                'identifier' => $trigger::identifier(),
                'label' => $trigger->displayname(),
            ])
            ->pluck('label', 'identifier')
            ->toArray();
    }

    protected function getTriggerInvertAction(): Action
    {
        return Action::make('invert')
            ->icon(fn($get) => $get('is_inverted') ? 'carbon-warning-alt-inverted-filled' : 'tabler-triangle-inverted')
            ->action(fn($set, $get) => $set('is_inverted', !$get('is_inverted')))
            ->tooltip('Invertieren') //ToDo Translate
            ->iconButton();
    }

}
