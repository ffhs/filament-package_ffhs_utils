<?php

namespace Ffhs\FfhsUtils\Filament\Components;

use Closure;
use Ffhs\FfhsUtils\Facades\FfhsUtils;
use Filament\Forms\Components\Field;
use Filament\Schemas\Components\Concerns\CanBeCompact;
use Filament\Schemas\JsContent;
use Illuminate\Contracts\Support\Htmlable;

class PathSelector extends Field
{
    use CanBeCompact;

    protected string $view = 'filament-package_ffhs_utils::filament.components.path-selector';

    protected array|\Closure $types;
    protected array|\Closure $items;
    protected string|Closure|null $itemsJs = null;

    protected string|Closure|Htmlable|null $placeholder;

    public function placeholder(string|Htmlable|Closure|null $placeholder): static
    {
        $this->placeholder = $placeholder;
        return $this;
    }

    public function getPlaceholder(): string|JsContent
    {
        return $this->evaluate($this->placeholder);
    }

    public function items(array|\Closure $items): static
    {
        $this->items = $items;
        return $this;
    }

    public function itemsJs(string|Closure|null $itemsJs): static
    {
        $this->itemsJs = $itemsJs;
        return $this;
    }

    public function types(array|\Closure $types): static
    {
        $this->types = $types;
        return $this;
    }

    public function getTypes(): array
    {
        return $this->evaluate($this->types);
    }

    public function getItems(): array
    {
        return $this->evaluate($this->items);
    }

    public function getItemsJs(): string|null
    {
        return $this->evaluate($this->itemsJs);
    }

    protected function setUp(): void
    {
        $this->placeHolder(FfhsUtils::__('components.path_selector.default_placeholder'));
        $this->helperText(JsContent::make('$state'));
        $this->pathSelectorRules();
    }

    protected function pathSelectorRules(): void
    {
        $this->rules([
            // Rule 1: Check if path segments exist in the hierarchy
            fn(PathSelector $component): Closure => static function (string $attribute, $value, Closure $fail) use (
                $component
            ) {
                if (empty($value)) {
                    return;
                }

                $path = explode('.', $value);
                $items = $component->getItems();
                $currentOptions = $items;
                $currentPath = '';

                foreach ($path as $index => $segment) {
                    $currentPath .= ($currentPath ? '.' : '') . $segment;

                    if (!array_key_exists($segment, $currentOptions)) {
                        $fail("The path segment '{$segment}' at position " . ($index + 1) . " is not valid.");
                        return;
                    }

                    $currentValue = $currentOptions[$segment];

                    if (is_array($currentValue)) {
                        $currentOptions = $currentValue;
                    }
                }
            },

            // Rule 2: Check that terminal nodes don't have sub-paths
            fn(PathSelector $component): Closure => static function (string $attribute, $value, Closure $fail) use (
                $component
            ) {
                if (empty($value)) {
                    return;
                }

                $path = explode('.', $value);
                $items = $component->getItems();
                $currentOptions = $items;

                foreach ($path as $index => $segment) {
                    if (!array_key_exists($segment, $currentOptions)) {
                        $fail("The path '{$value}' doesnt exist.");
                        continue;
                    }

                    $currentValue = $currentOptions[$segment];

                    // If it's a string (terminal) but not the last segment, it's invalid
                    if (is_string($currentValue) && $index !== count($path) - 1) {
                        $currentPath = implode('.', array_slice($path, 0, $index + 1));
                        $fail("The path '{$currentPath}' cannot have sub-paths as it points to a terminal type.");
                        return;
                    }

                    if (is_array($currentValue)) {
                        $currentOptions = $currentValue;
                    }
                }
            },

            // Rule 3: Check that terminal types exist in types array
            fn(PathSelector $component): Closure => static function (string $attribute, $value, Closure $fail) use (
                $component
            ) {
                if (empty($value)) {
                    return;
                }

                $path = explode('.', $value);
                $items = $component->getItems();
                $types = $component->getTypes();
                $currentOptions = $items;
                $lastValue = null;

                foreach ($path as $segment) {

                    if (!array_key_exists($segment, $currentOptions)) {
                        $fail("The path '{$value}' does not exist.");
                        return;
                    }

                    $lastValue = $currentOptions[$segment];

                    if (is_array($lastValue)) {
                        $currentOptions = $lastValue;
                    }
                }

                // If the final value is a string (type), check if it exists in types
                if (is_string($lastValue) && !array_key_exists($lastValue, $types)) {
                    $fail("The type '{$lastValue}' referenced in the path does not exist.");
                    return;
                }
            },

            // Rule 4: Validate path structure (only arrays and strings allowed)
            fn(PathSelector $component): Closure => static function (string $attribute, $value, Closure $fail) use (
                $component
            ) {
                if (empty($value)) {
                    return;
                }

                $path = explode('.', $value);
                $items = $component->getItems();
                $currentOptions = $items;

                foreach ($path as $index => $segment) {
                    $currentValue = $currentOptions[$segment] ?? null;

                    if (is_null($currentValue)) {
                        $currentPath = implode('.', array_slice($path, 0, $index + 1));
                        $fail("Invalid path structure at segment '{$segment}' in path '{$currentPath}'.");
                        return;
                    }

                    if (is_array($currentValue)) {
                        $currentOptions = $currentValue;
                    }
                }
            }
        ]);
    }
}
