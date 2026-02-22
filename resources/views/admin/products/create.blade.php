@extends('layouts.admin')
@section('page-title', 'Add Product')

@section('content')
<div class="card-custom card">
    <div class="card-body p-4">
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label fw-medium">Product Name</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium">Category</label>
                    <input type="text" name="category" class="form-control" value="{{ old('category') }}" placeholder="e.g. Clothing">
                </div>
                <div class="col-12">
                    <label class="form-label fw-medium">Description</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium">Base Price (₹)</label>
                    <input type="number" name="base_price" class="form-control @error('base_price') is-invalid @enderror" value="{{ old('base_price') }}" step="0.01" required>
                    @error('base_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium">Status</label>
                    <select name="status" class="form-select">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium">Product Images</label>
                    <input type="file" name="images[]" class="form-control" multiple accept="image/*">
                    <small class="text-muted">First image will be primary</small>
                </div>
                <div class="col-12">
                    <label class="form-label fw-medium">Customization Options</label>
                    <div class="row g-2">
                        @foreach($customizationOptions as $option)
                        <div class="col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="customization_options[]" value="{{ $option->id }}" id="opt{{ $option->id }}">
                                <label class="form-check-label" for="opt{{ $option->id }}">
                                    {{ $option->name }} ({{ $option->type }})
                                    @if($option->price_modifier > 0)
                                        <small class="text-success">+₹{{ $option->price_modifier }}</small>
                                    @endif
                                </label>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary-custom"><i class="fas fa-save me-2"></i>Create Product</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
