<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
 use App\Models\Order;
 use Illuminate\Support\Facades\DB;


class ReceiptController extends Controller
{

public function receipt($sale_id)
{
    // Get sale items
    // $items = DB::table('sale_items')
    //     ->where('sale_id', $sale_id)
    //     ->get();

    $items = DB::table('sale_items')
    ->join('products', 'sale_items.product_id', '=', 'products.id')
    ->where('sale_items.sale_id', $sale_id)
    ->select(
        'products.name as name',
        'sale_items.product_id',
        'sale_items.quantity',
        'sale_items.unit_price'
    )
    ->get();

    // Optional: get sale info (paid, total, etc.)
    $sale = DB::table('sales')
        ->where('id', $sale_id)
        ->first();
//    return "<h1>Receipt</h1>";
    return view('receipt', [
        'products' => $items,
        'paid' => $sale->paid ?? 0,
    ]);
}
}