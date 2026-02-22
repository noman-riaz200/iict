@extends('admin.layouts.master')

@section('title', 'Program Management')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Program List</h5>
        <a href="{{ route('admin.programs.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add Program
        </a>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Duration</th>
                        <th>Fees</th>
                        <th>Deadline</th>
                        <th>Seats</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($programs as $program)
                    <tr>
                        <td>{{ $program->id }}</td>
                        <td>{{ $program->name }}</td>
                        <td>
                            <span class="badge bg-{{ $program->type == 'undergraduate' ? 'primary' : ($program->type == 'graduate' ? 'info' : 'warning') }}">
                                {{ ucfirst($program->type) }}
                            </span>
                        </td>
                        <td>{{ $program->duration }}</td>
                        <td>${{ number_format($program->fees, 2) }}</td>
                        <td>{{ $program->application_deadline ? $program->application_deadline->format('d M Y') : 'N/A' }}</td>
                        <td>{{ $program->seats }}</td>
                        <td>
                            <span class="badge bg-{{ $program->status == 'open' ? 'success' : ($program->status == 'closed' ? 'danger' : 'warning') }}">
                                {{ ucfirst($program->status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.programs.edit', $program->id) }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.programs.destroy', $program->id) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted">No programs found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{ $programs->links() }}
    </div>
</div>
@endsection
