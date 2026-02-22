@extends('layouts.master')

@section('title', 'Programs - IICT, RUET')

@section('content')
<!-- Page Header -->
<section class="page-header bg-primary text-white py-5">
    <div class="container">
        <h1 class="display-4 fw-bold">Academic Programs</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admission.index') }}" class="text-white">Admission</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Programs</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Programs Section -->
<section class="section-padding">
    <div class="container">
        <div class="row">
            @forelse($programs as $program)
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <span class="badge bg-{{ $program->status == 'open' ? 'success' : ($program->status == 'closed' ? 'danger' : 'warning') }} mb-2">
                                    {{ ucfirst($program->status) }}
                                </span>
                                <h4 class="card-title">{{ $program->name }}</h4>
                                <p class="card-text text-muted">{{ ucfirst($program->type) }} Program</p>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <ul class="list-unstyled">
                            @if($program->duration)
                            <li><strong>Duration:</strong> {{ $program->duration }}</li>
                            @endif
                            @if($program->seats)
                            <li><strong>Seats:</strong> {{ $program->seats }}</li>
                            @endif
                            @if($program->fees)
                            <li><strong>Tuition Fees:</strong> Tk. {{ number_format($program->fees) }}</li>
                            @endif
                            @if($program->application_deadline)
                            <li><strong>Deadline:</strong> {{ $program->application_deadline->format('d M Y') }}</li>
                            @endif
                        </ul>
                        
                        @if($program->eligibility)
                        <h6>Eligibility</h6>
                        <p class="small">{{ Str::limit($program->eligibility, 150) }}</p>
                        @endif
                        
                        <div class="mt-3">
                            @if($program->status == 'open')
                            <a href="{{ route('admission.apply', $program->slug) }}" class="btn btn-primary">Apply Now</a>
                            @else
                            <button class="btn btn-secondary" disabled>Admission Closed</button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center">
                <div class="alert alert-info">No programs available at the moment.</div>
            </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
