<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Soukwany</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        :root {
            --primary-red: #dc2626;
            --accent-yellow: #f59e0b;
            --dark-gray: #374151;
            --light-red: #fef2f2;
            --border-gray: #e5e7eb;
            --text-muted: #6b7280;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            height: 100%;
            font-family: 'DM Sans', sans-serif;
        }

        body {
            display: flex;
            flex-direction: column;
            background-color: #ffffff;
            color: var(--dark-gray);
            line-height: 1.6;
        }

        /* Header Styles */
        .top-bar {
            background: linear-gradient(135deg, var(--primary-red), #b91c1c);
            color: white;
            padding: 8px 0;
            font-size: 14px;
        }

        .top-bar .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .top-bar .promo-text {
            font-weight: 500;
        }

        .top-bar .contact-info {
            display: flex;
            gap: 20px;
        }

        .top-bar .contact-info span {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        /* Main Navigation */
        .main-navbar {
            background: white;
            box-shadow: 0 2px 20px rgba(0,0,0,0.08);
            padding: 15px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-brand {
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 700;
            font-size: 28px;
            color: var(--primary-red) !important;
            text-decoration: none;
        }

        .navbar-nav .nav-link {
            font-weight: 500;
            color: var(--dark-gray) !important;
            padding: 12px 20px !important;
            border-radius: 8px;
            transition: all 0.3s ease;
            position: relative;
        }

        .navbar-nav .nav-link:hover {
            color: var(--primary-red) !important;
            background-color: var(--light-red);
        }

        /* Enhanced Search Bar */
        .search-container {
            position: relative;
            flex: 1;
            max-width: 500px;
            margin: 0 30px;
        }

        .search-form {
            position: relative;
            width: 100%;
        }

        .search-input {
            width: 100%;
            padding: 15px 20px 15px 50px;
            border: 2px solid var(--border-gray);
            border-radius: 50px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: var(--light-red);
        }

        .search-input:focus {
            outline: none;
            border-color: var(--primary-red);
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1);
        }

        .search-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 18px;
        }

        /* Cart Icon Enhancement */
        .cart-icon {
            position: relative;
            background: var(--accent-yellow);
            color: white;
            padding: 12px 16px;
            border-radius: 50px;
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 18px;
        }

        .cart-icon:hover {
            background: #d97706;
            color: white;
            transform: translateY(-2px);
        }

        .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background: var(--primary-red);
            color: white;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            font-size: 12px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid white;
        }

        /* Auth Buttons */
        .auth-buttons {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .btn-login {
            padding: 10px 20px;
            border: 2px solid var(--primary-red);
            color: var(--primary-red);
            background: transparent;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-login:hover {
            background: var(--primary-red);
            color: white;
        }

        .btn-register {
            padding: 10px 20px;
            background: var(--primary-red);
            color: white;
            border: 2px solid var(--primary-red);
            border-radius: 25px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-register:hover {
            background: #b91c1c;
            border-color: #b91c1c;
            color: white;
            transform: translateY(-2px);
        }

        .btn-logout {
            background: none;
            border: none;
            color: var(--text-muted);
            font-weight: 500;
            padding: 10px 15px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .btn-logout:hover {
            color: var(--primary-red);
            background: var(--light-red);
        }

        /* Search Results Enhancement */
        .search-results {
            position: absolute;
            z-index: 1000;
            width: 100%;
            background: white;
            border: 1px solid var(--border-gray);
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            max-height: 400px;
            overflow-y: auto;
            display: none;
            margin-top: 5px;
        }

        .search-item {
            padding: 15px;
            border-bottom: 1px solid var(--border-gray);
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .search-item:hover {
            background-color: var(--light-red);
        }

        .search-item:last-child {
            border-bottom: none;
        }

        .search-item img {
            border-radius: 8px;
            object-fit: cover;
        }

        .search-item h6 {
            font-weight: 600;
            color: var(--dark-gray);
            margin-bottom: 4px;
        }

        .search-item p {
            color: var(--primary-red);
            font-weight: 600;
            margin: 0;
        }

        /* Main Content */
        main {
            flex: 1 0 auto;
            padding: 40px 0;
            min-height: calc(100vh - 200px);
        }

        /* Enhanced Footer */
        footer {
            flex-shrink: 0;
            background: linear-gradient(135deg, var(--dark-gray), #1f2937);
            color: white;
            padding: 50px 0 20px;
            margin-top: auto;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 30px;
        }

        .footer-section h5 {
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 600;
            margin-bottom: 20px;
            color: var(--accent-yellow);
        }

        .footer-section ul {
            list-style: none;
            padding: 0;
        }

        .footer-section ul li {
            margin-bottom: 10px;
        }

        .footer-section ul li a {
            color: #d1d5db;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-section ul li a:hover {
            color: var(--accent-yellow);
        }

        .footer-bottom {
            border-top: 1px solid #4b5563;
            padding-top: 20px;
            text-align: center;
            color: #9ca3af;
        }

        .social-links {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-bottom: 20px;
        }

        .social-links a {
            width: 40px;
            height: 40px;
            background: var(--primary-red);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .social-links a:hover {
            background: var(--accent-yellow);
            transform: translateY(-3px);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .top-bar .contact-info {
                display: none;
            }
            
            .search-container {
                margin: 15px 0;
                order: 3;
                flex-basis: 100%;
            }
            
            .navbar-brand {
                font-size: 24px;
            }
            
            .auth-buttons {
                flex-direction: column;
                gap: 5px;
            }
            
            .footer-content {
                grid-template-columns: 1fr;
                text-align: center;
            }
        }

        /* Loading Animation */
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    
    <!-- Enhanced top bar -->
    <div class="top-bar">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <div class="contact-info d-none d-md-flex">
                    <span><i class="fas fa-phone me-1"></i> +212 714774158</span>
                    <span class="ms-3"><i class="fas fa-envelope me-1"></i> ezzouhir2122@gmail.com</span>
                </div>
                <div class="d-none d-md-block d-md-flex">
                    {{-- <span class="small">Follow us:</span> --}}
                    <a href="https://www.facebook.com/share/1EgsroLfZ7/" class="text-white ms-2"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://www.instagram.com/ezzhhsa?igsh=MWpzbGlvYjNoaGtqMw==" class="text-white ms-2"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
    </div>

    <!-- Enhanced main navigation -->
    <nav class="navbar navbar-expand-lg main-navbar">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <img src="{{ asset('images/logo.png') }}" alt="Soukwany Logo" style="height: 50px; width: 100px; margin-right: 10px;">
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <!-- Enhanced search bar -->
                {{-- <div class="search-container mx-auto">
                    <form class="search-form">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" id="search-input" class="search-input" 
                               placeholder="Search for products, brands, and more...">
                        <div id="search-results" class="search-results"></div>
                    </form>
                </div> --}}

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
                        <!-- Added favorites link in header -->
                        {{-- <li class="nav-item me-3">
                            <a class="nav-link" href="{{ route('favorites.index') }}">
                                <i class="fas fa-heart me-1"></i>Favorites
                            </a>
                        </li> --}}

                        <li class="nav-item me-3">
                            <a class="cart-icon" href="{{ route('cart.view') }}">
                                <i class="fas fa-shopping-cart"></i>
                                @if(isset($cartCount) && $cartCount > 0)
                                    <span id="cart-count" class="cart-count">{{ $cartCount }}</span>
                                @endif
                            </a>
                        </li>

                        @if(Auth::user()->is_admin)
                            <li class="nav-item">
                                <a class="nav-link" href="{{ url('/admin/dashboard') }}">
                                    <i class="fas fa-cog me-1"></i>Admin
                                </a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link" href="{{ url('/dashboard') }}">
                                    <i class="fas fa-user me-1"></i>Dashboard
                                </a>
                            </li>
                        @endif
                        
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle me-1"></i>{{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu">
                                {{-- <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i>Profile</a></li>
                                <li><a class="dropdown-item" href="#"><i class="fas fa-box me-2"></i>Orders</a></li> --}}
                                <!-- Updated wishlist link to use favorites route -->
                                {{-- <li><a class="dropdown-item" href="{{ route('favorites.index') }}"><i class="fas fa-heart me-2"></i>Favorites</a></li> --}}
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

    <main class="flex-grow-1">
        @yield('content')
    </main>

    <!-- Enhanced footer -->
    <footer class="bg-dark text-white py-5 mt-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-3">
                    <h5 class="text-warning mb-3">
                        <i class="fas fa-store me-2"></i>Soukwany
                    </h5>
                    <p class="text-light opacity-75">Votre plateforme de confiance pour l'achat et la vente de biens immobiliers et véhicules de qualité.</p>
                    <div class="social-links">
                        <a href="https://www.facebook.com/share/1EgsroLfZ7/" class="text-white me-3"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://www.instagram.com/ezzhhsa?igsh=MWpzbGlvYjNoaGtqMw==" class="text-white me-3"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                

                
                <div class="col-md-3">
                    <h6 class="text-warning mb-3">Catégories</h6>
                    <ul class="list-unstyled">
                        {{-- <li class="mb-2"><a href="#" class="text-light text-decoration-none opacity-75">Electronics</a></li>
                        <li class="mb-2"><a href="#" class="text-light text-decoration-none opacity-75">Fashion</a></li>
                        <li class="mb-2"><a href="#" class="text-light text-decoration-none opacity-75">Home & Garden</a></li>
                        <li class="mb-2"><a href="#" class="text-light text-decoration-none opacity-75">Sports</a></li> --}}
                        @foreach ($categories as $cat)
                            <li class="mb-2">
                                <a href="{{ route('category.products', $cat->slug) }}" class="text-light text-decoration-none opacity-75">
                                    <span>{{ $cat->name }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
                
                <div class="col-md-3">
                    <h6 class="text-warning mb-3">Liens Rapides</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="{{route('about-us')}}" class="text-light text-decoration-none opacity-75">About Us</a></li>
                        <li class="mb-2"><a href="tel:{{ $product->contact_phone ?? '+212 714774158' }}" class="text-light text-decoration-none opacity-75">Contact</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <img src="{{ asset('images/logop.png') }}" alt="Soukwany Logo" style="height: 50px; width: 100px; margin-right: 10px;">
                    <h5 class="text-warning mt-3">Contactez-Nous</h5>
                </div>
            </div>
            
            <hr class="my-4 opacity-25">
            <div class="text-center">
                <p class="mb-0 opacity-75">&copy; {{ date('Y') }} Soukwany. All Rights Reserved. | Designed by  <a href="https://github.com/Hassanezz11" class="text-decoration-none text-white"><i class="fab fa-github me-1"></i> Hassanezz11</a></p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- Enhanced JavaScript functionality -->
    <script>
        $(document).ready(function() {
            // CSRF Token Setup
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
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
                                                        <p class="mb-0 text-primary fw-bold">${product.price} MAD</p>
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

            // Smooth animations for cards
            $('.product-card, .dashboard-card').hover(
                function() { $(this).addClass('shadow-lg'); },
                function() { $(this).removeClass('shadow-lg'); }
            );
        });
    </script>
    @stack('scripts')
</body>
</html>
