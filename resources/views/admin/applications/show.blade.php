@extends('admin.layouts.master')

@section('title', 'View Application - IICT Admin')

@section('page_title', 'Application Details')

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Application Details</h5>
                <a href="{{ route('admin.applications.index') }}" class="btn btn-sm btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <div>
                        <h3>{{ $application->first_name }} {{ $application->last_name }}</h3>
                        <p class="text-muted mb-0">Application ID: <strong>{{ $application->application_id }}</strong></p>
                    </div>
                    <span class="status-badge status-{{ $application->status }}">{{ ucfirst($application->status) }}</span>
                </div>

                <!-- Personal Information -->
                <h5 class="border-bottom pb-2 mb-3">Personal Information</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <p><strong>Email:</strong> {{ $application->email }}</p>
                        <p><strong>Phone:</strong> {{ $application->phone }}</p>
                        <p><strong>Gender:</strong> {{ ucfirst($application->gender) }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <p><strong>Date of Birth:</strong> {{ $application->date_of_birth->format('d M Y') }}</p>
                        <p><strong>Nationality:</strong> {{ $application->nationality }}</p>
                    </div>
                </div>

                <div class="mb-3">
                    <p><strong>Present Address:</strong> {{ $application->present_address }}</p>
                    <p><strong>Permanent Address:</strong> {{ $application->permanent_address }}</p>
                </div>

                <!-- Academic Information -->
                <h5 class="border-bottom pb-2 mb-3 mt-4">Academic Information</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6>SSC / Equivalent</h6>
                                <p class="mb-1"><strong>GPA:</strong> {{ $application->ssc_gpa }}</p>
                                <p class="mb-1"><strong>Board:</strong> {{ $application->board_ssc }}</p>
                                <p class="mb-0"><strong>Year:</strong> {{ $application->year_ssc }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6>HSC / Equivalent</h6>
                                <p class="mb-1"><strong>GPA:</strong> {{ $application->hsc_gpa }}</p>
                                <p class="mb-1"><strong>Board:</strong> {{ $application->board_hsc }}</p>
                                <p class="mb-0"><strong>Year:</strong> {{ $application->year_hsc }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Program Information -->
                <h5 class="border-bottom pb-2 mb-3 mt-4">Program Information</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <p><strong>Applied Program:</strong> {{ $application->program->name ?? 'N/A' }}</p>
                        <p><strong>Program Type:</strong> {{ ucfirst($application->program->type ?? 'N/A') }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <p><strong>Applied Date:</strong> {{ $application->submitted_at->format('d M Y, h:i A') }}</p>
                    </div>
                </div>

                <!-- Update Status Form -->
                <h5 class="border-bottom pb-2 mb-3 mt-4">Update Status</h5>
                <form action="{{ route('admin.applications.updateStatus', $application->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Application Status</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="pending" {{ $application->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="reviewed" {{ $application->status == 'reviewed' ? 'selected' : '' }}>Reviewed</option>
                                <option value="accepted" {{ $application->status == 'accepted' ? 'selected' : '' }}>Accepted</option>
                                <option value="rejected" {{ $application->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary">Update Status</button>
                        </div>
                    </div>
                </form>

                <!-- Remarks -->
                <div class="mb-4">
                    <label for="remarks" class="form-label">Admin Remarks</label>
                    <textarea class="form-control" id="remarks" rows="3" placeholder="Add remarks about this application...">{{ $application->remarks }}</textarea>
                </div>

                <!-- Delete Form -->
                <div class="d-flex justify-content-end mt-4 border-top pt-3">
                    <form action="{{ route('admin.applications.destroy', $application->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this application?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash"></i> Delete Application
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
