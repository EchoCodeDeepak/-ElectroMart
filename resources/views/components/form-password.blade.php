@props([
    'name' => 'password',
    'label' => 'Password',
    'confirm' => true,
    'required' => true,
    'minLength' => 8,
    'help' => '',
])

@php
    $confirmName = $name . '_confirmation';
    $hasError = $errors->has($name) || $errors->has($confirmName);
@endphp

<div class="field-group">
    <label for="{{ $name }}" class="field-label">
        {{ $label }}
        @if($required)
            <span class="text-red-500">*</span>
        @endif
    </label>
    <div class="relative">
        <input
            type="password"
            id="{{ $name }}"
            name="{{ $name }}"
            placeholder="Enter {{ strtolower($label) }}"
            data-validation="password"
            @if($required) required @endif
            minlength="{{ $minLength }}"
            class="field-input {{ $hasError ? 'field-error' : '' }}"
            autocomplete="new-password"
        />
        <button type="button" class="password-toggle absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600" data-target="{{ $name }}">
            <i class="fas fa-eye"></i>
        </button>
    </div>
    @error($name)
        <p class="field-message">{{ $message }}</p>
    @enderror
    @if($help && !$hasError)
        <small class="field-help">{{ $help }}</small>
    @endif
</div>

@if($confirm)
<div class="field-group">
    <label for="{{ $confirmName }}" class="field-label">
        Confirm {{ $label }}
        @if($required)
            <span class="text-red-500">*</span>
        @endif
    </label>
    <div class="relative">
        <input
            type="password"
            id="{{ $confirmName }}"
            name="{{ $confirmName }}"
            placeholder="Confirm {{ strtolower($label) }}"
            @if($required) required @endif
            minlength="{{ $minLength }}"
            class="field-input"
            autocomplete="new-password"
        />
        <button type="button" class="password-toggle absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600" data-target="{{ $confirmName }}">
            <i class="fas fa-eye"></i>
        </button>
    </div>
    @error($confirmName)
        <p class="field-message">{{ $message }}</p>
    @enderror
</div>
@endif