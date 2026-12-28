@extends('layouts.admin')

@section('title', 'Coupons')

@section('content')

<div class="admin-welcome">

    <div>
        <h1>Coupons & Discounts</h1>
        <p>Manage promotional discount codes.</p>
    </div>

    <a
        href="{{ route('admin.discounts.create') }}"
        class="admin-btn-solid"
    >
        <i class="fas fa-plus me-2"></i>
        Create Coupon
    </a>

</div>


@if(session('created'))

    <div class="alert alert-success">
        {{ session('created') }}
        created successfully.
    </div>

@endif


@if(session('updated'))

    <div class="alert alert-success">
        {{ session('updated') }}
        updated successfully.
    </div>

@endif


@if(session('deleted'))

    <div class="alert alert-success">
        {{ session('deleted') }}
        deleted successfully.
    </div>

@endif


<div class="admin-card">

    <div class="table-responsive">

        <table class="table align-middle">

            <thead>

                <tr>
                    <th>#</th>
                    <th>Code</th>
                    <th>Type</th>
                    <th>Value</th>
                    <th>Minimum Order</th>
                    <th>Maximum Discount</th>
                    <th>Start</th>
                    <th>Expiry</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>

            </thead>

            <tbody>

                @forelse($discounts as $discount)

                    <tr>
                        <td>{{ $discount->id }}</td>
                        <td>
                            <strong>
                                {{ $discount->code }}
                            </strong>
                        </td>
                        <td>
                            @if($discount->discount_type === 'percentage')
                                <span class="badge bg-primary">
                                    Percentage
                                </span>
                            @else
                                <span class="badge bg-info">
                                    Fixed
                                </span>
                            @endif
                        </td>
                        <td>
                            @if($discount->discount_type === 'percentage')
                                {{ number_format(
                                    (float) $discount->discount_value,
                                    2
                                ) }}%
                            @else
                                Rs.
                                {{ number_format(
                                    (float) $discount->discount_value,
                                    2
                                ) }}
                            @endif
                        </td>
                        <td>
                            @if($discount->minimum_order_amount)
                                Rs.
                                {{ number_format(
                                    (float) $discount->minimum_order_amount,
                                    2
                                ) }}
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            @if($discount->maximum_discount)
                                Rs.
                                {{ number_format(
                                    (float) $discount->maximum_discount,
                                    2
                                ) }}
                            @else
                                -
                            @endif
                        </td>
                        <td>

                            {{ $discount->starts_at
                                ? $discount->starts_at->format('M d, Y')
                                : '-'
                            }}
                        </td>
                        <td>
                            {{ $discount->expires_at
                                ? $discount->expires_at->format('M d, Y')
                                : '-'
                            }}
                        </td>
                        <td>
                            <form
                                action="{{ route(
                                    'admin.discounts.toggle-status',
                                    $discount
                                ) }}"
                                method="POST"
                            >
                                @csrf
                                @method('PATCH')
                                <button
                                    type="submit"
                                    class="btn btn-sm
                                    {{ $discount->is_active
                                        ? 'btn-success'
                                        : 'btn-secondary'
                                    }}"
                                >
                                    {{ $discount->is_active
                                        ? 'Active'
                                        : 'Inactive'
                                    }}
                                </button>
                            </form>
                        </td>
                        <td>
                            <div class="table-actions">
                                <a
                                href="{{ route(
                                    'admin.discounts.edit',
                                    $discount
                                ) }}"
                                class="action-btn action-edit"
                                title="Edit"
                                >
                                     <i class="fas fa-pen"></i>
                                </a>
                                <form
                                    action="{{ route(
                                        'admin.discounts.destroy',
                                        $discount
                                    ) }}"
                                    method="POST"
                                    class="d-inline"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        class="action-btn action-delete" title="Delete"
                                        onclick="return confirm(
                                            'Delete this coupon?'
                                        )"
                                    >
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td
                            colspan="10"
                            class="py-4 text-center"
                        >
                            No coupons found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $discounts->links() }}
    </div>
</div>

@endsection
