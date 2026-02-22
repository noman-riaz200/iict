@extends('layouts.master')

@section('title', 'Admission - IICT, RUET')

@section('content')
<!-- Page Header -->
<section class="page-header" style="background: linear-gradient(90deg, #003366 0%, #006699 100%); color: white; padding: 50px 0;">
    <div class="container">
        <h1 style="font-weight: 600; font-size: 32px;">Admission</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb" style="background: transparent; padding: 0; margin: 0;">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white" style="text-decoration: none;">Home</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page" style="color: white;">Admission</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Admission Home -->
<section class="section-padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <h2 class="section-title" style="color: #003366;">Welcome to IICT Admission</h2>
                <p style="color: #555; line-height: 1.8;">Institute of Information and Communication Technology (IICT) at RUET offers undergraduate and graduate programs in the field of Information and Communication Technology. We welcome talented students who aspire to become leaders in technology.</p>
                
                <h4 class="mt-4" style="color: #003366; font-weight: 600;">Why Choose IICT?</h4>
                <ul style="color: #555; line-height: 1.8;">
                    <li>World-class education in ICT engineering</li>
                    <li>Experienced faculty members</li>
                    <li>State-of-the-art laboratories</li>
                    <li>Research opportunities</li>
                    <li>Industry connections and placements</li>
                </ul>
                
                <h4 class="mt-4" style="color: #003366; font-weight: 600;">Admission Process</h4>
                <p style="color: #555; line-height: 1.8;">Our admission process is designed to identify talented students with the potential to excel in their chosen field. The process includes:</p>
                <ol style="color: #555; line-height: 1.8;">
                    <li>Online Application Submission</li>
                    <li>Document Verification</li>
                    <li>Selection based on academic merit</li>
                    <li>Admission Confirmation</li>
                </ol>
                
                <div class="mt-4">
                    <a href="{{ route('admission.programs') }}" class="btn btn-primary me-2" style="background-color: #003366; border-color: #003366; padding: 10px 25px;">View Programs</a>
                    <a href="{{ route('admission.status') }}" class="btn btn-outline-primary" style="color: #003366; border-color: #003366; padding: 10px 25px;">Check Status</a>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card mb-4" style="border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    <div class="card-body" style="background: linear-gradient(90deg, #003366 0%, #006699 100%); color: white;">
                        <h5 class="card-title" style="font-weight: 600;">Important Dates</h5>
                        <ul class="list-unstyled mb-0" style="color: white;">
                            <li class="mb-2">Application Start: As announced</li>
                            <li class="mb-2">Application Deadline: As announced</li>
                            <li>Admission Test: As announced</li>
                        </ul>
                    </div>
                </div>
                
                <div class="card" style="border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    <div class="card-header" style="background-color: #003366; color: white; padding: 12px 15px;">
                        <h5 class="mb-0" style="font-size: 16px; font-weight: 600;">Open Programs</h5>
                    </div>
                    <div class="card-body" style="padding: 15px;">
                        @forelse($openPrograms as $program)
                        <div class="mb-3 pb-3" style="border-bottom: 1px solid #e0e0e0;">
                            <h6 style="font-weight: 600; color: #003366;">{{ $program->name }}</h6>
                            <small class="text-muted">{{ ucfirst($program->type) }}</small><br>
                            <a href="{{ route('admission.apply', $program->slug) }}" class="btn btn-sm btn-outline-primary mt-2" style="color: #003366; border-color: #003366;">Apply Now</a>
                        </div>
                        @empty
                        <p class="text-muted">No programs open for admission</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
