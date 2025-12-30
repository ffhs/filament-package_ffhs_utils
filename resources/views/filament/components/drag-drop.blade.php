@php
    use Ffhs\FfhsUtils\FfhsUtilsServiceProvider;
    use Filament\Support\Facades\FilamentAsset;
@endphp

<x-dynamic-component :component="$getFieldWrapperView()" :field="$field" xmlns:x-filament="http://www.w3.org/1999/html">

    <div
        wire:ignore.self
        x-load
        x-load-src="{{FilamentAsset::getAlpineComponentSrc('drag-drop', FfhsUtilsServiceProvider::$assetName)}}"
        x-load-css="['{{FilamentAsset::getStyleHref('drag-drop', package: FfhsUtilsServiceProvider::$assetName)}}']"
        x-data="dragDropGroup({
            group: @js($getGroup()),
            canSort: @js($canBeSorted()),
{{--            state: $wire.$entangle('{{ $getStatePath() }}'),--}}
            statePath: @js($getStatePath()),
            wire: $wire,
            orderKey: @js($getOrderKey()),
            live: @js($isLive()),
        })"
        wire:loading.class="opacity-50"
        wire:loading.attr="disabled"
        class="drag-drop--group"
    >
        <x-filament::fieldset
            class="grid grid-cols-[var(--cols-default)] lg:grid-cols-[var(--cols-lg)] gap-6 drag-drop__hover-effect drag-drop__fieldset"
            style="
                --cols-default: repeat({{$getColumns('lg')}}, minmax(0, 1fr));
                --cols-lg: repeat({{$getColumns('lg')}}, minmax(0, 1fr));
                --cols-parent: {{$getColumns('lg')}};
                background: rgba(200, 200, 200, 0.1);
            "
        >
            @foreach($getRawState() ?? [] as $key => $itemState)

                @php
                    $itemSize = $getItemSize($key, $itemState) ?? 1;
                    if($itemSize === -1){
                        $classes = 'col-span-full';
                        $style = '';
                    }
                    else{
                        $gridColumn = $getItemColumn($key, $itemState);

                        $classes = 'col-span-[var(--col-span-item)]';
                        $style = '--col-span-item: min('. $itemSize .', var(--cols-parent)); ';

                        if($gridColumn){
                            $classes .= ' col-start-[var(--col-start-item)]';
                            $style .= ' --col-start-item: ' . $gridColumn .'; ';
                        }

                    }
                @endphp

                <div style="
                    touch-action: pan-y;
                    {{$style}};
                    "
                     class="{{$classes}}"
                >
                    <x-filament::fieldset class="fi-section">
                        <x-slot name="label">
                            <span class="flex gap-2">
                                <x-filament::icon :icon="$getItemIcon($key, $itemState)" class="h-4.5 w-4.5 mt-0.75"/>
                                {!!$getItemLabel($key, $itemState)!!}
                            </span>
                        </x-slot>
                        <div class="m-1">
                            {{$getChildSchema($key)}}
                        </div>
                    </x-filament::fieldset>
                </div>
            @endforeach


        </x-filament::fieldset>


    </div>
</x-dynamic-component>
