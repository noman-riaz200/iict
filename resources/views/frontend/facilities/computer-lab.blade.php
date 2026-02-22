@extends('layouts.master')

@section('title', 'Computer Lab - IICT RUET')

@section('content')
<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1>Computer Lab</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Computer Lab</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Computer Lab Content -->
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
                    <h2 class="mb-4">Computer Laboratories</h2>
                    <p>IICT has several well-equipped computer laboratories that provide students with hands-on experience with the latest hardware and software technologies.</p>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header bg-primary text-white">
                            <h4 class="mb-0">General Computer Lab</h4>
                        </div>
                        <div class="card-body">
                            <p>A spacious lab with 100 computers for general programming and coursework.</p>
                            <ul>
                                <li>100 Intel Core i7 workstations</li>
                                <li>8GB RAM each</li>
                                <li>500GB SSD storage</li>
                                <li>24" LCD monitors</li>
                                <li>High-speed internet connectivity</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header bg-success text-white">
                            <h4 class="mb-0">Networking Lab</h4>
                        </div>
                        <div class="card-body">
                            <p>Specialized lab for network configuration and simulation.</p>
                            <ul>
                                <li>Cisco networking equipment</li>
                                <li>Network simulation software (Packet Tracer, GNS3)</li>
                                <li>Wireless access points</li>
                                <li>Server room with rack servers</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header bg-info text-white">
                            <h4 class="mb-0">Software Development Lab</h4>
                        </div>
                        <div class="card-body">
                            <p>Lab for software development and testing projects.</p>
                            <ul>
                                <li>Integrated Development Environments</li>
                                <li>Version control systems</li>
                                <li>Testing tools</li>
                                <li>Cloud platforms</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header bg-warning text-dark">
                            <h4 class="mb-0">Multimedia Lab</h4>
                        </div>
                        <div class="card-body">
                            <p>Lab for multimedia projects and graphic design.</p>
                            <ul>
                                <li>Graphic design software</li>
                                <li>Video editing tools</li>
                                <li>Animation software</li>
                                <li>High-performance GPUs</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h4>Software Available</h4>
                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <h5>Programming Languages</h5>
                                    <ul>
                                        <li>C, C++, Java, Python</li>
                                        <li>JavaScript, PHP, Ruby</li>
                                        <li>C#, .NET Framework</li>
                                        <li>SQL, MongoDB</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h5>Tools & IDEs</h5>
                                    <ul>
                                        <li>Visual Studio Code</li>
                                        <li>Eclipse, IntelliJ IDEA</li>
                                        <li>MATLAB, Simulink</li>
                                        <li>Adobe Creative Suite</li>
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
                            <h4>Lab Rules & Regulations</h4>
                            <ul class="mt-3">
                                <li>Students must bring their valid ID cards to access the labs</li>
                                <li>No food or drinks allowed inside the labs</li>
                                <li>Users are responsible for saving their work</li>
                                <li>No unauthorized software installation</li>
                                <li>Respect others and maintain silence</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
</section>
@endsection
