<?php

namespace Ffhs\FfhsUtils\Traits;


/** @phpstan-ignore trait.unused */
trait HasStaticMake
{
    public static function make(): static
    {
        return app(static::class);
    }
}
