<?php

namespace Ffhs\FfhsUtils\Traits;

use BackedEnum;
use Closure;

trait HasItemIcon
{
    protected string|BackedEnum|null|Closure $itemIcon = null;

    public function getItemIcon($key, $item): BackedEnum|string|null
    {
        return $this->evaluate($this->itemIcon, ['value' => $key, 'itemState' => $item]);
    }

    public function itemIcons(string|BackedEnum|null|Closure $itemIcon): static
    {
        $this->itemIcon = $itemIcon;
        return $this;
    }
}
