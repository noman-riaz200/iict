@extends('layouts.master')

@section('title', 'Apply - ' . $program->name . ' - IICT, RUET')

@section('content')
<!-- Page Header -->
<section class="page-header" style="background: linear-gradient(90deg, #003366 0%, #006699 100%); color: white; padding: 50px 0;">
    <div class="container">
        <h1 style="font-weight: 600; font-size: 32px;">Application Form</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb" style="background: transparent; padding: 0; margin: 0;">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white" style="text-decoration: none;">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admission.index') }}" class="text-white" style="text-decoration: none;">Admission</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admission.programs') }}" class="text-white" style="text-decoration: none;">Programs</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page" style="color: white;">Apply</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Application Form -->
<section class="section-padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="card" style="border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    <div class="card-header" style="background-color: #003366; color: white; padding: 15px;">
                        <h5 class="mb-0" style="font-weight: 600;">Apply for {{ $program->name }}</h5>
                    </div>
                    <div class="card-body" style="padding: 30px;">
                        <form action="{{ route('admission.submit', $program->slug) }}" method="POST">
                            @csrf
                            
                            <h5 class="mb-3" style="color: #003366; font-weight: 600;">Personal Information</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="first_name" class="form-label" style="color: #333; font-weight: 500;">First Name *</label>
                                    <input type="text" class="form-control" id="first_name" name="first_name" required style="border: 1px solid #ddd; padding: 10px;">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="last_name" class="form-label" style="color: #333; font-weight: 500;">Last Name *</label>
                                    <input type="text" class="form-control" id="last_name" name="last_name" required style="border: 1px solid #ddd; padding: 10px;">
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label" style="color: #333; font-weight: 500;">Email *</label>
                                    <input type="email" class="form-control" id="email" name="email" required style="border: 1px solid #ddd; padding: 10px;">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="phone" class="form-label" style="color: #333; font-weight: 500;">Phone *</label>
                                    <input type="text" class="form-control" id="phone" name="phone" required style="border: 1px solid #ddd; padding: 10px;">
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="gender" class="form-label" style="color: #333; font-weight: 500;">Gender *</label>
                                    <select class="form-select" id="gender" name="gender" required style="border: 1px solid #ddd; padding: 10px;">
                                        <option value="">Select Gender</option>
                                        <option value="male">Male</option>
                                        <option value="female">Female</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="date_of_birth" class="form-label" style="color: #333; font-weight: 500;">Date of Birth *</label>
                                    <input type="date" class="form-control" id="date_of_birth" name="date_of_birth" required style="border: 1px solid #ddd; padding: 10px;">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="nationality" class="form-label" style="color: #333; font-weight: 500;">Nationality *</label>
                                <input type="text" class="form-control" id="nationality" name="nationality" value="Bangladeshi" required style="border: 1px solid #ddd; padding: 10px;">
                            </div>
                            
                            <div class="mb-3">
                                <label for="present_address" class="form-label" style="color: #333; font-weight: 500;">Present Address *</label>
                                <textarea class="form-control" id="present_address" name="present_address" rows="2" required style="border: 1px solid #ddd; padding: 10px;"></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label for="permanent_address" class="form-label" style="color: #333; font-weight: 500;">Permanent Address *</label>
                                <textarea class="form-control" id="permanent_address" name="permanent_address" rows="2" required style="border: 1px solid #ddd; padding: 10px;"></textarea>
                            </div>
                            
                            <h5 class="mb-3 mt-4" style="color: #003366; font-weight: 600;">Academic Information</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="ssc_gpa" class="form-label" style="color: #333; font-weight: 500;">SSC GPA</label>
                                    <input type="number" step="0.01" class="form-control" id="ssc_gpa" name="ssc_gpa" min="0" max="5" style="border: 1px solid #ddd; padding: 10px;">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="hsc_gpa" class="form-label" style="color: #333; font-weight: 500;">HSC GPA</label>
                                    <input type="number" step="0.01" class="form-control" id="hsc_gpa" name="hsc_gpa" min="0" max="5" style="border: 1px solid #ddd; padding: 10px;">
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="board_ssc" class="form-label" style="color: #333; font-weight: 500;">SSC Board</label>
                                    <input type="text" class="form-control" id="board_ssc" name="board_ssc" style="border: 1px solid #ddd; padding: 10px;">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="board_hsc" class="form-label" style="color: #333; font-weight: 500;">HSC Board</label>
                                    <input type="text" class="form-control" id="board_hsc" name="board_hsc" style="border: 1px solid #ddd; padding: 10px;">
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="year_ssc" class="form-label" style="color: #333; font-weight: 500;">SSC Year</label>
                                    <input type="number" class="form-control" id="year_ssc" name="year_ssc" style="border: 1px solid #ddd; padding: 10px;">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="year_hsc" class="form-label" style="color: #333; font-weight: 500;">HSC Year</label>
                                    <input type="number" class="form-control" id="year_hsc" name="year_hsc" style="border: 1px solid #ddd; padding: 10px;">
                                </div>
                            </div>
                            
                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary btn-lg" style="background-color: #003366; border-color: #003366; padding: 12px 30px;">Submit Application</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card" style="border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    <div class="card-header" style="background-color: #003366; color: white; padding: 15px;">
                        <h5 class="mb-0" style="font-weight: 600;">Program Details</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled" style="color: #555;">
                            <li class="mb-2"><strong>Program:</strong> {{ $program->name }}</li>
                            <li class="mb-2"><strong>Type:</strong> {{ ucfirst($program->type) }}</li>
                            @if($program->duration)
                            <li class="mb-2"><strong>Duration:</strong> {{ $program->duration }}</li>
                            @endif
                            @if($program->fees)
                            <li class="mb-2"><strong>Fees:</strong> Tk. {{ number_format($program->fees) }}</li>
                            @endif
                            @if($program->application_deadline)
                            <li><strong>Deadline:</strong> {{ $program->application_deadline->format('d M Y') }}</li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
