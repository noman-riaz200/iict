<footer class="footer" style="background-color: #1a1a1a;">
    <div class="container">
        <div class="row">
            <!-- About Section -->
            <div class="col-lg-4 mb-4">
                <h5 style="color: #006699; margin-bottom: 20px; font-weight: 600; text-transform: uppercase; font-size: 16px;">About IICT</h5>
                <p style="color: #cccccc; font-size: 14px; line-height: 1.8;">Institute of Information and Communication Technology (IICT) at RUET is committed to producing world-class engineers and researchers in the field of Information and Communication Technology.</p>
                <div class="social-links">
                    <a href="#" class="me-3" style="color: #006699; text-decoration: none;"><i class="fab fa-facebook fa-lg"></i></a>
                    <a href="#" class="me-3" style="color: #006699; text-decoration: none;"><i class="fab fa-twitter fa-lg"></i></a>
                    <a href="#" class="me-3" style="color: #006699; text-decoration: none;"><i class="fab fa-linkedin fa-lg"></i></a>
                    <a href="#" style="color: #006699; text-decoration: none;"><i class="fab fa-youtube fa-lg"></i></a>
                </div>
            </div>
            
            <!-- Quick Links -->
            <div class="col-lg-2 mb-4">
                <h5 style="color: #006699; margin-bottom: 20px; font-weight: 600; text-transform: uppercase; font-size: 16px;">Quick Links</h5>
                <ul class="footer-links list-unstyled">
                    <li><a href="{{ route('home') }}" style="color: #cccccc; text-decoration: none; font-size: 14px;">Home</a></li>
                    <li><a href="{{ route('about') }}" style="color: #cccccc; text-decoration: none; font-size: 14px;">About Us</a></li>
                    <li><a href="{{ route('faculty.index') }}" style="color: #cccccc; text-decoration: none; font-size: 14px;">Faculty</a></li>
                    <li><a href="{{ route('admission.index') }}" style="color: #cccccc; text-decoration: none; font-size: 14px;">Admission</a></li>
                    <li><a href="{{ route('contact') }}" style="color: #cccccc; text-decoration: none; font-size: 14px;">Contact</a></li>
                </ul>
            </div>
            
            <!-- Academics -->
            <div class="col-lg-2 mb-4">
                <h5 style="color: #006699; margin-bottom: 20px; font-weight: 600; text-transform: uppercase; font-size: 16px;">Academics</h5>
                <ul class="footer-links list-unstyled">
                    <li><a href="#" style="color: #cccccc; text-decoration: none; font-size: 14px;">Undergraduate</a></li>
                    <li><a href="#" style="color: #cccccc; text-decoration: none; font-size: 14px;">Graduate</a></li>
                    <li><a href="#" style="color: #cccccc; text-decoration: none; font-size: 14px;">PhD Program</a></li>
                    <li><a href="{{ route('notices.index') }}" style="color: #cccccc; text-decoration: none; font-size: 14px;">Notices</a></li>
                    <li><a href="{{ route('events.index') }}" style="color: #cccccc; text-decoration: none; font-size: 14px;">Events</a></li>
                </ul>
            </div>
            
            <!-- Contact Info -->
            <div class="col-lg-4 mb-4">
                <h5 style="color: #006699; margin-bottom: 20px; font-weight: 600; text-transform: uppercase; font-size: 16px;">Contact Us</h5>
                <ul class="list-unstyled" style="color: #cccccc; font-size: 14px;">
                    <li class="mb-3"><i class="fas fa-map-marker-alt me-2" style="color: #ff6600;"></i> Rajshahi University of Engineering & Technology, Rajshahi-6204, Bangladesh</li>
                    <li class="mb-3"><i class="fas fa-envelope me-2" style="color: #ff6600;"></i> info@iict.ruet.ac.bd</li>
                    <li class="mb-3"><i class="fas fa-phone me-2" style="color: #ff6600;"></i> +880 721 750761</li>
                    <li><i class="fas fa-fax me-2" style="color: #ff6600;"></i> +880 721 750761</li>
                </ul>
            </div>
        </div>
        
        <hr style="border-color: rgba(255,255,255,0.1);">
        
        <div class="row">
            <div class="col-md-6">
                <p class="mb-0" style="color: #cccccc; font-size: 14px;">&copy; {{ date('Y') }} IICT, RUET. All rights reserved.</p>
            </div>
            <div class="col-md-6 text-md-end">
                <p class="mb-0" style="color: #cccccc; font-size: 14px;">Designed & Developed by IICT</p>
            </div>
        </div>
    </div>
</footer>
