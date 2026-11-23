@props(['type' => 'info', 'title' => null])

@php
    $styles = [
        'info' => ['kb-alert-info', 'circle-info'],
        'warning' => ['kb-alert-warning', 'triangle-alert'],
        'danger' => ['kb-alert-danger', 'octagon-alert'],
        'success' => ['kb-alert-success', 'circle-check'],
    ];
    [$class, $icon] = $styles[$type] ?? $styles['info'];
@endphp

<div class="kb-alert {{ $class }}" role="alert">
    <x-icon :name="$icon" class="kb-alert-icon" />
    <div class="kb-alert-body">
        @if ($title)
            <div class="kb-alert-title">{{ $title }}</div>
        @endif
        <div class="kb-alert-content">{{ $slot }}</div>
    </div>
</div>