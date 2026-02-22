@extends('admin.layouts.master')

@section('title', 'View Slider - IICT Admin')

@section('page_title', 'Slider Details')

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Slider Details</h5>
                <div>
                    <a href="{{ route('admin.sliders.edit', $slider->id) }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <a href="{{ route('admin.sliders.index') }}" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if($slider->image)
                <div class="mb-4">
                    <img src="{{ asset('storage/'.$slider->image) }}" alt="{{ $slider->title }}" class="img-fluid rounded" style="width: 100%;">
                </div>
                @endif

                <h3>{{ $slider->title }}</h3>
                
                @if($slider->subtitle)
                <p class="text-muted">{{ $slider->subtitle }}</p>
                @endif

                <div class="mb-3">
                    <span class="badge {{ $slider->status == 'active' ? 'bg-success' : 'bg-secondary' }}">
                        {{ ucfirst($slider->status) }}
                    </span>
                    <span class="badge bg-info">Order: {{ $slider->position }}</span>
                </div>

                <div class="row mb-4">
                    @if($slider->button_text)
                    <div class="col-md-6">
                        <p><strong><i class="fas fa-hand-pointer me-2"></i>Button Text:</strong> {{ $slider->button_text }}</p>
                    </div>
                    @endif
                    @if($slider->link)
                    <div class="col-md-6">
                        <p><strong><i class="fas fa-link me-2"></i>Link:</strong> <a href="{{ $slider->link }}" target="_blank">{{ $slider->link }}</a></p>
                    </div>
                    @endif
                </div>

                <div class="d-flex justify-content-end">
                    <form action="{{ route('admin.sliders.destroy', $slider->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this slider?');">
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
