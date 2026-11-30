<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function mostrarLogin()
    {
        return view('auth.login');
    }

    public function verificarAcceso(Request $request)
    {
        $request->validate([
            'tipo'     => 'required|string',
            'codigo'   => 'required|string',
            'password' => 'required|string',
        ]);

        $tipo = $request->input('tipo');
        $codigo = trim($request->input('codigo'));
        $passwordIngresada = $request->input('password');

        switch ($tipo) {
            case 'Cliente':
                $tabla = 'Cliente';
                $campoId = 'id_Cliente';
                $ruta = '/catalogo';
                break;
            case 'Recepcionista':
                $tabla = 'Recepcionista';
                $campoId = 'id_Recepcionista';
                $ruta = '/recepcion';
                break;
            case 'Instructor':
                $tabla = 'Instructor';
                $campoId = 'id_Instructor';
                $ruta = '/instructor';
                break;
            case 'Admin':
                $tabla = 'Administrador';
                $campoId = 'id_Admin';
                $ruta = '/admin';
                break;
            default:
                return back()
                    ->withInput($request->only('tipo', 'codigo'))
                    ->withErrors(['codigo' => 'Tipo de usuario no válido.']);
        }

        $usuario = DB::connection('mysql')
            ->table($tabla)
            ->where($campoId, $codigo)
            ->first();

        if (!$usuario || empty($usuario->password) || !Hash::check($passwordIngresada, $usuario->password)) {
            return back()
                ->withInput($request->only('tipo', 'codigo'))
                ->withErrors(['codigo' => 'Código o contraseña incorrectos para este tipo de usuario.']);
        }

        session([
            'usuario_activo' => $usuario,
            'tipo'           => $tipo,
        ]);

        return redirect($ruta);
    }
}