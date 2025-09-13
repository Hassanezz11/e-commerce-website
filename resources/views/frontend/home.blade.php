@extends('layouts.app')

@section('content')
<!-- Made showcase full width and moved it outside the container -->
<div class="promotional-carousel mb-5">
    <div class="carousel-container">
        <div class="carousel-slide active" data-slide="0">
            <div class="slide-content">
                <div class="slide-image">
                    <img src="/placeholder.svg?height=400&width=600" alt="Voitures de Luxe">
                    <div class="slide-overlay"></div>
                </div>
                <div class="slide-text">
                    <h2><i class="fas fa-car me-2"></i>Voitures de Qualité</h2>
                    <p>Découvrez notre collection exceptionnelle de véhicules neufs et d'occasion. Des voitures de luxe aux modèles économiques, trouvez le véhicule parfait pour vos besoins.</p>
                    <div class="slide-features">
                        <span><i class="fas fa-check-circle me-1"></i>Garantie Qualité</span>
                        <span><i class="fas fa-shield-alt me-1"></i>Inspection Complète</span>
                        <span><i class="fas fa-handshake me-1"></i>Service Client</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="carousel-slide" data-slide="1">
            <div class="slide-content">
                <div class="slide-image">
                    <img src="/placeholder.svg?height=400&width=600" alt="Maisons Modernes">
                    <div class="slide-overlay"></div>
                </div>
                <div class="slide-text">
                    <h2><i class="fas fa-home me-2"></i>Immobilier Premium</h2>
                    <p>Explorez notre portefeuille d'immobilier résidentiel et commercial. Maisons, appartements, villas - nous avons la propriété idéale pour votre investissement.</p>
                    <div class="slide-features">
                        <span><i class="fas fa-map-marker-alt me-1"></i>Emplacements Prime</span>
                        <span><i class="fas fa-key me-1"></i>Clés en Main</span>
                        <span><i class="fas fa-chart-line me-1"></i>Bon Investissement</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="carousel-slide" data-slide="2">
            <div class="slide-content">
                <div class="slide-image">
                    <img src="/placeholder.svg?height=400&width=600" alt="Terrains à Vendre">
                    <div class="slide-overlay"></div>
                </div>
                <div class="slide-text">
                    <h2><i class="fas fa-mountain me-2"></i>Terrains d'Exception</h2>
                    <p>Investissez dans l'avenir avec nos terrains soigneusement sélectionnés. Parfaits pour la construction résidentielle, commerciale ou agricole.</p>
                    <div class="slide-features">
                        <span><i class="fas fa-ruler-combined me-1"></i>Surfaces Variées</span>
                        <span><i class="fas fa-leaf me-1"></i>Environnement Naturel</span>
                        <span><i class="fas fa-building me-1"></i>Potentiel de Développement</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Navigation arrows -->
        <button class="carousel-nav prev" onclick="changeSlide(-1)">
            <i class="fas fa-chevron-left"></i>
        </button>
        <button class="carousel-nav next" onclick="changeSlide(1)">
            <i class="fas fa-chevron-right"></i>
        </button>

        <!-- Dot indicators -->
        <div class="carousel-dots">
            <span class="dot active" onclick="currentSlide(1)"></span>
            <span class="dot" onclick="currentSlide(2)"></span>
            <span class="dot" onclick="currentSlide(3)"></span>
        </div>
    </div>
</div>

<div class="container mt-4">
    <div class="row g-4">
        <!-- Updated existing sidebar styling to be smaller and blend with new design -->
        <div class="col-md-3">
            <div class="sidebar-enhanced-compact">
                @include('frontend.partials.sidebar', ['categories' => \App\Models\Category::all()])
            </div>
        </div>

        <div class="col-md-9">
            <!-- Removed extra hero banner to simplify layout -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="d-flex align-items-center gap-3">
                    <h5 class="mb-0 fw-semibold">
                        <i class="fas fa-fire text-danger me-2"></i>
                        Produits en Vedette
                    </h5>
                    <span class="badge bg-primary">{{ $featuredProducts->count() }} articles</span>
                </div>
            </div>
            
            <div class="row g-4">
                @forelse ($featuredProducts as $product)
                    <div class="col-md-6 col-lg-4">
                        <div class="product-card">
                            @if ($product->image)
                                <div class="position-relative overflow-hidden">
                                    <img src="{{ asset($product->image) }}" class="card-img-top" alt="{{ $product->name }}">
                                    <div class="position-absolute top-0 start-0 p-2">
                                        <span class="badge bg-warning text-dark">
                                            <i class="fas fa-star me-1"></i>En Vedette
                                        </span>
                                    </div>
                                </div>
                            @else
                                <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                    <div class="text-center text-muted">
                                        <i class="fas fa-image mb-2" style="font-size: 2rem;"></i>
                                        <p class="small mb-0">Aucune Image Disponible</p>
                                    </div>
                                </div>
                            @endif
                            
                            <div class="card-body">
                                <h5 class="card-title text-balance">{{ $product->name }}</h5>
                                <p class="price">{{ number_format($product->price, 2) }} MAD</p>
                                <p class="card-text">{{ Str::limit($product->description, 60) }}</p>
                                
                                <div class="d-flex gap-2 mt-auto">
                                    <a href="{{ route('product.show', $product->id) }}" class="btn btn-primary flex-fill">
                                        <i class="fas fa-eye me-1"></i>Voir les Détails
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="text-center py-5">
                            <div class="mb-4">
                                <i class="fas fa-box-open text-muted" style="font-size: 5rem; opacity: 0.2;"></i>
                            </div>
                            <h3 class="text-muted mb-3">Aucun Produit en Vedette Disponible</h3>
                            <p class="text-muted mb-4">Nous travaillons à ajouter des produits exceptionnels à notre collection en vedette. Revenez bientôt !</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Updated carousel styles to use gray colors and full width -->
<style>
.promotional-carousel {
    position: relative;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(0,0,0,0.15);
    background: linear-gradient(135deg, #6b7280, #4b5563);
    margin-bottom: 0;
    width: 100%;
}

.carousel-container {
    position: relative;
    height: 450px;
    overflow: hidden;
}

.carousel-slide {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    transform: translateX(100%);
    transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
}

.carousel-slide.active {
    opacity: 1;
    transform: translateX(0);
}

.carousel-slide.prev {
    transform: translateX(-100%);
}

.slide-content {
    display: flex;
    height: 100%;
    align-items: center;
}

.slide-image {
    flex: 1;
    height: 100%;
    position: relative;
    overflow: hidden;
}

.slide-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.8s ease;
}

.carousel-slide.active .slide-image img {
    transform: scale(1.05);
}

.slide-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(107, 114, 128, 0.85), rgba(75, 85, 99, 0.75));
}

.slide-text {
    flex: 1;
    padding: 40px;
    color: white;
    position: relative;
    z-index: 2;
}

.slide-text h2 {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 20px;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    animation: slideInUp 0.8s ease 0.3s both;
}

.slide-text p {
    font-size: 1.1rem;
    line-height: 1.7;
    margin-bottom: 25px;
    opacity: 0.95;
    animation: slideInUp 0.8s ease 0.5s both;
}

.slide-features {
    display: flex;
    flex-direction: column;
    gap: 10px;
    animation: slideInUp 0.8s ease 0.7s both;
}

.slide-features span {
    display: flex;
    align-items: center;
    font-weight: 500;
    color: #f3f4f6;
    font-size: 0.95rem;
}

.carousel-nav {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(255,255,255,0.15);
    border: 2px solid rgba(255,255,255,0.2);
    color: white;
    width: 50px;
    height: 50px;
    border-radius: 50%;
    font-size: 18px;
    cursor: pointer;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
    z-index: 10;
}

.carousel-nav:hover {
    background: rgba(255,255,255,0.25);
    border-color: rgba(255,255,255,0.4);
    transform: translateY(-50%) scale(1.1);
}

.carousel-nav.prev {
    left: 20px;
}

.carousel-nav.next {
    right: 20px;
}

.carousel-dots {
    position: absolute;
    bottom: 20px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    gap: 12px;
    z-index: 10;
}

.dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: rgba(255,255,255,0.3);
    cursor: pointer;
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.dot.active {
    background: #f3f4f6;
    border-color: rgba(255,255,255,0.5);
    transform: scale(1.2);
}

.dot:hover {
    background: rgba(255,255,255,0.6);
}

@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Updated sidebar styling to be more compact and blend with new design */
.sidebar-enhanced-compact {
    background: linear-gradient(135deg, #f8fafc, #e2e8f0);
    border-radius: 12px;
    padding: 15px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.06);
    font-size: 0.9rem;
}

.sidebar-enhanced-compact .list-group-item {
    border: none;
    background: transparent;
    padding: 8px 12px;
    border-radius: 8px;
    margin-bottom: 4px;
    transition: all 0.3s ease;
}

.sidebar-enhanced-compact .list-group-item:hover {
    background: rgba(107, 114, 128, 0.1);
    transform: translateX(5px);
}

.sidebar-enhanced-compact .list-group-item i {
    color: #6b7280;
    margin-right: 8px;
}

/* Responsive design */
@media (max-width: 768px) {
    .carousel-container {
        height: 400px; /* Increased height for better mobile viewing */
    }
    
    .slide-content {
        flex-direction: column;
    }
    
    .slide-image {
        height: 50%; /* Better balance between image and text */
    }
    
    .slide-text {
        padding: 15px 20px; /* Optimized padding */
        height: 50%;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    
    .slide-text h2 {
        font-size: 1.6rem; /* Slightly larger for readability */
        margin-bottom: 8px;
        line-height: 1.3;
    }
    
    .slide-text p {
        font-size: 0.9rem;
        margin-bottom: 12px;
        line-height: 1.5;
    }
    
    .slide-features {
        flex-direction: row;
        flex-wrap: wrap;
        gap: 6px;
        justify-content: center; /* Center align features */
    }
    
    .slide-features span {
        font-size: 0.75rem;
        background: rgba(255,255,255,0.1);
        padding: 4px 8px;
        border-radius: 12px;
        backdrop-filter: blur(5px);
    }
    
    .carousel-nav {
        width: 35px;
        height: 35px;
        font-size: 12px;
    }
    
    .carousel-nav.prev {
        left: 10px;
    }
    
    .carousel-nav.next {
        right: 10px;
    }
    
    .carousel-dots {
        bottom: 15px;
        gap: 8px;
    }
    
    .dot {
        width: 10px;
        height: 10px;
    }
    
    /* Better sidebar responsiveness */
    .sidebar-enhanced-compact {
        margin-bottom: 20px;
        padding: 12px;
    }
}

@media (max-width: 576px) {
    .carousel-container {
        height: 350px; /* Optimized for small screens */
    }
    
    .slide-text {
        padding: 12px 15px;
        display: flex
        justify-content: center;
    }
    
    .slide-text h2 {
        font-size: 1.4rem;
        margin-bottom: 6px;
    }
    
    .slide-text p {
        font-size: 0.8rem;
        margin-bottom: 10px;
        display: -webkit-box;
        -webkit-line-clamp: 2; /* Limit to 2 lines on very small screens */
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .slide-features span {
        font-size: 0.7rem;
        padding: 3px 6px;
    }
    
    .carousel-nav {
        width: 30px;
        height: 30px;
        font-size: 10px;
    }
    
    .carousel-nav.prev {
        left: 5px;
    }
    
    .carousel-nav.next {
        right: 5px;
    }
    
    .carousel-dots {
        bottom: 10px;
        gap: 6px;
    }
    
    .dot {
        width: 8px;
        height: 8px;
    }
}

/* Added extra small screen support */
@media (max-width: 400px) {
    .carousel-container {
        height: 300px;
    }
    
    .slide-text h2 {
        font-size: 1.2rem;
    }
    
    .slide-text p {
        font-size: 0.75rem;
        -webkit-line-clamp: 1; /* Single line for very small screens */
    }
    
    .slide-features {
        gap: 4px;
    }
    
    .slide-features span {
        font-size: 0.65rem;
        padding: 2px 4px;
    }
}

/* Added touch-friendly interactions */
@media (hover: none) and (pointer: coarse) {
    .carousel-nav {
        background: rgba(255,255,255,0.25);
        border-color: rgba(255,255,255,0.4);
    }
    
    .dot {
        width: 14px;
        height: 14px;
    }
    
    .slide-features span {
        padding: 6px 10px;
    }
}
</style>

<script>
let currentSlideIndex = 0;
const slides = document.querySelectorAll('.carousel-slide');
const dots = document.querySelectorAll('.dot');
let autoSlideInterval;

function showSlide(index) {
    slides.forEach((slide, i) => {
        slide.classList.remove('active', 'prev');
        if (i === index) {
            slide.classList.add('active');
        } else if (i < index) {
            slide.classList.add('prev');
        }
    });
    
    dots.forEach((dot, i) => {
        dot.classList.toggle('active', i === index);
    });
}

function changeSlide(direction) {
    currentSlideIndex += direction;
    if (currentSlideIndex >= slides.length) {
        currentSlideIndex = 0;
    } else if (currentSlideIndex < 0) {
        currentSlideIndex = slides.length - 1;
    }
    showSlide(currentSlideIndex);
}

function currentSlide(index) {
    currentSlideIndex = index - 1;
    showSlide(currentSlideIndex);
}

function startAutoSlide() {
    autoSlideInterval = setInterval(() => {
        changeSlide(1);
    }, 5000);
}

function stopAutoSlide() {
    clearInterval(autoSlideInterval);
}

// Initialize carousel
document.addEventListener('DOMContentLoaded', function() {
    showSlide(0);
    startAutoSlide();
    
    // Pause auto-slide on hover
    const carousel = document.querySelector('.promotional-carousel');
    if (carousel) {
        carousel.addEventListener('mouseenter', stopAutoSlide);
        carousel.addEventListener('mouseleave', startAutoSlide);
    }
});
</script>
@endsection
