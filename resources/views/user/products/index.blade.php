@extends('layouts.app')
@section('title', 'Products')

@section('content')
<div class="page-header">
    <div class="container">
        <h2 class="fw-bold mb-1">Our Products</h2>
        <p class="opacity-75 mb-0">Browse and customize products to your liking</p>
    </div>
</div>

<div class="container pb-5">
    <!-- Filters -->
    <div class="card-custom card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('products.index') }}" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label fw-medium">Search</label>
                    <input type="text" name="search" class="form-control" placeholder="Search products..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-medium">Category</label>
                    <select name="category" class="form-select">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-medium">Sort By</label>
                    <select name="sort" class="form-select">
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest</option>
                        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary-custom w-100"><i class="fas fa-search me-1"></i>Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Product Grid -->
    <div class="row g-4">
        @forelse($products as $product)
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card-custom card h-100">
                <div style="height:200px;background:#f0f0f0;display:flex;align-items:center;justify-content:center;overflow:hidden;">
                    @if($product->primaryImage)
                        <img src="{{ asset('storage/' . $product->primaryImage->image_path) }}" alt="{{ $product->name }}" style="max-height:100%;max-width:100%;object-fit:cover;">
                    @else
                        <i class="fas fa-image fa-3x text-muted"></i>
                    @endif
                </div>
                <div class="card-body d-flex flex-column">
                    @if($product->category)
                        <span class="badge bg-light text-muted mb-2" style="width:fit-content;">{{ $product->category }}</span>
                    @endif
                    <h6 class="fw-bold mb-1">{{ $product->name }}</h6>
                    <p class="text-muted small mb-2 flex-grow-1">{{ Str::limit($product->description, 60) }}</p>
                    <div class="d-flex justify-content-between align-items-center mt-auto">
                        <span class="fw-bold" style="color:var(--primary);">₹{{ number_format($product->base_price, 2) }}</span>
                        <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-primary-custom">
                            <i class="fas fa-eye me-1"></i>View
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <i class="fas fa-search fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">No products found</h5>
            <p class="text-muted">Try adjusting your search or filters.</p>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-4 d-flex justify-content-center">
        {{ $products->withQueryString()->links() }}
    </div>
</div>
@endsection
