<?php

namespace Ffhs\FfhsUtils\Workbench\Providers;

use Filament\Panel;

class TestPanelProvider extends \Filament\PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('admin')
            ->default();
    }


}
