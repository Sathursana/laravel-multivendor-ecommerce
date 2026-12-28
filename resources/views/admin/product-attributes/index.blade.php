@extends('layouts.admin')

@section('title', 'Product Attributes')

@section('content')
    <div class="admin-welcome">
        <div>
            <h1>Product Attributes</h1>
            <p>Manage product sizes, colors and other attributes.</p>
        </div>
        <a href="{{ route('admin.product-attributes.create') }}" class="admin-btn-outline">
            <i class="fas fa-plus me-2"></i> Add product Attributes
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
        <div class="modal fade" id="productAttributeStatusModal" tabindex="-1" aria-labelledby="productAttributeStatusTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content success-modal">
                    <div class="text-center modal-body">
                        <div class="success-modal-icon">
                            <i class="fas fa-check"></i>
                        </div>
                        <h2 id="productAttributeStatusTitle">{{ $modalTitle }}</h2>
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
                    <span>Total Product Attributes</span>
                    <strong>{{ $attributes->count() }}</strong>
                </div>
            </article>
        </div>
    </div>

    <div class="admin-card table-card">
        <div class="table-card-head">
            <div>
                <h2>All Product Attributes</h2>

            </div>
        </div>

        @if ($attributes->isEmpty())
            <div class="table-empty">
                <i class="fas fa-layer-group"></i>
                <h3>No products Attributes yet</h3>
                <p>Create your first product Attributes.</p>
            </div>
        @else
            <div class="table-responsive">
                <table id="datatablesSimple" class="table mb-0 align-middle admin-table category-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Product Name</th>
                            <th>Attribute Name</th>
                            <th>Attribute Value</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($attributes as $item)
                            <tr>
                                <td class="text-muted">{{ $loop->iteration }}</td>
                                <td>
                                    <div class="product-cell">
                                        <div>
                                            <strong>{{ $item->product?->name ?? '' }}</strong>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="product-cell">
                                        <div>
                                            <strong>{{ $item->attribute_name }}</strong>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="product-cell">
                                        <div>
                                            <strong>{{ $item->attribute_value }}</strong>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="table-actions">
                                        <a href="{{ route('admin.product-attributes.edit', $item) }}"
                                            class="action-btn action-edit" title="Edit">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.product-attributes.destroy', $item) }}"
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
                const modal = new bootstrap.Modal(document.getElementById('productAttributeStatusModal'));
                modal.show();
            });
        </script>
    @endif
@endpush
