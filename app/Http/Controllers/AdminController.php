<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminController extends Controller
{

    public function responderSolicitud(Request $request)
    {
        $request->validate([
            'id_solicitud' => 'required|string',
            'estado'       => 'required|in:Aprobada,Rechazada',
        ]);

        $idSolicitud = $request->input('id_solicitud');
        $nuevoEstado = $request->input('estado');

        try {
            DB::transaction(function () use ($idSolicitud, $nuevoEstado) {
                $solicitud = DB::table('SolicitudCambio')
                    ->where('idSolicitudCambio', $idSolicitud)
                    ->lockForUpdate()
                    ->first();

                if (!$solicitud) {
                    throw new \RuntimeException('La solicitud indicada no existe.');
                }

                if ($solicitud->estado !== 'Pendiente') {
                    throw new \RuntimeException('Esta solicitud ya fue procesada anteriormente.');
                }

                DB::table('SolicitudCambio')
                    ->where('idSolicitudCambio', $idSolicitud)
                    ->update([
                        'estado' => $nuevoEstado,
                    ]);

                // Si se aprueba y el motivo menciona cancelación, marca la clase como Cancelada si existe la columna
                if ($nuevoEstado === 'Aprobada' && stripos((string) $solicitud->motivo, 'cancel') !== false) {
                    $columnasClase = DB::getSchemaBuilder()->getColumnListing('Clase');
                    if (in_array('estado', $columnasClase, true) && isset($solicitud->id_Clase)) {
                        DB::table('Clase')
                            ->where('id_Clase', $solicitud->id_Clase)
                            ->update(['estado' => 'Cancelada']);
                    }
                }
            });

            return redirect()
                ->route('admin.dashboard', ['tab_activa' => 'solicitudes'])
                ->with('success', "Solicitud {$idSolicitud} marcada como {$nuevoEstado}.");
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.dashboard', ['tab_activa' => 'solicitudes'])
                ->withErrors(['error' => $e->getMessage() ?: 'No se pudo procesar la solicitud.']);
        }
    }

    private function validarSesionAdmin()
    {
        $usuario = session('usuario_activo');
        $tipo = session('tipo');

        if (!$usuario || $tipo !== 'Admin') {
            return redirect('/')->withErrors([
                'codigo' => 'Acceso denegado. Inicie sesión como Administrador.'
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

    private function tieneNivelMinimo(string $nivelActual, string $nivelRequerido): bool
    {
        $actualNormalizado = ucfirst(strtolower(trim($nivelActual)));
        $requeridoNormalizado = ucfirst(strtolower(trim($nivelRequerido)));

        if ($actualNormalizado === 'Alto') {
            return true;
        }

        $jerarquia = [
            'Bajo'  => 1,
            'Medio' => 2,
            'Alto'  => 3,
        ];

        $actual = $jerarquia[$actualNormalizado] ?? 1;
        $requerido = $jerarquia[$requeridoNormalizado] ?? 1;

        return $actual >= $requerido;
    }

    private function ahoraLocal(): Carbon
    {
        date_default_timezone_set('America/Mexico_City');
        Carbon::setLocale('es');
        return Carbon::now('America/Mexico_City');
    }

    private function obtenerNivelPermiso(object $admin): string
    {
        $idAdmin = $admin->id_Admin ?? $admin->codigo ?? $admin->id ?? null;
        $nivelPermiso = $admin->nivelPermisos ?? $admin->nivel_permiso ?? $admin->nivel ?? 'Bajo';

        if ($idAdmin) {
            foreach (['administrador', 'Administrador'] as $tablaAdmin) {
                try {
                    $adminDb = DB::connection('mysql')->table($tablaAdmin)
                        ->where('id_Admin', $idAdmin)
                        ->first();

                    if ($adminDb) {
                        $nivelBruto = $adminDb->nivelPermisos ?? $adminDb->nivel_permiso ?? $adminDb->nivel ?? $nivelPermiso;
                        $nivelPermiso = ucfirst(strtolower(trim((string) $nivelBruto)));
                        break;
                    }
                } catch (\Throwable $e) {
                    // Intenta con la siguiente variante de tabla si aplica
                }
            }
        }

        $nivelNormalizado = ucfirst(strtolower(trim((string) $nivelPermiso)));
        return in_array($nivelNormalizado, ['Bajo', 'Medio', 'Alto'], true) ? $nivelNormalizado : 'Bajo';
    }

    public function dashboard(Request $request)
    {
        if ($redir = $this->validarSesionAdmin()) {
            return $redir;
        }

        $ahora = $this->ahoraLocal();
        $admin = (object) session('usuario_activo');
        $nivelPermiso = $this->obtenerNivelPermiso($admin);
        $esAdminAlto = ($nivelPermiso === 'Alto');

        // 1. Purga automática de solicitudes > 30 días
        $fechaLimitePurga = $ahora->copy()->subDays(30)->format('Y-m-d H:i:s');
        DB::connection('mysql')->table('SolicitudCambio')
            ->where('fecha', '<', $fechaLimitePurga)
            ->delete();

        // 2. Solicitudes de cambio
        $estadoSolFiltro = $request->input('estado_sol', 'Pendiente');
        $ordenSol = $request->input('orden_sol', 'fecha');
        $dirSol = $request->input('dir_sol', 'desc');

        $solicitudesQuery = DB::connection('mysql')->table('SolicitudCambio')
            ->join('clase', 'SolicitudCambio.id_Clase', '=', 'clase.id_Clase')
            ->join('instructor', 'SolicitudCambio.id_Instructor', '=', 'instructor.id_Instructor')
            ->select('SolicitudCambio.*', 'clase.nombre as nombre_clase', 'instructor.nombre as nombre_instructor');

        if ($estadoSolFiltro === 'Pendiente') {
            $solicitudesQuery->where('SolicitudCambio.estado', 'Pendiente');
        } else {
            $solicitudesQuery->whereIn('SolicitudCambio.estado', ['Aprobada', 'Rechazada']);
        }

        if ($ordenSol === 'nombre_instructor') {
            $solicitudesQuery->orderBy('instructor.nombre', $dirSol);
        } else {
            $solicitudesQuery->orderBy('SolicitudCambio.' . $ordenSol, $dirSol);
        }

        $solicitudes = $solicitudesQuery->get();
        foreach ($solicitudes as $sol) {
            $sol->vigente = Carbon::parse($sol->fecha, 'America/Mexico_City')->greaterThanOrEqualTo($ahora->copy()->startOfDay());
        }

        // 3. Personal (Medio y Alto)
        $recepcionistas = [];
        $instructores = DB::connection('mysql')->table('Instructor')->orderBy('nombre', 'asc')->get();

        if ($this->tieneNivelMinimo($nivelPermiso, 'Medio')) {
            $recepcionistas = DB::connection('mysql')->table('Recepcionista')->get();
        }

        // 4. Membresías (RF-25 y RF-26) y Clases (RF-27 y RF-28)
        $membresias = DB::connection('mysql')->table('Membresia')
            ->orderBy('id_Membresia', 'asc')
            ->get();

        $clasesCatalogo = DB::connection('mysql')->table('Clase')
            ->leftJoin('Instructor', 'Clase.id_Instructor', '=', 'Instructor.id_Instructor')
            ->select('Clase.*', DB::raw("COALESCE(Instructor.nombre, Clase.id_Instructor) as nombre_instructor"))
            ->orderBy('Clase.id_Clase', 'asc')
            ->get();

        // 5. RF-33: Reporte de asistencia por periodo
        $fechaInicioRep = $request->input('fecha_inicio', $ahora->copy()->startOfMonth()->format('Y-m-d'));
        $fechaFinRep = $request->input('fecha_fin', $ahora->format('Y-m-d'));
        $claseFiltroRep = $request->input('clase_reporte', '');

        $asistenciasQuery = DB::connection('mysql')->table('Asistencia')
            ->leftJoin('Cliente', 'Asistencia.id_Cliente', '=', 'Cliente.id_Cliente')
            ->leftJoin('Clase', 'Asistencia.id_Clase', '=', 'Clase.id_Clase')
            ->select(
                'Asistencia.*',
                DB::raw("COALESCE(Cliente.nombre, Asistencia.id_Cliente) as nombre_cliente"),
                DB::raw("COALESCE(Clase.nombre, Asistencia.id_Clase) as nombre_clase")
            )
            ->whereBetween('Asistencia.fecha_asistencia', [$fechaInicioRep, $fechaFinRep])
            ->orderBy('Asistencia.fecha_asistencia', 'desc')
            ->orderBy('Asistencia.hora_registro', 'desc');

        if (!empty($claseFiltroRep)) {
            $asistenciasQuery->where('Asistencia.id_Clase', $claseFiltroRep);
        }

        $reporteAsistencias = $asistenciasQuery->get();

        // 6. RF-34: Reporte de ocupación de clases
        $reporteOcupacion = DB::connection('mysql')->table('Clase')
            ->leftJoin('Instructor', 'Clase.id_Instructor', '=', 'Instructor.id_Instructor')
            ->leftJoin('Inscripcion_Clase', function ($join) {
                $join->on('Clase.id_Clase', '=', 'Inscripcion_Clase.id_Clase')
                     ->where('Inscripcion_Clase.estado', '!=', 'Cancelada');
            })
            ->select(
                'Clase.id_Clase',
                'Clase.nombre',
                'Clase.horario',
                'Clase.dias_semana',
                'Clase.salon',
                'Clase.cupo_maximo',
                DB::raw("COALESCE(Instructor.nombre, Clase.id_Instructor) as nombre_instructor"),
                DB::raw("COUNT(Inscripcion_Clase.id_Reserva) as inscritos_actuales")
            )
            ->groupBy(
                'Clase.id_Clase',
                'Clase.nombre',
                'Clase.horario',
                'Clase.dias_semana',
                'Clase.salon',
                'Clase.cupo_maximo',
                'Instructor.nombre',
                'Clase.id_Instructor'
            )
            ->orderBy('Clase.id_Clase', 'asc')
            ->get()
            ->map(function ($row) {
                $cupo = max((int) $row->cupo_maximo, 1);
                $inscritos = (int) $row->inscritos_actuales;
                $row->porcentaje_ocupacion = round(($inscritos / $cupo) * 100, 1);
                $row->esta_llena = $inscritos >= (int) $row->cupo_maximo;
                return $row;
            });

        $tabActiva = $request->input('tab_activa', 'solicitudes');

        return $this->vistaSinCache('admin.dashboard', compact(
            'admin',
            'nivelPermiso',
            'esAdminAlto',
            'solicitudes',
            'estadoSolFiltro',
            'ordenSol',
            'dirSol',
            'recepcionistas',
            'instructores',
            'membresias',
            'clasesCatalogo',
            'fechaInicioRep',
            'fechaFinRep',
            'claseFiltroRep',
            'reporteAsistencias',
            'reporteOcupacion',
            'tabActiva'
        ));
    }

    // En registrarMembresia(), reemplaza el cálculo de $nuevoId por este:
    private function generarIdMembresiaSeguro(): string
    {
        $idsExistentes = DB::connection('mysql')->table('Membresia')->pluck('id_Membresia');
        $maxNum = 0;

        foreach ($idsExistentes as $idExistente) {
            $idStr = trim((string) $idExistente);
            if (preg_match('/^MEB-(\d{1,2})$/i', $idStr, $m)) {
                $num = (int) $m[1];
                if ($num > $maxNum) {
                    $maxNum = $num;
                }
            }
        }

        $siguiente = $maxNum + 1;
        if ($siguiente > 99) {
            $siguiente = 99;
        }

        return 'MEB-' . str_pad((string) $siguiente, 2, '0', STR_PAD_LEFT);
    }

    // RF-25: Registrar un tipo de membresía (Nivel Bajo, Medio o Alto)
    public function registrarMembresia(Request $request)
    {
        if ($redir = $this->validarSesionAdmin()) {
            return $redir;
        }

        $admin = (object) session('usuario_activo');
        if (!$this->tieneNivelMinimo($this->obtenerNivelPermiso($admin), 'Bajo')) {
            return back()->withErrors(['permiso' => 'No tienes permisos suficientes para registrar membresías.']);
        }

        $request->validate([
            'nombre_plan'   => 'required|string|max:80',
            'descripcion'   => 'required|string|max:255',
            'costo'         => 'required|numeric|min:0.01',
            'duracion_dias' => 'required|integer|min:1|max:3650',
        ]);

        $nuevoId = $this->generarIdMembresiaSeguro();

        DB::connection('mysql')->table('Membresia')->insert([
            'id_Membresia'  => $nuevoId,
            'nombre_plan'   => trim($request->input('nombre_plan')),
            'descripcion'   => trim($request->input('descripcion')),
            'costo'         => $request->input('costo'),
            'duracion_dias' => $request->input('duracion_dias'),
        ]);

        return redirect()->route('admin.dashboard', ['tab_activa' => 'gestion-config'])
            ->with('success', "Membresía {$nuevoId} registrada correctamente.");
    }

    // RF-26: Modificar un tipo de membresía (Nivel Bajo, Medio o Alto)
    public function modificarMembresia(Request $request)
    {
        if ($redir = $this->validarSesionAdmin()) {
            return $redir;
        }

        $admin = (object) session('usuario_activo');
        if (!$this->tieneNivelMinimo($this->obtenerNivelPermiso($admin), 'Bajo')) {
            return back()->withErrors(['permiso' => 'No tienes permisos suficientes para modificar membresías.']);
        }

        $request->validate([
            'id_Membresia'  => 'required|string',
            'nombre_plan'   => 'required|string|max:80',
            'descripcion'   => 'required|string|max:255',
            'costo'         => 'required|numeric|min:0.01',
            'duracion_dias' => 'required|integer|min:1|max:3650',
        ]);

        $existe = DB::connection('mysql')->table('Membresia')
            ->where('id_Membresia', $request->input('id_Membresia'))
            ->exists();

        if (!$existe) {
            return back()->withErrors(['membresia' => 'La membresía seleccionada no existe.']);
        }

        DB::connection('mysql')->table('Membresia')
            ->where('id_Membresia', $request->input('id_Membresia'))
            ->update([
                'nombre_plan'   => trim($request->input('nombre_plan')),
                'descripcion'   => trim($request->input('descripcion')),
                'costo'         => $request->input('costo'),
                'duracion_dias' => $request->input('duracion_dias'),
            ]);

        return redirect()->route('admin.dashboard', ['tab_activa' => 'gestion-config'])
            ->with('success', "Membresía {$request->input('id_Membresia')} actualizada.");
    }

    // RF-27: Registrar una clase (Nivel Medio o Alto)
    public function registrarClase(Request $request)
    {
        if ($redir = $this->validarSesionAdmin()) {
            return $redir;
        }

        $admin = (object) session('usuario_activo');
        if (!$this->tieneNivelMinimo($this->obtenerNivelPermiso($admin), 'Medio')) {
            return back()->withErrors(['permiso' => 'RF-27 requiere nivel Medio o Alto.']);
        }

        $request->validate([
            'nombre' => 'required|string|max:100',
            'horario' => 'required|string|max:40',
            'dias_semana' => 'required|string|max:80',
            'salon' => 'required|string|max:60',
            'cupo_maximo' => 'required|integer|min:1|max:500',
            'id_Instructor' => 'required|string',
        ]);

        $instructorExiste = DB::connection('mysql')->table('Instructor')
            ->where('id_Instructor', $request->input('id_Instructor'))
            ->exists();

        if (!$instructorExiste) {
            return back()->withErrors(['clase' => 'El instructor seleccionado no existe.']);
        }

        $ultima = DB::connection('mysql')->table('Clase')->orderBy('id_Clase', 'desc')->first();
        $num = 1;
        if ($ultima && preg_match('/(\d+)$/', (string) $ultima->id_Clase, $m)) {
            $num = ((int) $m[1]) + 1;
        }
        $nuevoId = 'CLS-' . str_pad($num, 4, '0', STR_PAD_LEFT);

        DB::connection('mysql')->table('Clase')->insert([
            'id_Clase' => $nuevoId,
            'nombre' => trim($request->input('nombre')),
            'horario' => trim($request->input('horario')),
            'dias_semana' => trim($request->input('dias_semana')),
            'salon' => trim($request->input('salon')),
            'cupo_maximo' => $request->input('cupo_maximo'),
            'id_Instructor' => $request->input('id_Instructor'),
        ]);

        return redirect()->route('admin.dashboard', ['tab_activa' => 'gestion-config'])
            ->with('success', "Clase {$nuevoId} registrada correctamente.");
    }

    // RF-28: Modificar el horario de una clase (Nivel Alto)
    public function modificarHorarioClase(Request $request)
    {
        if ($redir = $this->validarSesionAdmin()) {
            return $redir;
        }

        $admin = (object) session('usuario_activo');
        if (!$this->tieneNivelMinimo($this->obtenerNivelPermiso($admin), 'Alto')) {
            return back()->withErrors(['permiso' => 'RF-28 requiere nivel Alto.']);
        }

        $request->validate([
            'id_Clase' => 'required|string',
            'horario' => 'required|string|max:40',
            'dias_semana' => 'nullable|string|max:80',
        ]);

        $clase = DB::connection('mysql')->table('Clase')
            ->where('id_Clase', $request->input('id_Clase'))
            ->first();

        if (!$clase) {
            return back()->withErrors(['clase' => 'La clase seleccionada no existe.']);
        }

        $datosUpdate = [
            'horario' => trim($request->input('horario')),
        ];

        if ($request->filled('dias_semana')) {
            $datosUpdate['dias_semana'] = trim($request->input('dias_semana'));
        }

        DB::connection('mysql')->table('Clase')
            ->where('id_Clase', $clase->id_Clase)
            ->update($datosUpdate);

        return redirect()->route('admin.dashboard', ['tab_activa' => 'gestion-config'])
            ->with('success', "Horario de la clase {$clase->id_Clase} actualizado.");
    }

    public function exportarPagosXlsx(Request $request)
    {
        if ($redir = $this->validarSesionAdmin()) {
            return $redir;
        }

        $admin = (object) session('usuario_activo');
        if (!$this->tieneNivelMinimo($this->obtenerNivelPermiso($admin), 'Bajo')) {
            return back()->withErrors(['permiso' => 'No tienes permisos para exportar reportes de pagos.']);
        }

        $anioFiltro = $request->input('anio_pago', '');
        $semestreFiltro = $request->input('semestre_pago', '');

        $query = DB::connection('mysql')->table('Pago')
            ->leftJoin('Cliente', 'Pago.id_Cliente', '=', 'Cliente.id_Cliente')
            ->leftJoin('Membresia', 'Cliente.id_Membresia', '=', 'Membresia.id_Membresia')
            ->select(
                'Pago.id_Pago',
                'Pago.fecha_Pago',
                'Pago.id_Cliente',
                DB::raw("COALESCE(Cliente.nombre, 'Cliente depurado') as nombre_cliente"),
                DB::raw("COALESCE(Membresia.nombre_plan, 'Sin plan') as nombre_plan"),
                'Pago.id_Recepcionista',
                'Pago.concepto',
                'Pago.monto'
            )
            ->orderBy('Pago.fecha_Pago', 'asc')
            ->orderBy('Pago.id_Pago', 'asc');

        $pagos = $query->get()->map(function ($p) {
            $fecha = Carbon::parse($p->fecha_Pago, 'America/Mexico_City');
            $anio = (int) $fecha->format('Y');
            $mes = (int) $fecha->format('n');
            $semestreNum = $mes <= 6 ? 1 : 2;

            return (object) [
                'id_Pago'          => (string) $p->id_Pago,
                'fecha_Pago'       => $fecha->format('Y-m-d H:i:s'),
                'anio'             => $anio,
                'semestre_num'     => $semestreNum,
                'semestre_label'   => $semestreNum === 1 ? 'Semestre 1 (Ene-Jun)' : 'Semestre 2 (Jul-Dic)',
                'id_Cliente'       => (string) $p->id_Cliente,
                'nombre_cliente'   => (string) $p->nombre_cliente,
                'nombre_plan'      => (string) $p->nombre_plan,
                'id_Recepcionista' => (string) $p->id_Recepcionista,
                'concepto'         => (string) $p->concepto,
                'monto'            => (float) $p->monto,
            ];
        });

        if (!empty($anioFiltro)) {
            $pagos = $pagos->filter(fn($r) => (string) $r->anio === (string) $anioFiltro)->values();
        }
        if (!empty($semestreFiltro)) {
            $pagos = $pagos->filter(fn($r) => (string) $r->semestre_num === (string) $semestreFiltro)->values();
        }

        // Agrupar por Año -> Semestre (1 o 2)
        $agrupadoPorAnio = $pagos
            ->groupBy('anio')
            ->sortKeys()
            ->map(function ($filasAnio) {
                return $filasAnio->groupBy('semestre_num')->sortKeys();
            });

        $filasHoja = [];
        $filasHoja[] = ['REPORTE DE PAGOS DE CLIENTES POR AÑO Y SEMESTRE - ACTIVAFIT'];
        $filasHoja[] = ['Generado:', Carbon::now('America/Mexico_City')->format('Y-m-d H:i:s')];
        $filasHoja[] = [''];
        $filasHoja[] = [
            'Año',
            'Semestre',
            'ID Pago',
            'Fecha de Pago',
            'ID Cliente',
            'Cliente',
            'Membresía',
            'Recepcionista',
            'Concepto',
            'Monto ($ MXN)',
        ];

        $totalGeneral = 0.0;

        if ($agrupadoPorAnio->isEmpty()) {
            $filasHoja[] = ['', '', 'Sin pagos registrados para el filtro seleccionado', '', '', '', '', '', '', 0.0];
        } else {
            foreach ($agrupadoPorAnio as $anio => $semestres) {
                $subtotalAnio = 0.0;
                $filasHoja[] = ["=== AÑO {$anio} ==="];

                foreach ($semestres as $semNum => $filasSemestre) {
                    $nombreSem = $semNum === 1 ? 'Semestre 1 (Ene-Jun)' : 'Semestre 2 (Jul-Dic)';
                    $subtotalSem = 0.0;
                    $filasHoja[] = ["--- {$anio} • {$nombreSem} ---"];

                    foreach ($filasSemestre as $row) {
                        $subtotalSem += $row->monto;
                        $filasHoja[] = [
                            $row->anio,
                            $nombreSem,
                            $row->id_Pago,
                            $row->fecha_Pago,
                            $row->id_Cliente,
                            $row->nombre_cliente,
                            $row->nombre_plan,
                            $row->id_Recepcionista,
                            $row->concepto,
                            round($row->monto, 2),
                        ];
                    }

                    $subtotalAnio += $subtotalSem;
                    $filasHoja[] = [
                        $anio,
                        $nombreSem,
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        "Subtotal {$anio} - {$nombreSem}",
                        round($subtotalSem, 2),
                    ];
                }

                $totalGeneral += $subtotalAnio;
                $filasHoja[] = [
                    $anio,
                    'Total Anual',
                    '',
                    '',
                    '',
                    '',
                    '',
                    '',
                    "Total Pagos Año {$anio}",
                    round($subtotalAnio, 2),
                ];
                $filasHoja[] = [''];
            }

            $filasHoja[] = [
                '',
                'TOTAL GENERAL',
                '',
                '',
                '',
                '',
                '',
                '',
                'Total General de Pagos',
                round($totalGeneral, 2),
            ];
        }

        $xlsxBytes = $this->construirArchivoXlsx($filasHoja, 'Pagos por Semestre y Año');
        $nombreArchivo = 'reporte_pagos_semestres_' . Carbon::now('America/Mexico_City')->format('Ymd_His') . '.xlsx';

        return response($xlsxBytes, 200, [
            'Content-Type'        => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $nombreArchivo . '"',
            'Cache-Control'       => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma'              => 'no-cache',
        ]);
    }

    private function colLetra(int $indexZeroBased): string
    {
        $letra = '';
        $n = $indexZeroBased + 1;
        while ($n > 0) {
            $rem = ($n - 1) % 26;
            $letra = chr(65 + $rem) . $letra;
            $n = intdiv($n - 1, 26);
        }
        return $letra;
    }

    private function construirArchivoXlsx(array $filas, string $nombreHoja = 'Pagos'): string
    {
        $escapeXml = fn($v) => htmlspecialchars((string) $v, ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $hojaLimpia = mb_substr(preg_replace('/[\\\\\/\?\*\[\]:]/', '', $nombreHoja) ?: 'Pagos', 0, 31);

        $sheetRowsXml = '';
        foreach ($filas as $rIdx => $fila) {
            $numFila = $rIdx + 1;
            $cellsXml = '';
            foreach (array_values($fila) as $cIdx => $valor) {
                if ($valor === null || $valor === '') {
                    continue;
                }
                $ref = $this->colLetra($cIdx) . $numFila;
                if (is_int($valor) || is_float($valor)) {
                    $cellsXml .= '<c r="' . $ref . '"><v>' . $valor . '</v></c>';
                } else {
                    $cellsXml .= '<c r="' . $ref . '" t="inlineStr"><is><t>' . $escapeXml($valor) . '</t></is></c>';
                }
            }
            $sheetRowsXml .= '<row r="' . $numFila . '">' . $cellsXml . '</row>';
        }

        $contentTypes = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '</Types>';

        $rels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';

        $workbook = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" '
            . 'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets><sheet name="' . $escapeXml($hojaLimpia) . '" sheetId="1" r:id="rId1"/></sheets>'
            . '</workbook>';

        $workbookRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '</Relationships>';

        $worksheet = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<sheetData>' . $sheetRowsXml . '</sheetData>'
            . '</worksheet>';

        $tmpFile = tempnam(sys_get_temp_dir(), 'af_xlsx_');
        $zip = new \ZipArchive();
        if ($zip->open($tmpFile, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('No se pudo crear el archivo XLSX temporal.');
        }

        $zip->addFromString('[Content_Types].xml', $contentTypes);
        $zip->addFromString('_rels/.rels', $rels);
        $zip->addFromString('xl/workbook.xml', $workbook);
        $zip->addFromString('xl/_rels/workbook.xml.rels', $workbookRels);
        $zip->addFromString('xl/worksheets/sheet1.xml', $worksheet);
        $zip->close();

        $contenido = file_get_contents($tmpFile);
        @unlink($tmpFile);

        return $contenido ?: '';
    }
}