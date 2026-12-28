@extends('layouts.admin')

@section('title', 'Categories')

@section('content')
<div class="admin-welcome">
    <div>
        <h1>Categories</h1>
        <p>Organize products with a simple category list for a cleaner storefront.</p>
    </div>
    <a href="{{ route('admin.categories.create') }}" class="admin-btn-outline">
        <i class="fas fa-plus me-2"></i> Add category
    </a>
</div>

@if (session('created') || session('updated') || session('deleted'))
    @php
        $modalTitle = session('created') ? 'Category created' : (session('updated') ? 'Category updated' : 'Category deleted');
        $modalName = session('created') ?? session('updated') ?? session('deleted');
        $modalText = session('created') ? 'was added successfully.' : (session('updated') ? 'was updated successfully.' : 'was deleted successfully.');
    @endphp
<div class="modal fade" id="categoryStatusModal" tabindex="-1" aria-labelledby="categoryStatusTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content success-modal">
            <div class="text-center modal-body">
                <div class="success-modal-icon">
                    <i class="fas fa-check"></i>
                </div>
                <h2 id="categoryStatusTitle">{{ $modalTitle }}</h2>
                <p><strong>{{ $modalName }}</strong> {{ $modalText }}</p>
                <button type="button" class="admin-btn-solid" data-bs-dismiss="modal">
                    ok
                </button>
            </div>
        </div>
    </div>
</div>
@endif

@if (session('error'))
    <div class="alert alert-danger admin-alert">{{ session('error') }}</div>
@endif

<div class="mb-4 row g-4">
    <div class="col-md-4">
        <article class="admin-stat admin-stat-teal">
            <i class="fas fa-layer-group"></i>
            <div>
                <span>Total categories</span>
                <strong>{{ $categories->count() }}</strong>
            </div>
        </article>
    </div>
</div>

<div class="admin-card table-card">
    <div class="table-card-head">
        <div>
            <h2>All categories</h2>

        </div>
    </div>

    @if ($categories->isEmpty())
        <div class="table-empty">
            <i class="fas fa-layer-group"></i>
            <h3>No categories yet</h3>
            <p>Create your first category to start organizing products.</p>
        </div>
    @else
        <div class="table-responsive">
            <table id="datatablesSimple" class="table mb-0 align-middle admin-table category-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Category Name</th>
                        <th>Type</th>
                        <th>Parent Category</th>
                        <th>Created By</th>
                        <th>Role</th>
                        <th>Created Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $category)
                        <tr>
                            <td class="text-muted">{{ $loop->iteration }}</td>
                            <td>
                                <div class="category-cell">
                                    @if ($category->image_url)
                                        <img src="{{ $category->image_url }}" alt="{{ $category->category_name }}" class="table-thumb">
                                    @else
                                        <span class="category-avatar">{{ strtoupper(substr($category->category_name, 0, 1)) }}</span>
                                    @endif
                                    <div>
                                        <strong>{{ $category->category_name }}</strong>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($category->parent_id)

                                    <span class="badge bg-info">
                                        Child
                                    </span>

                                @else

                                <span class="badge bg-primary">
                                   Parent
                                </span>

                            @endif
                            </td>
                              <td>
                    {{ $category->parent?->category_name ?? '-' }}
                </td>
                 <td>
                    {{ $category->user?->name ?? 'N/A' }}
                </td>
                <td>
                    @if($category->user?->role?->name === 'admin')

                        <span class="badge bg-danger">
                            Admin
                        </span>

                    @elseif($category->user?->role?->name === 'vendor')

                        <span class="badge bg-success">
                            Vendor
                        </span>

                    @else

                        <span class="badge bg-secondary">
                            {{ $category->user?->role?->name ?? 'N/A' }}
                        </span>

                    @endif
                </td>
                            <td>{{ $category->created_at?->format('M d, Y') }}</td>
                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="action-btn action-edit" title="Edit">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Delete this category?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-btn action-delete" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection

@push('scripts')
@if (session('created') || session('updated') || session('deleted'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modal = new bootstrap.Modal(document.getElementById('categoryStatusModal'));
        modal.show();
    });
</script>
@endif
@endpush
