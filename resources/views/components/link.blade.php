@props([
    'href',
    'label',
    'class'
])
<a href="{{ $href }}" class="{{ $class }}">
    {{ $label }}
</a>