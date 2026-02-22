@extends('layouts.master')

@section('title', 'Career - IICT RUET')

@section('content')
<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1>Career</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Career</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Career Content -->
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
                <div class="col-lg-12 mb-4">
                    <h2 class="mb-4">Career Opportunities</h2>
                    <p>IICT provides excellent career opportunities for its graduates. Our alumni are well-placed in leading organizations both in Bangladesh and abroad.</p>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-lg-12">
                    <h3 class="mb-4">Career Prospects</h3>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5><i class="fas fa-code text-primary me-2"></i>Software Development</h5>
                            <ul>
                                <li>Software Engineer</li>
                                <li>Full Stack Developer</li>
                                <li>Mobile App Developer</li>
                                <li>Web Developer</li>
                                <li>Game Developer</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5><i class="fas fa-server text-primary me-2"></i>IT Infrastructure</h5>
                            <ul>
                                <li>System Administrator</li>
                                <li>Network Engineer</li>
                                <li>Database Administrator</li>
                                <li>Cloud Engineer</li>
                                <li>DevOps Engineer</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5><i class="fas fa-brain text-primary me-2"></i>Data & AI</h5>
                            <ul>
                                <li>Data Scientist</li>
                                <li>Machine Learning Engineer</li>
                                <li>Data Analyst</li>
                                <li>AI Researcher</li>
                                <li>Business Analyst</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5><i class="fas fa-shield-alt text-primary me-2"></i>Cybersecurity</h5>
                            <ul>
                                <li>Security Analyst</li>
                                <li>Penetration Tester</li>
                                <li>Security Engineer</li>
                                <li>Incident Responder</li>
                                <li>CISO</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5><i class="fas fa-project-diagram text-primary me-2"></i>Telecommunications</h5>
                            <ul>
                                <li>Telecom Engineer</li>
                                <li>Network Planner</li>
                                <li>RF Engineer</li>
                                <li>System Integration Engineer</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5><i class="fas fa-briefcase text-primary me-2"></i>Management</h5>
                            <ul>
                                <li>IT Project Manager</li>
                                <li>IT Consultant</li>
                                <li>Product Manager</li>
                                <li>Technical Lead</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h3>Top Recruiting Companies</h3>
                            <p class="mt-3">Our graduates are recruited by leading companies including:</p>
                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <ul>
                                        <li>Google</li>
                                        <li>Microsoft</li>
                                        <li>Amazon</li>
                                        <li>IBM</li>
                                        <li>Oracle</li>
                                        <li>Intel</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <ul>
                                        <li>Grameenphone</li>
                                        <li>Banglalion</li>
                                        <li>Robi</li>
                                        <li>Airtel Bangladesh</li>
                                        <li>Bangladesh Bank</li>
                                        <li>Various IT firms in Bangladesh</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h3>Career Support</h3>
                            <p>IICT provides comprehensive career support to its students and alumni:</p>
                            <ul class="mt-3">
                                <li><i class="fas fa-check text-primary me-2"></i>Career counseling and guidance</li>
                                <li><i class="fas fa-check text-primary me-2"></i>Resume building workshops</li>
                                <li><i class="fas fa-check text-primary me-2"></i>Interview preparation</li>
                                <li><i class="fas fa-check text-primary me-2"></i>Job fairs and campus recruitment</li>
                                <li><i class="fas fa-check text-primary me-2"></i>Industry interaction sessions</li>
                                <li><i class="fas fa-check text-primary me-2"></i>Internship opportunities</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-lg-12">
                    <div class="card bg-primary text-white">
                        <div class="card-body text-center">
                            <h3>Join Our Alumni Network</h3>
                            <p>Connect with IICT alumni and stay updated on career opportunities.</p>
                            <a href="{{ route('contact') }}" class="btn btn-light mt-2">Contact Alumni Cell</a>
                        </div>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
</section>
@endsection
