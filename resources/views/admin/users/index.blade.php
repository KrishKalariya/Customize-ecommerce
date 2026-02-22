@extends('layouts.admin')
@section('page-title', 'Users')

@section('content')
<h4 class="fw-bold mb-4">All Users</h4>

<div class="card-custom card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th class="ps-4">Name</th><th>Email</th><th>Role</th><th>Phone</th><th>Joined</th><th class="pe-4">Action</th></tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td class="ps-4 fw-medium">{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td><span class="badge bg-{{ $user->role->name === 'admin' ? 'danger' : 'info' }}">{{ ucfirst($user->role->name) }}</span></td>
                        <td>{{ $user->phone ?? '—' }}</td>
                        <td class="small text-muted">{{ $user->created_at->format('d M Y') }}</td>
                        <td class="pe-4"><a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-primary-custom">View</a></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="mt-3">{{ $users->links() }}</div>
@endsection
