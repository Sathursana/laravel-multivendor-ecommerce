@php
    $fieldName = $name ?? 'image';
    $fieldLabel = $label ?? 'Image';
    $currentUrl = $current ?? null;
    $isRequired = (bool) ($required ?? false);
    $fieldHint = $hint ?? 'Required. JPEG, JPG, PNG, or WEBP only. Max 2MB.';
    $previewId = $fieldName.'Preview';
    $placeholderId = $fieldName.'Placeholder';
    $errorId = $fieldName.'ClientError';
@endphp

<div class="admin-field col-md-6 col-sm-12">
    <label for="{{ $fieldName }}">
        {{ $fieldLabel }}
        @if ($isRequired)
            <span class="text-danger">*</span>
        @endif
    </label>
    <div class="image-upload @error($fieldName) is-invalid @enderror">
        <div class="image-upload-preview">
            <span class="image-upload-placeholder" id="{{ $placeholderId }}" @if ($currentUrl) hidden @endif>
                <i class="fas fa-image"></i>
            </span>
            <img src="{{ $currentUrl }}" alt="{{ $fieldLabel }} preview" id="{{ $previewId }}" @if (! $currentUrl) hidden @endif>
        </div>
        <div class="admin-input">
            <i class="fas fa-upload"></i>
            <input
                id="{{ $fieldName }}"
                type="file"
                name="{{ $fieldName }}"
                accept=".jpeg,.jpg,.png,.webp,image/jpeg,image/png,image/webp"
                data-preview="{{ $previewId }}"
                data-placeholder="{{ $placeholderId }}"
                data-error="{{ $errorId }}"
                data-allowed="jpeg,jpg,png,webp"
                @if ($isRequired && ! $currentUrl) required @endif
            >
        </div>
    </div>
    <span class="admin-field-error" id="{{ $errorId }}" @if (! $errors->has($fieldName)) hidden @endif>
        {{ $errors->first($fieldName) }}
    </span>
    @unless ($errors->has($fieldName))
        <span class="admin-field-hint">{{ $fieldHint }}</span>
    @endunless
</div>

@once
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const allowed = ['jpeg', 'jpg', 'png', 'webp'];

            document.querySelectorAll('input[type="file"][data-preview]').forEach(function (input) {
                input.addEventListener('change', function () {
                    const file = input.files && input.files[0];
                    const preview = document.getElementById(input.dataset.preview);
                    const placeholder = document.getElementById(input.dataset.placeholder);
                    const errorEl = document.getElementById(input.dataset.error);

                    if (!file) {
                        return;
                    }

                    const extension = (file.name.split('.').pop() || '').toLowerCase();

                    if (!allowed.includes(extension)) {
                        input.value = '';
                        if (preview) {
                            preview.hidden = true;
                            preview.removeAttribute('src');
                        }
                        if (placeholder) {
                            placeholder.hidden = false;
                        }
                        if (errorEl) {
                            errorEl.hidden = false;
                            errorEl.textContent = 'Only JPEG, JPG, PNG, or WEBP files are allowed.';
                        }
                        return;
                    }

                    if (errorEl) {
                        errorEl.hidden = true;
                        errorEl.textContent = '';
                    }

                    if (preview) {
                        preview.src = URL.createObjectURL(file);
                        preview.hidden = false;
                    }

                    if (placeholder) {
                        placeholder.hidden = true;
                    }
                });
            });
        });
    </script>
@endonce
