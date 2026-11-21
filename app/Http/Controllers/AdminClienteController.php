<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pedido;

class AdminClienteController extends Controller
{
    // Mostrar todos los clientes registrados
    public function index()
    {
        $clientes = User::whereHas('role', function ($query) {
                $query->where('nombre', 'cliente');
            })
            ->withCount('pedidos')
            ->orderByDesc('id')
            ->paginate(10);

        return view('admin.clientes.index', compact('clientes'));
    }

    // Mostrar información e historial de un cliente
    public function show(User $cliente)
    {
        // Verificar que el usuario tenga rol de cliente
        if (!$cliente->role || $cliente->role->nombre !== 'cliente') {
            abort(404, 'Cliente no encontrado.');
        }

        // Obtener los pedidos del cliente
        $pedidos = Pedido::where('user_id', $cliente->id)
            ->orderByDesc('id')
            ->paginate(10);

        // Calcular total de compras no canceladas
        $totalCompras = Pedido::where('user_id', $cliente->id)
            ->whereNotIn('estado', ['cancelado'])
            ->sum('total');

        // Contar pedidos del cliente
        $totalPedidos = Pedido::where('user_id', $cliente->id)
            ->count();

        return view('admin.clientes.show', compact(
            'cliente',
            'pedidos',
            'totalCompras',
            'totalPedidos'
        ));
    }
}