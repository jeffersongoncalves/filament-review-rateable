<div {{ $getExtraAttributeBag()->merge(['style' => 'padding: 0.5rem 0.75rem;']) }}>
    <x-filament-review-rateable::stars :value="$getState()" :max="$getMaxRating()" />
</div>
