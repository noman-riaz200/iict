@extends('layouts.master')

@section('title', 'PhD Program - IICT RUET')

@section('content')
<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1>PhD Program</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">PhD</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- PhD Content -->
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
                    <h2 class="mb-4">Doctor of Philosophy (PhD) Program</h2>
                    <p>IICT offers PhD programs for researchers who wish to contribute to the advancement of knowledge in the field of Information and Communication Technology. Our PhD program is designed to produce world-class researchers and academicians.</p>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-lg-12 mb-4">
                    <div class="card">
                        <div class="card-header bg-dark text-white">
                            <h4 class="mb-0">PhD in Computer Science & Engineering / Information & Communication Technology</h4>
                        </div>
                        <div class="card-body">
                            <h5>Duration: 3-5 Years</h5>
                            <p>The PhD program involves advanced coursework, comprehensive examinations, and original research leading to a dissertation.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h4><i class="fas fa-search text-primary me-2"></i>Research Areas</h4>
                            <ul>
                                <li>Artificial Intelligence & Machine Learning</li>
                                <li>Computer Vision & Image Processing</li>
                                <li>Data Science & Big Data Analytics</li>
                                <li>Computer Networks & Communications</li>
                                <li>Cybersecurity & Cryptography</li>
                                <li>Software Engineering</li>
                                <li>Internet of Things (IoT)</li>
                                <li>Cloud Computing</li>
                                <li>Blockchain Technology</li>
                                <li>Embedded Systems</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h4><i class="fas fa-clipboard-check text-primary me-2"></i>Eligibility</h4>
                            <ul>
                                <li>M.Sc. or M.Engg. in CSE/ICT/EEE or related field</li>
                                <li>Minimum GPA of 3.5 or equivalent</li>
                                <li>Research proposal in the chosen area</li>
                                <li>Two recommendation letters</li>
                                <li>English proficiency proof (IELTS/TOEFL for international students)</li>
                            </ul>
                            <h4 class="mt-4"><i class="fas fa-graduation-cap text-primary me-2"></i>Facilities</h4>
                            <ul>
                                <li>Full scholarship opportunities</li>
                                <li>State-of-the-art research labs</li>
                                <li>Monthly stipend for funded students</li>
                                <li>Conference travel support</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body text-center">
                            <h4>How to Apply</h4>
                            <p>Interested candidates should contact the Director of IICT or visit the admission office for application procedures.</p>
                            <a href="{{ route('contact') }}" class="btn btn-dark mt-3">Contact Us</a>
                        </div>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
</section>
@endsection
