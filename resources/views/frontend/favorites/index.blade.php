@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="text-balance">
                    <i class="fas fa-heart text-danger me-2"></i>My Favorites
                </h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item active">Favorites</li>
                    </ol>
                </nav>
            </div>

            @if($favorites->count() > 0)
                <div class="row g-4">
                    @foreach($favorites as $favorite)
                        <div class="col-md-4 col-lg-3">
                            <div class="product-card h-100">
                                <div class="position-relative">
                                    <img src="{{ asset($favorite->product->image ?? 'images/default.png') }}" 
                                         class="card-img-top" alt="{{ $favorite->product->name }}">
                                    
                                    @if($favorite->product->isContactOnly())
                                        <span class="badge bg-info position-absolute top-0 end-0 m-2">
                                            Contact Only
                                        </span>
                                    @else
                                        <span class="badge bg-success position-absolute top-0 end-0 m-2">
                                            Add to Cart
                                        </span>
                                    @endif
                                </div>
                                
                                <div class="card-body d-flex flex-column">
                                    <h6 class="card-title text-balance">{{ $favorite->product->name }}</h6>
                                    <p class="price mb-3">{{ number_format($favorite->product->price, 2) }} MAD</p>
                                    
                                    <div class="mt-auto">
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('product.show', $favorite->product->id) }}" 
                                               class="btn btn-outline-modern btn-sm flex-fill">
                                                <i class="fas fa-eye me-1"></i>View
                                            </a>
                                            <button class="btn btn-outline-danger btn-sm favorite-btn" 
                                                    data-product-id="{{ $favorite->product->id }}"
                                                    data-favorited="true">
                                                <i class="fas fa-heart text-danger"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                @if(method_exists($favorites, 'hasPages') && $favorites->hasPages())
                    <div class="d-flex justify-content-center mt-5">
                        {{ $favorites->links() }}
                    </div>
                @endif
            @else
                <div class="text-center py-5">
                    <div class="empty-state">
                        <i class="fas fa-heart-broken text-muted mb-3" style="font-size: 4rem;"></i>
                        <h4 class="text-muted mb-3">No Favorites Yet</h4>
                        <p class="text-muted mb-4">Start adding products to your favorites to see them here!</p>
                        <a href="{{ url('/') }}" class="btn btn-primary-modern">
                            <i class="fas fa-shopping-bag me-2"></i>Browse Products
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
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
                    // Remove the product card from favorites page
                    button.closest('.col-md-4').fadeOut(300, function() {
                        $(this).remove();
                        
                        // Check if no favorites left
                        if ($('.product-card').length === 0) {
                            location.reload();
                        }
                    });
                }
            }
        });
    });
});
</script>
@endsection
