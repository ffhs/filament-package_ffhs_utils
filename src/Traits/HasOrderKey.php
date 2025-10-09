<?php

namespace Ffhs\FfhsUtils\Traits;

trait HasOrderKey
{
    protected string|\Closure $orderKey = 'order';

    public function orderKey(string|\Closure $orderKey): static
    {
        $this->orderKey = $orderKey;
        return $this;
    }

    public function getOrderKey(): string
    {
        return $this->evaluate($this->orderKey);
    }

}
