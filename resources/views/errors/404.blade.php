@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center align-items-center" style="min-height: 60vh;">
        <div class="col-md-8 text-center">
            <div class="card shadow-lg border-0 rounded-4" style="background: var(--warm-white);">
                <div class="card-header rounded-top-4 fw-bold"
                     style="background: linear-gradient(90deg, var(--primary-orange), var(--accent-terracotta)); color: #fff; font-size: 2rem;">
                    <i class="fas fa-exclamation-triangle me-2"></i>404 - Page Not Found
                </div>
                <div class="card-body p-5">
                    <h2 class="mb-4" style="color: var(--primary-orange-dark); font-family: 'Playfair Display', serif;">
                        Oops! Cette page n'existe pas.
                    </h2>
                    <p class="mb-4 text-secondary" style="font-size: 1.2rem;">
                        La page que vous recherchez est introuvable ou a été déplacée.<br>
                        Veuillez vérifier l'URL ou revenir à l'accueil.
                    </p>
                    <a href="{{ url('/') }}" class="btn btn-lg rounded-pill fw-bold"
                       style="background: linear-gradient(90deg, var(--primary-orange), var(--accent-terracotta)); color: #fff; border: none;">
                        <i class="fas fa-home me-2"></i>Retour à l'accueil
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection