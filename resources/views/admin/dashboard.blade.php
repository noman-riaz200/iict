@extends('admin.layouts.master')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <!-- Statistics Cards -->
    <div class="col-md-3 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total News</h6>
                        <h3 class="mb-0">{{ $stats['totalNews'] }}</h3>
                    </div>
                    <div class="icon-box" style="background: #e3f2fd; width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-newspaper text-primary" style="font-size: 24px;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Notices</h6>
                        <h3 class="mb-0">{{ $stats['totalNotices'] }}</h3>
                    </div>
                    <div class="icon-box" style="background: #fff3e0; width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-bullhorn text-warning" style="font-size: 24px;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Events</h6>
                        <h3 class="mb-0">{{ $stats['totalEvents'] }}</h3>
                    </div>
                    <div class="icon-box" style="background: #e8f5e9; width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-calendar-alt text-success" style="font-size: 24px;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Faculty</h6>
                        <h3 class="mb-0">{{ $stats['totalFaculty'] }}</h3>
                    </div>
                    <div class="icon-box" style="background: #fce4ec; width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-users text-danger" style="font-size: 24px;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Gallery Images</h6>
                        <h3 class="mb-0">{{ $stats['totalGallery'] }}</h3>
                    </div>
                    <div class="icon-box" style="background: #f3e5f5; width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-images text-purple" style="font-size: 24px; color: #7b1fa2;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Programs</h6>
                        <h3 class="mb-0">{{ $stats['totalPrograms'] }}</h3>
                    </div>
                    <div class="icon-box" style="background: #e0f7fa; width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-graduation-cap text-info" style="font-size: 24px;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Applications</h6>
                        <h3 class="mb-0">{{ $stats['totalApplications'] }}</h3>
                    </div>
                    <div class="icon-box" style="background: #e8eaf6; width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-user-graduate text-indigo" style="font-size: 24px; color: #3f51b5;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Pending Applications</h6>
                        <h3 class="mb-0">{{ $stats['pendingApplications'] }}</h3>
                    </div>
                    <div class="icon-box" style="background: #fff8e1; width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-clock text-amber" style="font-size: 24px; color: #ff8f00;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Recent Applications</h5>
                <a href="{{ route('admin.applications.index') }}" class="btn btn-sm btn-primary">View All</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Application ID</th>
                                <th>Name</th>
                                <th>Program</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($stats['recentApplications'] as $application)
                            <tr>
                                <td>{{ $application->application_id }}</td>
                                <td>{{ $application->first_name }} {{ $application->last_name }}</td>
                                <td>{{ $application->program->name ?? 'N/A' }}</td>
                                <td>
                                    <span class="status-badge status-{{ $application->status }}">
                                        {{ ucfirst($application->status) }}
                                    </span>
                                </td>
                                <td>{{ $application->created_at->format('d M Y') }}</td>
                                <td>
                                    <a href="{{ route('admin.applications.show', $application->id) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">No recent applications</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Quick Links</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('admin.news.index') }}" class="btn btn-outline-primary w-100">
                            <i class="fas fa-newspaper me-2"></i> Manage News
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('admin.notices.index') }}" class="btn btn-outline-warning w-100">
                            <i class="fas fa-bullhorn me-2"></i> Manage Notices
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('admin.events.index') }}" class="btn btn-outline-success w-100">
                            <i class="fas fa-calendar-alt me-2"></i> Manage Events
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('admin.faculty.index') }}" class="btn btn-outline-danger w-100">
                            <i class="fas fa-users me-2"></i> Manage Faculty
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
