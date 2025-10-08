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

            <!-- Product type selection -->
            <div class="mb-3">
                <label for="product_type" class="form-label">Product Type</label>
                <select name="product_type" id="product_type" class="form-control" required>
                    <option value="">-- Select Product Type --</option>
                    <option value="produit">Produit (Add to Cart)</option>
                    <option value="real_estate">Property (Contact Only)</option>
                    <option value="course">Course (Link)</option>
                </select>
            </div>

            <!-- Conditional phone number field -->
            <div class="mb-3" id="phone_field" style="display: none;">
                <label for="contact_phone" class="form-label">Contact Phone Number</label>
                <input type="tel" name="contact_phone" id="contact_phone" class="form-control" placeholder="+212 714774158">
                <small class="form-text text-muted">Required for contact-only products (real estate)</small>
            </div>

            <!-- Conditional course fields -->
            <div class="mb-3" id="course_fields" style="display: none;">
                <div class="row">
                    <div class="col-md-6">
                        <label for="course_link" class="form-label">Course Link</label>
                        <input type="url" name="course_link" id="course_link" class="form-control" placeholder="https://example.com/course">
                    </div>
                    <div class="col-md-6">
                        <label for="instructor_name" class="form-label">Instructor Name</label>
                        <input type="text" name="instructor_name" id="instructor_name" class="form-control" placeholder="Instructor Name">
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-4">
                        <label for="duration" class="form-label">Duration</label>
                        <input type="text" name="duration" id="duration" class="form-control" placeholder="e.g., 10 hours, 4 weeks">
                    </div>
                    <div class="col-md-4">
                        <label for="level" class="form-label">Level</label>
                        <select name="level" id="level" class="form-control">
                            <option value="">Select Level</option>
                            <option value="beginner">Beginner</option>
                            <option value="intermediate">Intermediate</option>
                            <option value="advanced">Advanced</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="total_lessons" class="form-label">Total Lessons</label>
                        <input type="number" name="total_lessons" id="total_lessons" class="form-control" min="0">
                    </div>
                </div>
                <div class="form-check mt-2">
                    <input class="form-check-input" type="checkbox" name="certificate_available" id="certificate_available" value="1">
                    <label class="form-check-label" for="certificate_available">
                        Certificate Available
                    </label>
                </div>
            </div>

            <!-- Quantity field (hidden for courses) -->
            <div class="mb-3" id="quantity_field">
                <label for="quantity" class="form-label">Quantity</label>
                <input type="number" name="quantity" class="form-control" id="quantity">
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

    <!-- JavaScript for conditional fields -->
<script>
    document.getElementById('product_type').addEventListener('change', function() {
        const phoneField = document.getElementById('phone_field');
        const courseFields = document.getElementById('course_fields');
        const quantityField = document.getElementById('quantity_field');
        const phoneInput = document.getElementById('contact_phone');
        const courseLinkInput = document.getElementById('course_link');
        const quantityInput = document.getElementById('quantity');
        const contactOnlyTypes = ['real_estate'];
        const courseTypes = ['course'];
        
        // Reset all fields first
        phoneField.style.display = 'none';
        courseFields.style.display = 'none';
        quantityField.style.display = 'block';
        phoneInput.required = false;
        courseLinkInput.required = false;
        quantityInput.required = true;
        
        if (contactOnlyTypes.includes(this.value)) {
            phoneField.style.display = 'block';
            phoneInput.required = true;
            quantityInput.required = true;
        } else if (courseTypes.includes(this.value)) {
            courseFields.style.display = 'block';
            quantityField.style.display = 'none';
            courseLinkInput.required = true;
            quantityInput.required = false;
            // Clear the quantity value for courses
            quantityInput.value = '';
        }
    });

    // Initialize fields on page load
    document.addEventListener('DOMContentLoaded', function() {
        const productType = document.getElementById('product_type');
        if (productType.value) {
            productType.dispatchEvent(new Event('change'));
        }
    });

    // Also handle form submission to ensure quantity is not validated for courses
    document.querySelector('form').addEventListener('submit', function() {
        const productType = document.getElementById('product_type').value;
        const quantityInput = document.getElementById('quantity');
        if (productType === 'course') {
            quantityInput.disabled = true; // disables field so it's not submitted
        } else {
            quantityInput.disabled = false;
        }
    });
</script>
@endsection