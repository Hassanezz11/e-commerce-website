@extends('layouts.app')

@section('content')
<div class="container mt-4">
        
    <div class="page-header" style="background: linear-gradient(135deg, #E67E50 0%, #C97456 100%); padding: 4rem 0; margin: -2rem -15px 3rem; border-radius: 0 0 2rem 2rem; box-shadow: 0 10px 40px rgba(230, 126, 80, 0.2);">
        <div class="container">
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb mb-0" style="background: transparent;">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}" style="color: rgba(255, 255, 255, 0.8); text-decoration: none; transition: color 0.3s;">Accueil</a></li>
                    <li class="breadcrumb-item"><a href="#" style="color: rgba(255, 255, 255, 0.8); text-decoration: none;">Catégories</a></li>
                    <li class="breadcrumb-item active" style="color: white;" aria-current="page">
                        {{ $category ? $category->name : 'Tous les Produits' }}
                    </li>
                </ol>
            </nav>
            <h2 class="mb-2" style="color: white; font-family: 'Playfair Display', serif; font-size: 2.5rem; font-weight: 700;">
                <i class="fas fa-th-large me-3"></i>
                {{ $category ? $category->name : 'Tous les Produits' }}
            </h2>
            <p class="mb-0" style="color: rgba(255, 255, 255, 0.9); font-size: 1.1rem;">
                Découvrez notre collection sélectionnée de {{ $category ? strtolower($category->name) : 'produits exceptionnels' }}
            </p>  
        </div>
    </div>

    <div class="container">
         {{-- Enhanced product grid with modern cards  --}}
        <div class="row g-4">
            @forelse ($products as $product)
                <div class="col-md-6 col-lg-4 col-xl-3">
                    <div class="product-card" style="background: white; border-radius: 1rem; overflow: hidden; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08); transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); border: none; height: 100%; display: flex; flex-direction: column;">
                        @if ($product->image)
                            <div class="position-relative overflow-hidden" style="height: 280px;">
                                <img src="{{ asset($product->image) }}" 
                                     class="card-img-top" 
                                     alt="{{ $product->name }}"
                                     style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);">
                                 {{-- Added elegant product badge  --}}
                                <div class="position-absolute top-0 start-0 p-3">
                                    <span class="badge" style="background: linear-gradient(135deg, #E67E50, #C97456); color: white; padding: 0.5rem 1rem; border-radius: 2rem; font-weight: 500; font-size: 0.75rem; letter-spacing: 0.5px; box-shadow: 0 4px 12px rgba(230, 126, 80, 0.3);">Nouveau</span>
                                </div>
                            </div>
                        @else
                            <div class="card-img-top d-flex align-items-center justify-content-center" style="height: 280px; background: linear-gradient(135deg, #FAF8F5 0%, #FFF8F0 100%);">
                                <i class="fas fa-image" style="font-size: 3rem; color: #D4C5B9; opacity: 0.4;"></i>
                            </div>
                        @endif
                        
                        <div class="card-body" style="padding: 1.5rem; flex-grow: 1; display: flex; flex-direction: column;">
                            <h5 class="card-title text-balance" style="font-family: 'Playfair Display', serif; font-size: 1.25rem; font-weight: 600; color: #1A1A1A; margin-bottom: 0.75rem; line-height: 1.4;">{{ $product->name }}</h5>
                            <p class="price" style="font-size: 1.5rem; font-weight: 700; color: #E67E50; margin-bottom: 1rem;">{{ number_format($product->price, 2) }} <span style="font-size: 1rem; font-weight: 500;">MAD</span></p>
                            <p class="card-text" style="color: #6B6B6B; font-size: 0.95rem; line-height: 1.6; margin-bottom: 1.5rem; flex-grow: 1;">{{ Str::limit($product->description, 80) }}</p>
                            
                             {{-- Enhanced action button with modern styling  --}}
                            <div class="d-flex gap-2 mt-auto">
                                <a href="{{ route('product.show', $product->id) }}" 
                                   class="btn flex-fill" 
                                   style="background: linear-gradient(135deg, #E67E50, #C97456); color: white; border: none; padding: 0.875rem 1.5rem; border-radius: 0.75rem; font-weight: 600; font-size: 0.95rem; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); box-shadow: 0 4px 12px rgba(230, 126, 80, 0.25);">
                                    <i class="fas fa-eye me-2"></i>Voir Détails
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                 {{-- Enhanced empty state with elegant design  --}}
                <div class="col-12">
                    <div class="text-center py-5" style="background: linear-gradient(135deg, #FAF8F5 0%, #FFF8F0 100%); border-radius: 1.5rem; padding: 4rem 2rem !important;">
                        <div class="mb-4">
                            <i class="fas fa-box-open" style="font-size: 5rem; color: #D4C5B9; opacity: 0.4;"></i>
                        </div>
                        <h4 class="mb-3" style="font-family: 'Playfair Display', serif; color: #2D2D2D; font-size: 1.75rem;">Aucun Produit Trouvé</h4>
                        <p class="mb-4" style="color: #6B6B6B; font-size: 1.1rem;">Nous n'avons trouvé aucun produit dans cette catégorie pour le moment.</p>
                        <a href="{{ url('/') }}" 
                           class="btn" 
                           style="background: linear-gradient(135deg, #E67E50, #C97456); color: white; border: none; padding: 1rem 2rem; border-radius: 0.75rem; font-weight: 600; font-size: 1rem; transition: all 0.3s; box-shadow: 0 4px 12px rgba(230, 126, 80, 0.25);">
                            <i class="fas fa-home me-2"></i>Parcourir Tous les Produits
                        </a>
                    </div>
                </div>
            @endforelse
        </div>
        
         {{-- Enhanced pagination styling  --}}
        @if(method_exists($products, 'hasPages') && $products->hasPages())
            <div class="row mt-5">
                <div class="col-12 d-flex justify-content-center">
                    <div style="background: white; padding: 1rem 2rem; border-radius: 1rem; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);">
                        {{ $products->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

 {{-- Added hover effects with inline styles  --}}
<style>
    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15) !important;
    }
    
    .product-card:hover img {
        transform: scale(1.08);
    }
    
    .product-card .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(230, 126, 80, 0.4) !important;
    }
        
    /* ...existing CSS... */
    .page-header {
        background: linear-gradient(135deg, var(--charcoal) 0%, var(--dark-gray) 100%);
        color: white;
        padding: 80px 0 60px;
        position: relative;
        overflow: hidden;
    }
    .page-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Ccircle cx='30' cy='30' r='2'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    }
    .header-content {
        position: relative;
        z-index: 2;
        text-align: center;
    }
    .page-title {
        font-size: 3.5rem;
        font-weight: 700;
        margin-bottom: 16px;
        font-family: 'Playfair Display', serif;
        background: linear-gradient(135deg, #fff 0%, #E67E50 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .page-subtitle {
        font-size: 1.2rem;
        opacity: 0.9;
        margin-bottom: 24px;
        font-weight: 300;
    }
    .breadcrumb {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        font-size: 0.9rem;
    }
    .breadcrumb-link {
        color: var(--primary-orange);
        text-decoration: none;
        transition: var(--transition-fast);
    }
    .breadcrumb-link:hover {
        color: white;
    }
    .breadcrumb-separator {
        opacity: 0.6;
    }
    .breadcrumb-current {
        opacity: 0.8;
    }
</style>

@endsection
