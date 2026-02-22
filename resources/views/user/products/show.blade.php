@extends('layouts.app')
@section('title', $product->name)

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('products.index') }}" class="text-decoration-none">Products</a></li>
            <li class="breadcrumb-item active">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row g-5">
        <!-- Product Images -->
        <div class="col-lg-6">
            <div class="card-custom card overflow-hidden">
                <div style="height:400px;background:#f5f5f5;display:flex;align-items:center;justify-content:center;" id="mainImage">
                    @if($product->images->count())
                        <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" alt="{{ $product->name }}" style="max-height:100%;max-width:100%;object-fit:contain;" id="primaryImg">
                    @else
                        <i class="fas fa-image fa-5x text-muted"></i>
                    @endif
                </div>
            </div>
            @if($product->images->count() > 1)
            <div class="d-flex gap-2 mt-3">
                @foreach($product->images as $image)
                <div style="width:80px;height:80px;border-radius:12px;overflow:hidden;cursor:pointer;border:2px solid transparent;" class="img-thumbnail-item" onclick="document.getElementById('primaryImg').src='{{ asset('storage/' . $image->image_path) }}'">
                    <img src="{{ asset('storage/' . $image->image_path) }}" alt="" style="width:100%;height:100%;object-fit:cover;">
                </div>
                @endforeach
            </div>
            @endif
        </div>

        <!-- Product Details & Customization -->
        <div class="col-lg-6">
            @if($product->category)
                <span class="badge bg-light text-muted mb-2">{{ $product->category }}</span>
            @endif
            <h2 class="fw-bold mb-2">{{ $product->name }}</h2>
            <p class="text-muted mb-4">{{ $product->description }}</p>

            <div class="mb-4 p-3 rounded-3" style="background:linear-gradient(135deg,#f8f9fa,#e9ecef);">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-muted">Base Price:</span>
                    <span class="fw-bold">₹<span id="basePrice">{{ number_format($product->base_price, 2) }}</span></span>
                </div>
                <div class="d-flex justify-content-between align-items-center mt-2" id="additionsRow" style="display:none !important;">
                    <span class="text-muted">Customization Additions:</span>
                    <span class="fw-medium text-success">+₹<span id="additions">0.00</span></span>
                </div>
                <hr class="my-2">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="fw-bold fs-5">Total:</span>
                    <span class="fw-bold fs-4" style="color:var(--primary);">₹<span id="totalPrice">{{ number_format($product->base_price, 2) }}</span></span>
                </div>
            </div>

            <form action="{{ route('cart.add') }}" method="POST" id="customizeForm">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">

                @foreach($product->customizationOptions as $option)
                <div class="mb-3">
                    <label class="form-label fw-medium">
                        {{ $option->name }}
                        @if($option->price_modifier > 0)
                            <small class="text-success">(+₹{{ number_format($option->price_modifier, 2) }})</small>
                        @endif
                    </label>
                    <select name="options[{{ $option->id }}]" class="form-select customization-select" data-option-id="{{ $option->id }}">
                        <option value="">-- Select {{ $option->name }} --</option>
                        @foreach($option->values as $value)
                            <option value="{{ $value }}">{{ $value }}</option>
                        @endforeach
                    </select>
                </div>
                @endforeach

                <div class="mb-3">
                    <label class="form-label fw-medium">
                        <i class="fas fa-pen-fancy me-1"></i> Your Name on Product
                    </label>
                    <input type="text" name="custom_name" id="customNameInput"
                           class="form-control" placeholder="Enter name to print on product"
                           maxlength="30">
                    <small class="text-muted">This name will be printed on your product (max 30 characters)</small>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-medium">Quantity</label>
                    <div class="input-group" style="max-width:150px;">
                        <button type="button" class="btn btn-outline-secondary" onclick="changeQty(-1)">-</button>
                        <input type="number" name="quantity" id="quantity" class="form-control text-center" value="1" min="1">
                        <button type="button" class="btn btn-outline-secondary" onclick="changeQty(1)">+</button>
                    </div>
                </div>

                @auth
                    <button type="submit" class="btn btn-primary-custom btn-lg w-100">
                        <i class="fas fa-cart-plus me-2"></i>Add to Cart
                    </button>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary-custom btn-lg w-100">
                        <i class="fas fa-sign-in-alt me-2"></i>Login to Purchase
                    </a>
                @endauth
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function changeQty(delta) {
    const input = document.getElementById('quantity');
    let val = parseInt(input.value) + delta;
    if (val < 1) val = 1;
    input.value = val;
}

document.querySelectorAll('.customization-select').forEach(function(select) {
    select.addEventListener('change', function() {
        calculatePrice();
    });
});

function calculatePrice() {
    const formData = new FormData(document.getElementById('customizeForm'));
    const data = {
        product_id: '{{ $product->id }}',
        options: {}
    };

    document.querySelectorAll('.customization-select').forEach(function(select) {
        if (select.value) {
            data.options[select.dataset.optionId] = select.value;
        }
    });

    fetch('{{ route("api.calculate-price") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify(data)
    })
    .then(res => res.json())
    .then(result => {
        document.getElementById('totalPrice').textContent = result.total_price;
        document.getElementById('additions').textContent = result.additions;
        const addRow = document.getElementById('additionsRow');
        if (parseFloat(result.additions) > 0) {
            addRow.style.display = 'flex';
            addRow.style.setProperty('display', 'flex', 'important');
        } else {
            addRow.style.display = 'none';
            addRow.style.setProperty('display', 'none', 'important');
        }
    });
}
</script>
@endsection
