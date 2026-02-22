@extends('layouts.master')

@section('title', 'Contact - IICT, RUET')

@section('content')
<!-- Page Header -->
<section class="page-header" style="background: linear-gradient(90deg, #003366 0%, #006699 100%); color: white; padding: 50px 0;">
    <div class="container">
        <h1 style="font-weight: 600; font-size: 32px;">Contact Us</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb" style="background: transparent; padding: 0; margin: 0;">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white" style="text-decoration: none;">Home</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page" style="color: white;">Contact</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Contact Section -->
<section class="section-padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 mb-4">
                <h2 class="section-title" style="color: #003366;">Get in Touch</h2>
                
                <div class="card mb-4" style="border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    <div class="card-body">
                        <h5 class="card-title" style="color: #003366; font-weight: 600; margin-bottom: 15px;">Institute of Information and Communication Technology</h5>
                        <p class="card-text" style="color: #555; line-height: 1.8;">
                            <i class="fas fa-map-marker-alt me-2" style="color: #ff6600;"></i><strong>Rajshahi University of Engineering & Technology</strong><br>
                            Rajshahi-6204, Bangladesh
                        </p>
                        <p class="card-text" style="color: #555;">
                            <i class="fas fa-envelope me-2" style="color: #ff6600;"></i>info@iict.ruet.ac.bd
                        </p>
                        <p class="card-text" style="color: #555;">
                            <i class="fas fa-phone me-2" style="color: #ff6600;"></i>+880 721 750761
                        </p>
                        <p class="card-text" style="color: #555;">
                            <i class="fas fa-fax me-2" style="color: #ff6600;"></i>+880 721 750761
                        </p>
                    </div>
                </div>
                
                <!-- Map -->
                <div class="card" style="border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    <div class="card-body p-0">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3630.589173996517!2d88.62741331435416!3d24.37450637379823!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39fbf961c67dfd85%3A0x946f1d1d3d1a1c2d!2sRajshahi%20University%20of%20Engineering%20%26%20Technology!5e0!3m2!1sen!2sbd!4v1620000000000!5m2!1sen!2sbd" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6">
                <h2 class="section-title" style="color: #003366;">Send us a Message</h2>
                
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 5px;">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif
                
                <form action="{{ route('contact.submit') }}" method="POST" style="background-color: #f8f9fa; padding: 30px; border-radius: 5px;">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label" style="color: #333; font-weight: 500;">Your Name</label>
                        <input type="text" class="form-control" id="name" name="name" required style="border: 1px solid #ddd; padding: 10px;">
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label" style="color: #333; font-weight: 500;">Email Address</label>
                        <input type="email" class="form-control" id="email" name="email" required style="border: 1px solid #ddd; padding: 10px;">
                    </div>
                    
                    <div class="mb-3">
                        <label for="subject" class="form-label" style="color: #333; font-weight: 500;">Subject</label>
                        <input type="text" class="form-control" id="subject" name="subject" required style="border: 1px solid #ddd; padding: 10px;">
                    </div>
                    
                    <div class="mb-3">
                        <label for="message" class="form-label" style="color: #333; font-weight: 500;">Message</label>
                        <textarea class="form-control" id="message" name="message" rows="5" required style="border: 1px solid #ddd; padding: 10px;"></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="background-color: #003366; border-color: #003366; padding: 10px 25px;">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
