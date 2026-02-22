@extends('admin.layouts.master')

@section('title', 'Edit Notice')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Edit Notice</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.notices.update', $notice->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $notice->title) }}" required>
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="5" required>{{ old('description', $notice->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="notice_date" class="form-label">Notice Date <span class="text-danger">*</span></label>
                <input type="date" class="form-control @error('notice_date') is-invalid @enderror" id="notice_date" name="notice_date" value="{{ old('notice_date', $notice->notice_date) }}" required>
                @error('notice_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="attachment" class="form-label">Attachment (PDF/DOC)</label>
                @if($notice->attachment)
                    <div class="mb-2">
                        <a href="{{ asset('assets/attachments/' . $notice->attachment) }}" target="_blank">Current Attachment</a>
                    </div>
                @endif
                <input type="file" class="form-control @error('attachment') is-invalid @enderror" id="attachment" name="attachment">
                <small class="text-muted">Leave empty to keep existing file</small>
                @error('attachment')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                    <option value="active" {{ old('status', $notice->status) == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status', $notice->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.notices.index') }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Update Notice</button>
            </div>
        </form>
    </div>
</div>
@endsection
