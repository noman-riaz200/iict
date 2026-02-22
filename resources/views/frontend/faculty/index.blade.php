@extends('layouts.master')

@section('title', 'Faculty - IICT, RUET')

@section('content')
<!-- Page Header -->
<section class="page-header" style="background: linear-gradient(90deg, #003366 0%, #006699 100%); color: white; padding: 50px 0;">
    <div class="container">
        <h1 style="font-weight: 600; font-size: 32px;">Our Faculty</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb" style="background: transparent; padding: 0; margin: 0;">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white" style="text-decoration: none;">Home</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page" style="color: white;">Faculty</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Faculty Section -->
<section class="section-padding">
    <div class="container">
        <div class="row">
            @forelse($faculty as $member)
            <div class="col-md-3 mb-4">
                <div class="card faculty-card h-100" style="border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    <img src="{{ $member->image ? asset('storage/'.$member->image) : 'https://via.placeholder.com/300x300?text='.str_replace(' ', '+', $member->name) }}" class="card-img-top" alt="{{ $member->name }}" style="height: 250px; object-fit: cover;">
                    <div class="card-body text-center">
                        <h5 class="card-title" style="font-weight: 600; color: #003366;">{{ $member->name }}</h5>
                        <p class="card-text mb-1" style="color: #ff6600; font-weight: 500;">{{ $member->designation }}</p>
                        <p class="card-text text-muted small">{{ $member->department }}</p>
                        <p class="card-text small" style="color: #555;"><i class="fas fa-envelope me-2" style="color: #ff6600;"></i>{{ $member->email }}</p>
                    </div>
                    <div class="card-footer text-center" style="background-color: #f8f9fa; border-top: 1px solid #e0e0e0;">
                        <a href="{{ route('faculty.show', $member->slug) }}" class="btn btn-outline-primary btn-sm" style="color: #003366; border-color: #003366;">View Profile</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center">
                <div class="alert alert-info">No faculty members found.</div>
            </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
