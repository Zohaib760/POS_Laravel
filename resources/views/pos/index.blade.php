@extends('layouts.app')
@section('page-title', 'Point of Sale')

@section('content')
@push('styles')
<style>
    .pos-search-box {
        background: var(--surface);
        border: 2px solid var(--primary);
        border-radius: var(--radius);
        padding: 1rem 1.25rem;
        box-shadow: 0 0 0 4px rgba(99,102,241,.1);
        margin-bottom: 1.25rem;
    }
    .pos-search-box input {
        font-size: 1.1rem; border: none; outline: none;
        width: 100%; background: transparent;
    }
    .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: .75rem; }
    .product-tile {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 1rem;
        cursor: pointer;
        transition: all .25s cubic-bezier(.4,0,.2,1);
        text-align: center;
        animation: tileIn .4s ease backwards;
        position: relative;
        overflow: hidden;
    }
    .product-tile::before {
        content: '';
        position: absolute; inset: 0;
        background: radial-gradient(circle at center, rgba(99,102,241,.12) 0%, transparent 70%);
        opacity: 0;
        transition: opacity .3s ease;
    }
    .product-tile:hover::before { opacity: 1; }
    .product-tile:hover {
        border-color: var(--primary);
        box-shadow: 0 8px 20px rgba(99,102,241,.15);
        transform: translateY(-4px) scale(1.02);
    }
    .product-tile:active {
        transform: scale(.95);
        transition: transform .1s;
    }
    .product-tile .product-icon {
        transition: transform .3s ease;
    }
    .product-tile:hover .product-icon {
        transform: scale(1.2) rotate(-5deg);
    }
    @keyframes tileIn {
        from { opacity: 0; transform: scale(.9) translateY(10px); }
        to { opacity: 1; transform: scale(1) translateY(0); }
    }
    /* Stagger tiles */
    .product-tile:nth-child(1) { animation-delay: .02s; }
    .product-tile:nth-child(2) { animation-delay: .04s; }
    .product-tile:nth-child(3) { animation-delay: .06s; }
    .product-tile:nth-child(4) { animation-delay: .08s; }
    .product-tile:nth-child(5) { animation-delay: .10s; }
    .product-tile:nth-child(6) { animation-delay: .12s; }
    .product-tile:nth-child(7) { animation-delay: .14s; }
    .product-tile:nth-child(8) { animation-delay: .16s; }
    .product-tile:nth-child(9) { animation-delay: .18s; }
    .product-tile:nth-child(10) { animation-delay: .20s; }
    .product-tile:nth-child(11) { animation-delay: .22s; }
    .product-tile:nth-child(12) { animation-delay: .24s; }
    .product-tile:nth-child(13) { animation-delay: .26s; }
    .product-tile:nth-child(14) { animation-delay: .28s; }
    .product-tile .product-name { font-size: .85rem; font-weight: 600; margin-bottom: .25rem; }
    .product-tile .product-price { font-size: .95rem; color: var(--primary); font-weight: 700; }
    .product-tile .product-stock { font-size: .7rem; color: var(--text-muted); }

    .cart-section {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        display: flex; flex-direction: column;
        height: 100%;
    }
    .cart-header {
        padding: 1rem 1.25rem;
        border-bottom: 1px solid var(--border);
        display: flex; align-items: center; justify-content: space-between;
    }
    .cart-body { flex: 1; overflow-y: auto; padding: 0; }
    .cart-item {
        display: flex; align-items: center; gap: .75rem;
        padding: .75rem 1.25rem;
        border-bottom: 1px solid var(--border);
        animation: cartItemIn .3s ease;
        transition: all .2s ease;
    }
    .cart-item:hover { background: rgba(99,102,241,.03); }
    .cart-item:last-child { border-bottom: none; }
    @keyframes cartItemIn {
        from { opacity: 0; transform: translateX(20px); }
        to { opacity: 1; transform: translateX(0); }
    }
    .cart-item .item-name { font-size: .85rem; font-weight: 500; flex: 1; }
    .cart-item .item-qty {
        display: flex; align-items: center; gap: .35rem;
    }
    .cart-item .item-qty input {
        width: 50px; text-align: center; border: 1px solid var(--border);
        border-radius: 6px; font-size: .8rem; padding: .25rem;
    }
    .cart-item .item-subtotal { font-weight: 600; font-size: .85rem; min-width: 70px; text-align: right; }
    .cart-item .item-remove {
        color: var(--danger); cursor: pointer; font-size: 1rem;
        background: none; border: none; padding: 0;
    }
    .cart-footer {
        padding: 1rem 1.25rem;
        border-top: 2px solid var(--border);
        background: var(--surface-2);
        border-radius: 0 0 var(--radius) var(--radius);
    }
    .cart-total {
        display: flex; justify-content: space-between; align-items: center;
        font-size: 1.15rem; font-weight: 700; margin-bottom: .75rem;
    }
    .cart-empty {
        text-align: center; padding: 2rem; color: var(--text-muted);
    }

    /* Success Modal */
    .success-overlay {
        position: fixed; inset: 0; background: rgba(0,0,0,.5);
        backdrop-filter: blur(4px);
        z-index: 9999; display: none; align-items: center; justify-content: center;
    }
    .success-overlay.show { display: flex; }
    .success-modal {
        background: #fff; border-radius: 20px; padding: 2.5rem;
        text-align: center; max-width: 380px; width: 90%;
        animation: successPop .4s cubic-bezier(.4,0,.2,1);
        box-shadow: 0 25px 60px rgba(0,0,0,.2);
    }
    .success-modal .success-check {
        width: 72px; height: 72px; border-radius: 50%;
        background: linear-gradient(135deg, #10b981, #34d399);
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 2rem; color: #fff; margin-bottom: .75rem;
        animation: checkBounce .5s ease .2s backwards;
    }
    @keyframes successPop {
        from { transform: scale(.7) translateY(20px); opacity: 0; }
        50% { transform: scale(1.03); }
        to { transform: scale(1) translateY(0); opacity: 1; }
    }
    @keyframes checkBounce {
        from { transform: scale(0) rotate(-45deg); }
        60% { transform: scale(1.2) rotate(5deg); }
        to { transform: scale(1) rotate(0); }
    }
</style>
@endpush

<div class="row g-3">
    {{-- Left: Product Selection --}}
    <div class="col-lg-7">
        {{-- Barcode / Search Input --}}
        <div class="pos-search-box">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-upc-scan" style="font-size:1.25rem; color:var(--primary);"></i>
                <input type="text" id="barcodeInput" placeholder="Scan barcode or search product..."
                       autocomplete="off" autofocus>
            </div>
        </div>

        {{-- Product Grid --}}
        <div class="product-grid" id="productGrid">
            @foreach($products as $product)
            <div class="product-tile" onclick="addToCart({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->price }}, {{ $product->quantity }})">
                <div class="mb-2">
                    <i class="bi bi-box-seam product-icon" style="font-size:1.5rem; color:var(--primary); opacity:.6;"></i>
                </div>
                <div class="product-name">{{ $product->name }}</div>
                <div class="product-price">Rs {{ number_format($product->price, 2) }}</div>
                <div class="product-stock">Stock: {{ $product->quantity }}</div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Right: Cart --}}
    <div class="col-lg-5">
        <div class="cart-section">
            <div class="cart-header">
                <h6 class="mb-0 fw-semibold"><i class="bi bi-cart3 me-1"></i> Current Sale</h6>
                <button class="btn btn-sm btn-outline-danger" style="border-radius:6px; font-size:.75rem;" onclick="clearCart()">
                    <i class="bi bi-trash me-1"></i> Clear
                </button>
            </div>
            <div class="cart-body" id="cartBody">
                <div class="cart-empty" id="cartEmpty">
                    <i class="bi bi-cart-x" style="font-size:2.5rem;"></i>
                    <p class="mt-2 mb-0" style="font-size:.85rem;">No items in cart.<br>Click a product to add it.</p>
                </div>
            </div>
            <div class="cart-footer">
                <div class="cart-total">
                    <span>Total</span>
                    <span id="cartTotal">Rs 0.00</span>
                </div>
                <button class="btn btn-primary w-100 py-2" id="checkoutBtn" onclick="processCheckout()" disabled>
                    <i class="bi bi-credit-card me-1"></i> Process Sale
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Success Modal --}}
<div class="success-overlay" id="successOverlay">
    <div class="success-modal">
        <div class="success-check">
            <i class="bi bi-check-lg"></i>
        </div>
        <h5 class="fw-bold mb-1">Sale Complete!</h5>
        <p class="text-muted mb-1" style="font-size:.9rem;">Transaction #<span id="saleId"></span></p>
        <p class="fw-bold mb-3" style="font-size:1.4rem; color:var(--primary);">Total: Rs<span id="saleTotal"></span></p>
        <button class="btn btn-primary px-4 py-2" onclick="closeSaleModal()">
            <i class="bi bi-plus-lg me-1"></i> New Sale
        </button>
        
    </div>
</div>

@push('scripts')
<script>
    // ── Cart State ──────────────────────────────
    let cart = {}; // { productId: { name, price, qty, maxStock } }

    // ── Add to Cart ─────────────────────────────
    function addToCart(id, name, price, maxStock) {
        if (cart[id]) {
            if (cart[id].qty >= maxStock) {
                showToast(`Cannot add more "${name}". Only ${maxStock} in stock.`, 'warning');
                return;
            }
            cart[id].qty++;
        } else {
            cart[id] = { name, price, qty: 1, maxStock };
        }
        renderCart();
        // Brief pulse on the total
        const totalEl = document.getElementById('cartTotal');
        totalEl.style.transform = 'scale(1.15)';
        totalEl.style.color = 'var(--primary)';
        setTimeout(() => { totalEl.style.transform = 'scale(1)'; totalEl.style.color = ''; }, 200);
    }

    // ── Update Quantity ─────────────────────────
    function updateQty(id, newQty) {
        newQty = parseInt(newQty);
        if (isNaN(newQty) || newQty < 1) {
            delete cart[id];
        } else if (newQty > cart[id].maxStock) {
            alert(`Only ${cart[id].maxStock} in stock.`);
            cart[id].qty = cart[id].maxStock;
        } else {
            cart[id].qty = newQty;
        }
        renderCart();
    }

    // ── Remove from Cart ────────────────────────
    function removeItem(id) {
        delete cart[id];
        renderCart();
    }

    // ── Clear Cart ──────────────────────────────
    function clearCart() {
        cart = {};
        renderCart();
    }

    // ── Render Cart ─────────────────────────────
    function renderCart() {
        const body = document.getElementById('cartBody');
        const empty = document.getElementById('cartEmpty');
        const totalEl = document.getElementById('cartTotal');
        const checkoutBtn = document.getElementById('checkoutBtn');

        const items = Object.keys(cart);

        if (items.length === 0) {
            body.innerHTML = `<div class="cart-empty" id="cartEmpty">
                <i class="bi bi-cart-x" style="font-size:2.5rem;"></i>
                <p class="mt-2 mb-0" style="font-size:.85rem;">No items in cart.<br>Click a product to add it.</p>
            </div>`;
            totalEl.textContent = 'Rs 0.00';
            checkoutBtn.disabled = true;
            return;
        }

        let html = '';
        let total = 0;

        items.forEach(id => {
            const item = cart[id];
            const subtotal = item.price * item.qty;
            total += subtotal;

            html += `
            <div class="cart-item">
                <div class="item-name">${item.name}</div>
                <div class="item-qty">
                    <button class="btn btn-sm btn-outline-secondary" style="padding:0 .4rem; border-radius:6px; font-size:.75rem;" onclick="updateQty(${id}, ${item.qty - 1})">−</button>
                    <input type="number" value="${item.qty}" min="1" max="${item.maxStock}"
                           onchange="updateQty(${id}, this.value)">
                    <button class="btn btn-sm btn-outline-secondary" style="padding:0 .4rem; border-radius:6px; font-size:.75rem;" onclick="updateQty(${id}, ${item.qty + 1})">+</button>
                </div>
                <div class="item-subtotal">Rs ${subtotal.toFixed(2)}</div>
                <button class="item-remove" onclick="removeItem(${id})"><i class="bi bi-x-lg"></i></button>
            </div>`;
        });

        body.innerHTML = html;
        totalEl.textContent = 'Rs ' + total.toFixed(2);
        checkoutBtn.disabled = false;
    }

    // ── Checkout ────────────────────────────────
    async function processCheckout() {
        const items = Object.keys(cart).map(id => ({
            product_id: parseInt(id),
            quantity: cart[id].qty
        }));

        if (items.length === 0) return;

        const btn = document.getElementById('checkoutBtn');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Processing...';

        try {
            const res = await fetch('{{ route("pos.checkout") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ items })
            });

            const data = await res.json();

            if (data.success) {

                document.getElementById('saleId').textContent = data.sale_id;
                document.getElementById('saleTotal').textContent = data.total;
                document.getElementById('successOverlay').classList.add('show');
                showToast('Sale #' + data.sale_id + ' completed — Rs' + data.total, 'success');

    // 🔥 OPEN RECEIPT + PRINT
    const win = window.open('', '_blank'); // open first (avoid popup block)
    win.location.href = data.receipt_url;
    setTimeout(() => {
        win.print();
    }, 800);
                cart = {};
                renderCart();
            } else {
                showToast(data.message, 'danger');
            }
        } catch (err) {
            alert('Network error. Please try again.');
        }

        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-credit-card me-1"></i> Process Sale';
    }

    // ── Close Sale Modal ────────────────────────
    function closeSaleModal() {
        document.getElementById('successOverlay').classList.remove('show');
        location.reload(); // Refresh to update stock numbers
    }

    // ── Barcode / Search Filter ─────────────────
    document.getElementById('barcodeInput').addEventListener('input', function() {
        const query = this.value.toLowerCase().trim();
        document.querySelectorAll('.product-tile').forEach(tile => {
            const name = tile.querySelector('.product-name').textContent.toLowerCase();
            tile.style.display = name.includes(query) ? '' : 'none';
        });
    });

    // Handle barcode scanner (Enter key triggers exact search)
    document.getElementById('barcodeInput').addEventListener('keydown', async function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            const query = this.value.trim();
            if (!query) return;

            try {
                const res = await fetch('{{ route("pos.search") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ query })
                });

                const products = await res.json();
                if (products.length === 1) {
                    // Auto-add if barcode matches exactly one product
                    const p = products[0];
                    addToCart(p.id, p.name, parseFloat(p.price), p.quantity);
                    this.value = '';
                    // Reset grid filter
                    document.querySelectorAll('.product-tile').forEach(tile => tile.style.display = '');
                } else if (products.length === 0) {
                    alert('No product found for: ' + query);
                }
            } catch (err) {
                console.error('Search error:', err);
            }
        }
    });
</script>
@endpush
@endsection
