<?php

namespace App\Http\Controllers;

use App\Models\Ciudad;
use App\Models\Pai;
use Illuminate\Http\Request;
use App\Controllers\PaiController;

class CiudadController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */



    public function index()
    {
        // $ciudad = Ciudad::find(1);
        //  $ciudads = Ciudad::paginate(10);
         $ciudads = Ciudad::all();
         // return $ciudad;
         //dd($ciudad->pai);
        return view('admin.ciudad.index', ['ciudads' => $ciudads]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $ciudads=Ciudad::all();
        $pais = Pai::latest()->get();
        //dd($pais);
        return view('admin.ciudad.create',compact('pais','ciudads'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'nombre' => 'required'
        ]);
        // dd($request->all());
        Ciudad::create($request->all());

        return redirect()->route('ciudad.index')->withStatus(__('Ciudad successfully created.'));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Ciudad  $ciudad
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $ciudad = Ciudad::find($id);
        return view('admin.ciudad.show', ['ciudad' => $ciudad]);

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Ciudad  $ciudad
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
/*
        $ciudad=Ciudad::all();
        $pais = Pai::latest()->get();
        //dd($pais);
        return view('admin.ciudad.edit',compact('pais','ciudad'));
        */

        $pais = Pai::all();
        $ciudad = Ciudad::find($id);
        //$var= $pais->nombre;
        //dd($var);
       //dd($ciudad);
       //dd($pais);
        return view('admin.ciudad.edit', compact(['ciudad','pais']));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Ciudad  $ciudad
     * @return \Illuminate\Http\Response
     */
    public function update($id, Request $request)
    {
        $this->validate($request, [
            'nombre' => 'required'
        ]);
        //dd($request);
        // $planta = Planta::find($id);
        $ciudad = Ciudad::find($id);
        $ciudad->update($request->all());

        return redirect()->route('ciudad.index')->withStatus(__('Ciudad successfully updated.'));

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Ciudad  $ciudad
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $ciudad = Ciudad::find($id);
        $ciudad->delete();
        return redirect()->route('ciudad.index')->withStatus(__('Ciudad successfully deleted.'));
    }

}
