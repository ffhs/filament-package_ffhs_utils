<?php

namespace Ffhs\FfhsUtils\Filament\Components\DragDrop;

use Filament\Actions\Action;
use Illuminate\View\ComponentAttributeBag;

class DragDropAction extends Action
{
    protected string $view = 'filament-package_ffhs_utils::filament.components.drag-drop-actions.action';
    protected string|\Closure $dragGroup = 'default';

    public function dragGroup(string|\Closure $dragGroup): static
    {
        $this->dragGroup = $dragGroup;
        return $this;
    }

    public function getDragGroup(): string
    {
        return $this->evaluate($this->dragGroup);
    }

    public function toButtonHtmlPublic(): string
    {
        return $this->toButtonHtml();
    }

    protected function resolveDefaultClosureDependencyForEvaluationByName(string $parameterName): array
    {
        return match ($parameterName) {
            'path' => [$this->getArguments()['path'] ?? 0],
            'position' => [$this->getArguments()['position'] ?? 0],
            default => parent::resolveDefaultClosureDependencyForEvaluationByName($parameterName),
        };
    }

    protected function toButtonHtml(): string
    {
        $isDisabled = $this->isDisabled();
        $url = $this->getUrl();
        $shouldPostToUrl = $this->shouldPostToUrl();

        return $this->generateButtonHtml(
            attributes: (new ComponentAttributeBag([
                'action' => $shouldPostToUrl ? $url : null,
                'method' => $shouldPostToUrl ? 'post' : null,
            ]))
                ->merge($this->getExtraAttributes(), escape: false)
                ->class(['fi-ac-btn-action']),
            badge: $this->getBadge(),
            badgeColor: $this->getBadgeColor(),
            color: $this->getColor(),
            form: $this->getFormToSubmit(),
            formId: $this->getFormId(),
            href: ($isDisabled || $shouldPostToUrl) ? null : $url,
            icon: $this->getIcon(default: $this->getTable() ? $this->getTableIcon() : null),
            iconPosition: $this->getIconPosition(),
            iconSize: $this->getIconSize(),
            isDisabled: $isDisabled,
            isLabelSrOnly: $this->isLabelHidden(),
            isOutlined: $this->isOutlined(),
            keyBindings: $this->getKeyBindings(),
            label: $this->getLabel(),
            labeledFromBreakpoint: $this->getLabeledFromBreakpoint(),
            size: $this->getSize(),
            target: ($url && $this->shouldOpenUrlInNewTab()) ? '_blank' : null,
            tooltip: $this->getTooltip(),
        );
    }

}
