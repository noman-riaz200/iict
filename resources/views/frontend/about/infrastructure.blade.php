@extends('layouts.master')

@section('title', 'Infrastructure - IICT RUET')

@section('content')
<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1>Infrastructure</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('about') }}">About</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Infrastructure</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Infrastructure Content -->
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
                <div class="col-lg-12">
                    <h2 class="mb-4">Campus Infrastructure</h2>
                    <p>IICT is housed in a modern building with state-of-the-art facilities designed to provide an optimal learning environment for students.</p>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-building fa-3x text-primary mb-3"></i>
                            <h4>Main Building</h4>
                            <p>A modern 5-story building with spacious classrooms, laboratories, and administrative offices.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-laptop fa-3x text-primary mb-3"></i>
                            <h4>Computer Labs</h4>
                            <p>Well-equipped computer laboratories with high-speed internet connectivity.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-wifi fa-3x text-primary mb-3"></i>
                            <h4>Wi-Fi Campus</h4>
                            <p>High-speed wireless internet access available throughout the campus.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-book fa-3x text-primary mb-3"></i>
                            <h4>Library</h4>
                            <p>A well-stocked library with books, journals, and digital resources.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-flask fa-3x text-primary mb-3"></i>
                            <h4>Research Labs</h4>
                            <p>Advanced research laboratories for various specialized areas.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-users fa-3x text-primary mb-3"></i>
                            <h4>Auditorium</h4>
                            <p>A modern auditorium for seminars, workshops, and cultural events.</p>
                        </div>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
</section>
@endsection
