@php
    use Ffhs\FfhsUtils\FfhsUtilsServiceProvider;
    use Filament\Support\Facades\FilamentAsset;
@endphp

<span class="fi-fo-field-label-content">
    {{$getLabel()}}
</span>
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
    class="select-none grid grid-cols-[var(--cols-default)] lg:grid-cols-[var(--cols-lg)] gap-6 mt-5"
    style="
                --cols-default: repeat({{$getColumns('lg')}}, minmax(0, 1fr));
                --cols-lg: repeat({{$getColumns('lg')}}, minmax(0, 1fr));"
>
    @foreach($getOptions() as $key => $label)
        <x-filament::badge
            :drag-drop-select-option="$key"
            class="flex items-center justify-center gap-2 px-3 py-2"
        >
            <div class="flex justify-center">
                <x-filament::icon :icon="$getOptionIcon($key)" class="h-6 w-6"/>
            </div>
            <span class="leading-none">{{ $label }}</span>
        </x-filament::badge>
    @endforeach
</div>

{{--@if($isOptionDisabled($key, $label))--}}
{{--    class="w-full p-6 option_disabled"--}}
{{--@else--}}
{{--    class="w-full p-6"--}}
{{--@endif--}}
