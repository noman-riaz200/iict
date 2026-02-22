@extends('admin.layouts.master')

@section('title', 'View Notice - IICT Admin')

@section('page_title', 'Notice Details')

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Notice Details</h5>
                <div>
                    <a href="{{ route('admin.notices.edit', $notice->id) }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <a href="{{ route('admin.notices.index') }}" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
            </div>
            <div class="card-body">
                <h3>{{ $notice->title }}</h3>
                
                <div class="mb-3">
                    <span class="badge {{ $notice->status == 'active' ? 'bg-success' : 'bg-secondary' }}">
                        {{ ucfirst($notice->status) }}
                    </span>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <p><strong><i class="fas fa-calendar me-2"></i>Notice Date:</strong> {{ $notice->notice_date->format('d M Y') }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong><i class="fas fa-clock me-2"></i>Published:</strong> {{ $notice->created_at->format('d M Y, h:i A') }}</p>
                    </div>
                </div>

                @if($notice->attachment)
                <div class="mb-4">
                    <p><strong><i class="fas fa-paperclip me-2"></i>Attachment:</strong></p>
                    <a href="{{ asset('assets/attachments/'.$notice->attachment) }}" class="btn btn-outline-primary" target="_blank">
                        <i class="fas fa-download me-1"></i> Download Attachment
                    </a>
                </div>
                @endif

                <div class="mb-4">
                    <h5>Description</h5>
                    <p>{{ $notice->description }}</p>
                </div>

                <div class="d-flex justify-content-end">
                    <form action="{{ route('admin.notices.destroy', $notice->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this notice?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
