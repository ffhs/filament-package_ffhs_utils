<?php

namespace Ffhs\FfhsUtils\Traits;

use Closure;

trait HasItemSize
{
    protected Closure|null|int $itemSize = null;

    public function itemSize(Closure|null|int $getChildComponentSizeUsing = null): static
    {
        $this->itemSize = $getChildComponentSizeUsing;
        return $this;
    }

    public function getItemSize(string $key, array $itemState): int
    {
        if ($this->itemSize) {
            return $this->evaluate($this->itemSize, ['value' => $key, 'itemState' => $itemState]);
        }

        return 1;
    }
}
