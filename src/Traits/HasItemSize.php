<?php

namespace Ffhs\FfhsUtils\Traits;

use Closure;

trait HasItemSize
{
    protected Closure|null|int|string $itemSize = null;

    public function itemSize(Closure|null|int|string $getChildComponentSizeUsing = null): static
    {
        $this->itemSize = $getChildComponentSizeUsing;
        return $this;
    }

    public function getItemSize(string $key, array $itemState): int
    {
        if ($this->itemSize) {
            $itemSize = $this->evaluate($this->itemSize, ['value' => $key, 'itemState' => $itemState]);
            return $itemSize === 'full' ? -1 : $itemSize;
        }

        return 1;
    }
}
