@php
    use Ffhs\FfhsUtils\FfhsUtilsServiceProvider;
    use Filament\Support\Facades\FilamentAsset;
@endphp
<div
    class="select-none"
    x-load
    x-load-src="{{FilamentAsset::getAlpineComponentSrc('drag-drop_action', FfhsUtilsServiceProvider::$assetName)}}"
    x-data="dragDropAction({
            group: '{{$getDragGroup()}}',
            wire: $wire,
            alpineClickHandler: @js($getAlpineClickHandler()),
            actionName: @js($getName()),
            actionContext: @js($getContext()),
            actionArguments: @js($getArguments()),
        })"
>
    {!! $toButtonHtmlPublic() !!}
</div>
