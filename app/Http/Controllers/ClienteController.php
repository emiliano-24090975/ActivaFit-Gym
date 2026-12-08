<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ClienteController extends Controller
{
    private function validarSesionCliente()
    {
        $usuario = session('usuario_activo');
        $tipo = session('tipo');

        if (!$usuario || $tipo !== 'Cliente') {
            return redirect('/')->withErrors([
                'codigo' => 'Acceso denegado. Inicie sesión con una cuenta de Cliente.'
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

    private function obtenerIdCliente($usuarioSesion): ?string
    {
        if (!$usuarioSesion) {
            return null;
        }
        $obj = (object) $usuarioSesion;
        return $obj->id_Cliente ?? $obj->id_cliente ?? $obj->id ?? null;
    }

    private function obtenerEstadoMembresia($usuarioSesion): array
    {
        $idCliente = $this->obtenerIdCliente($usuarioSesion);
        $clienteDb = null;

        if ($idCliente) {
            $clienteDb = DB::connection('mysql')
                ->table('Cliente')
                ->leftJoin('Membresia', 'Cliente.id_Membresia', '=', 'Membresia.id_Membresia')
                ->where('Cliente.id_Cliente', $idCliente)
                ->select('Cliente.*', 'Membresia.nombre_plan')
                ->first();
        }

        $datos = $clienteDb ?? (object) $usuarioSesion;

        $fechaVencimientoRaw = $datos->fecha_vencimiento
            ?? $datos->vencimiento_membresia
            ?? $datos->fecha_fin
            ?? null;

        $membresiaInfo = [
            'tipo' => $datos->nombre_plan ?? $datos->membresia ?? $datos->tipo_membresia ?? 'Estándar',
            'fecha_vencimiento' => $fechaVencimientoRaw,
            'estado' => 'Sin fecha registrada',
            'dias_restantes' => null,
            'vigente' => false,
        ];

        if ($fechaVencimientoRaw) {
            $hoy = Carbon::now('America/Mexico_City')->startOfDay();
            $vence = Carbon::parse($fechaVencimientoRaw, 'America/Mexico_City')->startOfDay();
            $diffDias = $hoy->diffInDays($vence, false);

            $membresiaInfo['fecha_vencimiento'] = $vence->format('Y-m-d');
            $membresiaInfo['dias_restantes'] = $diffDias;

            if ($diffDias < 0) {
                $membresiaInfo['estado'] = 'Vencida';
                $membresiaInfo['vigente'] = false;
            } elseif ($diffDias <= 7) {
                $membresiaInfo['estado'] = 'Por vencer';
                $membresiaInfo['vigente'] = true;
            } else {
                $membresiaInfo['estado'] = 'Vigente';
                $membresiaInfo['vigente'] = true;
            }
        }

        return $membresiaInfo;
    }

    public function dashboard(Request $request)
    {
        if ($redir = $this->validarSesionCliente()) {
            return $redir;
        }

        $cliente = (object) session('usuario_activo');
        $idCliente = $this->obtenerIdCliente($cliente);

        $disciplinaFiltro = $request->input('disciplina', 'Todas');
        $fechaFiltro = $request->input('fecha', Carbon::now('America/Mexico_City')->format('Y-m-d'));

        Carbon::setLocale('es');
        $carbonDate = Carbon::parse($fechaFiltro, 'America/Mexico_City');
        $diaSemanaSeleccionado = ucfirst($carbonDate->translatedFormat('l'));

        $query = DB::connection('mysql')->table('clase')
            ->join('instructor', 'clase.id_Instructor', '=', 'instructor.id_Instructor')
            ->select('clase.*', 'instructor.nombre as nombre_instructor', 'instructor.especialidad');

        if ($disciplinaFiltro && $disciplinaFiltro != 'Todas') {
            $query->where('instructor.especialidad', $disciplinaFiltro);
        }

        $clasesCrudas = $query->get();

        $diasOrden = ['Lunes' => 1, 'Martes' => 2, 'Miércoles' => 3, 'Jueves' => 4, 'Viernes' => 5, 'Sábado' => 6, 'Domingo' => 7];
        $numDiaSeleccionado = $diasOrden[$diaSemanaSeleccionado] ?? 0;

        $clasesFiltradasPorFecha = [];
        foreach ($clasesCrudas as $c) {
            $diasClase = trim($c->dias_semana);
            $coincideFecha = false;

            if (str_contains($diasClase, ' a ')) {
                $partes = explode(' a ', $diasClase);
                $diaInicio = trim($partes[0]);
                $diaFin = trim($partes[1]);

                $numInicio = $diasOrden[$diaInicio] ?? 0;
                $numFin = $diasOrden[$diaFin] ?? 0;

                if ($numInicio <= $numFin) {
                    if ($numDiaSeleccionado >= $numInicio && $numDiaSeleccionado <= $numFin) {
                        $coincideFecha = true;
                    }
                } else {
                    if ($numDiaSeleccionado >= $numInicio || $numDiaSeleccionado <= $numFin) {
                        $coincideFecha = true;
                    }
                }
            } else {
                if (strcasecmp($diasClase, $diaSemanaSeleccionado) == 0) {
                    $coincideFecha = true;
                }
            }

            if ($coincideFecha) {
                $clasesFiltradasPorFecha[] = $c;
            }
        }

        $clases = [];
        foreach ($clasesFiltradasPorFecha as $c) {
            $inscritosCount = DB::connection('mysql')
                ->table('Inscripcion_Clase')
                ->where('id_Clase', $c->id_Clase)
                ->where('estado', '!=', 'Cancelada')
                ->count();

            $c->inscritos_actuales = $inscritosCount;
            $c->esta_llena = $inscritosCount >= $c->cupo_maximo;

            $yaInscrito = DB::connection('mysql')
                ->table('Inscripcion_Clase')
                ->where('id_Clase', $c->id_Clase)
                ->where('id_Cliente', $idCliente)
                ->where('estado', '!=', 'Cancelada')
                ->exists();

            $c->usuario_inscrito = $yaInscrito;
            $clases[] = $c;
        }

        $misInscripciones = DB::connection('mysql')
            ->table('Inscripcion_Clase')
            ->join('clase', 'Inscripcion_Clase.id_Clase', '=', 'clase.id_Clase')
            ->join('instructor', 'clase.id_Instructor', '=', 'instructor.id_Instructor')
            ->where('Inscripcion_Clase.id_Cliente', $idCliente)
            ->where('Inscripcion_Clase.estado', '!=', 'Cancelada')
            ->select('clase.*', 'instructor.nombre as nombre_instructor', 'Inscripcion_Clase.fecha_Reserva', 'Inscripcion_Clase.estado', 'Inscripcion_Clase.id_Reserva')
            ->get();

        $asesorias = DB::connection('mysql')->table('Asesoria')
            ->join('instructor', 'Asesoria.id_Instructor', '=', 'instructor.id_Instructor')
            ->where('Asesoria.id_Cliente', $idCliente)
            ->select('Asesoria.*', 'instructor.nombre as nombre_instructor')
            ->orderBy('Asesoria.fecha_hora', 'desc')
            ->get();

        $instructores = DB::connection('mysql')->table('Instructor')->get();
        $tabActiva = $request->input('tab_activa', 'catalogo');

        $membresiaInfo = $this->obtenerEstadoMembresia($cliente);

        $idsClasesInteres = collect($misInscripciones)->pluck('id_Clase')->filter()->unique()->values();

        $notificacionesCambios = collect();
        if ($idsClasesInteres->isNotEmpty()) {
            $notificacionesCambios = DB::connection('mysql')->table('SolicitudCambio')
                ->join('clase', 'SolicitudCambio.id_Clase', '=', 'clase.id_Clase')
                ->whereIn('SolicitudCambio.id_Clase', $idsClasesInteres)
                ->where('SolicitudCambio.estado', 'Aprobada')
                ->select(
                    'SolicitudCambio.idSolicitudCambio',
                    'SolicitudCambio.id_Clase',
                    'SolicitudCambio.motivo',
                    'SolicitudCambio.fecha',
                    'clase.nombre as nombre_clase',
                    'clase.horario as horario_actual',
                    'clase.dias_semana'
                )
                ->orderBy('SolicitudCambio.fecha', 'desc')
                ->get();
        }

        return $this->vistaSinCache('cliente.dashboard', compact(
            'cliente',
            'clases',
            'misInscripciones',
            'disciplinaFiltro',
            'fechaFiltro',
            'asesorias',
            'instructores',
            'tabActiva',
            'membresiaInfo',
            'notificacionesCambios'
        ));
    }

    public function reservarClase(Request $request)
    {
        if ($redir = $this->validarSesionCliente()) {
            return $redir;
        }

        $cliente = session('usuario_activo');
        $membresiaInfo = $this->obtenerEstadoMembresia($cliente);
        if (!($membresiaInfo['vigente'] ?? false)) {
            return back()->withErrors([
                'membresia' => 'Tu membresía está vencida. Pasa a pagar a recepción para reactivar tu cuenta.'
            ]);
        }

        $idCliente = $this->obtenerIdCliente($cliente);
        $idClase = $request->input('id_clase');
        $fechaReserva = $request->input('fecha', Carbon::now('America/Mexico_City')->format('Y-m-d'));

        $clase = DB::connection('mysql')->table('clase')->where('id_Clase', $idClase)->first();
        if (!$clase) {
            return back()->withErrors(['clase' => 'La clase seleccionada no existe.']);
        }

        $inscripcionExistente = DB::connection('mysql')
            ->table('Inscripcion_Clase')
            ->where('id_Cliente', $idCliente)
            ->where('id_Clase', $idClase)
            ->where('estado', '!=', 'Cancelada')
            ->exists();

        if ($inscripcionExistente) {
            return back()->withErrors(['duplicado' => 'Ya te encuentras inscrito en esta clase.']);
        }

        $inscritosCount = DB::connection('mysql')
            ->table('Inscripcion_Clase')
            ->where('id_Clase', $idClase)
            ->where('estado', '!=', 'Cancelada')
            ->count();

        if ($inscritosCount >= $clase->cupo_maximo) {
            return back()->withErrors(['cupo' => 'Lo sentimos, esta clase ya está llena.']);
        }

        DB::connection('mysql')->table('Inscripcion_Clase')->insert([
            'id_Reserva' => 'RSV-' . rand(1000, 9999),
            'fecha_Reserva' => $fechaReserva . ' ' . Carbon::now('America/Mexico_City')->format('H:i:s'),
            'estado' => 'Pendiente',
            'id_Cliente' => $idCliente,
            'id_Clase' => $idClase,
        ]);

        return back()->with('success', '¡Clase reservada con éxito!');
    }

    public function cancelarReserva(Request $request)
    {
        if ($redir = $this->validarSesionCliente()) {
            return $redir;
        }

        $cliente = session('usuario_activo');
        $membresiaInfo = $this->obtenerEstadoMembresia($cliente);
        if (!($membresiaInfo['vigente'] ?? false)) {
            return back()->withErrors([
                'membresia' => 'Tu membresía está vencida. Pasa a pagar a recepción para reactivar tu cuenta.'
            ]);
        }

        $idReserva = $request->input('id_reserva');

        DB::connection('mysql')
            ->table('Inscripcion_Clase')
            ->where('id_Reserva', $idReserva)
            ->update(['estado' => 'Cancelada']);

        return back()->with('success', 'Te has dado de baja de la clase exitosamente.');
    }

    public function registrarAsesoria(Request $request)
    {
        if ($redir = $this->validarSesionCliente()) {
            return $redir;
        }

        $cliente = session('usuario_activo');
        $membresiaInfo = $this->obtenerEstadoMembresia($cliente);
        if (!($membresiaInfo['vigente'] ?? false)) {
            return back()->withErrors([
                'membresia' => 'Tu membresía está vencida. Pasa a pagar a recepción para reactivar tu cuenta.'
            ]);
        }

        $idCliente = $this->obtenerIdCliente($cliente);

        $request->validate([
            'id_Instructor' => 'required',
            'fecha_hora' => 'required|date',
        ]);

        $fechaSeleccionada = Carbon::parse($request->input('fecha_hora'), 'America/Mexico_City');
        $idInstructor = $request->input('id_Instructor');

        if ($fechaSeleccionada->lt(Carbon::now('America/Mexico_City'))) {
            return redirect()->route('cliente.dashboard', ['tab_activa' => 'asesorias'])
                ->withErrors(['fecha' => 'No puedes agendar una asesoría en una fecha u hora pasada.']);
        }

        $fechaFormateada = $fechaSeleccionada->format('Y-m-d H:i:s');

        $instructorOcupado = DB::connection('mysql')->table('Asesoria')
            ->where('id_Instructor', $idInstructor)
            ->where('fecha_hora', $fechaFormateada)
            ->where('estado', '!=', 'Cancelada')
            ->exists();

        if ($instructorOcupado) {
            return redirect()->route('cliente.dashboard', ['tab_activa' => 'asesorias'])
                ->withErrors(['disponibilidad' => 'El instructor ya tiene una asesoría agendada en este horario. Por favor, elige otra fecha u hora.']);
        }

        $ultimoId = DB::connection('mysql')->table('Asesoria')->max('id_Asesoria');
        $siguienteNumero = $ultimoId ? intval(substr($ultimoId, 4)) + 1 : 1;
        $nuevoIdAsesoria = 'ASR-' . str_pad($siguienteNumero, 4, '0', STR_PAD_LEFT);

        DB::connection('mysql')->table('Asesoria')->insert([
            'id_Asesoria' => $nuevoIdAsesoria,
            'fecha_hora' => $fechaFormateada,
            'estado' => 'Pendiente',
            'observaciones' => 'Ingrese observacion',
            'id_Cliente' => $idCliente,
            'id_Instructor' => $idInstructor,
        ]);

        return redirect()->route('cliente.dashboard', ['tab_activa' => 'asesorias'])
            ->with('success', "¡Asesoría {$nuevoIdAsesoria} solicitada con éxito!");
    }
}