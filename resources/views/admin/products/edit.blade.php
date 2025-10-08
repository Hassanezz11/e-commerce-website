@extends('layouts.admin.admin')

@section('content')
    <div class="container mt-4">
        <h4>Edit Product</h4>
        <hr>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-control">
                    <option value="">-- Select Category --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Product Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3">{{ old('description', $product->description) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Price</label>
                <input type="number" name="price" step="0.01" class="form-control" value="{{ old('price', $product->price) }}" required>
            </div>

            <!-- Product type selection -->
            <div class="mb-3">
                <label for="product_type" class="form-label">Product Type</label>
                <select name="product_type" id="product_type" class="form-control" required>
                    <option value="">-- Select Product Type --</option>
                    <option value="produit" {{ old('product_type', $product->product_type) == 'produit' ? 'selected' : '' }}>Produit (Add to Cart)</option>
                    <option value="real_estate" {{ old('product_type', $product->product_type) == 'real_estate' ? 'selected' : '' }}>Property (Contact Only)</option>
                    <option value="course" {{ old('product_type', $product->product_type) == 'course' ? 'selected' : '' }}>Course (Link)</option>
                </select>
            </div>

            <!-- Conditional phone number field -->
            <div class="mb-3" id="phone_field" style="display: none;">
                <label for="contact_phone" class="form-label">Contact Phone Number</label>
                <input type="tel" name="contact_phone" id="contact_phone" class="form-control" 
                       value="{{ old('contact_phone', $product->contact_phone) }}" placeholder="+212 714774158">
                <small class="form-text text-muted">Required for contact-only products (real estate)</small>
            </div>

            <!-- Conditional course fields -->
            <div class="mb-3" id="course_fields" style="display: none;">
                <div class="row">
                    <div class="col-md-6">
                        <label for="course_link" class="form-label">Course Link</label>
                        <input type="url" name="course_link" id="course_link" class="form-control" 
                               value="{{ old('course_link', $product->course_link) }}" placeholder="https://example.com/course">
                    </div>
                    <div class="col-md-6">
                        <label for="instructor_name" class="form-label">Instructor Name</label>
                        <input type="text" name="instructor_name" id="instructor_name" class="form-control"
                               value="{{ old('instructor_name', $product->instructor_name) }}" placeholder="Instructor Name">
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-4">
                        <label for="duration" class="form-label">Duration</label>
                        <input type="text" name="duration" id="duration" class="form-control"
                               value="{{ old('duration', $product->duration) }}" placeholder="e.g., 10 hours, 4 weeks">
                    </div>
                    <div class="col-md-4">
                        <label for="level" class="form-label">Level</label>
                        <select name="level" id="level" class="form-control">
                            <option value="">Select Level</option>
                            <option value="beginner" {{ old('level', $product->level) == 'beginner' ? 'selected' : '' }}>Beginner</option>
                            <option value="intermediate" {{ old('level', $product->level) == 'intermediate' ? 'selected' : '' }}>Intermediate</option>
                            <option value="advanced" {{ old('level', $product->level) == 'advanced' ? 'selected' : '' }}>Advanced</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="total_lessons" class="form-label">Total Lessons</label>
                        <input type="number" name="total_lessons" id="total_lessons" class="form-control"
                               value="{{ old('total_lessons', $product->total_lessons) }}" min="0">
                    </div>
                </div>
                <div class="form-check mt-2">
                    <input class="form-check-input" type="checkbox" name="certificate_available" id="certificate_available" value="1"
                           {{ old('certificate_available', $product->certificate_available) ? 'checked' : '' }}>
                    <label class="form-check-label" for="certificate_available">
                        Certificate Available
                    </label>
                </div>
            </div>

            <!-- Quantity field -->
            <div class="mb-3" id="quantity_field">
                <label class="form-label">Quantity</label>
                <input type="number" name="quantity" class="form-control" value="{{ old('quantity', $product->quantity) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Image</label><br>
                @if ($product->image)
                    <img src="{{ asset($product->image) }}" alt="Product Image" width="100" class="mb-2">
                @endif
                <input type="file" name="image" class="form-control">
                <small class="text-muted">Leave blank if you don't want to update image.</small>
            </div>
            
            <div class="mb-3">
                <label for="is_featured" class="form-label">Featured Product?</label>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" value="1"
                        {{ $product->is_featured ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_featured">
                        Yes
                    </label>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary">Update Product</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>

    <!-- JavaScript for conditional fields -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const productTypeSelect = document.getElementById('product_type');
            const phoneField = document.getElementById('phone_field');
            const courseFields = document.getElementById('course_fields');
            const quantityField = document.getElementById('quantity_field');
            const phoneInput = document.getElementById('contact_phone');
            const courseLinkInput = document.getElementById('course_link');
            const contactOnlyTypes = ['real_estate'];
            const courseTypes = ['course'];
            
            function toggleFields() {
                // Reset all fields first
                phoneField.style.display = 'none';
                courseFields.style.display = 'none';
                quantityField.style.display = 'block';
                phoneInput.required = false;
                courseLinkInput.required = false;
                
                if (contactOnlyTypes.includes(productTypeSelect.value)) {
                    phoneField.style.display = 'block';
                    phoneInput.required = true;
                } else if (courseTypes.includes(productTypeSelect.value)) {
                    courseFields.style.display = 'block';
                    quantityField.style.display = 'none';
                    courseLinkInput.required = true;
                }
            }
            
            // Initial check on page load
            toggleFields();
            
            // Add event listener for changes
            productTypeSelect.addEventListener('change', toggleFields);
        });
    </script>
@endsection