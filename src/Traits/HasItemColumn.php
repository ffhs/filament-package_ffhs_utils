<?php

namespace Ffhs\FfhsUtils\Traits;

trait HasItemColumn
{
    protected \Closure|int|null $itemColumn = null;

    public function getItemColumn($key, $item): ?int
    {
        return $this->evaluate($this->itemColumn, ['value' => $item, 'itemState' => $item]);
    }

    public function itemColumn(\Closure|int|null $itemColumn): static
    {
        $this->itemColumn = $itemColumn;
        return $this;
    }
}
