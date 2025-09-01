<?php

namespace Ffhs\FfhsUtils\Traits;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Forms\Components\Field;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Filament\Support\Contracts\TranslatableContentDriver;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Livewire\Component as LivewireComponent;

trait CanLoadDefaultFromComponents
{

    public function loadDefaultFromComponents(array|\Closure $components, ?Model $record): ?array
    {
        $livewire = new class() extends LivewireComponent implements HasSchemas {

            public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
            {
                return null;
            }

            public function getOldSchemaState(string $statePath): mixed
            {
                return null;
            }

            public function getSchemaComponent(
                string $key,
                bool $withHidden = false,
                ?Component $skipComponentChildContainersWhileSearching = null
            ): Component|Action|ActionGroup|null {
                return Group::make();
            }

            public function currentlyValidatingSchema(?Schema $schema): void
            {
            }

            public function getDefaultTestingSchemaName(): ?string
            {
                return null;
            }

            public function getSchema(string $name): ?Schema
            {
                return Schema::make($this);
            }
        };

        $schema = $livewire->getSchema('')
            ->components($components)
            ->record($record);


        $flattenData = collect($schema->getFlatComponents())
            ->mapWithKeys(function (\Filament\Support\Components\Component $component, $key) {
                if (!$component instanceof Field) {
                    return [];
                }

                return [$key => $component->getDefaultState()];
            })->toArray();

        return Arr::undot($flattenData);
    }

}
