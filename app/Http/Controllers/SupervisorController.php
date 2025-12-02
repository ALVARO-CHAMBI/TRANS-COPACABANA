<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class SupervisorController extends Controller
{
    public function dashboard()
    {
        $conductores = User::where('role', 'conductor')->where('is_active', true)->count();
        $totalUsuarios = User::count();
        $conductoresActivos = User::where('role', 'conductor')->where('is_active', true)->get();

        return view('supervisor.dashboard', compact('conductores', 'totalUsuarios', 'conductoresActivos'));
    }

    public function conductores()
    {
        $conductores = User::where('role', 'conductor')->get();
        return view('supervisor.conductores', compact('conductores'));
    }

    public function reportes()
    {
        return view('supervisor.reportes');
    }

    public function vehiculos()
    {
        return view('supervisor.vehiculos');
    }

    public function monitoreo()
    {
        return view('supervisor.monitoreo');
    }
}
