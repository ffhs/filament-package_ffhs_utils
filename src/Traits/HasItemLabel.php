<?php

namespace Ffhs\FfhsUtils\Traits;

use Closure;

trait HasItemLabel
{
    protected string|Closure|null $itemLabel = '';

    public function getItemLabel($key, $item): ?string
    {
        return $this->evaluate($this->itemLabel, ['value' => $key, 'itemState' => $item]);
    }

    public function itemLabel(null|string|Closure $itemLabel): static
    {
        $this->itemLabel = $itemLabel;
        return $this;
    }
}
