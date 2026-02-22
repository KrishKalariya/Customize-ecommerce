@extends('layouts.app')
@section('title', 'Checkout')

@section('content')
<div class="page-header">
    <div class="container"><h2 class="fw-bold mb-0">Checkout</h2></div>
</div>

<div class="container pb-5">
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card-custom card">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4"><i class="fas fa-shipping-fast me-2"></i>Shipping Details</h5>
                    <form action="{{ route('checkout.place') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-medium">Shipping Address</label>
                            <textarea name="shipping_address" class="form-control @error('shipping_address') is-invalid @enderror" rows="3" required>{{ old('shipping_address', Auth::user()->address) }}</textarea>
                            @error('shipping_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-medium">Payment Method</label>
                            <select name="payment_method" class="form-select @error('payment_method') is-invalid @enderror" required>
                                <option value="demo_card">Demo Credit/Debit Card</option>
                                <option value="demo_upi">Demo UPI</option>
                                <option value="cod">Cash on Delivery</option>
                            </select>
                            @error('payment_method')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-medium">Order Notes (optional)</label>
                            <textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary-custom btn-lg w-100">
                            <i class="fas fa-lock me-2"></i>Place Order — ₹{{ number_format($cart->total, 2) }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card-custom card">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Order Summary</h5>
                    @foreach($cart->items as $item)
                    <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                        <div class="d-flex">
                            <div style="width:50px;height:50px;background:#f5f5f5;border-radius:8px;display:flex;align-items:center;justify-content:center;overflow:hidden;margin-right:12px;">
                                @if($item->product->primaryImage)
                                    <img src="{{ asset('storage/' . $item->product->primaryImage->image_path) }}" style="max-height:100%;max-width:100%;">
                                @else
                                    <i class="fas fa-image text-muted small"></i>
                                @endif
                            </div>
                            <div>
                                <p class="mb-0 fw-medium small">{{ $item->product->name }}</p>
                                <p class="mb-0 text-muted small">Qty: {{ $item->quantity }}</p>
                                @if($item->customization_details)
                                    <div class="mt-1">
                                        @foreach($item->customization_details as $detail)
                                            @if($detail['option_name'] === 'Custom Name')
                                                <span class="badge bg-primary text-white me-1" style="font-size:0.65rem;"><i class="fas fa-pen-fancy me-1"></i>{{ $detail['selected_value'] }}</span>
                                            @else
                                                <span class="badge bg-light text-dark me-1" style="font-size:0.65rem;">{{ $detail['option_name'] }}: {{ $detail['selected_value'] }}</span>
                                            @endif
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                        <span class="fw-medium">₹{{ number_format($item->subtotal, 2) }}</span>
                    </div>
                    @endforeach
                    <div class="d-flex justify-content-between mt-3">
                        <span class="fw-bold fs-5">Total</span>
                        <span class="fw-bold fs-5" style="color:var(--primary);">₹{{ number_format($cart->total, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
