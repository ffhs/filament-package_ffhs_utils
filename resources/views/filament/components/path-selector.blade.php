@php use Ffhs\FfhsUtils\FfhsUtilsServiceProvider;use Filament\Support\Facades\FilamentAsset; @endphp
<x-dynamic-component
    :component="$getFieldWrapperView()"
    :field="$field"
>
    <span
        x-load-css="[@js(FilamentAsset::getStyleHref('path_selector', package: FfhsUtilsServiceProvider::$assetName))]"></span>

    <div
        x-load
        x-load-src="{{ FilamentAsset::getAlpineComponentSrc('path_selector', FfhsUtilsServiceProvider::$assetName) }}"
        class="w-full"
        x-data="pathSelector({
            state: $wire.$entangle('{{ $getStatePath() }}'),
            items {!! filled($getItemsJs()) ? '() {'.$getItemsJs()  .'}' : ':'. Illuminate\Support\Js::from($getItems()) !!},
            types: @js($getTypes()),
            compactMode: @js($isCompact())
        })"
    >

        <!-- Select-Gruppe -->
        <div class="path_selector__select_group gap-2">
            <div class="fi-input-wrp fi-fo-select fi-fo-select-native">

                <!-- Kompakte Darstellung -->
                <template x-if="compactMode && isCompacted">
                    <div class="fi-input-wrp-content-ctn">
                        <button
                            type="button"
                            @click="expandFromCompact"
                            class="px-3 py-2 text-left w-full"
                            :title="state"
                        >
                            <span class="text-gray-500">…</span>
                            <span x-text="lastNonEmptyValue() || '—'"></span>
                        </button>
                    </div>
                </template>

                <!-- Normale Selects -->
                <template x-for="(select, index) in selects" :key="index">
                    <div
                        x-show="!compactMode || !isCompacted || manuallyExpanded"
                        class="fi-input-wrp-content-ctn"
                    >
                        <select
                            class="fi-select-input"
                            x-model="select.value"
                            @blur="handleBlur"
                            @change="onChange(index)"
                            @focus="reloadOptions(index)"
                            x-ref="select"
                        >
                            <option value="">{{ $getPlaceholder() }}</option>
                            <template x-for="opt in select.options" :key="opt">
                                <option :value="opt" :selected="opt === select.value" x-text="opt"></option>
                            </template>
                        </select>
                    </div>
                </template>

            </div>
        </div>

    </div>
</x-dynamic-component>
