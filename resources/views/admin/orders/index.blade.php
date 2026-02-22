@extends('layouts.admin')
@section('page-title', 'Orders')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">All Orders</h4>
    <form method="GET" class="d-flex gap-2">
        <select name="status" class="form-select form-select-sm" style="width:150px;" onchange="this.form.submit()">
            <option value="">All Status</option>
            @foreach(['pending','processing','shipped','delivered','cancelled'] as $s)
                <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
    </form>
</div>

<div class="card-custom card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th class="ps-4">Order #</th><th>Customer</th><th>Total</th><th>Status</th><th>Payment</th><th>Date</th><th class="pe-4">Action</th></tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td class="ps-4 fw-medium">{{ $order->order_number }}</td>
                        <td>{{ $order->user->name }}</td>
                        <td class="fw-bold">₹{{ number_format($order->total_amount, 2) }}</td>
                        <td>
                            @php $sc = ['pending'=>'warning','processing'=>'info','shipped'=>'primary','delivered'=>'success','cancelled'=>'danger']; @endphp
                            <span class="badge bg-{{ $sc[$order->status] ?? 'secondary' }}">{{ ucfirst($order->status) }}</span>
                        </td>
                        <td>
                            @if($order->payment)
                                <span class="badge bg-{{ $order->payment->status === 'success' ? 'success' : 'danger' }}">{{ ucfirst($order->payment->status) }}</span>
                            @else
                                <span class="badge bg-secondary">N/A</span>
                            @endif
                        </td>
                        <td class="small text-muted">{{ $order->created_at->format('d M Y') }}</td>
                        <td class="pe-4">
                            <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-primary-custom">View</a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">No orders found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="mt-3">{{ $orders->links() }}</div>
@endsection
