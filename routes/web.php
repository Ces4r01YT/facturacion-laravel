<?php

use App\Http\Controllers\ArticuloController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ConsultaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DevolucionController;
use App\Http\Controllers\FacturaController;
use App\Http\Controllers\ProveedorController;
use Illuminate\Support\Facades\Route;

Route::get('/', DashboardController::class)->name('dashboard');

// Clientes (incluye búsqueda: /clientes?q=texto)
Route::resource('clientes', ClienteController::class)->except(['show']);

// Proveedores
Route::resource('proveedores', ProveedorController::class)
    ->parameters(['proveedores' => 'proveedor'])->except(['show']);

// Artículos + actualización de stock
Route::get('articulos/{articulo}/stock', [ArticuloController::class, 'stockForm'])->name('articulos.stock');
Route::put('articulos/{articulo}/stock', [ArticuloController::class, 'stockUpdate'])->name('articulos.stock.update');
Route::resource('articulos', ArticuloController::class)->except(['show']);

// Facturación
Route::resource('facturas', FacturaController::class)->only(['index', 'create', 'store', 'show']);

// Devoluciones
Route::get('devoluciones', [DevolucionController::class, 'index'])->name('devoluciones.index');
Route::get('devoluciones/crear', [DevolucionController::class, 'create'])->name('devoluciones.create');
Route::post('devoluciones', [DevolucionController::class, 'store'])->name('devoluciones.store');

// Consultas
Route::prefix('consultas')->name('consultas.')->group(function () {
    Route::get('ventas', [ConsultaController::class, 'ventas'])->name('ventas');
    Route::get('stock', [ConsultaController::class, 'stock'])->name('stock');
    Route::get('mas-vendidos', [ConsultaController::class, 'masVendidos'])->name('vendidos');
});
