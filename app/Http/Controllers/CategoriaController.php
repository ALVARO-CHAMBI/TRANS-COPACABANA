<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Image;
use File;
use Illuminate\Auth\Access\AuthorizationException;

class CategoriaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (!auth()->user()->can('ver categorias')) {
            throw new AuthorizationException('No tienes permiso para este modulo.');
        }
         $categoria = Categoria::paginate(3);
         //dd($pais);
         return view('admin.categoria.index', ['categoria' => $categoria]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.categoria.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request ->validate([
            'imagen' => 'required|image'
        ]);

        $requestData = $request->all();
        $mensaje = "Guardado correctamente";
        if ($request->hasFile('imagen') ){
            $nombre= Str::random(10) . $request->file('imagen')->getClientOriginalName();
            // $path = storage_path() . '\app\public\imagenes/' . $nombre;
            $imagen = Image::make($request->file('imagen'))->resize(200, null, function ($constraint) {
                $constraint->aspectRatio();
            });
            $path = 'imagenes/categorias/';
            if(!File::isDirectory($path)){
                File::makeDirectory($path, 0777, true, true);
            }
            $ruta = $path.$nombre;
            if ($imagen->save($ruta)) { //gugar y verifica q se guarde la imagen
                $requestData["imagen"] = $ruta; //cambia el valor del atributo imagen por la ruta de la imagen donde se esta guardando la imagen
                Categoria::create($requestData);
            } else {
                $mensaje = "Error al guardar la imagen nose puedo crear la categoria";
            }
        }

                //return redirect()->route('categoria.index')->withStatus(__('categoria successfully created.'));

        // $this->validate($request, [
        //     'nombre' => 'required'
        // ]);
        // dd($request->all());

        //$data['imagen'] = "imagen";
        // Categoria::create($request->all());


        return redirect()->route('categoria.index')->withStatus(__($mensaje));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Categoria  $categoria
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $categoria = Categoria::find($id);
        return view('admin.categoria.show', ['categoria' => $categoria]);
    }

    public function edit($id)
    {
        $categoria = Categoria::find($id);


        return view('admin.categoria.edit', compact(['categoria']));
    }
    public function update( $id , Request $request   )
    {
        //dd($categoria);
        $this->validate($request, [
            'nombre' => 'required'
        ]);
        //dd($request);
        // $planta = Planta::find($id);
       // dd($request->hasFile('img'));
        $requestData = $request->all();
        $categoria = Categoria::find($id);

        $mensaje='categoria actualizada corectamente';
        //dd($request->hasFile('imagen'));
        //dd($request->hasFile('imagen'));
        if ($request->hasFile('imagen') ){
            $nombre= Str::random(10) . $request->file('imagen')->getClientOriginalName();
            // $path = storage_path() . '\app\public\imagenes/' . $nombre;
            $imagen = Image::make($request->file('imagen'))->resize(200, null, function ($constraint) {
                $constraint->aspectRatio();
            });
            $path = 'imagenes/categorias/';
            if(!File::isDirectory($path)){
                File::makeDirectory($path, 0777, true, true);
            }
            $ruta = $path.$nombre;
            if ($imagen->save($ruta)){
                $requestData["imagen"] = $ruta;
                if($categoria->imagen && !File::delete($categoria->imagen)){
                    $mensaje='pais actualizado sin eliminar la imagen';
                }
            } else {
                $mensaje='pais actualizado sin imagen';
            }
        }
         //dd($categoria->update($requestData)) ;
        $categoria->update($requestData);


       // $categoria->update($request->all());

        return redirect()->route('categoria.index')->withStatus(__($mensaje));
    }




    public function destroy($id)
    {
        $categoria = Categoria::find($id);
        $categoria->delete();
          // $planta = Planta::find($id);
         // $id->delete();

          return redirect()->route('categoria.index')->withStatus(__('Categoria successfully deleted.'));
    }
}
