@extends('admin.layouts.master')

@section('title', 'Notice Management')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Notice List</h5>
        <a href="{{ route('admin.notices.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add Notice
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
                        <th>Title</th>
                        <th>Notice Date</th>
                        <th>Attachment</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($notices as $notice)
                    <tr>
                        <td>{{ $notice->id }}</td>
                        <td>{{ $notice->title }}</td>
                        <td>{{ $notice->notice_date->format('d M Y') }}</td>
                        <td>
                            @if($notice->attachment)
                                <a href="{{ asset('assets/attachments/' . $notice->attachment) }}" target="_blank" class="btn btn-sm btn-info">
                                    <i class="fas fa-download"></i>
                                </a>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <span class="status-badge status-{{ $notice->status }}">
                                {{ ucfirst($notice->status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.notices.edit', $notice->id) }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="{{ route('admin.notices.show', $notice->id) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i>
                            </a>
                            <form action="{{ route('admin.notices.destroy', $notice->id) }}" method="POST" style="display: inline;">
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
                        <td colspan="6" class="text-center text-muted">No notices found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{ $notices->links() }}
    </div>
</div>
@endsection
