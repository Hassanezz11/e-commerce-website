@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <!-- Enhanced page header with breadcrumb -->
    <div class="page-header">
        <div class="container">
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-white-50">Accueil</a></li>
                    <li class="breadcrumb-item"><a href="#" class="text-white-50">Catégories</a></li>
                    <li class="breadcrumb-item active text-white" aria-current="page">
                        {{ $category ? $category->name : 'All Products' }}
                    </li>
                </ol>
            </nav>
            <h2 class="mb-2">
                <i class="fas fa-th-large me-3"></i>
                {{ $category ? $category->name . ' Products' : 'All Products' }}
            </h2>
            <p class="mb-0">
                Découvrez notre collection sélectionnée de {{ $category ? strtolower($category->name) : 'amazing' }} articles
            </p>
        </div>
    </div>

    <div class="container">
        <!-- Added filter and sort section -->
        {{-- <div class="row mb-4">
            <div class="col-md-8">
                <div class="d-flex align-items-center gap-3">
                    <!-- Fixed total() method call to work with paginated results -->
                    <span class="text-muted">
                        @if(method_exists($products, 'total'))
                            {{ $products->total() }} products found
                        @else
                            {{ $products->count() }} products found
                        @endif
                    </span>
                    <div class="vr"></div>
                    <div class="d-flex align-items-center gap-2">
                        <label class="text-muted small">Sort by:</label>
                        <!-- Made sort dropdown functional with backend integration -->
                        <form method="GET" action="{{ request()->url() }}" id="sortForm">
                            @foreach(request()->except('sort') as $key => $value)
                                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                            @endforeach
                            <select name="sort" class="form-select form-select-sm" style="width: auto;" onchange="document.getElementById('sortForm').submit()">
                                <option value="featured" {{ request('sort') == 'featured' ? 'selected' : '' }}>Featured</option>
                                <option value="price_low_high" {{ request('sort') == 'price_low_high' ? 'selected' : '' }}>Price: Low to High</option>
                                <option value="price_high_low" {{ request('sort') == 'price_high_low' ? 'selected' : '' }}>Price: High to Low</option>
                                <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest</option>
                            </select>
                        </form>
                    </div>
                </div>
            </div> --}}
            {{-- <div class="col-md-4 text-md-end">
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-outline-secondary active">
                        <i class="fas fa-th"></i>
                    </button>
                    <button type="button" class="btn btn-outline-secondary">
                        <i class="fas fa-list"></i>
                    </button>
                </div>
            </div> --}}
        </div>

        <!-- Enhanced product grid with modern cards -->
        <div class="row g-4">
            @forelse ($products as $product)
                <div class="col-md-6 col-lg-4 col-xl-3">
                    <div class="product-card">
                        @if ($product->image)
                            <div class="position-relative overflow-hidden">
                                <img src="{{ asset($product->image) }}" class="card-img-top" alt="{{ $product->name }}">
                                <!-- Added product badges -->
                                <div class="position-absolute top-0 start-0 p-2">
                                    <span class="badge bg-secondary">nouveau</span>
                                </div>
                                {{-- <div class="position-absolute top-0 end-0 p-2">
                                    <!-- Made heart button functional with AJAX -->
                                    @auth
                                        <button class="btn btn-light btn-sm rounded-circle favorite-btn" 
                                                data-product-id="{{ $product->id }}">
                                            <i class="fas fa-heart {{ $product->isFavoritedBy(auth()->user()) ? 'text-danger' : '' }}"></i>
                                        </button>
                                    @else
                                        <a href="{{ route('login') }}" class="btn btn-light btn-sm rounded-circle">
                                            <i class="fas fa-heart"></i>
                                        </a>
                                    @endauth
                                </div> --}}
                            </div>
                        @else
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 220px;">
                                <i class="fas fa-image text-muted" style="font-size: 3rem; opacity: 0.3;"></i>
                            </div>
                        @endif
                        
                        <div class="card-body">
                            <h5 class="card-title text-balance">{{ $product->name }}</h5>
                            <p class="price">{{ number_format($product->price, 2) }} MAD</p>
                            <p class="card-text">{{ Str::limit($product->description, 80) }}</p>
                            
                            <!-- Enhanced action buttons -->
                            <div class="d-flex gap-2 mt-auto">
                                <a href="{{ route('product.show', $product->id) }}" class="btn btn-primary-modern flex-fill">
                                    <i class="fas fa-eye me-1"></i>Voir les Détails
                                </a>
                                <!-- Made cart button functional -->
                                {{-- @auth
                                    @if(!$product->isContactOnly())
                                        <button class="btn btn-outline-secondary add-to-cart-btn" 
                                                data-product-id="{{ $product->id }}">
                                            <i class="fas fa-shopping-cart"></i>
                                        </button>
                                    @endif
                                @endauth --}}
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <!-- Enhanced empty state -->
                <div class="col-12">
                    <div class="text-center py-5">
                        <div class="mb-4">
                            <i class="fas fa-box-open text-muted" style="font-size: 4rem; opacity: 0.3;"></i>
                        </div>
                        <h4 class="text-muted mb-3">Aucun Produit Trouvé</h4>
                        <p class="text-muted mb-4">Nous n'avons trouvé aucun produit dans cette catégorie pour le moment.</p>
                        <a href="{{ url('/') }}" class="btn btn-primary-modern">
                            <i class="fas fa-home me-2"></i>Parcourir Tous les Produits
                        </a>
                    </div>
                </div>
            @endforelse
        </div>
        
        <!-- Added pagination if needed -->
        @if(method_exists($products, 'hasPages') && $products->hasPages())
            <div class="row mt-5">
                <div class="col-12 d-flex justify-content-center">
                    <!-- Updated pagination to preserve sort parameters -->
                    {{ $products->appends(request()->query())->links() }}
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Added JavaScript for favorites and cart functionality -->
<script>
$(document).ready(function() {
    // Favorites functionality
    $('.favorite-btn').on('click', function() {
        const button = $(this);
        const productId = button.data('product-id');
        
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
                    } else {
                        heartIcon.removeClass('text-danger');
                    }
                }
            },
            error: function() {
                window.location.href = '{{ route("login") }}';
            }
        });
    });

    // Add to cart functionality
    $('.add-to-cart-btn').on('click', function() {
        const button = $(this);
        const productId = button.data('product-id');
        
        $.ajax({
            url: '{{ route("cart.add") }}',
            method: 'POST',
            data: {
                product_id: productId,
                quantity: 1,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    // Show success message
                    const toast = $('<div class="alert alert-success alert-dismissible fade show position-fixed" style="top: 20px; right: 20px; z-index: 9999;">' +
                        '<i class="fas fa-check-circle me-2"></i>Product added to cart!' +
                        '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
                        '</div>');
                    $('body').append(toast);
                    
                    setTimeout(() => {
                        toast.fadeOut();
                    }, 3000);
                }
            }
        });
    });
});
</script>
@endsection
