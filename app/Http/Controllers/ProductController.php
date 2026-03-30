<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of products.
     * Supports search by name or barcode.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $products = Product::when($search, function ($query, $search) {
            return $query->where('name', 'like', "%{$search}%")
                         ->orWhere('barcode', 'like', "%{$search}%");
        })
        ->orderBy('name')
        ->paginate(15);

        return view('products.index', compact('products', 'search'));
    }

    /**
     * Show the form for creating a new product.
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Store a newly created product in the database.
     */
    public function store(Request $request)
    {
        // Validate product data
        $validated = $request->validate([
            'name'                => 'required|string|max:255',
            'price'               => 'required|numeric|min:0',
            'quantity'            => 'required|integer|min:0',
            'barcode'             => 'nullable|string|max:50|unique:products,barcode',
            'low_stock_threshold' => 'nullable|integer|min:0',
        ]);

        // Set default threshold if not provided
        $validated['low_stock_threshold'] = $validated['low_stock_threshold'] ?? 10;

        // Create product in database
        Product::create($validated);

        return redirect()->route('products.index')
            ->with('success', 'Product created successfully!');
    }

    /**
     * Show the form for editing a product.
     */
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    /**
     * Update the specified product in the database.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name'                => 'required|string|max:255',
            'price'               => 'required|numeric|min:0',
            'quantity'            => 'required|integer|min:0',
            'barcode'             => 'nullable|string|max:50|unique:products,barcode,' . $product->id,
            'low_stock_threshold' => 'nullable|integer|min:0',
        ]);

        $validated['low_stock_threshold'] = $validated['low_stock_threshold'] ?? 10;

        // Update product in database
        $product->update($validated);

        return redirect()->route('products.index')
            ->with('success', 'Product updated successfully!');
    }

    /**
     * Remove the specified product from the database.
     */
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Product deleted successfully!');
    }
}
