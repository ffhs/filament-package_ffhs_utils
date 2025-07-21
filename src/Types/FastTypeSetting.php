<?php

namespace Ffhs\FfhsUtils\Types;


use Filament\Schemas\Components\Component;

class FastTypeSetting extends TypeSetting
{
    private Component $component;

    public static function makeFast(string $key, mixed $defaultValue, Component $component): FastTypeSetting
    {
        $typeSetting = app(static::class, ['key' => $key]);
        $typeSetting->component = $component;
        $typeSetting->defaultValue = $defaultValue;
        return $typeSetting;
    }

    public function __(string $key): string|null
    {
        return $key;
    }

    public function getSettingComponent(string $name): Component
    {
        return $this->component;
    }
}
