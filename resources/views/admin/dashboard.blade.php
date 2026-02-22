@extends('layouts.admin')
@section('page-title', 'Dashboard')

@section('content')
<!-- Stats -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card bg-white">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted small mb-1">Total Products</p>
                    <h3 class="fw-bold mb-0">{{ $stats['total_products'] }}</h3>
                </div>
                <div class="stat-icon" style="background:linear-gradient(135deg,#6c5ce7,#a29bfe);color:white;"><i class="fas fa-box"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-white">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted small mb-1">Total Orders</p>
                    <h3 class="fw-bold mb-0">{{ $stats['total_orders'] }}</h3>
                </div>
                <div class="stat-icon" style="background:linear-gradient(135deg,#00cec9,#81ecec);color:white;"><i class="fas fa-shopping-bag"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-white">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted small mb-1">Customers</p>
                    <h3 class="fw-bold mb-0">{{ $stats['total_users'] }}</h3>
                </div>
                <div class="stat-icon" style="background:linear-gradient(135deg,#fd79a8,#fab1a0);color:white;"><i class="fas fa-users"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-white">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted small mb-1">Revenue</p>
                    <h3 class="fw-bold mb-0">₹{{ number_format($stats['total_revenue'], 0) }}</h3>
                </div>
                <div class="stat-icon" style="background:linear-gradient(135deg,#00b894,#55efc4);color:white;"><i class="fas fa-rupee-sign"></i></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Monthly Sales Chart -->
    <div class="col-lg-8">
        <div class="card-custom card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Monthly Sales</span>
            </div>
            <div class="card-body">
                <canvas id="salesChart" height="120"></canvas>
            </div>
        </div>
    </div>

    <!-- Order Overview -->
    <div class="col-lg-4">
        <div class="card-custom card">
            <div class="card-header">Order Overview</div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span><i class="fas fa-clock text-warning me-2"></i>Pending</span>
                    <span class="badge bg-warning text-dark">{{ $stats['pending_orders'] }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span><i class="fas fa-cog text-info me-2"></i>Processing</span>
                    <span class="badge bg-info">{{ $stats['processing_orders'] }}</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="fw-bold">Total Orders</span>
                    <span class="fw-bold">{{ $stats['total_orders'] }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Orders -->
<div class="card-custom card mt-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Recent Orders</span>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-primary-custom">View All</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th class="ps-4">Order #</th><th>Customer</th><th>Total</th><th>Status</th><th>Date</th></tr>
                </thead>
                <tbody>
                    @foreach($recentOrders as $order)
                    <tr>
                        <td class="ps-4"><a href="{{ route('admin.orders.show', $order) }}" class="text-decoration-none fw-medium">{{ $order->order_number }}</a></td>
                        <td>{{ $order->user->name }}</td>
                        <td class="fw-bold">₹{{ number_format($order->total_amount, 2) }}</td>
                        <td>
                            @php $sc = ['pending'=>'warning','processing'=>'info','shipped'=>'primary','delivered'=>'success','cancelled'=>'danger']; @endphp
                            <span class="badge bg-{{ $sc[$order->status] ?? 'secondary' }}">{{ ucfirst($order->status) }}</span>
                        </td>
                        <td class="small text-muted">{{ $order->created_at->format('d M Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
const ctx = document.getElementById('salesChart').getContext('2d');
const salesData = @json($monthlySales);
const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: salesData.map(d => months[d.month - 1] + ' ' + d.year).reverse(),
        datasets: [{
            label: 'Sales (₹)',
            data: salesData.map(d => d.total).reverse(),
            backgroundColor: 'rgba(108, 92, 231, 0.2)',
            borderColor: '#6c5ce7',
            borderWidth: 2,
            borderRadius: 8,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } }
    }
});
</script>
@endsection
