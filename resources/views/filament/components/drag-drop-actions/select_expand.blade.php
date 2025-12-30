@php
    use Ffhs\FfhsUtils\Facades\FfhsUtils;use Ffhs\FfhsUtils\FfhsUtilsServiceProvider;
    use Filament\Support\Facades\FilamentAsset;
    use Filament\Support\Facades\FilamentColor;

    $color = $getColor();
    if(is_string($color)){
        $colorShade = FilamentColor::getColor($color) ;
    }
    else{
       $colorShade = $color;
    }
@endphp

<span class="fi-fo-field-label-content">
    {{$getLabel()}}
</span>

<div
    x-load
    x-load-css="['{{FilamentAsset::getStyleHref('drag-drop', package: FfhsUtilsServiceProvider::$assetName)}}']"
    x-data="{ expended: false }"
    wire:ignore.self

    class="fi-fo-component-ctn expand-action--group"
    style="
        height: fit-content !important;
        --expand-drag-drop-action--color-950: {{$colorShade[950]}};
        --expand-drag-drop-action--color-900: {{$colorShade[900]}};
        --expand-drag-drop-action--color-800: {{$colorShade[800]}};
        --expand-drag-drop-action--color-500: {{$colorShade[500]}};
        --expand-drag-drop-action--color-400: {{$colorShade[400]}};
        --expand-drag-drop-action--color-300: {{$colorShade[300]}};
        --expand-drag-drop-action--color-200: {{$colorShade[200]}};
        --expand-drag-drop-action--color-100: {{$colorShade[100]}};
        --expand-drag-drop-action--color-50: {{$colorShade[50]}};
    "
>
    <div class="w-full">
        <button
            type="button"
            @click="expended = !expended"
            class="
                expand-action--expand-action
                hover:bg-[var(--expand-drag-drop-action--color-200)]
                dark:hover:bg-[var(--expand-drag-drop-action--color-800)]
            "
        >

            <span x-show="!expended" x-cloak>
                {{ FfhsUtils::__('components.drag_drop-actions.open') }}
            </span>
            <span x-show="expended" x-cloak>
                {{ FfhsUtils::__('components.drag_drop-actions.close') }}
            </span>
        </button>
    </div>
    <div
        class="expand-action--option-group"
        x-show="expended" x-cloak
        x-load
        x-load-src="{{FilamentAsset::getAlpineComponentSrc('drag-drop_select_action', FfhsUtilsServiceProvider::$assetName)}}"
        x-data="dragDropSelectAction({
            group: '{{$getDragGroup()}}',
            wire: $wire,
            filters: '.expand-action--option_disabled',
            alpineClickHandler: @js($getAlpineClickHandler()),
            actionName: @js($getName()),
            actionContext: @js($getContext()),
            actionArguments: @js($getArguments()),
        })"
    >
        @foreach($getOptions() as $key => $label)
            <div
                drag-drop-select-option="{{$key}}"
                @if($isOptionDisabled($key, $label))
                    disabled
                aria-disabled="true"
                class="
                    expand-action--option
                    expand-action--option_disabled
                    bg-[var(--expand-drag-drop-action--color-200)]
                    dark:bg-[var(--expand-drag-drop-action--color-800)]
                "
                @else
                    class="
                        expand-action--option
                        hover:bg-[var(--expand-drag-drop-action--color-200)]
                        dark:hover:bg-[var(--expand-drag-drop-action--color-800)]
                    "
                @endif
            >
                <span>{{ $label }}</span>
            </div>
        @endforeach
    </div>
</div>
