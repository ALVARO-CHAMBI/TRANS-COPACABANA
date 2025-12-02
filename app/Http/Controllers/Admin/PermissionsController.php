<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Illuminate\Auth\Access\AuthorizationException;

class PermissionsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (!auth()->user()->can('ver permisos')) {
            throw new AuthorizationException('No tienes permiso suficientes para ver esta seccion.');
        }
        try {
            $permisos = Permission::all();

            $data = [
                'permisos' => $permisos,
            ];

        return view('admin.permisos.index', $data);
    } catch (\Exception $e) {
        return back()->withError($e->getMessage());
    }
    }

    public function create()
    {
        return view('admin.permisos.create');
    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        try {
            $data = new Permission();
            $data->name = $request->nombre;
            $data->guard_name = "web";
            $data->save();
            return redirect()->route('permisos.index')->with('success', 'Permiso creado con éxito.');
            } catch (\Exception $e) {
                return back()->withError($e->getMessage());
            }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
