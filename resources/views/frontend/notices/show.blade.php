@extends('layouts.master')

@section('title', $notice->title . ' - IICT, RUET')

@section('content')
<!-- Page Header -->
<section class="page-header bg-primary text-white py-5">
    <div class="container">
        <h1 class="display-4 fw-bold">Notice Details</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('notices.index') }}" class="text-white">Notices</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">{{ Str::limit($notice->title, 30) }}</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Notice Detail -->
<section class="section-padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-primary">{{ $notice->notice_date->format('d M Y') }}</span>
                            @if($notice->attachment)
                            <a href="{{ asset('storage/'.$notice->attachment) }}" class="btn btn-primary" target="_blank">
                                <i class="fas fa-download me-2"></i> Download Attachment
                            </a>
                            @endif
                        </div>
                        <h3 class="card-title">{{ $notice->title }}</h3>
                        <hr>
                        <div class="card-text">
                            {!! $notice->description !!}
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">More Notices</h5>
                    </div>
                    <div class="card-body">
                        <a href="{{ route('notices.index') }}" class="btn btn-outline-primary w-100">View All Notices</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
