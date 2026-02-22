@extends('admin.layouts.master')

@section('title', 'Faculty Management')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Faculty List</h5>
        <a href="{{ route('admin.faculty.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add Faculty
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
                        <th>Image</th>
                        <th>Name</th>
                        <th>Designation</th>
                        <th>Department</th>
                        <th>Position</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($faculty as $member)
                    <tr>
                        <td>{{ $member->id }}</td>
                        <td>
                            @if($member->image)
                                <img src="{{ asset('assets/images/faculty/' . $member->image) }}" alt="{{ $member->name }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 50%;">
                            @else
                                <span class="text-muted">No Image</span>
                            @endif
                        </td>
                        <td>{{ $member->name }}</td>
                        <td>{{ $member->designation }}</td>
                        <td>{{ $member->department }}</td>
                        <td>{{ $member->position }}</td>
                        <td>
                            <span class="status-badge status-{{ $member->status }}">
                                {{ ucfirst($member->status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.faculty.edit', $member->id) }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="{{ route('admin.faculty.show', $member->id) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i>
                            </a>
                            <form action="{{ route('admin.faculty.destroy', $member->id) }}" method="POST" style="display: inline;">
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
                        <td colspan="8" class="text-center text-muted">No faculty members found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{ $faculty->links() }}
    </div>
</div>
@endsection
