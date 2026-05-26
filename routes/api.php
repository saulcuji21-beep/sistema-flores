<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Controladores
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\CompraController;
use App\Http\Controllers\ReclamoProveedorController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\ConfiguracionController;
use App\Http\Controllers\ProveedorPanelController;

/*
|--------------------------------------------------------------------------
| Auth / Sesión
|--------------------------------------------------------------------------
*/

Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

Route::get('/user', function (Request $request) {
    return $request->user();
});

/*
|--------------------------------------------------------------------------
| Dashboard / Estado del sistema
|--------------------------------------------------------------------------
*/

Route::get('/sistema/estado', function () {
    return response()->json([
        'success' => true,
        'message' => 'Sistema activo',
        'data' => [
            'estado' => 'activo',
            'fecha' => now()->format('Y-m-d H:i:s'),
        ],
    ]);
});

/*
|--------------------------------------------------------------------------
| Clientes
|--------------------------------------------------------------------------
*/

Route::get('/clientes', [ClienteController::class, 'index']);
Route::get('/clientes/{id}', [ClienteController::class, 'show']);
Route::post('/clientes', [ClienteController::class, 'store']);
Route::put('/clientes/{id}', [ClienteController::class, 'update']);
Route::patch('/clientes/{id}', [ClienteController::class, 'update']);
Route::delete('/clientes/{id}', [ClienteController::class, 'destroy']);

/*
|--------------------------------------------------------------------------
| Flores / Productos
|--------------------------------------------------------------------------
*/

Route::get('/productos', [ProductoController::class, 'index']);
Route::get('/productos/{id}', [ProductoController::class, 'show']);
Route::post('/productos', [ProductoController::class, 'store']);
Route::put('/productos/{id}', [ProductoController::class, 'update']);
Route::patch('/productos/{id}', [ProductoController::class, 'update']);
Route::delete('/productos/{id}', [ProductoController::class, 'destroy']);

/*
|--------------------------------------------------------------------------
| Alias para flores
|--------------------------------------------------------------------------
*/

Route::get('/flores', [ProductoController::class, 'index']);
Route::get('/flores/{id}', [ProductoController::class, 'show']);
Route::post('/flores', [ProductoController::class, 'store']);
Route::put('/flores/{id}', [ProductoController::class, 'update']);
Route::patch('/flores/{id}', [ProductoController::class, 'update']);
Route::delete('/flores/{id}', [ProductoController::class, 'destroy']);

/*
|--------------------------------------------------------------------------
| Proveedores
|--------------------------------------------------------------------------
*/

Route::get('/proveedores', [ProveedorController::class, 'index']);
Route::get('/proveedores/{id}', [ProveedorController::class, 'show']);
Route::post('/proveedores', [ProveedorController::class, 'store']);
Route::put('/proveedores/{id}', [ProveedorController::class, 'update']);
Route::patch('/proveedores/{id}', [ProveedorController::class, 'update']);
Route::delete('/proveedores/{id}', [ProveedorController::class, 'destroy']);

/*
|--------------------------------------------------------------------------
| Pedidos / POs
|--------------------------------------------------------------------------
*/

Route::get('/pedidos', [PedidoController::class, 'index']);
Route::get('/pedidos/{id}', [PedidoController::class, 'show']);
Route::post('/pedidos', [PedidoController::class, 'store']);
Route::put('/pedidos/{id}', [PedidoController::class, 'update']);
Route::patch('/pedidos/{id}', [PedidoController::class, 'update']);
Route::delete('/pedidos/{id}', [PedidoController::class, 'destroy']);

/*
|--------------------------------------------------------------------------
| Compras
|--------------------------------------------------------------------------
*/

Route::get('/compras', [CompraController::class, 'index']);
Route::get('/compras/{id}', [CompraController::class, 'show']);
Route::post('/compras', [CompraController::class, 'store']);
Route::put('/compras/{id}', [CompraController::class, 'update']);
Route::patch('/compras/{id}', [CompraController::class, 'update']);
Route::delete('/compras/{id}', [CompraController::class, 'destroy']);

/*
|--------------------------------------------------------------------------
| Reclamos a proveedores
|--------------------------------------------------------------------------
*/

Route::get('/reclamos-proveedores', [ReclamoProveedorController::class, 'index']);
Route::post('/reclamos-proveedores', [ReclamoProveedorController::class, 'store']);

Route::patch('/reclamos-proveedores/{id}/revisado', [ReclamoProveedorController::class, 'marcarRevisado']);

Route::get('/reclamos-proveedores/{id}', [ReclamoProveedorController::class, 'show']);
Route::put('/reclamos-proveedores/{id}', [ReclamoProveedorController::class, 'update']);
Route::patch('/reclamos-proveedores/{id}', [ReclamoProveedorController::class, 'update']);
Route::delete('/reclamos-proveedores/{id}', [ReclamoProveedorController::class, 'destroy']);

Route::get('/reclamos', [ReclamoProveedorController::class, 'index']);
Route::post('/reclamos', [ReclamoProveedorController::class, 'store']);
Route::get('/reclamos/{id}', [ReclamoProveedorController::class, 'show']);
Route::put('/reclamos/{id}', [ReclamoProveedorController::class, 'update']);
Route::patch('/reclamos/{id}', [ReclamoProveedorController::class, 'update']);
Route::delete('/reclamos/{id}', [ReclamoProveedorController::class, 'destroy']);

/*
|--------------------------------------------------------------------------
| Usuarios
|--------------------------------------------------------------------------
| IMPORTANTE:
| Usuarios usa UsuarioController.
| No debe apuntar a RolController.
|--------------------------------------------------------------------------
*/

Route::get('/usuarios', [UsuarioController::class, 'index']);
Route::get('/usuarios/lista', [UsuarioController::class, 'index']);
Route::get('/usuarios/{id}', [UsuarioController::class, 'show']);
Route::post('/usuarios', [UsuarioController::class, 'store']);
Route::put('/usuarios/{id}', [UsuarioController::class, 'update']);
Route::patch('/usuarios/{id}', [UsuarioController::class, 'update']);
Route::delete('/usuarios/{id}', [UsuarioController::class, 'destroy']);
Route::patch('/usuarios/{id}/estado', [UsuarioController::class, 'cambiarEstado']);


/*
|--------------------------------------------------------------------------
| Roles y permisos
|--------------------------------------------------------------------------
| IMPORTANTE:
| Roles usa RolController.
|--------------------------------------------------------------------------
*/

Route::get('/roles', [RolController::class, 'roles']);
Route::get('/roles/lista', [RolController::class, 'roles']);
Route::get('/roles/{id}/permisos', [RolController::class, 'permisosDeRol']);
Route::put('/roles/{id}/permisos', [RolController::class, 'guardarPermisos']);
Route::get('/roles/{id}', [RolController::class, 'show']);
Route::post('/roles', [RolController::class, 'store']);
Route::put('/roles/{id}', [RolController::class, 'update']);
Route::patch('/roles/{id}', [RolController::class, 'update']);
Route::delete('/roles/{id}', [RolController::class, 'destroy']);

Route::get('/permisos', [RolController::class, 'permisos']);

/*
|--------------------------------------------------------------------------
| Configuración
|--------------------------------------------------------------------------
*/

Route::get('/configuracion', [ConfiguracionController::class, 'show']);
Route::post('/configuracion', [ConfiguracionController::class, 'store']);
Route::put('/configuracion', [ConfiguracionController::class, 'update']);
Route::patch('/configuracion', [ConfiguracionController::class, 'update']);

/*
Proveedor
*/


Route::get('/proveedor-panel/datos', [ProveedorPanelController::class, 'datos']);
