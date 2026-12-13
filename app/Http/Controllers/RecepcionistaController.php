<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class RecepcionistaController extends Controller
{

    private function generarIdPago(): string
    {
        $ultimoId = DB::table('Pago')
            ->where('id_Pago', 'like', 'PAG-%')
            ->orderByDesc('id_Pago')
            ->lockForUpdate()
            ->value('id_Pago');

        $siguiente = 1;
        if ($ultimoId && preg_match('/^PAG-(\d+)$/', trim($ultimoId), $coincidencias)) {
            $siguiente = ((int) $coincidencias[1]) + 1;
        }

        // CHAR(8): 'PAG-' (4 chars) + 4 dígitos = 8 caracteres exactos
        return 'PAG-' . str_pad((string) $siguiente, 4, '0', STR_PAD_LEFT);
    }

    public function inscribirCliente(Request $request)
    {
        $request->validate([
            'nombre'       => 'required|string|max:120',
            'id_Membresia' => 'required',
            // Ajusta estos campos si tu formulario envía monto o id_Recepcionista explícitos
            'monto'        => 'nullable|numeric|min:0.01',
        ]);

        try {
            $resultado = DB::transaction(function () use ($request) {
                // 1. Obtener datos de la membresía (costo y nombre del plan)
                $membresia = DB::table('Membresia')
                    ->where('id_Membresia', $request->input('id_Membresia'))
                    ->first();

                if (!$membresia) {
                    throw new \RuntimeException('La membresía seleccionada no existe.');
                }

                // 2. Obtener id_Recepcionista desde sesión o request
                $idRecepcionista = $request->input('id_Recepcionista')
                    ?? session('id_Recepcionista')
                    ?? auth()->user()->id_Recepcionista
                    ?? 'REC-01';

                // 3. Crear el cliente (ajusta los nombres de columnas a tu tabla Cliente)
                $idCliente = $request->input('id_Cliente'); // si ya lo generas antes, úsalo aquí

                // Ejemplo si insertas en Cliente:
                // DB::table('Cliente')->insert([...]);

                // 4. Calcular monto y concepto del pago
                $montoPago = $request->filled('monto')
                    ? round((float) $request->input('monto'), 2)
                    : round((float) ($membresia->costo ?? 0), 2);

                $nombrePlan = $membresia->nombre_plan ?? ('Membresía ' . $membresia->id_Membresia);
                $concepto   = 'Inscripción / Membresía: ' . $nombrePlan;

                // 5. Generar id_Pago válido para CHECK(LEFT(id_Pago, 4) = 'PAG-') y CHAR(8)
                $idPago = $this->generarIdPago();

                DB::table('Pago')->insert([
                    'id_Pago'          => $idPago,
                    'monto'            => $montoPago,
                    'fecha_Pago'       => now()->format('Y-m-d H:i:s'),
                    'concepto'         => mb_substr($concepto, 0, 100),
                    'id_Cliente'       => $idCliente,
                    'id_Recepcionista' => $idRecepcionista,
                ]);

                return [
                    'id_Cliente' => $idCliente,
                    'id_Pago'    => $idPago,
                    'monto'      => $montoPago,
                ];
            });

            return back()->with(
                'success',
                "Cliente inscrito correctamente. Pago registrado: {$resultado['id_Pago']} por $" . number_format($resultado['monto'], 2)
            );
        } catch (\Throwable $e) {
            return back()->withErrors(['error' => $e->getMessage() ?: 'No se pudo inscribir al cliente ni registrar el pago.']);
        }
    }

    private function ahoraLocal(): Carbon
    {
        date_default_timezone_set('America/Mexico_City');
        Carbon::setLocale('es');
        return Carbon::now('America/Mexico_City');
    }

    private function validarSesionRecepcionista()
    {
        $usuario = session('usuario_activo');
        $tipo = session('tipo');

        if (!$usuario || $tipo !== 'Recepcionista') {
            return redirect('/')->withErrors([
                'codigo' => 'Acceso denegado. Inicie sesión con una cuenta de Recepcionista.'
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

    private function depurarClientesVencidosMasDe30Dias(Carbon $hoy): int
    {
        $limiteFecha = $hoy->copy()->subDays(30)->format('Y-m-d');

        $clientesCaducados = DB::connection('mysql')->table('Cliente')
            ->whereDate('fecha_vencimiento', '<', $limiteFecha)
            ->pluck('id_Cliente');

        if ($clientesCaducados->isEmpty()) {
            return 0;
        }

        DB::connection('mysql')->beginTransaction();
        try {
            DB::connection('mysql')->table('Inscripcion_Clase')
                ->whereIn('id_Cliente', $clientesCaducados)
                ->delete();

            DB::connection('mysql')->table('Asesoria')
                ->whereIn('id_Cliente', $clientesCaducados)
                ->delete();

            DB::connection('mysql')->table('Asistencia')
                ->whereIn('id_Cliente', $clientesCaducados)
                ->delete();

            // Pago queda intacto a propósito
            $eliminados = DB::connection('mysql')->table('Cliente')
                ->whereIn('id_Cliente', $clientesCaducados)
                ->delete();

            DB::connection('mysql')->commit();
            return $eliminados;
        } catch (\Throwable $e) {
            DB::connection('mysql')->rollBack();
            return 0;
        }
    }

    private function diaCoincideConClase(string $diasSemana, string $diaActual): bool
    {
        $diasOrden = [
            'Lunes' => 1, 'Martes' => 2, 'Miércoles' => 3, 'Miercoles' => 3,
            'Jueves' => 4, 'Viernes' => 5, 'Sábado' => 6, 'Sabado' => 6, 'Domingo' => 7
        ];

        $normalizar = function ($texto) {
            return mb_strtolower(str_ireplace(
                ['á', 'é', 'í', 'ó', 'ú', 'Á', 'É', 'Í', 'Ó', 'Ú'],
                ['a', 'e', 'i', 'o', 'u', 'a', 'e', 'i', 'o', 'u'],
                trim($texto)
            ));
        };

        $diaNorm = $normalizar($diaActual);
        $numActual = 0;
        foreach ($diasOrden as $k => $v) {
            if ($normalizar($k) === $diaNorm) {
                $numActual = $v;
                break;
            }
        }
        if ($numActual === 0) {
            return false;
        }

        $texto = trim($diasSemana);
        if (preg_match('/^([A-Za-zÁÉÍÓÚáéíóú]+)\s+a\s+([A-Za-zÁÉÍÓÚáéíóú]+)$/u', $texto, $m)) {
            $d1 = $normalizar($m[1]);
            $d2 = $normalizar($m[2]);
            $ini = 0;
            $fin = 0;
            foreach ($diasOrden as $k => $v) {
                if ($normalizar($k) === $d1) $ini = $v;
                if ($normalizar($k) === $d2) $fin = $v;
            }
            if ($ini && $fin) {
                return $ini <= $fin
                    ? ($numActual >= $ini && $numActual <= $fin)
                    : ($numActual >= $ini || $numActual <= $fin);
            }
        }

        $partes = preg_split('/\s*,\s*|\s+y\s+/iu', $texto);
        foreach ($partes as $p) {
            $pNorm = $normalizar($p);
            foreach ($diasOrden as $k => $v) {
                if ($normalizar($k) === $pNorm && $v === $numActual) {
                    return true;
                }
            }
        }

        return false;
    }

    private function horaDentroDeClase(string $horarioClase, Carbon $ahora): bool
    {
        try {
            $horaInicio = Carbon::createFromFormat('H:i:s', substr($horarioClase, 0, 8), 'America/Mexico_City')
                ->setDate($ahora->year, $ahora->month, $ahora->day);
        } catch (\Throwable $e) {
            $horaInicio = Carbon::parse($ahora->format('Y-m-d') . ' ' . $horarioClase, 'America/Mexico_City');
        }

        $inicioVentana = $horaInicio->copy()->subMinutes(15);
        $finVentana = $horaInicio->copy()->addMinutes(60);

        return $ahora->betweenIncluded($inicioVentana, $finVentana);
    }

    public function dashboard(Request $request)
    {
        if ($redir = $this->validarSesionRecepcionista()) {
            return $redir;
        }

        $ahora = $this->ahoraLocal();
        $hoy = $ahora->copy()->startOfDay();
        $recepcionista = (object) session('usuario_activo');

        $eliminados30Dias = $this->depurarClientesVencidosMasDe30Dias($hoy);
        if ($eliminados30Dias > 0 && !session()->has('success')) {
            session()->flash('success', "Se eliminaron automáticamente {$eliminados30Dias} cliente(s) con más de 30 días de atraso (historial de pagos conservado).");
        }

        $membresias = DB::connection('mysql')->table('Membresia')->get();

        $todosClientes = DB::connection('mysql')->table('Cliente')
            ->join('Membresia', 'Cliente.id_Membresia', '=', 'Membresia.id_Membresia')
            ->select('Cliente.*', 'Membresia.nombre_plan', 'Membresia.costo', 'Membresia.duracion_dias')
            ->orderBy('Cliente.id_Cliente', 'asc')
            ->get();

        $diaActual = ucfirst($ahora->translatedFormat('l'));
        $cambiosPendientes = session('cambios_membresia_pendientes', []);

        foreach ($todosClientes as $cli) {
            $venc = Carbon::parse($cli->fecha_vencimiento, 'America/Mexico_City')->startOfDay();
            $cli->esta_vencido = $venc->lt($hoy);
            $cli->dias_atraso = $cli->esta_vencido ? $venc->diffInDays($hoy) : 0;
            $cli->es_cambio_membresia = isset($cambiosPendientes[$cli->id_Cliente])
                && (string) $cambiosPendientes[$cli->id_Cliente] === (string) $cli->id_Membresia;
        }

        $clientesAtrasados = $todosClientes->filter(fn($c) => $c->esta_vencido)->values();

        $inscripcionesActivas = DB::connection('mysql')->table('Inscripcion_Clase')
            ->join('Clase', 'Inscripcion_Clase.id_Clase', '=', 'Clase.id_Clase')
            ->where('Inscripcion_Clase.estado', '!=', 'Cancelada')
            ->select(
                'Inscripcion_Clase.id_Cliente',
                'Clase.id_Clase',
                'Clase.nombre as nombre_clase',
                'Clase.horario',
                'Clase.dias_semana'
            )
            ->get();

        $inscripcionesHoy = $inscripcionesActivas
            ->filter(fn($item) => $this->diaCoincideConClase($item->dias_semana, $diaActual))
            ->map(function ($item) use ($ahora) {
                $item->en_horario_clase = $this->horaDentroDeClase($item->horario, $ahora);
                return $item;
            })
            ->values();

        $idsClientesHoy = $inscripcionesHoy->pluck('id_Cliente')->unique();
        $clientesAsistenciaElegibles = $todosClientes
            ->whereIn('id_Cliente', $idsClientesHoy)
            ->values();

        $clasesPorClienteAsistencia = $inscripcionesHoy
            ->groupBy('id_Cliente')
            ->map(fn($grupo) => $grupo->map(fn($g) => [
                'id_Clase' => $g->id_Clase,
                'nombre' => $g->nombre_clase,
                'horario' => $g->horario,
                'en_horario' => $g->en_horario_clase,
            ])->values());

        $disciplinaFiltro = $request->input('disciplina', 'Todas');
        $fechaFiltro = $request->input('fecha', $ahora->format('Y-m-d'));
        $carbonDate = Carbon::parse($fechaFiltro, 'America/Mexico_City')->locale('es');
        $diaSemanaSeleccionado = ucfirst($carbonDate->translatedFormat('l'));

        $query = DB::connection('mysql')->table('Clase')
            ->join('Instructor', 'Clase.id_Instructor', '=', 'Instructor.id_Instructor')
            ->select('Clase.*', 'Instructor.nombre as nombre_instructor', 'Instructor.especialidad');

        if ($disciplinaFiltro && $disciplinaFiltro != 'Todas') {
            $query->where('Instructor.especialidad', $disciplinaFiltro);
        }
        $clasesCrudas = $query->get();

        $clases = [];
        foreach ($clasesCrudas as $c) {
            if ($this->diaCoincideConClase($c->dias_semana, $diaSemanaSeleccionado)) {
                $inscritosCount = DB::connection('mysql')
                    ->table('Inscripcion_Clase')
                    ->where('id_Clase', $c->id_Clase)
                    ->where('estado', '!=', 'Cancelada')
                    ->count();

                $c->inscritos_actuales = $inscritosCount;
                $c->esta_llena = $inscritosCount >= $c->cupo_maximo;
                $clases[] = $c;
            }
        }

        $todasLasClases = DB::connection('mysql')->table('Clase')->orderBy('nombre', 'asc')->get();

        $clientePagoFiltro = $request->input('cliente_pago', '');
        $pagosQuery = DB::connection('mysql')->table('Pago')
            ->leftJoin('Cliente', 'Pago.id_Cliente', '=', 'Cliente.id_Cliente')
            ->leftJoin('Membresia', 'Cliente.id_Membresia', '=', 'Membresia.id_Membresia')
            ->select(
                'Pago.*',
                DB::raw("COALESCE(Cliente.nombre, 'Cliente depurado') as nombre_cliente"),
                'Membresia.duracion_dias',
                'Cliente.fecha_vencimiento as cliente_vencimiento'
            )
            ->orderBy('Pago.fecha_Pago', 'desc')
            ->orderBy('Pago.id_Pago', 'desc');

        if (!empty($clientePagoFiltro)) {
            $pagosQuery->where('Pago.id_Cliente', $clientePagoFiltro);
        }

        $pagos = $pagosQuery->get()->map(function ($p) use ($ahora) {
            $horasTranscurridas = Carbon::parse($p->fecha_Pago, 'America/Mexico_City')->diffInHours($ahora);
            $duracionMembresia = (int) ($p->duracion_dias ?? 0);
            $esAnulado = str_starts_with((string) $p->concepto, '[ANULADO]');

            $p->puede_modificar_3dias = (!$esAnulado)
                && ($horasTranscurridas < 72)
                && ($duracionMembresia > 3);

            return $p;
        });

        $clienteAsistenciaFiltro = $request->input('cliente_asistencia', '');
        $asistenciasQuery = DB::connection('mysql')->table('Asistencia')
            ->leftJoin('Cliente', 'Asistencia.id_Cliente', '=', 'Cliente.id_Cliente')
            ->leftJoin('Clase', 'Asistencia.id_Clase', '=', 'Clase.id_Clase')
            ->select(
                'Asistencia.*',
                DB::raw("COALESCE(Cliente.nombre, Asistencia.id_Cliente) as nombre_cliente"),
                DB::raw("COALESCE(Clase.nombre, Asistencia.id_Clase) as nombre_clase"),
                'Clase.horario'
            )
            ->orderBy('Asistencia.fecha_asistencia', 'desc')
            ->orderBy('Asistencia.hora_registro', 'desc');

        if (!empty($clienteAsistenciaFiltro)) {
            $asistenciasQuery->where('Asistencia.id_Cliente', $clienteAsistenciaFiltro);
        }
        $asistencias = $asistenciasQuery->get();

        $tabActiva = $request->input('tab_activa', 'nuevo-cliente');
        $clientes = $todosClientes;

        return $this->vistaSinCache('recepcionista.dashboard', compact(
            'recepcionista',
            'membresias',
            'clientes',
            'clientesAtrasados',
            'clientesAsistenciaElegibles',
            'clasesPorClienteAsistencia',
            'clases',
            'todasLasClases',
            'disciplinaFiltro',
            'fechaFiltro',
            'pagos',
            'asistencias',
            'clientePagoFiltro',
            'clienteAsistenciaFiltro',
            'tabActiva'
        ));
    }

    public function registrarCliente(Request $request)
    {
        if ($redir = $this->validarSesionRecepcionista()) {
            return $redir;
        }

        $ahora = $this->ahoraLocal();

        $request->validate([
            'nombre'       => 'required|string|max:100',
            'edad'         => 'required|integer|min:15',
            'numero'       => 'required|string|max:15',
            'id_Membresia' => 'required|string',
            'password'     => ['required', 'string', 'regex:/^[0-9]{10,}$/'],
        ], [
            'password.required' => 'Debe asignar una contraseña al cliente.',
            'password.regex'    => 'La contraseña del cliente solo puede contener números y tener mínimo 10 dígitos.',
        ]);

        $ultimoCliente = DB::connection('mysql')->table('Cliente')
            ->orderBy('id_Cliente', 'desc')
            ->first();

        if ($ultimoCliente) {
            $numActual = (int) substr($ultimoCliente->id_Cliente, 4);
            $nuevoId = 'CLI-' . str_pad($numActual + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $nuevoId = 'CLI-0001';
        }

        $membresia = DB::connection('mysql')->table('Membresia')
            ->where('id_Membresia', $request->input('id_Membresia'))
            ->first();

        $duracionDias = $membresia ? $membresia->duracion_dias : 30;
        $fechaVencimiento = $ahora->copy()->addDays($duracionDias)->format('Y-m-d');

        DB::connection('mysql')->table('Cliente')->insert([
            'id_Cliente'        => $nuevoId,
            'nombre'            => $request->input('nombre'),
            'edad'              => $request->input('edad'),
            'numero'            => $request->input('numero'),
            'id_Membresia'      => $request->input('id_Membresia'),
            'password'          => Hash::make($request->input('password')),
            'fecha_vencimiento' => $fechaVencimiento,
        ]);

        return redirect()->route('recepcionista.dashboard', ['tab_activa' => 'nuevo-cliente'])
            ->with('success', "¡Cliente registrado con éxito! ID: {$nuevoId}");
    }

    public function actualizarCliente(Request $request)
    {
        if ($redir = $this->validarSesionRecepcionista()) {
            return $redir;
        }

        $ahora = $this->ahoraLocal();
        $hoy = $ahora->copy()->startOfDay();
        $idCliente = $request->input('id_Cliente');
        $nuevaMembresiaId = $request->input('id_Membresia');

        $request->validate([
            'id_Cliente'   => 'required|string',
            'nombre'       => 'required|string|max:100',
            'edad'         => 'required|integer|min:15',
            'numero'       => 'required|string|max:15',
            'id_Membresia' => 'required|string',
            'password'     => ['nullable', 'string', 'regex:/^[0-9]{10,}$/'],
        ], [
            'password.regex' => 'La nueva contraseña del cliente solo puede contener números y tener mínimo 10 dígitos.',
        ]);

        $clienteActual = DB::connection('mysql')->table('Cliente')
            ->where('id_Cliente', $idCliente)
            ->first();

        if (!$clienteActual) {
            return back()->withErrors(['cliente' => 'Cliente no encontrado.']);
        }

        $cambioMembresia = ($clienteActual->id_Membresia !== $nuevaMembresiaId);

        $datosUpdate = [
            'nombre'       => $request->input('nombre'),
            'edad'         => $request->input('edad'),
            'numero'       => $request->input('numero'),
            'id_Membresia' => $nuevaMembresiaId,
        ];

        if ($request->filled('password')) {
            $datosUpdate['password'] = Hash::make($request->input('password'));
        }

        if ($cambioMembresia) {
            $datosUpdate['fecha_vencimiento'] = $hoy->copy()->subDay()->format('Y-m-d');
        }

        DB::connection('mysql')->table('Cliente')
            ->where('id_Cliente', $idCliente)
            ->update($datosUpdate);

        if ($cambioMembresia) {
            $cambiosPendientes = session('cambios_membresia_pendientes', []);
            $cambiosPendientes[$idCliente] = $nuevaMembresiaId;
            session(['cambios_membresia_pendientes' => $cambiosPendientes]);

            return redirect()->route('recepcionista.dashboard', ['tab_activa' => 'gestion-clientes'])
                ->with('success', "Membresía de {$idCliente} actualizada. Debe efectuar el pago por cambio de membresía en Control de Pagos.");
        }

        return redirect()->route('recepcionista.dashboard', ['tab_activa' => 'gestion-clientes'])
            ->with('success', "Datos del cliente {$idCliente} actualizados correctamente.");
    }

    public function eliminarCliente(Request $request)
    {
        if ($redir = $this->validarSesionRecepcionista()) {
            return $redir;
        }

        $idCliente = $request->input('id_cliente');

        DB::connection('mysql')->table('Inscripcion_Clase')->where('id_Cliente', $idCliente)->delete();
        DB::connection('mysql')->table('Cliente')->where('id_Cliente', $idCliente)->delete();

        return redirect()->route('recepcionista.dashboard', ['tab_activa' => 'gestion-clientes'])
            ->with('success', "Cliente {$idCliente} eliminado del sistema.");
    }

    public function registrarPago(Request $request)
    {
        if ($redir = $this->validarSesionRecepcionista()) {
            return $redir;
        }

        $ahora = $this->ahoraLocal();
        $hoy = $ahora->copy()->startOfDay();

        $request->validate([
            'id_Cliente' => 'required|string',
            'tipo_operacion' => 'required|string',
            'concepto' => 'required|string|max:100',
            'monto' => 'required|numeric|min:0.01',
        ]);

        $cliente = DB::connection('mysql')->table('Cliente')
            ->join('Membresia', 'Cliente.id_Membresia', '=', 'Membresia.id_Membresia')
            ->where('Cliente.id_Cliente', $request->input('id_Cliente'))
            ->select('Cliente.*', 'Membresia.nombre_plan as plan_actual', 'Membresia.duracion_dias as dias_actual', 'Membresia.costo as costo_actual')
            ->first();

        if (!$cliente) {
            return back()->withErrors(['pago' => 'Cliente no encontrado.']);
        }

        if (!Carbon::parse($cliente->fecha_vencimiento, 'America/Mexico_City')->startOfDay()->lt($hoy)) {
            return back()->withErrors(['pago' => 'Este cliente no tiene cuenta bloqueada ni pago atrasado.']);
        }

        $tipoOperacion = $request->input('tipo_operacion');
        if ($tipoOperacion === 'REACTIVAR' || $tipoOperacion === 'CAMBIO_MEMBRESIA') {
            $idMembresiaFinal = $cliente->id_Membresia;
            $costoRequerido = (float) $cliente->costo_actual;
            $duracionDias = (int) $cliente->dias_actual;
        } else {
            $nuevaMembresia = DB::connection('mysql')->table('Membresia')
                ->where('id_Membresia', $tipoOperacion)
                ->first();

            if (!$nuevaMembresia) {
                return back()->withErrors(['pago' => 'El tipo de membresía seleccionado no existe.']);
            }

            $idMembresiaFinal = $nuevaMembresia->id_Membresia;
            $costoRequerido = (float) $nuevaMembresia->costo;
            $duracionDias = (int) $nuevaMembresia->duracion_dias;
        }

        if ((float) $request->input('monto') < $costoRequerido) {
            return back()->withErrors([
                'pago' => 'El monto ($' . number_format((float) $request->input('monto'), 2) . ') debe ser igual o mayor al costo requerido ($' . number_format($costoRequerido, 2) . ').'
            ]);
        }

        $todosPagos = DB::connection('mysql')->table('Pago')->pluck('id_Pago');
        $maxNum = 0;
        foreach ($todosPagos as $pid) {
            if (preg_match('/^PAG-(\d+)$/', trim((string) $pid), $m)) {
                $val = (int) $m[1];
                if ($val > $maxNum) {
                    $maxNum = $val;
                }
            }
        }
        $nuevoId = 'PAG-' . str_pad($maxNum + 1, 4, '0', STR_PAD_LEFT);

        $recepcionista = (object) (session('usuario_activo') ?? []);
        $idRecepcionista = substr((string) ($recepcionista->id_Recepcionista ?? 'REP-01'), 0, 6);

        $nuevaVenc = $hoy->copy()->addDays($duracionDias)->format('Y-m-d');

        DB::connection('mysql')->beginTransaction();
        try {
            DB::connection('mysql')->table('Pago')->insert([
                'id_Pago' => $nuevoId,
                'monto' => $request->input('monto'),
                'fecha_Pago' => $ahora->format('Y-m-d H:i:s'),
                'concepto' => substr($request->input('concepto'), 0, 100),
                'id_Cliente' => $cliente->id_Cliente,
                'id_Recepcionista' => $idRecepcionista,
            ]);

            DB::connection('mysql')->table('Cliente')
                ->where('id_Cliente', $cliente->id_Cliente)
                ->update([
                    'id_Membresia' => $idMembresiaFinal,
                    'fecha_vencimiento' => $nuevaVenc,
                ]);

            DB::connection('mysql')->commit();
        } catch (\Throwable $e) {
            DB::connection('mysql')->rollBack();
            return back()->withErrors(['pago' => 'No se pudo registrar el pago: ' . $e->getMessage()]);
        }

        $cambiosPendientes = session('cambios_membresia_pendientes', []);
        if (isset($cambiosPendientes[$cliente->id_Cliente])) {
            unset($cambiosPendientes[$cliente->id_Cliente]);
            session(['cambios_membresia_pendientes' => $cambiosPendientes]);
        }

        return redirect()->route('recepcionista.dashboard', ['tab_activa' => 'pagos'])
            ->with('success', "¡Pago {$nuevoId} registrado! Cliente {$cliente->id_Cliente} ahora disponible hasta {$nuevaVenc}.");
    }

    public function corregirPago(Request $request)
    {
        if ($redir = $this->validarSesionRecepcionista()) {
            return $redir;
        }

        $ahora = $this->ahoraLocal();

        $request->validate([
            'id_Pago' => 'required|string',
            'concepto' => 'required|string|max:100',
            'monto' => 'required|numeric|min:0.01',
        ]);

        $pago = DB::connection('mysql')->table('Pago')
            ->leftJoin('Cliente', 'Pago.id_Cliente', '=', 'Cliente.id_Cliente')
            ->leftJoin('Membresia', 'Cliente.id_Membresia', '=', 'Membresia.id_Membresia')
            ->where('Pago.id_Pago', $request->input('id_Pago'))
            ->select('Pago.*', 'Membresia.duracion_dias', 'Membresia.costo')
            ->first();

        if (!$pago) {
            return back()->withErrors(['pago' => 'El pago no existe.']);
        }
        if (str_starts_with((string) $pago->concepto, '[ANULADO]')) {
            return back()->withErrors(['pago' => 'No se puede corregir un pago anulado.']);
        }

        $horas = Carbon::parse($pago->fecha_Pago, 'America/Mexico_City')->diffInHours($ahora);
        $duracion = (int) ($pago->duracion_dias ?? 0);
        if ($horas >= 72 || $duracion <= 3) {
            return back()->withErrors(['pago' => 'Solo se pueden corregir pagos de menos de 3 días cuya membresía dure más de 3 días.']);
        }

        if ($pago->costo && (float) $request->input('monto') < (float) $pago->costo) {
            return back()->withErrors(['pago' => 'El monto no puede ser menor al costo de la membresía ($' . number_format($pago->costo, 2) . ').']);
        }

        $conceptoLimpio = preg_replace('/^\[(ANULADO|CORREGIDO)\]\s*/i', '', trim($request->input('concepto')));
        $nuevoConcepto = substr('[CORREGIDO] ' . $conceptoLimpio, 0, 100);

        DB::connection('mysql')->table('Pago')
            ->where('id_Pago', $pago->id_Pago)
            ->update([
                'concepto' => $nuevoConcepto,
                'monto' => $request->input('monto'),
            ]);

        return redirect()->route('recepcionista.dashboard', ['tab_activa' => 'pagos'])
            ->with('success', "Pago {$pago->id_Pago} corregido.");
    }

    public function anularPago(Request $request)
    {
        if ($redir = $this->validarSesionRecepcionista()) {
            return $redir;
        }

        $ahora = $this->ahoraLocal();
        $hoy = $ahora->copy()->startOfDay();

        $pago = DB::connection('mysql')->table('Pago')
            ->leftJoin('Cliente', 'Pago.id_Cliente', '=', 'Cliente.id_Cliente')
            ->leftJoin('Membresia', 'Cliente.id_Membresia', '=', 'Membresia.id_Membresia')
            ->where('Pago.id_Pago', $request->input('id_Pago'))
            ->select('Pago.*', 'Membresia.duracion_dias')
            ->first();

        if (!$pago) {
            return back()->withErrors(['pago' => 'Pago no encontrado.']);
        }
        if (str_starts_with((string) $pago->concepto, '[ANULADO]')) {
            return back()->withErrors(['pago' => 'Este pago ya está anulado.']);
        }

        $horas = Carbon::parse($pago->fecha_Pago, 'America/Mexico_City')->diffInHours($ahora);
        $duracion = (int) ($pago->duracion_dias ?? 0);
        if ($horas >= 72 || $duracion <= 3) {
            return back()->withErrors(['pago' => 'La anulación solo está disponible antes de 3 días y si la membresía dura más de 3 días.']);
        }

        DB::connection('mysql')->beginTransaction();
        try {
            $conceptoAnulado = substr('[ANULADO] ' . preg_replace('/^\[(ANULADO|CORREGIDO)\]\s*/i', '', (string) $pago->concepto), 0, 100);
            DB::connection('mysql')->table('Pago')
                ->where('id_Pago', $pago->id_Pago)
                ->update([
                    'concepto' => $conceptoAnulado,
                    'monto' => 0.00,
                ]);

            if ($pago->id_Cliente) {
                DB::connection('mysql')->table('Cliente')
                    ->where('id_Cliente', $pago->id_Cliente)
                    ->update(['fecha_vencimiento' => $hoy->copy()->subDay()->format('Y-m-d')]);
            }

            DB::connection('mysql')->commit();
        } catch (\Throwable $e) {
            DB::connection('mysql')->rollBack();
            return back()->withErrors(['pago' => 'Error al anular pago: ' . $e->getMessage()]);
        }

        return redirect()->route('recepcionista.dashboard', ['tab_activa' => 'pagos'])
            ->with('success', "Pago {$pago->id_Pago} anulado; la cuenta del cliente ha quedado bloqueada.");
    }

    public function registrarAsistencia(Request $request)
    {
        if ($redir = $this->validarSesionRecepcionista()) {
            return $redir;
        }

        $ahora = $this->ahoraLocal();
        $hoy = $ahora->copy()->startOfDay();
        $diaActual = ucfirst($ahora->translatedFormat('l'));

        $request->validate([
            'id_Cliente' => 'required|string',
            'id_Clase' => 'required|string',
        ]);

        $cliente = DB::connection('mysql')->table('Cliente')
            ->where('id_Cliente', $request->input('id_Cliente'))
            ->first();

        if (!$cliente) {
            return back()->withErrors(['asistencia' => 'Cliente no encontrado.']);
        }

        $inscripcion = DB::connection('mysql')->table('Inscripcion_Clase')
            ->join('Clase', 'Inscripcion_Clase.id_Clase', '=', 'Clase.id_Clase')
            ->where('Inscripcion_Clase.id_Cliente', $cliente->id_Cliente)
            ->where('Inscripcion_Clase.id_Clase', $request->input('id_Clase'))
            ->where('Inscripcion_Clase.estado', '!=', 'Cancelada')
            ->select('Clase.*')
            ->first();

        if (!$inscripcion) {
            return back()->withErrors(['asistencia' => 'El cliente no tiene inscripción activa en esa clase.']);
        }

        if (!$this->diaCoincideConClase($inscripcion->dias_semana, $diaActual)) {
            return back()->withErrors(['asistencia' => 'Esta clase no corresponde al día de hoy (' . $diaActual . ').']);
        }

        if (!$this->horaDentroDeClase($inscripcion->horario, $ahora) && !$request->boolean('forzar_fuera_horario')) {
            return back()->withErrors(['asistencia' => 'La hora actual está fuera del horario de la clase (' . $inscripcion->horario . ').']);
        }

        $fechaHoy = $ahora->format('Y-m-d');
        $yaRegistrada = DB::connection('mysql')->table('Asistencia')
            ->where('id_Cliente', $cliente->id_Cliente)
            ->where('id_Clase', $inscripcion->id_Clase)
            ->where('fecha_asistencia', $fechaHoy)
            ->exists();

        if ($yaRegistrada) {
            return redirect()->route('recepcionista.dashboard', ['tab_activa' => 'asistencias'])
                ->withErrors(['asistencia' => 'Ya se registró la asistencia de este cliente a esta clase hoy.']);
        }

        $ultima = DB::connection('mysql')->table('Asistencia')->orderBy('id_Asistencia', 'desc')->first();
        $numActual = $ultima ? (int) substr($ultima->id_Asistencia, 4) : 0;
        $nuevoId = 'AST-' . str_pad($numActual + 1, 4, '0', STR_PAD_LEFT);

        $estadoMembresia = Carbon::parse($cliente->fecha_vencimiento, 'America/Mexico_City')->startOfDay()->lt($hoy)
            ? 'Vencida'
            : 'Vigente';

        DB::connection('mysql')->table('Asistencia')->insert([
            'id_Asistencia' => $nuevoId,
            'id_Cliente' => $cliente->id_Cliente,
            'id_Clase' => $inscripcion->id_Clase,
            'fecha_asistencia' => $fechaHoy,
            'hora_registro' => $ahora->format('H:i:s'),
            'estado_membresia' => $estadoMembresia,
        ]);

        return redirect()->route('recepcionista.dashboard', ['tab_activa' => 'asistencias'])
            ->with('success', "Asistencia {$nuevoId} registrada ({$fechaHoy} {$ahora->format('H:i:s')}).");
    }
}