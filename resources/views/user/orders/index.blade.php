@extends('layouts.app')
@section('title', 'My Orders')

@section('content')
<div class="page-header">
    <div class="container"><h2 class="fw-bold mb-0">My Orders</h2></div>
</div>

<div class="container pb-5">
    @if($orders->count())
    <div class="card-custom card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Order #</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Payment</th>
                            <th class="pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                        <tr>
                            <td class="ps-4 fw-medium">{{ $order->order_number }}</td>
                            <td>{{ $order->created_at->format('d M Y') }}</td>
                            <td class="fw-bold">₹{{ number_format($order->total_amount, 2) }}</td>
                            <td>
                                @php
                                    $statusColors = ['pending'=>'warning','processing'=>'info','shipped'=>'primary','delivered'=>'success','cancelled'=>'danger'];
                                @endphp
                                <span class="badge bg-{{ $statusColors[$order->status] ?? 'secondary' }}">{{ ucfirst($order->status) }}</span>
                            </td>
                            <td>
                                @if($order->payment)
                                    <span class="badge bg-{{ $order->payment->status === 'success' ? 'success' : 'danger' }}">{{ ucfirst($order->payment->status) }}</span>
                                @else
                                    <span class="badge bg-secondary">N/A</span>
                                @endif
                            </td>
                            <td class="pe-4">
                                <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-primary-custom">Details</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="mt-4 d-flex justify-content-center">{{ $orders->links() }}</div>
    @else
    <div class="text-center py-5">
        <i class="fas fa-box-open fa-4x text-muted mb-3"></i>
        <h4 class="text-muted">No orders yet</h4>
        <a href="{{ route('products.index') }}" class="btn btn-primary-custom mt-3"><i class="fas fa-shopping-bag me-2"></i>Start Shopping</a>
    </div>
    @endif
</div>
@endsection
