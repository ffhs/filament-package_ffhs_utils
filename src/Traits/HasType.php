<?php

namespace Ffhs\FfhsUtils\Traits;

use Ffhs\FfhsUtils\Contracts\Type;


/** @phpstan-ignore trait.unused */
trait HasType
{
    protected string $typeAttribute = 'type';

    public function getType(): ?Type
    {
        $typeClass = $this->getTypeClass();

        if (is_null($typeClass)) {
            return null;
        }

        return $this->getTypeClass()::make();
    }

    protected function getTypeClass(): ?string
    {
        $typeAttribute = $this->typeAttribute;
        $parentTypeClass = $this->parentTypeClass;
        $typeName = $this->$typeAttribute;

        if (is_null($typeName)) {
            return null;
        }

        return $this::$parentTypeClass::getTypeClassFromIdentifier($typeName);
    }

}
