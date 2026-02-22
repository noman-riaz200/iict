@extends('layouts.master')

@section('title', 'Undergraduate Programs - IICT RUET')

@section('content')
<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1>Undergraduate Programs</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Undergraduate</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Undergraduate Content -->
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
                    <h2 class="mb-4">Bachelor of Science (B.Sc.) Programs</h2>
                    <p>IICT offers undergraduate programs designed to produce skilled professionals in the field of Information and Communication Technology.</p>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header bg-primary text-white">
                            <h4 class="mb-0">B.Sc. in Computer Science & Engineering (CSE)</h4>
                        </div>
                        <div class="card-body">
                            <h5>Duration: 4 Years (8 Semesters)</h5>
                            <p>The CSE program provides comprehensive knowledge in computer science fundamentals, software development, algorithms, database systems, computer networks, and emerging technologies.</p>
                            <h6 class="mt-3">Career Opportunities:</h6>
                            <ul>
                                <li>Software Engineer</li>
                                <li>System Analyst</li>
                                <li>Database Administrator</li>
                                <li>Network Engineer</li>
                                <li>Web Developer</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header bg-primary text-white">
                            <h4 class="mb-0">B.Sc. in Information & Communication Technology (ICT)</h4>
                        </div>
                        <div class="card-body">
                            <h5>Duration: 4 Years (8 Semesters)</h5>
                            <p>The ICT program focuses on the application of information and communication technologies in business and industry, covering areas like e-commerce, telecommunications, and IT management.</p>
                            <h6 class="mt-3">Career Opportunities:</h6>
                            <ul>
                                <li>IT Consultant</li>
                                <li>Telecommunication Engineer</li>
                                <li>Business Analyst</li>
                                <li>Project Manager</li>
                                <li>System Administrator</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h4>Admission Requirements</h4>
                            <ul>
                                <li>Minimum GPA of 4.0 in SSC and HSC or equivalent examinations</li>
                                <li>Must have Physics, Chemistry, and Mathematics in HSC</li>
                                <li>Selection based on admission test and academic performance</li>
                            </ul>
                            <a href="{{ route('admission.apply') }}" class="btn btn-primary mt-3">Apply Now</a>
                        </div>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
</section>
@endsection
