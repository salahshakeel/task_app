@props([
    'label',
    'name',
    'type' => 'text',
    'value' => '',
    'required' => false,
    'useOld' => true,
    'showError' => true,
    'div_class' => 'mb-3 ',
])

<div class="{{ $div_class }}">
    <label class="form-label">{{ $label }}</label>

    <input 
        type="{{ $type }}"
        name="{{ $name }}"
        value="{{ $useOld ? old($name, $value) : $value }}"
        @if($required) required @endif
        class="form-control @if($showError) @error($name) is-invalid @enderror @endif"
    >

    @if($showError)
        @error($name)
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    @endif
</div>