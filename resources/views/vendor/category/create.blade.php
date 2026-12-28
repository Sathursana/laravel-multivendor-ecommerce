@extends('layouts.vendor')

@section('title', 'Add Category')

@section('content')

    <div class="admin-welcome vendor-welcome">
        <div>
            <h1>Add Category</h1>
            <p>Create a category for your store catalog.</p>
        </div>

        <a href="{{ route('vendor.categories.index') }}" class="admin-btn-outline">
            <i class="fas fa-arrow-left me-2"></i>
            Back
        </a>
    </div>

    <div class="row g-4">
        <div class="col-xl-12 col-lg-12">
            <div class="admin-card form-card">
                <div class="form-card-head">
                    <div>
                        <h2>Category Details</h2>
                        <p class="mb-0">
                            Add a parent category or create a child category.
                        </p>
                    </div>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('vendor.categories.store') }}" class="admin-form" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 col-sm-12">
                            <div class="admin-field">
                                <label for="category_name">
                                    Category Name
                                    <span class="text-danger">*</span>
                                </label>
                                <div
                                    class="admin-input
                        @error('category_name') is-invalid @enderror">
                                    <i class="fas fa-tag"></i>
                                    <input id="category_name" type="text" name="category_name"
                                        value="{{ old('category_name') }}" placeholder="e.g. Electronics" required
                                        maxlength="255" autocomplete="off">
                                </div>

                                @error('category_name')
                                    <span class="admin-field-error">
                                        {{ $message }}
                                    </span>
                                @else
                                    <span class="admin-field-hint">
                                        Use a short and clear category name.
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-12">
                            <div class=" admin-field">
                                <label>
                                    Category Type
                                    <span class="text-danger">*</span>
                                </label>

                                <div class="category-type-options">
                                    <label class="category-type-card" for="category_parent">
                                        <input id="category_parent" type="radio" name="category_type" value="parent"
                                            {{ old('category_type', 'parent') === 'parent' ? 'checked' : '' }}>
                                        <div class="category-type-content">
                                            <div class="category-type-icon">
                                                <i class="fas fa-folder"></i>
                                            </div>
                                            <div>
                                                <strong>
                                                    Parent Category
                                                </strong>
                                                <span>
                                                    Main category for your store
                                                </span>
                                            </div>
                                        </div>
                                    </label>
                                    <label class="category-type-card" for="category_child">
                                        <input id="category_child" type="radio" name="category_type" value="child"
                                            {{ old('category_type') === 'child' ? 'checked' : '' }}>
                                        <div class="category-type-content">
                                            <div class="category-type-icon">
                                                <i class="fas fa-folder-open"></i>
                                            </div>
                                            <div>
                                                <strong>
                                                    Child Category
                                                </strong>
                                                <span>
                                                    Category under a parent category
                                                </span>
                                            </div>
                                        </div>
                                    </label>
                                </div>

                                @error('category_type')
                                    <span class="admin-field-error">
                                        {{ $message }}
                                    </span>
                                @enderror
                            </div>

                            <div class="mt-3 admin-field" id="parentSection" style="display: none;">
                                <label for="parent_id">
                                    Parent Category
                                    <span class="text-danger">*</span>
                                </label>

                                <div class="admin-input
                        @error('parent_id') is-invalid @enderror">
                                    <i class="fas fa-sitemap"></i>
                                    <select id="parent_id" name="parent_id">
                                        <option value="">
                                            Select Parent Category
                                        </option>

                                        @foreach ($parents as $parent)
                                            <option value="{{ $parent->id }}"
                                                {{ old('parent_id') == $parent->id ? 'selected' : '' }}>
                                                {{ $parent->category_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                @error('parent_id')
                                    <span class="admin-field-error">
                                        {{ $message }}
                                    </span>
                                @else
                                    <span class="admin-field-hint">
                                        Select one of your main categories.
                                    </span>
                                @enderror
                            </div>
                        </div>

                        @include('partials.image-upload-field', [
                            'name' => 'image',
                            'label' => 'Category image',
                            'required' => true,
                            'hint' => 'Required. JPEG, JPG, PNG, or WEBP only. Max 2MB.',
                        ])

                        <div class="form-actions">
                            <a href="{{ route('vendor.categories.index') }}" class="admin-btn-ghost">
                                Cancel
                            </a>

                            <button type="submit" class="admin-btn-solid">
                                <i class="fas fa-check me-2"></i>
                                Save Category
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection


@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const parentRadio =
                document.getElementById('category_parent');

            const childRadio =
                document.getElementById('category_child');

            const parentSection =
                document.getElementById('parentSection');

            const parentSelect =
                document.getElementById('parent_id');


            function toggleParentCategory() {

                if (childRadio.checked) {

                    parentSection.style.display = 'block';

                    parentSelect.required = true;

                } else {

                    parentSection.style.display = 'none';

                    parentSelect.required = false;

                    parentSelect.value = '';

                }
            }


            parentRadio.addEventListener(
                'change',
                toggleParentCategory
            );

            childRadio.addEventListener(
                'change',
                toggleParentCategory
            );


            toggleParentCategory();

        });
    </script>
@endpush
