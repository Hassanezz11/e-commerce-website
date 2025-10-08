<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->paginate(15);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'product_type' => 'required|in:produit,real_estate,course',
            'contact_phone' => 'required_if:product_type,real_estate|nullable|string|max:20',
            'course_link' => 'required_if:product_type,course|nullable|url|max:255',
            'instructor_name' => 'nullable|string|max:255',
            'duration' => 'nullable|string|max:100',
            'level' => 'nullable|in:beginner,intermediate,advanced',
            'total_lessons' => 'nullable|integer|min:0',
            'quantity' => $request->product_type === 'course'
    ? 'nullable|integer|min:0'
    : 'required_if:product_type,produit,real_estate|integer|min:0',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'nullable|string',
            'is_featured' => 'nullable|boolean',
            'certificate_available' => 'nullable|boolean'
        ]);

        // Handle image upload
        $imagePath = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            // Use public_html as the destination
            $image->move($_SERVER['DOCUMENT_ROOT'] . '/images/products', $imageName);
            $imagePath = '/images/products/' . $imageName;
        }

        $productData = [
            'name' => $request->name,
            'category_id' => $request->category_id,
            'price' => $request->price,
            'product_type' => $request->product_type,
            'image' => $imagePath,
            'description' => $request->description,
            'is_featured' => $request->has('is_featured') ? 1 : 0,
            'is_active' => true
        ];

        // Handle product type specific fields
        if ($request->product_type === 'real_estate') {
            $productData['contact_phone'] = $request->contact_phone;
            $productData['quantity'] = $request->quantity ?? 1; // Properties usually have quantity 1
        } elseif ($request->product_type === 'course') {
            $productData['course_link'] = $request->course_link;
            $productData['instructor_name'] = $request->instructor_name;
            $productData['duration'] = $request->duration;
            $productData['level'] = $request->level;
            $productData['total_lessons'] = $request->total_lessons;
            $productData['certificate_available'] = $request->has('certificate_available') ? 1 : 0;
            $productData['quantity'] = 0; // Courses don't need quantity
        } else {
            $productData['quantity'] = $request->quantity;
        }

        Product::create($productData);

        return redirect()->route('admin.products.index')
            ->with('success', 'Product created successfully!');
    }

    public function show(Product $product)
    {
        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'product_type' => 'required|in:produit,real_estate,course',
            'contact_phone' => 'required_if:product_type,real_estate|nullable|string|max:20',
            'course_link' => 'required_if:product_type,course|nullable|url|max:255',
            'instructor_name' => 'nullable|string|max:255',
            'duration' => 'nullable|string|max:100',
            'level' => 'nullable|in:beginner,intermediate,advanced',
            'total_lessons' => 'nullable|integer|min:0',
            'quantity' => 'required_if:product_type,produit,real_estate|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'nullable|string',
            'is_featured' => 'nullable|boolean',
            'certificate_available' => 'nullable|boolean'
        ]);

        $data = [
            'name' => $request->name,
            'category_id' => $request->category_id,
            'price' => $request->price,
            'product_type' => $request->product_type,
            'description' => $request->description,
            'is_featured' => $request->has('is_featured') ? 1 : 0
        ];

        // Handle product type specific fields
        if ($request->product_type === 'real_estate') {
            $data['contact_phone'] = $request->contact_phone;
            $data['quantity'] = $request->quantity ?? 1;
            // Clear course fields
            $data['course_link'] = null;
            $data['instructor_name'] = null;
            $data['duration'] = null;
            $data['level'] = null;
            $data['total_lessons'] = null;
            $data['certificate_available'] = false;
        } elseif ($request->product_type === 'course') {
            $data['course_link'] = $request->course_link;
            $data['instructor_name'] = $request->instructor_name;
            $data['duration'] = $request->duration;
            $data['level'] = $request->level;
            $data['total_lessons'] = $request->total_lessons;
            $data['certificate_available'] = $request->has('certificate_available') ? 1 : 0;
            $data['quantity'] = 0;
            // Clear real estate fields
            $data['contact_phone'] = null;
        } else {
            $data['quantity'] = $request->quantity;
            // Clear other type fields
            $data['contact_phone'] = null;
            $data['course_link'] = null;
            $data['instructor_name'] = null;
            $data['duration'] = null;
            $data['level'] = null;
            $data['total_lessons'] = null;
            $data['certificate_available'] = false;
        }

        // Handle image upload if new image provided
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($product->image && file_exists(public_path($product->image))) {
                unlink(public_path($product->image));
            }
            
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            // Use public_html as the destination
            $image->move($_SERVER['DOCUMENT_ROOT'] . '/images/products', $imageName);
            $data['image'] = '/images/products/' . $imageName;
        }

        $product->update($data);

        return redirect()->route('admin.products.index')
            ->with('success', 'Product updated successfully!');
    }

    public function destroy(Product $product)
    {
        // Delete image if exists
        if ($product->image && file_exists(public_path($product->image))) {
            unlink(public_path($product->image));
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Product deleted successfully!');
    }
}