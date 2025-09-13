@extends('layouts.app')

@section('content')

<!-- Hero Section -->
<section class="hero-about section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 col-12">
                <div class="hero-content">
                    <h1>Bienvenue sur <span class="text-primary">Soukwany</span></h1>
                    <p class="lead">Votre plateforme de confiance pour l'achat et la vente de biens immobiliers et véhicules de qualité.</p>
                    <div class="hero-stats row mt-5">
                        <div class="col-4">
                            <h3>500+</h3>
                            <p>Transactions</p>
                        </div>
                        <div class="col-4">
                            <h3>200+</h3>
                            <p>Propriétés</p>
                        </div>
                        <div class="col-4">
                            <h3>300+</h3>
                            <p>Véhicules</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-12">
                <div class="hero-image">
                    <img src="{{ asset('/images/about-hero.jpg') }}" alt="Eshop - Plateforme immobilière" class="img-fluid rounded shadow">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Us Section -->
<section class="about-us section bg-light">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-12">
                <div class="about-content">
                    <h2>Qui <span class="text-primary">Sommes-Nous</span> ?</h2>
                    <p>Eshop est une plateforme innovante qui révolutionne la manière dont les particuliers et les professionnels achètent et vendent des biens de valeur. Notre mission est de rendre les transactions immobilières et automobiles plus simples, plus transparentes et plus accessibles.</p>
                    <p>Fondée en 2020, notre plateforme connecte acheteurs et vendeurs à travers une expérience utilisateur exceptionnelle et des outils performants pour faciliter chaque étape du processus.</p>
                    <div class="button mt-4">
                        <a href="tel:{{ $product->contact_phone ?? '+212 714774158' }}" class="btn btn-primary btn-lg">Nous Contacter</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-12">
                <div class="about-features">
                    <div class="feature-item d-flex mb-4">
                        <div class="icon-box bg-primary me-4">
                            <i class="fas fa-home fa-2x text-white"></i>
                        </div>
                        <div>
                            <h4>Propriétés Exclusives</h4>
                            <p>Découvrez des maisons et appartements sélectionnés avec soin</p>
                        </div>
                    </div>
                    <div class="feature-item d-flex mb-4">
                        <div class="icon-box bg-secondary me-4">
                            <i class="fas fa-car fa-2x text-white"></i>
                        </div>
                        <div>
                            <h4>Véhicules de Qualité</h4>
                            <p>Des voitures vérifiées et garanties pour votre tranquillité d'esprit</p>
                        </div>
                    </div>
                    <div class="feature-item d-flex mb-4">
                        <div class="icon-box bg-success me-4">
                            <i class="fas fa-map-marked-alt fa-2x text-white"></i>
                        </div>
                        <div>
                            <h4>Terrains Primeurs</h4>
                            <p>Des opportunités foncières dans les zones les plus prometteuses</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="services-section section">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-12">
                <h2>Nos <span class="text-primary">Services</span></h2>
                <p class="lead">Une expérience complète pour vos transactions immobilières et automobiles</p>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-4 col-md-6 col-12 mb-4">
                <div class="service-card card h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="service-icon mb-3">
                            <i class="fas fa-search-dollar fa-3x text-primary"></i>
                        </div>
                        <h4>Estimation Gratuite</h4>
                        <p>Évaluation précise de votre bien par nos experts certifiés</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-12 mb-4">
                <div class="service-card card h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="service-icon mb-3">
                            <i class="fas fa-handshake fa-3x text-primary"></i>
                        </div>
                        <h4>Accompagnement Personnalisé</h4>
                        <p>Un conseiller dédié vous guide tout au long de votre projet</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-12 mb-4">
                <div class="service-card card h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="service-icon mb-3">
                            <i class="fas fa-file-contract fa-3x text-primary"></i>
                        </div>
                        <h4>Gestion des Formalités</h4>
                        <p>Nous nous occupons de toute la paperasse administrative</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section section bg-dark text-white">
    <div class="container">
        <div class="row text-center">
            <div class="col-lg-3 col-md-6 col-12 mb-4">
                <div class="stat-item">
                    <h3 class="display-4 fw-bold">5,000+</h3>
                    <p>Clients Satisfaits</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12 mb-4">
                <div class="stat-item">
                    <h3 class="display-4 fw-bold">750+</h3>
                    <p>Propriétés Vendues</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12 mb-4">
                <div class="stat-item">
                    <h3 class="display-4 fw-bold">1,200+</h3>
                    <p>Véhicules Livrés</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12 mb-4">
                <div class="stat-item">
                    <h3 class="display-4 fw-bold">15+</h3>
                    <p>Pays Desservis</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
{{-- <section class="team-section section">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-12">
                <h2>Notre <span class="text-primary">Équipe</span></h2>
                <p class="lead">Des experts passionnés à votre service</p>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-4 col-md-6 col-12 mb-4">
                <div class="team-card card border-0 shadow-sm">
                    <img src="{{ asset('frontend/images/team1.jpg') }}" class="card-img-top" alt="Directeur Général">
                    <div class="card-body text-center">
                        <h4>Marie Dupont</h4>
                        <p class="text-muted">Directrice Générale</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-12 mb-4">
                <div class="team-card card border-0 shadow-sm">
                    <img src="{{ asset('frontend/images/team2.jpg') }}" class="card-img-top" alt="Expert Immobilier">
                    <div class="card-body text-center">
                        <h4>Pierre Martin</h4>
                        <p class="text-muted">Expert Immobilier</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-12 mb-4">
                <div class="team-card card border-0 shadow-sm">
                    <img src="{{ asset('frontend/images/team3.jpg') }}" class="card-img-top" alt="Responsable Automobile">
                    <div class="card-body text-center">
                        <h4>Sophie Leroy</h4>
                        <p class="text-muted">Responsable Automobile</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section> --}}

<!-- CTA Section -->
<section class="cta-section section bg-primary text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 col-12">
                <h2>Prêt à trouver votre propriété ou véhicule idéal ?</h2>
                <p class="lead mb-0">Rejoignez des milliers de clients satisfaits dès aujourd'hui.</p>
            </div>
            <div class="col-lg-4 col-12 text-lg-end mt-3 mt-lg-0">
                <a href="{{ route('home') }}" class="btn btn-light btn-lg">Voir Notre Service</a>
            </div>
        </div>
    </div>
</section>

<style>
    .section {
        padding: 80px 0;
    }
    
    .hero-about {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        padding: 100px 0;
    }
    
    .hero-content h1 {
        font-size: 3rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
    }
    
    .hero-stats h3 {
        font-weight: 700;
        color: #2c3e50;
    }
    
    .icon-box {
        width: 70px;
        height: 70px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .service-card {
        transition: transform 0.3s ease;
    }
    
    .service-card:hover {
        transform: translateY(-10px);
    }
    
    .stats-section {
        padding: 60px 0;
    }
    
    .stat-item h3 {
        color: #fff;
    }
    
    .team-card {
        transition: transform 0.3s ease;
    }
    
    .team-card:hover {
        transform: translateY(-5px);
    }
    
    .cta-section {
        padding: 60px 0;
    }
    
    .btn-primary {
        background-color: #2c3e50;
        border-color: #2c3e50;
    }
    
    .btn-primary:hover {
        background-color: #1a252f;
        border-color: #1a252f;
    }
    
    .text-primary {
        color: #2c3e50 !important;
    }
</style>

@endsection