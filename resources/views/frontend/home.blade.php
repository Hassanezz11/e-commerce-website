@extends('layouts.app')

@section('content')
 {{-- Full Page Showcase - Redesigned  --}}
<div class="fullpage-showcase">
    <div class="showcase-slides">
         Slide 1 
        <div class="showcase-slide active" data-slide="0">
            <div class="slide-background">
                <img src="/images/car.jpg" alt="Voitures de Luxe">
                <div class="slide-overlay"></div>
            </div>
            <div class="slide-content container">
                <div class="row align-items-center h-100">
                    <div class="col-lg-7">
                        <div class="slide-text">
                            <div class="slide-label">COLLECTION AUTOMOBILE</div>
                            <h1 class="slide-title">
                                Voitures de<br>Qualité Premium
                            </h1>
                            <p class="slide-description">
                                Découvrez notre sélection exceptionnelle de véhicules neufs et d'occasion. 
                                Des voitures de luxe aux modèles économiques, trouvez le véhicule parfait pour vos besoins.
                            </p>
                            <div class="slide-features">
                                <div class="feature-item">
                                    <i class="fas fa-check-circle"></i>
                                    <span>Garantie Qualité</span>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-shield-alt"></i>
                                    <span>Inspection Complète</span>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-handshake"></i>
                                    <span>Service Client Premium</span>
                                </div>
                            </div>
                            <div class="slide-actions">
                                <a href="#featured-products" class="btn-primary-custom">
                                    Explorer la Collection
                                    <i class="fas fa-arrow-right ms-2"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

         {{-- Slide 2  --}}
        <div class="showcase-slide" data-slide="1">
            <div class="slide-background">
                <img src="/images/immob.jpg" alt="Maisons Modernes">
                <div class="slide-overlay"></div>
            </div>
            <div class="slide-content container">
                <div class="row align-items-center h-100">
                    <div class="col-lg-7">
                        <div class="slide-text">
                            <div class="slide-label">IMMOBILIER DE PRESTIGE</div>
                            <h1 class="slide-title">
                                Propriétés<br>d'Exception
                            </h1>
                            <p class="slide-description">
                                Explorez notre portefeuille d'immobilier résidentiel et commercial. 
                                Maisons, appartements, villas - nous avons la propriété idéale pour votre investissement.
                            </p>
                            <div class="slide-features">
                                <div class="feature-item">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span>Emplacements Prime</span>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-key"></i>
                                    <span>Clés en Main</span>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-chart-line"></i>
                                    <span>Investissement Rentable</span>
                                </div>
                            </div>
                            <div class="slide-actions">
                                <a href="#featured-products" class="btn-primary-custom">
                                    Découvrir les Propriétés
                                    <i class="fas fa-arrow-right ms-2"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

         {{-- Slide 3  --}}
        <div class="showcase-slide" data-slide="2">
            <div class="slide-background">
                <img src="/images/land.jpg" alt="Terrains à Vendre">
                <div class="slide-overlay"></div>
            </div>
            <div class="slide-content container">
                <div class="row align-items-center h-100">
                    <div class="col-lg-7">
                        <div class="slide-text">
                            <div class="slide-label">TERRAINS PREMIUM</div>
                            <h1 class="slide-title">
                                Investissez dans<br>l'Avenir
                            </h1>
                            <p class="slide-description">
                                Investissez dans l'avenir avec nos terrains soigneusement sélectionnés. 
                                Parfaits pour la construction résidentielle, commerciale ou agricole.
                            </p>
                            <div class="slide-features">
                                <div class="feature-item">
                                    <i class="fas fa-ruler-combined"></i>
                                    <span>Surfaces Variées</span>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-leaf"></i>
                                    <span>Environnement Naturel</span>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-building"></i>
                                    <span>Potentiel de Développement</span>
                                </div>
                            </div>
                            <div class="slide-actions">
                                <a href="#featured-products" class="btn-primary-custom">
                                    Explorer les Terrains
                                    <i class="fas fa-arrow-right ms-2"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

     {{-- Navigation  --}}
    <button class="showcase-nav prev" onclick="changeSlide(-1)" aria-label="Previous slide">
        <i class="fas fa-chevron-left"></i>
    </button>
    <button class="showcase-nav next" onclick="changeSlide(1)" aria-label="Next slide">
        <i class="fas fa-chevron-right"></i>
    </button>

     {{-- Indicators  --}}
    <div class="showcase-indicators">
        <button class="indicator active" onclick="currentSlide(0)" aria-label="Slide 1"></button>
        <button class="indicator" onclick="currentSlide(1)" aria-label="Slide 2"></button>
        <button class="indicator" onclick="currentSlide(2)" aria-label="Slide 3"></button>
    </div>

     {{-- Scroll Down Indicator  --}}
    <div class="scroll-down" onclick="document.querySelector('.categories-section').scrollIntoView({behavior: 'smooth'})">
        <span class="scroll-text">Découvrir</span>
        <div class="scroll-arrow-container">
            <i class="fas fa-chevron-down scroll-arrow"></i>
        </div>
    </div>
</div>

 {{-- Categories Section  --}}
<section class="categories-section" id="categories">
    <div class="container">
        <div class="section-header text-center">
            <div class="section-label">NOS CATÉGORIES</div>
            <h2 class="section-title">
                Explorez Notre<br>Collection
            </h2>
            <p class="section-subtitle">Découvrez nos différentes catégories de produits premium</p>
        </div>
        <div class="row g-4">
            @foreach ($categories as $category)
            <div class="col-md-6 col-lg-4">
                <a href="{{ route('category.products', $category->slug) }}" class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-{{ $category->icon ?? 'tag' }}"></i>
                    </div>
                    <h5 class="category-title">{{ $category->name }}</h5>
                    <p class="category-description">{{ $category->description ?? 'Découvrez nos produits' }}</p>
                    <div class="category-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

 {{-- Featured Products  --}}
<section class="featured-products" id="featured-products">
    <div class="container">
        <div class="section-header text-center">
            <div class="section-label">SÉLECTION PREMIUM</div>
            <h2 class="section-title">
                Produits en<br>Vedette
            </h2>
            <p class="section-subtitle">Découvrez notre sélection exclusive de produits premium</p>
        </div>
        <div class="row g-4">
            @foreach ($featuredProducts as $product)
            <div class="col-md-6 col-lg-4 col-xl-3">
                <div class="product-card">
                    <div class="product-image">
                        <img src="{{ $product->image_url ?? '/images/placeholder.png' }}" alt="{{ $product->name }}">
                        <div class="product-overlay">
                            <a href="{{ route('product.show', $product->id) }}" class="product-view-btn">
                                <i class="fas fa-eye"></i>
                                <span>Voir Détails</span>
                            </a>
                        </div>
                        @if($product->is_featured)
                        <span class="featured-badge">
                            <i class="fas fa-star"></i>
                        </span>
                        @endif
                    </div>
                    <div class="product-info">
                        <div class="product-category">{{ $product->category->name ?? 'Non catégorisé' }}</div>
                        <h5 class="product-title">{{ $product->name }}</h5>
                        <div class="product-meta">
                            <span class="location">
                                <i class="fas fa-map-marker-alt"></i> {{ $product->location ?? 'Maroc' }}
                            </span>
                        </div>
                        <div class="product-price">
                            <span class="price">{{ number_format($product->price, 0, ',', ' ') }} <span class="currency">MAD</span></span>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-5">
            <a href="{{ route('products.index') }}" class="btn-secondary-custom">
                Voir Tous les Produits
                <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

 {{-- Stats Section  --}}
<section class="stats-section">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3 class="stat-number" data-count="5000">0</h3>
                    <p class="stat-label">Clients Satisfaits</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-home"></i>
                    </div>
                    <h3 class="stat-number" data-count="1200">0</h3>
                    <p class="stat-label">Propriétés Vendues</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-car"></i>
                    </div>
                    <h3 class="stat-number" data-count="800">0</h3>
                    <p class="stat-label">Véhicules Livrés</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-award"></i>
                    </div>
                    <h3 class="stat-number" data-count="5">0</h3>
                    <p class="stat-label">Années d'Expérience</p>
                </div>
            </div>
        </div>
    </div>
</section>

 {{-- Newsletter Section  --}}
<section class="newsletter-section">
    <div class="container">
        <div class="newsletter-content">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="newsletter-text">
                        <div class="section-label light">NEWSLETTER</div>
                        <h3 class="newsletter-title">
                            Restez Informé de<br>Nos Dernières Offres
                        </h3>
                        <p class="newsletter-subtitle">Inscrivez-vous à notre newsletter pour recevoir les meilleures opportunités</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <form class="newsletter-form">
                        <div class="form-group">
                            <input type="email" class="form-control" placeholder="Votre adresse email" required>
                            <button class="btn-submit" type="submit">
                                <span>S'inscrire</span>
                                <i class="fas fa-arrow-right"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    /* Full Page Showcase - Redesigned */
    .fullpage-showcase {
        position: relative;
        height: 100vh;
        overflow: hidden;
        background: var(--charcoal);
    }

    .showcase-slides {
        height: 100%;
        position: relative;
    }

    .showcase-slide {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        visibility: hidden;
        transition: opacity 1.2s cubic-bezier(0.4, 0, 0.2, 1), visibility 1.2s;
    }

    .showcase-slide.active {
        opacity: 1;
        visibility: visible;
    }

    .slide-background {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }

    .slide-background img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        transform: scale(1);
        transition: transform 8s ease-out;
    }

    .showcase-slide.active .slide-background img {
        transform: scale(1.1);
    }

    .slide-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, 
            rgba(26, 26, 26, 0.85) 0%, 
            rgba(230, 126, 80, 0.4) 50%,
            rgba(26, 26, 26, 0.85) 100%
        );
    }

    .slide-content {
        position: relative;
        height: 100%;
        display: flex;
        align-items: center;
        color: white;
        z-index: 2;
    }

    .slide-text {
        max-width: 650px;
        animation: slideTextIn 1s ease-out;
    }

    @keyframes slideTextIn {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .slide-label {
        font-size: 13px;
        font-weight: 600;
        letter-spacing: 3px;
        text-transform: uppercase;
        color: var(--primary-orange);
        margin-bottom: 20px;
        display: inline-block;
    }

    .slide-title {
        font-size: 4.5rem;
        font-weight: 700;
        margin-bottom: 24px;
        font-family: 'Playfair Display', serif;
        line-height: 1.1;
        letter-spacing: -0.03em;
    }

    .slide-description {
        font-size: 1.15rem;
        margin-bottom: 32px;
        line-height: 1.8;
        opacity: 0.95;
        font-weight: 400;
    }

    .slide-features {
        display: flex;
        flex-direction: column;
        gap: 14px;
        margin-bottom: 40px;
    }

    .feature-item {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 1rem;
        font-weight: 500;
    }

    .feature-item i {
        color: var(--primary-orange);
        font-size: 18px;
    }

    .slide-actions {
        display: flex;
        gap: 16px;
        flex-wrap: wrap;
    }

    .btn-primary-custom {
        padding: 18px 36px;
        background: var(--primary-orange);
        color: white;
        border: none;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        font-size: 15px;
        letter-spacing: 0.3px;
        transition: var(--transition-fast);
        display: inline-flex;
        align-items: center;
        box-shadow: 0 8px 24px rgba(230, 126, 80, 0.4);
    }

    .btn-primary-custom:hover {
        background: var(--primary-orange-dark);
        transform: translateY(-3px);
        box-shadow: 0 12px 32px rgba(230, 126, 80, 0.5);
        color: white;
    }

    .btn-secondary-custom {
        padding: 16px 32px;
        background: transparent;
        color: var(--primary-orange);
        border: 2px solid var(--primary-orange);
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        font-size: 15px;
        letter-spacing: 0.3px;
        transition: var(--transition-fast);
        display: inline-flex;
        align-items: center;
    }

    .btn-secondary-custom:hover {
        background: var(--primary-orange);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(230, 126, 80, 0.3);
    }

    /* Navigation Buttons */
    .showcase-nav {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: white;
        width: 56px;
        height: 56px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: var(--transition-fast);
        z-index: 10;
    }

    .showcase-nav:hover {
        background: var(--primary-orange);
        border-color: var(--primary-orange);
        transform: translateY(-50%) scale(1.1);
    }

    .showcase-nav.prev {
        left: 40px;
    }

    .showcase-nav.next {
        right: 40px;
    }

    /* Indicators */
    .showcase-indicators {
        position: absolute;
        bottom: 40px;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        gap: 12px;
        z-index: 10;
    }

    .indicator {
        width: 40px;
        height: 4px;
        border-radius: 2px;
        background: rgba(255, 255, 255, 0.4);
        cursor: pointer;
        transition: var(--transition-fast);
        border: none;
        padding: 0;
    }

    .indicator.active {
        background: var(--primary-orange);
        width: 60px;
    }

    .indicator:hover {
        background: rgba(255, 255, 255, 0.6);
    }

    /* Scroll Down Indicator */
    .scroll-down {
        position: absolute;
        bottom: 40px;
        right: 40px;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
        color: white;
        z-index: 10;
        cursor: pointer;
        transition: var(--transition-fast);
    }

    .scroll-down:hover {
        transform: translateY(4px);
    }

    .scroll-text {
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 2px;
        text-transform: uppercase;
        opacity: 0.8;
    }

    .scroll-arrow-container {
        width: 32px;
        height: 32px;
        border: 2px solid rgba(255, 255, 255, 0.4);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .scroll-arrow {
        animation: scrollBounce 2s infinite;
    }

    @keyframes scrollBounce {
        0%, 100% {
            transform: translateY(0);
        }
        50% {
            transform: translateY(4px);
        }
    }

    /* Categories Section */
    .categories-section {
        padding: 120px 0;
        background: var(--warm-white);
    }

    .section-header {
        margin-bottom: 80px;
    }

    .section-label {
        font-size: 13px;
        font-weight: 600;
        letter-spacing: 3px;
        text-transform: uppercase;
        color: var(--primary-orange);
        margin-bottom: 16px;
    }

    .section-label.light {
        color: white;
    }

    .section-title {
        font-size: 3.5rem;
        font-weight: 700;
        color: var(--text-primary);
        font-family: 'Playfair Display', serif;
        margin-bottom: 20px;
        line-height: 1.2;
    }

    .section-subtitle {
        font-size: 1.15rem;
        color: var(--text-secondary);
        max-width: 600px;
        margin: 0 auto;
        line-height: 1.7;
    }

    .category-card {
        background: white;
        border-radius: 24px;
        padding: 48px 32px;
        text-align: center;
        box-shadow: 0 4px 24px rgba(0, 0, 0, 0.04);
        transition: var(--transition-smooth);
        border: 1px solid var(--border-color);
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-decoration: none;
        position: relative;
        overflow: hidden;
    }

    .category-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--primary-orange), var(--accent-terracotta));
        transform: scaleX(0);
        transition: transform 0.5s ease;
    }

    .category-card:hover {
        transform: translateY(-12px);
        box-shadow: 0 16px 48px rgba(0, 0, 0, 0.12);
        border-color: var(--primary-orange);
    }

    .category-card:hover::before {
        transform: scaleX(1);
    }

    .category-icon {
        width: 90px;
        height: 90px;
        background: linear-gradient(135deg, var(--primary-orange), var(--accent-terracotta));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 28px;
        font-size: 2.2rem;
        color: white;
        transition: var(--transition-bounce);
    }

    .category-card:hover .category-icon {
        transform: scale(1.1) rotate(5deg);
    }

    .category-title {
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 12px;
        color: var(--text-primary);
        font-family: 'Playfair Display', serif;
    }

    .category-description {
        color: var(--text-secondary);
        margin-bottom: 20px;
        flex-grow: 1;
        line-height: 1.6;
    }

    .category-arrow {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: var(--off-white);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary-orange);
        transition: var(--transition-fast);
    }

    .category-card:hover .category-arrow {
        background: var(--primary-orange);
        color: white;
        transform: translateX(4px);
    }

    /* Featured Products */
    .featured-products {
        padding: 120px 0;
        background: var(--cream);
    }

    .product-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 4px 24px rgba(0, 0, 0, 0.04);
        transition: var(--transition-smooth);
        border: 1px solid var(--border-color);
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 16px 48px rgba(0, 0, 0, 0.12);
    }

    .product-image {
        position: relative;
        height: 280px;
        overflow: hidden;
        background: var(--off-white);
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.8s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .product-card:hover .product-image img {
        transform: scale(1.08);
    }

    .product-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(26, 26, 26, 0.7);
        backdrop-filter: blur(4px);
        opacity: 0;
        transition: opacity 0.4s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .product-card:hover .product-overlay {
        opacity: 1;
    }

    .product-view-btn {
        background: white;
        color: var(--text-primary);
        padding: 14px 28px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: var(--transition-fast);
        transform: translateY(10px);
    }

    .product-card:hover .product-view-btn {
        transform: translateY(0);
    }

    .product-view-btn:hover {
        background: var(--primary-orange);
        color: white;
        transform: scale(1.05);
    }

    .featured-badge {
        position: absolute;
        top: 16px;
        right: 16px;
        background: var(--primary-orange);
        color: white;
        width: 44px;
        height: 44px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        box-shadow: 0 4px 16px rgba(230, 126, 80, 0.4);
    }

    .product-info {
        padding: 28px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .product-category {
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: var(--primary-orange);
        margin-bottom: 12px;
    }

    .product-title {
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 12px;
        color: var(--text-primary);
        font-family: 'Playfair Display', serif;
        line-height: 1.3;
    }

    .product-meta {
        margin-bottom: 16px;
        flex-grow: 1;
    }

    .location {
        font-size: 14px;
        color: var(--text-secondary);
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .product-price {
        display: flex;
        align-items: baseline;
        gap: 4px;
        padding-top: 16px;
        border-top: 1px solid var(--border-color);
    }

    .price {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--text-primary);
        font-family: 'Playfair Display', serif;
    }

    .currency {
        font-size: 1rem;
        font-weight: 600;
        color: var(--text-secondary);
    }

    /* Stats Section */
    .stats-section {
        padding: 100px 0;
        background: linear-gradient(135deg, var(--primary-orange), var(--accent-terracotta));
        color: white;
        position: relative;
        overflow: hidden;
    }

    .stats-section::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 500px;
        height: 500px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
    }

    .stats-section::after {
        content: '';
        position: absolute;
        bottom: -50%;
        left: -10%;
        width: 600px;
        height: 600px;
        background: rgba(0, 0, 0, 0.05);
        border-radius: 50%;
    }

    .stat-item {
        padding: 32px 16px;
        text-align: center;
        position: relative;
        z-index: 1;
    }

    .stat-icon {
        font-size: 3.5rem;
        color: white;
        margin-bottom: 20px;
        opacity: 0.9;
    }

    .stat-number {
        font-size: 4rem;
        font-weight: 700;
        margin-bottom: 12px;
        font-family: 'Playfair Display', serif;
    }

    .stat-label {
        font-size: 1.1rem;
        opacity: 0.95;
        font-weight: 500;
    }

    /* Newsletter Section */
    .newsletter-section {
        padding: 100px 0;
        background: var(--charcoal);
        color: white;
    }

    .newsletter-content {
        background: linear-gradient(135deg, var(--dark-gray), var(--charcoal));
        border-radius: 32px;
        padding: 80px 60px;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .newsletter-title {
        font-size: 3rem;
        font-weight: 700;
        margin-bottom: 16px;
        font-family: 'Playfair Display', serif;
        line-height: 1.2;
    }

    .newsletter-subtitle {
        font-size: 1.1rem;
        opacity: 0.9;
        line-height: 1.7;
    }

    .newsletter-form .form-group {
        position: relative;
        display: flex;
        gap: 12px;
    }

    .newsletter-form .form-control {
        flex: 1;
        height: 64px;
        border-radius: 50px;
        border: 2px solid rgba(255, 255, 255, 0.2);
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(10px);
        padding: 0 28px;
        font-size: 16px;
        color: white;
        transition: var(--transition-fast);
    }

    .newsletter-form .form-control::placeholder {
        color: rgba(255, 255, 255, 0.5);
    }

    .newsletter-form .form-control:focus {
        outline: none;
        border-color: var(--primary-orange);
        background: rgba(255, 255, 255, 0.08);
    }

    .newsletter-form .btn-submit {
        height: 64px;
        padding: 0 36px;
        background: var(--primary-orange);
        color: white;
        border: none;
        border-radius: 50px;
        font-weight: 600;
        font-size: 15px;
        letter-spacing: 0.3px;
        transition: var(--transition-fast);
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        box-shadow: 0 8px 24px rgba(230, 126, 80, 0.4);
    }

    .newsletter-form .btn-submit:hover {
        background: var(--primary-orange-dark);
        transform: translateY(-2px);
        box-shadow: 0 12px 32px rgba(230, 126, 80, 0.5);
    }

    /* Responsive Design */
    @media (max-width: 992px) {
        .slide-title {
            font-size: 3.5rem;
        }
        
        .section-title {
            font-size: 2.8rem;
        }
        
        .newsletter-title {
            font-size: 2.5rem;
        }
        
        .newsletter-content {
            padding: 60px 40px;
        }
    }

    @media (max-width: 768px) {
        .slide-title {
            font-size: 2.8rem;
        }
        
        .slide-description {
            font-size: 1rem;
        }
        
        .showcase-nav {
            width: 48px;
            height: 48px;
        }
        
        .showcase-nav.prev {
            left: 20px;
        }
        
        .showcase-nav.next {
            right: 20px;
        }
        
        .section-title {
            font-size: 2.2rem;
        }
        
        .stat-number {
            font-size: 3rem;
        }
        
        .newsletter-title {
            font-size: 2rem;
        }
        
        .newsletter-content {
            padding: 40px 24px;
            border-radius: 24px;
        }
        
        .newsletter-form .form-group {
            flex-direction: column;
        }
        
        .newsletter-form .btn-submit {
            width: 100%;
            justify-content: center;
        }
    }

    @media (max-width: 576px) {
        .slide-title {
            font-size: 2.2rem;
        }
        
        .category-card {
            padding: 36px 24px;
        }
        
        .category-icon {
            width: 70px;
            height: 70px;
            font-size: 1.8rem;
        }
        
        .scroll-down {
            right: 20px;
            bottom: 30px;
        }
    }
</style>

<script>
    // Showcase Slider - Enhanced
    let currentSlideIndex = 0;
    const slides = document.querySelectorAll('.showcase-slide');
    const indicators = document.querySelectorAll('.indicator');
    const totalSlides = slides.length;
    let autoSlideInterval;

    function showSlide(n) {
        slides.forEach(slide => slide.classList.remove('active'));
        indicators.forEach(indicator => indicator.classList.remove('active'));
        
        currentSlideIndex = (n + totalSlides) % totalSlides;
        
        slides[currentSlideIndex].classList.add('active');
        indicators[currentSlideIndex].classList.add('active');
    }

    function changeSlide(n) {
        showSlide(currentSlideIndex + n);
        resetAutoSlide();
    }

    function currentSlide(n) {
        showSlide(n);
        resetAutoSlide();
    }

    function resetAutoSlide() {
        clearInterval(autoSlideInterval);
        startAutoSlide();
    }

    function startAutoSlide() {
        autoSlideInterval = setInterval(() => {
            changeSlide(1);
        }, 6000);
    }

    // Start auto slide
    startAutoSlide();

    // Pause on hover
    document.querySelector('.fullpage-showcase').addEventListener('mouseenter', () => {
        clearInterval(autoSlideInterval);
    });

    document.querySelector('.fullpage-showcase').addEventListener('mouseleave', () => {
        startAutoSlide();
    });

    // Stats Counter Animation
    function animateStats() {
        const statNumbers = document.querySelectorAll('.stat-number');
        
        statNumbers.forEach(stat => {
            const target = parseInt(stat.getAttribute('data-count'));
            const duration = 2500;
            const step = target / (duration / 16);
            let current = 0;
            
            const timer = setInterval(() => {
                current += step;
                if (current >= target) {
                    stat.textContent = target.toLocaleString();
                    clearInterval(timer);
                } else {
                    stat.textContent = Math.floor(current).toLocaleString();
                }
            }, 16);
        });
    }

    // Intersection Observer for stats animation
    const statsSection = document.querySelector('.stats-section');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateStats();
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });

    if (statsSection) {
        observer.observe(statsSection);
    }

    // Newsletter Form Submission
    document.querySelector('.newsletter-form')?.addEventListener('submit', function(e) {
        e.preventDefault();
        const email = this.querySelector('input[type="email"]').value;
        
        const btn = this.querySelector('.btn-submit');
        const originalHTML = btn.innerHTML;
        
        btn.innerHTML = '<span class="loading"></span> <span>Souscription...</span>';
        btn.disabled = true;
        
        setTimeout(() => {
            btn.innerHTML = '<i class="fas fa-check me-2"></i> <span>Inscrit!</span>';
            setTimeout(() => {
                btn.innerHTML = originalHTML;
                btn.disabled = false;
                this.reset();
            }, 2000);
        }, 1500);
    });

    // Smooth scroll for all anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
</script>
@endsection
