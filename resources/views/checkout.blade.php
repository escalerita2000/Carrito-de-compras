<style>
* { box-sizing: border-box; margin: 0; padding: 0; }

.checkout-wrapper {
    max-width: 520px;
    margin: 2rem auto;
    padding: 0 1rem;
    font-family: sans-serif;
}

h1 {
    font-size: 22px;
    font-weight: 500;
    color: #1a1a1a;
    margin-bottom: 1.5rem;
}

.alert {
    padding: 10px 14px;
    border-radius: 8px;
    font-size: 14px;
    margin-bottom: 1rem;
}
.alert-success { background: #eaf3de; color: #3b6d11; border: 0.5px solid #97c459; }
.alert-error   { background: #fcebeb; color: #a32d2d; border: 0.5px solid #f09595; }

.card {
    background: #fff;
    border: 0.5px solid #e0ddd5;
    border-radius: 12px;
    overflow: hidden;
}

.card-header {
    padding: 1rem 1.25rem;
    border-bottom: 0.5px solid #e0ddd5;
}
.card-header .titulo { font-size: 15px; font-weight: 500; color: #1a1a1a; }
.card-header .subtitulo { font-size: 13px; color: #666; margin-top: 2px; }

.product-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 1.25rem;
    border-bottom: 0.5px solid #e0ddd5;
}
.product-row:last-of-type { border-bottom: none; }

.product-name { font-size: 15px; font-weight: 500; color: #1a1a1a; }
.product-qty  { font-size: 13px; color: #666; margin-top: 2px; }
.product-price { font-size: 15px; font-weight: 500; color: #1a1a1a; }

.card-footer {
    padding: 1rem 1.25rem;
    background: #f5f4f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.total-label  { font-size: 13px; color: #666; }
.total-amount { font-size: 20px; font-weight: 500; color: #1a1a1a; }

.btn-submit {
    width: 100%;
    margin-top: 1rem;
    padding: 12px;
    background: #e85d04;
    color: #fff;
    border: none;
    border-radius: 8px;
    font-size: 15px;
    font-weight: 500;
    cursor: pointer;
    transition: background 0.15s;
}
.btn-submit:hover  { background: #c44d03; }
.btn-submit:active { transform: scale(0.98); }

.empty {
    padding: 2rem 1.25rem;
    text-align: center;
    color: #666;
    font-size: 14px;
}
</style>

<div class="checkout-wrapper">
    <h1>Checkout</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    <form action="/checkout" method="POST">
        @csrf
        <div class="card">
            <div class="card-header">
                <div class="titulo">Resumen del pedido</div>
                <div class="subtitulo" id="item-count"></div>
            </div>
            <div id="products"></div>
            <div class="card-footer">
                <span class="total-label">Total</span>
                <span class="total-amount" id="total">$0</span>
            </div>
        </div>
        <button type="submit" class="btn-submit">Enviar pedido</button>
    </form>
</div>

<script>
let carrito = JSON.parse(localStorage.getItem('carrito')) || [];
let divProducts = document.getElementById('products');
let totalEl = document.getElementById('total');
let countEl = document.getElementById('item-count');

if (carrito.length === 0) {
    divProducts.innerHTML = '<div class="empty">Tu carrito está vacío.</div>';
} else {
    let total = 0;
    carrito.forEach((product, index) => {
        const subtotal = product.cantidad * product.price;
        total += subtotal;
        divProducts.innerHTML += `
            <div class="product-row">
                <div>
                    <div class="product-name">${product.name}</div>
                    <div class="product-qty">Cantidad: ${product.cantidad}</div>
                </div>
                <span class="product-price">$${subtotal.toFixed(2)}</span>
                <input type="hidden" name="products[${index}][id]" value="${product.id}">
                <input type="hidden" name="products[${index}][cantidad]" value="${product.cantidad}">
                <input type="hidden" name="products[${index}][precio]" value="${product.price}">
            </div>`;
    });
    totalEl.textContent = '$' + total.toFixed(2);
    countEl.textContent = carrito.length + ' producto(s)';
}
</script>