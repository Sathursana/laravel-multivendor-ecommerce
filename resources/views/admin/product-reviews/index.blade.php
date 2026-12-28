@extends('layouts.admin')

@section('title', 'product-reviews')

@section('content')
<div class="admin-welcome">
    <div>
        <h1>Product Reviews</h1>
        <p>Organize Product Reviews</p>
    </div>

</div>

@if (session('created') || session('updated') || session('deleted'))
    @php
        $modalTitle = session('created') ? 'Product created' : (session('updated') ? 'Product updated' : 'Product deleted');
        $modalName = session('created') ?? session('updated') ?? session('deleted');
        $modalText = session('created') ? 'was added successfully.' : (session('updated') ? 'was updated successfully.' : 'was deleted successfully.');
    @endphp
<div class="modal fade" id="productReviewStatusModal" tabindex="-1" aria-labelledby="productStatusTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content success-modal">
            <div class="text-center modal-body">
                <div class="success-modal-icon">
                    <i class="fas fa-check"></i>
                </div>
                <h2 id="productReviewStatusTitle">{{ $modalTitle }}</h2>
                <p><strong>{{ $modalName }}</strong> {{ $modalText }}</p>
                <button type="button" class="admin-btn-solid" data-bs-dismiss="modal">
                    Continue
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
                <span>Total products</span>
                <strong>{{ $product_reviews->count() }}</strong>
            </div>
        </article>
    </div>
</div>

<div class="admin-card table-card">
    <div class="table-card-head">
        <div>
            <h2>All products</h2>

        </div>
    </div>

    @if ($product_reviews->isEmpty())
        <div class="table-empty">
            <i class="fas fa-layer-group"></i>
            <h3>No products yet</h3>
            <p>Create your first product.</p>
        </div>
    @else
        <div class="table-responsive">
            <table id="datatablesSimple" class="table mb-0 align-middle admin-table category-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock quantity</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($product_reviews as $item)
                        <tr>
                            <td class="text-muted">{{ $loop->iteration }}</td>
                            <td>
                                <div class="category-cell">
                                    <div>
                                        <strong>{{ $item->category_name }}</strong>
                                        <small>ID #{{ $category->id }}</small>
                                    </div>
                                </div>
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
        const modal = new bootstrap.Modal(document.getElementById('productReviewStatusModal'));
        modal.show();
    });
</script>
@endif
@endpush


