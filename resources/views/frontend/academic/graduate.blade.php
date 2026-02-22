@extends('layouts.master')

@section('title', 'Graduate Programs - IICT RUET')

@section('content')
<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1>Graduate Programs</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Graduate</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Graduate Content -->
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
                    <h2 class="mb-4">Master of Science (M.Sc.) Programs</h2>
                    <p>IICT offers postgraduate programs for graduates who want to advance their knowledge and research skills in specialized areas of Information and Communication Technology.</p>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header bg-success text-white">
                            <h4 class="mb-0">M.Sc. in Computer Science & Engineering</h4>
                        </div>
                        <div class="card-body">
                            <h5>Duration: 2 Years (4 Semesters)</h5>
                            <p>The M.Sc. in CSE program provides advanced knowledge in computer science research methodologies, cutting-edge technologies, and specialized areas like artificial intelligence, machine learning, and data science.</p>
                            <h6 class="mt-3">Eligibility:</h6>
                            <ul>
                                <li>B.Sc. in CSE/ICT/EEE or equivalent</li>
                                <li>Minimum GPA of 2.5 or equivalent</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header bg-success text-white">
                            <h4 class="mb-0">M.Sc. in Information & Communication Technology</h4>
                        </div>
                        <div class="card-body">
                            <h5>Duration: 2 Years (4 Semesters)</h5>
                            <p>The M.Sc. in ICT program focuses on advanced applications of ICT in various domains, including telecommunications, e-government, and IT management.</p>
                            <h6 class="mt-3">Eligibility:</h6>
                            <ul>
                                <li>B.Sc. in CSE/ICT/EEE or equivalent</li>
                                <li>Minimum GPA of 2.5 or equivalent</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h4>Master of Engineering (M.Engg.)</h4>
                            <p>IICT also offers M.Engg. programs for working professionals who want to enhance their technical skills while continuing their careers.</p>
                            <h6 class="mt-3">Specializations:</h6>
                            <ul>
                                <li>Computer Networks and Communications</li>
                                <li>Software Engineering</li>
                                <li>Data Science and Engineering</li>
                                <li>Embedded Systems</li>
                            </ul>
                            <a href="{{ route('admission.apply') }}" class="btn btn-success mt-3">Apply Now</a>
                        </div>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
</section>
@endsection
