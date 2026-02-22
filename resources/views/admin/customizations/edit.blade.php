@extends('layouts.admin')
@section('page-title', 'Edit Customization Option')

@section('content')
<div class="card-custom card">
    <div class="card-body p-4">
        <form action="{{ route('admin.customizations.update', $option) }}" method="POST">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-medium">Option Name</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $option->name) }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Type</label>
                    <select name="type" class="form-select">
                        <option value="size" {{ $option->type === 'size' ? 'selected' : '' }}>Size</option>
                        <option value="color" {{ $option->type === 'color' ? 'selected' : '' }}>Color</option>
                        <option value="material" {{ $option->type === 'material' ? 'selected' : '' }}>Material</option>
                        <option value="other" {{ $option->type === 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                </div>
                <div class="col-md-8">
                    <label class="form-label fw-medium">Values <small class="text-muted">(comma-separated)</small></label>
                    <input type="text" name="values" class="form-control @error('values') is-invalid @enderror" value="{{ old('values', implode(', ', $option->values)) }}" required>
                    @error('values')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium">Price Modifier (₹)</label>
                    <input type="number" name="price_modifier" class="form-control" value="{{ old('price_modifier', $option->price_modifier) }}" step="0.01">
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary-custom"><i class="fas fa-save me-2"></i>Update Option</button>
                <a href="{{ route('admin.customizations.index') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
