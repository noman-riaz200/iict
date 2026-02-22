@section('title', 'View Page Content - IICT Admin')

@section('page_title', 'Page Content Details')

@section('content')

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Page Content Details</h5>
                <div>
                    <a href="{{ route('admin.pages.edit', $page->id) }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <a href="{{ route('admin.pages.index') }}" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
            </div>
            <div class="card-body">
                <h3>{{ $page->title }}</h3>
                
                <div class="mb-3">
                    <span class="badge bg-{{ $page->status == 'active' ? 'success' : 'secondary' }}">
                        {{ ucfirst($page->status) }}
                    </span>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <p><strong><i class="fas fa-file-alt me-2"></i>Page Name:</strong> {{ ucfirst($page->page_name) }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong><i class="fas fa-th-large me-2"></i>Section:</strong> {{ ucfirst($page->section) }}</p>
                    </div>
                </div>

                @if($page->image)
                <div class="row mb-4">
                    <div class="col-md-12">
                        <p><strong><i class="fas fa-image me-2"></i>Image:</strong></p>
                        <img src="{{ asset('assets/images/pages/' . $page->image) }}" alt="{{ $page->title }}" class="img-thumbnail" style="max-width: 400px;">
                    </div>
                </div>
                @endif

                @if($page->content)
                <div class="row mb-4">
                    <div class="col-md-12">
                        <p><strong><i class="fas fa-align-left me-2"></i>Content:</strong></p>
                        <div class="p-3 bg-light rounded">
                            {!! nl2br(e($page->content)) !!}
                        </div>
                    </div>
                </div>
                @endif

                <div class="row mb-4">
                    <div class="col-md-6">
                        <p class="text-muted"><strong>Created:</strong> {{ $page->created_at->format('F j, Y, g:i A') }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted"><strong>Updated:</strong> {{ $page->updated_at->format('F j, Y, g:i A') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
