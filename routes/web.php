
<?php

use App\Http\Controllers\AdminClienteController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminPedidoController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PagoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});

require __DIR__ . '/auth.php';

Route::middleware(['auth', 'role:administrador'])->group(function () {

    Route::get('/admin', [AdminDashboardController::class, 'index'])
        ->name('admin.index');

    Route::resource('categorias', CategoriaController::class)
        ->except(['show']);

    Route::resource('productos', ProductoController::class)
        ->except(['show']);

    Route::get('/admin/pedidos', [AdminPedidoController::class, 'index'])
        ->name('admin.pedidos.index');

    Route::get('/admin/pedidos/{pedido}', [AdminPedidoController::class, 'show'])
        ->name('admin.pedidos.show');

    Route::put('/admin/pedidos/{pedido}/estado', [AdminPedidoController::class, 'actualizarEstado'])
        ->name('admin.pedidos.estado');

    Route::get('/admin/clientes', [AdminClienteController::class, 'index'])
        ->name('admin.clientes.index');

    Route::get('/admin/clientes/{cliente}', [AdminClienteController::class, 'show'])
        ->name('admin.clientes.show');

});

Route::get('/catalogo', [CatalogoController::class, 'index'])
    ->name('catalogo.index');

Route::get('/catalogo/{producto}', [CatalogoController::class, 'show'])
    ->name('catalogo.show');

Route::middleware(['auth', 'role:cliente'])->group(function () {

    Route::get('/carrito', [CarritoController::class, 'index'])
        ->name('carrito.index');

    Route::post('/carrito/agregar', [CarritoController::class, 'agregar'])
        ->name('carrito.agregar');

    Route::put('/carrito/{id}', [CarritoController::class, 'actualizar'])
        ->name('carrito.actualizar');

    Route::delete('/carrito/{id}', [CarritoController::class, 'eliminar'])
        ->name('carrito.eliminar');

    Route::delete('/carrito', [CarritoController::class, 'vaciar'])
        ->name('carrito.vaciar');

    Route::get('/pago', [PagoController::class, 'index'])
        ->name('pago.index');

    Route::post('/pago/procesar', [PagoController::class, 'procesar'])
        ->name('pago.procesar');

    Route::get('/mis-pedidos', [PedidoController::class, 'index'])
        ->name('pedidos.index');

    Route::post('/pedidos/finalizar', [PedidoController::class, 'finalizar'])
        ->name('pedidos.finalizar');

    Route::get('/mis-pedidos/{pedido}', [PedidoController::class, 'show'])
        ->name('pedidos.show');

});
