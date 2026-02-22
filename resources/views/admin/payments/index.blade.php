@extends('layouts.admin')
@section('page-title', 'Payments')

@section('content')
<h4 class="fw-bold mb-4">Payment Records</h4>

<div class="card-custom card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th class="ps-4">Transaction ID</th><th>Order #</th><th>Customer</th><th>Method</th><th>Amount</th><th>Status</th><th>Date</th></tr>
                </thead>
                <tbody>
                    @php
                        $payments = $payments ?? collect();
                    @endphp
                    @forelse($payments as $payment)
                    <tr>
                        <td class="ps-4 fw-medium">{{ $payment->transaction_id }}</td>
                        <td><a href="{{ route('admin.orders.show', $payment->order) }}" class="text-decoration-none">{{ $payment->order->order_number }}</a></td>
                        <td>{{ $payment->order->user->name }}</td>
                        <td>{{ ucfirst(str_replace('_', ' ', $payment->method)) }}</td>
                        <td class="fw-bold">₹{{ number_format($payment->amount, 2) }}</td>
                        <td><span class="badge bg-{{ $payment->status === 'success' ? 'success' : 'danger' }}">{{ ucfirst($payment->status) }}</span></td>
                        <td class="small text-muted">{{ $payment->created_at->format('d M Y') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">No payments found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="mt-3">{{ $payments->links() }}</div>
@endsection
