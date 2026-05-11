{{-- resources/views/components/sidebar-nav-link.blade.php --}}
{{--
    Usage:
    <x-sidebar-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
        <x-slot name="icon">...</x-slot>
        Dashboard
        <x-slot name="badge">5</x-slot>         (optional — gray badge)
        <x-slot name="badge_warning">3</x-slot>  (optional — orange badge)
    </x-sidebar-nav-link>
--}}

@props([
    'active' => false,
    'href'   => '#',
])

@php
$base    = 'flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-150 group';
$classes = $active
    ? $base . ' bg-blue-600/15 text-blue-400'
    : $base . ' text-gray-400 hover:bg-white/5 hover:text-gray-200';

$iconWrap = $active
    ? 'flex items-center justify-center w-8 h-8 rounded-lg bg-blue-600 flex-shrink-0 text-white'
    : 'flex items-center justify-center w-8 h-8 rounded-lg bg-white/5 flex-shrink-0 group-hover:bg-white/10';
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>

    {{-- Icon --}}
    @isset($icon)
        <span class="{{ $iconWrap }}">
            {{ $icon }}
        </span>
    @endisset

    {{-- Label --}}
    <span class="flex-1 leading-none">{{ $slot }}</span>

    {{-- Gray badge (e.g. product count) --}}
    @isset($badge)
        <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full
                      {{ $active ? 'bg-blue-600 text-white' : 'bg-white/10 text-gray-400' }}">
            {{ $badge }}
        </span>
    @endisset

    {{-- Warning/orange badge (e.g. pending orders) --}}
    @isset($badge_warning)
        <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-orange-500/20 text-orange-400">
            {{ $badge_warning }}
        </span>
    @endisset

</a>