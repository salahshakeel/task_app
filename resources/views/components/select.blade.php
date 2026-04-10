@props([
    'label' => '',
    'name',
    'options' => [],
    'selected' => '',
    'showError' => true,
    'placeholder' => null,
    'div_class',
    'class',
    'disable_select' => false
])

<div class="{{ $div_class ?? 'mb-3 ' }}">
    <label class="form-label">{{ $label  }}</label>
    <select 
        name="{{ $name }}" 
        class="{{ $class ?? '' }} form-select @if($showError && $errors->has($name)) is-invalid @endif"
        {{ $attributes }}
    >
        @if($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif
        @if($disable_select) 
            <option selected disabled>Please select</option>
          @endif
        @foreach($options as $val => $label)
            <option value="{{ $val }}" {{ $selected == $val ? 'selected' : '' }}>
                {{ $label }}
            </option>
            
        @endforeach
    </select>

    @if($showError)
        @error($name)
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    @endif
</div>