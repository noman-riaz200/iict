@extends('layouts.master')

@section('title', 'Research - IICT RUET')

@section('content')
<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1>Research</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Research</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Research Content -->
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
                    <h2 class="mb-4">Research at IICT</h2>
                    <p>IICT is committed to conducting high-quality research that contributes to the advancement of knowledge and addresses real-world challenges in the field of Information and Communication Technology.</p>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-lg-12 mb-4">
                    <h3 class="mb-3">Research Groups</h3>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-brain fa-3x text-primary mb-3"></i>
                            <h4>Artificial Intelligence Lab</h4>
                            <p>Research in machine learning, deep learning, neural networks, and natural language processing.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-eye fa-3x text-primary mb-3"></i>
                            <h4>Computer Vision Lab</h4>
                            <p>Research in image processing, object detection, face recognition, and video analysis.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-network-wired fa-3x text-primary mb-3"></i>
                            <h4>Network & Security Lab</h4>
                            <p>Research in network protocols, cybersecurity, cryptography, and cloud security.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-database fa-3x text-primary mb-3"></i>
                            <h4>Data Science Lab</h4>
                            <p>Research in big data analytics, data mining, data visualization, and business intelligence.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-microchip fa-3x text-primary mb-3"></i>
                            <h4>Embedded Systems Lab</h4>
                            <p>Research in IoT, embedded programming, robotics, and automation systems.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-code fa-3x text-primary mb-3"></i>
                            <h4>Software Engineering Lab</h4>
                            <p>Research in software development methodologies, testing, and software architecture.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h4>Research Publications</h4>
                            <p>IICT faculty and students regularly publish research papers in prestigious international journals and conferences. Our researchers have contributed to numerous publications in areas such as:</p>
                            <ul class="mt-3">
                                <li>IEEE Transactions</li>
                                <li>Elsevier Journals</li>
                                <li>Springer Journals</li>
                                <li>ACM Conferences</li>
                                <li>ICML, NeurIPS, CVPR</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h4>Collaborations</h4>
                            <p>IICT has research collaborations with various international universities and research organizations, including:</p>
                            <ul class="mt-3">
                                <li>University of Texas at Arlington, USA</li>
                                <li>University of Ottawa, Canada</li>
                                <li>Kyushu University, Japan</li>
                                <li>Bangladesh University of Engineering and Technology (BUET)</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
</section>
@endsection
