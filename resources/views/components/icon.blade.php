@props(['name' => 'circle-help', 'class' => ''])

@php
    $raw = trim((string) $name);
    $lucide = \Illuminate\Support\Str::startsWith($raw, 'bi-')
        ? \App\Support\IconMap::fromBi($raw)
        : $raw;
    $lucide = trim($lucide) !== '' ? $lucide : 'circle-help';
    $svgInner = \App\Support\IconMap::svg($lucide);
@endphp

<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="{{ trim('lucide '.$class) }}" data-lucide="{{ $lucide }}" aria-hidden="true">{!! $svgInner !!}</svg>
