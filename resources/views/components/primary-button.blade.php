@props([
    'type' => 'submit',     
    'variant' => 'primary', 
    'onclick' => null       
])

<button 
    type="{{ $type }}" 
    @if($onclick) onclick="{{ $onclick }}" @endif
    {{ $attributes->merge(['class' => "btn btn-$variant w-100"]) }}
>
    {{ $slot }}
</button>