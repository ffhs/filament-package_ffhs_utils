<?php

namespace Ffhs\FfhsUtils\Traits;

trait HasStaticMake
{
    public static function make(): static
    {
        return app(static::class);
    }
}
