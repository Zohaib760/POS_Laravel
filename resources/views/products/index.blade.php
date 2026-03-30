@extends('layouts.app')
@section('page-title', 'Products')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <div>
        <h5 class="fw-semibold mb-1">Product Inventory</h5>
        <p class="text-muted mb-0" style="font-size:.83rem;">Manage your product catalog and stock levels.</p>
    </div>
    <a href="{{ route('products.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Add Product
    </a>
</div>

{{-- Search --}}
<div class="table-card mb-3">
    <div class="p-3">
        <form action="{{ route('products.index') }}" method="GET">
            <div class="input-group">
                <span class="input-group-text" style="border-radius:8px 0 0 8px; background:var(--surface-2); border-color:var(--border);">
                    <i class="bi bi-search text-muted"></i>
                </span>
                <input type="text" class="form-control" name="search" value="{{ $search }}"
                       placeholder="Search by product name or barcode..." style="border-left:0;">
                <button class="btn btn-primary" style="border-radius:0 8px 8px 0;">Search</button>
            </div>
        </form>
    </div>
</div>

{{-- Products Table --}}
<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Product Name</th>
                    <th>Barcode</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td class="text-muted">{{ $product->id }}</td>
                    <td class="fw-medium">{{ $product->name }}</td>
                    <td>
                        @if($product->barcode)
                            <code style="font-size:.8rem;">{{ $product->barcode }}</code>
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td class="fw-medium">${{ number_format($product->price, 2) }}</td>
                    <td>{{ $product->quantity }}</td>
                    <td>
                        @if($product->quantity == 0)
                            <span class="badge-stock-out">Out of Stock</span>
                        @elseif($product->isLowStock())
                            <span class="badge-stock-low">Low Stock</span>
                        @else
                            <span class="badge-stock-ok">In Stock</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-outline-primary me-1" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline"
                              onsubmit="return confirmDelete(this, '{{ addslashes($product->name) }}')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4">
                        <i class="bi bi-inbox text-muted" style="font-size:2rem;"></i>
                        <p class="text-muted mt-2 mb-0">No products found.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($products->hasPages())
    {{-- <div class="p-3 border-top">
        {{ $products->withQueryString()->links() }}
    </div> --}}

    <div class="p-3 border-top">
    {{ $products->withQueryString()->links('pagination::bootstrap-5') }}
</div>
    @endif
</div>
@endsection
