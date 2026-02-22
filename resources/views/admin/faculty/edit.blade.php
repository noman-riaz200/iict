@extends('admin.layouts.master')

@section('title', 'Edit Faculty - IICT Admin')

@section('page_title', 'Edit Faculty Member')

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.faculty.update', $faculty->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $faculty->name) }}" required>
                        @error('name')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="designation" class="form-label">Designation <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="designation" name="designation" value="{{ old('designation', $faculty->designation) }}" required>
                            @error('designation')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="department" class="form-label">Department <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="department" name="department" value="{{ old('department', $faculty->department) }}" required>
                            @error('department')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $faculty->email) }}" required>
                            @error('email')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">Phone</label>
                            <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone', $faculty->phone) }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label">Photo</label>
                        @if($faculty->image)
                        <div class="mb-2">
                            <img src="{{ asset('assets/images/faculty/'.$faculty->image) }}" alt="{{ $faculty->name }}" class="img-thumbnail" style="max-height: 150px;">
                            <small class="d-block text-muted">Current photo</small>
                        </div>
                        @endif
                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                        <small class="text-muted">Max size: 2MB. Supported: jpeg, png, jpg, gif</small>
                        @error('image')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="biography" class="form-label">Biography</label>
                        <textarea class="form-control" id="biography" name="biography" rows="4">{{ old('biography', $faculty->biography) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="research_interests" class="form-label">Research Interests</label>
                        <textarea class="form-control" id="research_interests" name="research_interests" rows="3">{{ old('research_interests', $faculty->research_interests) }}</textarea>
                        <small class="text-muted">Separate interests with commas</small>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="position" class="form-label">Display Order <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="position" name="position" value="{{ old('position', $faculty->position) }}" required>
                            @error('position')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="active" {{ old('status', $faculty->status) == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status', $faculty->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('status')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.faculty.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Update Faculty Member</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
