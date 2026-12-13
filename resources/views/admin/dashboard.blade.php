<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ActivaFit - Módulo Administrador</title>
    <link rel="stylesheet" href="{{ asset('css/estilos1.css') }}">
    <style>
        html, body {
            zoom: 1;
            transform: none;
        }
        body { 
            background-color: #1a1a1a; 
            background-attachment: fixed;
            background-size: cover;
            background-position: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            margin: 0; 
            padding: 100px 20px;
        }
        
        .main-container { 
            max-width: 1100px; 
            margin: 0 auto; 
            background: rgba(244, 246, 249, 0.98); 
            padding: 30px; 
            border-radius: 12px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.4); 
        }

        .tab-btn { background: #e2e8f0; border: none; padding: 10px 18px; font-weight: bold; border-radius: 6px; cursor: pointer; font-size: 13px; }
        .tab-btn.active { background: #1a2b4c; color: white; }
        .tab-btn.disabled { background: #e2e8f0; color: #a0aec0; cursor: not-allowed; }

        .slider-horizontal {
            display: flex; gap: 20px; overflow-x: auto; padding-bottom: 15px; scroll-behavior: smooth;
        }
        .slider-horizontal::-webkit-scrollbar { height: 8px; }
        .slider-horizontal::-webkit-scrollbar-track { background: #e2e8f0; border-radius: 4px; }
        .slider-horizontal::-webkit-scrollbar-thumb { background: #cbd5e0; border-radius: 4px; }
        
        .card-item {
            min-width: 310px; max-width: 310px; flex: 0 0 auto; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 3px 8px rgba(0,0,0,0.06); border: 1px solid #e2e8f0;
        }
        .form-control {
            width: 100%; padding: 9px 10px; border: 1px solid #cbd5e0; border-radius: 6px; box-sizing: border-box; font-size: 13px;
        }
        .badge-permiso {
            font-size: 11px; padding: 3px 10px; border-radius: 12px; font-weight: bold; text-transform: uppercase;
        }
        .sub-box {
            background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 18px; margin-top: 16px;
        }
        .sub-title {
            margin: 0 0 12px 0; color: #1a2b4c; font-size: 15px; border-left: 4px solid #ff7f00; padding-left: 10px;
        }

        .table-scroll-container {
            max-height: 360px;
            overflow-y: auto;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            margin-top: 12px;
        }
        .table-scroll-container table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            font-size: 13px;
            text-align: left;
        }
        .table-scroll-container thead {
            position: sticky;
            top: 0;
            background: #1a2b4c;
            color: white;
            z-index: 10;
        }
        .table-scroll-container th { padding: 11px 12px; }
        .table-scroll-container td { padding: 10px 12px; border-bottom: 1px solid #e2e8f0; }

        /* Elementos exclusivos de móvil (ocultos en PC) */
        .mobile-topbar,
        .drawer-backdrop,
        .side-drawer,
        .mobile-only-list {
            display: none;
        }

        /* =========================================================
           ADAPTACIÓN EXCLUSIVA PARA CELULAR (pantallas <= 768px)
           ========================================================= */
        @media (max-width: 768px) {
            html, body {
                width: 100%;
                max-width: 100vw;
                overflow-x: hidden;
                padding: 62px 0 32px 0;
                box-sizing: border-box;
            }

            .desktop-topbar,
            .desktop-tabs,
            .desktop-only-block {
                display: none !important;
            }

            .mobile-only-list {
                display: flex;
                flex-direction: column;
                gap: 10px;
                margin-top: 12px;
                width: 100%;
                min-width: 0;
            }

            .mobile-topbar {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                width: 100%;
                box-sizing: border-box;
                z-index: 950;
                background: #1a2b4c;
                color: #ffffff;
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 10px 14px;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            }
            .mobile-brand-group {
                display: flex;
                align-items: center;
                gap: 10px;
                min-width: 0;
            }
            .hamburger-btn {
                background: rgba(255, 255, 255, 0.12);
                color: #ffffff;
                border: 1px solid rgba(255, 255, 255, 0.25);
                border-radius: 8px;
                width: 40px;
                height: 40px;
                font-size: 19px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                flex-shrink: 0;
            }
            .mobile-brand-title {
                font-weight: 800;
                letter-spacing: 1.5px;
                font-size: 15px;
                white-space: nowrap;
            }

            .drawer-backdrop {
                position: fixed;
                inset: 0;
                background: rgba(15, 23, 42, 0.62);
                z-index: 1100;
            }
            .drawer-backdrop.abierto {
                display: block;
            }
            .side-drawer {
                position: fixed;
                top: 0;
                left: -290px;
                width: 270px;
                max-width: 82vw;
                height: 100vh;
                background: #1a2b4c;
                color: #ffffff;
                z-index: 1200;
                padding: 16px;
                box-sizing: border-box;
                display: flex;
                flex-direction: column;
                justify-content: flex-start;
                transition: left 0.24s ease;
                box-shadow: 8px 0 24px rgba(0, 0, 0, 0.4);
                overflow-y: auto;
            }
            .side-drawer.abierto {
                left: 0;
            }
            .drawer-header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                border-bottom: 1px solid rgba(255, 255, 255, 0.16);
                padding-bottom: 12px;
                margin-bottom: 14px;
            }
            .drawer-close {
                background: transparent;
                color: #cbd5e0;
                border: 1px solid rgba(255, 255, 255, 0.2);
                border-radius: 6px;
                width: 34px;
                height: 34px;
                font-size: 18px;
                cursor: pointer;
            }
            .drawer-nav {
                display: flex;
                flex-direction: column;
                gap: 10px;
            }
            .drawer-item-btn {
                width: 100%;
                text-align: left;
                background: rgba(255, 255, 255, 0.08);
                color: #e2e8f0;
                border: 1px solid rgba(255, 255, 255, 0.12);
                padding: 12px 14px;
                border-radius: 8px;
                font-weight: 700;
                font-size: 14px;
                cursor: pointer;
            }
            .drawer-item-btn.active {
                background: #ff7f00;
                color: #ffffff;
                border-color: #ff7f00;
            }
            .drawer-item-btn.disabled {
                opacity: 0.5;
                cursor: not-allowed;
            }
            .drawer-logout-btn {
                display: block;
                text-align: center;
                background: #ffffff;
                color: #1a2b4c;
                text-decoration: none;
                font-weight: 800;
                font-size: 14px;
                padding: 12px 14px;
                border-radius: 8px;
                margin-top: 6px;
            }

            .main-container {
                width: calc(100% - 20px);
                max-width: calc(100% - 20px);
                min-width: 0;
                margin: 12px auto 0 auto;
                padding: 14px;
                border-radius: 10px;
                box-sizing: border-box;
                overflow-x: hidden;
            }
            .sub-box {
                padding: 12px;
                margin-top: 12px;
            }

            .acordeon-item {
                background: #ffffff;
                border: 1px solid #e2e8f0;
                border-radius: 10px;
                overflow: hidden;
                box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
                width: 100%;
                min-width: 0;
                box-sizing: border-box;
            }
            .acordeon-resumen {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 8px;
                padding: 12px;
                min-width: 0;
                box-sizing: border-box;
            }
            .acordeon-principal {
                min-width: 0;
                flex: 1 1 auto;
            }
            .acordeon-fila-superior {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 8px;
                margin-bottom: 4px;
            }
            .acordeon-id {
                font-size: 12px;
                font-weight: 800;
                color: #1a2b4c;
            }
            .badge-estado {
                font-size: 10px;
                font-weight: 800;
                padding: 2px 8px;
                border-radius: 999px;
                white-space: nowrap;
            }
            .badge-vigente {
                background: #dcfce7;
                color: #166534;
            }
            .badge-pendiente {
                background: #fef3c7;
                color: #b45309;
            }
            .badge-vencido {
                background: #fee2e2;
                color: #991b1b;
            }
            .acordeon-titulo {
                margin: 0;
                font-size: 14px;
                font-weight: 700;
                color: #1a2b4c;
                display: flex;
                align-items: center;
                gap: 6px;
                word-break: break-word;
            }
            .acordeon-sub {
                margin: 3px 0 0 0;
                font-size: 12px;
                color: #4a5568;
            }
            .sem-dot {
                width: 10px;
                height: 10px;
                border-radius: 50%;
                display: inline-block;
                flex-shrink: 0;
            }
            .dot-verde { background: #16a34a; }
            .dot-rojo { background: #dc2626; }
            .dot-amarillo { background: #eab308; }

            .btn-expandir {
                background: #1a2b4c;
                color: #ffffff;
                border: none;
                border-radius: 7px;
                padding: 8px 10px;
                font-size: 12px;
                font-weight: 700;
                cursor: pointer;
                white-space: nowrap;
                flex-shrink: 0;
            }
            .btn-expandir.abierto {
                background: #ff7f00;
            }
            .acordeon-detalle {
                display: none;
                padding: 12px;
                background: #f8fafc;
                border-top: 1px solid #e2e8f0;
                font-size: 13px;
                color: #334155;
                word-break: break-word;
                box-sizing: border-box;
            }
            .acordeon-item.expandido .acordeon-detalle {
                display: block;
            }
            .detalle-linea {
                margin: 4px 0;
            }
            .detalle-acciones {
                margin-top: 10px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 8px;
                flex-wrap: wrap;
            }
        }
    </style>
</head>
<body class="body-portada">

    @php
        $rangos = ['Bajo' => 1, 'Medio' => 2, 'Alto' => 3];
        $rangoActual = $rangos[$nivelPermiso] ?? 1;
    @endphp

    <!-- Barra Superior Fija Móvil (solo en <= 768px) -->
    <header class="mobile-topbar">
        <div class="mobile-brand-group">
            <button type="button" class="hamburger-btn" onclick="abrirMenuLateral()" aria-label="Abrir menú">☰</button>
            <span class="mobile-brand-title">ACTIVAFIT</span>
        </div>
        <span style="background: #ff7f00; color: white; padding: 6px 10px; border-radius: 6px; font-weight: bold; font-size: 11px;">ADMIN</span>
    </header>

    <!-- Cajón Lateral Izquierdo Móvil -->
    <div id="drawerBackdrop" class="drawer-backdrop" onclick="cerrarMenuLateral()"></div>
    <aside id="sideDrawer" class="side-drawer" aria-label="Menú del módulo administrativo">
        <div class="drawer-header">
            <strong style="letter-spacing: 1px; font-size: 14px;">PANEL ADMIN</strong>
            <button type="button" class="drawer-close" onclick="cerrarMenuLateral()" aria-label="Cerrar menú">×</button>
        </div>
        <nav class="drawer-nav">
            <button type="button" class="drawer-item-btn active" data-tab="solicitudes" onclick="seleccionarModuloMovil('solicitudes')">
                📝 Solicitudes
            </button>
            @if($rangoActual >= 2)
                <button type="button" class="drawer-item-btn" data-tab="personal" onclick="seleccionarModuloMovil('personal')">
                    👥 Personal
                </button>
            @else
                <button type="button" class="drawer-item-btn disabled" disabled>
                    🔒 Personal
                </button>
            @endif
            <button type="button" class="drawer-item-btn" data-tab="gestion-config" onclick="seleccionarModuloMovil('gestion-config')">
                ⚙️ Membresías y Clases
            </button>
            @if($rangoActual >= 1)
                <button type="button" class="drawer-item-btn" data-tab="reportes-operativos" onclick="seleccionarModuloMovil('reportes-operativos')">
                    📈 Reportes
                </button>
            @endif
            <a href="{{ route('logout') }}" class="drawer-logout-btn">Salir</a>
        </nav>
    </aside>

    <div class="main-container">
        @if(session('success'))
            <div style="background: #e6f4ea; color: #137333; padding: 12px; border-radius: 6px; margin-bottom: 20px; font-weight: bold;">
                ✅ {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div style="background: #fce8e6; color: #c5221f; padding: 12px; border-radius: 6px; margin-bottom: 20px; font-weight: bold;">
                ⚠️ {{ $errors->first() }}
            </div>
        @endif

        <!-- Barra Superior Original (PC) -->
        <div class="desktop-topbar" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
            <a href="{{ route('logout') }}" style="background: white; border: 1px solid #cbd5e0; padding: 10px 18px; text-decoration: none; border-radius: 6px; color: #2d3748; font-weight: bold; font-size: 14px;">← Cerrar Sesión</a>
            <span style="background: #ff7f00; color: white; padding: 10px 18px; border-radius: 6px; font-weight: bold; font-size: 14px;">⚡ PANEL ADMINISTRATIVO</span>
        </div>

        <!-- Cabecera Institucional -->
        <div style="background: #1a2b4c; color: white; padding: 30px; border-radius: 10px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px;">
            <div>
                <p style="margin: 0; font-size: 12px; letter-spacing: 1.5px; color: #a0aec0; font-weight: bold;">GIMNASIO ACTIVAFIT • DIRECCIÓN</p>
                <h1 style="margin: 5px 0 0 0; font-size: 28px;">Control General y Configuración</h1>
            </div>
            
            <div style="background: rgba(255, 255, 255, 0.1); padding: 15px 20px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.2); display: flex; align-items: center; gap: 15px;">
                <div style="font-size: 28px;">🛡️</div>
                <div>
                    <span style="font-size: 11px; color: #cbd5e0; display: block;">ADMINISTRADOR: <strong style="color: white;">ID: {{ $admin->id_Admin ?? 'ADM-01' }}</strong></span>
                    <h3 style="margin: 2px 0; font-size: 16px; color: #ffffff;">{{ $admin->nombre ?? 'Usuario Admin' }}</h3>
                    <span class="badge-permiso" style="background: {{ $nivelPermiso == 'Alto' ? '#ff7f00' : ($nivelPermiso == 'Medio' ? '#3182ce' : '#718096') }}; color: white;">
                        NIVEL DE ACCESO: {{ $nivelPermiso }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Pestañas según Niveles de Permiso (PC) -->
        <div class="desktop-tabs" style="margin-top: 25px; display: flex; gap: 10px; flex-wrap: wrap;">
            <button type="button" class="tab-btn active" data-tab="solicitudes" onclick="cambiarPestana('solicitudes', this)">📝 Solicitudes de Cambio</button>
            
            @if($rangoActual >= 2)
                <button type="button" class="tab-btn" data-tab="personal" onclick="cambiarPestana('personal', this)">👥 Directivo / Personal</button>
            @else
                <button type="button" class="tab-btn disabled" title="Requiere Permiso Nivel Medio o Alto">🔒 Directivo / Personal</button>
            @endif

            <button type="button" class="tab-btn" data-tab="gestion-config" onclick="cambiarPestana('gestion-config', this)">⚙️ Membresías y Clases</button>

            @if($rangoActual >= 1)
                <button type="button" class="tab-btn" data-tab="reportes-operativos" onclick="cambiarPestana('reportes-operativos', this)">📈 Reportes Operativos</button>
            @endif
        </div>

        <!-- SECCIÓN 1: SOLICITUDES DE CAMBIO -->
        <div id="seccion-solicitudes" class="seccion-panel" style="margin-top: 20px;">
            <div style="background: white; padding: 25px; border-radius: 8px; border: 1px solid #e2e8f0; box-shadow: 0 3px 8px rgba(0,0,0,0.04);">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; border-bottom: 2px solid #ff7f00; padding-bottom: 8px;">
                    <h3 style="margin: 0; color: #1a2b4c;">Solicitudes Enviadas por Instructores</h3>
                    <span style="font-size: 11px; color: #718096; background: #edf2f7; padding: 4px 10px; border-radius: 12px; font-weight: bold;">
                        🧹 Autodepuración: Registros &gt; 30 días se eliminan de la BD
                    </span>
                </div>
                
                <form method="GET" action="{{ route('admin.dashboard') }}" style="margin-top: 15px; background: #f8fafc; padding: 15px; border-radius: 6px; border: 1px solid #e2e8f0; display: flex; gap: 15px; flex-wrap: wrap; align-items: center;">
                    <input type="hidden" name="tab_activa" value="solicitudes">

                    <div>
                        <label style="font-size: 12px; font-weight: bold; color: #4a5568;">MOSTRAR BANDEJA</label>
                        <select name="estado_sol" onchange="this.form.submit()" class="form-control" style="margin-top: 3px; background: white; font-weight: bold;">
                            <option value="Pendiente" {{ ($estadoSolFiltro ?? '') == 'Pendiente' ? 'selected' : '' }}>⏳ Solo Pendientes por Revisar</option>
                            <option value="Procesadas" {{ ($estadoSolFiltro ?? '') == 'Procesadas' ? 'selected' : '' }}>✅ Historial de Procesadas (Aprobadas/Rechazadas)</option>
                        </select>
                    </div>

                    <div>
                        <label style="font-size: 12px; font-weight: bold; color: #4a5568;">ORDENAR POR</label>
                        <select name="orden_sol" onchange="this.form.submit()" class="form-control" style="margin-top: 3px; background: white;">
                            <option value="fecha" {{ ($ordenSol ?? '') == 'fecha' ? 'selected' : '' }}>Fecha Solicitada</option>
                            <option value="idSolicitudCambio" {{ ($ordenSol ?? '') == 'idSolicitudCambio' ? 'selected' : '' }}>ID Petición</option>
                            <option value="nombre_instructor" {{ ($ordenSol ?? '') == 'nombre_instructor' ? 'selected' : '' }}>Instructor</option>
                            <option value="estado" {{ ($ordenSol ?? '') == 'estado' ? 'selected' : '' }}>Estado</option>
                        </select>
                    </div>

                    <div>
                        <label style="font-size: 12px; font-weight: bold; color: #4a5568;">DIRECCIÓN</label>
                        <select name="dir_sol" onchange="this.form.submit()" class="form-control" style="margin-top: 3px; background: white;">
                            <option value="desc" {{ ($dirSol ?? '') == 'desc' ? 'selected' : '' }}>Descendente (Más reciente ⬇️)</option>
                            <option value="asc" {{ ($dirSol ?? '') == 'asc' ? 'selected' : '' }}>Ascendente (Más antiguo ⬆️)</option>
                        </select>
                    </div>
                </form>

                <!-- Tabla en PC -->
                <div class="desktop-only-block table-scroll-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID Petición</th>
                                <th>Instructor</th>
                                <th>Clase</th>
                                <th>Motivo</th>
                                <th>Fecha Solicitada</th>
                                <th>Estado Actual</th>
                                <th style="text-align: center;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($solicitudes as $sol)
                                <tr>
                                    <td style="font-weight: bold;">{{ $sol->idSolicitudCambio }}</td>
                                    <td>{{ $sol->nombre_instructor }}</td>
                                    <td>{{ $sol->nombre_clase }}</td>
                                    <td style="color: #4a5568;">{{ $sol->motivo }}</td>
                                    <td>{{ $sol->fecha }}</td>
                                    <td>
                                        @if($sol->estado == 'Aprobada')
                                            <span style="background: #e6f4ea; color: #137333; padding: 3px 8px; border-radius: 4px; font-weight: bold;">Aprobada</span>
                                        @elseif($sol->estado == 'Rechazada')
                                            <span style="background: #fce8e6; color: #c5221f; padding: 3px 8px; border-radius: 4px; font-weight: bold;">Rechazada</span>
                                        @else
                                            <span style="background: #fef3c7; color: #b45309; padding: 3px 8px; border-radius: 4px; font-weight: bold;">Pendiente</span>
                                        @endif
                                    </td>
                                    <td style="text-align: center;">
                                        @if($sol->vigente && $sol->estado == 'Pendiente')
                                            <div style="display: flex; gap: 5px; justify-content: center;">
                                                <form action="{{ route('admin.responder_solicitud') }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="id_solicitud" value="{{ $sol->idSolicitudCambio }}">
                                                    <input type="hidden" name="estado" value="Aprobada">
                                                    <button type="submit" style="background: #28a745; color: white; border: none; padding: 5px 10px; border-radius: 4px; font-weight: bold; cursor: pointer; font-size: 11px;">Aprobar</button>
                                                </form>
                                                <form action="{{ route('admin.responder_solicitud') }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="id_solicitud" value="{{ $sol->id_solicitud ?? $sol->idSolicitudCambio }}">
                                                    <input type="hidden" name="estado" value="Rechazada">
                                                    <button type="submit" style="background: #dc3545; color: white; border: none; padding: 5px 10px; border-radius: 4px; font-weight: bold; cursor: pointer; font-size: 11px;">Rechazar</button>
                                                </form>
                                            </div>
                                        @else
                                            <span style="color: #a0aec0; font-size: 11px; font-style: italic;">Sin acciones pendientes</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" style="padding: 30px; text-align: center; color: #718096; font-weight: bold; font-size: 15px;">
                                        📋 Sin solicitudes por revisar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Acordeón resumido en Celular -->
                <div class="mobile-only-list">
                    @forelse($solicitudes as $sol)
                        @php
                            $dotSol = 'dot-amarillo';
                            $badgeSol = 'badge-pendiente';
                            if ($sol->estado === 'Aprobada') {
                                $dotSol = 'dot-verde';
                                $badgeSol = 'badge-vigente';
                            } elseif ($sol->estado === 'Rechazada') {
                                $dotSol = 'dot-rojo';
                                $badgeSol = 'badge-vencido';
                            }
                        @endphp
                        <div class="acordeon-item" id="mov-adm-sol-{{ $loop->index }}">
                            <div class="acordeon-resumen">
                                <div class="acordeon-principal">
                                    <div class="acordeon-fila-superior">
                                        <span class="acordeon-id">ID: {{ $sol->idSolicitudCambio }}</span>
                                        <span class="badge-estado {{ $badgeSol }}">{{ $sol->estado }}</span>
                                    </div>
                                    <h3 class="acordeon-titulo">
                                        <span class="sem-dot {{ $dotSol }}"></span>
                                        <span>{{ $sol->nombre_clase }}</span>
                                    </h3>
                                    <p class="acordeon-sub">📅 {{ $sol->fecha }}</p>
                                </div>
                                <button type="button" class="btn-expandir" onclick="alternarAcordeon('mov-adm-sol-{{ $loop->index }}', this)">
                                    Expandir ▼
                                </button>
                            </div>
                            <div class="acordeon-detalle">
                                <p class="detalle-linea">👨‍🏫 Instructor: <strong>{{ $sol->nombre_instructor }}</strong></p>
                                <p class="detalle-linea">📝 Motivo: <strong>{{ $sol->motivo }}</strong></p>
                                @if($sol->vigente && $sol->estado == 'Pendiente')
                                    <div class="detalle-acciones">
                                        <form action="{{ route('admin.responder_solicitud') }}" method="POST" style="flex: 1;">
                                            @csrf
                                            <input type="hidden" name="id_solicitud" value="{{ $sol->idSolicitudCambio }}">
                                            <input type="hidden" name="estado" value="Aprobada">
                                            <button type="submit" style="width: 100%; background: #28a745; color: white; border: none; padding: 8px 10px; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 12px;">Aprobar</button>
                                        </form>
                                        <form action="{{ route('admin.responder_solicitud') }}" method="POST" style="flex: 1;">
                                            @csrf
                                            <input type="hidden" name="id_solicitud" value="{{ $sol->id_solicitud ?? $sol->idSolicitudCambio }}">
                                            <input type="hidden" name="estado" value="Rechazada">
                                            <button type="submit" style="width: 100%; background: #dc3545; color: white; border: none; padding: 8px 10px; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 12px;">Rechazar</button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p style="padding: 16px; text-align: center; color: #718096; font-weight: bold; font-size: 13px;">
                            📋 Sin solicitudes por revisar.
                        </p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- SECCIÓN 2: DIRECTORIO DE PERSONAL (Medio y Alto) -->
        @if($rangoActual >= 2)
            <div id="seccion-personal" class="seccion-panel" style="margin-top: 20px; display: none;">
                <div style="background: white; padding: 25px; border-radius: 8px; border: 1px solid #e2e8f0; box-shadow: 0 3px 8px rgba(0,0,0,0.04);">
                    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #ff7f00; padding-bottom: 8px; flex-wrap: wrap; gap: 10px;">
                        <h3 style="margin: 0; color: #1a2b4c;">Directorio de Personal del Gimnasio</h3>
                        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                            <button type="button" class="tab-btn active" id="btn-rec" onclick="mostrarPersonal('recepcionistas', this)">Recepcionistas</button>
                            <button type="button" class="tab-btn" id="btn-ins" onclick="mostrarPersonal('instructores', this)">Instructores</button>
                        </div>
                    </div>

                    <div id="div-recepcionistas" style="margin-top: 20px;">
                        <h4 style="color: #4a5568; margin-bottom: 10px;">📋 Personal de Recepción Registrado</h4>
                        <div class="desktop-only-block slider-horizontal">
                            @forelse($recepcionistas as $rec)
                                <div class="card-item">
                                    <div style="background: #1a2b4c; color: white; padding: 12px 15px;">
                                        <h3 style="margin: 0; font-size: 15px;">{{ $rec->id_Recepcionista }}</h3>
                                    </div>
                                    <div style="padding: 15px;">
                                        <p style="margin: 5px 0; font-size: 14px; font-weight: bold; color: #2d3748;">{{ $rec->nombre }}</p>
                                        <p style="margin: 5px 0; font-size: 13px; color: #718096;">Turno: <strong>{{ strtoupper($rec->turno) }}</strong></p>
                                    </div>
                                </div>
                            @empty
                                <p style="color: #666;">No hay recepcionistas registrados.</p>
                            @endforelse
                        </div>

                        <div class="mobile-only-list">
                            @forelse($recepcionistas as $rec)
                                <div class="acordeon-item" id="mov-rec-{{ $loop->index }}">
                                    <div class="acordeon-resumen">
                                        <div class="acordeon-principal">
                                            <div class="acordeon-fila-superior">
                                                <span class="acordeon-id">ID: {{ $rec->id_Recepcionista }}</span>
                                                <span class="badge-estado badge-vigente">{{ strtoupper($rec->turno) }}</span>
                                            </div>
                                            <h3 class="acordeon-titulo">
                                                <span class="sem-dot dot-verde"></span>
                                                <span>{{ $rec->nombre }}</span>
                                            </h3>
                                        </div>
                                        <button type="button" class="btn-expandir" onclick="alternarAcordeon('mov-rec-{{ $loop->index }}', this)">
                                            Expandir ▼
                                        </button>
                                    </div>
                                    <div class="acordeon-detalle">
                                        <p class="detalle-linea">🆔 Folio: <strong>{{ $rec->id_Recepcionista }}</strong></p>
                                        <p class="detalle-linea">🕒 Turno: <strong>{{ strtoupper($rec->turno) }}</strong></p>
                                    </div>
                                </div>
                            @empty
                                <p style="color: #666; padding: 12px; background: #f8fafc; border-radius: 8px;">No hay recepcionistas registrados.</p>
                            @endforelse
                        </div>
                    </div>

                    <div id="div-instructores" style="margin-top: 20px; display: none;">
                        <h4 style="color: #4a5568; margin-bottom: 10px;">💪 Equipo de Instructores Registrados</h4>
                        <div class="desktop-only-block slider-horizontal">
                            @forelse($instructores as $ins)
                                <div class="card-item">
                                    <div style="background: #ff7f00; color: white; padding: 12px 15px;">
                                        <h3 style="margin: 0; font-size: 15px;">{{ $ins->id_Instructor }}</h3>
                                    </div>
                                    <div style="padding: 15px;">
                                        <p style="margin: 5px 0; font-size: 14px; font-weight: bold; color: #2d3748;">{{ $ins->nombre }}</p>
                                        <p style="margin: 5px 0; font-size: 13px; color: #718096;">Especialidad: <strong>{{ $ins->especialidad }}</strong></p>
                                    </div>
                                </div>
                            @empty
                                <p style="color: #666;">No hay instructores registrados.</p>
                            @endforelse
                        </div>

                        <div class="mobile-only-list">
                            @forelse($instructores as $ins)
                                <div class="acordeon-item" id="mov-ins-dir-{{ $loop->index }}">
                                    <div class="acordeon-resumen">
                                        <div class="acordeon-principal">
                                            <div class="acordeon-fila-superior">
                                                <span class="acordeon-id">ID: {{ $ins->id_Instructor }}</span>
                                                <span class="badge-estado badge-pendiente">{{ $ins->especialidad }}</span>
                                            </div>
                                            <h3 class="acordeon-titulo">
                                                <span class="sem-dot dot-verde"></span>
                                                <span>{{ $ins->nombre }}</span>
                                            </h3>
                                        </div>
                                        <button type="button" class="btn-expandir" onclick="alternarAcordeon('mov-ins-dir-{{ $loop->index }}', this)">
                                            Expandir ▼
                                        </button>
                                    </div>
                                    <div class="acordeon-detalle">
                                        <p class="detalle-linea">🆔 Folio: <strong>{{ $ins->id_Instructor }}</strong></p>
                                        <p class="detalle-linea">🏷️ Especialidad: <strong>{{ $ins->especialidad }}</strong></p>
                                    </div>
                                </div>
                            @empty
                                <p style="color: #666; padding: 12px; background: #f8fafc; border-radius: 8px;">No hay instructores registrados.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- SECCIÓN 3: MEMBRESÍAS Y CLASES (RF-25, RF-26, RF-27, RF-28) -->
        <div id="seccion-gestion-config" class="seccion-panel" style="margin-top: 20px; display: none;">
            <div style="background: white; padding: 25px; border-radius: 8px; border: 1px solid #e2e8f0; box-shadow: 0 3px 8px rgba(0,0,0,0.04);">
                <h3 style="margin: 0 0 8px 0; color: #1a2b4c; border-bottom: 2px solid #ff7f00; padding-bottom: 8px;">
                    ⚙️ Membresías y Clases
                </h3>

                <!-- RF-25: Registrar tipo de membresía -->
                @if($rangoActual >= 1)
                    <div class="sub-box">
                        <h4 class="sub-title">Registrar Tipo de Membresía</h4>
                        <form action="{{ route('admin.registrar_membresia') }}" method="POST" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 12px; align-items: end;">
                            @csrf
                            <div>
                                <label style="font-size: 12px; font-weight: bold; color: #4a5568;">NOMBRE DEL PLAN</label>
                                <input type="text" name="nombre_plan" required placeholder="Ej. Plan Trimestral" class="form-control" style="margin-top: 4px; background: white;">
                            </div>
                            <div>
                                <label style="font-size: 12px; font-weight: bold; color: #4a5568;">DESCRIPCIÓN</label>
                                <input type="text" name="descripcion" required placeholder="Ej. Acceso a gimnasio y clases" class="form-control" style="margin-top: 4px; background: white;">
                            </div>
                            <div>
                                <label style="font-size: 12px; font-weight: bold; color: #4a5568;">COSTO ($ MXN)</label>
                                <input type="number" step="0.01" min="0.01" name="costo" required placeholder="0.00" class="form-control" style="margin-top: 4px; background: white;">
                            </div>
                            <div>
                                <label style="font-size: 12px; font-weight: bold; color: #4a5568;">DURACIÓN (DÍAS)</label>
                                <input type="number" min="1" name="duracion_dias" required placeholder="Ej. 30" class="form-control" style="margin-top: 4px; background: white;">
                            </div>
                            <div>
                                <button type="submit" style="width: 100%; background: #ff7f00; color: white; border: none; padding: 10px 14px; border-radius: 6px; font-weight: bold; cursor: pointer;">
                                    + Registrar Membresía
                                </button>
                            </div>
                        </form>
                    </div>
                @endif

                <!-- RF-26: Modificar tipo de membresía -->
                @if($rangoActual >= 1)
                    <div class="sub-box">
                        <h4 class="sub-title">Modificar Tipo de Membresía</h4>
                        <div class="desktop-only-block table-scroll-container" style="max-height: 280px;">
                            <table>
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nombre del Plan</th>
                                        <th>Descripción</th>
                                        <th>Costo ($ MXN)</th>
                                        <th>Duración (Días)</th>
                                        <th style="text-align: center;">Guardar</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($membresias as $mem)
                                        @php $formMemId = 'form-mem-' . $mem->id_Membresia; @endphp
                                        <tr>
                                            <td style="font-weight: bold;">
                                                {{ $mem->id_Membresia }}
                                                <form id="{{ $formMemId }}" action="{{ route('admin.modificar_membresia') }}" method="POST" style="display:none;">
                                                    @csrf
                                                    <input type="hidden" name="id_Membresia" value="{{ $mem->id_Membresia }}">
                                                </form>
                                            </td>
                                            <td><input type="text" name="nombre_plan" form="{{ $formMemId }}" value="{{ $mem->nombre_plan }}" required class="form-control" style="padding: 6px;"></td>
                                            <td><input type="text" name="descripcion" form="{{ $formMemId }}" value="{{ $mem->descripcion ?? '' }}" required class="form-control" style="padding: 6px;"></td>
                                            <td><input type="number" step="0.01" min="0.01" name="costo" form="{{ $formMemId }}" value="{{ $mem->costo }}" required class="form-control" style="padding: 6px;"></td>
                                            <td><input type="number" min="1" name="duracion_dias" form="{{ $formMemId }}" value="{{ $mem->duracion_dias }}" required class="form-control" style="padding: 6px;"></td>
                                            <td style="text-align: center;">
                                                <button type="submit" form="{{ $formMemId }}" style="background: #1a2b4c; color: white; border: none; padding: 6px 12px; border-radius: 4px; font-weight: bold; cursor: pointer; font-size: 12px;">
                                                    Actualizar
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" style="text-align: center; color: #718096; padding: 20px;">No hay membresías registradas.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mobile-only-list">
                            @forelse($membresias as $mem)
                                <div class="acordeon-item" id="mov-mem-{{ $loop->index }}">
                                    <div class="acordeon-resumen">
                                        <div class="acordeon-principal">
                                            <div class="acordeon-fila-superior">
                                                <span class="acordeon-id">ID: {{ $mem->id_Membresia }}</span>
                                                <span class="badge-estado badge-vigente">${{ number_format($mem->costo, 2) }}</span>
                                            </div>
                                            <h3 class="acordeon-titulo">
                                                <span class="sem-dot dot-verde"></span>
                                                <span>{{ $mem->nombre_plan }}</span>
                                            </h3>
                                            <p class="acordeon-sub">⏳ {{ $mem->duracion_dias }} días</p>
                                        </div>
                                        <button type="button" class="btn-expandir" onclick="alternarAcordeon('mov-mem-{{ $loop->index }}', this)">
                                            Expandir ▼
                                        </button>
                                    </div>
                                    <div class="acordeon-detalle">
                                        <form action="{{ route('admin.modificar_membresia') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="id_Membresia" value="{{ $mem->id_Membresia }}">
                                            <label style="font-size: 11px; font-weight: bold; color: #4a5568;">NOMBRE DEL PLAN</label>
                                            <input type="text" name="nombre_plan" value="{{ $mem->nombre_plan }}" required class="form-control" style="padding: 6px; margin-bottom: 8px; background: white;">
                                            <label style="font-size: 11px; font-weight: bold; color: #4a5568;">DESCRIPCIÓN</label>
                                            <input type="text" name="descripcion" value="{{ $mem->descripcion ?? '' }}" required class="form-control" style="padding: 6px; margin-bottom: 8px; background: white;">
                                            <div style="display: flex; gap: 8px; margin-bottom: 10px;">
                                                <div style="flex: 1;">
                                                    <label style="font-size: 11px; font-weight: bold; color: #4a5568;">COSTO</label>
                                                    <input type="number" step="0.01" min="0.01" name="costo" value="{{ $mem->costo }}" required class="form-control" style="padding: 6px; background: white;">
                                                </div>
                                                <div style="flex: 1;">
                                                    <label style="font-size: 11px; font-weight: bold; color: #4a5568;">DÍAS</label>
                                                    <input type="number" min="1" name="duracion_dias" value="{{ $mem->duracion_dias }}" required class="form-control" style="padding: 6px; background: white;">
                                                </div>
                                            </div>
                                            <button type="submit" style="width: 100%; background: #1a2b4c; color: white; border: none; padding: 8px; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 12px;">
                                                Actualizar
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <p style="text-align: center; color: #718096; padding: 12px; background: white; border-radius: 8px;">No hay membresías registradas.</p>
                            @endforelse
                        </div>
                    </div>
                @endif

                <!-- RF-27: Registrar una clase (Mínimo Nivel Medio) -->
                @if($rangoActual >= 2)
                    <div class="sub-box">
                        <h4 class="sub-title">Registrar Clase</h4>
                        <form action="{{ route('admin.registrar_clase') }}" method="POST" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; align-items: end;">
                            @csrf
                            <div>
                                <label style="font-size: 12px; font-weight: bold; color: #4a5568;">NOMBRE DE CLASE</label>
                                <input type="text" name="nombre" required placeholder="Ej. Yoga Matutino" class="form-control" style="margin-top: 4px; background: white;">
                            </div>
                            <div>
                                <label style="font-size: 12px; font-weight: bold; color: #4a5568;">HORARIO</label>
                                <input type="text" name="horario" required placeholder="Ej. 08:00:00" class="form-control" style="margin-top: 4px; background: white;">
                            </div>
                            <div>
                                <label style="font-size: 12px; font-weight: bold; color: #4a5568;">DÍAS DE SEMANA</label>
                                <input type="text" name="dias_semana" required placeholder="Ej. Lunes, Miércoles, Viernes" class="form-control" style="margin-top: 4px; background: white;">
                            </div>
                            <div>
                                <label style="font-size: 12px; font-weight: bold; color: #4a5568;">LUGAR / SALÓN</label>
                                <input type="text" name="salon" required placeholder="Ej. Salón A" class="form-control" style="margin-top: 4px; background: white;">
                            </div>
                            <div>
                                <label style="font-size: 12px; font-weight: bold; color: #4a5568;">CAPACIDAD</label>
                                <input type="number" min="1" name="cupo_maximo" required placeholder="Ej. 20" class="form-control" style="margin-top: 4px; background: white;">
                            </div>
                            <div>
                                <label style="font-size: 12px; font-weight: bold; color: #4a5568;">INSTRUCTOR</label>
                                <select name="id_Instructor" required class="form-control" style="margin-top: 4px; background: white;">
                                    <option value="" disabled selected>Selecciona instructor...</option>
                                    @foreach($instructores as $ins)
                                        <option value="{{ $ins->id_Instructor }}">{{ $ins->id_Instructor }} - {{ $ins->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <button type="submit" style="width: 100%; background: #3182ce; color: white; border: none; padding: 10px 14px; border-radius: 6px; font-weight: bold; cursor: pointer;">
                                    + Registrar Clase
                                </button>
                            </div>
                        </form>
                    </div>
                @endif

                <!-- RF-28: Modificar el horario de una clase (Mínimo Nivel Alto) -->
                @if($rangoActual >= 3)
                    <div class="sub-box">
                        <h4 class="sub-title">Modificar Horario de Clase</h4>
                        <div class="desktop-only-block table-scroll-container" style="max-height: 280px;">
                            <table>
                                <thead>
                                    <tr>
                                        <th>ID Clase</th>
                                        <th>Clase</th>
                                        <th>Lugar</th>
                                        <th>Instructor</th>
                                        <th>Horario</th>
                                        <th>Días</th>
                                        <th style="text-align: center;">Guardar</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($clasesCatalogo as $cl)
                                        @php $formClsId = 'form-cls-' . $cl->id_Clase; @endphp
                                        <tr>
                                            <td style="font-weight: bold;">
                                                {{ $cl->id_Clase }}
                                                <form id="{{ $formClsId }}" action="{{ route('admin.modificar_horario_clase') }}" method="POST" style="display:none;">
                                                    @csrf
                                                    <input type="hidden" name="id_Clase" value="{{ $cl->id_Clase }}">
                                                </form>
                                            </td>
                                            <td>{{ $cl->nombre }}</td>
                                            <td>{{ $cl->salon }}</td>
                                            <td>{{ $cl->nombre_instructor }}</td>
                                            <td><input type="text" name="horario" form="{{ $formClsId }}" value="{{ $cl->horario }}" required class="form-control" style="padding: 6px;"></td>
                                            <td><input type="text" name="dias_semana" form="{{ $formClsId }}" value="{{ $cl->dias_semana }}" class="form-control" style="padding: 6px;"></td>
                                            <td style="text-align: center;">
                                                <button type="submit" form="{{ $formClsId }}" style="background: #ff7f00; color: white; border: none; padding: 6px 12px; border-radius: 4px; font-weight: bold; cursor: pointer; font-size: 12px;">
                                                    Actualizar Horario
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" style="text-align: center; color: #718096; padding: 20px;">No hay clases registradas.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mobile-only-list">
                            @forelse($clasesCatalogo as $cl)
                                <div class="acordeon-item" id="mov-cls-adm-{{ $loop->index }}">
                                    <div class="acordeon-resumen">
                                        <div class="acordeon-principal">
                                            <div class="acordeon-fila-superior">
                                                <span class="acordeon-id">ID: {{ $cl->id_Clase }}</span>
                                                <span class="badge-estado badge-pendiente">{{ $cl->salon }}</span>
                                            </div>
                                            <h3 class="acordeon-titulo">
                                                <span class="sem-dot dot-verde"></span>
                                                <span>{{ $cl->nombre }}</span>
                                            </h3>
                                            <p class="acordeon-sub">🕒 {{ $cl->horario }}</p>
                                        </div>
                                        <button type="button" class="btn-expandir" onclick="alternarAcordeon('mov-cls-adm-{{ $loop->index }}', this)">
                                            Expandir ▼
                                        </button>
                                    </div>
                                    <div class="acordeon-detalle">
                                        <p class="detalle-linea">👨‍🏫 Instructor: <strong>{{ $cl->nombre_instructor }}</strong></p>
                                        <form action="{{ route('admin.modificar_horario_clase') }}" method="POST" style="margin-top: 8px;">
                                            @csrf
                                            <input type="hidden" name="id_Clase" value="{{ $cl->id_Clase }}">
                                            <label style="font-size: 11px; font-weight: bold; color: #4a5568;">HORARIO</label>
                                            <input type="text" name="horario" value="{{ $cl->horario }}" required class="form-control" style="padding: 6px; margin-bottom: 8px; background: white;">
                                            <label style="font-size: 11px; font-weight: bold; color: #4a5568;">DÍAS</label>
                                            <input type="text" name="dias_semana" value="{{ $cl->dias_semana }}" class="form-control" style="padding: 6px; margin-bottom: 10px; background: white;">
                                            <button type="submit" style="width: 100%; background: #ff7f00; color: white; border: none; padding: 8px; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 12px;">
                                                Actualizar Horario
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <p style="text-align: center; color: #718096; padding: 12px; background: white; border-radius: 8px;">No hay clases registradas.</p>
                            @endforelse
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- SECCIÓN 4: REPORTES OPERATIVOS (RF-33 y RF-34) -->
        @if($rangoActual >= 1)
            <div id="seccion-reportes-operativos" class="seccion-panel" style="margin-top: 20px; display: none;">
                <div style="background: white; padding: 25px; border-radius: 8px; border: 1px solid #e2e8f0; box-shadow: 0 3px 8px rgba(0,0,0,0.04);">
                    <h3 style="margin: 0 0 8px 0; color: #1a2b4c; border-bottom: 2px solid #ff7f00; padding-bottom: 8px;">
                        📈 Reportes Operativos • Asistencia por Periodo y Ocupación de Clases
                    </h3>

                    <!-- RF-33: Reporte de asistencia por periodo -->
                    <div class="sub-box">
                        <h4 class="sub-title">Reporte de Asistencia por Periodo</h4>
                        <form method="GET" action="{{ route('admin.dashboard') }}" style="display: flex; gap: 14px; flex-wrap: wrap; align-items: end;">
                            <input type="hidden" name="tab_activa" value="reportes-operativos">
                            <div>
                                <label style="font-size: 12px; font-weight: bold; color: #4a5568;">FECHA INICIO</label>
                                <input type="date" name="fecha_inicio" value="{{ $fechaInicioRep }}" class="form-control" style="margin-top: 4px; background: white;">
                            </div>
                            <div>
                                <label style="font-size: 12px; font-weight: bold; color: #4a5568;">FECHA FIN</label>
                                <input type="date" name="fecha_fin" value="{{ $fechaFinRep }}" class="form-control" style="margin-top: 4px; background: white;">
                            </div>
                            <div>
                                <label style="font-size: 12px; font-weight: bold; color: #4a5568;">CLASE</label>
                                <select name="clase_reporte" class="form-control" style="margin-top: 4px; background: white;">
                                    <option value="">Todas las clases</option>
                                    @foreach($clasesCatalogo as $cl)
                                        <option value="{{ $cl->id_Clase }}" {{ ($claseFiltroRep ?? '') == $cl->id_Clase ? 'selected' : '' }}>
                                            {{ $cl->id_Clase }} - {{ $cl->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <button type="submit" style="background: #1a2b4c; color: white; border: none; padding: 10px 16px; border-radius: 6px; font-weight: bold; cursor: pointer;">
                                    Consultar Periodo
                                </button>
                            </div>
                        </form>

                        <p style="margin: 12px 0 0 0; font-size: 13px; font-weight: bold; color: #2d3748;">
                            Total de asistencias en el periodo: <span style="color: #ff7f00;">{{ count($reporteAsistencias) }}</span>
                        </p>

                        <div class="desktop-only-block table-scroll-container" style="max-height: 260px;">
                            <table>
                                <thead>
                                    <tr>
                                        <th>ID Asistencia</th>
                                        <th>Cliente</th>
                                        <th>Clase</th>
                                        <th>Fecha</th>
                                        <th>Hora</th>
                                        <th>Membresía</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($reporteAsistencias as $ast)
                                        <tr>
                                            <td style="font-weight: bold;">{{ $ast->id_Asistencia }}</td>
                                            <td>{{ $ast->nombre_cliente }}</td>
                                            <td>{{ $ast->nombre_clase }}</td>
                                            <td>{{ $ast->fecha_asistencia }}</td>
                                            <td>{{ $ast->hora_registro }}</td>
                                            <td>{{ $ast->estado_membresia }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" style="text-align: center; color: #718096; padding: 20px;">
                                                No hay asistencias registradas en el rango seleccionado.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mobile-only-list">
                            @forelse($reporteAsistencias as $ast)
                                @php $vig = $ast->estado_membresia === 'Vigente'; @endphp
                                <div class="acordeon-item" id="mov-rep-ast-{{ $loop->index }}">
                                    <div class="acordeon-resumen">
                                        <div class="acordeon-principal">
                                            <div class="acordeon-fila-superior">
                                                <span class="acordeon-id">ID: {{ $ast->id_Asistencia }}</span>
                                                <span class="badge-estado {{ $vig ? 'badge-vigente' : 'badge-vencido' }}">{{ $ast->estado_membresia }}</span>
                                            </div>
                                            <h3 class="acordeon-titulo">
                                                <span class="sem-dot {{ $vig ? 'dot-verde' : 'dot-rojo' }}"></span>
                                                <span>{{ $ast->nombre_clase }}</span>
                                            </h3>
                                            <p class="acordeon-sub">🕒 {{ $ast->fecha_asistencia }} {{ $ast->hora_registro }}</p>
                                        </div>
                                        <button type="button" class="btn-expandir" onclick="alternarAcordeon('mov-rep-ast-{{ $loop->index }}', this)">
                                            Expandir ▼
                                        </button>
                                    </div>
                                    <div class="acordeon-detalle">
                                        <p class="detalle-linea">👤 Cliente: <strong>{{ $ast->nombre_cliente }}</strong></p>
                                    </div>
                                </div>
                            @empty
                                <p style="text-align: center; color: #718096; padding: 12px; background: white; border-radius: 8px;">
                                    No hay asistencias registradas en el rango seleccionado.
                                </p>
                            @endforelse
                        </div>
                    </div>

                    <!-- RF-34: Reporte de ocupación de clases -->
                    <div class="sub-box">
                        <h4 class="sub-title">Reporte de Ocupación de Clases</h4>
                        <div class="desktop-only-block table-scroll-container" style="max-height: 280px;">
                            <table>
                                <thead>
                                    <tr>
                                        <th>ID Clase</th>
                                        <th>Clase</th>
                                        <th>Instructor</th>
                                        <th>Horario / Días</th>
                                        <th>Lugar</th>
                                        <th>Ocupación</th>
                                        <th>% Ocupación</th>
                                        <th>Estado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($reporteOcupacion as $oc)
                                        <tr>
                                            <td style="font-weight: bold;">{{ $oc->id_Clase }}</td>
                                            <td>{{ $oc->nombre }}</td>
                                            <td>{{ $oc->nombre_instructor }}</td>
                                            <td>{{ $oc->horario }} ({{ $oc->dias_semana }})</td>
                                            <td>{{ $oc->salon }}</td>
                                            <td style="font-weight: bold;">{{ $oc->inscritos_actuales }} / {{ $oc->cupo_maximo }}</td>
                                            <td>{{ $oc->porcentaje_ocupacion }}%</td>
                                            <td>
                                                @if($oc->esta_llena)
                                                    <span style="background: #fce8e6; color: #c5221f; padding: 3px 8px; border-radius: 4px; font-weight: bold; font-size: 11px;">LLENA</span>
                                                @else
                                                    <span style="background: #e6f4ea; color: #137333; padding: 3px 8px; border-radius: 4px; font-weight: bold; font-size: 11px;">DISPONIBLE</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" style="text-align: center; color: #718096; padding: 20px;">
                                                No hay clases registradas para calcular ocupación.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mobile-only-list">
                            @forelse($reporteOcupacion as $oc)
                                <div class="acordeon-item" id="mov-rep-oc-{{ $loop->index }}">
                                    <div class="acordeon-resumen">
                                        <div class="acordeon-principal">
                                            <div class="acordeon-fila-superior">
                                                <span class="acordeon-id">ID: {{ $oc->id_Clase }}</span>
                                                <span class="badge-estado {{ $oc->esta_llena ? 'badge-vencido' : 'badge-vigente' }}">
                                                    {{ $oc->porcentaje_ocupacion }}%
                                                </span>
                                            </div>
                                            <h3 class="acordeon-titulo">
                                                <span class="sem-dot {{ $oc->esta_llena ? 'dot-rojo' : 'dot-verde' }}"></span>
                                                <span>{{ $oc->nombre }}</span>
                                            </h3>
                                            <p class="acordeon-sub">🕒 {{ $oc->horario }} • {{ $oc->inscritos_actuales }}/{{ $oc->cupo_maximo }}</p>
                                        </div>
                                        <button type="button" class="btn-expandir" onclick="alternarAcordeon('mov-rep-oc-{{ $loop->index }}', this)">
                                            Expandir ▼
                                        </button>
                                    </div>
                                    <div class="acordeon-detalle">
                                        <p class="detalle-linea">👨‍🏫 Instructor: <strong>{{ $oc->nombre_instructor }}</strong></p>
                                        <p class="detalle-linea">📅 Días: <strong>{{ $oc->dias_semana }}</strong></p>
                                        <p class="detalle-linea">🏢 Salón: <strong>{{ $oc->salon }}</strong></p>
                                    </div>
                                </div>
                            @empty
                                <p style="text-align: center; color: #718096; padding: 12px; background: white; border-radius: 8px;">
                                    No hay clases registradas para calcular ocupación.
                                </p>
                            @endforelse
                        </div>
                    </div>

                    <!-- Exportación XLSX de pagos por año y semestre -->
                    <div class="sub-box">
                        <h4 class="sub-title">Exportar Pagos de Clientes (.xlsx por Año y Semestre)</h4>
                        <form method="GET" action="{{ route('admin.exportar_pagos_xlsx') }}" style="display: flex; gap: 14px; flex-wrap: wrap; align-items: end;">
                            <div>
                                <label style="font-size: 12px; font-weight: bold; color: #4a5568;">AÑO (OPCIONAL)</label>
                                <input type="number" name="anio_pago" min="2020" max="2099" placeholder="Todos (Ej. 2026)" class="form-control" style="margin-top: 4px; background: white;">
                            </div>
                            <div>
                                <label style="font-size: 12px; font-weight: bold; color: #4a5568;">SEMESTRE (OPCIONAL)</label>
                                <select name="semestre_pago" class="form-control" style="margin-top: 4px; background: white;">
                                    <option value="">Ambos semestres</option>
                                    <option value="1">Semestre 1 (Enero - Junio)</option>
                                    <option value="2">Semestre 2 (Julio - Diciembre)</option>
                                </select>
                            </div>
                            <div>
                                <button type="submit" style="background: #166534; color: white; border: none; padding: 10px 16px; border-radius: 6px; font-weight: bold; cursor: pointer;">
                                    📥 Descargar Pagos (.xlsx)
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <script>
        function abrirMenuLateral() {
            document.getElementById('sideDrawer').classList.add('abierto');
            document.getElementById('drawerBackdrop').classList.add('abierto');
        }

        function cerrarMenuLateral() {
            document.getElementById('sideDrawer').classList.remove('abierto');
            document.getElementById('drawerBackdrop').classList.remove('abierto');
        }

        function colapsarTodosLosAcordeones(exceptoId = null) {
            document.querySelectorAll('.acordeon-item').forEach(item => {
                if (item.id !== exceptoId) {
                    item.classList.remove('expandido');
                    const btn = item.querySelector('.btn-expandir');
                    if (btn) {
                        btn.classList.remove('abierto');
                        btn.textContent = 'Expandir ▼';
                    }
                }
            });
        }

        function alternarAcordeon(itemId, boton) {
            const item = document.getElementById(itemId);
            if (!item) return;

            const yaAbierto = item.classList.contains('expandido');
            colapsarTodosLosAcordeones(yaAbierto ? null : itemId);

            if (!yaAbierto) {
                item.classList.add('expandido');
                if (boton) {
                    boton.classList.add('abierto');
                    boton.textContent = 'Ocultar ▲';
                }
            } else {
                item.classList.remove('expandido');
                if (boton) {
                    boton.classList.remove('abierto');
                    boton.textContent = 'Expandir ▼';
                }
            }
        }

        function cambiarPestana(seccionId, boton) {
            colapsarTodosLosAcordeones(null);

            document.querySelectorAll('.seccion-panel').forEach(panel => {
                panel.style.display = 'none';
            });
            const target = document.getElementById('seccion-' + seccionId);
            if (target) {
                target.style.display = 'block';
            }
            
            document.querySelectorAll('.tab-btn, .drawer-item-btn').forEach(btn => {
                if (!btn.classList.contains('disabled')) {
                    btn.classList.remove('active');
                    if (btn.dataset.tab === seccionId) {
                        btn.classList.add('active');
                    }
                }
            });
            if (boton && !boton.classList.contains('disabled')) {
                boton.classList.add('active');
            }
        }

        function seleccionarModuloMovil(seccionId) {
            cambiarPestana(seccionId);
            cerrarMenuLateral();
        }

        function mostrarPersonal(tipo, btn) {
            colapsarTodosLosAcordeones(null);

            if (tipo === 'recepcionistas') {
                document.getElementById('div-recepcionistas').style.display = 'block';
                document.getElementById('div-instructores').style.display = 'none';
                document.getElementById('btn-rec').classList.add('active');
                document.getElementById('btn-ins').classList.remove('active');
            } else {
                document.getElementById('div-recepcionistas').style.display = 'none';
                document.getElementById('div-instructores').style.display = 'block';
                document.getElementById('btn-rec').classList.remove('active');
                document.getElementById('btn-ins').classList.add('active');
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            var tabActiva = "{{ $tabActiva ?? 'solicitudes' }}";
            var btnTarget = document.querySelector(".tab-btn[data-tab='" + tabActiva + "']");
            if (!btnTarget || btnTarget.classList.contains('disabled')) {
                tabActiva = 'solicitudes';
                btnTarget = document.querySelector(".tab-btn[data-tab='solicitudes']");
            }
            cambiarPestana(tabActiva, btnTarget);
        });
    </script>
    <script>
        window.addEventListener('pageshow', function (event) {
            const navEntries = performance.getEntriesByType
                ? performance.getEntriesByType('navigation')
                : [];
            const esBackForward = event.persisted ||
                (navEntries.length > 0 && navEntries[0].type === 'back_forward');

            if (esBackForward) {
                window.location.reload();
            }
        });
    </script>
</body>
</html>