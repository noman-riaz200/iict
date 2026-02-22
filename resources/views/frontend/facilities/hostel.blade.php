@extends('layouts.master')

@section('title', 'Hostel - IICT RUET')

@section('content')
<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1>Hostel</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Hostel</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Hostel Content -->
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
                    <h2 class="mb-4">Hostel Facilities</h2>
                    <p>IICT provides comfortable hostel accommodation for students coming from different parts of Bangladesh. The hostels are equipped with all necessary amenities to ensure a conducive living and learning environment.</p>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header bg-primary text-white">
                            <h4 class="mb-0">Boys Hostel</h4>
                        </div>
                        <div class="card-body">
                            <p>IICT has separate hostel facilities for male students with modern amenities.</p>
                            <ul>
                                <li>Single and double occupancy rooms</li>
                                <li>Reading rooms</li>
                                <li>Common room with TV</li>
                                <li>Internet facilities</li>
                                <li>24/7 security</li>
                                <li>Mess and dining facilities</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header bg-pink text-white">
                            <h4 class="mb-0">Girls Hostel</h4>
                        </div>
                        <div class="card-body">
                            <p>Dedicated hostel for female students with all necessary facilities.</p>
                            <ul>
                                <li>Single and double occupancy rooms</li>
                                <li>Reading rooms</li>
                                <li>Common room with TV</li>
                                <li>Internet facilities</li>
                                <li>24/7 female security</li>
                                <li>Mess and dining facilities</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-lg-12">
                    <h3>Common Facilities</h3>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-utensils fa-3x text-primary mb-3"></i>
                            <h4>Mess</h4>
                            <p>Hygienic food served in the hostel mess with varied menu.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-bus fa-3x text-primary mb-3"></i>
                            <h4>Transportation</h4>
                            <p>Bus service available for students to commute within the campus.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-hospital fa-3x text-primary mb-3"></i>
                            <h4>Medical</h4>
                            <p>Medical facilities and first aid available in the campus.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-dumbbell fa-3x text-primary mb-3"></i>
                            <h4>Gym</h4>
                            <p>Well-equipped gymnasium for physical fitness.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-book-open fa-3x text-primary mb-3"></i>
                            <h4>Study Room</h4>
                            <p>Quiet study rooms for academic activities.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-shopping-cart fa-3x text-primary mb-3"></i>
                            <h4>Store</h4>
                            <p>Daily necessities available in the hostel store.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h4>Hostel Admission</h4>
                            <p>Hostel seats are allocated to students based on their academic performance and distance from their hometown. Students can apply for hostel accommodation during the admission process.</p>
                            <ul class="mt-3">
                                <li>Online application through student portal</li>
                                <li>Allocation based on merit and distance</li>
                                <li>Hostel fee: TBA per semester</li>
                            </ul>
                            <a href="{{ route('contact') }}" class="btn btn-primary mt-3">Contact for Details</a>
                        </div>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
</section>
@endsection
