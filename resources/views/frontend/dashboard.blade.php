@extends('layouts.customer.app')

@section('title', 'Dashboard')

@section('page_heading', 'Customer Dashboard')

@section('content')
    <!-- Added modern page header -->
    <div class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="mb-2">
                        <i class="fas fa-tachometer-alt me-3"></i>
                        Welcome back, {{ Auth::user()->name }}!
                    </h1>
                    <p class="mb-0">Manage your orders, track shipments, and explore new products</p>
                </div>
                <div class="col-md-4 text-md-end">
                    <div class="d-flex align-items-center justify-content-md-end">
                        <div class="text-center">
                            <div class="bg-white bg-opacity-20 rounded-circle p-3 d-inline-block">
                                <i class="fas fa-user text-white" style="font-size: 2rem;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Enhanced dashboard cards with modern design -->
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="dashboard-card">
                    <div class="card-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <h5 class="card-title">Go to Checkout</h5>
                    <p class="text-muted mb-3">Complete your pending orders and make payments</p>
                    <a href="{{ route('checkout') }}" class="btn btn-primary-modern">
                        <i class="fas fa-credit-card me-2"></i>Checkout Now
                    </a>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-4">
                <div class="dashboard-card">
                    <div class="card-icon">
                        <i class="fas fa-box"></i>
                    </div>
                    <h5 class="card-title">My Orders</h5>
                    <p class="text-muted mb-3">Track your order status and delivery updates</p>
                    <a href="#" class="btn btn-outline-modern">
                        <i class="fas fa-list me-2"></i>View Orders
                    </a>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-4">
                <div class="dashboard-card">
                    <div class="card-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h5 class="card-title">Wishlist</h5>
                    <p class="text-muted mb-3">Save your favorite items for later purchase</p>
                    <a href="#" class="btn btn-secondary-modern">
                        <i class="fas fa-star me-2"></i>My Wishlist
                    </a>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-4">
                <div class="dashboard-card">
                    <div class="card-icon">
                        <i class="fas fa-user-cog"></i>
                    </div>
                    <h5 class="card-title">Profile Settings</h5>
                    <p class="text-muted mb-3">Update your personal information and preferences</p>
                    <a href="#" class="btn btn-outline-modern">
                        <i class="fas fa-edit me-2"></i>Edit Profile
                    </a>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-4">
                <div class="dashboard-card">
                    <div class="card-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h5 class="card-title">Customer Support</h5>
                    <p class="text-muted mb-3">Get help with your orders and account</p>
                    <a href="#" class="btn btn-outline-modern">
                        <i class="fas fa-phone me-2"></i>Contact Us
                    </a>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-4">
                <div class="dashboard-card">
                    <div class="card-icon">
                        <i class="fas fa-gift"></i>
                    </div>
                    <h5 class="card-title">Rewards & Offers</h5>
                    <p class="text-muted mb-3">Discover exclusive deals and loyalty rewards</p>
                    <a href="#" class="btn btn-secondary-modern">
                        <i class="fas fa-trophy me-2"></i>View Rewards
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Added recent activity section -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="modern-card">
                    <div class="card-header">
                        <i class="fas fa-clock me-2"></i>Recent Activity
                    </div>
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-center py-4">
                            <div class="text-center text-muted">
                                <i class="fas fa-history mb-3" style="font-size: 3rem; opacity: 0.3;"></i>
                                <p class="mb-0">No recent activity to display</p>
                                <small>Start shopping to see your activity here</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
