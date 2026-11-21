<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Pedido;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Total de productos registrados
        $totalProductos = Producto::count();

        // Total de clientes registrados
        $totalClientes = User::whereHas('role', function ($query) {
            $query->where('nombre', 'cliente');
        })->count();

        // Total de pedidos
        $totalPedidos = Pedido::count();

        // Pedidos pendientes
        $pedidosPendientes = Pedido::where(
            'estado', 'pendiente'
        )->count();

        // Ventas de pedidos entregados
        $totalVentas = Pedido::where(
            'estado', 'entregado'
        )->sum('total');

        // Últimos cinco pedidos
        $ultimosPedidos = Pedido::with('user')
            ->orderByDesc('id')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalProductos',
            'totalClientes',
            'totalPedidos',
            'pedidosPendientes',
            'totalVentas',
            'ultimosPedidos'
        ));
    }
}
