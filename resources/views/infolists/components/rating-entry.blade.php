<x-dynamic-component
    :component="$getEntryWrapperView()"
    :entry="$entry"
>
    <div {{ $getExtraAttributeBag() }}>
        <x-filament-review-rateable::stars :value="$getState()" :max="$getMaxRating()" />
    </div>
</x-dynamic-component>
