@extends('layouts.master')

@section('title', 'Library - IICT RUET')

@section('content')
<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1>Library</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Library</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Library Content -->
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
                    <img src="{{ asset('images/library.jpg') }}" alt="Library" class="img-fluid rounded" onerror="this.src='https://via.placeholder.com/600x400?text=Library'">
                </div>
                <div class="col-lg-6 mb-4">
                    <h2>IICT Library</h2>
                    <p>The IICT Library is a well-stocked knowledge resource center that supports the teaching, learning, and research activities of the institute.</p>
                    <p>Our library provides access to a wide range of books, journals, and digital resources in the field of Information and Communication Technology.</p>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-lg-12">
                    <h3>Resources & Facilities</h3>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5><i class="fas fa-book text-primary me-2"></i>Book Collection</h5>
                            <p>Over 10,000 books covering various topics in Computer Science, IT, and Telecommunications.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5><i class="fas fa-journal-whills text-primary me-2"></i>Journals</h5>
                            <p>Access to over 500 international journals in print and online formats.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5><i class="fas fa-database text-primary me-2"></i>Digital Resources</h5>
                            <p>Online databases including IEEE, ACM, ScienceDirect, and Springer.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5><i class="fas fa-wifi text-primary me-2"></i>Internet Facilities</h5>
                            <p>High-speed internet connectivity for research and academic purposes.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5><i class="fas fa-desktop text-primary me-2"></i>Reading Rooms</h5>
                            <p>Spacious reading rooms with comfortable seating for students and researchers.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5><i class="fas fa-print text-primary me-2"></i>Photocopying</h5>
                            <p>Photocopying and printing services available for students and faculty.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h4>Library Hours</h4>
                            <table class="table table-bordered mt-3">
                                <tr>
                                    <td>Saturday - Thursday</td>
                                    <td>8:00 AM - 8:00 PM</td>
                                </tr>
                                <tr>
                                    <td>Friday</td>
                                    <td>Closed</td>
                                </tr>
                            </table>
                            <p class="mt-3"><i class="fas fa-envelope me-2"></i> library@iict.ruet.ac.bd</p>
                        </div>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
</section>
@endsection
