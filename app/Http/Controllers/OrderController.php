<?php
namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $productos = $request->input('products');

        if (!$productos || count($productos) === 0) {
            return back()->with('error', 'No se pudo crear la orden, el carrito está vacío');
        }

        $orden = new Order();
        $orden->user_id = 1;
        $orden->metodo_pago = 'Tarjeta';
        $orden->total = 0;
        $orden->save();

        return back()->with('success', 'Orden creada correctamente');
    }
}