<?php

namespace Ffhs\FfhsUtils\Commands;

use Illuminate\Console\Command;

class FfhsUtilsCommand extends Command
{
    public $signature = 'filament-package_ffhs_utils';

    public $description = 'My command';

    public function handle(): int
    {
        $this->comment('All done');

        return self::SUCCESS;
    }
}
