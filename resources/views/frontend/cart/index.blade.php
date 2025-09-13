@extends('layouts.app')

@section('content')
<div class="cart-container">
    <div class="container py-5">
        <!-- En-tête -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex align-items-center mb-3">
                    <div class="cart-icon me-3">
                        <i class="fas fa-shopping-cart fa-2x text-orange"></i>
                    </div>
                    <h2 class="mb-0">Votre Panier</h2>
                </div>
                <p class="text-muted">Vérifiez vos articles avant de procéder au paiement</p>
            </div>
        </div>

        @if ($cartItems->count())
        <!-- Tableau des articles -->
        <div class="cart-card card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Produit</th>
                                <th>Prix</th>
                                <th>Quantité</th>
                                <th>Total</th>
                                <th class="text-end pe-4">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $grandTotal = 0; @endphp
                            @foreach ($cartItems as $item)
                                @php
                                    $total = $item->product->price * $item->quantity;
                                    $grandTotal += $total;
                                @endphp
                                <tr class="cart-item">
                                    <td class="d-flex align-items-center ps-4">
                                        <div class="product-image me-3">
                                            <img src="{{ $item->product->image ?? asset('frontend/images/placeholder.jpg') }}" 
                                                 alt="{{ $item->product->name }}" 
                                                 class="img-thumbnail" style="width: 70px; height: 70px; object-fit: cover;">
                                        </div>
                                        <div class="product-info">
                                            <h6 class="mb-1">{{ $item->product->name }}</h6>
                                            <small class="text-muted">Ref: {{ $item->product->id }}</small>
                                        </div>
                                    </td>
                                    <td>{{ number_format($item->product->price, 2) }} MAD</td>
                                    <td>
                                        <form action="{{ route('cart.update', $item->id) }}" method="POST" class="quantity-form">
                                            @csrf
                                            <div class="input-group input-group-sm" style="width: 120px;">
                                                <button type="button" class="btn btn-outline-orange quantity-minus">-</button>
                                                <input type="number" name="quantity" value="{{ $item->quantity }}" 
                                                       class="form-control text-center quantity-input" min="1" max="99">
                                                <button type="button" class="btn btn-outline-orange quantity-plus">+</button>
                                            </div>
                                            <button type="submit" class="btn btn-sm btn-outline-orange mt-2 update-btn">Actualiser</button>
                                        </form>
                                    </td>
                                    <td class="fw-bold">{{ number_format($total, 2) }} MAD</td>
                                    <td class="text-end pe-4">
                                        <form action="{{ route('cart.remove', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Résumé du panier -->
        <div class="row mt-4">
            <div class="col-lg-8">
                <div class="d-flex gap-2">
                    <a href="{{ route('home') }}" class="btn btn-outline-orange">
                        <i class="fas fa-arrow-left me-2"></i>Continuer mes achats
                    </a>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="cart-summary card border-0 bg-light mt-3 mt-lg-0">
                    <div class="card-body">
                        <h5 class="card-title border-bottom pb-3">Résumé de la commande</h5>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Sous-total:</span>
                            <span>{{ number_format($grandTotal, 2) }} MAD</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Frais d'expédition:</span>
                            <span class="text-success">Gratuit</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Taxes:</span>
                            <span>Incluses</span>
                        </div>
                        <div class="d-flex justify-content-between total-row pt-3 border-top">
                            <strong>Total:</strong>
                            <strong class="text-orange">{{ number_format($grandTotal, 2) }} MAD</strong>
                        </div>
                        <a href="{{ route('checkout') }}" class="btn btn-orange w-100 mt-4 py-3">
                            <i class="fas fa-lock me-2"></i>Procéder au Paiement
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @else
        <!-- Panier vide -->
        <div class="empty-cart text-center py-5">
            <div class="empty-icon mb-4">
                <i class="fas fa-shopping-cart fa-4x text-muted"></i>
            </div>
            <h3 class="mb-3">Votre panier est vide</h3>
            <p class="text-muted mb-4">Parcourez nos catégories pour découvrir nos produits</p>
            <a href="{{ route('products') }}" class="btn btn-orange btn-lg">
                <i class="fas fa-store me-2"></i>Découvrir les produits
            </a>
        </div>
        @endif
    </div>
</div>

<style>
    :root {
        --orange: #FF7F00;
        --orange-light: #FFE5CC;
        --orange-dark: #E67200;
    }
    
    .cart-container {
        min-height: 70vh;
        background-color: #f8f9fa;
    }
    
    .text-orange {
        color: var(--orange) !important;
    }
    
    .btn-orange {
        background-color: var(--orange);
        border-color: var(--orange);
        color: white;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    
    .btn-orange:hover {
        background-color: var(--orange-dark);
        border-color: var(--orange-dark);
        color: white;
        transform: translateY(-2px);
    }
    
    .btn-outline-orange {
        color: var(--orange);
        border-color: var(--orange);
        background-color: transparent;
    }
    
    .btn-outline-orange:hover {
        background-color: var(--orange);
        border-color: var(--orange);
        color: white;
    }
    
    .cart-card {
        border-radius: 12px;
        overflow: hidden;
    }
    
    .cart-item:hover {
        background-color: #fffaf5;
    }
    
    .quantity-form .input-group {
        box-shadow: 0 0 0 1px #ddd;
        border-radius: 6px;
    }
    
    .quantity-form .btn {
        padding: 0.25rem 0.5rem;
    }
    
    .quantity-input {
        border: none;
        border-left: 1px solid #ddd;
        border-right: 1px solid #ddd;
    }
    
    .update-btn {
        display: none;
    }
    
    .quantity-form:focus-within .update-btn {
        display: block;
    }
    
    .cart-summary {
        border-radius: 12px;
    }
    
    .total-row {
        font-size: 1.1rem;
    }
    
    .empty-cart {
        background: white;
        border-radius: 12px;
        padding: 3rem !important;
        box-shadow: 0 0 15px rgba(0,0,0,0.05);
    }
    
    @media (max-width: 768px) {
        .cart-item td {
            padding: 1rem 0.5rem;
        }
        
        .product-image {
            display: none;
        }
        
        .quantity-form {
            margin-bottom: 0.5rem;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Gestion des boutons +/-
        document.querySelectorAll('.quantity-plus').forEach(button => {
            button.addEventListener('click', function() {
                const input = this.parentElement.querySelector('.quantity-input');
                input.value = parseInt(input.value) + 1;
            });
        });
        
        document.querySelectorAll('.quantity-minus').forEach(button => {
            button.addEventListener('click', function() {
                const input = this.parentElement.querySelector('.quantity-input');
                if (parseInt(input.value) > 1) {
                    input.value = parseInt(input.value) - 1;
                }
            });
        });
    });
</script>
@endsection