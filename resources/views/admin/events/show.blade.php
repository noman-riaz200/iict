@extends('admin.layouts.master')

@section('title', 'View Event - IICT Admin')

@section('page_title', 'Event Details')

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Event Details</h5>
                <div>
                    <a href="{{ route('admin.events.edit', $event->id) }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <a href="{{ route('admin.events.index') }}" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if($event->image)
                <div class="mb-4">
                    <img src="{{ asset('assets/images/events/'.$event->image) }}" alt="{{ $event->title }}" class="img-fluid rounded" style="max-height: 300px;">
                </div>
                @endif

                <h3>{{ $event->title }}</h3>
                
                <div class="mb-3">
                    <span class="badge {{ $event->status == 'active' ? 'bg-success' : 'bg-secondary' }}">
                        {{ ucfirst($event->status) }}
                    </span>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <p><strong><i class="fas fa-calendar-alt me-2"></i>Date:</strong> {{ $event->event_date->format('d M Y, h:i A') }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong><i class="fas fa-map-marker-alt me-2"></i>Location:</strong> {{ $event->location }}</p>
                    </div>
                </div>

                <div class="mb-4">
                    <h5>Description</h5>
                    <p>{{ $event->description }}</p>
                </div>

                <div class="d-flex justify-content-end">
                    <form action="{{ route('admin.events.destroy', $event->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this event?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash"></i> Delete Event
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
