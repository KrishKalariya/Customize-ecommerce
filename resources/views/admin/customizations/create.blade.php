@extends('layouts.admin')
@section('page-title', 'Add Customization Option')

@section('content')
<div class="card-custom card">
    <div class="card-body p-4">
        <form action="{{ route('admin.customizations.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-medium">Option Name</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="e.g. Size, Color" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Type</label>
                    <select name="type" class="form-select">
                        <option value="size">Size</option>
                        <option value="color">Color</option>
                        <option value="material">Material</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div class="col-md-8">
                    <label class="form-label fw-medium">Values <small class="text-muted">(comma-separated)</small></label>
                    <input type="text" name="values" class="form-control @error('values') is-invalid @enderror" value="{{ old('values') }}" placeholder="Small, Medium, Large" required>
                    @error('values')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium">Price Modifier (₹)</label>
                    <input type="number" name="price_modifier" class="form-control" value="{{ old('price_modifier', 0) }}" step="0.01">
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary-custom"><i class="fas fa-save me-2"></i>Create Option</button>
                <a href="{{ route('admin.customizations.index') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
