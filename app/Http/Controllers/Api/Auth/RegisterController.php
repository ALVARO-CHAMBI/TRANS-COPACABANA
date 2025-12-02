<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Musicas;
use Illuminate\Http\Request;
use Laravel\Passport\Client;
use Illuminate\Support\Facades\Validator;
use App\Models\Visuales;
use App\Models\Movimiento_boca;
use Carbon\Carbon;

class RegisterController extends Controller
{
    use IssueTokenTrait;

    private $client;

    public function __construct(){
        $this->client = Client::find(1);
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required',
            'email' => 'required|unique:users,email',
            'password' => 'required|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 400);
        }

        $user = User::create([
            'nombre' => $request->input('nombre'),
            'ci' => $request->input('ci'),
            'telefono' => $request->input('telefono'),
            'email' => $request->input('email'),
            'apellido' => $request->input('apellido'),
            'password' => bcrypt($request->input('password')),
            'rol' => "root",
            'ciudad_id' => 1,
            'activo' => 0,
            'numero_placa' => $request->input('numero_placa'),
            'email_verified_at' => now(),
        ]);

        if (!$user) {
            return response()->json(['message' => 'Error al crear el usuario'], 500);
        }
        $token = auth()->login($user);

        // if (!$token) {
        //     return response()->json(['message' => 'Error al autenticar al usuario'], 500);
        // }

        return response()->json(['message' => 'Login exitoso', 'success' => true, 'access_token' => $token], 200);
    }

    protected function respondWithToken($token)
    {
        if ($token) {
            return response()->json([
                'access_token' => $token,
                'token_type' => 'bearer',
                'success' => true,
                'expires_in' => auth()->factory()->getTTL() * 60,
            ]);
        } else {
            return response()->json(['message' => 'Registro exitoso, pero no se pudo autenticar al usuario'], 200);
        }
    }
    public function storeSong(Request $request)
    {
        try {
            $archivo = $request->file('archivo');
            $rutaArchivo = $archivo->store('canciones');
            $data = new Musicas;
            $data->nombre = $request->input('nombre');
            $data->archivo = $rutaArchivo;
            $data->tipo = $request->input('tipo');
            $data->save();
            return response()->json(['message' => 'Canción guardada con éxito'], 201);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al guardar la canción'], 500);
        }
    }
    public function listcanciones()
    {
        $datas = Musicas::all();
        return response()->json(['message' => 'Listado exitoso', 'success' => true, 'data' => $datas], 200);
    }
    public function getmusic($id)
    {
        $data = Musicas::find($id);
        return response()->json(['message' => 'Listado exitoso', 'success' => true, 'data' => $data], 200);
    }
    public function storeear(Request $request)
    {
        $data = new Visuales();
        $data->user_id = $request->user_id;
        $data->fecha =  Carbon::now('America/La_Paz');
        $data->hora =  Carbon::now('America/La_Paz');
        $data->estado = "OJOS CERRADOS";
        $data->save();
        return response()->json(['message' => 'Registro exitoso', 'success' => true, 'data' => $data], 200);
    }
    public function storemar(Request $request)
    {
        $data = new Movimiento_boca();
        $data->user_id = $request->user_id;
        $data->fecha =  Carbon::now('America/La_Paz');
        $data->hora =  Carbon::now('America/La_Paz');
        $data->estado = "BOSTEZO";
        $data->save();
        return response()->json(['message' => 'Registro exitoso', 'success' => true, 'data' => $data], 200);
    }
}
