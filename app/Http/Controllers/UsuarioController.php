<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Ciudad;
use App\Models\Pai;
use Illuminate\Http\Request;
use App\Controllers\CiudadController;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Access\AuthorizationException;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class UsuarioController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (!auth()->user()->can('ver usuarios')) {
            throw new AuthorizationException('No tienes permiso para ver la lista de usuarios.');
        }

        $user = User::paginate(10);
        // dd($pais);
        return view('admin.usuario.index', ['user' => $user]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //$ciudads=Ciudad::all();
        $usuario = User::all();
        $ciudad = Ciudad::latest()->get();
        $rols = Role::all();
        return view('admin.usuario.create',compact('ciudad','usuario', 'rols'));
    }


    public function store(Request $request)
    {
        // $this->validate($request, [
        //     'nombre' => 'required'
        // ]);
        $this->validate($request, [
            'nombre' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
        $user = User::create([
            'nombre' => $request->nombre,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'activo' => 0,
            'ciudad_id' => 1,
            'rol' => "usuario",
            'activo'  => $request->estado,
         ]);

         $user->roles()->attach($request->rol_id, ['model_type' => 'App\\Models\\User']);

        return redirect()->route('usuario.index')->withStatus(__('User successfully created.')); //
    }


    public function show($id)
    {
        $user = User::find($id);
        return view('admin.usuario.show', ['user' => $user]); //
    }


    public function edit($id, Request $request)
    {

        if (!auth()->user()->can('editar usuarios')) {
            throw new AuthorizationException('No tienes permiso para editar usuarios.');
        }
        $user = User::find($id);
        $ciudad = Ciudad::all();
        return view('admin.usuario.edit', compact(['user']));        //
    }


    public function update( Request $request ,$id)
    {
        // dd($id);
        $user = User::find($id);


        if(isset($request->password) && $request->password != ""){
            $this->validate($request, [
                'password' => ['required', 'string', 'min:8', 'confirmed'],
            ]);
            $user->update([
                'nombre' => $request->nombre,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'activo' => $request->estado,
                'ciudad_id' => $request->ciudad_id,
                'rol' => $request->rol
             ]);
        }else{
            $user->update([
                'nombre' => $request->nombre,
                'email' => $request->email,
                'activo' => $request->estado,
                'ciudad_id' => $request->ciudad_id,
                'rol' => $request->rol
             ]);
        }
        return redirect()->route('usuario.index')->withStatus(__('Usuario successfully updated.'));
    }


    public function destroy($id)
    {
        $user = User::find($id);
        $user->delete();
        return redirect()->route('usuario.index')->withStatus(__('User successfully deleted.'));
    }

}
