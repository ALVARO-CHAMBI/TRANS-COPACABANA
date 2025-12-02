<?php

namespace App\Http\Controllers;

use App\Models\Pai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Image;
use File;


class PaiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $pais = Pai::all();
        //dd($pais);
        return view('admin.pais.index', ['pais' => $pais]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.pais.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
   /* public function store(Request $request)
    {
        $request ->validate([
            'imagen' => 'required|image'
           ]);

           $requestData = $request->all();

        $nombre= Str::random(10) . $request->file('imagen')->getClientOriginalName();
        $ruta = storage_path() . '\app\public\imagenes/' . $nombre;

        //dd( $ruta);
        Image::make($request->file('imagen'))
                      ->resize(50, null, function ($constraint) {
            $constraint->aspectRatio();
        })
        ->save($ruta);

        $url = '/storage/imagenes/' . $nombre;
        $requestData["imagen"] = $url;
                Pai::create($requestData);


        /*$request ->validate([
         'imagen' => 'required|image|max:2048'
        ]);

        $requestData = $request->all();

        $imagenes =  $request->file('imagen') ->store('public/imagenes');
        $url = Storage::url($imagenes);
        $requestData["imagen"] = $url;
                Pai::create($requestData);*/





         /*$this->validate($request, [
            'imagen' => 'required',
            'nombre' => 'required',
        ]);

        $mensaje = "Guardado correctamente";
        $requestData = $request->all();

        if ($request->hasFile("imagen")) { //verifica si existel el campo imagen y que sea de tipo archivo
            $imagen = $request->file("imagen");
            $filename1 = $imagen->getClientOriginalName();
            $extencion1 = $imagen->getClientOriginalExtension();
            $fileName1 = rand(0, 10)."-".date("his")."-".rand(0, 10).".".$extencion1;
            $path1 = "imgPais/";
            if (!file_exists($path1)) {
                mkdir($path1, 0777, true);
            }
            //Intervetion Image utilizando el cambio de atributos
            $rutaImagen = $path1.$fileName1;//especificar una ruta donde se guarda la imagen
            $imagen = Image::make($imagen); //guarda la imagen tal cual
            $imagen = Image::make($imagen)->resize(1000, null, function ($constraint) {
                $constraint->aspectRatio();
            }); // redimensiona a la imagen a las dimensiones q especifiquemos
            if ($imagen->save($rutaImagen)) { //gugar y verifica q se guarde la imagen
                $requestData["imagen"] = $rutaImagen; //cambia el valor del atributo imagen por la ruta de la imagen donde se esta guardando la imagen
                Pai::create($requestData);
            } else {
                $mensaje = "Error al guardar la imagen nose puedo crear el pais";
            }
        }

        return redirect()->route('pais.index')->withStatus(__($mensaje));

*/
//return redirect()->route('pais.index');

        /*$this->validate($request, [
            'nombre' => 'required'
        ]);
        // dd($request->all());
        Pai::create($request->all());

        return redirect()->route('pais.index')->withStatus(__('Pais successfully created.'));
    }*/

    public function store(Request $request)
    {
        // $request->validate([
        //     'upload.*' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        // ]);
        $this->validate($request, [
            'imagen' => 'required',
            'nombre' => 'required',
        ]);
        $mensaje = "Guardado correctamente";
        $requestData = $request->all();
        if ($request->hasFile("imagen")) { //verifica si existel el campo imagen y que sea de tipo archivo
            $imagen = $request->file("imagen");
            // $filename1 = $imagen->getClientOriginalName();
            $extencion1 = $imagen->getClientOriginalExtension();
            $nombre = rand(0, 10)."-".date("his")."-".rand(0, 10).".".$extencion1;
            $path = 'imagenes/paises/';
            if(!File::isDirectory($path)){
                File::makeDirectory($path, 0777, true, true);
            }
            $ruta = $path.$nombre;
            $imagen = Image::make($imagen)->resize(1000, null, function ($constraint) {
                $constraint->aspectRatio();
            }); // redimensiona a la imagen a las dimensiones q especifiquemos
            if ($imagen->save($ruta)) { //gugar y verifica q se guarde la imagen
                $requestData["imagen"] = $ruta; //cambia el valor del atributo imagen por la ruta de la imagen donde se esta guardando la imagen
                Pai::create($requestData);
            } else {
                $mensaje = "Error al guardar la imagen nose puedo crear el pais";
            }
        }

        return redirect()->route('pais.index')->withStatus(__($mensaje));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Pai  $pai
     * @return \Illuminate\Http\Response
     */
    public function show(Pai $pai)
    {
        return view('admin.pais.show', ['pai' => $pai]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Pai  $pai
     * @return \Illuminate\Http\Response
     */
    public function edit(Pai $pai)
    {
       // dd($pai);
        return view('admin.pais.edit', compact(['pai']));
    }

    // public function edit2($id)
    // {
    //     $pai = Pai::find($id);
    //     return view('admin.planta.edit', compact(['pai']));
    // }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Pai  $pai
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Pai $pai)
    {
        // $request->validate([
        //     'upload.*' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        // ]);
        //  dd($pai);
        $this->validate($request, [
            'nombre' => 'required'
        ]);
        $requestData = $request->all();
        //dd($request);
        $mensaje='pais actualizado corectamente';
        if ($request->hasFile('imagen') ){
            $mensaje= 'existe imagen';
            $nombre= Str::random(10) . $request->file('imagen')->getClientOriginalName();
            // $path = storage_path() . '\app\public\imagenes/' . $nombre;
            $imagen = Image::make($request->file('imagen'))->resize(200, null, function ($constraint) {
                $constraint->aspectRatio();
            });
            $path = 'imagenes/paises/';
            if(!File::isDirectory($path)){
                File::makeDirectory($path, 0777, true, true);
            }
            $ruta = $path.$nombre;
            if ($imagen->save($ruta)){
                $requestData["imagen"] = $ruta;
                if($pai->imagen && !File::delete($pai->imagen)){
                    $mensaje='pais actualizado sin eliminar la imagen';
                }
            } else {
                $mensaje='pais actualizado sin imagen';
            }
        }
         //dd($mensage) ;
        $pai->update($requestData);

       return redirect()->route('pais.index')->withStatus(__($mensaje));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Pai  $pai
     * @return \Illuminate\Http\Response    
     */
    public function destroy(Pai $pai)
    {
        // $planta = Planta::find($id);
        $mensaje = 'Pais successfully deleted.';
        if (count($pai->ciudads)>0){
             $mensaje = 'pais no puede ser eliminado por que tiene realcion con alguna ciudad';

        } else {
            $pai->delete();

        }
        return redirect()->route('pais.index')->withStatus(__($mensaje));
    }
}
