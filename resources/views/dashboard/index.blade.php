@extends('dashboard.layout')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">
                @if(auth()->user()->isAdmin())
                    <i class="fas fa-crown text-warning me-2"></i>
                    Admin Dashboard
                @elseif(auth()->user()->isStaff())
                    <i class="fas fa-user-tie text-info me-2"></i>
                    Staff Dashboard
                @endif
            </h2>
            <div class="text-muted">
                <i class="fas fa-calendar me-1"></i>
                {{ now()->format('l, F j, Y') }}
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    @if(auth()->user()->isAdmin())
        <div class="col-md-3 mb-3">
            <div class="card stat-card">
                <div class="card-body text-center">
                    <i class="fas fa-users fa-2x mb-3"></i>
                    <div class="stat-number">{{ $dashboardData['statistics']['total_users'] }}</div>
                    <div class="h6 mb-0">Total Users</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card stat-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <div class="card-body text-center">
                    <i class="fas fa-crown fa-2x mb-3"></i>
                    <div class="stat-number">{{ $dashboardData['statistics']['admin_users'] }}</div>
                    <div class="h6 mb-0">Admins</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card stat-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                <div class="card-body text-center">
                    <i class="fas fa-user-tie fa-2x mb-3"></i>
                    <div class="stat-number">{{ $dashboardData['statistics']['staff_users'] }}</div>
                    <div class="h6 mb-0">Staff</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card stat-card" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                <div class="card-body text-center">
                    <i class="fas fa-user fa-2x mb-3"></i>
                    <div class="stat-number">{{ $dashboardData['statistics']['regular_users'] }}</div>
                    <div class="h6 mb-0">Regular Users</div>
                </div>
            </div>
        </div>
    @elseif(auth()->user()->isStaff())
        <div class="col-md-6 mb-3">
            <div class="card stat-card">
                <div class="card-body text-center">
                    <i class="fas fa-users fa-2x mb-3"></i>
                    <div class="stat-number">{{ $dashboardData['statistics']['total_users'] }}</div>
                    <div class="h6 mb-0">Total Users</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="card stat-card" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                <div class="card-body text-center">
                    <i class="fas fa-user-plus fa-2x mb-3"></i>
                    <div class="stat-number">{{ $dashboardData['statistics']['new_users_today'] }}</div>
                    <div class="h6 mb-0">New Users Today</div>
                </div>
            </div>
        </div>
    @endif
</div>

<!-- Recent Users Section -->
@if(isset($dashboardData['recent_users']) && $dashboardData['recent_users']->count() > 0)
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-clock me-2"></i>
                    @if(auth()->user()->isAdmin())
                        Recent Users
                    @else
                        Recent Regular Users
                    @endif
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Created At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($dashboardData['recent_users'] as $recentUser)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                            <i class="fas fa-user text-white"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold">{{ $recentUser->name }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $recentUser->email }}</td>
                                <td>
                                    <span class="badge
                                        @if($recentUser->role === 'admin') bg-warning
                                        @elseif($recentUser->role === 'staff') bg-info
                                        @else bg-secondary
                                        @endif">
                                        {{ ucfirst($recentUser->role) }}
                                    </span>
                                </td>
                                <td>{{ $recentUser->created_at->format('M j, Y') }}</td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </button>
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

<!-- Quick Actions -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-bolt me-2"></i>
                    Quick Actions
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @if(auth()->user()->isAdmin())
                    <div class="col-md-3 mb-3">
                        <a href="#" class="btn btn-outline-primary w-100 p-3">
                            <i class="fas fa-user-plus fa-2x mb-2"></i>
                            <div>Add New User</div>
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="#" class="btn btn-outline-success w-100 p-3">
                            <i class="fas fa-cog fa-2x mb-2"></i>
                            <div>System Settings</div>
                        </a>
                    </div>
                    @endif
                    <div class="col-md-3 mb-3">
                        <a href="#" class="btn btn-outline-info w-100 p-3">
                            <i class="fas fa-chart-bar fa-2x mb-2"></i>
                            <div>View Reports</div>
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="#" class="btn btn-outline-warning w-100 p-3">
                            <i class="fas fa-bell fa-2x mb-2"></i>
                            <div>Notifications</div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
