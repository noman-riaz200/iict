@extends('admin.layouts.master')

@section('title', 'View News - IICT Admin')

@section('page_title', 'News Details')

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">News Details</h5>
                <div>
                    <a href="{{ route('admin.news.edit', $news->id) }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <a href="{{ route('admin.news.index') }}" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if($news->image)
                <div class="mb-4">
                    <img src="{{ asset('assets/images/news/'.$news->image) }}" alt="{{ $news->title }}" class="img-fluid rounded" style="max-height: 400px; width: 100%; object-fit: cover;">
                </div>
                @endif

                <h3>{{ $news->title }}</h3>
                
                <div class="mb-3">
                    <span class="badge {{ $news->status == 'active' ? 'bg-success' : 'bg-secondary' }}">
                        {{ ucfirst($news->status) }}
                    </span>
                    @if($news->is_featured)
                    <span class="badge bg-warning">Featured</span>
                    @endif
                </div>

                <div class="mb-4">
                    <small class="text-muted">
                        <i class="fas fa-calendar me-1"></i> Published: {{ $news->created_at->format('d M Y, h:i A') }}
                    </small>
                </div>

                <div class="mb-4">
                    <h5>Content</h5>
                    <p>{{ $news->content }}</p>
                </div>

                <div class="d-flex justify-content-end">
                    <form action="{{ route('admin.news.destroy', $news->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this news?');">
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
