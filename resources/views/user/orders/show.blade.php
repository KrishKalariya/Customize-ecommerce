@extends('layouts.app')
@section('title', 'Order #' . $order->order_number)

@section('content')
<div class="page-header">
    <div class="container"><h2 class="fw-bold mb-0">Order Details</h2></div>
</div>

<div class="container pb-5">
    <div class="row g-4">
        <div class="col-lg-8">
            <!-- Order Status Tracker -->
            <div class="card-custom card mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Order Status</h5>
                    @php
                        $steps = ['pending', 'processing', 'shipped', 'delivered'];
                        $currentStep = array_search($order->status, $steps);
                        if ($order->status === 'cancelled') $currentStep = -1;
                    @endphp
                    @if($order->status !== 'cancelled')
                    <div class="d-flex justify-content-between position-relative" style="margin:0 2rem;">
                        <div style="position:absolute;top:15px;left:0;right:0;height:3px;background:#e9ecef;z-index:0;"></div>
                        <div style="position:absolute;top:15px;left:0;height:3px;background:linear-gradient(135deg,#6c5ce7,#a29bfe);z-index:1;width:{{ $currentStep !== false ? ($currentStep / (count($steps)-1)) * 100 : 0 }}%;transition: width 0.5s;"></div>
                        @foreach($steps as $i => $step)
                        <div class="text-center position-relative" style="z-index:2;">
                            <div style="width:32px;height:32px;border-radius:50%;background:{{ $i <= $currentStep ? 'linear-gradient(135deg,#6c5ce7,#a29bfe)' : '#e9ecef' }};display:flex;align-items:center;justify-content:center;margin:0 auto 0.5rem;">
                                @if($i <= $currentStep)
                                    <i class="fas fa-check text-white small"></i>
                                @else
                                    <span class="small text-muted">{{ $i + 1 }}</span>
                                @endif
                            </div>
                            <small class="fw-medium {{ $i <= $currentStep ? '' : 'text-muted' }}">{{ ucfirst($step) }}</small>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="alert alert-danger mb-0"><i class="fas fa-times-circle me-2"></i>This order has been cancelled.</div>
                    @endif
                </div>
            </div>

            <!-- Order Items -->
            <div class="card-custom card">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Items Ordered</h5>
                    @foreach($order->items as $item)
                    <div class="d-flex align-items-center mb-3 pb-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                        <div style="width:60px;height:60px;background:#f5f5f5;border-radius:10px;display:flex;align-items:center;justify-content:center;overflow:hidden;margin-right:1rem;">
                            @if($item->product->primaryImage)
                                <img src="{{ asset('storage/' . $item->product->primaryImage->image_path) }}" style="max-height:100%;max-width:100%;">
                            @else
                                <i class="fas fa-image text-muted"></i>
                            @endif
                        </div>
                        <div class="flex-grow-1">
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
                        <div class="text-end">
                            <p class="mb-0 fw-medium">₹{{ number_format($item->unit_price, 2) }} × {{ $item->quantity }}</p>
                            <p class="mb-0 fw-bold" style="color:var(--primary);">₹{{ number_format($item->subtotal, 2) }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Order Info -->
            <div class="card-custom card mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Order Info</h5>
                    <p class="mb-2"><strong>Order #:</strong> {{ $order->order_number }}</p>
                    <p class="mb-2"><strong>Date:</strong> {{ $order->created_at->format('d M Y, h:i A') }}</p>
                    <p class="mb-2"><strong>Total:</strong> <span class="fw-bold" style="color:var(--primary);">₹{{ number_format($order->total_amount, 2) }}</span></p>
                    <p class="mb-0"><strong>Shipping:</strong><br>{{ $order->shipping_address }}</p>
                    @if($order->notes)
                        <p class="mb-0 mt-2"><strong>Notes:</strong> {{ $order->notes }}</p>
                    @endif
                </div>
            </div>

            <!-- Payment Info -->
            @if($order->payment)
            <div class="card-custom card">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Payment</h5>
                    <p class="mb-2"><strong>Method:</strong> {{ ucfirst(str_replace('_', ' ', $order->payment->method)) }}</p>
                    <p class="mb-2"><strong>Transaction:</strong> {{ $order->payment->transaction_id }}</p>
                    <p class="mb-2"><strong>Amount:</strong> ₹{{ number_format($order->payment->amount, 2) }}</p>
                    <p class="mb-0"><strong>Status:</strong>
                        <span class="badge bg-{{ $order->payment->status === 'success' ? 'success' : 'danger' }}">{{ ucfirst($order->payment->status) }}</span>
                    </p>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
