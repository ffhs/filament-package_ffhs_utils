<?php

namespace Ffhs\FfhsUtils\Types;

use Closure;
use Exception;
use Filament\Schemas\Components\Component;
use Illuminate\Contracts\Database\Eloquent\Castable;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;
use Types\AsTypeSetting;

abstract class TypeSetting implements Castable
{
    protected string $key;
    protected mixed $value;
    protected mixed $defaultValue;
    protected ?Closure $modifyComponentUsing = null;
    protected mixed $modifyDefault = null;

    public function __construct(string $key)
    {
        $this->key = $key;
    }

    public static function make(string $key): static
    {
        return app(static::class, ['key' => $key]);
    }

    public static function loadFromModel(mixed $setting, string $key, Model $model): static
    {
        return static::make($key)
            ->serializableValue($setting);
    }

    public static function castUsing(array $arguments): CastsAttributes
    {
        return new AsTypeSetting(
            $arguments[0] ?? 'getType()',
            $arguments[1] ?? 'getFlattenTypeSettings()'
        );
    }

    public function getValue(): mixed
    {
        return $this->value;
    }

    public function getSerializableValue(): mixed
    {
        return $this->getValue();
    }

    public function serializableValue(mixed $serializableValue): mixed
    {
        return $this->value($serializableValue);
    }

    public function value(mixed $value): static
    {
        $this->value = $value;
        return $this;
    }

    abstract public function __(string $key): string|null;

    abstract public function getSettingComponent(string $name): Component;

    public function getDefaultValue(): mixed
    {
        return $this->defaultValue;
    }

    public function getKey(): string
    {
        return $this->key;
    }

    public function modifySettingComponentUsing(Closure $closure): static
    {
        $this->modifyComponentUsing = $closure;

        return $this;
    }

    public function modifyDefault(mixed $closure): static
    {
        $this->modifyDefault = $closure;

        return $this;
    }

    public function modifySettingsComponent(string $name): Component
    {
        if (!method_exists($this, 'getComponent')) {
            throw new Exception('Method getComponent not found');
        }

        if (is_null($this->modifyComponentUsing)) {
            return $this->getComponent($name);
        }

        return ($this->modifyComponentUsing)($this->getComponent($name));
    }

    public function getModifyDefault(): mixed
    {
        $default = $this->getDefaultValue();

        if (is_null($this->modifyDefault)) {
            return $default;
        }

        return $this->modifyDefault instanceof Closure
            ? ($this->modifyDefault)($default)
            : $this->modifyDefault;
    }

    public function mutateOnModelLoad(mixed $setting, string $settingKey, Model $model): Model
    {
        return $model;
    }

    public function mutateBeforeModelSave(mixed $setting, string $settingKey, bool $creating, Model $model): Model
    {
        return $model;
    }

    public function afterModelSave(mixed $setting, string $settingKey, bool $creating, Model $model)
    {
    }

    public function afterModelDelete(mixed &$setting, string $settingKey, Model $model)
    {
    }
}
