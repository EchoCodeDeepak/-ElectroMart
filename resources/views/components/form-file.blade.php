@props(['name', 'label', 'accept' => 'image/*', 'maxSize' => 2048, 'required' => false, 'help' => '', 'multiple' => false])

<div class="mb-3">
    <label for="{{ $name }}" class="form-label fw-500">
        {{ $label }}
        @if($required)
            <span class="text-danger">*</span>
        @endif
    </label>

    <input
        type="file"
        id="{{ $name }}"
        name="{{ isset($multiple) && $multiple ? $name . '[]' : $name }}"
        class="form-control @error($name) is-invalid @enderror"
        accept="{{ $accept }}"
        data-max-size="{{ $maxSize }}"
        @if($required) required @endif
        @if($multiple) multiple @endif
    />

    @error($name)
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror

    @if($help && !$errors->has($name))
        <small class="form-text text-muted d-block mt-1">{{ $help }}</small>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('{{ $name }}');
    if (fileInput) {
        fileInput.addEventListener('change', function() {
            const maxSizeBytes = {{ $maxSize }} * 1024;
            
            for (let file of this.files) {
                if (file.size > maxSizeBytes) {
                    alert(`File "${file.name}" exceeds the maximum size of {{ $maxSize }}KB`);
                    this.value = '';
                    return;
                }
            }
        });
    }
});
</script>
