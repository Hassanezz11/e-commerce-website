<div class="modern-card modern-sidebar">
    <!-- Enhanced header with icon and modern styling -->
    <div class="card-header d-flex align-items-center">
        <i class="fas fa-th-large me-2"></i>
        <span>Shop Categories</span>
    </div>
    <ul class="list-group list-group-flush">
        @foreach ($categories as $cat)
            <li class="list-group-item">
                <!-- Added icon and improved link styling -->
                <a href="{{ route('category.products', $cat->slug) }}" class="d-flex align-items-center">
                    <i class="fas fa-tag me-2 text-muted"></i>
                    <span>{{ $cat->name }}</span>
                    <i class="fas fa-chevron-right ms-auto text-muted small"></i>
                </a>
            </li>
        @endforeach
    </ul>
    
    <!-- Added promotional section -->
    {{-- <div class="p-3 mt-3 bg-gradient-modern border-top">
        <div class="text-center">
            <i class="fas fa-gift text-secondary mb-2" style="font-size: 2rem;"></i>
            <h6 class="fw-bold text-primary">Special Offers</h6>
            <p class="small text-muted mb-2">Get up to 30% off on selected items</p>
            <a href="#" class="btn btn-secondary-modern btn-sm">
                <i class="fas fa-tags me-1"></i>View Deals
            </a>
        </div>
    </div> --}}
</div>
