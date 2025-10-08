<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Soukwany - Marketplace Premium</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- <link href="{{ asset('css/style.css') }}" rel="stylesheet"> --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        :root {
            /* Primary Orange Palette */
            --primary-orange: #E67E50;
            --primary-orange-dark: #C97456;
            --primary-orange-light: #F4A261;
            --accent-terracotta: #D4735E;
            
            /* Neutrals */
            --cream: #FAF8F5;
            --off-white: #FFF8F0;
            --warm-white: #FFFBF7;
            --charcoal: #1A1A1A;
            --dark-gray: #2D2D2D;
            --medium-gray: #8B7E74;
            --light-gray: #D4C5B9;
            --border-color: #E8DFD6;
            
            /* Semantic Colors */
            --text-primary: #1A1A1A;
            --text-secondary: #8B7E74;
            --text-muted: #A39B93;
            
            /* Transitions */
            --transition-smooth: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
            --transition-fast: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --transition-bounce: all 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--warm-white);
            color: var(--text-primary);
            line-height: 1.7;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Enhanced Typography */
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Playfair Display', serif;
            font-weight: 600;
            line-height: 1.2;
            letter-spacing: -0.02em;
        }

        /* Top Bar - Refined */
        .top-bar {
            background: linear-gradient(135deg, var(--primary-orange), var(--accent-terracotta));
            color: white;
            padding: 10px 0;
            font-size: 13px;
            font-weight: 500;
            letter-spacing: 0.3px;
            position: relative;
            z-index: 1002;
        }

        .top-bar .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .top-bar .contact-info {
            display: flex;
            gap: 24px;
            align-items: center;
        }

        .top-bar .contact-info span {
            display: flex;
            align-items: center;
            gap: 6px;
            opacity: 0.95;
            transition: opacity 0.3s ease;
        }

        .top-bar .contact-info span:hover {
            opacity: 1;
        }

        .top-bar a {
            color: white;
            text-decoration: none;
            transition: transform 0.3s ease;
            display: inline-block;
        }

        .top-bar a:hover {
            transform: translateY(-2px);
        }

        /* Main Navigation - Premium Design */
        .main-navbar {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px);
            box-shadow: 0 1px 0 var(--border-color);
            padding: 20px 0;
            position: sticky;
            top: 0;
            z-index: 1001;
            transition: var(--transition-smooth);
        }

        .main-navbar.scrolled {
            padding: 12px 0;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.06);
        }

        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 32px;
            color: var(--primary-orange) !important;
            text-decoration: none;
            display: flex;
            align-items: center;
            letter-spacing: -0.03em;
            transition: var(--transition-fast);
        }

        .navbar-brand:hover {
            transform: scale(1.02);
        }

        .navbar-nav {
            gap: 8px;
        }

        .navbar-nav .nav-link {
            font-weight: 500;
            font-size: 15px;
            color: var(--text-primary) !important;
            padding: 12px 20px !important;
            border-radius: 12px;
            transition: var(--transition-fast);
            position: relative;
            letter-spacing: 0.2px;
        }

        .navbar-nav .nav-link::after {
            content: '';
            position: absolute;
            bottom: 8px;
            left: 20px;
            right: 20px;
            height: 2px;
            background: var(--primary-orange);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .navbar-nav .nav-link:hover {
            color: var(--primary-orange) !important;
            background-color: var(--off-white);
        }

        .navbar-nav .nav-link:hover::after {
            transform: scaleX(1);
        }

        /* Dropdown Menu - Elegant */
        .dropdown-menu {
            border: 1px solid var(--border-color);
            box-shadow: 0 12px 48px rgba(0, 0, 0, 0.08);
            border-radius: 16px;
            padding: 12px;
            margin-top: 8px;
            background: white;
            animation: dropdownFade 0.3s ease;
        }

        @keyframes dropdownFade {
            from {
                opacity: 0;
                transform: translateY(-8px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .dropdown-item {
            border-radius: 10px;
            padding: 12px 16px;
            transition: var(--transition-fast);
            font-size: 14px;
            font-weight: 500;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .dropdown-item:hover {
            background: var(--off-white);
            color: var(--primary-orange);
            transform: translateX(4px);
        }

        /* Cart Icon - Premium Style */
        .cart-icon {
            position: relative;
            background: var(--primary-orange);
            color: white;
            padding: 14px 18px;
            border-radius: 50px;
            text-decoration: none;
            transition: var(--transition-bounce);
            font-size: 18px;
            box-shadow: 0 4px 16px rgba(230, 126, 80, 0.3);
        }

        .cart-icon:hover {
            background: var(--primary-orange-dark);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(230, 126, 80, 0.4);
        }

        .cart-count {
            position: absolute;
            top: -6px;
            right: -6px;
            background: var(--charcoal);
            color: white;
            border-radius: 50%;
            width: 22px;
            height: 22px;
            font-size: 11px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid white;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.1);
            }
        }

        /* Auth Buttons - Refined */
        .auth-buttons {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .btn-login {
            padding: 12px 24px;
            border: 2px solid var(--primary-orange);
            color: var(--primary-orange);
            background: transparent;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            letter-spacing: 0.3px;
            transition: var(--transition-fast);
        }

        .btn-login:hover {
            background: var(--primary-orange);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(230, 126, 80, 0.3);
        }

        .btn-register {
            padding: 12px 24px;
            background: var(--primary-orange);
            color: white;
            border: 2px solid var(--primary-orange);
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            letter-spacing: 0.3px;
            transition: var(--transition-fast);
            box-shadow: 0 4px 16px rgba(230, 126, 80, 0.3);
        }

        .btn-register:hover {
            background: var(--primary-orange-dark);
            border-color: var(--primary-orange-dark);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(230, 126, 80, 0.4);
        }

        /* Search Results - Enhanced */
        .search-results {
            position: absolute;
            z-index: 1000;
            width: 100%;
            background: white;
            border: 1px solid var(--border-color);
            border-radius: 16px;
            box-shadow: 0 12px 48px rgba(0, 0, 0, 0.1);
            max-height: 450px;
            overflow-y: auto;
            display: none;
            margin-top: 8px;
        }

        .search-item {
            padding: 16px;
            border-bottom: 1px solid var(--border-color);
            cursor: pointer;
            transition: var(--transition-fast);
        }

        .search-item:hover {
            background-color: var(--off-white);
            transform: translateX(4px);
        }

        .search-item:last-child {
            border-bottom: none;
        }

        .search-item img {
            border-radius: 12px;
            object-fit: cover;
        }

        .search-item h6 {
            font-family: 'Inter', sans-serif;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 4px;
            font-size: 15px;
        }

        .search-item p {
            color: var(--primary-orange);
            font-weight: 700;
            margin: 0;
            font-size: 16px;
        }

        /* Main Content */
        main {
            flex: 1 0 auto;
            padding: 0;
        }

        /* Footer - Sophisticated */
        footer {
            flex-shrink: 0;
            background: var(--charcoal);
            color: var(--cream);
            padding: 60px 0 30px;
            margin-top: 20px;
            position: relative;
        }

        footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--primary-orange), transparent);
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 48px;
            margin-bottom: 40px;
        }

        .footer-section h5 {
            font-family: 'Playfair Display', serif;
            font-weight: 600;
            margin-bottom: 24px;
            color: var(--primary-orange);
            font-size: 20px;
        }

        .footer-section ul {
            list-style: none;
            padding: 0;
            
        }

        .footer-section ul li {
            margin-bottom: 12px;
            
        }

        .footer-section ul li a {
            color: var(--light-gray);
            text-decoration: none;
            transition: var(--transition-fast);
            font-size: 15px;
            display: inline-block;
            
        }

        .footer-section ul li a:hover {
            color: var(--primary-orange);
            transform: translateX(4px);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 24px;
            text-align: center;
            color: var(--medium-gray);
            font-size: 14px;
        }

        .social-links {
            display: flex;
            gap: 16px;
            justify-content: center;
            margin-bottom: 24px;
        }

        .social-links a {
            width: 44px;
            height: 44px;
            background: var(--dark-gray);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: var(--transition-bounce);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .social-links a:hover {
            background: var(--primary-orange);
            transform: translateY(-4px) rotate(5deg);
            box-shadow: 0 8px 24px rgba(230, 126, 80, 0.4);
        }

        /* Mobile Navigation - Right Side */
        .mobile-nav-container {
            position: fixed;
            top: 0;
            right: -100%;
            width: 85%;
            max-width: 400px;
            height: 100vh;
            background: white;
            z-index: 1003;
            box-shadow: -8px 0 32px rgba(0, 0, 0, 0.1);
            transition: var(--transition-smooth);
            overflow-y: auto;
            padding: 24px;
        }

        .mobile-nav-container.active {
            right: 0;
        }

        .mobile-nav-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 24px;
            border-bottom: 1px solid var(--border-color);
            margin-bottom: 24px;
        }

        .mobile-nav-close {
            background: var(--off-white);
            border: none;
            font-size: 24px;
            color: var(--text-primary);
            cursor: pointer;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition-fast);
        }

        .mobile-nav-close:hover {
            background: var(--primary-orange);
            color: white;
            transform: rotate(90deg);
        }

        .mobile-nav-content {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .mobile-nav-content .nav-link {
            padding: 16px;
            border-radius: 12px;
            transition: var(--transition-fast);
            color: var(--text-primary);
            text-decoration: none;
            font-weight: 500;
        }

        .mobile-nav-content .nav-link:hover {
            background: var(--off-white);
            color: var(--primary-orange);
            transform: translateX(4px);
        }

        .mobile-nav-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(4px);
            z-index: 1002;
            opacity: 0;
            visibility: hidden;
            transition: var(--transition-smooth);
        }

        .mobile-nav-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        /* Scrollbar Styling */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: var(--cream);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--primary-orange);
            border-radius: 5px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary-orange-dark);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .top-bar .contact-info {
                display: none;
            }
            
            .navbar-brand {
                font-size: 26px;
            }
            
            .auth-buttons {
                flex-direction: column;
                gap: 8px;
            }
            
            .footer-content {
                grid-template-columns: 1fr;
                text-align: center;
                gap: 32px;
            }
            
            .navbar-collapse {
                display: none !important;
            }
        }

        @media (min-width: 769px) {
            .mobile-nav-toggler {
                display: none;
            }
        }

        /* Loading Animation */
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Utility Classes */
        .text-balance {
            text-wrap: balance;
        }

        .text-pretty {
            text-wrap: pretty;
        }
    </style>
</head>
<body>
    
     {{-- Enhanced top bar  --}}
    <div class="top-bar">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <div class="contact-info d-none d-md-flex">
                    <span><i class="fas fa-phone me-1"></i> +212 781995665</span>
                    <span class="ms-3"><i class="fas fa-envelope me-1"></i> hhsaagency@gmail.com</span>
                </div>
                <div class="d-none d-md-block d-md-flex">
                    <a href="https://www.facebook.com/HHsSahara" class="text-white ms-2"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://www.instagram.com/ezzhhsa?igsh=MWpzbGlvYjNoaGtqMw==" class="text-white ms-2"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
    </div>

     {{-- Enhanced main navigation  --}}
    <nav class="navbar navbar-expand-lg main-navbar">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <img src="{{ asset('images/logo.png') }}" alt="Soukwany Logo" style="height: 50px; width: 70px; margin-right: 10px;">
            </a>

             {{-- Mobile Navigation Toggler  --}}
            <button class="navbar-toggler mobile-nav-toggler" type="button">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}">
                            <i class="fas fa-home me-1"></i>Accueil
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-th-large me-1"></i>Catégories
                        </a>
                        <ul class="dropdown-menu p-2">
                            @foreach ($categories as $cat)
                                <li class="list-group-item dropdown-item">
                                    <a href="{{ route('category.products', $cat->slug) }}" class="d-flex align-items-center text-decoration-none text-dark">
                                        <i class="fas fa-tag me-2 text-muted"></i>
                                        <span>{{ $cat->name }}</span>
                                        <i class="fas fa-chevron-right ms-auto text-muted small"></i>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </li>

                    @auth
                        <li class="nav-item me-3">
                            <a class="cart-icon" href="{{ route('cart.view') }}">
                                <i class="fas fa-shopping-cart"></i>
                                @if(isset($cartCount) && $cartCount > 0)
                                    <span id="cart-count" class="cart-count">{{ $cartCount }}</span>
                                @endif
                            </a>
                        </li>

                        @if(Auth::user()->is_admin)
                            <li>
                                <a class="dropdown-item" href="{{ url('/admin/dashboard') }}">
                                    <i class="fas fa-cog me-2"></i>Admin
                                </a>
                            </li>
                        @endif
                        
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle me-1"></i>{{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu">
                                <li>
                                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="fas fa-sign-out-alt me-2"></i>Déconnexion
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endauth

                    @guest
                        <li class="nav-item">
                            <div class="auth-buttons">
                                <a class="btn-login" href="{{ route('login') }}">
                                    <i class="fas fa-sign-in-alt me-1"></i>Connexion
                                </a>
                                <a class="btn-register" href="{{ route('register') }}">
                                    <i class="fas fa-user-plus me-1"></i>S'inscrire
                                </a>
                            </div>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

     {{-- Mobile Navigation  --}}
    <div class="mobile-nav-overlay"></div>
    <div class="mobile-nav-container">
        <div class="mobile-nav-header">
            <a class="navbar-brand" href="{{ url('/') }}">
                <img src="{{ asset('images/logo.png') }}" alt="Soukwany Logo" style="height: 40px; width: 80px; margin-right: 10px;">
            </a>
            <button class="mobile-nav-close">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="mobile-nav-content">
            <a class="nav-link" href="{{ url('/') }}">
                <i class="fas fa-home me-2"></i>Accueil
            </a>
            
            <div class="nav-link dropdown-toggle" data-bs-toggle="collapse" href="#mobileCategories">
                <i class="fas fa-th-large me-2"></i>Catégories
            </div>
            <div class="collapse" id="mobileCategories">
                <div class="p-3 bg-light rounded">
                    @foreach ($categories as $cat)
                        <a href="{{ route('category.products', $cat->slug) }}" class="d-block py-2 text-decoration-none text-dark">
                            <i class="fas fa-tag me-2 text-muted"></i>
                            {{ $cat->name }}
                        </a>
                    @endforeach
                </div>
            </div>
            
            @auth
                <a class="nav-link" href="{{ route('cart.view') }}">
                    <i class="fas fa-shopping-cart me-2"></i>Panier
                    @if(isset($cartCount) && $cartCount > 0)
                        <span class="badge bg-primary ms-2">{{ $cartCount }}</span>
                    @endif
                </a>
                
                @if(Auth::user()->is_admin)
                    <a class="nav-link" href="{{ url('/admin/dashboard') }}">
                        <i class="fas fa-cog me-2"></i>Admin
                    </a>
                @endif
                
                <div class="nav-link dropdown-toggle" data-bs-toggle="collapse" href="#mobileUserMenu">
                    <i class="fas fa-user-circle me-2"></i>{{ Auth::user()->name }}
                </div>
                <div class="collapse" id="mobileUserMenu">
                    <div class="p-3 bg-light rounded">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger w-100">
                                <i class="fas fa-sign-out-alt me-2"></i>Déconnexion
                            </button>
                        </form>
                    </div>
                </div>
            @endauth
            
            @guest
                <div class="d-flex flex-column gap-2 mt-3">
                    <a class="btn btn-outline-primary" href="{{ route('login') }}">
                        <i class="fas fa-sign-in-alt me-2"></i>Connexion
                    </a>
                    <a class="btn btn-primary" href="{{ route('register') }}">
                        <i class="fas fa-user-plus me-2"></i>S'inscrire
                    </a>
                </div>
            @endguest
        </div>
    </div>

    <main class="flex-grow-1">
        @yield('content')
    </main>

     {{-- Enhanced footer  --}}
    <footer>
        <div class="container">
            <div class="row g-4">
                <div class="col-md-3">
                    <h5>
                        <i class="fas fa-store me-2"></i>Soukwany
                    </h5>
                    <p class="text-light opacity-75">Votre plateforme de confiance pour l'achat et la vente de biens immobiliers et véhicules de qualité.</p>
                    <div class="social-links">
                        <a href="https://www.facebook.com/share/1EgsroLfZ7/"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://www.instagram.com/ezzhhsa?igsh=MWpzbGlvYjNoaGtqMw=="><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <h6>Catégories</h6>
                    <ul class="list-unstyled">
                        @foreach ($categories as $cat)
                            <li class="mb-2 ">
                                <a href="{{ route('category.products', $cat->slug) }}" class="text-decoration-none text-light opacity-75">
                                    {{ $cat->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
                
                <div class="col-md-3">
                    <h6>Liens Rapides</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="{{route('about-us')}}" class="text-decoration-none text-light opacity-75" >About Us</a></li>
                        <li class="mb-2"><a href="tel:{{ $product->contact_phone ?? '+212 714774158' }}" class="text-decoration-none text-light opacity-75" >Contact</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <img src="{{ asset('images/logop.png') }}" alt="Soukwany Logo" style="height: 50px; width: 100px; margin-right: 10px;">
                    <h5 class="mt-3">Contactez-Nous</h5>
                </div>
            </div>
            
            <hr class="my-4 opacity-25">
            <div class="text-center">
                <p class="mb-0 opacity-75">&copy; {{ date('Y') }} Soukwany. All Rights Reserved. | Designed by  <a href="https://github.com/Hassanezz11" class="text-decoration-none" style="color: var(--primary-orange);"><i class="fab fa-github me-1"></i> Hassanezz11</a></p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
     {{-- Enhanced JavaScript functionality  --}}
    <script>
        $(document).ready(function() {
            // CSRF Token Setup
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Navbar scroll effect
            $(window).scroll(function() {
                if ($(window).scrollTop() > 50) {
                    $('.main-navbar').addClass('scrolled');
                } else {
                    $('.main-navbar').removeClass('scrolled');
                }
            });

            // Mobile Navigation
            $('.mobile-nav-toggler').click(function() {
                $('.mobile-nav-container').addClass('active');
                $('.mobile-nav-overlay').addClass('active');
                $('body').css('overflow', 'hidden');
            });

            $('.mobile-nav-close, .mobile-nav-overlay').click(function() {
                $('.mobile-nav-container').removeClass('active');
                $('.mobile-nav-overlay').removeClass('active');
                $('body').css('overflow', 'auto');
            });

            // Enhanced Search Functionality
            let searchTimeout;
            $('#search-input').on('input', function() {
                const query = $(this).val();
                clearTimeout(searchTimeout);
                
                if (query.length > 2) {
                    searchTimeout = setTimeout(() => {
                        $.ajax({
                            url: '/search',
                            method: 'GET',
                            data: { query: query },
                            success: function(response) {
                                const resultsContainer = $('#search-results');
                                resultsContainer.empty();
                                
                                if (response.length > 0) {
                                    response.forEach(function(product) {
                                        resultsContainer.append(
                                            `<div class="search-item" data-id="${product.id}">
                                                <div class="d-flex align-items-center">
                                                    <img src="${product.image_url || '/images/placeholder.png'}" 
                                                         width="50" height="50" class="me-3 rounded" alt="${product.name}">
                                                    <div class="flex-grow-1">
                                                        <h6 class="mb-1">${product.name}</h6>
                                                        <p class="mb-0">${product.price} MAD</p>
                                                    </div>
                                                    <i class="fas fa-arrow-right text-muted"></i>
                                                </div>
                                            </div>`
                                        );
                                    });
                                    resultsContainer.fadeIn(200);
                                } else {
                                    resultsContainer.append(
                                        `<div class="search-item text-center text-muted py-3">
                                            <i class="fas fa-search mb-2"></i>
                                            <p class="mb-0">No products found for "${query}"</p>
                                        </div>`
                                    );
                                    resultsContainer.fadeIn(200);
                                }
                            },
                            error: function() {
                                console.error('Search request failed');
                            }
                        });
                    }, 300);
                } else {
                    $('#search-results').fadeOut(200);
                }
            });

            // Product Click Handler
            $(document).on('click', '.search-item', function() {
                const productId = $(this).data('id');
                if (productId) {
                    window.location.href = `/product/${productId}`;
                }
            });

            // Click Outside to Close Search Results
            $(document).click(function(e) {
                if (!$(e.target).closest('#search-input, #search-results').length) {
                    $('#search-results').fadeOut(200);
                }
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
