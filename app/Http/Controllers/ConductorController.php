<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Visuales;

class ConductorController extends Controller
{
    public function dashboard()
    {
        $usuario = auth()->user();

        // Obtener registros de somnolencia del conductor
        $registrosSomnolencia = Visuales::where('user_id', $usuario->id)
                                      ->orderBy('fecha', 'desc')
                                      ->take(10)
                                      ->get();

        $cantidadRegistros = Visuales::where('user_id', $usuario->id)->count();

        return view('conductor.dashboard', compact('usuario', 'registrosSomnolencia', 'cantidadRegistros'));
    }

    public function vehiculo()
    {
        return view('conductor.vehiculo');
    }

    public function ruta()
    {
        return view('conductor.ruta');
    }

    public function perfil()
    {
        $usuario = auth()->user();
        return view('conductor.perfil', compact('usuario'));
    }

    public function visuales()
    {
        $usuario = auth()->user();

        // Obtener todos los registros de somnolencia del conductor actual
        $datas = Visuales::where('user_id', $usuario->id)
                        ->orderBy('fecha', 'desc')
                        ->get();

        return view('admin.visuales.index', compact('datas'));
    }

    public function graficas(Request $request)
    {
        $usuario = auth()->user();
        $año = $request->get('year', date('Y')); // Por defecto año actual
        $mes = $request->get('month'); // Mes opcional

        // Query base para el conductor actual
        $query = Visuales::where('user_id', $usuario->id)
                        ->where('estado', 'OJOS CERRADOS')
                        ->whereYear('fecha', $año);

        // Si se especifica un mes, filtrar por ese mes
        if ($mes) {
            $query->whereMonth('fecha', $mes);
        }

        $datas = $query->get();

        // Query para todos los tipos de eventos (para $valores)
        $queryValores = Visuales::where('user_id', $usuario->id)
                              ->whereYear('fecha', $año);

        if ($mes) {
            $queryValores->whereMonth('fecha', $mes);
        }

        $valores = $queryValores->get();

        $porcentajesPorMes = array_fill(0, 12, 0);
        $porcentajespest = array_fill(0, 12, 0);

        // Llenar datos para $porcentajesPorMes (solo OJOS CERRADOS)
        foreach ($datas as $data) {
            $mesIndex = (int) date('n', strtotime($data->fecha));
            $porcentajesPorMes[$mesIndex - 1]++;
        }

        // Llenar datos para $porcentajespest (todos los eventos)
        foreach ($valores as $valor) {
            $mesIndex = (int) date('n', strtotime($valor->fecha));
            $porcentajespest[$mesIndex - 1]++;
        }

        $cantidadParpadeo = $valores->count();
        $cantidadEvento = $datas->count();

        return view('conductor.graficas', compact('porcentajesPorMes', 'cantidadParpadeo', 'usuario', 'cantidadEvento', 'porcentajespest', 'año', 'mes'));
    }
}
