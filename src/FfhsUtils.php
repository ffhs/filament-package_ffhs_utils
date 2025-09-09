<?php

namespace Ffhs\FfhsUtils;

use Illuminate\Translation\Translator;

class FfhsUtils
{
    public function __(...$args): array|string|Translator|null
    {
        return __('filament-package_ffhs_utils::' . implode('.', $args));
    }

}
