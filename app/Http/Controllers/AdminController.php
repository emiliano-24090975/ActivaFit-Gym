<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminController extends Controller
{

    private function tieneNivelMinimo(string $nivelActual, string $nivelRequerido): bool
    {
        $jerarquia = [
            'Bajo'  => 1,
            'Medio' => 2,
            'Alto'  => 3,
        ];

        $actual = $jerarquia[$nivelActual] ?? 1;
        $requerido = $jerarquia[$nivelRequerido] ?? 1;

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
        $nivelPermiso = 'Bajo';

        if ($idAdmin) {
            try {
                $adminDb = DB::connection('mysql')->table('administrador')
                    ->where('id_Admin', $idAdmin)
                    ->orWhere('correo', $idAdmin)
                    ->first();

                if ($adminDb) {
                    $nivelBruto = $adminDb->nivelPermisos ?? $adminDb->nivel_permiso ?? $adminDb->nivel ?? 'Bajo';
                    $nivelPermiso = ucfirst(strtolower(trim($nivelBruto)));
                }
            } catch (\Throwable $e) {
                $nivelPermiso = $admin->nivelPermisos ?? $admin->nivel_permiso ?? $admin->nivel ?? 'Bajo';
            }
        }

        return in_array($nivelPermiso, ['Bajo', 'Medio', 'Alto']) ? $nivelPermiso : 'Bajo';
    }

    public function dashboard(Request $request)
    {
        $ahora = $this->ahoraLocal();
        $adminSession = session('usuario_activo');

        if (!$adminSession || session('tipo') !== 'Admin') {
            return redirect('/')->withErrors(['codigo' => 'Por favor, inicie sesión como Administrador.']);
        }

        $admin = (object) $adminSession;
        $nivelPermiso = $this->obtenerNivelPermiso($admin);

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

        if (in_array($nivelPermiso, ['Medio', 'Alto'])) {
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

        return view('admin.dashboard', compact(
            'admin',
            'nivelPermiso',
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

    // RF-25: Registrar un tipo de membresía (Solo Nivel Bajo)
    public function registrarMembresia(Request $request)
    {
        $admin = (object) (session('usuario_activo') ?? []);
        if ($this->obtenerNivelPermiso($admin) !== 'Bajo') {
            return back()->withErrors(['permiso' => 'RF-25 está restringido al administrador de nivel Bajo.']);
        }

        $request->validate([
            'nombre_plan' => 'required|string|max:80',
            'costo' => 'required|numeric|min:0.01',
            'duracion_dias' => 'required|integer|min:1|max:3650',
        ]);

        $ultima = DB::connection('mysql')->table('Membresia')->orderBy('id_Membresia', 'desc')->first();
        $num = 1;
        if ($ultima && preg_match('/(\d+)$/', (string) $ultima->id_Membresia, $m)) {
            $num = ((int) $m[1]) + 1;
        }
        $nuevoId = 'MEM-' . str_pad($num, 4, '0', STR_PAD_LEFT);

        DB::connection('mysql')->table('Membresia')->insert([
            'id_Membresia' => $nuevoId,
            'nombre_plan' => trim($request->input('nombre_plan')),
            'costo' => $request->input('costo'),
            'duracion_dias' => $request->input('duracion_dias'),
        ]);

        return redirect()->route('admin.dashboard', ['tab_activa' => 'gestion-config'])
            ->with('success', "Membresía {$nuevoId} registrada correctamente.");
    }

    // RF-26: Modificar un tipo de membresía (Solo Nivel Bajo)
    public function modificarMembresia(Request $request)
    {
        $admin = (object) (session('usuario_activo') ?? []);
        if ($this->obtenerNivelPermiso($admin) !== 'Bajo') {
            return back()->withErrors(['permiso' => 'RF-26 está restringido al administrador de nivel Bajo.']);
        }

        $request->validate([
            'id_Membresia' => 'required|string',
            'nombre_plan' => 'required|string|max:80',
            'costo' => 'required|numeric|min:0.01',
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
                'nombre_plan' => trim($request->input('nombre_plan')),
                'costo' => $request->input('costo'),
                'duracion_dias' => $request->input('duracion_dias'),
            ]);

        return redirect()->route('admin.dashboard', ['tab_activa' => 'gestion-config'])
            ->with('success', "Membresía {$request->input('id_Membresia')} actualizada.");
    }

    // RF-27: Registrar una clase con su horario, lugar, capacidad e instructor (Solo Nivel Medio)
    public function registrarClase(Request $request)
    {
        $admin = (object) (session('usuario_activo') ?? []);
        if ($this->obtenerNivelPermiso($admin) !== 'Medio') {
            return back()->withErrors(['permiso' => 'RF-27 está restringido al administrador de nivel Medio.']);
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

    // RF-28: Modificar el horario de una clase (Solo Nivel Alto)
    public function modificarHorarioClase(Request $request)
    {
        $admin = (object) (session('usuario_activo') ?? []);
        if ($this->obtenerNivelPermiso($admin) !== 'Alto') {
            return back()->withErrors(['permiso' => 'RF-28 está restringido al administrador de nivel Alto.']);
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
}