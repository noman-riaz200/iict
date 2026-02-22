@extends('layouts.master')

@section('title', 'Mission & Vision - IICT RUET')

@section('content')
<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1>Mission & Vision</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('about') }}">About</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Mission & Vision</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Mission Vision Content -->
<section class="content-section">
    <div class="container">
        @forelse($content as $item)
            <div class="row mb-5">
                <div class="col-lg-12">
                    <h2>{{ $item->title }}</h2>
                    <div class="content-text">
                        {!! $item->content !!}
                    </div>
                </div>
            </div>
        @empty
            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h3 class="card-title"><i class="fas fa-bullseye text-primary me-2"></i>Mission</h3>
                            <p class="card-text">To produce highly skilled and innovative professionals in Information and Communication Technology by providing quality education, conducting cutting-edge research, and fostering industry-academia collaboration to contribute to the technological advancement of Bangladesh and beyond.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h3 class="card-title"><i class="fas fa-eye text-primary me-2"></i>Vision</h3>
                            <p class="card-text">To become a center of excellence in Information and Communication Technology education and research, producing graduates who are leaders in their fields and contribute to the advancement of technology for the benefit of society.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h3 class="card-title"><i class="fas fa-star text-primary me-2"></i>Core Values</h3>
                            <ul class="list-unstyled">
                                <li><i class="fas fa-check-circle text-primary me-2"></i>Excellence in education and research</li>
                                <li><i class="fas fa-check-circle text-primary me-2"></i>Innovation and creativity</li>
                                <li><i class="fas fa-check-circle text-primary me-2"></i>Integrity and ethics</li>
                                <li><i class="fas fa-check-circle text-primary me-2"></i>Collaboration and teamwork</li>
                                <li><i class="fas fa-check-circle text-primary me-2"></i>Social responsibility</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
</section>
@endsection
