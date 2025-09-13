@extends('layouts.app')

@section('content')
<div class="checkout-container">
    <div class="container py-5">
        <!-- En-tête -->
        <div class="checkout-header text-center mb-5">
            <h1><i class="fas fa-lock me-2"></i>Paiement Sécurisé</h1>
            <p class="mb-0">Finalisez votre commande en toute confiance</p>
        </div>
        
        <!-- Barre de progression -->
        <div class="step-progress mb-5">
            <div class="step">
                <div class="step-number">1</div>
                <div class="step-text">Panier</div>
            </div>
            <div class="step">
                <div class="step-number">2</div>
                <div class="step-text">Livraison</div>
            </div>
            <div class="step active">
                <div class="step-number">3</div>
                <div class="step-text">Paiement</div>
            </div>
        </div>
        
        <form method="POST" action="{{ route('checkout.place') }}">
            @csrf
            <div class="row">
                <!-- Adresse de livraison -->
                <div class="col-lg-7">
                    <div class="checkout-card mb-4">
                        <div class="checkout-card-header">
                            <i class="fas fa-truck me-2"></i>Adresse de Livraison
                        </div>
                        <div class="checkout-card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Prénom</label>
                                    <input type="text" name="first_name" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nom</label>
                                    <input type="text" name="last_name" class="form-control" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Adresse</label>
                                <input type="text" name="line1" class="form-control" placeholder="Numéro et nom de rue" required>
                            </div>
                            <div class="mb-3">
                                <input type="text" name="line2" class="form-control" placeholder="Complément d'adresse (optionnel)">
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Ville</label>
                                    <input type="text" name="city" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Code Postal</label>
                                    <input type="text" name="zip" class="form-control" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Téléphone</label>
                                    <input type="tel" name="phone" class="form-control" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Méthode de paiement -->
                    <div class="checkout-card">
                        <div class="checkout-card-header">
                            <i class="fas fa-credit-card me-2"></i>Méthode de Paiement
                        </div>
                        <div class="checkout-card-body">
                            <div class="payment-methods">
                                <div class="payment-method active">
                                    <i class="fab fa-cc-visa"></i>
                                    <div>Carte Bancaire</div>
                                </div>
                                <div class="payment-method">
                                    <i class="fab fa-paypal"></i>
                                    <div>PayPal</div>
                                </div>
                                <div class="payment-method">
                                    <i class="fas fa-money-bill-wave"></i>
                                    <div>Paiement à la livraison</div>
                                </div>
                            </div>
                            
                            <div class="mt-4">
                                <div class="mb-3">
                                    <label class="form-label">Titulaire de la carte</label>
                                    <input type="text" class="form-control" placeholder="Nom comme sur la carte">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Numéro de carte</label>
                                    <input type="text" class="form-control" placeholder="1234 5678 9012 3456">
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Date d'expiration</label>
                                        <input type="text" class="form-control" placeholder="MM/AA">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">CVV</label>
                                        <input type="text" class="form-control" placeholder="123">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="secure-notice">
                                <i class="fas fa-lock"></i>Vos informations de paiement sont cryptées et sécurisées
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Récapitulatif de commande -->
                <div class="col-lg-5">
                    <div class="checkout-card sticky-top" style="top: 20px;">
                        <div class="checkout-card-header">
                            <i class="fas fa-receipt me-2"></i>Récapitulatif de la Commande
                        </div>
                        <div class="checkout-card-body">
                            <h6 class="mb-3">Articles ({{ $cartItems->count() }})</h6>
                            
                            @php $total = 0; @endphp
                            @foreach($cartItems as $item)
                                <div class="order-summary-item">
                                    <div>
                                        <span class="d-block fw-medium">{{ $item->product->name }}</span>
                                        <small class="text-muted">Quantité: {{ $item->quantity }}</small>
                                    </div>
                                    <div class="fw-medium">{{ number_format($item->product->price * $item->quantity, 2) }} MAD</div>
                                </div>
                                @php $total += $item->product->price * $item->quantity; @endphp
                            @endforeach
                            
                            <div class="order-summary-item">
                                <div>Livraison</div>
                                <div class="text-success">Gratuite</div>
                            </div>
                            
                            <div class="order-total">
                                <div>Total</div>
                                <div>{{ number_format($total, 2) }} MAD</div>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-check-circle me-2"></i>Confirmer la Commande
                                </button>
                            </div>
                            
                            <div class="mt-3 text-center">
                                <small class="text-muted">
                                    En confirmant votre commande, vous acceptez nos 
                                    <a href="#" class="text-orange">Conditions Générales de Vente</a>
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<style>
    :root {
        --orange: #FF7F00;
        --orange-light: #FFE5CC;
        --orange-dark: #E67200;
        --light-bg: #f8f9fa;
    }
    
    .checkout-container {
        min-height: 100vh;
        background-color: var(--light-bg);
    }
    
    .checkout-header {
        background: linear-gradient(135deg, var(--orange) 0%, var(--orange-dark) 100%);
        color: white;
        border-radius: 12px;
        padding: 1.5rem;
    }
    
    .checkout-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        overflow: hidden;
    }
    
    .checkout-card-header {
        background-color: var(--orange-light);
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #eee;
        font-weight: 600;
        color: var(--orange-dark);
    }
    
    .checkout-card-body {
        padding: 1.5rem;
    }
    
    .form-label {
        font-weight: 500;
        margin-bottom: 0.5rem;
        color: #495057;
    }
    
    .form-control {
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 0.75rem 1rem;
        transition: all 0.3s;
    }
    
    .form-control:focus {
        border-color: var(--orange);
        box-shadow: 0 0 0 0.25rem rgba(255, 127, 0, 0.25);
    }
    
    .order-summary-item {
        display: flex;
        justify-content: space-between;
        padding: 0.75rem 0;
        border-bottom: 1px solid #eee;
    }
    
    .order-total {
        display: flex;
        justify-content: space-between;
        padding: 1rem 0;
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--orange-dark);
        border-top: 2px solid #eee;
        margin-top: 1rem;
    }
    
    .btn-primary {
        background-color: var(--orange);
        border-color: var(--orange);
        padding: 0.75rem 2rem;
        font-weight: 600;
        border-radius: 8px;
        transition: all 0.3s;
    }
    
    .btn-primary:hover {
        background-color: var(--orange-dark);
        border-color: var(--orange-dark);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(255, 127, 0, 0.3);
    }
    
    .payment-methods {
        display: flex;
        gap: 1rem;
        margin: 1.5rem 0;
    }
    
    .payment-method {
        flex: 1;
        border: 2px solid #ddd;
        border-radius: 8px;
        padding: 1rem;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .payment-method:hover {
        border-color: var(--orange);
    }
    
    .payment-method.active {
        border-color: var(--orange);
        background-color: var(--orange-light);
    }
    
    .payment-method i {
        font-size: 2rem;
        margin-bottom: 0.5rem;
        color: #6c757d;
    }
    
    .secure-notice {
        text-align: center;
        color: #6c757d;
        margin-top: 1rem;
    }
    
    .secure-notice i {
        color: var(--orange);
        margin-right: 0.5rem;
    }
    
    .step-progress {
        display: flex;
        justify-content: space-between;
        position: relative;
    }
    
    .step-progress::before {
        content: '';
        position: absolute;
        top: 20px;
        left: 0;
        right: 0;
        height: 4px;
        background-color: #e9ecef;
        z-index: 1;
    }
    
    .step-progress::after {
        content: '';
        position: absolute;
        top: 20px;
        left: 0;
        width: 66%;
        height: 4px;
        background-color: var(--orange);
        z-index: 2;
    }
    
    .step {
        text-align: center;
        position: relative;
        z-index: 3;
        flex: 1;
    }
    
    .step-number {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background-color: var(--orange);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 0.5rem;
        font-weight: 600;
    }
    
    .step-text {
        font-size: 0.9rem;
        color: #6c757d;
    }
    
    .step.active .step-text {
        color: var(--orange);
        font-weight: 600;
    }
    
    .text-orange {
        color: var(--orange) !important;
    }
    
    @media (max-width: 768px) {
        .payment-methods {
            flex-direction: column;
        }
        
        .step-progress {
            margin-bottom: 1.5rem;
        }
        
        .step-text {
            font-size: 0.8rem;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Gestion de la sélection des méthodes de paiement
        const paymentMethods = document.querySelectorAll('.payment-method');
        
        paymentMethods.forEach(method => {
            method.addEventListener('click', function() {
                paymentMethods.forEach(m => m.classList.remove('active'));
                this.classList.add('active');
            });
        });
    });
</script>
@endsection
