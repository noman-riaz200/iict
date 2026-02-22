<header>
    <!-- Top Bar -->
    <div class="top-bar" style="background-color: #002244; color: white; padding: 8px 0;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-7">
                    <span style="font-size: 13px;"><i class="fas fa-envelope me-2"></i> info@iict.ruet.ac.bd</span>
                    <span class="ms-3" style="font-size: 13px;"><i class="fas fa-phone me-2"></i> +880 721 750761</span>
                    <span class="ms-3" style="font-size: 13px;"><i class="fas fa-map-marker me-2"></i> Rajshahi-6204, Bangladesh</span>
                </div>
                <div class="col-md-5 text-end">
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-sm me-3" style="background-color: #dc3545; color: white; border: none; padding: 5px 15px; font-size: 12px;"><i class="fas fa-user-shield me-1"></i> Admin</a>
                    <a href="#" class="text-white me-3" style="text-decoration: none;"><i class="fab fa-facebook"></i></a>
                    <a href="#" class="text-white me-3" style="text-decoration: none;"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-white me-3" style="text-decoration: none;"><i class="fab fa-linkedin"></i></a>
                    <a href="#" class="text-white" style="text-decoration: none;"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Logo & Title Bar -->
    <div class="logo-bar bg-white" style="padding: 15px 0; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-2 text-center">
                    <img src="https://iict.ruet.ac.bd/assets/images/logo.png" alt="IICT Logo" class="img-fluid" style="max-height: 80px;" onerror="this.src='https://via.placeholder.com/100x100?text=IICT'">
                </div>
                <div class="col-md-8">
                    <h4 class="mb-0 fw-bold" style="color: #003366; font-size: 22px;">Institute of Information and Communication Technology</h4>
                    <p class="mb-0 text-muted" style="font-size: 14px;">Rajshahi University of Engineering & Technology</p>
                </div>
                <div class="col-md-2 text-end">
                    <a href="{{ route('admission.index') }}" class="btn btn-primary" style="background-color: #003366; border-color: #003366; padding: 8px 20px; font-size: 14px;">Apply Now</a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark" style="background: linear-gradient(90deg, #003366 0%, #006699 100%);">
        <div class="container">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}" style="font-weight: 500;">Home</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="aboutDropdown" role="button" data-bs-toggle="dropdown" style="font-weight: 500;">
                            About
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('about') }}">About IICT</a></li>
                            <li><a class="dropdown-item" href="{{ route('about.mission-vision') }}">Mission & Vision</a></li>
                            <li><a class="dropdown-item" href="{{ route('about.history') }}">History</a></li>
                            <li><a class="dropdown-item" href="{{ route('about.infrastructure') }}">Infrastructure</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="academicsDropdown" role="button" data-bs-toggle="dropdown" style="font-weight: 500;">
                            Academics
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('undergraduate') }}">Undergraduate</a></li>
                            <li><a class="dropdown-item" href="{{ route('graduate') }}">Graduate</a></li>
                            <li><a class="dropdown-item" href="{{ route('phd') }}">PhD Program</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admission.index') }}" style="font-weight: 500;">Admission</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('research') }}" style="font-weight: 500;">Research</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="adminDropdown" role="button" data-bs-toggle="dropdown" style="font-weight: 500;">
                            Administration
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('director') }}">Director</a></li>
                            <li><a class="dropdown-item" href="{{ route('faculty-members') }}">Faculty Members</a></li>
                            <li><a class="dropdown-item" href="{{ route('staff') }}">Staff</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="facilitiesDropdown" role="button" data-bs-toggle="dropdown" style="font-weight: 500;">
                            Facilities
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('library') }}">Library</a></li>
                            <li><a class="dropdown-item" href="{{ route('computer-lab') }}">Computer Lab</a></li>
                            <li><a class="dropdown-item" href="{{ route('hostel') }}">Hostel</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('career') }}" style="font-weight: 500;">Career</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('contact') }}" style="font-weight: 500;">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>
