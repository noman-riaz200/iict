@extends('layouts.master')

@section('title', $member->name . ' - IICT, RUET')

@section('content')
<!-- Page Header -->
<section class="page-header bg-primary text-white py-5">
    <div class="container">
        <h1 class="display-4 fw-bold">Faculty Profile</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('faculty.index') }}" class="text-white">Faculty</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">{{ $member->name }}</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Faculty Detail -->
<section class="section-padding">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="{{ $member->image ? asset('storage/'.$member->image) : 'https://via.placeholder.com/400x400?text='.str_replace(' ', '+', $member->name) }}" class="card-img-top" alt="{{ $member->name }}">
                    <div class="card-body text-center">
                        <h4 class="card-title">{{ $member->name }}</h4>
                        <p class="card-text text-primary">{{ $member->designation }}</p>
                        <p class="card-text text-muted">{{ $member->department }}</p>
                        <hr>
                        <p class="card-text"><i class="fas fa-envelope me-2"></i>{{ $member->email }}</p>
                        @if($member->phone)
                        <p class="card-text"><i class="fas fa-phone me-2"></i>{{ $member->phone }}</p>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <h3>Biography</h3>
                <p>{{ $member->biography ?? 'Biography not available.' }}</p>
                
                @if($member->research_interests)
                <h4 class="mt-4">Research Interests</h4>
                <p>{{ $member->research_interests }}</p>
                @endif
                
                <h4 class="mt-4">Contact Information</h4>
                <ul class="list-unstyled">
                    <li><strong>Email:</strong> {{ $member->email }}</li>
                    @if($member->phone)
                    <li><strong>Phone:</strong> {{ $member->phone }}</li>
                    @endif
                    <li><strong>Room:</strong> IICT Building, RUET</li>
                </ul>
            </div>
        </div>
    </div>
</section>
@endsection
