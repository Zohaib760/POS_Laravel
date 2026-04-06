<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>POS Receipt</title>
  <script src="https://cdn.tailwindcss.com"></script>

  <style>
    /* Print Optimization for 80mm thermal printer */
    @media print {
      body {
        background: white;
      }
      .no-print {
        display: none;
      }
      .receipt {
        width: 80mm;
        box-shadow: none;
        border: none;
      }
    }
  </style>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

  <!-- Print Button -->
  <div class="no-print absolute top-5 right-5">
    <button onclick="window.print()" class="bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700">
      🖨️ Print Receipt
    </button>
  </div>

  <div class="receipt bg-white w-80 rounded-2xl shadow-xl p-5 text-sm">
    <!-- Header -->
    <div class="text-center border-b pb-3">
      <h1 class="text-lg font-bold">Hassan General Store</h1>
      <p class="text-xs text-gray-500">Inventory POS System</p>
      <p class="text-xs text-gray-400">Date: {{ now()->format('d M Y, h:i A') }}</p>
    </div>
  
     

     
    <!-- Items -->
    {{-- <div class="mt-3 space-y-1">
      @php $subtotal = 0; @endphp

      @foreach($products as $product)
        @php
          $lineTotal = $product->unit_price * $product->quantity;
          $subtotal += $lineTotal;
        @endphp
       
        <div class="flex justify-between">
          <span>{{ $product->name }} x{{ $product->quantity }}</span>
          <span>{{ number_format($lineTotal, 2) }}</span>
        </div>
      @endforeach
    </div> --}}

    <table class="w-full text-xs mt-3">
  <thead>
    <tr class="border-b">
      <th class="text-left">Item</th>
      <th class="text-center">Qty</th>
      <th class="text-right">Price</th>
      <th class="text-right">Total</th>
    </tr>
  </thead>
  <tbody>
    @php $subtotal = 0; @endphp

    @foreach($products as $product)
      @php
        $lineTotal = $product->unit_price * $product->quantity;
        $subtotal += $lineTotal;
      @endphp

      <tr>
        <td class="text-left">{{ $product->name }}</td>
        <td class="text-center">{{ $product->quantity }}</td>
        <td class="text-right">Rs {{ number_format($product->unit_price, 2) }}</td>
        <td class="text-right">Rs {{ number_format($lineTotal, 2) }}</td>
      </tr>
    @endforeach
  </tbody>
</table>

    <!-- Divider -->
    <div class="border-t my-2"></div>

    <!-- Totals -->
    @php
      $taxRate = 0.05;
      $tax = $subtotal * $taxRate;
      $total = $subtotal + $tax;
    @endphp

    <div class="space-y-1">
      <div class="flex justify-between">
        <span>Subtotal</span>
        <span>{{ number_format($subtotal, 2) }}</span>
      </div>
      <div class="flex justify-between">
        <span>Tax (5%)</span>
        <span>{{ number_format($tax, 2) }}</span>
      </div>
      <div class="flex justify-between font-bold text-base border-t pt-1">
        <span>Total</span>
        <span>{{ number_format($total, 2) }}</span>
      </div>
    </div>

    <!-- Payment -->
    {{-- @php
      $paid = $paid ?? 0;
      $change = $paid - $total;
    @endphp --}}

    {{-- <div class="border-t mt-2 pt-2">
      <div class="flex justify-between">
        <span>Paid</span>
        <span>{{ number_format($paid, 2) }}</span>
      </div>
      <div class="flex justify-between">
        <span>Change</span>
        <span>{{ number_format($change, 2) }}</span>
      </div>
    </div> --}}

    <!-- Footer -->
    <div class="text-center mt-3 text-xs">
      <p>Thank you for your purchase!</p>
      <p>Visit again</p>
    </div>
  </div>

</body>
</html>
