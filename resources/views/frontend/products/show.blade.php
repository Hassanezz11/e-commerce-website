@extends('layouts.app')

@section('content')
    <div class="container mt-5">
        <!-- Added breadcrumb navigation -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">Accueil</a></li>
                <li class="breadcrumb-item"><a href="#">Produits</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
            </ol>
        </nav>

        <div class="product-detail-container">
            <div class="row g-5">
                <!-- Enhanced product image section -->
                <div class="col-md-6">
                    <div class="position-relative">
                        <img src="{{ asset($product->image ?? 'images/default.png') }}" 
                             class="img-fluid product-detail-image w-100" 
                             alt="{{ $product->name }}">
                        
                        <!-- Added image gallery thumbnails -->
                        <div class="row g-2 mt-3">
                            <div class="col-3">
                                <img src="{{ asset($product->image ?? 'images/default.png') }}" 
                                     class="img-fluid rounded border" alt="Thumbnail 1">
                            </div>
                            <div class="col-3">
                                <img src="{{ asset($product->image ?? 'images/default.png') }}" 
                                     class="img-fluid rounded border opacity-50" alt="Thumbnail 2">
                            </div>
                            <div class="col-3">
                                <img src="{{ asset($product->image ?? 'images/default.png') }}" 
                                     class="img-fluid rounded border opacity-50" alt="Thumbnail 3">
                            </div>
                            <div class="col-3">
                                <img src="{{ asset($product->image ?? 'images/default.png') }}" 
                                     class="img-fluid rounded border opacity-50" alt="Thumbnail 4">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Enhanced product details section -->
                <div class="col-md-6">
                    @if (session('success'))
                        <div class="alert alert-success-modern mb-4">
                            <i class="fas fa-check-circle"></i>
                            {{ session('success') }}
                        </div>
                    @endif
                    
                    <!-- Added product badges and rating -->
                    <div class="mb-3">
                        <span class="badge bg-success me-2">En Stock</span>
                        <span class="badge bg-primary">Meilleure Vente</span>
                    </div>
                    
                    <h1 class="product-title text-balance">{{ $product->name }}</h1>
                    
                    <!-- Added rating section -->
                    
                    <div class="product-price">{{ number_format($product->price, 2) }} MAD</div>
                    
                    <div class="product-description">
                        {{ $product->description ?? 'Experience premium quality with this carefully crafted product. Designed with attention to detail and built to last, this item combines functionality with style to meet your everyday needs.' }}
                    </div>

                    <!-- Enhanced product features -->
                    {{-- <div class="row g-3 mb-4">
                        <div class="col-6">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-truck text-success me-2"></i>
                                <small class="text-muted">Free Shipping</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-undo text-info me-2"></i>
                                <small class="text-muted">30-Day Returns</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-shield-alt text-warning me-2"></i>
                                <small class="text-muted">2-Year Warranty</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-headset text-primary me-2"></i>
                                <small class="text-muted">24/7 Support</small>
                            </div>
                        </div>
                    </div> --}}

                    @auth
                        <!-- Added conditional logic for different product types -->
                        @if($product->isContactOnly())
                            <!-- Contact-only products (cars, houses, lands) -->
                            <div class="alert alert-info-modern mb-4">
                                <i class="fas fa-phone me-2"></i>
                                <strong>Contacter pour Achat :</strong> Ce {{ $product->product_type }} nécessite un contact direct pour les détails d'achat.
                            </div>
                            
                            <div class="contact-section mb-4">
                                <h5 class="mb-3">
                                    <i class="fas fa-handshake me-2"></i>Entrer en Contact
                                </h5>
                                <div class="contact-card p-4 border rounded">
                                    <div class="d-flex align-items-center mb-3">
                                        <i class="fas fa-phone-alt text-success me-3 fs-4"></i>
                                        <div>
                                            <h6 class="mb-1">Appeler Maintenant</h6>
                                            <a href="tel:{{ $product->contact_phone ?? '+212 714774158' }}" 
                                               class="text-success fw-bold fs-5">
                                                {{ $product->contact_phone ?? '+212 714774158' }}
                                            </a>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-whatsapp text-success me-3 fs-4"></i>
                                        <div>
                                            <h6 class="mb-1">WhatsApp</h6>
                                            <a href="https://wa.me/{{ str_replace(['+', ' ', '-'], '', $product->contact_phone ?? '+212714774158') }}" 
                                               class="text-success fw-bold" target="_blank">
                                                Envoyer un Message
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex gap-3">
                                <a href="tel:{{ $product->contact_phone ?? '+212 714774158' }}" 
                                   class="btn btn-success btn-lg flex-fill">
                                    <i class="fas fa-phone me-2"></i>Appeler Maintenant
                                </a>
                                <button type="button" class="btn btn-outline-modern btn-lg favorite-btn" 
                                        data-product-id="{{ $product->id }}"
                                        data-favorited="{{ $isFavorited ? 'true' : 'false' }}">
                                    <i class="fas fa-heart {{ $isFavorited ? 'text-danger' : '' }}"></i>
                                </button>
                                <button type="button" class="btn btn-outline-modern btn-lg">
                                    <i class="fas fa-share-alt"></i>
                                </button>
                            </div>
                        @else
                            <!-- Cart-enabled products (cosmetics, electronics, etc.) -->
                            @if ($product->quantity > 0)
                                <form action="{{ route('cart.add') }}" method="POST" class="mb-4">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    
                                    <!-- Enhanced quantity selector -->
                                    <div class="row g-3 align-items-end mb-4">
                                        <div class="col-md-4">
                                            <label class="form-label fw-semibold">Quantité :</label>
                                            <div class="input-group">
                                                <button type="button" class="btn btn-outline-secondary" onclick="decreaseQuantity()">
                                                    <i class="fas fa-minus"></i>
                                                </button>
                                                <input type="number" name="quantity" id="quantity" value="1" min="1"
                                                    max="{{ $product->quantity }}" class="form-control-modern text-center">
                                                <button type="button" class="btn btn-outline-secondary" onclick="increaseQuantity()">
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                            </div>
                                            <small class="text-muted">{{ $product->quantity }} disponible</small>
                                        </div>
                                    </div>
                                    
                                    <!-- Enhanced action buttons -->
                                    <div class="d-flex gap-3">
                                        <button type="submit" class="btn btn-primary-modern btn-lg flex-fill">
                                            <i class="fas fa-shopping-cart me-2"></i>Ajouter au Panier
                                        </button>
                                        {{-- <button type="button" class="btn btn-outline-modern btn-lg favorite-btn" 
                                                data-product-id="{{ $product->id }}"
                                                data-favorited="{{ $isFavorited ? 'true' : 'false' }}">
                                            <i class="fas fa-heart {{ $isFavorited ? 'text-danger' : '' }}"></i>
                                        </button>
                                        <button type="button" class="btn btn-outline-modern btn-lg">
                                            <i class="fas fa-share-alt"></i>
                                        </button> --}}
                                    </div>
                                </form>
                            @else
                                <div class="alert alert-warning-modern">
                                    <i class="fas fa-exclamation-triangle"></i>
                                    Ce produit est actuellement en rupture de stock. Nous vous informerons lorsqu'il sera à nouveau disponible.
                                </div>
                                <button class="btn btn-outline-modern btn-lg w-100" disabled>
                                    <i class="fas fa-bell me-2"></i>Prévenir quand disponible
                                </button>
                            @endif
                        @endif
                    @else
                        <div class="alert alert-info-modern">
                            <i class="fas fa-info-circle"></i>
                            Please <a href="{{ route('login') }}" class="fw-semibold">Connectez-vous</a> pour ajouter ce produit à votre panier et profiter d'avantages exclusifs réservés aux membres.
                        <div class="d-flex gap-3">
                            <a href="{{ route('login') }}" class="btn btn-primary-modern btn-lg flex-fill">
                                <i class="fas fa-sign-in-alt me-2"></i>Connectez-vous pour Acheter
                            </a>
                            <a href="{{ route('register') }}" class="btn btn-outline-modern btn-lg flex-fill">
                                <i class="fas fa-user-plus me-2"></i>S'inscrire
                        </div>
                    @endauth
                </div>
            </div>
        </div>
        
        <!-- Added related products section -->
        {{-- <div class="row mt-5">
            <div class="col-12">
                <div class="modern-card">
                    <div class="card-header">
                        <i class="fas fa-thumbs-up me-2"></i>You Might Also Like
                    </div>
                    <div class="card-body">
                        <div class="row g-4">
                            @for($i = 1; $i <= 4; $i++)
                                <div class="col-md-3">
                                    <div class="product-card">
                                        <img src="{{ asset('images/default.png') }}" class="card-img-top" alt="Related Product">
                                        <div class="card-body">
                                            <h6 class="card-title">Related Product {{ $i }}</h6>
                                            <p class="price">{{ number_format(rand(500, 2000), 2) }}MAD</p>
                                            <a href="#" class="btn btn-outline-modern btn-sm w-100">
                                                <i class="fas fa-eye me-1"></i>View
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endfor
                        </div>
                    </div>
                </div>
            </div>
        </div> --}}
    </div>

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

        // Favorites functionality
        $(document).ready(function() {
            $('.favorite-btn').on('click', function() {
                const button = $(this);
                const productId = button.data('product-id');
                const isFavorited = button.data('favorited') === 'true';
                
                $.ajax({
                    url: '{{ route("favorites.toggle") }}',
                    method: 'POST',
                    data: {
                        product_id: productId,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            const heartIcon = button.find('i');
                            if (response.is_favorited) {
                                heartIcon.addClass('text-danger');
                                button.data('favorited', 'true');
                            } else {
                                heartIcon.removeClass('text-danger');
                                button.data('favorited', 'false');
                            }
                            
                            // Show success message
                            const alert = $(`
                                <div class="alert alert-success-modern alert-dismissible fade show" role="alert">
                                    <i class="fas fa-check-circle me-2"></i>${response.message}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            `);
                            $('.container').prepend(alert);
                            
                            setTimeout(() => {
                                alert.fadeOut();
                            }, 3000);
                        }
                    },
                    error: function() {
                        alert('Please login to add favorites');
                    }
                });
            });
        });
    </script>
@endsection
