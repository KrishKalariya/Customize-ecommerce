@extends('layouts.admin')
@section('page-title', 'Reports')

@section('content')

<!-- Stats -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card bg-white">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted small mb-1">Total Sales</p>
                    <h3 class="fw-bold mb-0">₹{{ number_format($totalSales, 0) }}</h3>
                </div>
                <div class="stat-icon" style="background:linear-gradient(135deg,#00b894,#55efc4);color:white;"><i class="fas fa-rupee-sign"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-white">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted small mb-1">Total Orders</p>
                    <h3 class="fw-bold mb-0">{{ $totalOrders }}</h3>
                </div>
                <div class="stat-icon" style="background:linear-gradient(135deg,#6c5ce7,#a29bfe);color:white;"><i class="fas fa-shopping-bag"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-white">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted small mb-1">Customers</p>
                    <h3 class="fw-bold mb-0">{{ $totalCustomers }}</h3>
                </div>
                <div class="stat-icon" style="background:linear-gradient(135deg,#fd79a8,#fab1a0);color:white;"><i class="fas fa-users"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-white">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted small mb-1">Products</p>
                    <h3 class="fw-bold mb-0">{{ $totalProducts }}</h3>
                </div>
                <div class="stat-icon" style="background:linear-gradient(135deg,#00cec9,#81ecec);color:white;"><i class="fas fa-box"></i></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Monthly Sales Chart -->
    <div class="col-lg-8">
        <div class="card-custom card">
            <div class="card-header">Monthly Sales</div>
            <div class="card-body"><canvas id="monthlySalesChart" height="120"></canvas></div>
        </div>
    </div>

    <!-- Orders by Status -->
    <div class="col-lg-4">
        <div class="card-custom card">
            <div class="card-header">Orders by Status</div>
            <div class="card-body"><canvas id="statusChart" height="200"></canvas></div>
        </div>
    </div>
</div>

<!-- Top Products -->
<div class="card-custom card mt-4">
    <div class="card-header">Top Selling Products</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="table-light">
                    <tr><th class="ps-4">#</th><th>Product</th><th>Units Sold</th><th>Revenue</th></tr>
                </thead>
                <tbody>
                    @foreach($topProducts as $i => $p)
                    <tr>
                        <td class="ps-4">{{ $i + 1 }}</td>
                        <td class="fw-medium">{{ $p->name }}</td>
                        <td>{{ $p->total_sold }}</td>
                        <td class="fw-bold">₹{{ number_format($p->total_revenue, 2) }}</td>
                    </tr>
                    @endforeach
                    @if($topProducts->isEmpty())
                    <tr><td colspan="4" class="text-center py-3 text-muted">No sales data</td></tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
const monthlyData = @json($monthlySales);

new Chart(document.getElementById('monthlySalesChart'), {
    type: 'line',
    data: {
        labels: monthlyData.map(d => months[d.month - 1] + ' ' + d.year).reverse(),
        datasets: [{
            label: 'Sales (₹)',
            data: monthlyData.map(d => d.total).reverse(),
            borderColor: '#6c5ce7',
            backgroundColor: 'rgba(108,92,231,0.1)',
            fill: true,
            tension: 0.4,
            borderWidth: 2
        }]
    },
    options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
});

const statusData = @json($ordersByStatus);
const statusColors = { pending: '#fdcb6e', processing: '#74b9ff', shipped: '#0984e3', delivered: '#00b894', cancelled: '#d63031' };

new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',
    data: {
        labels: statusData.map(d => d.status.charAt(0).toUpperCase() + d.status.slice(1)),
        datasets: [{
            data: statusData.map(d => d.count),
            backgroundColor: statusData.map(d => statusColors[d.status] || '#636e72'),
            borderWidth: 0
        }]
    },
    options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
});
</script>
@endsection
