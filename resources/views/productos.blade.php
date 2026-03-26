<h1 class="titulo">🛒 Tienda</h1>

<div id="carrito"></div>
<div id="total"></div>

@if($products->isEmpty())
    <p>No hay productos</p>
@else
<div class="productos">
@foreach ($products as $product)
    <div class="card-producto">
        <h3>{{ $product->name }}</h3>
        <p class="precio">$ {{ $product->price }}</p>
        <button onclick='agregarAlCarrito(@json($product))'>
            Añadir
        </button>
    </div>
@endforeach
</div>
@endif  

<style>
body {
    font-family: Arial, sans-serif;
    margin: 0;
    background: linear-gradient(135deg, #ff7a00, #ff3d00);
    color: #333;
}

/* TITULO */
.titulo {
    text-align: center;
    color: white;
    padding: 20px;
}

/* GRID PRODUCTOS */
.productos {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
    padding: 20px;
}

/* CARD PRODUCTO */
.card-producto {
    background: white;
    border-radius: 15px;
    padding: 15px;
    text-align: center;
    transition: transform 0.2s, box-shadow 0.2s;
}

.card-producto:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 20px rgba(0,0,0,0.2);
}

.card-producto button {
    background: #ff5722;
    border: none;
    color: white;
    padding: 10px;
    border-radius: 20px;
    cursor: pointer;
    transition: 0.3s;
}

.card-producto button:hover {
    background: #e64a19;
}

/* CARRITO */
#carrito {
    padding: 20px;
}

/* CARD CARRITO */
.card {
    background: white;
    margin-bottom: 10px;
    padding: 15px;
    border-radius: 12px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    animation: fadeIn 0.3s ease;
}

/* ANIMACION */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.nombre {
    font-weight: bold;
}

.precio {
    color: #ff3d00;
}

/* CONTROLES */
.controls {
    display: flex;
    align-items: center;
    gap: 10px;
}

.btn {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    border: none;
    background: #ff5722;
    color: white;
    font-size: 18px;
    cursor: pointer;
    transition: transform 0.2s, background 0.2s;
}

.btn:hover {
    background: #e64a19;
    transform: scale(1.1);
}

.btn:active {
    transform: scale(0.9);
}

/* TOTAL */
#total {
    background: white;
    padding: 15px;
    font-size: 20px;
    font-weight: bold;
    position: sticky;
    bottom: 0;
    text-align: center;
    border-top: 3px solid #ff5722;
}
</style>

<script>
let carrito = JSON.parse(localStorage.getItem('carrito')) || [];

mostrarCarrito();

function agregarAlCarrito(product){
    let posicion = carrito.findIndex(item => Number(item.id) === Number(product.id));

    if (posicion === -1) {
        product.cantidad = 1;
        carrito.push(product);
    } else {
        carrito[posicion].cantidad++;
    }

    guardar();
}

function sumar(id){
    let item = carrito.find(p => Number(p.id) === Number(id));
    if(item){
        item.cantidad++;
        guardar();
    }
}

function restar(id){
    let index = carrito.findIndex(p => Number(p.id) === Number(id));

    if(index !== -1){
        carrito[index].cantidad--;

        if(carrito[index].cantidad <= 0){
            carrito.splice(index,1);
        }

        guardar();
    }
}

function guardar(){
    localStorage.setItem("carrito", JSON.stringify(carrito));
    mostrarCarrito();
}

function mostrarCarrito(){
    let div = document.getElementById("carrito");
    let total = 0;

    div.innerHTML = '';

    carrito.forEach(item => {
        let subtotal = item.price * item.cantidad;
        total += subtotal;

        div.innerHTML += `
        <div class="card">
            <div>
                <div class="nombre">${item.name}</div>
                <div class="precio">$${item.price}</div>
                <div>Subtotal: $${subtotal}</div>
            </div>

            <div class="controls">
                <button class="btn" onclick="restar(${item.id})">-</button>
                <span>${item.cantidad}</span>
                <button class="btn" onclick="sumar(${item.id})">+</button>
            </div>
        </div>
        `;
    });

    document.getElementById("total").innerHTML = "Total: $" + total;

    // Botón de checkout (corregido)
    div.innerHTML += `
        <div class="checkout">
            <a href="/checkout">Continuar al pago</a>
        </div>
    `;
}
</script>