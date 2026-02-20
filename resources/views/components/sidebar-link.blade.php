@props(['active' => false])

@php
    $classes = $active
        ? 'bg-indigo-50 text-indigo-700 border-indigo-200'
        : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 border-transparent';
@endphp

<a {{ $attributes->merge(['class' => "group flex items-center gap-3 rounded-xl border px-3 py-2.5 text-sm font-medium transition $classes"]) }}>
    <span class="{{ $active ? 'text-indigo-700' : 'text-gray-400 group-hover:text-gray-600' }}">
        {{ $icon ?? '' }}
    </span>
    <span class="truncate">{{ $slot }}</span>
</a>
