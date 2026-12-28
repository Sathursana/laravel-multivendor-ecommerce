<div class="admin-field col-12">
    <label>Product attributes</label>
    <p class="admin-field-hint mb-2">Optional. Add size, color, or other options. Leave blank if none.</p>

    @error('attributes')
        <span class="admin-field-error d-block mb-2">{{ $message }}</span>
    @enderror
    @error('attributes.*.attribute_name')
        <span class="admin-field-error d-block mb-2">{{ $message }}</span>
    @enderror
    @error('attributes.*.attribute_value')
        <span class="admin-field-error d-block mb-2">{{ $message }}</span>
    @enderror

    <div id="attributesContainer">
        @php
            $oldAttributes = old('attributes', [['attribute_name' => '', 'attribute_value' => '']]);
        @endphp
        @foreach ($oldAttributes as $index => $attribute)
            <div class="mb-2 attribute-row row g-2">
                <div class="col-md-5">
                    <input type="text" name="attributes[{{ $index }}][attribute_name]" class="form-control"
                        value="{{ $attribute['attribute_name'] ?? '' }}" placeholder="Attribute name e.g. Size">
                </div>
                <div class="col-md-5">
                    <input type="text" name="attributes[{{ $index }}][attribute_value]" class="form-control"
                        value="{{ $attribute['attribute_value'] ?? '' }}" placeholder="Value e.g. XL">
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-danger removeAttribute" aria-label="Remove attribute">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        @endforeach
    </div>

    <button type="button" id="addAttribute" class="mt-2 admin-btn-solid">
        <i class="fas fa-plus me-2"></i>
        Add Attribute
    </button>
</div>
