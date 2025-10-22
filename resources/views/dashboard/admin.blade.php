@extends('dashboard.admin-layout')

@section('title', 'Admin Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-1 fw-semibold text-dark">Welcome back, {{ auth()->user()->name }}</h4>
                <p class="text-muted mb-0">Here's what's happening with your system today.</p>
            </div>
            <div class="text-muted">
                {{ now()->format('M j, Y') }}
            </div>
        </div>
    </div>
</div>

<!-- Admin Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="stat-number">{{ $dashboardData['admin_stats']['total_users'] }}</div>
                        <div class="text-white-50 fw-medium">Total Users</div>
                    </div>
                    <div class="fs-1 opacity-75">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="h3 mb-1 text-warning">{{ $dashboardData['admin_stats']['admin_users'] }}</div>
                        <div class="text-muted fw-medium">Admins</div>
                    </div>
                    <div class="fs-1 text-warning opacity-75">
                        <i class="fas fa-crown"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="h3 mb-1 text-success">{{ $dashboardData['admin_stats']['staff_users'] }}</div>
                        <div class="text-muted fw-medium">Staff</div>
                    </div>
                    <div class="fs-1 text-success opacity-75">
                        <i class="fas fa-user-tie"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="h3 mb-1 text-info">{{ $dashboardData['admin_stats']['regular_users'] }}</div>
                        <div class="text-muted fw-medium">Users</div>
                    </div>
                    <div class="fs-1 text-info opacity-75">
                        <i class="fas fa-user"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-0 fw-semibold">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <button class="btn btn-outline-primary w-100 py-3">
                            <i class="fas fa-user-plus fs-4 mb-2 d-block"></i>
                            <div class="fw-medium">Add User</div>
                        </button>
                    </div>
                    <div class="col-md-3">
                        <button class="btn btn-outline-success w-100 py-3">
                            <i class="fas fa-users-cog fs-4 mb-2 d-block"></i>
                            <div class="fw-medium">Manage Users</div>
                        </button>
                    </div>
                    <div class="col-md-3">
                        <button class="btn btn-outline-warning w-100 py-3">
                            <i class="fas fa-cog fs-4 mb-2 d-block"></i>
                            <div class="fw-medium">Settings</div>
                        </button>
                    </div>
                    <div class="col-md-3">
                        <button class="btn btn-outline-info w-100 py-3">
                            <i class="fas fa-chart-bar fs-4 mb-2 d-block"></i>
                            <div class="fw-medium">Analytics</div>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Users -->
@if(isset($dashboardData['recent_users']) && $dashboardData['recent_users']->count() > 0)
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-0 fw-semibold">Recent Users</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Role</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($dashboardData['recent_users'] as $recentUser)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 36px; height: 36px;">
                                            <i class="fas fa-user text-muted"></i>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">{{ $recentUser->name }}</div>
                                            <small class="text-muted">{{ $recentUser->email }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge
                                        @if($recentUser->role === 'admin') bg-warning
                                        @elseif($recentUser->role === 'staff') bg-success
                                        @else bg-secondary
                                        @endif">
                                        {{ ucfirst($recentUser->role) }}
                                    </span>
                                </td>
                                <td class="text-muted">{{ $recentUser->created_at->format('M j, Y') }}</td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <button class="btn btn-outline-primary" title="View">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-outline-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-outline-danger" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection
