<?php

namespace Ffhs\FfhsUtils;

use Filament\Support\Assets\AlpineComponent;
use Filament\Support\Assets\Asset;
use Filament\Support\Assets\Css;
use Filament\Support\Facades\FilamentAsset;
use Filament\Support\Facades\FilamentIcon;
use Spatie\LaravelPackageTools\Commands\InstallCommand;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class FfhsUtilsServiceProvider extends PackageServiceProvider
{
    public static string $name = 'filament-package_ffhs_utils';

    public static string $viewNamespace = 'filament-package_ffhs_utils';
    public static string $assetName = 'ffhs/filament-package_ffhs_utils';

    public function configurePackage(Package $package): void
    {
        /*
         * This class is a Package Service Provider
         *
         * More info: https://github.com/spatie/laravel-package-tools
         */
        $package->name(static::$name)
            ->hasCommands($this->getCommands())
            ->hasInstallCommand(function (InstallCommand $command) {
                $command
                    ->publishConfigFile()
                    ->askToStarRepoOnGitHub('ffhs/filament-package_ffhs_utils');
            });


        $package->hasConfigFile();
        $package->hasMigrations($this->getMigrations());
        $package->hasTranslations();
        $package->hasViews(static::$viewNamespace);
    }

    public function packageRegistered(): void
    {
    }

    public function packageBooted(): void
    {
        // Asset Registration
        FilamentAsset::register(
            $this->getAssets(),
            $this->getAssetPackageName()
        );


        FilamentAsset::registerScriptData(
            $this->getScriptData(),
            $this->getAssetPackageName()
        );

        // Icon Registration
        FilamentIcon::register($this->getIcons());

        // Handle Stubs
//        if (app()->runningInConsole()) {
//            foreach (app(Filesystem::class)->files(__DIR__ . '/../stubs/') as $file) {
//                $this->publishes([
//                    $file->getRealPath() => base_path("stubs/filament-package_ffhs_utils/{$file->getFilename()}"),
//                ], 'filament-package_ffhs_utils-stubs');
//            }
//        }

        // Testing
        //Testable::mixin(new TestsFfhsUtils);
    }

    protected function getAssetPackageName(): ?string
    {
        return static::$assetName;
    }

    /**
     * @return array<Asset>
     */
    protected function getAssets(): array
    {
        $distJs = __DIR__ . '/../resources/dist/js/';
        $distCss = __DIR__ . '/../resources/dist/css/';
        return [
            //Drag And Drop
            AlpineComponent::make('drag-drop', $distJs . 'drag-drop.js')->loadedOnRequest(),
            AlpineComponent::make('drag-drop_action', $distJs . 'drag-drop_action.js')->loadedOnRequest(),
            AlpineComponent::make('drag-drop_select_action', $distJs . 'drag-drop_select_action.js')->loadedOnRequest(),
            Css::make('drag-drop', $distCss . 'drag-drop.css')->loadedOnRequest(),

            //Path Selector
            AlpineComponent::make('path_selector', $distJs . 'path_selector.js')->loadedOnRequest(),
            Css::make('path_selector', $distCss . 'path-selector.css')->loadedOnRequest(),
        ];
    }

    /**
     * @return array<class-string>
     */
    protected function getCommands(): array
    {
        return [];
    }

    /**
     * @return array<string>
     */
    protected function getIcons(): array
    {
        return [];
    }

    /**
     * @return array<string>
     */
    protected function getRoutes(): array
    {
        return [];
    }

    /**
     * @return array<string, mixed>
     */
    protected function getScriptData(): array
    {
        return [];
    }

    /**
     * @return array<string>
     */
    protected function getMigrations(): array
    {
        return [
            'create_rules_tables'
        ];
    }
}
