<?php

namespace Ffhs\FfhsUtils\Filament\Components;

use Filament\Schemas\Components\Actions;

class ElevatedActions extends Actions
{
    protected string $view = 'filament-package_ffhs_utils::filament.components.elevated-actions';

    protected function setUp(): void
    {
        $this->alignEnd();
    }

}
