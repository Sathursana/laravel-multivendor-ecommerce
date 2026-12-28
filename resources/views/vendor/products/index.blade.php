@extends('layouts.vendor')

@section('title', 'Products')

@section('content')
    <div class="admin-welcome vendor-welcome">
        <div>
            <h1>Products</h1>
            <p>Organize products</p>
        </div>
        <a href="{{ route('vendor.products.create') }}" class="admin-btn-outline">
            <i class="fas fa-plus me-2"></i> Add product
        </a>
    </div>

    @if (session('created') || session('updated') || session('deleted'))
        @php
            $modalTitle = session('created')
                ? 'Product created'
                : (session('updated')
                    ? 'Product updated'
                    : 'Product deleted');
            $modalName = session('created') ?? (session('updated') ?? session('deleted'));
            $modalText = session('created')
                ? 'was added successfully.'
                : (session('updated')
                    ? 'was updated successfully.'
                    : 'was deleted successfully.');
        @endphp
        <div class="modal fade" id="productStatusModal" tabindex="-1" aria-labelledby="productStatusTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content success-modal">
                    <div class="text-center modal-body">
                        <div class="success-modal-icon">
                            <i class="fas fa-check"></i>
                        </div>
                        <h2 id="productStatusTitle">{{ $modalTitle }}</h2>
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
                    <span>Total products</span>
                    <strong>{{ $products->count() }}</strong>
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

        @if ($products->isEmpty())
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
                            <th>Attributes</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr>
                                <td class="text-muted">{{ $loop->iteration }}</td>
                                <td>
                                    <div class="product-cell">
                                        @if ($product->image_url)
                                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="table-thumb">
                                        @else
                                            <span class="category-avatar">{{ strtoupper(substr($product->name, 0, 1)) }}</span>
                                        @endif
                                        <div>
                                            <strong>{{ $product->name }}</strong>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="product-cell">
                                        <div>
                                            <strong>{{ $product->category->category_name }}</strong>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="product-cell">
                                        <div>
                                            <strong>{{ $product->price }}</strong>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="product-cell">
                                        <div>
                                            <strong>{{ $product->stock_quantity }}</strong>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @forelse($product->attributes->groupBy('attribute_name') as $attributeName => $attributes)
                                        <div class="mb-2">
                                            <strong>
                                                {{ $attributeName }}:
                                            </strong>

                                            @foreach ($attributes as $attribute)
                                                <span class="badge bg-secondary">
                                                    {{ $attribute->attribute_value }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @empty

                                        <span class="text-muted">
                                            No attributes
                                        </span>
                                    @endforelse

                                </td>
                                <td>{{ $product->created_at?->format('M d, Y') }}</td>
                                <td>
                                    <div class="table-actions">
                                        <a href="{{ route('vendor.products.edit', $product) }}"
                                            class="action-btn action-edit" title="Edit">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                        <form method="POST" action="{{ route('vendor.products.destroy', $product) }}"
                                            onsubmit="return confirm('Delete this category?');">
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
            document.addEventListener('DOMContentLoaded', function() {
                const modal = new bootstrap.Modal(document.getElementById('productStatusModal'));
                modal.show();
            });
        </script>
    @endif
@endpush
