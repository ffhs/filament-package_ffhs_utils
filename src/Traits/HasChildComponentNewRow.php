<?php

namespace Ffhs\FfhsUtils\Traits;

trait HasChildComponentNewRow
{
    protected bool|\Closure $childComponentNewRow = false;

    public function childComponentNewRow(bool|\Closure $childComponentNewRow = true): static
    {
        $this->childComponentNewRow = $childComponentNewRow;
        return $this;
    }

    public function hasChildComponentNewRow(string $key): bool
    {
        return $this->evaluate($this->childComponentNewRow, ['key' => $key]);
    }


}
