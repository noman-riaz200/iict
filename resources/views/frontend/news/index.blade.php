@extends('layouts.master')

@section('title', 'News - IICT, RUET')

@section('content')
<!-- Page Header -->
<section class="page-header" style="background: linear-gradient(90deg, #003366 0%, #006699 100%); color: white; padding: 50px 0;">
    <div class="container">
        <h1 style="font-weight: 600; font-size: 32px;">News</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb" style="background: transparent; padding: 0; margin: 0;">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white" style="text-decoration: none;">Home</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page" style="color: white;">News</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Featured News Section -->
@if($featuredNews->count() > 0)
<section class="section-padding" style="background-color: #f8f9fa;">
    <div class="container">
        <h2 class="mb-4" style="color: #003366; font-weight: 600;">Featured News</h2>
        <div class="row">
            @foreach($featuredNews as $featured)
            <div class="col-lg-4 mb-4">
                <div class="card h-100 border-0 shadow-sm" style="transition: all 0.3s ease;">
                    @if($featured->image)
                    <img src="{{ asset('assets/images/news/'.$featured->image) }}" class="card-img-top" alt="{{ $featured->title }}" style="height: 200px; object-fit: cover;">
                    @else
                    <img src="{{ asset('images/01.jpg') }}" class="card-img-top" alt="{{ $featured->title }}" style="height: 200px; object-fit: cover;">
                    @endif
                    <div class="card-body">
                        <span class="badge mb-2" style="background-color: #dc3545;">Featured</span>
                        <h5 class="card-title" style="font-weight: 600;"><a href="{{ route('news.show', $featured->slug) }}" class="text-decoration-none" style="color: #333;">{{ $featured->title }}</a></h5>
                        <p class="card-text text-muted">{{ Str::limit(strip_tags($featured->content), 100) }}</p>
                        <small class="text-muted"><i class="far fa-calendar-alt"></i> {{ $featured->created_at->format('d M Y') }}</small>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- All News Section -->
<section class="section-padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <h2 class="mb-4" style="color: #003366; font-weight: 600;">All News</h2>
                @forelse($news as $item)
                <div class="card mb-4 border-0 shadow-sm" style="transition: all 0.3s ease;">
                    <div class="row g-0">
                        <div class="col-md-4">
                            @if($item->image)
                            <img src="{{ asset('assets/images/news/'.$item->image) }}" class="img-fluid rounded-start h-100" alt="{{ $item->title }}" style="object-fit: cover; min-height: 180px;">
                            @else
                            <img src="{{ asset('images/01.jpg') }}" class="img-fluid rounded-start h-100" alt="{{ $item->title }}" style="object-fit: cover; min-height: 180px;">
                            @endif
                        </div>
                        <div class="col-md-8">
                            <div class="card-body">
                                @if($item->is_featured)
                                <span class="badge mb-2" style="background-color: #dc3545;">Featured</span>
                                @endif
                                <h5 class="card-title" style="font-weight: 600;"><a href="{{ route('news.show', $item->slug) }}" class="text-decoration-none" style="color: #333;">{{ $item->title }}</a></h5>
                                <p class="card-text text-muted">{{ Str::limit(strip_tags($item->content), 150) }}</p>
                                <p class="card-text"><small class="text-muted"><i class="far fa-calendar-alt"></i> {{ $item->created_at->format('d M Y') }}</small></p>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="alert alert-info">No news available at the moment.</div>
                @endforelse
                
                <div class="mt-4">
                    {{ $news->links() }}
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card" style="border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    <div class="card-header" style="background-color: #003366; color: white; padding: 12px 15px;">
                        <h5 class="mb-0" style="font-size: 16px; font-weight: 600;">Recent News</h5>
                    </div>
                    <div class="card-body" style="padding: 15px;">
                        @forelse($news->take(5) as $item)
                        <div class="mb-3 pb-3" style="border-bottom: 1px solid #e0e0e0;">
                            <h6 style="font-weight: 600; margin-bottom: 5px;"><a href="{{ route('news.show', $item->slug) }}" class="text-decoration-none" style="color: #003366;">{{ $item->title }}</a></h6>
                            <small class="text-muted">{{ $item->created_at->format('d M Y') }}</small>
                        </div>
                        @empty
                        <p class="text-muted">No news</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
