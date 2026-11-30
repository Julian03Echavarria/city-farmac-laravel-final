@props([
    'type' => null,
    'message' => null,
])

@php
    $resolvedType = $type ?? (session('success') ? 'success' : (session('error') ? 'danger' : null));
    $resolvedMessage = $message ?? session('success') ?? session('error');
@endphp

@if ($resolvedMessage)
    <div class="alert alert-{{ $resolvedType ?? 'info' }} alert-dismissible fade show" role="alert">
        {{ $resolvedMessage }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
    </div>
@endif