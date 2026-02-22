@extends('admin.layouts.master')

@section('title', 'Edit Program - IICT Admin')

@section('page_title', 'Edit Program')

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.programs.update', $program->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Program Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $program->name) }}" required>
                        @error('name')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="type" class="form-label">Program Type <span class="text-danger">*</span></label>
                            <select class="form-select" id="type" name="type" required>
                                <option value="undergraduate" {{ old('type', $program->type) == 'undergraduate' ? 'selected' : '' }}>Undergraduate</option>
                                <option value="graduate" {{ old('type', $program->type) == 'graduate' ? 'selected' : '' }}>Graduate</option>
                                <option value="phd" {{ old('type', $program->type) == 'phd' ? 'selected' : '' }}>PhD</option>
                            </select>
                            @error('type')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="duration" class="form-label">Duration <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="duration" name="duration" value="{{ old('duration', $program->duration) }}" placeholder="e.g., 4 years" required>
                            @error('duration')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="description" name="description" rows="4" required>{{ old('description', $program->description) }}</textarea>
                        @error('description')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="eligibility" class="form-label">Eligibility Criteria <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="eligibility" name="eligibility" rows="3" required>{{ old('eligibility', $program->eligibility) }}</textarea>
                        @error('eligibility')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="fees" class="form-label">Tuition Fees <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" class="form-control" id="fees" name="fees" value="{{ old('fees', $program->fees) }}" required>
                            @error('fees')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="application_deadline" class="form-label">Application Deadline <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="application_deadline" name="application_deadline" value="{{ old('application_deadline', $program->application_deadline->format('Y-m-d')) }}" required>
                            @error('application_deadline')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="seats" class="form-label">Available Seats <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="seats" name="seats" value="{{ old('seats', $program->seats) }}" required>
                            @error('seats')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Admission Status <span class="text-danger">*</span></label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="open" {{ old('status', $program->status) == 'open' ? 'selected' : '' }}>Open</option>
                                <option value="closed" {{ old('status', $program->status) == 'closed' ? 'selected' : '' }}>Closed</option>
                                <option value="coming_soon" {{ old('status', $program->status) == 'coming_soon' ? 'selected' : '' }}>Coming Soon</option>
                            </select>
                            @error('status')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="is_active" class="form-label">Visibility</label>
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $program->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    Active (Show on website)
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.programs.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Update Program</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
