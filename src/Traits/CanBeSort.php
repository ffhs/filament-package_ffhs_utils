<?php

namespace Ffhs\FfhsUtils\Traits;

trait CanBeSort
{
    protected bool|\Closure $canBeSort = true;

    public function sort(bool|\Closure $value): static
    {
        $this->canBeSort = $value;
        return $this;
    }

    public function canBeSorted(): bool
    {
        return $this->evaluate($this->canBeSort);
    }

}
