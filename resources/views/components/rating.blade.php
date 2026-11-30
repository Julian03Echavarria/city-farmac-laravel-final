@props([
    'score' => 0,
    'max' => 5,
])

@php
    $rounded = max(0, min((int) $max, (int) round((float) $score)));
@endphp

<div class="text-warning small" aria-label="Valoración {{ $rounded }} de {{ $max }}">
    @for ($i = 1; $i <= $max; $i++)
        <i class="bi {{ $i <= $rounded ? 'bi-star-fill' : 'bi-star' }}"></i>
    @endfor
    <span class="text-muted ms-1">({{ number_format((float) $score, 1) }})</span>
</div>