<footer class="admin-footer">
    <div class="container-fluid px-4">
        <div class="d-flex flex-column flex-sm-row align-items-center justify-content-between gap-2">
            <div>&copy; {{ date('Y') }} Ecommerce Vendor Studio</div>
            <div class="d-flex gap-3">
                <a href="{{ route('home') }}">Storefront</a>
                <a href="{{ route('vendor.dashboard') }}">Dashboard</a>
            </div>
        </div>
    </div>
</footer>
