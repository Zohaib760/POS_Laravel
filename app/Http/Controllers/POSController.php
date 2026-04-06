<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\ReportController;


class POSController extends Controller
{
    /**
     * Show the POS interface.
     * Displays all available products (with stock > 0).
     */
    public function index()
    {
        $products = Product::where('quantity', '>', 0)->orderBy('name')->get();
        return view('pos.index', compact('products'));
    }

    /**
     * Search for a product by name or barcode (AJAX).
     * Used for barcode scanner simulation.
     */
    public function searchProduct(Request $request)
    {
        $query = $request->input('query');

        $products = Product::where('quantity', '>', 0)
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('barcode', $query); // Exact match for barcode
            })
            ->limit(10)
            ->get();

        return response()->json($products);
    }

   

    /**
     * Process the checkout.
     * Uses a database transaction to ensure data consistency:
     * 1. Validate stock availability
     * 2. Create the Sale record
     * 3. Create SaleItem records
     * 4. Decrement product stock
     */
    public function checkout(Request $request)
    {
        $request->validate([
            'items'              => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity'   => 'required|integer|min:1',
        ]);

        try {
            // Wrap everything in a database transaction
            $sale = DB::transaction(function () use ($request) {
                $totalAmount = 0;
                $saleItems = [];

                foreach ($request->items as $item) {
                    // Lock the product row to prevent race conditions
                    $product = Product::lockForUpdate()->find($item['product_id']);

                    // Check if enough stock is available
                    if ($product->quantity < $item['quantity']) {
                        throw new \Exception(
                            "Insufficient stock for \"{$product->name}\". Available: {$product->quantity}, Requested: {$item['quantity']}"
                        );
                    }

                    $subtotal = $product->price * $item['quantity'];
                    $totalAmount += $subtotal;

                    $saleItems[] = [
                        'product_id' => $product->id,
                        // 'product_name' => $product->name,
                        'quantity'   => $item['quantity'],
                        'unit_price' => $product->price,
                        'subtotal'   => $subtotal,
                    ];

                    // Decrement stock
                    $product->decrement('quantity', $item['quantity']);
                }

                // Create the sale record
                $sale = Sale::create([
                    'user_id'      => auth()->id(),
                    'total_amount' => $totalAmount,
                ]);

                // Create sale item records
                foreach ($saleItems as $saleItem) {
                    $sale->items()->create($saleItem);
                }

                return $sale;
            });


            // Redirect to receipt page after successful checkout
            return response()->json([
                'success' => true,
                'message' => 'Sale completed successfully!',
                'sale_id' => $sale->id,
                'total'   => number_format($sale->total_amount, 2),
                'receipt_url' => route('receipt.show', $sale->id),    
            ],);
            
            // return response()->json([
            //     'success' => true,
            //     'message' => 'Sale completed successfully!',
            //     'sale_id' => $sale->id,
            //     'total'   => number_format($sale->total_amount, 2),
            // ]);

            
            

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}
