@extends('layouts.master')

@section('title', 'History - IICT RUET')

@section('content')
<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1>History</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('about') }}">About</a></li>
                        <li class="breadcrumb-item active" aria-current="page">History</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- History Content -->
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
                    <div class="timeline">
                        <div class="row">
                            <div class="col-lg-12">
                                <h2 class="mb-4">Our Journey</h2>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-6 mb-4">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <h4 class="text-primary">Establishment</h4>
                                        <p>The Institute of Information and Communication Technology (IICT) was established in 2005 at Rajshahi University of Engineering and Technology (RUET) with a vision to become a center of excellence in ICT education and research in Bangladesh.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 mb-4">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <h4 class="text-primary">Initial Programs</h4>
                                        <p>IICT started with undergraduate programs in Computer Science & Engineering and Information & Communication Technology, admitting talented students from across the country.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 mb-4">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <h4 class="text-primary">Growth & Expansion</h4>
                                        <p>Over the years, IICT has grown significantly, introducing postgraduate programs, PhD programs, and establishing state-of-the-art research labs and facilities.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 mb-4">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <h4 class="text-primary">Present Status</h4>
                                        <p>Today, IICT is one of the leading institutes in Bangladesh for ICT education and research, producing skilled professionals who are making significant contributions both nationally and internationally.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
</section>
@endsection
