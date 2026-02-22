@extends('layouts.master')

@section('title', 'Events - IICT, RUET')

@section('content')
<!-- Page Header -->
<section class="page-header" style="background: linear-gradient(90deg, #003366 0%, #006699 100%); color: white; padding: 50px 0;">
    <div class="container">
        <h1 style="font-weight: 600; font-size: 32px;">Events</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb" style="background: transparent; padding: 0; margin: 0;">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white" style="text-decoration: none;">Home</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page" style="color: white;">Events</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Events Section -->
<section class="section-padding">
    <div class="container">
        <div class="row">
            @forelse($events as $event)
            <div class="col-md-6 mb-4">
                <div class="card event-card h-100" style="border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    <div class="row g-0">
                        <div class="col-md-4">
                            <img src="{{ $event->image ? asset('storage/'.$event->image) : 'https://via.placeholder.com/300x200?text=Event' }}" class="img-fluid rounded-start h-100" alt="{{ $event->title }}" style="object-fit: cover; height: 100%; min-height: 150px;">
                        </div>
                        <div class="col-md-8">
                            <div class="card-body">
                                <h5 class="card-title" style="font-weight: 600; color: #003366;"><a href="{{ route('events.show', $event->slug) }}" class="text-decoration-none" style="color: #003366;">{{ $event->title }}</a></h5>
                                <p class="card-text text-muted small">
                                    <i class="fas fa-calendar me-1" style="color: #ff6600;"></i> {{ $event->event_date->format('d M Y, h:i A') }}<br>
                                    <i class="fas fa-map-marker me-1" style="color: #ff6600;"></i> {{ $event->location }}
                                </p>
                                <p class="card-text" style="color: #555;">{{ Str::limit($event->description, 100) }}</p>
                                <a href="{{ route('events.show', $event->slug) }}" class="btn btn-sm btn-outline-primary" style="color: #003366; border-color: #003366;">Read More</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center">
                <div class="alert alert-info">No events available at the moment.</div>
            </div>
            @endforelse
        </div>
        
        <div class="mt-4">
            {{ $events->links() }}
        </div>
    </div>
</section>
@endsection
