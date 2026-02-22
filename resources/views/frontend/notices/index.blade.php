@extends('layouts.master')

@section('title', 'Notices - IICT, RUET')

@section('content')
<!-- Page Header -->
<section class="page-header" style="background: linear-gradient(90deg, #003366 0%, #006699 100%); color: white; padding: 50px 0;">
    <div class="container">
        <h1 style="font-weight: 600; font-size: 32px;">Notices</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb" style="background: transparent; padding: 0; margin: 0;">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white" style="text-decoration: none;">Home</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page" style="color: white;">Notices</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Notices Section -->
<section class="section-padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                @forelse($notices as $notice)
                <div class="card notice-card mb-3" style="border-left: 4px solid #003366; border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <h5 class="card-title" style="font-weight: 600;"><a href="{{ route('notices.show', $notice->slug) }}" class="text-decoration-none" style="color: #333;">{{ $notice->title }}</a></h5>
                                <p class="card-text text-muted">{{ Str::limit($notice->description, 150) }}</p>
                            </div>
                            <div class="text-end ms-3">
                                <div class="badge mb-2" style="background-color: #003366; padding: 8px 12px;">{{ $notice->notice_date->format('d M Y') }}</div>
                                @if($notice->attachment)
                                <br>
                                <a href="{{ asset('storage/'.$notice->attachment) }}" class="btn btn-sm btn-outline-primary" target="_blank" style="color: #003366; border-color: #003366; margin-top: 5px;">
                                    <i class="fas fa-download"></i> Download
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="alert alert-info">No notices available at the moment.</div>
                @endforelse
                
                <div class="mt-4">
                    {{ $notices->links() }}
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card" style="border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    <div class="card-header" style="background-color: #003366; color: white; padding: 12px 15px;">
                        <h5 class="mb-0" style="font-size: 16px; font-weight: 600;">Recent Notices</h5>
                    </div>
                    <div class="card-body" style="padding: 15px;">
                        @forelse($notices->take(5) as $notice)
                        <div class="mb-3 pb-3" style="border-bottom: 1px solid #e0e0e0;">
                            <h6 style="font-weight: 600; margin-bottom: 5px;"><a href="{{ route('notices.show', $notice->slug) }}" class="text-decoration-none" style="color: #003366;">{{ $notice->title }}</a></h6>
                            <small class="text-muted">{{ $notice->notice_date->format('d M Y') }}</small>
                        </div>
                        @empty
                        <p class="text-muted">No notices</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
