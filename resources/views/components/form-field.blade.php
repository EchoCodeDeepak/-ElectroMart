@props([
    'name' => '',
    'label' => '',
    'type' => 'text',
    'placeholder' => '',
    'value' => '',
    'required' => false,
    'readonly' => false,
    'disabled' => false,
    'help' => '',
    'rows' => 3,
    'validation' => '', 
    'class' => '',
    'id' => '',
])

@php
    $fieldId = $id ?: $name;
    $hasError = $errors->has($name);
@endphp

<div class="field-group">
    @if($label)
        <label for="{{ $fieldId }}" class="field-label">
            {{ $label }}
            @if($required)
                <span class="text-red-500">*</span>
            @endif
        </label>
    @endif

    @if($type === 'textarea')
        <textarea
            id="{{ $fieldId }}"
            name="{{ $name }}"
            placeholder="{{ $placeholder }}"
            rows="{{ $rows }}"
            @if($required) required @endif
            @if($readonly) readonly @endif
            @if($disabled) disabled @endif
            @if($validation) data-validation="{{ $validation }}" @endif
            class="field-textarea {{ $hasError ? 'field-error' : '' }} {{ $class }}"
        >{{ old($name, $value) }}</textarea>
    @elseif($type === 'select')
        <select
            id="{{ $fieldId }}"
            name="{{ $name }}"
            @if($required) required @endif
            @if($disabled) disabled @endif
            class="field-select {{ $hasError ? 'field-error' : '' }} {{ $class }}"
        >
            {{ $slot }}
        </select>
    @elseif($type === 'file')
        <input
            type="file"
            id="{{ $fieldId }}"
            name="{{ $name }}"
            @if($required) required @endif
            @if($disabled) disabled @endif
            @if($validation) data-validation="{{ $validation }}" @endif
            class="field-input file-input {{ $hasError ? 'field-error' : '' }} {{ $class }}"
        />
    @else
        <input
            type="{{ $type }}"
            id="{{ $fieldId }}"
            name="{{ $name }}"
            value="{{ old($name, $value) }}"
            placeholder="{{ $placeholder }}"
            @if($required) required @endif
            @if($readonly) readonly @endif
            @if($disabled) disabled @endif
            @if($validation) data-validation="{{ $validation }}" @endif
            class="field-input {{ $hasError ? 'field-error' : '' }} {{ $class }}"
        />
    @endif

    @error($name)
        <p class="field-message">{{ $message }}</p>
    @enderror

    @if($help && !$hasError)
        <small class="field-help">{{ $help }}</small>
    @endif
</div>