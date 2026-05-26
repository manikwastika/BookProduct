{{-- sama = transition-all rounded-full px-4 py-1.5 --}}
{{-- active = bg-amber-500 text-white --}}
{{-- non active = hover:bg-gray-300 --}}

@props(['href', 'current' => 'false', 'currentPage' => ''])

@php
    if ($current) {
        $clases = 'bg-amber-500 text-white';
        $currentPage = 'page';
    } else {
        $clases = 'hover:bg-gray-300';
    }
@endphp

<a href="{{ $href }}"
    {{ $attributes->merge(['class' => $clases, 'currentPage' => $currentPage]) }}>{{ $slot }}</a>
