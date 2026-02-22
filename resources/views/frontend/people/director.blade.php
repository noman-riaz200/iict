@extends('layouts.master')

@section('title', 'Director - IICT RUET')

@section('content')
<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1>Director</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Director</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Director Content -->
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
                <div class="col-lg-4 mb-4">
                    <div class="card">
                        <div class="card-body text-center">
                            <img src="{{ asset('images/director.jpg') }}" alt="Director" class="img-fluid rounded mb-3" style="max-width: 200px;" onerror="this.src='https://via.placeholder.com/200x250?text=Director'">
                            <h3>Prof. Dr. Mohammad Shahid</h3>
                            <p class="text-muted">Director, IICT</p>
                            <p class="text-muted">Professor, Department of Computer Science & Engineering</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h3>Message from the Director</h3>
                            <p>Welcome to the Institute of Information and Communication Technology (IICT) at Rajshahi University of Engineering and Technology (RUET).</p>
                            <p>IICT was established with a vision to become a center of excellence in ICT education and research in Bangladesh. Over the years, we have strived to provide quality education that combines theoretical knowledge with practical skills.</p>
                            <p>Our faculty members are highly qualified and experienced in their respective fields. We have state-of-the-art laboratories and research facilities that enable our students to work on cutting-edge technologies.</p>
                            <p>Our graduates are well-placed in leading organizations both in Bangladesh and abroad, contributing to the technological advancement of our nation and the world.</p>
                            <p>We invite you to explore our programs and join us in our journey towards excellence in ICT education and research.</p>
                            
                            <div class="mt-4">
                                <h5>Contact Information:</h5>
                                <p><i class="fas fa-envelope me-2"></i> director@iict.ruet.ac.bd</p>
                                <p><i class="fas fa-phone me-2"></i> +88 0721 750100</p>
                                <p><i class="fas fa-map-marker-alt me-2"></i> IICT Building, RUET, Rajshahi-6204, Bangladesh</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-lg-12">
                    <h3>Academic Background</h3>
                </div>
                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5><i class="fas fa-graduation-cap text-primary me-2"></i>PhD</h5>
                            <p>University of Texas at Arlington, USA<br>Year: 2005</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5><i class="fas fa-graduation-cap text-primary me-2"></i>M.Sc. Engineering</h5>
                            <p>Bangladesh University of Engineering and Technology (BUET)<br>Year: 1998</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5><i class="fas fa-graduation-cap text-primary me-2"></i>B.Sc. Engineering</h5>
                            <p>Rajshahi University of Engineering and Technology (RUET)<br>Year: 1995</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-lg-12">
                    <h3>Research Interests</h3>
                </div>
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <ul class="list-inline">
                                <li class="list-inline-item badge bg-primary p-2 me-2 mb-2">Computer Networks</li>
                                <li class="list-inline-item badge bg-primary p-2 me-2 mb-2">Wireless Communications</li>
                                <li class="list-inline-item badge bg-primary p-2 me-2 mb-2">Mobile Computing</li>
                                <li class="list-inline-item badge bg-primary p-2 me-2 mb-2">Internet of Things</li>
                                <li class="list-inline-item badge bg-primary p-2 me-2 mb-2">Network Security</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
</section>
@endsection
