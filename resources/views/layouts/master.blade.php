<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="IICT - Institute of Information and Communication Technology, RUET">
    <meta name="keywords" content="IICT, RUET, Engineering, Technology, Education">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    
    <!-- Preload critical assets -->
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    <title>@yield('title', 'IICT - RUET')</title>
    
    <!-- Bootstrap 5 CSS - Minified with integrity -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <!-- Font Awesome - Minified -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous">
    <!-- Google Fonts - Optimized -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet"></noscript>
    
    <!-- Critical CSS Inline -->
    <style>
        :root {
            --primary-color: #003366;
            --secondary-color: #006699;
            --accent-color: #ff6600;
            --text-color: #333333;
            --light-bg: #f8f9fa;
            --dark-bg: #1a1a1a;
        }
        
        body {
            font-family: 'Poppins', 'Roboto', sans-serif;
            color: var(--text-color);
            line-height: 1.6;
            visibility: visible;
        }
        
        /* Prevent layout shift */
        .hero-slider {
            min-height: 500px;
            background-color: #f0f0f0;
        }
        
        /* Show content after load */
        body.loading .hero-slider {
            opacity: 0;
        }
    </style>
    
    <style>
        /* Card Hover Effects */
        .card {
            transition: all 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15) !important;
        }
        
        /* Button hover */
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        /* News Image */
        .news-card img {
            transition: all 0.5s ease;
        }
        
        .news-card:hover img {
            transform: scale(1.05);
        }
        
        @yield('styles')
    </style>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo.png') }}">
</head>
<body>
    <!-- Header -->
    @include('layouts.header')
    
    <!-- Main Content -->
    <main>
        @yield('content')
    </main>
    
    <!-- Footer -->
    @include('layouts.footer')
    
    <!-- Bootstrap JS - Deferred for faster initial render -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous" defer></script>
    <!-- jQuery - Minified with integrity, deferred -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js" integrity="sha512-3gJwYpMe4QGLanCq6V5H8pCv8zh6iJJDn0t4E9HmK3C9H3+EZJdK7I79t1M0uC0sN7YvyL6M3UgoVOat9lH5gLg==" crossorigin="anonymous" defer></script>
    
    <!-- Async load scripts -->
    <script>
        // Add defer attribute to improve loading
        window.addEventListener('DOMContentLoaded', function() {
            document.body.classList.remove('loading');
        });
    </script>
    
    @yield('scripts')
</body>
</html>
