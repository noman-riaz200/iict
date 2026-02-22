@extends('admin.layouts.master')

@section('title', 'View Faculty - IICT Admin')

@section('page_title', 'Faculty Member Details')

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Faculty Member Details</h5>
                <div>
                    <a href="{{ route('admin.faculty.edit', $faculty->id) }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <a href="{{ route('admin.faculty.index') }}" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-4 text-center">
                        @if($faculty->image)
                        <img src="{{ asset('assets/images/faculty/'.$faculty->image) }}" alt="{{ $faculty->name }}" class="img-thumbnail" style="max-height: 200px;">
                        @else
                        <div class="bg-secondary text-white rounded d-flex align-items-center justify-content-center" style="height: 200px;">
                            <i class="fas fa-user fa-4x"></i>
                        </div>
                        @endif
                    </div>
                    <div class="col-md-8">
                        <h3>{{ $faculty->name }}</h3>
                        <p class="text-muted">{{ $faculty->designation }}</p>
                        
                        <span class="badge {{ $faculty->status == 'active' ? 'bg-success' : 'bg-secondary' }}">
                            {{ ucfirst($faculty->status) }}
                        </span>

                        <div class="mt-3">
                            <p><strong><i class="fas fa-building me-2"></i>Department:</strong> {{ $faculty->department }}</p>
                            <p><strong><i class="fas fa-envelope me-2"></i>Email:</strong> {{ $faculty->email }}</p>
                            @if($faculty->phone)
                            <p><strong><i class="fas fa-phone me-2"></i>Phone:</strong> {{ $faculty->phone }}</p>
                            @endif
                        </div>
                    </div>
                </div>

                @if($faculty->biography)
                <div class="mt-4">
                    <h5>Biography</h5>
                    <p>{{ $faculty->biography }}</p>
                </div>
                @endif

                @if($faculty->research_interests)
                <div class="mt-4">
                    <h5>Research Interests</h5>
                    <p>{{ $faculty->research_interests }}</p>
                </div>
                @endif

                <div class="d-flex justify-content-end mt-4">
                    <form action="{{ route('admin.faculty.destroy', $faculty->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this faculty member?');">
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
