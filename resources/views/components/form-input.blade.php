@props(['name', 'label', 'type' => 'text', 'placeholder' => '', 'value' => '', 'validation' => '', 'required' => false, 'readonly' => false, 'disabled' => false, 'help' => '', 'rows' => 3])

<div class="mb-3">
    <label for="{{ $name }}" class="form-label fw-500">
        {{ $label }}
        @if($required)
            <span class="text-danger">*</span>
        @endif
    </label>

    @if($type === 'textarea')
        <textarea
            id="{{ $name }}"
            name="{{ $name }}"
            class="form-control @error($name) is-invalid @enderror"
            placeholder="{{ $placeholder }}"
            rows="{{ $rows }}"
            @if($validation) data-validation="{{ $validation }}" @endif
            @if($required) required @endif
            @if($readonly) readonly @endif
            @if($disabled) disabled @endif
        >{{ old($name, $value) }}</textarea>
    @else
        <input
            type="{{ $type }}"
            id="{{ $name }}"
            name="{{ $name }}"
            class="form-control @error($name) is-invalid @enderror"
            placeholder="{{ $placeholder }}"
            value="{{ old($name, $value) }}"
            @if($validation) data-validation="{{ $validation }}" @endif
            @if($required) required @endif
            @if($readonly) readonly @endif
            @if($disabled) disabled @endif
        />
    @endif

    @error($name)
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror

    @if($help && !$errors->has($name))
        <small class="form-text text-muted d-block mt-1">{{ $help }}</small>
    @endif
</div>
