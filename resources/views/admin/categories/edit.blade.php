@extends('layouts.admin')

@section('title', 'Edit category')

@section('content')
    <div class="admin-welcome">
        <div>
            <h1>Edit category</h1>
            <p>Update this category name. This form works on any screen size.</p>
        </div>
        <a href="{{ route('admin.categories.index') }}" class="admin-btn-outline">
            <i class="fas fa-arrow-left me-2"></i> Back
        </a>
    </div>

    <div class="row g-4">
        <div class="col-xl-12 col-lg-12 col-sm-12">
            <div class="admin-card form-card">
                <div class="form-card-head">
                    <div>
                        <h2>Edit Category details</h2>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="admin-form"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6 col-sm-12">
                            <div class="admin-field">
                                <label for="category_name">Category name</label>
                                <div class="admin-input @error('category_name') is-invalid @enderror">
                                    <i class="fas fa-tag"></i>
                                    <input id="category_name" type="text" name="category_name"
                                        value="{{ old('category_name', $category->category_name) }}"
                                        placeholder="e.g. Electronics" required maxlength="255" autocomplete="off">
                                </div>
                                @error('category_name')
                                    <span class="admin-field-error">{{ $message }}</span>
                                @else
                                    <span class="admin-field-hint">Use a short, shopper-friendly name.</span>
                                @enderror
                            </div>

                        </div>
                        <div class="col-md-6 col-sm-12">
                            @include('partials.image-upload-field', [
                                'name' => 'image',
                                'label' => 'Category image',
                                'current' => $category->image_url,
                                'required' => !$category->image,
                                'hint' => $category->image
                                    ? 'Leave empty to keep the current image. New files must be JPEG, JPG, PNG, or WEBP.'
                                    : 'Required. JPEG, JPG, PNG, or WEBP only. Max 2MB.',
                            ])

                        </div>
                        <div class="form-actions">
                            <a href="{{ route('admin.categories.index') }}" class="admin-btn-ghost">Cancel</a>
                            <button type="submit" class="admin-btn-solid">
                                <i class="fas fa-check me-2"></i> Save category
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- <div class="col-xl-5 col-lg-4">
        <div class="admin-card preview-card">
            <h2>Live preview</h2>
            <div class="category-cell preview-row">
                <span class="category-avatar" id="previewAvatar">C</span>
                <div>
                    <strong id="previewName">Category name</strong>
                    <small>Category</small>
                </div>
            </div>
            <ul class="preview-tips">
                <li><i class="fas fa-check"></i> Keep names unique</li>
                <li><i class="fas fa-check"></i> Use clear shop section names</li>
                <li><i class="fas fa-check"></i> Products will use this category</li>
            </ul>
        </div>
    </div> --}}
    </div>
@endsection

@push('scripts')
    <script>
        (function() {
            const nameInput = document.getElementById('category_name');
            const previewName = document.getElementById('previewName');
            const previewAvatar = document.getElementById('previewAvatar');

            function updatePreview() {
                const name = (nameInput.value || 'Category name').trim();
                previewName.textContent = name || 'Category name';
                previewAvatar.textContent = (nameInput.value.trim() || 'C').charAt(0).toUpperCase();
            }

            nameInput.addEventListener('input', updatePreview);
            updatePreview();
        })();
    </script>
@endpush
