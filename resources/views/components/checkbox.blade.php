@props([
    'label',
    'name'
])

<div class="form-check mb-3">
    <input 
        type="checkbox" 
        name="{{ $name }}" 
        id="{{ $name }}"
        class="form-check-input"
    >
    <label class="form-check-label" for="{{ $name }}">
        {{ $label }}
    </label>
</div>