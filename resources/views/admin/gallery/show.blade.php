@extends('admin.layouts.master')

@section('title', 'View Gallery Image - IICT Admin')

@section('page_title', 'Gallery Image Details')

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Gallery Image Details</h5>
                <div>
                    <a href="{{ route('admin.gallery.edit', $gallery->id) }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <a href="{{ route('admin.gallery.index') }}" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if($gallery->image)
                <div class="mb-4">
                    <img src="{{ asset('storage/'.$gallery->image) }}" alt="{{ $gallery->title }}" class="img-fluid rounded" style="max-height: 400px; width: 100%; object-fit: contain;">
                </div>
                @endif

                <h3>{{ $gallery->title }}</h3>
                
                <div class="mb-3">
                    <span class="badge bg-info">{{ ucfirst($gallery->category) }}</span>
                    <span class="badge {{ $gallery->status == 'active' ? 'bg-success' : 'bg-secondary' }}">
                        {{ ucfirst($gallery->status) }}
                    </span>
                </div>

                @if($gallery->description)
                <div class="mb-4">
                    <h5>Description</h5>
                    <p>{{ $gallery->description }}</p>
                </div>
                @endif

                <div class="d-flex justify-content-end">
                    <form action="{{ route('admin.gallery.destroy', $gallery->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this image?');">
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
