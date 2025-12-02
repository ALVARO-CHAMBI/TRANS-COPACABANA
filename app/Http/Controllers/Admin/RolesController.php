<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Auth\Access\AuthorizationException;


class RolesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (!auth()->user()->can('ver roles')) {
            throw new AuthorizationException('No tienes permiso suficientes para ver esta seccion.');
        }
        try {
            $roles = Role::all();

            $data = [
                'roles' => $roles,
            ];

        return view('admin.roles.index', $data);
    } catch (\Exception $e) {
        return back()->withError($e->getMessage());
    }
    }
    public function create()
    {
        try {
            $roles = Role::with('permissions')->get();
            $permisions = Permission::all();
            $data = [
                'roles' => $roles,
                'permisions' => $permisions,
            ];

        return view('admin.roles.create', $data);
    } catch (\Exception $e) {
        return back()->withError($e->getMessage());
    }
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
            $role = Role::create([
                'name' => $request->input('nombre'),
                'guard_name' => 'web',
            ]);
            $permissions = $request->input('permissions', []);
            $role->syncPermissions($permissions);

            return redirect()->route('roles.index')->with('success', 'Rol creado con éxito.');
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
