@extends('layouts.master')

@section('title', 'Faculty Members - IICT RUET')

@section('content')
<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1>Faculty Members</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Faculty Members</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Faculty Content -->
<section class="content-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 mb-4">
                <h2 class="mb-4">Our Faculty Members</h2>
                <p>IICT has a team of highly qualified and experienced faculty members dedicated to providing quality education and conducting cutting-edge research.</p>
            </div>
        </div>
        
        <div class="row">
            @forelse($faculty as $member)
                <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                    <div class="card h-100">
                        @if($member->image)
                            <img src="{{ asset('assets/images/faculty/' . $member->image) }}" alt="{{ $member->name }}" class="card-img-top" style="height: 250px; object-fit: cover;" onerror="this.src='https://via.placeholder.com/300x250?text=Faculty'">
                        @else
                            <div class="card-img-top d-flex align-items-center justify-content-center bg-light" style="height: 250px;">
                                <i class="fas fa-user fa-4x text-muted"></i>
                            </div>
                        @endif
                        <div class="card-body text-center">
                            <h5 class="card-title">{{ $member->name }}</h5>
                            <p class="card-text text-muted">{{ $member->designation }}</p>
                            @if($member->email)
                                <p class="small text-muted"><i class="fas fa-envelope me-1"></i> {{ $member->email }}</p>
                            @endif
                            <a href="{{ route('faculty.show', $member->slug) }}" class="btn btn-sm btn-primary">View Profile</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-lg-12">
                    <div class="alert alert-info">
                        <p class="mb-0">No faculty members found. Please check back later or contact the administration.</p>
                    </div>
                </div>
            @endforelse
        </div>
        
        <!-- Professors -->
        <div class="row mt-5">
            <div class="col-lg-12">
                <h3 class="mb-4">Professors</h3>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5>Prof. Dr. Mohammad Shahid</h5>
                        <p class="text-muted">Director & Professor</p>
                        <p class="small">PhD, University of Texas at Arlington, USA</p>
                        <p class="small text-muted"><i class="fas fa-envelope me-1"></i> mshahid@ruet.ac.bd</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5>Prof. Dr. AHM Maqsud</h5>
                        <p class="text-muted">Professor</p>
                        <p class="small">PhD, University of Essex, UK</p>
                        <p class="small text-muted"><i class="fas fa-envelope me-1"></i> maqsud@ruet.ac.bd</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5>Prof. Dr. Mohammad Alam</h5>
                        <p class="text-muted">Professor</p>
                        <p class="small">PhD, University of Canterbury, New Zealand</p>
                        <p class="small text-muted"><i class="fas fa-envelope me-1"></i> alam@ruet.ac.bd</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Associate Professors -->
        <div class="row mt-4">
            <div class="col-lg-12">
                <h3 class="mb-4">Associate Professors</h3>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5>Dr. Mohammad Hasan</h5>
                        <p class="text-muted">Associate Professor</p>
                        <p class="small">PhD, University of Malaya, Malaysia</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5>Dr. Sarah Ahmed</h5>
                        <p class="text-muted">Associate Professor</p>
                        <p class="small">PhD, University of Dhaka, Bangladesh</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Assistant Professors -->
        <div class="row mt-4">
            <div class="col-lg-12">
                <h3 class="mb-4">Assistant Professors</h3>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5>Md. Rahman</h5>
                        <p class="text-muted">Assistant Professor</p>
                        <p class="small">M.Sc., RUET</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5>Fatema Akter</h5>
                        <p class="text-muted">Assistant Professor</p>
                        <p class="small">M.Sc., BUET</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Lecturers -->
        <div class="row mt-4">
            <div class="col-lg-12">
                <h3 class="mb-4">Lecturers</h3>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5>Ahmed Khan</h5>
                        <p class="text-muted">Lecturer</p>
                        <p class="small">B.Sc., RUET</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5>Jarina Begum</h5>
                        <p class="text-muted">Lecturer</p>
                        <p class="small">B.Sc., RUET</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
