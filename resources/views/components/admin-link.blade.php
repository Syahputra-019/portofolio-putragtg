@props(['href', 'active' => false])

<a href="{{ $href }}" {{ $attributes->class([
    'font-mono text-xs transition',
    'text-cyan' => $active,
    'text-muted hover:text-cyan' => ! $active,
]) }}>{{ $slot }}</a>