@extends('layouts.admin')
@section('page-title', $user->name)

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card-custom card text-center">
            <div class="card-body p-4">
                <div style="width:80px;height:80px;background:linear-gradient(135deg,#6c5ce7,#a29bfe);border-radius:50%;margin:0 auto 1rem;display:flex;align-items:center;justify-content:center;">
                    <span class="text-white fw-bold fs-3">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                </div>
                <h5 class="fw-bold">{{ $user->name }}</h5>
                <p class="text-muted mb-2">{{ $user->email }}</p>
                <span class="badge bg-{{ $user->role->name === 'admin' ? 'danger' : 'info' }}">{{ ucfirst($user->role->name) }}</span>
                <hr>
                <p class="small mb-1"><strong>Phone:</strong> {{ $user->phone ?? '—' }}</p>
                <p class="small mb-1"><strong>Address:</strong> {{ $user->address ?? '—' }}</p>
                <p class="small mb-0"><strong>Joined:</strong> {{ $user->created_at->format('d M Y') }}</p>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card-custom card">
            <div class="card-header">Order History ({{ $user->orders->count() }})</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr><th class="ps-4">Order #</th><th>Total</th><th>Status</th><th>Date</th></tr>
                        </thead>
                        <tbody>
                            @forelse(($user->orders ?? []) as $order)
                            <tr>
                                <td class="ps-4"><a href="{{ route('admin.orders.show', $order) }}" class="text-decoration-none fw-medium">{{ $order->order_number }}</a></td>
                                <td class="fw-bold">₹{{ number_format($order->total_amount, 2) }}</td>
                                <td>
                                    @php $sc = ['pending'=>'warning','processing'=>'info','shipped'=>'primary','delivered'=>'success','cancelled'=>'danger']; @endphp
                                    <span class="badge bg-{{ $sc[$order->status] ?? 'secondary' }}">{{ ucfirst($order->status) }}</span>
                                </td>
                                <td class="small text-muted">{{ $order->created_at->format('d M Y') }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center py-3 text-muted">No orders</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
