@extends('layouts.admin')
@section('page-title', 'Order #' . $order->order_number)

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <!-- Order Items -->
        <div class="card-custom card mb-4">
            <div class="card-header">Order Items</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead class="table-light">
                            <tr><th class="ps-4">Product</th><th>Customization</th><th>Price</th><th>Qty</th><th>Total</th></tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div style="width:40px;height:40px;background:#f5f5f5;border-radius:6px;overflow:hidden;display:flex;align-items:center;justify-content:center;margin-right:10px;">
                                            @if($item->product->primaryImage)
                                                <img src="{{ asset('storage/' . $item->product->primaryImage->image_path) }}" style="max-height:100%;max-width:100%;">
                                            @else
                                                <i class="fas fa-image text-muted small"></i>
                                            @endif
                                        </div>
                                        {{ $item->product->name }}
                                    </div>
                                </td>
                                <td>
                                    @if($item->customization_details)
                                        @foreach($item->customization_details as $d)
                                            @if($d['option_name'] === 'Custom Name')
                                                <span class="badge bg-primary text-white"><i class="fas fa-pen-fancy me-1"></i>{{ $d['selected_value'] }}</span>
                                            @else
                                                <span class="badge bg-light text-dark">{{ $d['option_name'] }}: {{ $d['selected_value'] }}</span>
                                            @endif
                                        @endforeach
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>₹{{ number_format($item->unit_price, 2) }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td class="fw-bold">₹{{ number_format($item->subtotal, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Order Info -->
        <div class="card-custom card mb-4">
            <div class="card-header">Order Details</div>
            <div class="card-body">
                <p class="mb-2"><strong>Customer:</strong> {{ $order->user->name }}</p>
                <p class="mb-2"><strong>Email:</strong> {{ $order->user->email }}</p>
                <p class="mb-2"><strong>Date:</strong> {{ $order->created_at->format('d M Y, h:i A') }}</p>
                <p class="mb-2"><strong>Total:</strong> <span class="fw-bold" style="color:var(--primary);">₹{{ number_format($order->total_amount, 2) }}</span></p>
                <p class="mb-2"><strong>Shipping:</strong><br>{{ $order->shipping_address }}</p>
                @if($order->notes)
                    <p class="mb-0"><strong>Notes:</strong> {{ $order->notes }}</p>
                @endif
            </div>
        </div>

        <!-- Update Status -->
        <div class="card-custom card mb-4">
            <div class="card-header">Update Status</div>
            <div class="card-body">
                <form action="{{ route('admin.orders.status', $order) }}" method="POST">
                    @csrf @method('PATCH')
                    <select name="status" class="form-select mb-3">
                        @foreach(['pending','processing','shipped','delivered','cancelled'] as $s)
                            <option value="{{ $s }}" {{ $order->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-primary-custom w-100"><i class="fas fa-save me-2"></i>Update Status</button>
                </form>
            </div>
        </div>

        <!-- Payment -->
        @if($order->payment)
        <div class="card-custom card">
            <div class="card-header">Payment Info</div>
            <div class="card-body">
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
@endsection
