<?php

namespace App\Http\Controllers;

use App\Models\Configuracion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ConfiguracionController extends Controller
{
    public function index()
    {
        try {
            $configuracion = Configuracion::first();

            if (!$configuracion) {
                $configuracion = Configuracion::create([
                    'nombre_sistema' => 'Sistema Flores',
                    'nombre_empresa' => 'Flor Export S.A.',
                    'ruc' => '',
                    'representante' => '',
                    'email' => 'correo@empresa.com',
                    'telefono' => '0999999999',
                    'ciudad' => 'Latacunga',
                    'pais' => 'Ecuador',
                    'direccion' => '',
                    'moneda' => 'USD',
                    'simbolo_moneda' => '$',
                    'formato_fecha' => 'dd/mm/yyyy',
                    'logo' => null,
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Configuración cargada correctamente.',
                'data' => $configuracion
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar configuración.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function guardar(Request $request)
    {
        try {
            $request->validate([
                'nombre_sistema' => 'required|string|max:150',
                'nombre_empresa' => 'nullable|string|max:150',
                'ruc' => 'nullable|string|max:30',
                'representante' => 'nullable|string|max:150',
                'email' => 'nullable|string|max:150',
                'telefono' => 'nullable|string|max:30',
                'ciudad' => 'nullable|string|max:100',
                'pais' => 'nullable|string|max:100',
                'direccion' => 'nullable|string',
                'moneda' => 'nullable|string|max:10',
                'simbolo_moneda' => 'nullable|string|max:10',
                'formato_fecha' => 'nullable|string|max:30',
                'logo_base64' => 'nullable|string',
            ]);

            $configuracion = Configuracion::first();

            if (!$configuracion) {
                $configuracion = new Configuracion();
            }

            $configuracion->nombre_sistema = $request->input('nombre_sistema', 'Sistema Flores');
            $configuracion->nombre_empresa = $request->input('nombre_empresa');
            $configuracion->ruc = $request->input('ruc');
            $configuracion->representante = $request->input('representante');
            $configuracion->email = $request->input('email');
            $configuracion->telefono = $request->input('telefono');
            $configuracion->ciudad = $request->input('ciudad');
            $configuracion->pais = $request->input('pais', 'Ecuador');
            $configuracion->direccion = $request->input('direccion');
            $configuracion->moneda = $request->input('moneda', 'USD');
            $configuracion->simbolo_moneda = $request->input('simbolo_moneda', '$');
            $configuracion->formato_fecha = $request->input('formato_fecha', 'dd/mm/yyyy');

            if ($request->filled('logo_base64')) {
                $rutaLogo = $this->guardarLogoBase64(
                    $request->input('logo_base64'),
                    $configuracion->logo
                );

                if ($rutaLogo) {
                    $configuracion->logo = $rutaLogo;
                }
            }

            $configuracion->save();
            $configuracion->refresh();

            return response()->json([
                'success' => true,
                'message' => 'Configuración guardada correctamente.',
                'data' => $configuracion
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Datos inválidos.',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar configuración.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    private function guardarLogoBase64($base64, $logoAnterior = null)
    {
        if (!$base64 || !str_contains($base64, ';base64,')) {
            return null;
        }

        [$metadata, $contenido] = explode(';base64,', $base64);

        $extension = 'png';

        if (str_contains($metadata, 'image/jpeg') || str_contains($metadata, 'image/jpg')) {
            $extension = 'jpg';
        }

        if (str_contains($metadata, 'image/png')) {
            $extension = 'png';
        }

        if (str_contains($metadata, 'image/webp')) {
            $extension = 'webp';
        }

        $archivo = base64_decode($contenido);

        if (!$archivo) {
            return null;
        }

        if ($logoAnterior) {
            Storage::disk('public')->delete($logoAnterior);
        }

        $nombreArchivo = 'configuracion/logo_' . Str::random(30) . '.' . $extension;

        Storage::disk('public')->put($nombreArchivo, $archivo);

        return $nombreArchivo;
    }
}
