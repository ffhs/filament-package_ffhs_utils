<?php

namespace Types;

use Exceptions\NoTypeForExtractSettings;
use Ffhs\FfhsUtils\Types\TypeSetting;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;

class AsTypeSetting implements CastsAttributes
{
    public function __construct(
        protected string $getTypeFunction = 'getType()',
        protected string $getFlattenTypeSettingsFunction = 'getFlattenTypeSettings()',
    ) {
    }

    /**
     * Prepare the given value for storage.
     *
     * @param array<string, mixed> $attributes
     * @throws \JsonException
     */
    public function set(
        Model $model,
        string $key,
        mixed $value,
        array $attributes,
    ): string {
        if (!is_array($value)) {
            throw new \TypeError('the type setting is not an array');
        }

        $settings = array_map(static fn(TypeSetting $setting) => $setting->getSerializableValue(), $value);

        return json_encode($settings, JSON_THROW_ON_ERROR);
    }

    /**
     * @throws NoTypeForExtractSettings
     */
    public function get(Model $model, string $key, mixed $value, array $attributes)
    {
        $getTypeFunction = $this->getTypeFunction;
        $getFlattenTypeSettingsFunction = $this->getFlattenTypeSettingsFunction;

        try {
            $type = ($this->$getTypeFunction)();
            $flattenTypeOptions = ($type->$getFlattenTypeSettingsFunction)();
            $settings = json_decode($value, true, 512, JSON_THROW_ON_ERROR);
            $loadedSettings = [];

            foreach ($settings as $settingKey => $setting) {
                /**@var  TypeSetting $settingStatic */
                $settingStatic = $flattenTypeOptions[$settingKey] ?? null;

                if (is_null($settingStatic)) {
                    continue;
                }

                $loadedSettings[$settingKey] = $settingStatic::loadFromModel($model, $settingKey, $setting);
            }

            return $loadedSettings;
        } catch (\Exception $exception) {
            throw new NoTypeForExtractSettings('The Type function ' . $getTypeFunction . ' not exist or doesnt give an supported type back');
        }
    }
}
