@extends('layouts.app')
@section('title', 'Home - Customize Store')

@section('content')
<!-- Hero Section -->
<section style="background:linear-gradient(135deg,#6c5ce7 0%,#a29bfe 50%,#00cec9 100%);padding:5rem 0;color:white;position:relative;overflow:hidden;">
    <div style="position:absolute;top:-50px;right:-50px;width:200px;height:200px;background:rgba(255,255,255,0.1);border-radius:50%;"></div>
    <div style="position:absolute;bottom:-80px;left:-30px;width:300px;height:300px;background:rgba(255,255,255,0.05);border-radius:50%;"></div>
    <div class="container position-relative">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <h1 class="display-4 fw-bold mb-3">Design Your <span style="color:#ffeaa7;">Perfect Product</span></h1>
                <p class="lead mb-4 opacity-75">Personalize products to match your style. Choose size, color, material and more — all at dynamic prices.</p>
                <a href="{{ route('products.index') }}" class="btn btn-light btn-lg px-4 py-2 fw-medium" style="border-radius:12px;">
                    <i class="fas fa-shopping-bag me-2"></i>Browse Products
                </a>
            </div>
            <div class="col-lg-5 text-center mt-4 mt-lg-0">
                <div style="font-size:8rem;opacity:0.3;">
                    <i class="fas fa-palette"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories -->
@if($categories->count())
<section class="container py-5">
    <h3 class="fw-bold mb-4">Shop by Category</h3>
    <div class="row g-3">
        @foreach($categories as $category)
        <div class="col-6 col-md-3">
            <a href="{{ route('products.index', ['category' => $category]) }}" class="text-decoration-none">
                <div class="card-custom card text-center p-4" style="cursor:pointer;">
                    <i class="fas fa-tag fa-2x mb-2" style="color:var(--primary);"></i>
                    <h6 class="mb-0 text-dark">{{ $category }}</h6>
                </div>
            </a>
        </div>
        @endforeach
    </div>
</section>
@endif

<!-- Featured Products -->
<section class="container pb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0">Featured Products</h3>
        <a href="{{ route('products.index') }}" class="btn btn-outline-primary btn-sm" style="border-radius:8px;">View All <i class="fas fa-arrow-right ms-1"></i></a>
    </div>
    <div class="row g-4">
        @foreach($featuredProducts as $product)
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card-custom card h-100">
                <div style="height:200px;background:#f0f0f0;display:flex;align-items:center;justify-content:center;overflow:hidden;">
                    @if($product->primaryImage)
                        <img src="{{ asset('storage/' . $product->primaryImage->image_path) }}" alt="{{ $product->name }}" style="max-height:100%;max-width:100%;object-fit:cover;">
                    @else
                        <i class="fas fa-image fa-3x text-muted"></i>
                    @endif
                </div>
                <div class="card-body">
                    @if($product->category)
                        <span class="badge bg-light text-muted mb-2">{{ $product->category }}</span>
                    @endif
                    <h6 class="fw-bold mb-1">{{ $product->name }}</h6>
                    <p class="text-muted small mb-2">{{ Str::limit($product->description, 60) }}</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold" style="color:var(--primary);">₹{{ number_format($product->base_price, 2) }}</span>
                        <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-primary-custom">Customize</a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>

<!-- Features Section -->
<section style="background:white;padding:4rem 0;">
    <div class="container">
        <h3 class="fw-bold text-center mb-5">Why Choose Us?</h3>
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div style="width:70px;height:70px;background:linear-gradient(135deg,#6c5ce7,#a29bfe);border-radius:16px;margin:0 auto 1rem;display:flex;align-items:center;justify-content:center;">
                    <i class="fas fa-paint-brush text-white fa-lg"></i>
                </div>
                <h5 class="fw-bold">Full Customization</h5>
                <p class="text-muted">Choose size, color, material and more to create your perfect product.</p>
            </div>
            <div class="col-md-4">
                <div style="width:70px;height:70px;background:linear-gradient(135deg,#00cec9,#81ecec);border-radius:16px;margin:0 auto 1rem;display:flex;align-items:center;justify-content:center;">
                    <i class="fas fa-truck text-white fa-lg"></i>
                </div>
                <h5 class="fw-bold">Order Tracking</h5>
                <p class="text-muted">Track your order from processing to delivery in real-time.</p>
            </div>
            <div class="col-md-4">
                <div style="width:70px;height:70px;background:linear-gradient(135deg,#fd79a8,#fab1a0);border-radius:16px;margin:0 auto 1rem;display:flex;align-items:center;justify-content:center;">
                    <i class="fas fa-shield-alt text-white fa-lg"></i>
                </div>
                <h5 class="fw-bold">Secure Payments</h5>
                <p class="text-muted">Safe and secure payment processing for peace of mind.</p>
            </div>
        </div>
    </div>
</section>
@endsection
