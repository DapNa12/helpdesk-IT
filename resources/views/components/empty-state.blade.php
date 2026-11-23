@props([
    'icon' => 'search',
    'title' => 'Tidak ada data',
    'description' => null,
    'actionLabel' => null,
    'actionUrl' => null,
    'secondaryLabel' => null,
    'secondaryUrl' => null,
])

<div class="empty-state">
    <div class="empty-state-icon"><x-icon :name="$icon" /></div>
    <div class="empty-state-title">{{ $title }}</div>
    @if ($description)
        <p class="empty-state-desc">{{ $description }}</p>
    @endif
    @if (($actionLabel && $actionUrl) || ($secondaryLabel && $secondaryUrl))
        <div class="empty-state-actions">
            @if ($actionLabel && $actionUrl)
                <a href="{{ $actionUrl }}" class="btn btn-primary btn-sm px-3">{{ $actionLabel }}</a>
            @endif
            @if ($secondaryLabel && $secondaryUrl)
                <a href="{{ $secondaryUrl }}" class="btn btn-outline-secondary btn-sm px-3">{{ $secondaryLabel }}</a>
            @endif
        </div>
    @endif
</div>