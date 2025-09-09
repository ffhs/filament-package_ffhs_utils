<?php

namespace Ffhs\FfhsUtils\Filament\DragDrop;

use BackedEnum;
use Closure;
use Filament\Forms\Components\Concerns\CanDisableOptions;
use Filament\Forms\Components\Concerns\HasOptions;
use Filament\Forms\Components\Select;
use Filament\Schemas\Concerns\HasColumns;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Contracts\Support\Htmlable;

class DragDropSelectAction extends DragDropAction
{
    use HasOptions;
    use HasColumns;
    use CanDisableOptions;

    protected array|Arrayable|Closure|null $icons = null;
    protected string $view = 'filament-package_ffhs_utils::filament.components.drag-drop-actions.select_badges';
    protected string|array|Closure|null $defaultColor = 'primary';

    public function badges(): static
    {
        Select::
        $this->view = 'filament-package_ffhs_utils::filament.components.drag-drop-actions.select_badges';
        return $this;
    }

    public function expandSelect(): static
    {
        $this->view = 'filament-package_ffhs_utils::filament.components.drag-drop-actions.select_expand';
        return $this;
    }

    public function compactBadges(): static
    {
        $this->view = 'filament-package_ffhs_utils::filament.components.drag-drop-actions.select_badges_compact';
        return $this;
    }

    public function optionIcons(array|Arrayable|Closure|null $icons): static
    {
        $this->icons = $icons;

        return $this;
    }

    public function getOptionIcon(mixed $value): string|BackedEnum|Htmlable|null
    {
        return $this->getOptionIcons()[$value] ?? null;
    }

    public function getOptionIcons(): array
    {
        $icons = $this->evaluate($this->icons);

        if ($icons instanceof Arrayable) {
            $icons = $icons->toArray();
        }

        return $icons ?? [];
    }

    protected function resolveDefaultClosureDependencyForEvaluationByName(string $parameterName): array
    {
        return match ($parameterName) {
            'option' => [$this->getArguments()['option'] ?? null],
            default => parent::resolveDefaultClosureDependencyForEvaluationByName($parameterName),
        };
    }
}
