<?php

namespace Ffhs\FfhsUtils\Traits;

use Closure;

trait HasChildComponentSizeUsing
{
    protected Closure|null|int $getChildComponentSizeUsing = null;

    public function childComponentSizeUsing(Closure|null|int $getChildComponentSizeUsing = null): static
    {
        $this->getChildComponentSizeUsing = $getChildComponentSizeUsing;
        return $this;
    }

    public function getChildComponentSize(string $key): int
    {
        if ($this->getChildComponentSizeUsing) {
            return $this->evaluate($this->getChildComponentSizeUsing, ['value' => $key]);
        }

        return 1;
    }
}
