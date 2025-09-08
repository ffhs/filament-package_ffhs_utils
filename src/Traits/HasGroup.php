<?php

namespace Ffhs\FfhsUtils\Traits;

use Closure;

trait HasGroup
{
    protected Closure|string|null $group = 'default';

    public function group(Closure|string|null $group = null): static
    {
        $this->group = $group;
        return $this;
    }

    public function getGroup(): ?string
    {
        return $this->evaluate($this->group);
    }
}
