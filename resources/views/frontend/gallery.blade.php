@extends('layouts.master')

@section('title', 'Gallery - IICT, RUET')

@section('content')
<!-- Page Header -->
<section class="page-header" style="background: linear-gradient(90deg, #003366 0%, #006699 100%); color: white; padding: 50px 0;">
    <div class="container">
        <h1 style="font-weight: 600; font-size: 32px;">Photo Gallery</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb" style="background: transparent; padding: 0; margin: 0;">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white" style="text-decoration: none;">Home</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page" style="color: white;">Gallery</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Gallery Section -->
<section class="section-padding">
    <div class="container">
        @if($categories->count() > 0)
        <div class="mb-4 text-center">
            <button class="btn filter-btn active" style="background-color: #003366; color: white; border-color: #003366; margin: 5px;" data-filter="all">All</button>
            @foreach($categories as $category)
            <button class="btn filter-btn" style="color: #003366; border-color: #003366; margin: 5px;" data-filter="{{ $category }}">{{ $category }}</button>
            @endforeach
        </div>
        @endif
        
        <div class="row">
            @forelse($gallery as $image)
            <div class="col-md-3 mb-4 gallery-item" data-category="{{ $image->category }}">
                <div class="card" style="border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1); overflow: hidden;">
                    <a href="{{ asset('storage/'.$image->image) }}" data-lightbox="gallery">
                        <img src="{{ asset('storage/'.$image->image) }}" alt="{{ $image->title }}" class="card-img-top" style="height: 200px; object-fit: cover; transition: all 0.5s ease;">
                    </a>
                    <div class="card-body" style="padding: 12px;">
                        <h6 class="card-title mb-0" style="font-weight: 600; color: #003366;">{{ $image->title }}</h6>
                        @if($image->category)
                        <small class="text-muted">{{ $image->category }}</small>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center">
                <div class="alert alert-info">No gallery images available.</div>
            </div>
            @endforelse
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('.filter-btn').click(function() {
            $('.filter-btn').removeClass('active');
            $('.filter-btn').css('background-color', '');
            $('.filter-btn').css('color', '#003366');
            $(this).addClass('active');
            $(this).css('background-color', '#003366');
            $(this).css('color', 'white');
            
            var filter = $(this).data('filter');
            
            if (filter === 'all') {
                $('.gallery-item').show();
            } else {
                $('.gallery-item').hide();
                $('.gallery-item[data-category="' + filter + '"]').show();
            }
        });
    });
</script>
@endsection
