<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PedidoPdfController;
use App\Http\Controllers\CompraPdfController;
use App\Http\Controllers\ProveedorPdfController;
use App\Http\Controllers\ProveedorPanelController;

/*
|--------------------------------------------------------------------------
| Rutas principales de vistas
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/dashboard', function () {
    return view('dashboard.index');
})->name('dashboard');

/*
|--------------------------------------------------------------------------
| Clientes
|--------------------------------------------------------------------------
*/

Route::get('/clientes', function () {
    return view('clientes.index');
})->name('clientes.index');

/*
|--------------------------------------------------------------------------
| Productos / Flores
|--------------------------------------------------------------------------
*/

Route::get('/productos', function () {
    return view('productos.index');
})->name('productos.index');

Route::get('/flores', function () {
    return view('productos.index');
})->name('flores.index');

/*
|--------------------------------------------------------------------------
| Proveedores
|--------------------------------------------------------------------------
*/

Route::get('/proveedores', function () {
    return view('proveedores.index');
})->name('proveedores.index');

/*
|--------------------------------------------------------------------------
| Compras
|--------------------------------------------------------------------------
*/

Route::get('/compras', function () {
    return view('compras.index');
})->name('compras.index');

/*
|--------------------------------------------------------------------------
| Pedidos / POs
|--------------------------------------------------------------------------
*/

Route::get('/pedidos', function () {
    return view('pedidos.index');
})->name('pedidos.index');

/*
|--------------------------------------------------------------------------
| Reclamos a proveedores
|--------------------------------------------------------------------------
*/

Route::get('/reclamos-proveedores', function () {
    return view('reclamos_proveedores.index');
})->name('reclamos.proveedores.index');

/*
|--------------------------------------------------------------------------
| Panel del proveedor
|--------------------------------------------------------------------------
*/

Route::get('/proveedor-panel', function () {
    return view('proveedor_panel.index');
})->name('proveedor.panel');

Route::get('/panel-proveedor', function () {
    return view('proveedor_panel.index');
})->name('panel.proveedor');

/*
|--------------------------------------------------------------------------
| Configuración
|--------------------------------------------------------------------------
*/

Route::get('/configuracion', function () {
    return view('configuracion.index');
})->name('configuracion.index');

/*
|--------------------------------------------------------------------------
| Usuarios y roles
|--------------------------------------------------------------------------
| Tu carpeta real es:
| resources/views/usuarios_roles
|--------------------------------------------------------------------------
*/

Route::get('/usuarios-roles', function () {
    return view('usuarios_roles.index');
})->name('usuarios.roles.index');

/*
|--------------------------------------------------------------------------
| Reportes
|--------------------------------------------------------------------------
*/

Route::get('/reportes', function () {
    return view('reportes.index');
})->name('reportes.index');

/*
|--------------------------------------------------------------------------
| PDFs de pedidos
|--------------------------------------------------------------------------
| Tus vistas PDF están en:
| resources/views/pdf/pedidos/pedido.blade.php
|--------------------------------------------------------------------------
*/

Route::get('/pedidos/pdf/{id}', [PedidoPdfController::class, 'ver'])
    ->name('pedidos.pdf.ver');

Route::get('/pedidos/pdf/{id}/descargar', [PedidoPdfController::class, 'descargar'])
    ->name('pedidos.pdf.descargar');

/*
|--------------------------------------------------------------------------
| PDFs de compras
|--------------------------------------------------------------------------
| Tus vistas PDF están en:
| resources/views/pdf/compras/compra.blade.php
|--------------------------------------------------------------------------
*/

Route::get('/compras/pdf/{id}', [CompraPdfController::class, 'ver'])
    ->name('compras.pdf.ver');

Route::get('/compras/pdf/{id}/descargar', [CompraPdfController::class, 'descargar'])
    ->name('compras.pdf.descargar');


Route::get('/proveedores/pdf/{id}', [ProveedorPdfController::class, 'ver'])
    ->name('proveedores.pdf.ver');

Route::get('/proveedores/pdf/{id}/descargar', [ProveedorPdfController::class, 'descargar'])
    ->name('proveedores.pdf.descargar');

    /*
    Proveedor
    */
Route::get('/proveedor', [ProveedorPanelController::class, 'index'])
    ->name('proveedor.index');

Route::get('/proveedor/panel', [ProveedorPanelController::class, 'index'])
    ->name('proveedor.panel');
