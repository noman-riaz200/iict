@extends('layouts.master')

@section('title', 'Check Status - IICT, RUET')

@section('content')
<!-- Page Header -->
<section class="page-header bg-primary text-white py-5">
    <div class="container">
        <h1 class="display-4 fw-bold">Check Application Status</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admission.index') }}" class="text-white">Admission</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Check Status</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Check Status -->
<section class="section-padding">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                @if(isset($application))
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Application Status</h5>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-4">
                            <h4>{{ $application->full_name }}</h4>
                            <p class="text-muted">Application ID: {{ $application->application_id }}</p>
                        </div>
                        
                        <table class="table table-bordered">
                            <tr>
                                <th>Program</th>
                                <td>{{ $application->program->name }}</td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>{{ $application->email }}</td>
                            </tr>
                            <tr>
                                <th>Phone</th>
                                <td>{{ $application->phone }}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    <span class="badge bg-{{ $application->status == 'accepted' ? 'success' : ($application->status == 'rejected' ? 'danger' : ($application->status == 'reviewed' ? 'info' : 'warning')) }}">
                                        {{ ucfirst($application->status) }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Submitted On</th>
                                <td>{{ $application->submitted_at->format('d M Y, h:i A') }}</td>
                            </tr>
                            @if($application->remarks)
                            <tr>
                                <th>Remarks</th>
                                <td>{{ $application->remarks }}</td>
                            </tr>
                            @endif
                        </table>
                        
                        <div class="text-center mt-3">
                            <a href="{{ route('admission.status') }}" class="btn btn-outline-primary">Check Another</a>
                        </div>
                    </div>
                </div>
                @else
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Check Application Status</h5>
                    </div>
                    <div class="card-body">
                        @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif
                        
                        <form action="{{ route('admission.status.check') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="application_id" class="form-label">Application ID</label>
                                <input type="text" class="form-control" id="application_id" name="application_id" placeholder="e.g., IICT-XXXXXXXX" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100">Check Status</button>
                        </form>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
