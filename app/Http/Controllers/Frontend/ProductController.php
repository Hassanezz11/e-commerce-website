<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();
        
        // Handle category filtering
        $category = null;
        if ($request->has('category') && $request->category) {
            $category = Category::find($request->category);
            if ($category) {
                $query->where('category_id', $request->category);
            }
        }
        
        // Handle search if needed
        if ($request->has('search') && $request->search) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
        }
        
        // Handle sorting
        $sort = $request->get('sort', 'featured');
        
        switch ($sort) {
            case 'price_low_high':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high_low':
                $query->orderBy('price', 'desc');
                break;
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            case 'featured':
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }
        
        $products = $query->paginate(12);
        
        return view('frontend.home', compact('products', 'category'));
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        $isFavorited = Auth::check() ? $product->isFavoritedBy(Auth::user()) : false;
        
        return view('frontend.products.show', compact('product', 'isFavorited'));
    }
}
