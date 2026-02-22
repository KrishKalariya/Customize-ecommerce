@extends('layouts.app')
@section('title', 'Profile')

@section('content')
<div class="page-header">
    <div class="container"><h2 class="fw-bold mb-0">My Profile</h2></div>
</div>

<div class="container pb-5">
    <div class="row g-4">
        <div class="col-lg-8">
            <!-- Profile Info -->
            <div class="card-custom card mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4"><i class="fas fa-user me-2"></i>Personal Information</h5>
                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf @method('PUT')
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Full Name</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Email</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Phone</label>
                                <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $user->phone) }}">
                                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-medium">Address</label>
                                <textarea name="address" class="form-control" rows="2">{{ old('address', $user->address) }}</textarea>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary-custom mt-3"><i class="fas fa-save me-2"></i>Save Changes</button>
                    </form>
                </div>
            </div>

            <!-- Change Password -->
            <div class="card-custom card">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4"><i class="fas fa-lock me-2"></i>Change Password</h5>
                    <form action="{{ route('profile.password') }}" method="POST">
                        @csrf @method('PUT')
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-medium">Current Password</label>
                                <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
                                @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-medium">New Password</label>
                                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-medium">Confirm Password</label>
                                <input type="password" name="password_confirmation" class="form-control" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary-custom mt-3"><i class="fas fa-key me-2"></i>Update Password</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card-custom card">
                <div class="card-body p-4 text-center">
                    <div style="width:80px;height:80px;background:linear-gradient(135deg,#6c5ce7,#a29bfe);border-radius:50%;margin:0 auto 1rem;display:flex;align-items:center;justify-content:center;">
                        <span class="text-white fw-bold fs-3">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                    </div>
                    <h5 class="fw-bold">{{ $user->name }}</h5>
                    <p class="text-muted small">{{ $user->email }}</p>
                    <hr>
                    <p class="mb-1 small"><strong>Member since:</strong> {{ $user->created_at->format('d M Y') }}</p>
                    <p class="mb-0 small"><strong>Total Orders:</strong> {{ $user->orders()->count() }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
