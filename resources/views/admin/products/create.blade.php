@extends('layouts.admin.admin')

@section('content')
    <div class="container">
        <h2>Add New Product</h2>
       
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Whoops!</strong> There were some problems with your input.<br><br>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label>Product Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Category</label>
                <select name="category_id" class="form-control" required>
                    <option value="">-- Select Category --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Price (MAD)</label>
                <input type="number" name="price" class="form-control" required step="0.01">
            </div>

            <!-- Updated product type selection -->
            <div class="mb-3">
                <label for="product_type" class="form-label">Product Type</label>
                <select name="product_type" id="product_type" class="form-control" required>
                    <option value="">-- Select Product Type --</option>
                    <option value="produit">Produit (Add to Cart)</option>
                    <option value="car">Car (Contact Only)</option>
                    <option value="house">House (Contact Only)</option>
                    <option value="land">Land (Contact Only)</option>
                </select>
            </div>

            <!-- Added conditional phone number field -->
            <div class="mb-3" id="phone_field" style="display: none;">
                <label for="contact_phone" class="form-label">Contact Phone Number</label>
                <input type="tel" name="contact_phone" id="contact_phone" class="form-control" placeholder="+212 714774158">
                <small class="form-text text-muted">Required for contact-only products (cars, houses, lands)</small>
            </div>

            <div class="mb-3">
                <label for="quantity" class="form-label">Quantity</label>
                <input type="number" name="quantity" class="form-control" id="quantity" required>
            </div>

            <div class="mb-3">
                <label>Product Image</label>
                <input type="file" name="image" class="form-control" accept="image/*" required>
            </div>

            <div class="mb-3">
                <label>Description</label>
                <textarea name="description" class="form-control" rows="4"></textarea>
            </div>
            <div class="mb-3">
                <label for="is_featured" class="form-label">Featured Product?</label>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" value="1">
                    <label class="form-check-label" for="is_featured">
                        Yes
                    </label>
                </div>
            </div>
            <button type="submit" class="btn btn-success">Add Product</button>
        </form>
    </div>

    <!-- Added JavaScript for conditional phone field -->
    <script>
        document.getElementById('product_type').addEventListener('change', function() {
            const phoneField = document.getElementById('phone_field');
            const phoneInput = document.getElementById('contact_phone');
            const contactOnlyTypes = ['car', 'house', 'land'];
            
            if (contactOnlyTypes.includes(this.value)) {
                phoneField.style.display = 'block';
                phoneInput.required = true;
            } else {
                phoneField.style.display = 'none';
                phoneInput.required = false;
                phoneInput.value = '';
            }
        });
    </script>
@endsection
