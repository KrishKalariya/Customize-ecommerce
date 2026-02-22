@extends('layouts.admin')
@section('page-title', 'Products')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">All Products</h4>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary-custom"><i class="fas fa-plus me-2"></i>Add Product</a>
</div>

<div class="card-custom card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th class="ps-4">Image</th><th>Name</th><th>Category</th><th>Base Price</th><th>Status</th><th class="pe-4">Actions</th></tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                    <tr>
                        <td class="ps-4">
                            <div style="width:50px;height:50px;background:#f5f5f5;border-radius:8px;overflow:hidden;display:flex;align-items:center;justify-content:center;">
                                @if($product->primaryImage)
                                    <img src="{{ asset('storage/' . $product->primaryImage->image_path) }}" style="max-height:100%;max-width:100%;">
                                @else
                                    <i class="fas fa-image text-muted"></i>
                                @endif
                            </div>
                        </td>
                        <td class="fw-medium">{{ $product->name }}</td>
                        <td><span class="badge bg-light text-dark">{{ $product->category ?? 'N/A' }}</span></td>
                        <td class="fw-bold">₹{{ number_format($product->base_price, 2) }}</td>
                        <td><span class="badge bg-{{ $product->status === 'active' ? 'success' : 'secondary' }}">{{ ucfirst($product->status) }}</span></td>
                        <td class="pe-4">
                            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-primary me-1"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this product?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="mt-3">{{ $products->links() }}</div>
@endsection
