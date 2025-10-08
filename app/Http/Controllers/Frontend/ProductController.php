<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::where('is_active', true)->with('category');
        
        // Filter by categories
        if ($request->has('categories')) {
            $query->whereIn('category_id', $request->categories);
        }
        
        // Filter by price range
        if ($request->has('price_range')) {
            $query->where('price', '<=', $request->price_range);
        }
        
        // Filter featured products
        if ($request->has('featured')) {
            $query->where('is_featured', true);
        }
        
        // Sorting
        switch ($request->get('sort', 'newest')) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'name':
                $query->orderBy('name', 'asc');
                break;
            default:
                $query->latest();
                break;
        }
        
        $products = $query->paginate(12);
        $categories = Category::all();
        
        return view('frontend.products.index', compact('products', 'categories'));
    }

    public function show($id)
    {
        $product = Product::with('category')->findOrFail($id);
        return view('frontend.products.show', compact('product'));
    }
}