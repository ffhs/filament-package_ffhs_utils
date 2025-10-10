<?php

namespace Ffhs\FfhsUtils\Traits;

use Filament\Schemas\Components\Group;
use Filament\Schemas\Schema;

/** @phpstan-ignore trait.unused */
trait HasExtraSideComponents
{
    protected \Closure|array $extraSideComponents = [];

    public function extraSideComponent(\Closure|array $extraSideComponent): static
    {
        $this->extraSideComponents = $extraSideComponent;
        return $this;
    }

    public function getExtraSideComponents(): array
    {
        return $this->evaluate($this->extraSideComponents);
    }

    public function getExtraSideSchema(): Schema
    {
        return $this
            ->getChildSchema()
            ->statePath('side')
            ->components([Group::make($this->getExtraSideComponents())])
            ->inlineLabel(false)
            ->constantState([])
            ->getClone();
    }


}
