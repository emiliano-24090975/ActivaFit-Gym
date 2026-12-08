<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class InstructorController extends Controller
{
    private function validarSesionInstructor()
    {
        $usuario = session('usuario_activo');
        $tipo = session('tipo');

        if (!$usuario || $tipo !== 'Instructor') {
            return redirect('/')->withErrors([
                'codigo' => 'Acceso denegado. Inicie sesión con una cuenta de Instructor.'
            ]);
        }

        return null;
    }

    private function vistaSinCache(string $vista, array $datos = [])
    {
        return response(view($vista, $datos))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');
    }

    public function dashboard(Request $request)
    {
        if ($redir = $this->validarSesionInstructor()) {
            return $redir;
        }

        $instructor = (object) session('usuario_activo');
        $idInstructor = $instructor->id_Instructor ?? null;

        // 0. LIMPIEZA AUTOMÁTICA DE ASESORÍAS ANTIGUAS (+7 DÍAS)
        $fechaLimiteAsesoria = Carbon::now('America/Mexico_City')->subDays(7)->format('Y-m-d H:i:s');
        DB::connection('mysql')->table('Asesoria')
            ->where('id_Instructor', $idInstructor)
            ->where('fecha_hora', '<', $fechaLimiteAsesoria)
            ->delete();

        // 1. Obtener las clases que imparte este instructor específico
        $clasesImpartidas = DB::connection('mysql')->table('clase')
            ->where('id_Instructor', $idInstructor)
            ->get();

        foreach ($clasesImpartidas as $c) {
            $inscritosCount = DB::connection('mysql')
                ->table('Inscripcion_Clase')
                ->where('id_Clase', $c->id_Clase)
                ->where('estado', '!=', 'Cancelada')
                ->count();
            $c->inscritos_actuales = $inscritosCount;
        }

        // 2. Obtener solicitudes de cambio
        $solicitudes = DB::connection('mysql')->table('SolicitudCambio')
            ->join('clase', 'SolicitudCambio.id_Clase', '=', 'clase.id_Clase')
            ->where('SolicitudCambio.id_Instructor', $idInstructor)
            ->select('SolicitudCambio.*', 'clase.nombre as nombre_clase')
            ->orderBy('SolicitudCambio.fecha', 'desc')
            ->get();

        // 3. MÓDULO DE ASESORÍAS (INSTRUCTOR)
        $bandejaAsesoria = $request->input('bandeja_asesoria', 'Pendientes');
        $ordenAsesoria = $request->input('orden_asesoria', 'fecha_hora');
        $dirAsesoria = $request->input('dir_asesoria', 'asc');

        $asesoriasQuery = DB::connection('mysql')->table('Asesoria')
            ->join('Cliente', 'Asesoria.id_Cliente', '=', 'Cliente.id_Cliente')
            ->where('Asesoria.id_Instructor', $idInstructor)
            ->select('Asesoria.*', 'Cliente.nombre as nombre_cliente');

        if ($bandejaAsesoria === 'Pendientes') {
            $asesoriasQuery->where('Asesoria.estado', 'Pendiente');
        } else {
            $asesoriasQuery->whereIn('Asesoria.estado', ['Realizada', 'Cancelada']);
        }

        if ($ordenAsesoria === 'nombre_cliente') {
            $asesoriasQuery->orderBy('Cliente.nombre', $dirAsesoria);
        } else {
            $asesoriasQuery->orderBy('Asesoria.' . $ordenAsesoria, $dirAsesoria);
        }

        $asesorias = $asesoriasQuery->get();
        $tabActiva = $request->input('tab_activa', 'mis-clases');

        return $this->vistaSinCache('instructor.dashboard', compact(
            'instructor',
            'clasesImpartidas',
            'solicitudes',
            'asesorias',
            'bandejaAsesoria',
            'ordenAsesoria',
            'dirAsesoria',
            'tabActiva'
        ));
    }

    public function solicitarCambio(Request $request)
    {
        if ($redir = $this->validarSesionInstructor()) {
            return $redir;
        }

        $instructor = (object) session('usuario_activo');
        $idInstructor = $instructor->id_Instructor ?? null;

        $request->validate([
            'id_clase' => 'required|string',
            'motivo' => 'required|string|max:500',
        ]);

        $ultimaSolicitud = DB::connection('mysql')->table('SolicitudCambio')
            ->orderBy('idSolicitudCambio', 'desc')
            ->first();

        if ($ultimaSolicitud) {
            $numActual = (int) substr($ultimaSolicitud->idSolicitudCambio, 4);
            $nuevoId = 'SCM-' . str_pad($numActual + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $nuevoId = 'SCM-0001';
        }

        DB::connection('mysql')->table('SolicitudCambio')->insert([
            'idSolicitudCambio' => $nuevoId,
            'motivo' => $request->input('motivo'),
            'fecha' => Carbon::now('America/Mexico_City')->format('Y-m-d H:i:s'),
            'estado' => 'Pendiente',
            'id_Clase' => $request->input('id_clase'),
            'id_Instructor' => $idInstructor,
        ]);

        return redirect()->route('instructor.dashboard', ['tab_activa' => 'solicitudes'])
            ->with('success', "¡Solicitud {$nuevoId} enviada al administrador correctamente!");
    }

    public function actualizarAsesoria(Request $request)
    {
        if ($redir = $this->validarSesionInstructor()) {
            return $redir;
        }

        $idAsesoria = $request->input('id_asesoria');
        $nuevoEstado = $request->input('estado');
        $observaciones = $request->input('observaciones');

        $asesoria = DB::connection('mysql')->table('Asesoria')
            ->where('id_Asesoria', $idAsesoria)
            ->first();

        if (!$asesoria) {
            return back()->withErrors(['msg' => 'Asesoría no encontrada.']);
        }

        if ($asesoria->estado !== 'Pendiente') {
            return back()->withErrors(['msg' => 'Esta asesoría ya fue procesada y no puede ser modificada.']);
        }

        DB::connection('mysql')->table('Asesoria')
            ->where('id_Asesoria', $idAsesoria)
            ->update([
                'estado' => $nuevoEstado,
                'observaciones' => $observaciones ?: 'Sin observaciones'
            ]);

        return redirect()->route('instructor.dashboard', ['tab_activa' => 'asesorias'])
            ->with('success', "¡Asesoría {$idAsesoria} actualizada con éxito!");
    }
}