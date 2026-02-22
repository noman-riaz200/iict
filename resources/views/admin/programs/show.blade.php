@extends('admin.layouts.master')

@section('title', 'View Program - IICT Admin')

@section('page_title', 'Program Details')

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Program Details</h5>
                <div>
                    <a href="{{ route('admin.programs.edit', $program->id) }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <a href="{{ route('admin.programs.index') }}" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
            </div>
            <div class="card-body">
                <h3>{{ $program->name }}</h3>
                
                <div class="mb-3">
                    <span class="badge bg-{{ $program->type == 'undergraduate' ? 'primary' : ($program->type == 'graduate' ? 'info' : 'warning') }}">
                        {{ ucfirst($program->type) }}
                    </span>
                    <span class="badge bg-{{ $program->status == 'open' ? 'success' : ($program->status == 'closed' ? 'danger' : 'warning') }}">
                        {{ ucfirst($program->status) }}
                    </span>
                    <span class="badge {{ $program->is_active ? 'bg-success' : 'bg-secondary' }}">
                        {{ $program->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </div>

                <div class="row mb-4">
                    <div class="col-md-4">
                        <p><strong><i class="fas fa-clock me-2"></i>Duration:</strong> {{ $program->duration }}</p>
                    </div>
                    <div class="col-md-4">
                        <p><strong><i class="fas fa-dollar-sign me-2"></i>Fees:</strong> ${{ number_format($program->fees, 2) }}</p>
                    </div>
                    <div class="col-md-4">
                        <p><strong><i class="fas fa-users me-2"></i>Seats:</strong> {{ $program->seats }}</p>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <p><strong><i class="fas fa-calendar me-2"></i>Deadline:</strong> {{ $program->application_deadline->format('d M Y') }}</p>
                    </div>
                </div>

                <div class="mb-4">
                    <h5>Description</h5>
                    <p>{{ $program->description }}</p>
                </div>

                <div class="mb-4">
                    <h5>Eligibility Criteria</h5>
                    <p>{{ $program->eligibility }}</p>
                </div>

                <div class="d-flex justify-content-end">
                    <form action="{{ route('admin.programs.destroy', $program->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this program?');">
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
