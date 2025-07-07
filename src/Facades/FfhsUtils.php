<?php

namespace Ffhs\FfhsUtils\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \Ffhs\FfhsUtils\FfhsUtils
 */
class FfhsUtils extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Ffhs\FfhsUtils\FfhsUtils::class;
    }
}
