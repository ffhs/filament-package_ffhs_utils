@php
    use Ffhs\FfhsUtils\FfhsUtilsServiceProvider;
    use Filament\Support\Facades\FilamentAsset;
@endphp
<x-filament::fieldset>
    <x-slot name="label">
        {{$getLabel()}}
    </x-slot>

    <div
        x-load
        x-load-src="{{FilamentAsset::getAlpineComponentSrc('drag-drop_select_action', FfhsUtilsServiceProvider::$assetName)}}"
        x-data="dragDropSelectAction({
            group: '{{$getDragGroup()}}',
            wire: $wire,
            filters: '.option_disabled',
            alpineClickHandler: @js($getAlpineClickHandler()),
            actionName: @js($getName()),
            actionContext: @js($getContext()),
            actionArguments: @js($getArguments()),
        })"
        class="select-none grid grid-cols-[var(--cols-default)] lg:grid-cols-[var(--cols-lg)] gap-6"
        style="
                --cols-default: repeat({{$getColumns('lg')}}, minmax(0, 1fr));
                --cols-lg: repeat({{$getColumns('lg')}}, minmax(0, 1fr));"
    >
        @foreach($getOptions() as $key => $label)
            <x-filament::badge
                :drag-drop-select-option="$key"
                @if($isOptionDisabled($key, $label))
                    class="w-full p-6 option_disabled"
                @else
                    class="w-full p-6"
                @endif
            >
                <x-filament::icon :icon="$getOptionIcon($key)" class="h-6 w-6"/>
                {{$label}}
            </x-filament::badge>
        @endforeach
    </div>

</x-filament::fieldset>
