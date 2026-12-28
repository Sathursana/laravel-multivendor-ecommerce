@extends('layouts.admin')

@section('title', 'Add Category')

@section('content')

    <div class="admin-welcome">
        <div>
            <h1>Add Category</h1>
            <p>
                Create a parent or child category for your catalog.
            </p>
        </div>

        <a href="{{ route('admin.categories.index') }}" class="admin-btn-outline">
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
                            Enter the category information below.
                        </p>
                    </div>
                </div>


                <form method="POST" action="{{ route('admin.categories.store') }}" class="admin-form" enctype="multipart/form-data">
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
                                        Use a short, shopper-friendly category name.
                                    </span>
                                @enderror
                            </div>
                        </div>


                        <div class="col-md-6 col-sm-12">
                            <div class="admin-field">
                                <label>
                                    Category Type
                                    <span class="text-danger">*</span>
                                </label>


                                <div class="category-type-options">
                                    {{-- Parent --}}
                                    <label class="category-type-card" for="category_parent">
                                        <input type="radio" name="category_type" id="category_parent" value="parent"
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
                                                    Main catalog category
                                                </span>
                                            </div>
                                        </div>
                                    </label>


                                    {{-- Child --}}
                                    <label class="category-type-card" for="category_child">
                                        <input type="radio" name="category_type" id="category_child" value="child"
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
                                                    Category inside another category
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


                            <div class="admin-field" id="parentCategorySection" style="display: none;">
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

                                                @if ($parent->user)
                                                    - {{ $parent->user->name }}
                                                @endif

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
                                        Choose the main category this category belongs to.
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
                            <a href="{{ route('admin.categories.index') }}" class="admin-btn-ghost">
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


        {{-- <div class="col-xl-5 col-lg-4">
        <div class="admin-card preview-card">
            <h2>Live Preview</h2>

            <div class="category-cell preview-row">

                <span
                    class="category-avatar"
                    id="previewAvatar"
                >
                    C
                </span>

                <div>

                    <strong id="previewName">
                        Category Name
                    </strong>

                    <small id="previewType">
                        Parent Category
                    </small>

                </div>

            </div>


            <div
                class="preview-parent-info"
                id="previewParentSection"
                style="display: none;"
            >

                <span>
                    <i class="fas fa-sitemap me-2"></i>
                    Parent:
                </span>

                <strong id="previewParent">
                    -
                </strong>

            </div>


            <ul class="preview-tips">

                <li>
                    <i class="fas fa-check"></i>
                    Keep names clear and easy to understand
                </li>

                <li>
                    <i class="fas fa-check"></i>
                    Use parent categories for main sections
                </li>

                <li>
                    <i class="fas fa-check"></i>
                    Use child categories for more specific products
                </li>

                <li>
                    <i class="fas fa-check"></i>
                    Products can be assigned to these categories
                </li>

            </ul>

        </div>

    </div> --}}

    </div>

@endsection
@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const nameInput =
                document.getElementById('category_name');
            const parentRadio =
                document.getElementById('category_parent');
            const childRadio =
                document.getElementById('category_child');
            const parentSection =
                document.getElementById('parentCategorySection');
            const parentSelect =
                document.getElementById('parent_id');


            const previewName =
                document.getElementById('previewName');

            const previewAvatar =
                document.getElementById('previewAvatar');

            const previewType =
                document.getElementById('previewType');

            const previewParentSection =
                document.getElementById('previewParentSection');

            const previewParent =
                document.getElementById('previewParent');


            function updateNamePreview() {

                const inputValue =
                    nameInput.value.trim();

                const name =
                    inputValue || 'Category Name';

                previewName.textContent = name;

                previewAvatar.textContent =
                    inputValue ?
                    inputValue.charAt(0).toUpperCase() :
                    'C';
            }



            function updateCategoryType() {


                if (childRadio.checked) {

                    parentSection.style.display = 'block';

                    parentSelect.required = true;

                    previewType.textContent =
                        'Child Category';

                    previewParentSection.style.display =
                        'block';

                    updateParentPreview();

                    return;
                }




                parentSection.style.display = 'none';

                parentSelect.required = false;

                previewType.textContent =
                    'Parent Category';

                previewParentSection.style.display =
                    'none';
            }


            function updateParentPreview() {

                if (!parentSelect.value) {

                    previewParent.textContent =
                        'Not selected';

                    return;
                }


                const selectedOption =
                    parentSelect.options[
                        parentSelect.selectedIndex
                    ];

                previewParent.textContent =
                    selectedOption.text.trim();
            }


            nameInput.addEventListener(
                'input',
                updateNamePreview
            );


            parentRadio.addEventListener(
                'change',
                updateCategoryType
            );


            childRadio.addEventListener(
                'change',
                updateCategoryType
            );


            parentSelect.addEventListener(
                'change',
                updateParentPreview
            );


            updateNamePreview();

            updateCategoryType();

        });
    </script>
@endpush
