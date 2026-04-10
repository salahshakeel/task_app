@props([
    'dismiss' => 'modal'
])

<button 
    type="button" 
    class="btn btn-outline-secondary w-100" 
    data-bs-dismiss="{{ $dismiss }}"
    {{ $attributes }}
>
    {{ $slot->isEmpty() ? 'Cancel' : $slot }}
</button>