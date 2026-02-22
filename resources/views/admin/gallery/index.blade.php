@extends('admin.layouts.master')

@section('title', 'Gallery Management')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Gallery Images</h5>
        <a href="{{ route('admin.gallery.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add Image
        </a>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row">
            @forelse($gallery as $image)
            <div class="col-md-3 mb-4">
                <div class="card">
                    <img src="{{ asset('assets/images/gallery/' . $image->image) }}" class="card-img-top" alt="{{ $image->title }}" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h6 class="card-title">{{ $image->title }}</h6>
                        <span class="badge bg-info">{{ $image->category }}</span>
                        <span class="badge bg-{{ $image->status == 'active' ? 'success' : 'secondary' }}">{{ $image->status }}</span>
                        <div class="mt-2">
                            <a href="{{ route('admin.gallery.edit', $image->id) }}" class="btn btn-sm btn-primary"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('admin.gallery.destroy', $image->id) }}" method="POST" style="display: inline;">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center text-muted">No gallery images found</div>
            @endforelse
        </div>
        
        {{ $gallery->links() }}
    </div>
</div>
@endsection
