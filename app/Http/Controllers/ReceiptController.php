<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
 use App\Models\Order;


class ReceiptController extends Controller
{

    //
   
public function show($id)
{
    $order = Order::with('products')->findOrFail($id);

    // prepare products for your blade
    $products = $order->products->map(function ($item) {
        return (object)[
            'name' => $item->name,
            'price' => $item->pivot->price,
            'quantity' => $item->pivot->quantity,
        ];
    });

    return view('receipt', [
        'products' => $products,
        'paid' => $order->paid_amount
    ]);
}
}

