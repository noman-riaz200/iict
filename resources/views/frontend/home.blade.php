@extends('layouts.master')

@section('title', 'Home - IICT, RUET')

@section('content')
<!-- Hero Slider -->
<section class="hero-slider">
    <div id="mainSlider" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#mainSlider" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#mainSlider" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#mainSlider" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active" data-bs-interval="5000">
                <img src="https://iict.ruet.ac.bd/assets/images/slider/slide1.jpg" 
                     alt="Slide 1" 
                     loading="eager"
                     fetchpriority="high"
                     width="1920" height="600"
                     onerror="this.onerror=null; this.src='{{ asset('images/01.jpg') }}'">
                <div class="carousel-caption d-none d-md-block">
                    <h2>Welcome to Institute of Information and Communication Technology</h2>
                    <p>Shaping the future of technology</p>
                    <a href="{{ route('about') }}" class="btn btn-primary" style="background-color: #ff6600; border-color: #ff6600; padding: 10px 25px;">Learn More</a>
                </div>
            </div>
            <div class="carousel-item" data-bs-interval="5000">
                <img src="https://iict.ruet.ac.bd/assets/images/slider/slide2.jpg" 
                     alt="Slide 2" 
                     loading="lazy"
                     width="1920" height="600"
                     onerror="this.onerror=null; this.src='{{ asset('images/02.jpg') }}'">
                <div class="carousel-caption d-none d-md-block">
                    <h2>Academic Excellence</h2>
                    <p>Quality education for tomorrow's leaders</p>
                    <a href="{{ route('admission.index') }}" class="btn btn-primary" style="background-color: #ff6600; border-color: #ff6600; padding: 10px 25px;">Apply Now</a>
                </div>
            </div>
            <div class="carousel-item" data-bs-interval="5000">
                <img src="https://iict.ruet.ac.bd/assets/images/slider/slide3.jpg" 
                     alt="Slide 3" 
                     loading="lazy"
                     width="1920" height="600"
                     onerror="this.onerror=null; this.src='{{ asset('images/03.jpg') }}'">
                <div class="carousel-caption d-none d-md-block">
                    <h2>Research & Innovation</h2>
                    <p>Cutting-edge research in ICT</p>
                    <a href="{{ route('faculty.index') }}" class="btn btn-primary" style="background-color: #ff6600; border-color: #ff6600; padding: 10px 25px;">Our Faculty</a>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#mainSlider" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#mainSlider" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</section>

<!-- Notice Board Section -->
<section class="section-padding" style="background-color: #f8f9fa;">
    <div class="container">
        <div class="row">
            <!-- Featured News -->
            <div class="col-lg-8 mb-4 mb-lg-0">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="section-title" style="color: #003366; margin-bottom: 0;">Featured News</h2>
                    <a href="{{ route('news') }}" class="btn btn-sm" style="background-color: #dc3545; color: white;">See All</a>
                </div>
                <div class="card border-0 shadow-sm overflow-hidden" style="border-left: 5px solid #ff6600 !important; transition: all 0.3s ease;">
                    <div class="row g-0">
                        <div class="col-md-5">
                            <img src="https://iict.ruet.ac.bd/assets/images/news/news1.jpg" class="img-fluid w-100 h-100" alt="Featured News" onerror="this.onerror=null; this.src='{{ asset('images/01.jpg') }}'" style="object-fit: cover; min-height: 250px;">
                        </div>
                        <div class="col-md-7">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-3">
                                    <span class="badge px-3 py-2" style="background-color: #8B0000;"><i class="fas fa-calendar-alt me-1"></i> 22nd September 2025</span>
                                </div>
                                <h4 class="card-title mb-3" style="color: #003366; font-weight: 600; font-size: 18px; line-height: 1.4;">RUET Vice-Chancellor Congratulates 'Team Crack Platoon' for Achieving Success on the World Stage</h4>
                                <p class="card-text text-muted mb-3" style="font-size: 14px; line-height: 1.6;">The innovative student team "Team Crack Platoon" from Rajshahi University of Engineering & Technology (RUET) has brought pride to Bangladesh by securing third place in the PR Awards at the prestigious Formula SAE Japan 2025 competition.</p>
                                <a href="#" class="btn btn-sm" style="background-color: #ff6600; color: white; border-color: #ff6600; transition: all 0.3s ease;">Read More <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Notice List -->
            <div class="col-lg-4">
                <h2 class="section-title" style="color: #003366;">Latest Notices</h2>
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <!-- Notice 1 -->
                        <div class="notice-item p-3 border-bottom" style="border-color: #e0e0e0 !important;">
                            <div class="d-flex align-items-start">
                                <img src="{{ asset('images/logo.png') }}" alt="Notice" class="me-3 rounded" loading="lazy" style="width: 80px; height: 60px; object-fit: cover;">
                                <div>
                                    <small class="text-muted d-block mb-1">04th May 2025</small>
                                    <a href="#" class="text-decoration-none" style="color: #333; font-size: 14px;">দেশীয় প্রযুক্তিতে রেলের টার্ন টেবিল উদ্ভাবন, আন্তর্জাতিক পুরস্কার পেলেন রুয়েট অ্যালামনাই তাসরুজ্জামান</a>
                                </div>
                            </div>
                        </div>
                        <!-- Notice 2 -->
                        <div class="notice-item p-3 border-bottom" style="border-color: #e0e0e0 !important;">
                            <div class="d-flex align-items-start">
                                <img src="{{ asset('images/logo.png') }}" alt="Notice" class="me-3 rounded" loading="lazy" style="width: 80px; height: 60px; object-fit: cover;">
                                <div>
                                    <small class="text-muted d-block mb-1">03rd March 2020</small>
                                    <a href="#" class="text-decoration-none" style="color: #333; font-size: 14px;">Students at their Final Year Tour</a>
                                </div>
                            </div>
                        </div>
                        <!-- Notice 3 -->
                        <div class="notice-item p-3">
                            <div class="d-flex align-items-start">
                                <img src="{{ asset('images/logo.png') }}" alt="Notice" class="me-3 rounded" loading="lazy" style="width: 80px; height: 60px; object-fit: cover;">
                                <div>
                                    <small class="text-muted d-block mb-1">04th May 2025</small>
                                    <a href="#" class="text-decoration-none" style="color: #333; font-size: 14px;">MoU between NSDA & RUET</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <a href="{{ route('notices.index') }}" class="btn btn-outline-primary mt-3 w-100" style="color: #003366; border-color: #003366;">View All Notices</a>
            </div>
        </div>
    </div>
</section>

<!-- RUET AT A GLANCE Section -->
<section class="section-padding">
    <div class="container">
        <h2 class="section-title text-center" style="color: #003366;">RUET AT A GLANCE</h2>
        
        <div class="row mt-4">
            <!-- Overview -->
            <div class="col-lg-6 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-header" style="background-color: #003366; color: white; padding: 15px;">
                        <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i> Overview</h5>
                    </div>
                    <div class="card-body">
                        <p style="color: #555; line-height: 1.8; text-align: justify;">
                            Rajshahi University of Engineering & Technology (RUET) is the prestigious public Engineering University & center of excellence offers high quality education and research in the field of engineering and technology. RUET is well balanced urban and natural environment and convenience. Rapid globalization, industrialization, presence of problems, depletion of natural resources, environmental damage, world financial insecurity, poverty, etc are the global challenge for human being as a whole. Handling such global issues require wide range of quality people share their knowledge to cooperate and take action. RUET is the center of excellence to cultivate such talented individuals who take the lead of such issues sharing their technical knowledge and experience is the most important duty of this university. RUET not only serve for the expectation of public but also contribute to human society as a whole. The university comprises engineering and sciences departments' offers under‑graduate and post‑graduate degrees. Every year most brilliant students are enrolled for the undergraduate program through transparent and standard admission test. About 3000 students are pursuing their higher study in this green campus including under‑graduate and post‑graduate with over 200 prominent faculty members of diverse field of expertise. The university also receive a significant numbers of international students are continuing their higher study in this campus. The faculty members and students (UG & PG) of this university engaged with qualitative research work in a multiple research fields and well equipped modern laboratory environment. The faculty members invest their most of the time in research activities jointly with foreign faculties beyond their regular academic duties. Every year the university received exiting number of research paper published by the students and faculty members in the world class high impact factor peer reviewed international journal. The graduates from this university is well enough to cope any challenge in the field of engineering, technology, research, leadership, management, etc on demand of national and global needs. Many of the students and faculty members receive full funded international scholarship for their higher study and appoint in world top rank universities as a quality faculty members and researchers upon completion the degree. RUET is committed to continue the progress and contributes on national and global development.
                        </p>
                        <a href="{{ route('about') }}" class="btn btn-sm" style="background-color: #ff6600; color: white; border-color: #ff6600;">Read More <i class="fas fa-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>
            
            <!-- History -->
            <div class="col-lg-6 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-header" style="background-color: #003366; color: white; padding: 15px;">
                        <h5 class="mb-0"><i class="fas fa-history me-2"></i> History</h5>
                    </div>
                    <div class="card-body">
                        <p style="color: #555; line-height: 1.8; text-align: justify;">
                            Rajshahi University of Engineering & Technology (RUET) is the 2nd oldest prestigious public Engineering University of Bangladesh offers quality education and research in the field of engineering and technology. The university established in 1964 as Rajshahi Engineering College with three Engineering departments namely Mechanical Engineering, Electrical & Electronic Engineering and Civil Engineering. The institute started with Bachelor degree program and limited number of students (122) enrolled in three departments each year. Later it was converted to Bangladesh Institute of Technology (BIT), Rajshahi in 1986 to enhance the technical education. The institute is upgraded as Rajshahi University of Engineering & Technology (RUET) in September, 2003 to enhance the technical education and research. The university is financed by the Government through the university Grants Commission of Bangladesh. The university is an autonomous statutory organization of the Government of Bangladesh functioning within the "Rajshahi University of Engineering &Technology Act 2003. Currently, the university comprises 14 departments including engineering and sciences offers under‑graduate and post‑graduate degrees. Every year 725 most brilliant students are enrolled for the undergraduate program (session 2014‑2015) through transparent and standard admission test. About 3000 students are pursuing their higher study in this green campus including under‑graduate and post‑graduate with over 200 prominent faculty members of diverse field of expertise. In graduate level, M.Sc. Engg., M. Engg., M.Phil and PhD programs and research are continuing in a qualitative manner under the faculties. The university also receive a significant numbers of international students are continuing their higher study in this campus. The medium of instruction and necessary assessment of this university is English.
                        </p>
                        <a href="{{ route('about') }}" class="btn btn-sm" style="background-color: #ff6600; color: white; border-color: #ff6600;">Read More <i class="fas fa-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Campus Details -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header" style="background-color: #003366; color: white; padding: 15px;">
                        <h5 class="mb-0"><i class="fas fa-building me-2"></i> Campus Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <h6 style="color: #003366; font-weight: 600;"><i class="fas fa-map-marker-alt me-2" style="color: #ff6600;"></i> Location</h6>
                                <p class="text-muted mb-0">RUET is located in the northern part of Bangladesh, about 3 km north from the city center on the Dhaka-Rajshahi highway. The campus is situated in a serene and pollution-free environment.</p>
                            </div>
                            <div class="col-md-4 mb-3">
                                <h6 style="color: #003366; font-weight: 600;"><i class="fas fa-bed me-2" style="color: #ff6600;"></i> Accommodation</h6>
                                <p class="text-muted mb-0">RUET has separate hostels for male and female students. The campus provides comfortable living arrangements with all necessary facilities.</p>
                            </div>
                            <div class="col-md-4 mb-3">
                                <h6 style="color: #003366; font-weight: 600;"><i class="fas fa-utensils me-2" style="color: #ff6600;"></i> Food</h6>
                                <p class="text-muted mb-0">Multiple dining facilities are available on campus offering quality food at affordable prices. Both vegetarian and non-vegetarian options are available.</p>
                            </div>
                            <div class="col-md-4 mb-3">
                                <h6 style="color: #003366; font-weight: 600;"><i class="fas fa-shopping-cart me-2" style="color: #ff6600;"></i> Market</h6>
                                <p class="text-muted mb-0">A campus market provides daily necessities to students and staff. The university also has a central store for books and stationery.</p>
                            </div>
                            <div class="col-md-4 mb-3">
                                <h6 style="color: #003366; font-weight: 600;"><i class="fas fa-hospital me-2" style="color: #ff6600;"></i> Hospital</h6>
                                <p class="text-muted mb-0">A well-equipped medical center operates 24/7 on campus providing primary healthcare services to all students and staff.</p>
                            </div>
                            <div class="col-md-4 mb-3">
                                <h6 style="color: #003366; font-weight: 600;"><i class="fas fa-cloud me-2" style="color: #ff6600;"></i> Weather</h6>
                                <p class="text-muted mb-0">Rajshahi has a subtropical climate with hot summers and mild winters. The campus is known for its green and lush environment.</p>
                            </div>
                        </div>
                        <a href="{{ route('about') }}" class="btn btn-sm" style="background-color: #ff6600; color: white; border-color: #ff6600;">Read More <i class="fas fa-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Mission and Vision -->
        <div class="row mt-4">
            <div class="col-lg-6 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-header" style="background-color: #003366; color: white; padding: 15px;">
                        <h5 class="mb-0"><i class="fas fa-bullseye me-2"></i> Vision</h5>
                    </div>
                    <div class="card-body">
                        <p style="color: #555; line-height: 1.8;">
                            To produce highly‑skilled human resources through engineering and technology focused education and research in order to contribute to the socio‑economic development of the country.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-header" style="background-color: #003366; color: white; padding: 15px;">
                        <h5 class="mb-0"><i class="fas fa-list-alt me-2"></i> Mission</h5>
                    </div>
                    <div class="card-body">
                        <ul style="color: #555; line-height: 1.8; padding-left: 20px;">
                            <li class="mb-2">To provide excellent teaching-learning environment for producing world-class engineers and technologists.</li>
                            <li class="mb-2">To conduct need-based research for solving national and global problems.</li>
                            <li class="mb-2">To develop collaboration with industries and other academic institutions at home and abroad.</li>
                            <li class="mb-2">To produce competent graduates with moral and ethical values to serve the nation and humanity.</li>
                            <li>To contribute to the socio-economic development of the country through technology transfer and outreach activities.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Research Areas Section -->
<section class="section-padding" style="background-color: #f8f9fa;">
    <div class="container">
        <h2 class="section-title text-center" style="color: #003366;">Research</h2>
        
        <div class="row mt-4">
            <!-- Research Area 1 -->
            <div class="col-lg-6 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-header" style="background-color: #003366; color: white; padding: 15px;">
                        <h5 class="mb-0"><i class="fas fa-shield-alt me-2"></i> Cyber Security</h5>
                    </div>
                    <div class="card-body">
                        <p style="color: #555; line-height: 1.8;">
                            Deep Learning, Hyperspectral Imaging, Hardware Acceleration, Privacy‑Preserving Data Mining
                        </p>
                        <div class="mt-3">
                            <strong style="color: #003366;">Associate Teachers:</strong>
                            <p class="mb-1 mt-2">Prof. Dr. Md. Shahid Uz Zaman</p>
                            <p class="mb-0">Afsana Afrin</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Research Area 2 -->
            <div class="col-lg-6 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-header" style="background-color: #003366; color: white; padding: 15px;">
                        <h5 class="mb-0"><i class="fas fa-wifi me-2"></i> Next Generation Wireless Communication</h5>
                    </div>
                    <div class="card-body">
                        <p style="color: #555; line-height: 1.8;">
                            Information theory, Physical layer security, Free space and underwater communication, Terahertz Communication, RIS and UAV communications, Machine learning in wireless communication
                        </p>
                        <div class="mt-3">
                            <strong style="color: #003366;">Associate Teachers:</strong>
                            <p class="mb-1 mt-2">Prof. Dr. Md. Zahurul Islam Sarkar</p>
                            <p class="mb-0">Md. Ibrahim</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Research Area 3 -->
            <div class="col-lg-6 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-header" style="background-color: #003366; color: white; padding: 15px;">
                        <h5 class="mb-0"><i class="fas fa-eye me-2"></i> Computer and Machine Vision</h5>
                    </div>
                    <div class="card-body">
                        <p style="color: #555; line-height: 1.8;">
                            Computer Vision, Machine Vision, Deep Learning, Underwater Communication
                        </p>
                        <div class="mt-3">
                            <strong style="color: #003366;">Associate Teachers:</strong>
                            <p class="mb-1 mt-2">Prof. Dr. Shah Ariful Haque Chowdhuri</p>
                            <p class="mb-0">Md. Ibrahim</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Research Area 4 -->
            <div class="col-lg-6 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-header" style="background-color: #003366; color: white; padding: 15px;">
                        <h5 class="mb-0"><i class="fas fa-solar-panel me-2"></i> Photovoltaics & Nanotechnology</h5>
                    </div>
                    <div class="card-body">
                        <p style="color: #555; line-height: 1.8;">
                            Photovoltaic System, VLSI System, Nanotechnology Control, Solar System Simulator and Synthesis, Photonics and Optical Fiber System
                        </p>
                        <div class="mt-3">
                            <strong style="color: #003366;">Associate Teachers:</strong>
                            <p class="mb-1 mt-2">Dr. Sumaiya Kabir</p>
                            <p class="mb-0">Md. Shoaib Akther</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-3">
            <a href="#" class="btn btn-primary" style="background-color: #003366; border-color: #003366; padding: 10px 25px;">View All Research Areas</a>
        </div>
    </div>
</section>

<!-- Faculty Section -->
<section class="section-padding">
    <div class="container">
        <h2 class="section-title text-center" style="color: #003366;">Our Faculty</h2>
        <div class="row">
            @forelse($faculty as $member)
            <div class="col-md-3 mb-4">
                <div class="card faculty-card h-100" style="border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    <img src="{{ $member->image ? asset('storage/'.$member->image) : asset('images/logo.png') }}" 
                         class="card-img-top" 
                         alt="{{ $member->name }}" 
                         loading="lazy"
                         width="300" height="200"
                         style="height: 200px; object-fit: cover;">
                    <div class="card-body text-center">
                        <h5 class="card-title" style="font-weight: 600; color: #003366;">{{ $member->name }}</h5>
                        <p class="card-text text-muted mb-1">{{ $member->designation }}</p>
                        <small class="text-muted">{{ $member->email }}</small>
                    </div>
                    <div class="card-footer text-center" style="background-color: #f8f9fa; border-top: 1px solid #e0e0e0;">
                        <a href="{{ route('faculty.show', $member->slug) }}" class="btn btn-sm btn-outline-primary" style="color: #003366; border-color: #003366;">View Profile</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center">
                <p>No faculty members found.</p>
            </div>
            @endforelse
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('faculty.index') }}" class="btn btn-primary" style="background-color: #003366; border-color: #003366; padding: 10px 25px;">View All Faculty</a>
        </div>
    </div>
</section>

<!-- Gallery Section -->
<section class="section-padding" style="background-color: #f8f9fa;">
    <div class="container">
        <h2 class="section-title text-center" style="color: #003366;">Photo Gallery</h2>
        <div class="row">
            @forelse($gallery as $image)
            <div class="col-md-3 mb-3">
                <div class="gallery-item" style="overflow: hidden; border-radius: 5px;">
                    <a href="{{ asset('storage/'.$image->image) }}" data-lightbox="gallery">
                        <img src="{{ asset('storage/'.$image->image) }}" 
                             alt="{{ $image->title }}" 
                             class="img-fluid rounded" 
                             loading="lazy"
                             width="300" height="200"
                             style="height: 200px; width: 100%; object-fit: cover; transition: all 0.5s ease;">
                    </a>
                </div>
            </div>
            @empty
            <div class="col-12 text-center">
                <p>No gallery images available.</p>
            </div>
            @endforelse
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('gallery') }}" class="btn btn-primary" style="background-color: #003366; border-color: #003366; padding: 10px 25px;">View All Photos</a>
        </div>
    </div>
</section>

<!-- CSS Code Display Section -->
<section class="section-padding" style="background-color: #f8f9fa;">
    <div class="container">
        <h2 class="section-title text-center">CSS Styles</h2>
        <div class="row">
            <div class="col-12">
                <pre style="background-color: #1e1e1e; color: #d4d4d4; padding: 20px; border-radius: 8px; overflow-x: auto; font-size: 13px; line-height: 1.5;"><code>.primary-color { color: var(--primary-color); } .secondary-color { color: var(--secondary-color); } .bg-primary { background-color: var(--primary-color) !important; } .text-primary { color: var(--primary-color) !important; } .btn-primary { background-color: var(--primary-color); border-color: var(--primary-color); } .btn-primary:hover { background-color: #002244; border-color: #002244; } .section-padding { padding: 60px 0; } .section-title { position: relative; margin-bottom: 40px; font-weight: 600; color: var(--primary-color); } .section-title::after { content: ''; position: absolute; bottom: -10px; left: 0; width: 60px; height: 3px; background-color: var(--accent-color); } .section-title.text-center::after { left: 50%; transform: translateX(-50%); } .card { transition: all 0.3s ease; border: 1px solid #e0e0e0; box-shadow: 0 2px 10px rgba(0,0,0,0.1); } .card:hover { transform: translateY(-5px); box-shadow: 0 5px 20px rgba(0,0,0,0.15); } /* Navbar Styles */ .navbar { background: linear-gradient(90deg, var(--primary-color) 0%, var(--secondary-color) 100%); padding: 12px 0; box-shadow: 0 2px 10px rgba(0,0,0,0.1); } .navbar-dark .navbar-nav .nav-link { color: white; font-weight: 500; padding: 10px 20px; transition: all 0.3s ease; font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px; } .navbar-dark .navbar-nav .nav-link:hover { background-color: rgba(255,255,255,0.15); border-radius: 3px; } .navbar-dark .navbar-toggler { border-color: rgba(255,255,255,0.5); } /* Dropdown Styles */ .dropdown-menu { border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.15); border-radius: 0; padding: 0; } .dropdown-item { padding: 10px 20px; border-bottom: 1px solid #f0f0f0; font-size: 14px; } .dropdown-item:hover { background-color: var(--primary-color); color: white; } /* Footer Styles */ .footer { background-color: #1a1a1a; color: white; padding: 50px 0 20px; } .footer h5 { color: var(--secondary-color); margin-bottom: 20px; font-weight: 600; text-transform: uppercase; font-size: 16px; } .footer-links li { margin-bottom: 10px; } .footer-links a { color: #cccccc; text-decoration: none; transition: all 0.3s ease; font-size: 14px; } .footer-links a:hover { color: var(--accent-color); padding-left: 5px; } /* Slider Styles */ .hero-slider { height: 500px; overflow: hidden; } .hero-slider .carousel-item { height: 500px; } .hero-slider .carousel-item img { object-fit: cover; width: 100%; height: 100%; } .hero-slider .carousel-caption { background: rgba(0, 51, 102, 0.85); padding: 30px 40px; border-radius: 5px; bottom: 25%; max-width: 700px; margin: 0 auto; left: 0; right: 0; } .hero-slider .carousel-caption h2 { font-size: 28px; font-weight: 600; margin-bottom: 15px; } .hero-slider .carousel-caption p { font-size: 16px; margin-bottom: 20px; } .carousel-indicators button { width: 12px !important; height: 12px !important; border-radius: 50% !important; margin: 0 5px !important; } .carousel-indicators button.active { background-color: var(--accent-color); } /* Card Hover Effects */ .notice-card, .event-card, .faculty-card { transition: all 0.3s ease; border-radius: 5px; } .notice-card:hover, .event-card:hover, .faculty-card:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(0,0,0,0.1); border-color: var(--primary-color); } /* Notice Card Specific */ .notice-card { border-left: 4px solid var(--primary-color); } .notice-card:hover { border-left-color: var(--accent-color); } /* Faculty Card */ .faculty-card .card-img-top { height: 220px; object-fit: cover; } /* Stats Section */ .stats-section { background: linear-gradient(90deg, var(--primary-color) 0%, var(--secondary-color) 100%); } .stats-section i { color: var(--accent-color); } /* Gallery */ .gallery-item { overflow: hidden; border-radius: 5px; } .gallery-item img { transition: all 0.5s ease; } .gallery-item:hover img { transform: scale(1.1); } /* Links */ a { color: var(--primary-color); text-decoration: none; transition: all 0.3s ease; } a:hover { color: var(--accent-color); } /* Page Header */ .page-header { background: linear-gradient(90deg, var(--primary-color) 0%, var(--secondary-color) 100%); padding: 40px 0; color: white; } .page-header h1 { font-weight: 600; } /* Responsive */ @media (max-width: 768px) { .hero-slider, .hero-slider .carousel-item { height: 300px; } .hero-slider .carousel-caption { padding: 20px; bottom: 10%; } .hero-slider .carousel-caption h2 { font-size: 20px; } .section-padding { padding: 40px 0; } .navbar-dark .navbar-nav .nav-link { padding: 10px 15px; } } /* Custom Button */ .btn-outline-primary { color: var(--primary-color); border-color: var(--primary-color); } .btn-outline-primary:hover { background-color: var(--primary-color); border-color: var(--primary-color); color: white; }</code></pre>
            </div>
        </div>
    </div>
</section>
@endsection
