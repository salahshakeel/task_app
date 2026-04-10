@props([
    'label',
    'name',
    'value' => '',
    'showError' => true,
    'rows' => 3,
    'class' => ''
])

<div class="mb-3">
    <label class="form-label">{{ $label }}</label>
    <textarea 
        name="{{ $name }}"
        rows="{{ $rows }}"
        class="form-control @if($showError && $errors->has($name)) is-invalid @endif {{ $class }}"
    >{{ $value }}</textarea>

    @if($showError)
        @error($name)
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    @endif
</div>