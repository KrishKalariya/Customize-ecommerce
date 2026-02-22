@extends('layouts.admin')
@section('page-title', 'Edit Product')

@section('content')
<!-- Current Images Section (Separate from main form to avoid nested form issues) -->
@if($product->images->count())
<div class="card-custom card mb-4">
    <div class="card-body p-4">
        <label class="form-label fw-medium mb-3">Current Images</label>
        <div class="d-flex gap-3 flex-wrap">
            @foreach($product->images as $image)
            <div class="position-relative" style="width:120px;height:120px;">
                <img src="{{ asset('storage/' . $image->image_path) }}" style="width:100%;height:100%;object-fit:cover;border-radius:12px;border:1px solid #eee;">
                
                <div class="position-absolute top-0 start-0 m-1">
                    @if($image->is_primary)
                        <span class="badge bg-success shadow-sm" style="font-size:0.65rem;">Primary</span>
                    @else
                        <form action="{{ route('admin.products.image.primary', $image) }}" method="POST">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm btn-light shadow-sm py-0 px-2" style="font-size:0.6rem;" title="Set as Primary">Primary</button>
                        </form>
                    @endif
                </div>

                <form action="{{ route('admin.products.image.delete', $image) }}" method="POST" class="position-absolute top-0 end-0 m-1" onsubmit="return confirm('Delete this image?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger shadow-sm py-0 px-2" style="font-size:0.6rem;"><i class="fas fa-times"></i></button>
                </form>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif

<div class="card-custom card">
    <div class="card-body p-4">
        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label fw-medium">Product Name</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $product->name) }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium">Category</label>
                    <input type="text" name="category" class="form-control" value="{{ old('category', $product->category) }}">
                </div>
                <div class="col-12">
                    <label class="form-label fw-medium">Description</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description', $product->description) }}</textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium">Base Price (₹)</label>
                    <input type="number" name="base_price" class="form-control" value="{{ old('base_price', $product->base_price) }}" step="0.01" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium">Status</label>
                    <select name="status" class="form-select">
                        <option value="active" {{ $product->status === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ $product->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium">Add New Images</label>
                    <input type="file" name="images[]" class="form-control" multiple accept="image/*">
                </div>

                <div class="col-12">
                    <label class="form-label fw-medium">Customization Options</label>
                    <div class="row g-2">
                        @foreach($customizationOptions as $option)
                        <div class="col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="customization_options[]" value="{{ $option->id }}" id="opt{{ $option->id }}"
                                    {{ $product->customizationOptions->contains($option->id) ? 'checked' : '' }}>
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
                <button type="submit" class="btn btn-primary-custom"><i class="fas fa-save me-2"></i>Update Product</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
