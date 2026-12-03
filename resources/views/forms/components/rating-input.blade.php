@php
    $min = $getMinRating();
    $max = $getMaxRating();
    $isDisabled = $isDisabled();
@endphp

<x-dynamic-component
    :component="$getFieldWrapperView()"
    :field="$field"
>
    <div
        x-data="{ state: $wire.$entangle(@js($getStatePath())), hover: 0 }"
        {{ $getExtraAttributeBag()->merge(['style' => 'display: inline-flex; align-items: center; gap: 0.25rem;']) }}
    >
        @for ($star = 1; $star <= $max; $star++)
            <button
                type="button"
                @disabled($isDisabled || $star < $min)
                x-on:click="state = {{ $star }}"
                x-on:mouseenter="hover = {{ $star }}"
                x-on:mouseleave="hover = 0"
                aria-label="{{ $star }} / {{ $max }}"
                style="padding: 0; background: none; border: 0; cursor: {{ $isDisabled ? 'default' : 'pointer' }};"
            >
                <svg
                    viewBox="0 0 24 24"
                    aria-hidden="true"
                    style="width: 1.75rem; height: 1.75rem;"
                    x-bind:style="{ fill: (hover || Number(state) || 0) >= {{ $star }} ? '#f59e0b' : '#d1d5db' }"
                >
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.006 5.404.434c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.434 2.082-5.005Z" />
                </svg>
            </button>
        @endfor

        @unless ($isDisabled)
            <button
                type="button"
                x-show="state"
                x-on:click="state = null"
                style="margin-inline-start: 0.5rem; font-size: 0.75rem; background: none; border: 0; cursor: pointer; opacity: 0.6;"
            >
                {{ __('filament-review-rateable::review-rateable.actions.clear') }}
            </button>
        @endunless
    </div>
</x-dynamic-component>
