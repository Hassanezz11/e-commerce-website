@extends('layouts.app')

@section('content')
<div class="products-listing-page">
    <!-- Page Header -->
    <div class="page-header">
        <div class="container">
            <div class="header-content">
                <h1 class="page-title">Our Premium Collection</h1>
                <p class="page-subtitle">Discover exceptional products curated just for you</p>
                <div class="breadcrumb">
                    <a href="{{ url('/') }}" class="breadcrumb-link">Home</a>
                    <span class="breadcrumb-separator">/</span>
                    <span class="breadcrumb-current">Products</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="listing-content">
        <div class="container">
            <div class="listing-layout">
                <!-- Filters Sidebar -->
                <aside class="filters-sidebar">
                    <div class="filters-header">
                        <h3 class="filters-title">
                            <i class="fas fa-sliders-h me-2"></i>
                            Filter Products
                        </h3>
                        <button class="filters-toggle" id="filtersToggle">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>

                    <form method="GET" action="{{ route('products.index') }}" id="filterForm" class="filters-form">
                        <!-- Category Filter -->
                        <div class="filter-section">
                            <h4 class="filter-section-title">Category</h4>
                            <div class="filter-group">
                                @foreach($categories as $category)
                                    <label class="filter-option">
                                        <input type="checkbox" name="categories[]" value="{{ $category->id }}" 
                                               {{ in_array($category->id, request('categories', [])) ? 'checked' : '' }}>
                                        <span class="checkmark"></span>
                                        <span class="filter-label">{{ $category->name }}</span>
                                        <span class="filter-count">({{ $category->products_count ?? 0 }})</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                        
                        <!-- Price Range Filter -->
                        <div class="filter-section">
                            <h4 class="filter-section-title">Price Range</h4>
                            <div class="price-range">
                                <div class="price-inputs">
                                    <input type="number" name="min_price" placeholder="Min" value="{{ request('min_price') }}" 
                                           class="price-input">
                                    <span class="price-separator">-</span>
                                    <input type="number" name="max_price" placeholder="Max" value="{{ request('max_price') }}" 
                                           class="price-input">
                                </div>
                                <div class="price-slider-container">
                                    <input type="range" class="price-slider" min="0" max="1000000" 
                                           value="{{ request('price_range', 500000) }}">
                                </div>
                                <div class="price-labels">
                                    <span>0 MAD</span>
                                    <span>1,000,000 MAD</span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Product Type Filter -->
                        <div class="filter-section">
                            <h4 class="filter-section-title">Product Type</h4>
                            <div class="filter-group">
                                <label class="filter-option">
                                    <input type="checkbox" name="type[]" value="normal" {{ in_array('normal', request('type', [])) ? 'checked' : '' }}>
                                    <span class="checkmark"></span>
                                    <span class="filter-label">Normal Products</span>
                                </label>
                                <label class="filter-option">
                                    <input type="checkbox" name="type[]" value="property" {{ in_array('property', request('type', [])) ? 'checked' : '' }}>
                                    <span class="checkmark"></span>
                                    <span class="filter-label">Properties</span>
                                </label>
                                <label class="filter-option">
                                    <input type="checkbox" name="type[]" value="course" {{ in_array('course', request('type', [])) ? 'checked' : '' }}>
                                    <span class="checkmark"></span>
                                    <span class="filter-label">Courses</span>
                                </label>
                            </div>
                        </div>
                        
                        <!-- Featured Filter -->
                        <div class="filter-section">
                            <label class="filter-option featured-option">
                                <input type="checkbox" name="featured" value="1" {{ request('featured') ? 'checked' : '' }}>
                                <span class="checkmark"></span>
                                <span class="filter-label">
                                    <i class="fas fa-star featured-icon"></i>
                                    Featured Only
                                </span>
                            </label>
                        </div>
                        
                        <!-- Filter Actions -->
                        <div class="filter-actions">
                            <button type="submit" class="btn-apply-filters">
                                <i class="fas fa-filter me-2"></i>
                                Apply Filters
                            </button>
                            <button type="button" class="btn-clear-filters" onclick="clearFilters()">
                                <i class="fas fa-times me-2"></i>
                                Clear All
                            </button>
                        </div>
                    </form>
                </aside>
                
                <!-- Products Section -->
                <div class="products-section">
                    <!-- Products Header -->
                    <div class="products-header">
                        <div class="results-info">
                            <span class="results-count">{{ $products->total() }}</span>
                            <span class="results-text">products found</span>
                        </div>
                        
                        <div class="products-controls">
                            <div class="sort-control">
                                <label for="sortSelect" class="sort-label">Sort by:</label>
                                <select name="sort" id="sortSelect" class="sort-select">
                                    <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest First</option>
                                    <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                                    <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                                    <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Name A-Z</option>
                                    <option value="featured" {{ request('sort') == 'featured' ? 'selected' : '' }}>Featured First</option>
                                </select>
                            </div>
                            
                            <div class="view-controls">
                                <button class="view-btn active" data-view="grid" title="Grid View">
                                    <i class="fas fa-th-large"></i>
                                </button>
                                <button class="view-btn" data-view="list" title="List View">
                                    <i class="fas fa-list"></i>
                                </button>
                            </div>

                            <button class="mobile-filters-btn" id="mobileFiltersBtn">
                                <i class="fas fa-filter me-2"></i>
                                Filters
                            </button>
                        </div>
                    </div>
                    
                    <!-- Products Grid -->
                    <div class="products-grid" id="productsGrid">
                        @forelse($products as $product)
                            <div class="product-card" data-product-type="{{ $product->product_type }}">
                                <div class="product-image">
                                    @if($product->image)
                                        <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" 
                                             class="product-img">
                                    @else
                                        <div class="product-image-placeholder">
                                            <i class="fas fa-image"></i>
                                        </div>
                                    @endif
                                    
                                    <!-- Product Badges -->
                                    <div class="product-badges">
                                        @if($product->is_featured)
                                            <span class="badge featured-badge">
                                                <i class="fas fa-star"></i>
                                                Featured
                                            </span>
                                        @endif
                                        @if($product->isCourse())
                                            <span class="badge course-badge">
                                                <i class="fas fa-graduation-cap"></i>
                                                Course
                                            </span>
                                        @elseif($product->isContactOnly())
                                            <span class="badge property-badge">
                                                <i class="fas fa-home"></i>
                                                Property
                                            </span>
                                        @else
                                            <span class="badge product-badge">
                                                <i class="fas fa-shopping-bag"></i>
                                                Product
                                            </span>
                                        @endif
                                    </div>
                                    
                                    <!-- Product Actions -->
                                    <div class="product-actions">
                                        <a href="{{ route('product.show', $product->id) }}" class="action-btn view-btn" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @auth
                                            @if($product->needsCart())
                                                <button class="action-btn cart-btn add-to-cart" data-product-id="{{ $product->id }}" title="Add to Cart">
                                                    <i class="fas fa-shopping-cart"></i>
                                                </button>
                                            @endif
                                        @endauth
                                        <button class="action-btn favorite-btn" title="Add to Favorites">
                                            <i class="far fa-heart"></i>
                                        </button>
                                    </div>
                                </div>
                                
                                <div class="product-content">
                                    <div class="product-category">{{ $product->category->name ?? 'General' }}</div>
                                    <h3 class="product-title">
                                        <a href="{{ route('product.show', $product->id) }}">{{ $product->name }}</a>
                                    </h3>
                                    <p class="product-description">{{ Str::limit($product->description, 100) }}</p>
                                    
                                    <div class="product-meta">
                                        @if($product->isCourse())
                                            <div class="meta-item">
                                                <i class="fas fa-chalkboard-teacher"></i>
                                                <span>{{ $product->instructor_name ?? 'Expert Instructor' }}</span>
                                            </div>
                                            <div class="meta-item">
                                                <i class="fas fa-clock"></i>
                                                <span>{{ $product->duration ?? 'Self-paced' }}</span>
                                            </div>
                                        @elseif($product->isContactOnly())
                                            <div class="meta-item">
                                                <i class="fas fa-phone"></i>
                                                <span>Contact for Details</span>
                                            </div>
                                        @else
                                            <div class="meta-item">
                                                <i class="fas fa-box"></i>
                                                <span>{{ $product->quantity }} in stock</span>
                                            </div>
                                        @endif
                                    </div>
                                    
                                    <div class="product-footer">
                                        <div class="product-price">
                                            <span class="current-price">{{ number_format($product->price, 2) }} MAD</span>
                                        </div>
                                        <div class="product-rating">
                                            <div class="rating-stars">
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star-half-alt"></i>
                                            </div>
                                            <span class="rating-count">(4.5)</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="no-products">
                                <div class="no-products-icon">
                                    <i class="fas fa-search"></i>
                                </div>
                                <h3 class="no-products-title">No Products Found</h3>
                                <p class="no-products-text">Try adjusting your filters or search criteria to find what you're looking for.</p>
                                <a href="{{ route('products.index') }}" class="btn-primary">
                                    <i class="fas fa-redo me-2"></i>
                                    Reset Filters
                                </a>
                            </div>
                        @endforelse
                    </div>
                    
                    <!-- Pagination -->
                    @if($products->hasPages())
                        <div class="pagination">
                            @if($products->onFirstPage())
                                <span class="page-btn disabled">
                                    <i class="fas fa-chevron-left"></i>
                                </span>
                            @else
                                <a href="{{ $products->previousPageUrl() }}" class="page-btn">
                                    <i class="fas fa-chevron-left"></i>
                                </a>
                            @endif
                            
                            @foreach($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                                @if($page == $products->currentPage())
                                    <span class="page-btn active">{{ $page }}</span>
                                @else
                                    <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
                                @endif
                            @endforeach
                            
                            @if($products->hasMorePages())
                                <a href="{{ $products->nextPageUrl() }}" class="page-btn">
                                    <i class="fas fa-chevron-right"></i>
                                </a>
                            @else
                                <span class="page-btn disabled">
                                    <i class="fas fa-chevron-right"></i>
                                </span>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Variables */
:root {
    --primary-orange: #E67E50;
    --primary-orange-dark: #C97456;
    --charcoal: #1A1A1A;
    --dark-gray: #2D2D2D;
    --medium-gray: #6B6B6B;
    --light-gray: #F8F9FA;
    --border-color: #E9ECEF;
    --success: #28A745;
    --warning: #FFC107;
    --danger: #DC3545;
    --info: #17A2B8;
    --shadow-light: 0 2px 12px rgba(0, 0, 0, 0.08);
    --shadow-medium: 0 4px 20px rgba(0, 0, 0, 0.12);
    --shadow-heavy: 0 8px 32px rgba(0, 0, 0, 0.15);
    --transition-fast: all 0.3s ease;
    --transition-smooth: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}

/* Page Header */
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

/* Main Layout */
.listing-content {
    padding: 60px 0;
    background: var(--light-gray);
}

.listing-layout {
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 40px;
    align-items: start;
}

/* Filters Sidebar */
.filters-sidebar {
    background: white;
    border-radius: 20px;
    padding: 30px;
    box-shadow: var(--shadow-light);
    border: 1px solid var(--border-color);
    position: sticky;
    top: 100px;
}

.filters-header {
    display: flex;
    justify-content: between;
    align-items: center;
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 2px solid var(--border-color);
}

.filters-title {
    font-size: 1.4rem;
    font-weight: 600;
    color: var(--charcoal);
    margin: 0;
}

.filters-toggle {
    display: none;
    background: none;
    border: none;
    font-size: 1.2rem;
    color: var(--medium-gray);
    cursor: pointer;
    padding: 8px;
    border-radius: 8px;
    transition: var(--transition-fast);
}

.filters-toggle:hover {
    background: var(--light-gray);
    color: var(--charcoal);
}

.filter-section {
    margin-bottom: 30px;
}

.filter-section-title {
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--charcoal);
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.filter-group {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.filter-option {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 0;
    cursor: pointer;
    transition: var(--transition-fast);
    border-radius: 8px;
    padding-left: 8px;
}

.filter-option:hover {
    background: var(--light-gray);
}

.filter-option input[type="checkbox"] {
    display: none;
}

.checkmark {
    width: 20px;
    height: 20px;
    border: 2px solid var(--medium-gray);
    border-radius: 4px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: var(--transition-fast);
    flex-shrink: 0;
}

.filter-option input[type="checkbox"]:checked + .checkmark {
    background: var(--primary-orange);
    border-color: var(--primary-orange);
}

.filter-option input[type="checkbox"]:checked + .checkmark::after {
    content: '✓';
    color: white;
    font-size: 12px;
    font-weight: bold;
}

.filter-label {
    flex: 1;
    font-weight: 500;
    color: var(--dark-gray);
}

.filter-count {
    color: var(--medium-gray);
    font-size: 0.9rem;
}

.featured-option .filter-label {
    display: flex;
    align-items: center;
    gap: 8px;
}

.featured-icon {
    color: var(--primary-orange);
}

/* Price Range */
.price-range {
    margin-top: 16px;
}

.price-inputs {
    /* display: flex; */
    align-items: center;
    gap: 12px;
    margin-bottom: 16px;
}

.price-input {
    flex: 1;
    padding: 12px 16px;
    border: 2px solid var(--border-color);
    border-radius: 12px;
    font-size: 0.9rem;
    transition: var(--transition-fast);
}

.price-input:focus {
    outline: none;
    border-color: var(--primary-orange);
    box-shadow: 0 0 0 3px rgba(230, 126, 80, 0.1);
}

.price-separator {
    color: var(--medium-gray);
    font-weight: 600;
    display: inline-block
}

.price-slider-container {
    margin: 20px 0;
}

.price-slider {
    width: 100%;
    height: 6px;
    border-radius: 3px;
    background: var(--border-color);
    outline: none;
    -webkit-appearance: none;
}

.price-slider::-webkit-slider-thumb {
    -webkit-appearance: none;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background: var(--primary-orange);
    cursor: pointer;
    box-shadow: 0 2px 8px rgba(230, 126, 80, 0.3);
}

.price-slider::-moz-range-thumb {
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background: var(--primary-orange);
    cursor: pointer;
    border: none;
    box-shadow: 0 2px 8px rgba(230, 126, 80, 0.3);
}

.price-labels {
    display: flex;
    justify-content: space-between;
    font-size: 0.8rem;
    color: var(--medium-gray);
    margin-top: 8px;
}

/* Filter Actions */
.filter-actions {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-top: 30px;
}

.btn-apply-filters, .btn-clear-filters {
    padding: 14px 20px;
    border: none;
    border-radius: 12px;
    font-weight: 600;
    font-size: 0.9rem;
    cursor: pointer;
    transition: var(--transition-fast);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.btn-apply-filters {
    background: var(--primary-orange);
    color: white;
    box-shadow: 0 4px 12px rgba(230, 126, 80, 0.3);
}

.btn-apply-filters:hover {
    background: var(--primary-orange-dark);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(230, 126, 80, 0.4);
}

.btn-clear-filters {
    background: transparent;
    color: var(--medium-gray);
    border: 2px solid var(--border-color);
}

.btn-clear-filters:hover {
    background: var(--light-gray);
    color: var(--charcoal);
    border-color: var(--medium-gray);
}

/* Products Section */
.products-section {
    flex: 1;
}

.products-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 40px;
    padding: 30px;
    background: white;
    border-radius: 20px;
    box-shadow: var(--shadow-light);
    border: 1px solid var(--border-color);
}

.results-info {
    display: flex;
    align-items: center;
    gap: 8px;
}

.results-count {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--primary-orange);
}

.results-text {
    font-size: 1rem;
    color: var(--medium-gray);
}

.products-controls {
    display: flex;
    align-items: center;
    gap: 20px;
}

.sort-control {
    display: flex;
    align-items: center;
    gap: 12px;
}

.sort-label {
    font-weight: 600;
    color: var(--dark-gray);
    white-space: nowrap;
}

.sort-select {
    padding: 12px 16px;
    border: 2px solid var(--border-color);
    border-radius: 12px;
    background: white;
    font-size: 0.9rem;
    cursor: pointer;
    transition: var(--transition-fast);
    min-width: 180px;
}

.sort-select:focus {
    outline: none;
    border-color: var(--primary-orange);
    box-shadow: 0 0 0 3px rgba(230, 126, 80, 0.1);
}

.view-controls {
    display: flex;
    background: var(--light-gray);
    border-radius: 12px;
    padding: 4px;
    border: 1px solid var(--border-color);
}

.view-btn {
    padding: 10px 14px;
    border: none;
    background: transparent;
    color: var(--medium-gray);
    cursor: pointer;
    border-radius: 8px;
    transition: var(--transition-fast);
    display: flex;
    align-items: center;
    justify-content: center;
}

.view-btn.active {
    background: white;
    color: var(--primary-orange);
    box-shadow: var(--shadow-light);
}

.view-btn:hover:not(.active) {
    color: var(--charcoal);
}

.mobile-filters-btn {
    display: none;
    padding: 12px 20px;
    background: var(--primary-orange);
    color: white;
    border: none;
    border-radius: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: var(--transition-fast);
    align-items: center;
    gap: 8px;
}

.mobile-filters-btn:hover {
    background: var(--primary-orange-dark);
    transform: translateY(-2px);
}

/* Products Grid */
.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 30px;
    margin-bottom: 50px;
}

.products-grid.list-view {
    grid-template-columns: 1fr;
}

.products-grid.list-view .product-card {
    display: flex;
    flex-direction: row;
    height: auto;
}

.products-grid.list-view .product-image {
    width: 300px;
    height: 200px;
    flex-shrink: 0;
}

.products-grid.list-view .product-content {
    flex: 1;
    padding: 25px;
}

/* Product Card */
.product-card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: var(--shadow-light);
    border: 1px solid var(--border-color);
    transition: var(--transition-smooth);
    position: relative;
    height: 100%;
    display: flex;
    flex-direction: column;
}

.product-card:hover {
    transform: translateY(-8px);
    box-shadow: var(--shadow-heavy);
    border-color: var(--primary-orange);
}

.product-image {
    position: relative;
    height: 250px;
    overflow: hidden;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}

.product-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: var(--transition-smooth);
}

.product-card:hover .product-img {
    transform: scale(1.05);
}

.product-image-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--medium-gray);
    font-size: 3rem;
    background: var(--light-gray);
}

/* Product Badges */
.product-badges {
    position: absolute;
    top: 16px;
    left: 16px;
    display: flex;
    flex-direction: column;
    gap: 8px;
    z-index: 2;
}

.badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    display: flex;
    align-items: center;
    gap: 4px;
    backdrop-filter: blur(10px);
}

.featured-badge {
    background: rgba(230, 126, 80, 0.95);
    color: white;
}

.course-badge {
    background: rgba(156, 39, 176, 0.95);
    color: white;
}

.property-badge {
    background: rgba(33, 150, 243, 0.95);
    color: white;
}

.product-badge {
    background: rgba(40, 167, 69, 0.95);
    color: white;
}

/* Product Actions */
.product-actions {
    position: absolute;
    top: 16px;
    right: 16px;
    display: flex;
    flex-direction: column;
    gap: 8px;
    opacity: 0;
    transform: translateX(10px);
    transition: var(--transition-smooth);
}

.product-card:hover .product-actions {
    opacity: 1;
    transform: translateX(0);
}

.action-btn {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    border: none;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    color: var(--dark-gray);
    cursor: pointer;
    transition: var(--transition-fast);
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: var(--shadow-light);
}

.action-btn:hover {
    background: var(--primary-orange);
    color: white;
    transform: scale(1.1);
}

/* Product Content */
.product-content {
    padding: 25px;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.product-category {
    font-size: 0.8rem;
    font-weight: 600;
    color: var(--primary-orange);
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 8px;
}

.product-title {
    font-size: 1.3rem;
    font-weight: 600;
    margin-bottom: 12px;
    line-height: 1.4;
}

.product-title a {
    color: var(--charcoal);
    text-decoration: none;
    transition: var(--transition-fast);
}

.product-title a:hover {
    color: var(--primary-orange);
}

.product-description {
    color: var(--medium-gray);
    line-height: 1.6;
    margin-bottom: 16px;
    flex: 1;
}

.product-meta {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin-bottom: 20px;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.9rem;
    color: var(--medium-gray);
}

.meta-item i {
    width: 16px;
    color: var(--primary-orange);
}

.product-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: auto;
    padding-top: 20px;
    border-top: 1px solid var(--border-color);
}

.product-price {
    display: flex;
    align-items: baseline;
    gap: 4px;
}

.current-price {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--primary-orange);
    font-family: 'Playfair Display', serif;
}

.product-rating {
    display: flex;
    align-items: center;
    gap: 6px;
}

.rating-stars {
    color: var(--warning);
    font-size: 0.9rem;
}

.rating-count {
    font-size: 0.8rem;
    color: var(--medium-gray);
}

/* No Products */
.no-products {
    grid-column: 1 / -1;
    text-align: center;
    padding: 80px 40px;
}

.no-products-icon {
    font-size: 4rem;
    color: var(--border-color);
    margin-bottom: 24px;
}

.no-products-title {
    font-size: 1.8rem;
    font-weight: 600;
    color: var(--dark-gray);
    margin-bottom: 16px;
}

.no-products-text {
    font-size: 1.1rem;
    color: var(--medium-gray);
    margin-bottom: 30px;
    max-width: 500px;
    margin-left: auto;
    margin-right: auto;
    line-height: 1.6;
}

.btn-primary {
    padding: 16px 32px;
    background: var(--primary-orange);
    color: white;
    border: none;
    border-radius: 12px;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: var(--transition-fast);
    box-shadow: 0 4px 12px rgba(230, 126, 80, 0.3);
}

.btn-primary:hover {
    background: var(--primary-orange-dark);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(230, 126, 80, 0.4);
    color: white;
}

/* Pagination */
.pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    margin-top: 50px;
}

.page-btn {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    border: 2px solid var(--border-color);
    background: white;
    color: var(--dark-gray);
    text-decoration: none;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    transition: var(--transition-fast);
}

.page-btn:hover:not(.disabled):not(.active) {
    border-color: var(--primary-orange);
    color: var(--primary-orange);
    transform: translateY(-2px);
}

.page-btn.active {
    background: var(--primary-orange);
    border-color: var(--primary-orange);
    color: white;
}

.page-btn.disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

/* Responsive Design */
@media (max-width: 1200px) {
    .listing-layout {
        grid-template-columns: 250px 1fr;
        gap: 30px;
    }
    
    .products-grid {
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 25px;
    }
}

@media (max-width: 992px) {
    .listing-layout {
        grid-template-columns: 1fr;
    }
    
    .filters-sidebar {
        position: fixed;
        top: 0;
        left: -100%;
        width: 320px;
        height: 100vh;
        z-index: 1000;
        border-radius: 0;
        transition: var(--transition-smooth);
        overflow-y: auto;
    }
    
    .filters-sidebar.active {
        left: 0;
    }
    
    .filters-toggle {
        display: block;
    }
    
    .mobile-filters-btn {
        display: flex;
    }
    
    .products-header {
        flex-direction: column;
        gap: 20px;
        align-items: stretch;
    }
    
    .products-controls {
        justify-content: space-between;
    }
}

@media (max-width: 768px) {
    .page-title {
        font-size: 2.5rem;
    }
    
    .products-grid {
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 20px;
    }
    
    .products-grid.list-view .product-card {
        flex-direction: column;
    }
    
    .products-grid.list-view .product-image {
        width: 100%;
        height: 200px;
    }
    
    .products-controls {
        flex-direction: column;
        gap: 15px;
    }
    
    .sort-control {
        width: 100%;
    }
    
    .sort-select {
        flex: 1;
    }
}

@media (max-width: 576px) {
    .page-header {
        padding: 60px 0 40px;
    }
    
    .page-title {
        font-size: 2rem;
    }
    
    .products-grid {
        grid-template-columns: 1fr;
    }
    
    .product-content {
        padding: 20px;
    }
    
    .filters-sidebar {
        width: 100%;
    }
}

/* Loading Animation */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.product-card {
    animation: fadeInUp 0.6s ease-out;
}

.product-card:nth-child(odd) {
    animation-delay: 0.1s;
}

.product-card:nth-child(even) {
    animation-delay: 0.2s;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Mobile Filters Toggle
    const filtersToggle = document.getElementById('filtersToggle');
    const mobileFiltersBtn = document.getElementById('mobileFiltersBtn');
    const filtersSidebar = document.querySelector('.filters-sidebar');
    
    if (mobileFiltersBtn && filtersSidebar) {
        mobileFiltersBtn.addEventListener('click', () => {
            filtersSidebar.classList.add('active');
        });
        
        if (filtersToggle) {
            filtersToggle.addEventListener('click', () => {
                filtersSidebar.classList.remove('active');
            });
        }
        
        // Close filters when clicking outside on mobile
        document.addEventListener('click', (e) => {
            if (window.innerWidth <= 992 && 
                !filtersSidebar.contains(e.target) && 
                !mobileFiltersBtn.contains(e.target) &&
                filtersSidebar.classList.contains('active')) {
                filtersSidebar.classList.remove('active');
            }
        });
    }
    
    // View Toggle
    const viewBtns = document.querySelectorAll('.view-btn[data-view]');
    const productsGrid = document.getElementById('productsGrid');
    
    viewBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const view = this.dataset.view;
            
            // Update active state
            viewBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            // Toggle view
            if (view === 'list') {
                productsGrid.classList.add('list-view');
            } else {
                productsGrid.classList.remove('list-view');
            }
            
            // Save preference to localStorage
            localStorage.setItem('productsView', view);
        });
    });
    
    // Load saved view preference
    const savedView = localStorage.getItem('productsView');
    if (savedView) {
        const savedBtn = document.querySelector(`.view-btn[data-view="${savedView}"]`);
        if (savedBtn) {
            savedBtn.click();
        }
    }
    
    // Sort Select
    const sortSelect = document.getElementById('sortSelect');
    if (sortSelect) {
        sortSelect.addEventListener('change', function() {
            const url = new URL(window.location);
            url.searchParams.set('sort', this.value);
            window.location.href = url.toString();
        });
    }
    
    // Price Range Slider
    const priceSlider = document.querySelector('.price-slider');
    const minPriceInput = document.querySelector('input[name="min_price"]');
    const maxPriceInput = document.querySelector('input[name="max_price"]');
    
    if (priceSlider && minPriceInput && maxPriceInput) {
        priceSlider.addEventListener('input', function() {
            const value = this.value;
            maxPriceInput.value = value;
        });
        
        minPriceInput.addEventListener('input', updateSlider);
        maxPriceInput.addEventListener('input', updateSlider);
        
        function updateSlider() {
            const min = parseInt(minPriceInput.value) || 0;
            const max = parseInt(maxPriceInput.value) || 1000000;
            priceSlider.value = max;
        }
    }
    
    // Add to Cart
    const addToCartBtns = document.querySelectorAll('.add-to-cart');
    addToCartBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const productId = this.dataset.productId;
            const button = this;
            
            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            button.disabled = true;
            
            // Simulate API call
            setTimeout(() => {
                button.innerHTML = '<i class="fas fa-check"></i>';
                button.style.background = 'var(--success)';
                
                // Show success message
                showNotification('Product added to cart successfully!', 'success');
                
                setTimeout(() => {
                    button.innerHTML = '<i class="fas fa-shopping-cart"></i>';
                    button.style.background = '';
                    button.disabled = false;
                }, 2000);
            }, 1000);
        });
    });
    
    // Filter Form Auto-submit
    const filterForm = document.getElementById('filterForm');
    const filterInputs = filterForm.querySelectorAll('input[type="checkbox"], input[type="number"]');
    
    filterInputs.forEach(input => {
        input.addEventListener('change', function() {
            // Add a small delay for price inputs
            if (this.type === 'number') {
                clearTimeout(this.timer);
                this.timer = setTimeout(() => {
                    filterForm.submit();
                }, 800);
            } else {
                filterForm.submit();
            }
        });
    });
});

function clearFilters() {
    window.location.href = '{{ route("products.index") }}';
}

function showNotification(message, type = 'info') {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        <div class="notification-content">
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'info-circle'}"></i>
            <span>${message}</span>
        </div>
    `;
    
    // Add styles
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: white;
        padding: 16px 20px;
        border-radius: 12px;
        box-shadow: 0 8px 32px rgba(0,0,0,0.15);
        border-left: 4px solid var(--${type});
        z-index: 10000;
        transform: translateX(400px);
        transition: transform 0.3s ease;
        max-width: 350px;
    `;
    
    document.body.appendChild(notification);
    
    // Animate in
    setTimeout(() => {
        notification.style.transform = 'translateX(0)';
    }, 100);
    
    // Remove after 3 seconds
    setTimeout(() => {
        notification.style.transform = 'translateX(400px)';
        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 300);
    }, 3000);
}
</script>
@endsection