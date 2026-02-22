@extends('layouts.master')

@section('title', 'Staff - IICT RUET')

@section('content')
<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1>Staff</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Staff</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Staff Content -->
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
                    <h2 class="mb-4">Our Staff</h2>
                    <p>IICT has a dedicated team of administrative and support staff who work tirelessly to ensure smooth operations of the institute.</p>
                </div>
            </div>
            
            <!-- Administrative Staff -->
            <div class="row mt-4">
                <div class="col-lg-12">
                    <h3 class="mb-4">Administrative Staff</h3>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <h5>Md. Abdul Hannan</h5>
                            <p class="text-muted">Deputy Registrar</p>
                            <p class="small text-muted"><i class="fas fa-envelope me-1"></i> hannan@ruet.ac.bd</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <h5>Md. Fazle Rabby</h5>
                            <p class="text-muted">Assistant Registrar</p>
                            <p class="small text-muted"><i class="fas fa-envelope me-1"></i> rabby@ruet.ac.bd</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <h5>Mst. Rina Begum</h5>
                            <p class="text-muted">Personal Officer</p>
                            <p class="small text-muted"><i class="fas fa-envelope me-1"></i> rina@ruet.ac.bd</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Technical Staff -->
            <div class="row mt-4">
                <div class="col-lg-12">
                    <h3 class="mb-4">Technical Staff</h3>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <h5>Md. Shohidul Islam</h5>
                            <p class="text-muted">System Analyst</p>
                            <p class="small text-muted"><i class="fas fa-envelope me-1"></i> shohid@ruet.ac.bd</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <h5>Md. Robiul Islam</h5>
                            <p class="text-muted">Network Administrator</p>
                            <p class="small text-muted"><i class="fas fa-envelope me-1"></i> robiul@ruet.ac.bd</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <h5>Ahmed Hasan</h5>
                            <p class="text-muted">Lab Engineer</p>
                            <p class="small text-muted"><i class="fas fa-envelope me-1"></i> hasan@ruet.ac.bd</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <h5>Fatema Akter</h5>
                            <p class="text-muted">Lab Engineer</p>
                            <p class="small text-muted"><i class="fas fa-envelope me-1"></i> fatema@ruet.ac.bd</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Support Staff -->
            <div class="row mt-4">
                <div class="col-lg-12">
                    <h3 class="mb-4">Support Staff</h3>
                </div>
                <div class="col-lg-3 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <h5>Md. Rafiqul Islam</h5>
                            <p class="text-muted">Accountant</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <h5>Mst. Laila Begum</h5>
                            <p class="text-muted">Cashier</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <h5>Md. Ali Hossain</h5>
                            <p class="text-muted">Office Assistant</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <h5>Mst. Amina Begum</h5>
                            <p class="text-muted">Data Entry Operator</p>
                        </div>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
</section>
@endsection
