@extends('layouts.master')

@section('title', $event->title . ' - IICT, RUET')

@section('content')
<!-- Page Header -->
<section class="page-header bg-primary text-white py-5">
    <div class="container">
        <h1 class="display-4 fw-bold">Event Details</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('events.index') }}" class="text-white">Events</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">{{ Str::limit($event->title, 30) }}</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Event Detail -->
<section class="section-padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                @if($event->image)
                <img src="{{ asset('storage/'.$event->image) }}" class="img-fluid rounded mb-4" alt="{{ $event->title }}">
                @endif
                
                <h3>{{ $event->title }}</h3>
                
                <div class="mb-3">
                    <span class="badge bg-primary me-2"><i class="fas fa-calendar me-1"></i> {{ $event->event_date->format('d M Y, h:i A') }}</span>
                    <span class="badge bg-secondary"><i class="fas fa-map-marker me-1"></i> {{ $event->location }}</span>
                </div>
                
                <hr>
                
                <div class="card-text">
                    {!! $event->description !!}
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Event Details</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled">
                            <li class="mb-3">
                                <strong><i class="fas fa-calendar me-2"></i>Date & Time:</strong><br>
                                {{ $event->event_date->format('d M Y, h:i A') }}
                            </li>
                            <li class="mb-3">
                                <strong><i class="fas fa-map-marker me-2"></i>Venue:</strong><br>
                                {{ $event->location }}
                            </li>
                        </ul>
                    </div>
                </div>
                
                <div class="mt-3">
                    <a href="{{ route('events.index') }}" class="btn btn-outline-primary w-100">View All Events</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
