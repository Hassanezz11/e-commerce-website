@extends('layouts.admin.admin')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Product Details</h2>
        <div>
            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-warning">
                <i class="fas fa-edit me-2"></i>Edit Product
            </a>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Products
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Product Image</h5>
                </div>
                <div class="card-body text-center">
                    @if($product->image)
                        <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" 
                             class="img-fluid rounded" style="max-height: 400px;">
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center rounded" 
                             style="height: 300px;">
                            <div class="text-center text-muted">
                                <i class="fas fa-image mb-2" style="font-size: 3rem;"></i>
                                <p>No Image Available</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Product Information</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th width="30%">Name:</th>
                            <td>{{ $product->name }}</td>
                        </tr>
                        <tr>
                            <th>Category:</th>
                            <td>{{ $product->category->name ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Product Type:</th>
                            <td>
                                <span class="badge {{ $product->isContactOnly() ? 'bg-info' : 'bg-success' }}">
                                    {{ ucfirst($product->product_type) }}
                                </span>
                            </td>
                        </tr>
                        @if($product->isContactOnly() && $product->contact_phone)
                        <tr>
                            <th>Contact Phone:</th>
                            <td>
                                <a href="tel:{{ $product->contact_phone }}" class="text-decoration-none">
                                    <i class="fas fa-phone me-1"></i>{{ $product->contact_phone }}
                                </a>
                            </td>
                        </tr>
                        @endif
                        <tr>
                            <th>Price:</th>
                            <td><strong>{{ number_format($product->price, 2) }} MAD</strong></td>
                        </tr>
                        <tr>
                            <th>Quantity:</th>
                            <td>{{ $product->quantity }}</td>
                        </tr>
                        <tr>
                            <th>Featured:</th>
                            <td>
                                @if($product->is_featured)
                                    <span class="badge bg-warning text-dark">Yes</span>
                                @else
                                    <span class="badge bg-secondary">No</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Status:</th>
                            <td>
                                <span class="badge {{ $product->is_active ? 'bg-success' : 'bg-danger' }}">
                                    {{ $product->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Created:</th>
                            <td>{{ $product->created_at->format('M d, Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Updated:</th>
                            <td>{{ $product->updated_at->format('M d, Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @if($product->description)
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Description</h5>
                </div>
                <div class="card-body">
                    <p>{{ $product->description }}</p>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
