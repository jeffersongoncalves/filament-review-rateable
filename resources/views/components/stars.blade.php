@props([
    'value' => null,
    'max' => 5,
    'showValue' => true,
])

@php
    // ponytail: rounds to whole stars; the numeric value next to them keeps the precision.
    $filled = is_numeric($value) ? (int) round((float) $value) : 0;
@endphp

<div {{ $attributes->merge(['style' => 'display: inline-flex; align-items: center; gap: 0.125rem;']) }}>
    @for ($star = 1; $star <= $max; $star++)
        <svg
            viewBox="0 0 24 24"
            aria-hidden="true"
            style="width: 1.125rem; height: 1.125rem; fill: {{ $star <= $filled ? '#f59e0b' : '#d1d5db' }};"
        >
            <path fill-rule="evenodd" clip-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.006 5.404.434c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.434 2.082-5.005Z" />
        </svg>
    @endfor

    @if ($showValue && is_numeric($value))
        <span style="margin-inline-start: 0.375rem; font-size: 0.875rem;">{{ number_format((float) $value, 1) }}</span>
    @endif

    <span class="sr-only">{{ is_numeric($value) ? number_format((float) $value, 1) : '-' }} / {{ $max }}</span>
</div>
