<?php

namespace App\Http\Controllers\Admin;
use App\Models\Visuales;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
class VisualesController extends Controller
{
    public function index()
    {
        if (!auth()->user()->can('ver visuales')) {
            throw new AuthorizationException('No tienes permiso para ver la lista de registro de somnolencia.');
        }
        $datas = Visuales::all();
        return view('admin.visuales.index', compact('datas'));
    }
    public function create()
    {
        return view('admin.visuales.create');
    }

        public function store(Request $request)
        {
         $request->validate([
            'nombre' => 'required',
            'evento' => 'required'

        ]);

        $socio = Visuales::findOrFail($idSocio);
        $socio->nombres = $request->input('nombres');
        $socio->apellidoPaterno = $request->input('apellidoPaterno');
        $socio->apellidoMaterno = $request->input('apellidoMaterno');
        $socio->numeroMedidor = $request->input('numeroMedidor');
        $socio->direccion = $request->input('direccion');
        $socio->categoria = $request->input('categoria');
        $socio->save();
        return redirect()->route('visuales.index')->with('success', 'Registro realizado exitosamente.');
    }
    public function edit($idSocio)
    {
        $socio = Visuales::find($idSocio);


        return view('visuales.edit', compact(['socio']));
    }


        public function show($idSocio)
        {
            $socio = Visuales::findOrFail($idSocio);
            return view('admin.visuales.show', compact('socio'));

        }


        public function update(Request $request, $idSocio)
        {
            $socio = Visuales::findOrFail($idSocio);
            $socio->nombres = $request->input('nombres');
            $socio->apellidoPaterno = $request->input('apellidoPaterno');
            $socio->apellidoMaterno = $request->input('apellidoMaterno');
            $socio->numeroMedidor = $request->input('numeroMedidor');
            $socio->direccion = $request->input('direccion');
            $socio->categoria = $request->input('categoria');
            $socio->save();
            return redirect()->route('visuales.index', $socio->idSocio)->with('success', 'Socio actualizado correctamente');
        }

    public function destroy($idSocio)
    {
        $socio = Visuales::find($idSocio);
        $socio->delete();

          return redirect()->route('visuales.index')->withStatus(__('Categoria successfully deleted.'));
    }
    public function graficas(Request $request)
    {
         $user = auth()->user();
         if (!auth()->user()->can('ver graficos')) {
            throw new AuthorizationException('No tienes permiso suficientes para ver esta seccion.');
        }
        $year = $request->year;
        $carnet = $request->ciNumber;
        $usuario = User::where('ci', $carnet)->orWhere('ci', $carnet)->first();
        if ($usuario) {
            $userId = $usuario->id;

            $datas = Visuales::where('estado', 'OJOS CERRADOS')
                ->when($year, function ($query) use ($year) {
                    return $query->whereYear('fecha', $year);
                })
                ->when($userId, function ($query) use ($userId) {
                    return $query->where('user_id', $userId);
                })
                ->get();

            $valores = Visuales::where('estado', 'OJOS CERRADOS')
                // ->when($fechas, function ($query) use ($fechas) {
                //     return $query->whereDate('fecha', $fechas);
                // })
                ->when($userId, function ($query) use ($userId) {
                    return $query->where('user_id', $userId);
                })
                ->get();
        } else {
            $datas = Visuales::where('estado', 'OJOS CERRADOS')
            ->when($year, function ($query) use ($year) {
                return $query->whereYear('fecha', $year);
            })
            ->get();

            $valores = Visuales::where('estado', 'OJOS CERRADOS')
            // ->when($fechas, function ($query) use ($fechas) {
            //     return $query->whereDate('fecha', $fechas);
            // })
            ->get();
        }


        $porcentajesPorMes = array_fill(0, 12, 0);
        $porcentajespest = array_fill(0, 12, 0);

        foreach ($datas as $data) {
            $mes = (int) date('n', strtotime($data->fecha));
            $porcentajesPorMes[$mes - 1]++;
        }

        foreach ($valores as $valor) {
            $mes2 = (int) date('n', strtotime($valor->fecha));
            $porcentajespest[$mes2 - 1]++;
        }

        $cantidadParpadeo = $valores->count();
        $cantidadEvento = $datas->count();

        return view('admin.visuales.graficas', compact('porcentajesPorMes', 'cantidadParpadeo', 'usuario', 'cantidadEvento', 'porcentajespest'));

    }



}
