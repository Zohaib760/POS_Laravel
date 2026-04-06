@extends('layouts.app')
@section('page-title', 'Add Product')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="d-flex align-items-center gap-2 mb-3">
            <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h5 class="fw-semibold mb-0">Add New Product</h5>
                <p class="text-muted mb-0" style="font-size:.83rem;">Fill in the details to add a product to inventory.</p>
            </div>
        </div>

        <div class="table-card p-4">
            <form method="POST" action="{{ route('products.store') }}">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">Product Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                           id="name" name="name" value="{{ old('name') }}" required placeholder="e.g. Coca Cola 500ml">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="price" class="form-label">Price (Rs) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0" class="form-control @error('price') is-invalid @enderror"
                               id="price" name="price" value="{{ old('price') }}" required placeholder="0.00">
                        @error('price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="quantity" class="form-label">Initial Stock <span class="text-danger">*</span></label>
                        <input type="number" min="0" class="form-control @error('quantity') is-invalid @enderror"
                               id="quantity" name="quantity" value="{{ old('quantity', 0) }}" required placeholder="0">
                        @error('quantity')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row g-3 mt-0">
                    <div class="col-md-6">
                        <label for="barcode" class="form-label">Barcode <span class="text-muted">(optional)</span></label>
                        <input type="text" class="form-control @error('barcode') is-invalid @enderror"
                               id="barcode" name="barcode" value="{{ old('barcode') }}" placeholder="e.g. 8901234567890">
                        @error('barcode')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="low_stock_threshold" class="form-label">Low Stock Alert At</label>
                        <input type="number" min="0" class="form-control @error('low_stock_threshold') is-invalid @enderror"
                               id="low_stock_threshold" name="low_stock_threshold"
                               value="{{ old('low_stock_threshold', 10) }}" placeholder="10">
                        @error('low_stock_threshold')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-lg me-1"></i> Save Product
                    </button>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary" style="border-radius:8px;">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
