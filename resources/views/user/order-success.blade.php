@extends('layouts.app')
@section('title', 'Order Placed Successfully')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 text-center">
            <div class="card-custom card p-5">
                <div style="width:80px;height:80px;background:linear-gradient(135deg,#00b894,#55efc4);border-radius:50%;margin:0 auto 1.5rem;display:flex;align-items:center;justify-content:center;">
                    <i class="fas fa-check text-white fa-2x"></i>
                </div>
                <h2 class="fw-bold mb-2">Order Placed Successfully!</h2>
                <p class="text-muted mb-4">Your order has been confirmed and is being processed.</p>

                <div class="bg-light rounded-3 p-4 text-start mb-4">
                    <div class="row g-3">
                        <div class="col-6">
                            <p class="text-muted small mb-1">Order Number</p>
                            <p class="fw-bold mb-0">{{ $order->order_number }}</p>
                        </div>
                        <div class="col-6">
                            <p class="text-muted small mb-1">Total Amount</p>
                            <p class="fw-bold mb-0" style="color:var(--primary);">₹{{ number_format($order->total_amount, 2) }}</p>
                        </div>
                        <div class="col-6">
                            <p class="text-muted small mb-1">Payment Status</p>
                            <span class="badge {{ $order->payment && $order->payment->status === 'success' ? 'bg-success' : 'bg-danger' }}">
                                {{ $order->payment ? ucfirst($order->payment->status) : 'N/A' }}
                            </span>
                        </div>
                        <div class="col-6">
                            <p class="text-muted small mb-1">Order Status</p>
                            <span class="badge bg-warning text-dark">{{ ucfirst($order->status) }}</span>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-3 justify-content-center">
                    <a href="{{ route('orders.show', $order) }}" class="btn btn-primary-custom"><i class="fas fa-eye me-2"></i>View Order</a>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary" style="border-radius:8px;">Continue Shopping</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
