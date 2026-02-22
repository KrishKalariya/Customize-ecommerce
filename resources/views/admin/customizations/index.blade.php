@extends('layouts.admin')
@section('page-title', 'Customization Options')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Customization Options</h4>
    <a href="{{ route('admin.customizations.create') }}" class="btn btn-primary-custom"><i class="fas fa-plus me-2"></i>Add Option</a>
</div>

<div class="card-custom card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th class="ps-4">Name</th><th>Type</th><th>Values</th><th>Price Modifier</th><th class="pe-4">Actions</th></tr>
                </thead>
                <tbody>
                    @foreach($options as $option)
                    <tr>
                        <td class="ps-4 fw-medium">{{ $option->name }}</td>
                        <td><span class="badge bg-info">{{ ucfirst($option->type) }}</span></td>
                        <td>
                            @foreach($option->values as $val)
                                <span class="badge bg-light text-dark me-1">{{ $val }}</span>
                            @endforeach
                        </td>
                        <td class="fw-bold">₹{{ number_format($option->price_modifier, 2) }}</td>
                        <td class="pe-4">
                            <a href="{{ route('admin.customizations.edit', $option) }}" class="btn btn-sm btn-outline-primary me-1"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('admin.customizations.destroy', $option) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this option?')">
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
@endsection
