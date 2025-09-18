<?php

namespace Ffhs\FfhsUtils\Facades;

use Illuminate\Support\Facades\Facade;
use Symfony\Component\Translation\Translator;

/**
 * @see \Ffhs\FfhsUtils\FfhsUtils
 * @method static array|string|Translator|null __(string $string)
 * @method static mixed config(string $key, mixed $default = null)
 *
 */
class FfhsUtils extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Ffhs\FfhsUtils\FfhsUtils::class;
    }
}
