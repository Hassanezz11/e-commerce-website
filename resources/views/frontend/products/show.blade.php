@extends('layouts.app')

@section('content')
    <div class="container mt-5">
         {{-- Enhanced breadcrumb with modern styling  --}}
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb" style="background: white; padding: 1rem 1.5rem; border-radius: 0.75rem; box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);">
                <li class="breadcrumb-item"><a href="{{ url('/') }}" style="color: #E67E50; text-decoration: none; font-weight: 500; transition: color 0.3s;">Accueil</a></li>
                <li class="breadcrumb-item"><a href="{{ route('products.index') }}" style="color: #E67E50; text-decoration: none; font-weight: 500;">Produits</a></li>
                <li class="breadcrumb-item active" aria-current="page" style="color: #6B6B6B;">{{ $product->name }}</li>
            </ol>
        </nav>

        <div class="product-detail-container">
            <div class="row g-5">
                 {{-- Enhanced product image section with elegant styling  --}}
                <div class="col-md-6">
                    <div class="position-relative" style="border-radius: 1.5rem; overflow: hidden; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.12); background: white; padding: 1rem;">
                        <img src="{{ $product->image_url }}" 
                             class="img-fluid w-100" 
                             alt="{{ $product->name }}"
                             style="border-radius: 1rem; width: 100%; height: auto; object-fit: cover;">
                    </div>
                </div>

                 {{-- Enhanced product details section  --}}
                <div class="col-md-6">
                    @if (session('success'))
                        <div class="alert mb-4" style="background: linear-gradient(135deg, #E8F5E9, #C8E6C9); border: none; border-radius: 0.75rem; padding: 1rem 1.5rem; color: #2E7D32;">
                            <i class="fas fa-check-circle me-2"></i>
                            {{ session('success') }}
                        </div>
                    @endif
                    
                     {{-- Added elegant product badges  --}}
                    <div class="mb-3">
                        @if($product->isCourse())
                            <span class="badge me-2" style="background: linear-gradient(135deg, #9C27B0, #7B1FA2); color: white; padding: 0.5rem 1rem; border-radius: 2rem; font-weight: 500; font-size: 0.85rem;">Cours en Ligne</span>
                        @elseif($product->isContactOnly())
                            <span class="badge me-2" style="background: linear-gradient(135deg, #2196F3, #1976D2); color: white; padding: 0.5rem 1rem; border-radius: 2rem; font-weight: 500; font-size: 0.85rem;">Immobilier</span>
                        @else
                            <span class="badge me-2" style="background: linear-gradient(135deg, #4CAF50, #45A049); color: white; padding: 0.5rem 1rem; border-radius: 2rem; font-weight: 500; font-size: 0.85rem;">En Stock</span>
                            @if($product->is_featured)
                                <span class="badge" style="background: linear-gradient(135deg, #E67E50, #C97456); color: white; padding: 0.5rem 1rem; border-radius: 2rem; font-weight: 500; font-size: 0.85rem;">Meilleure Vente</span>
                            @endif
                        @endif
                    </div>
                    
                    <h1 class="text-balance" style="font-family: 'Playfair Display', serif; font-size: 2.5rem; font-weight: 700; color: #1A1A1A; margin-bottom: 1.5rem; line-height: 1.3;">{{ $product->name }}</h1>
                    
                    <div class="product-price" style="font-size: 2.5rem; font-weight: 700; color: #E67E50; margin-bottom: 1.5rem;">
                        {{ number_format($product->price, 2) }} <span style="font-size: 1.5rem; font-weight: 500;">MAD</span>
                    </div>

                    {{-- Course Details Section --}}
                    @if($product->isCourse())
                        <div class="course-details mb-4" style="background: linear-gradient(135deg, #F3E5F5, #E1BEE7); border-radius: 1rem; padding: 1.5rem; border-left: 4px solid #9C27B0;">
                            <h5 style="font-family: 'Playfair Display', serif; color: #7B1FA2; margin-bottom: 1rem;">
                                <i class="fas fa-graduation-cap me-2"></i>Détails du Cours
                            </h5>
                            <div class="row">
                                @if($product->instructor_name)
                                    <div class="col-md-6 mb-2">
                                        <strong style="color: #6B6B6B;">Instructeur:</strong>
                                        <span style="color: #1A1A1A;">{{ $product->instructor_name }}</span>
                                    </div>
                                @endif
                                @if($product->duration)
                                    <div class="col-md-6 mb-2">
                                        <strong style="color: #6B6B6B;">Durée:</strong>
                                        <span style="color: #1A1A1A;">{{ $product->duration }}</span>
                                    </div>
                                @endif
                                @if($product->level)
                                    <div class="col-md-6 mb-2">
                                        <strong style="color: #6B6B6B;">Niveau:</strong>
                                        <span style="color: #1A1A1A;">{{ ucfirst($product->level) }}</span>
                                    </div>
                                @endif
                                @if($product->total_lessons)
                                    <div class="col-md-6 mb-2">
                                        <strong style="color: #6B6B6B;">Leçons:</strong>
                                        <span style="color: #1A1A1A;">{{ $product->total_lessons }} leçons</span>
                                    </div>
                                @endif
                                @if($product->certificate_available)
                                    <div class="col-12 mb-2">
                                        <strong style="color: #6B6B6B;">Certificat:</strong>
                                        <span class="badge" style="background: linear-gradient(135deg, #4CAF50, #45A049); color: white; padding: 0.25rem 0.75rem; border-radius: 1rem; font-size: 0.8rem;">
                                            <i class="fas fa-award me-1"></i>Certificat Inclus
                                        </span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif
                    
                    <div class="product-description" style="color: #4A4A4A; font-size: 1.05rem; line-height: 1.8; margin-bottom: 2rem; padding: 1.5rem; background: linear-gradient(135deg, #FAF8F5 0%, #FFF8F0 100%); border-radius: 1rem; border-left: 4px solid #E67E50;">
                        {{ $product->description ?? 'Experience premium quality with this carefully crafted product. Designed with attention to detail and built to last, this item combines functionality with style to meet your everyday needs.' }}
                    </div>

                     {{-- Course Product Type --}}
                    @if($product->isCourse())
                        <div class="alert mb-4" style="background: linear-gradient(135deg, #E8F5E9, #C8E6C9); border: none; border-radius: 1rem; padding: 1.5rem; color: #2E7D32;">
                            <i class="fas fa-graduation-cap me-2"></i>
                            <strong>Cours en Ligne :</strong> Accédez immédiatement au cours après votre achat.
                        </div>
                        
                        <div class="course-access-section mb-4">
                            <h5 class="mb-3" style="font-family: 'Playfair Display', serif; font-size: 1.5rem; color: #1A1A1A;">
                                <i class="fas fa-rocket me-2" style="color: #9C27B0;"></i>Accéder au Cours
                            </h5>
                            <div class="p-4" style="background: white; border-radius: 1rem; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08); border: 2px solid #F3E5F5;">
                                <div class="d-flex align-items-center mb-4 pb-4" style="border-bottom: 1px solid #F0F0F0;">
                                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #9C27B0, #7B1FA2); border-radius: 1rem; display: flex; align-items: center; justify-content: center; margin-right: 1.5rem;">
                                        <i class="fas fa-play-circle text-white fs-4"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-1" style="color: #6B6B6B; font-size: 0.9rem; font-weight: 500;">Accès Immédiat</h6>
                                        <p class="mb-0" style="color: #1A1A1A; font-weight: 600; font-size: 1.1rem;">
                                            Commencez à apprendre maintenant
                                        </p>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center">
                                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #2196F3, #1976D2); border-radius: 1rem; display: flex; align-items: center; justify-content: center; margin-right: 1.5rem;">
                                        <i class="fas fa-laptop text-white fs-4"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-1" style="color: #6B6B6B; font-size: 0.9rem; font-weight: 500;">Plateforme</h6>
                                        <p class="mb-0" style="color: #2196F3; font-weight: 700; font-size: 1.1rem;">
                                            Cours en ligne accessible 24h/24
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-3">
                            @if($product->course_link)
                                <a href="{{ $product->course_link }}" 
                                   class="btn btn-lg flex-fill" 
                                   target="_blank"
                                   style="background: linear-gradient(135deg, #9C27B0, #7B1FA2); color: white; border: none; padding: 1rem 2rem; border-radius: 0.75rem; font-weight: 600; font-size: 1.1rem; transition: all 0.3s; box-shadow: 0 4px 12px rgba(156, 39, 176, 0.3);">
                                    <i class="fas fa-play-circle me-2"></i>Commencer le Cours
                                </a>
                            @else
                                <div class="alert alert-warning w-100">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    Le lien du cours n'est pas encore disponible.
                                </div>
                            @endif
                        </div>

                     {{-- Contact Only Products (Properties) --}}
                    @elseif($product->isContactOnly())
                        <div class="alert mb-4" style="background: linear-gradient(135deg, #E3F2FD, #BBDEFB); border: none; border-radius: 1rem; padding: 1.5rem; color: #1565C0;">
                            <i class="fas fa-phone me-2"></i>
                            <strong>Contacter pour Achat :</strong> Ce produit nécessite un contact direct pour les détails d'achat.
                        </div>
                        
                        <div class="contact-section mb-4">
                            <h5 class="mb-3" style="font-family: 'Playfair Display', serif; font-size: 1.5rem; color: #1A1A1A;">
                                <i class="fas fa-handshake me-2" style="color: #E67E50;"></i>Entrer en Contact
                            </h5>
                            <div class="p-4" style="background: white; border-radius: 1rem; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08); border: 2px solid #FFF8F0;">
                                <div class="d-flex align-items-center mb-4 pb-4" style="border-bottom: 1px solid #F0F0F0;">
                                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #4CAF50, #45A049); border-radius: 1rem; display: flex; align-items: center; justify-content: center; margin-right: 1.5rem;">
                                        <i class="fas fa-phone-alt text-white fs-4"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-1" style="color: #6B6B6B; font-size: 0.9rem; font-weight: 500;">Appeler Maintenant</h6>
                                        <a href="tel:{{ $product->contact_phone ?? '+212 714774158' }}" 
                                           style="color: #4CAF50; font-weight: 700; font-size: 1.5rem; text-decoration: none; transition: color 0.3s;">
                                            {{ $product->contact_phone ?? '+212 714774158' }}
                                        </a>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center">
                                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #25D366, #128C7E); border-radius: 1rem; display: flex; align-items: center; justify-content: center; margin-right: 1.5rem;">
                                        <i class="fab fa-whatsapp text-white fs-4"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-1" style="color: #6B6B6B; font-size: 0.9rem; font-weight: 500;">WhatsApp</h6>
                                        <a href="https://wa.me/{{ str_replace(['+', ' ', '-'], '', $product->contact_phone ?? '+212714774158') }}" 
                                           style="color: #25D366; font-weight: 700; font-size: 1.25rem; text-decoration: none; transition: color 0.3s;" 
                                           target="_blank">
                                            Envoyer un Message
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-3">
                            <a href="tel:{{ $product->contact_phone ?? '+212 714774158' }}" 
                               class="btn btn-lg flex-fill" 
                               style="background: linear-gradient(135deg, #4CAF50, #45A049); color: white; border: none; padding: 1rem 2rem; border-radius: 0.75rem; font-weight: 600; font-size: 1.1rem; transition: all 0.3s; box-shadow: 0 4px 12px rgba(76, 175, 80, 0.3);">
                                <i class="fas fa-phone me-2"></i>Appeler Maintenant
                            </a>
                            <a href="https://wa.me/{{ str_replace(['+', ' ', '-'], '', $product->contact_phone ?? '+212714774158') }}" 
                               class="btn btn-lg flex-fill" 
                               target="_blank"
                               style="background: linear-gradient(135deg, #25D366, #128C7E); color: white; border: none; padding: 1rem 2rem; border-radius: 0.75rem; font-weight: 600; font-size: 1.1rem; transition: all 0.3s; box-shadow: 0 4px 12px rgba(37, 211, 102, 0.3);">
                                <i class="fab fa-whatsapp me-2"></i>WhatsApp
                            </a>
                        </div>

                     {{-- Normal Products (Cart-enabled) - ONLY these require authentication --}}
                    @else
                         {{-- Cart-enabled products (cosmetics, electronics, etc.)  --}}
                        @if ($product->quantity > 0)
                            <form action="{{ route('cart.add') }}" method="POST" class="mb-4">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                
                                 {{-- Enhanced quantity selector with modern styling  --}}
                                <div class="row g-3 align-items-end mb-4">
                                    <div class="col-md-4">
                                        <label class="form-label" style="font-weight: 600; color: #2D2D2D; margin-bottom: 0.75rem;">Quantité :</label>
                                        <div class="input-group" style="box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08); border-radius: 0.75rem; overflow: hidden;">
                                            <button type="button" 
                                                    class="btn" 
                                                    onclick="decreaseQuantity()"
                                                    style="background: white; border: 1px solid #E0E0E0; color: #6B6B6B; padding: 0.75rem 1.25rem; transition: all 0.3s;">
                                                <i class="fas fa-minus"></i>
                                            </button>
                                            <input type="number" 
                                                   name="quantity" 
                                                   id="quantity" 
                                                   value="1" 
                                                   min="1"
                                                   max="{{ $product->quantity }}" 
                                                   class="form-control text-center" 
                                                   style="border: 1px solid #E0E0E0; border-left: none; border-right: none; font-weight: 600; font-size: 1.1rem; color: #1A1A1A;">
                                            <button type="button" 
                                                    class="btn" 
                                                    onclick="increaseQuantity()"
                                                    style="background: white; border: 1px solid #E0E0E0; color: #6B6B6B; padding: 0.75rem 1.25rem; transition: all 0.3s;">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        </div>
                                        <small style="color: #6B6B6B; margin-top: 0.5rem; display: block;">{{ $product->quantity }} disponible</small>
                                    </div>
                                </div>
                                
                                 {{-- Enhanced action button - Only requires auth for normal products --}}
                                <div class="d-flex gap-3">
                                    @auth
                                        <button type="submit" 
                                                class="btn btn-lg flex-fill" 
                                                style="background: linear-gradient(135deg, #E67E50, #C97456); color: white; border: none; padding: 1rem 2rem; border-radius: 0.75rem; font-weight: 600; font-size: 1.1rem; transition: all 0.3s; box-shadow: 0 4px 12px rgba(230, 126, 80, 0.3);">
                                            <i class="fas fa-shopping-cart me-2"></i>Ajouter au Panier
                                        </button>
                                    @else
                                        <a href="{{ route('login') }}" 
                                           class="btn btn-lg flex-fill" 
                                           style="background: linear-gradient(135deg, #E67E50, #C97456); color: white; border: none; padding: 1rem 2rem; border-radius: 0.75rem; font-weight: 600; font-size: 1.1rem; transition: all 0.3s; box-shadow: 0 4px 12px rgba(230, 126, 80, 0.3);">
                                            <i class="fas fa-sign-in-alt me-2"></i>Connectez-vous pour Acheter
                                        </a>
                                    @endauth
                                </div>
                            </form>
                        @else
                            <div class="alert" style="background: linear-gradient(135deg, #FFF3E0, #FFE0B2); border: none; border-radius: 1rem; padding: 1.5rem; color: #E65100;">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                Ce produit est actuellement en rupture de stock. Nous vous informerons lorsqu'il sera à nouveau disponible.
                            </div>
                            <button class="btn btn-lg w-100" 
                                    disabled 
                                    style="background: #F0F0F0; color: #9E9E9E; border: none; padding: 1rem 2rem; border-radius: 0.75rem; font-weight: 600; font-size: 1.1rem;">
                                <i class="fas fa-bell me-2"></i>Prévenir quand disponible
                            </button>
                        @endif
                    @endif

                    {{-- Additional Information for All Users --}}
                    <div class="additional-info mt-5">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="info-card" style="background: linear-gradient(135deg, #FAF8F5, #FFF8F0); border-radius: 1rem; padding: 1.5rem; border-left: 4px solid #E67E50;">
                                    <h6 style="font-weight: 600; color: #1A1A1A; margin-bottom: 0.5rem;">
                                        <i class="fas fa-shipping-fast me-2" style="color: #E67E50;"></i>
                                        Livraison Rapide
                                    </h6>
                                    <p class="mb-0" style="color: #6B6B6B; font-size: 0.9rem;">
                                        Livraison express disponible pour tous les produits
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-card" style="background: linear-gradient(135deg, #F0F8FF, #E6F3FF); border-radius: 1rem; padding: 1.5rem; border-left: 4px solid #2196F3;">
                                    <h6 style="font-weight: 600; color: #1A1A1A; margin-bottom: 0.5rem;">
                                        <i class="fas fa-headset me-2" style="color: #2196F3;"></i>
                                        Support 24/7
                                    </h6>
                                    <p class="mb-0" style="color: #6B6B6B; font-size: 0.9rem;">
                                        Notre équipe est disponible pour vous aider
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

     {{-- Enhanced hover effects  --}}
    <style>
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3) !important;
        }
        
        .breadcrumb-item a:hover {
            color: #C97456 !important;
        }
        
        .contact-section a:hover,
        .course-access-section a:hover {
            opacity: 0.8;
        }
        
        /* Specific hover effects for different product types */
        .btn[style*="background: linear-gradient(135deg, #9C27B0"]:hover {
            box-shadow: 0 8px 20px rgba(156, 39, 176, 0.4) !important;
        }
        
        .btn[style*="background: linear-gradient(135deg, #4CAF50"]:hover {
            box-shadow: 0 8px 20px rgba(76, 175, 80, 0.4) !important;
        }
        
        .btn[style*="background: linear-gradient(135deg, #25D366"]:hover {
            box-shadow: 0 8px 20px rgba(37, 211, 102, 0.4) !important;
        }

        .info-card {
            transition: all 0.3s ease;
        }

        .info-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }
    </style>

    <script>
        function increaseQuantity() {
            const input = document.getElementById('quantity');
            const max = parseInt(input.getAttribute('max'));
            const current = parseInt(input.value);
            if (current < max) {
                input.value = current + 1;
            }
        }

        function decreaseQuantity() {
            const input = document.getElementById('quantity');
            const min = parseInt(input.getAttribute('min'));
            const current = parseInt(input.value);
            if (current > min) {
                input.value = current - 1;
            }
        }

        // Smooth scroll for contact buttons
        document.addEventListener('DOMContentLoaded', function() {
            const contactButtons = document.querySelectorAll('a[href^="tel:"], a[href^="https://wa.me/"]');
            contactButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    // Allow the default action (phone call or WhatsApp)
                    // You can add tracking or analytics here if needed
                    console.log('Contact action triggered:', this.href);
                });
            });

            // Course link tracking
            const courseLink = document.querySelector('a[href*="{{ $product->course_link ?? "" }}"]');
            if (courseLink) {
                courseLink.addEventListener('click', function() {
                    console.log('Course access clicked for: {{ $product->name }}');
                    // You can add analytics tracking here
                });
            }
        });
    </script>
@endsection