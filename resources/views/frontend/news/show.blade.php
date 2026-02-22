@extends('layouts.master')

@section('title', $news->title . ' - IICT, RUET')

@section('content')
<!-- Page Header -->
<section class="page-header" style="background: linear-gradient(90deg, #003366 0%, #006699 100%); color: white; padding: 50px 0;">
    <div class="container">
        <h1 style="font-weight: 600; font-size: 32px;">{{ $news->title }}</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb" style="background: transparent; padding: 0; margin: 0;">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white" style="text-decoration: none;">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('news') }}" class="text-white" style="text-decoration: none;">News</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page" style="color: white;">{{ Str::limit($news->title, 30) }}</li>
            </ol>
        </nav>
    </div>
</section>

<!-- News Detail Section -->
<section class="section-padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <article>
                    @if($news->image)
                    <img src="{{ asset('assets/images/news/'.$news->image) }}" class="img-fluid w-100 mb-4" alt="{{ $news->title }}" style="border-radius: 8px;">
                    @else
                    <img src="{{ asset('images/01.jpg') }}" class="img-fluid w-100 mb-4" alt="{{ $news->title }}" style="border-radius: 8px;">
                    @endif
                    
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge me-2" style="background-color: #003366;">
                            <i class="far fa-calendar-alt"></i> {{ $news->created_at->format('d M Y') }}
                        </span>
                        @if($news->is_featured)
                        <span class="badge" style="background-color: #dc3545;">
                            <i class="fas fa-star"></i> Featured
                        </span>
                        @endif
                    </div>
                    
                    <div class="news-content" style="line-height: 1.8;">
                        {!! $news->content !!}
                    </div>
                    
                    <div class="mt-4 pt-3" style="border-top: 1px solid #e0e0e0;">
                        <a href="{{ route('news') }}" class="btn" style="background-color: #003366; color: white;">
                            <i class="fas fa-arrow-left"></i> Back to News
                        </a>
                    </div>
                </article>
            </div>
            
            <div class="col-lg-4">
                <div class="card mb-4" style="border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    <div class="card-header" style="background-color: #003366; color: white; padding: 12px 15px;">
                        <h5 class="mb-0" style="font-size: 16px; font-weight: 600;">Related News</h5>
                    </div>
                    <div class="card-body" style="padding: 15px;">
                        @forelse($relatedNews as $related)
                        <div class="mb-3 pb-3" style="border-bottom: 1px solid #e0e0e0;">
                            <h6 style="font-weight: 600; margin-bottom: 5px;"><a href="{{ route('news.show', $related->slug) }}" class="text-decoration-none" style="color: #003366;">{{ $related->title }}</a></h6>
                            <small class="text-muted">{{ $related->created_at->format('d M Y') }}</small>
                        </div>
                        @empty
                        <p class="text-muted">No related news</p>
                        @endforelse
                    </div>
                </div>
                
                <div class="card" style="border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    <div class="card-header" style="background-color: #003366; color: white; padding: 12px 15px;">
                        <h5 class="mb-0" style="font-size: 16px; font-weight: 600;">Quick Links</h5>
                    </div>
                    <div class="card-body" style="padding: 15px;">
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2"><a href="{{ route('notices.index') }}" class="text-decoration-none" style="color: #333;"><i class="fas fa-angle-right me-2" style="color: #003366;"></i>Notices</a></li>
                            <li class="mb-2"><a href="{{ route('events.index') }}" class="text-decoration-none" style="color: #333;"><i class="fas fa-angle-right me-2" style="color: #003366;"></i>Events</a></li>
                            <li class="mb-2"><a href="{{ route('faculty.index') }}" class="text-decoration-none" style="color: #333;"><i class="fas fa-angle-right me-2" style="color: #003366;"></i>Faculty</a></li>
                            <li class="mb-2"><a href="{{ route('admission.index') }}" class="text-decoration-none" style="color: #333;"><i class="fas fa-angle-right me-2" style="color: #003366;"></i>Admission</a></li>
                            <li><a href="{{ route('contact') }}" class="text-decoration-none" style="color: #333;"><i class="fas fa-angle-right me-2" style="color: #003366;"></i>Contact</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
