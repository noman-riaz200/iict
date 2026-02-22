@extends('layouts.master')

@section('title', 'About - IICT, RUET')

@section('content')
<!-- Page Header -->
<section class="page-header" style="background: linear-gradient(90deg, #003366 0%, #006699 100%); color: white; padding: 50px 0;">
    <div class="container">
        <h1 style="font-weight: 600; font-size: 32px;">About IICT</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb" style="background: transparent; padding: 0; margin: 0;">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white" style="text-decoration: none;">Home</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page" style="color: white;">About</li>
            </ol>
        </nav>
    </div>
</section>

<!-- About Content -->
<section class="section-padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <h2 class="section-title" style="color: #003366;">Welcome to IICT</h2>
                <p style="color: #555; line-height: 1.8;">The Institute of Information and Communication Technology (IICT) at Rajshahi University of Engineering & Technology (RUET) is one of the leading institutes in Bangladesh for engineering education and research in the field of Information and Communication Technology.</p>
                
                <p style="color: #555; line-height: 1.8;">Established with a vision to produce world-class engineers and researchers, IICT offers undergraduate and postgraduate programs that equip students with the knowledge and skills required to meet the challenges of the rapidly evolving technology sector.</p>
                
                <h4 class="mt-4" style="color: #003366; font-weight: 600;">Our Mission</h4>
                <p style="color: #555; line-height: 1.8;">To provide quality education, conduct cutting-edge research, and contribute to the technological advancement of Bangladesh and the world through innovation and excellence in information and communication technology.</p>
                
                <h4 class="mt-4" style="color: #003366; font-weight: 600;">Our Vision</h4>
                <p style="color: #555; line-height: 1.8;">To be a center of excellence in education and research in information and communication technology, producing highly skilled professionals who can contribute to the national and global technology sector.</p>
                
                <h4 class="mt-4" style="color: #003366; font-weight: 600;">Our Objectives</h4>
                <ul style="color: #555; line-height: 1.8;">
                    <li>To provide quality education in ICT engineering</li>
                    <li>To conduct advanced research in emerging technologies</li>
                    <li>To produce skilled professionals for the IT industry</li>
                    <li>To collaborate with industry and academia nationally and internationally</li>
                    <li>To contribute to the technological development of Bangladesh</li>
                </ul>
            </div>
            
            <div class="col-lg-4">
                <div class="card" style="border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    <div class="card-body" style="background-color: #f8f9fa;">
                        <h5 class="card-title" style="color: #003366; font-weight: 600; margin-bottom: 15px;">Quick Facts</h5>
                        <ul class="list-unstyled" style="color: #555;">
                            <li class="mb-2"><strong>Established:</strong> 2003</li>
                            <li class="mb-2"><strong>Location:</strong> RUET, Rajshahi</li>
                            <li class="mb-2"><strong>Programs:</strong> BSc, MSc, PhD</li>
                            <li class="mb-2"><strong>Students:</strong> 500+</li>
                            <li><strong>Faculty:</strong> 30+</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Facilities Section -->
<section class="section-padding" style="background-color: #f8f9fa;">
    <div class="container">
        <h2 class="section-title text-center" style="color: #003366;">Facilities</h2>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card h-100" style="border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    <div class="card-body text-center" style="padding: 30px;">
                        <i class="fas fa-laptop fa-3x mb-3" style="color: #ff6600;"></i>
                        <h5 style="color: #003366; font-weight: 600;">Computer Lab</h5>
                        <p style="color: #555; margin-bottom: 0;">State-of-the-art computer labs with high-speed internet connectivity</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100" style="border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    <div class="card-body text-center" style="padding: 30px;">
                        <i class="fas fa-wifi fa-3x mb-3" style="color: #ff6600;"></i>
                        <h5 style="color: #003366; font-weight: 600;">Wi-Fi Campus</h5>
                        <p style="color: #555; margin-bottom: 0;">High-speed wireless internet access throughout the campus</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100" style="border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    <div class="card-body text-center" style="padding: 30px;">
                        <i class="fas fa-book fa-3x mb-3" style="color: #ff6600;"></i>
                        <h5 style="color: #003366; font-weight: 600;">Library</h5>
                        <p style="color: #555; margin-bottom: 0;">Well-stocked library with digital resources and journals</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
