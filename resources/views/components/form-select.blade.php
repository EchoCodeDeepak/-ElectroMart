@props(['name', 'label', 'options' => [], 'value' => '', 'validation' => '', 'required' => false, 'readonly' => false, 'disabled' => false, 'help' => '', 'placeholder' => 'Select an option'])

<div class="mb-3">
    <label for="{{ $name }}" class="form-label fw-500">
        {{ $label }}
        @if($required)
            <span class="text-danger">*</span>
        @endif
    </label>

    <select
        id="{{ $name }}"
        name="{{ $name }}"
        class="form-select @error($name) is-invalid @enderror"
        @if($validation) data-validation="{{ $validation }}" @endif
        @if($required) required @endif
        @if($readonly) readonly @endif
        @if($disabled) disabled @endif
    >
        <option value="">{{ $placeholder }}</option>
        @foreach($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected(old($name, $value) == $optionValue)>
                {{ $optionLabel }}
            </option>
        @endforeach
    </select>

    @error($name)
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror

    @if($help && !$errors->has($name))
        <small class="form-text text-muted d-block mt-1">{{ $help }}</small>
    @endif
</div>
