@extends('layouts.app')
@section('title', 'Shopping Cart')

@section('content')
<div class="page-header">
    <div class="container"><h2 class="fw-bold mb-0">Shopping Cart</h2></div>
</div>

<div class="container pb-5">
    @if($cart->items->count())
    <div class="row g-4">
        <div class="col-lg-8">
            @foreach($cart->items as $item)
            <div class="card-custom card mb-3">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-2">
                            <div style="width:80px;height:80px;background:#f5f5f5;border-radius:12px;display:flex;align-items:center;justify-content:center;overflow:hidden;">
                                @if($item->product->primaryImage)
                                    <img src="{{ asset('storage/' . $item->product->primaryImage->image_path) }}" style="max-height:100%;max-width:100%;object-fit:cover;">
                                @else
                                    <i class="fas fa-image text-muted"></i>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-4">
                            <h6 class="fw-bold mb-1">{{ $item->product->name }}</h6>
                            @if($item->customization_details)
                                <div class="small text-muted">
                                    @foreach($item->customization_details as $detail)
                                        @if($detail['option_name'] === 'Custom Name')
                                            <span class="badge bg-primary text-white me-1"><i class="fas fa-pen-fancy me-1"></i>{{ $detail['selected_value'] }}</span>
                                        @else
                                            <span class="badge bg-light text-dark me-1">{{ $detail['option_name'] }}: {{ $detail['selected_value'] }}</span>
                                        @endif
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        <div class="col-md-2">
                            <span class="fw-medium">₹{{ number_format($item->unit_price, 2) }}</span>
                        </div>
                        <div class="col-md-2">
                            <form action="{{ route('cart.update', $item) }}" method="POST" class="d-flex">
                                @csrf @method('PATCH')
                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" class="form-control form-control-sm text-center" style="width:60px;" onchange="this.form.submit()">
                            </form>
                        </div>
                        <div class="col-md-1 text-end">
                            <span class="fw-bold">₹{{ number_format($item->subtotal, 2) }}</span>
                        </div>
                        <div class="col-md-1 text-end">
                            <form action="{{ route('cart.remove', $item) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="col-lg-4">
            <div class="card-custom card">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Order Summary</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Items ({{ $cart->items->count() }})</span>
                        <span>₹{{ number_format($cart->total, 2) }}</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-4">
                        <span class="fw-bold fs-5">Total</span>
                        <span class="fw-bold fs-5" style="color:var(--primary);">₹{{ number_format($cart->total, 2) }}</span>
                    </div>
                    <a href="{{ route('checkout') }}" class="btn btn-primary-custom w-100">
                        <i class="fas fa-credit-card me-2"></i>Proceed to Checkout
                    </a>
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="text-center py-5">
        <i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i>
        <h4 class="text-muted">Your cart is empty</h4>
        <p class="text-muted mb-4">Browse our products and add items to your cart.</p>
        <a href="{{ route('products.index') }}" class="btn btn-primary-custom"><i class="fas fa-shopping-bag me-2"></i>Browse Products</a>
    </div>
    @endif
</div>
@endsection
