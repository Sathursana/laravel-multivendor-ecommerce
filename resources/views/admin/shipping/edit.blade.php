@extends('layouts.admin')

@section('title', 'Shipping amounts')

@section('content')
<div class="admin-welcome">
    <div>
        <h1>Shipping amounts</h1>
        <p>Set the checkout shipping cost for each delivery method. Leave free-over empty if that method is never free.</p>
    </div>
</div>

@if (session('updated'))
    <div class="alert alert-success admin-alert">
        {{ session('updated') }} updated successfully.
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger admin-alert">{{ $errors->first() }}</div>
@endif

<div class="row g-4">
    <div class="col-xl-8 col-lg-10">
        <div class="admin-card form-card">
            <div class="form-card-head">
                <div>
                    <h2>Delivery methods</h2>
                    <p class="mb-0">These amounts are shown to customers at checkout in LKR.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.shipping.update') }}" class="admin-form">
                @csrf
                @method('PUT')

                @forelse ($rates as $rate)
                    <div class="admin-card mb-3" style="box-shadow: none; border: 1px solid #eef4f4;">
                        <div class="admin-card-head">
                            <h2>{{ $rate->name }}</h2>
                        </div>
                        <div class="p-3">
                            <input type="hidden" name="rates[{{ $rate->id }}][method]" value="{{ $rate->method }}">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="admin-field">
                                        <label for="name-{{ $rate->id }}">Display name</label>
                                        <div class="admin-input @error('rates.'.$rate->id.'.name') is-invalid @enderror">
                                            <i class="fas fa-truck"></i>
                                            <input
                                                id="name-{{ $rate->id }}"
                                                type="text"
                                                name="rates[{{ $rate->id }}][name]"
                                                value="{{ old('rates.'.$rate->id.'.name', $rate->name) }}"
                                                required
                                            >
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="admin-field">
                                        <label for="cost-{{ $rate->id }}">Shipping amount (Rs.)</label>
                                        <div class="admin-input @error('rates.'.$rate->id.'.cost') is-invalid @enderror">
                                            <i class="fas fa-money-bill"></i>
                                            <input
                                                id="cost-{{ $rate->id }}"
                                                type="number"
                                                name="rates[{{ $rate->id }}][cost]"
                                                value="{{ old('rates.'.$rate->id.'.cost', $rate->cost) }}"
                                                min="0"
                                                step="0.01"
                                                required
                                            >
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="admin-field">
                                        <label for="free-{{ $rate->id }}">Free over (Rs.)</label>
                                        <div class="admin-input @error('rates.'.$rate->id.'.free_over_amount') is-invalid @enderror">
                                            <i class="fas fa-gift"></i>
                                            <input
                                                id="free-{{ $rate->id }}"
                                                type="number"
                                                name="rates[{{ $rate->id }}][free_over_amount]"
                                                value="{{ old('rates.'.$rate->id.'.free_over_amount', $rate->free_over_amount) }}"
                                                min="0"
                                                step="0.01"
                                                placeholder="Leave empty for no free shipping"
                                            >
                                        </div>
                                        <span class="admin-field-hint">Optional. Example: 5000 makes this method free above Rs. 5,000.</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted">No shipping methods found. Run migrations to create the default rates.</p>
                @endforelse

                @if ($rates->isNotEmpty())
                    <div class="form-actions">
                        <button type="submit" class="admin-btn-solid">
                            <i class="fas fa-check me-2"></i> Save shipping amounts
                        </button>
                    </div>
                @endif
            </form>
        </div>
    </div>
</div>
@endsection
