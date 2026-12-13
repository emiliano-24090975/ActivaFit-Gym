<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ActivaFit - Módulo de Instructores</title>
    <link rel="stylesheet" href="{{ asset('css/estilos1.css') }}">
    <style>
        html, body {
            zoom: 1;
            transform: none;
        }
        body { background-color: #1a1a1a; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; padding: 20px; }
        .main-container { max-width: 1100px; margin: 0 auto; background: rgba(244, 246, 249, 0.98); padding: 30px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); }
        .tab-btn { background: #e2e8f0; border: none; padding: 10px 20px; font-weight: bold; border-radius: 6px; cursor: pointer; }
        .tab-btn.active { background: #1a2b4c; color: white; }

        .slider-horizontal {
            display: flex;
            gap: 20px;
            overflow-x: auto;
            padding-bottom: 15px;
            scroll-behavior: smooth;
        }
        .slider-horizontal::-webkit-scrollbar { height: 8px; }
        .slider-horizontal::-webkit-scrollbar-track { background: #e2e8f0; border-radius: 4px; }
        .slider-horizontal::-webkit-scrollbar-thumb { background: #cbd5e0; border-radius: 4px; }
        
        .card-item {
            min-width: 310px;
            max-width: 310px;
            flex: 0 0 auto;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 3px 8px rgba(0,0,0,0.06);
            border: 1px solid #e2e8f0;
        }
        .form-control {
            width: 100%; padding: 8px; border: 1px solid #cbd5e0; border-radius: 6px; box-sizing: border-box; font-size: 13px;
        }

        /* Contenedor con scroll vertical para evitar sobrecarga */
        .table-scroll-container {
            max-height: 400px;
            overflow-y: auto;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            margin-top: 15px;
        }
        table { width: 100%; border-collapse: collapse; background: white; font-size: 13px; text-align: left; }
        thead { position: sticky; top: 0; background: #1a2b4c; color: white; z-index: 5; }
        th, td { padding: 12px; border-bottom: 1px solid #e2e8f0; }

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

    <!-- Barra Superior Fija Móvil (solo en <= 768px) -->
    <header class="mobile-topbar">
        <div class="mobile-brand-group">
            <button type="button" class="hamburger-btn" onclick="abrirMenuLateral()" aria-label="Abrir menú">☰</button>
            <span class="mobile-brand-title">ACTIVAFIT</span>
        </div>
        <span style="background: #ff7f00; color: white; padding: 6px 10px; border-radius: 6px; font-weight: bold; font-size: 11px;">INSTRUCTOR</span>
    </header>

    <!-- Cajón Lateral Izquierdo Móvil -->
    <div id="drawerBackdrop" class="drawer-backdrop" onclick="cerrarMenuLateral()"></div>
    <aside id="sideDrawer" class="side-drawer" aria-label="Menú del módulo de instructores">
        <div class="drawer-header">
            <strong style="letter-spacing: 1px; font-size: 14px;">MÓDULO INSTRUCTOR</strong>
            <button type="button" class="drawer-close" onclick="cerrarMenuLateral()" aria-label="Cerrar menú">×</button>
        </div>
        <nav class="drawer-nav">
            <button type="button" class="drawer-item-btn active" data-tab="mis-clases" onclick="seleccionarModuloMovil('mis-clases')">
                🏋️ Mis Clases
            </button>
            <button type="button" class="drawer-item-btn" data-tab="solicitudes" onclick="seleccionarModuloMovil('solicitudes')">
                📝 Solicitudes
            </button>
            <button type="button" class="drawer-item-btn" data-tab="asesorias" onclick="seleccionarModuloMovil('asesorias')">
                🤝 Asesorías
            </button>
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
            <span style="background: #ff7f00; color: white; padding: 10px 18px; border-radius: 6px; font-weight: bold; font-size: 14px;">⚡ MÓDULO DE INSTRUCTORES</span>
        </div>

        <!-- Cabecera Azul Institucional -->
        <div style="background: #1a2b4c; color: white; padding: 30px; border-radius: 10px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px;">
            <div>
                <p style="margin: 0; font-size: 12px; letter-spacing: 1.5px; color: #a0aec0; font-weight: bold;">GIMNASIO ACTIVAFIT • INSTRUCTOR</p>
                <h1 style="margin: 5px 0 0 0; font-size: 28px;">Panel del Instructor</h1>
            </div>
            
            <div style="background: rgba(255, 255, 255, 0.1); padding: 15px 20px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.2); display: flex; align-items: center; gap: 15px;">
                <div style="font-size: 28px;">💪</div>
                <div>
                    <span style="font-size: 11px; color: #cbd5e0; display: block;">INSTRUCTOR: <strong style="color: white;">ID: {{ $instructor->id_Instructor ?? 'INS-0001' }}</strong></span>
                    <h3 style="margin: 2px 0; font-size: 16px; color: #ffffff;">{{ $instructor->nombre ?? 'Profesor' }}</h3>
                    <span style="background: #ff7f00; color: white; font-size: 10px; padding: 2px 8px; border-radius: 10px; font-weight: bold;">ESPECIALIDAD: {{ strtoupper($instructor->especialidad ?? 'GENERAL') }}</span>
                </div>
            </div>
        </div>

        <!-- Pestañas de Navegación en Memoria (PC) -->
        <div class="desktop-tabs" style="margin-top: 25px; display: flex; gap: 10px; flex-wrap: wrap;">
            <button type="button" class="tab-btn active" data-tab="mis-clases" onclick="cambiarPestana('mis-clases', this)">🏋️ Mis Clases Asignadas</button>
            <button type="button" class="tab-btn" data-tab="solicitudes" onclick="cambiarPestana('solicitudes', this)">📝 Solicitar Cambio / Cancelación</button>
            <button type="button" class="tab-btn" data-tab="asesorias" onclick="cambiarPestana('asesorias', this)">🤝 Asesorías con Clientes</button>
        </div>

        <!-- SECCIÓN 1: MIS CLASES ASIGNADAS -->
        <div id="seccion-mis-clases" class="seccion-panel" style="margin-top: 20px;">
            <div class="desktop-only-block">
                <h3 style="color: #1a2b4c; font-size: 18px; margin-bottom: 15px;">📅 Clases a tu cargo (Desliza para ver más)</h3>
                
                <div class="slider-horizontal">
                    @forelse($clasesImpartidas as $clase)
                        <div class="card-item">
                            <div style="background: #1a2b4c; color: white; padding: 15px 20px;">
                                <h3 style="margin: 0; font-size: 17px;">{{ $clase->nombre }}</h3>
                                <span style="font-size: 11px; color: #cbd5e0; letter-spacing: 1px; font-weight: bold;">SALÓN: {{ $clase->salon }}</span>
                            </div>
                            <div style="padding: 18px;">
                                <p style="margin: 5px 0; font-size: 13px; color: #4a5568;">🕒 Horario: <strong>{{ $clase->horario }}</strong></p>
                                <p style="margin: 5px 0; font-size: 13px; color: #4a5568;">📅 Días: <strong>{{ $clase->dias_semana }}</strong></p>
                                <p style="margin: 5px 0; font-size: 13px; color: #4a5568;">👥 Alumnos Inscritos: <strong>{{ $clase->inscritos_actuales }} / {{ $clase->cupo_maximo }}</strong></p>
                                
                                <div style="margin-top: 20px; text-align: center;">
                                    <span style="background: #e6f4ea; color: #137333; padding: 6px 12px; border-radius: 6px; font-weight: bold; font-size: 12px; display: inline-block;">Activa en Agenda</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p style="color: #666; padding: 20px;">Actualmente no tienes clases asignadas a tu cargo en el sistema.</p>
                    @endforelse
                </div>
            </div>

            <!-- Acordeón resumido en Celular -->
            <div class="mobile-only-list">
                @forelse($clasesImpartidas as $clase)
                    <div class="acordeon-item" id="mov-ins-clases-{{ $loop->index }}">
                        <div class="acordeon-resumen">
                            <div class="acordeon-principal">
                                <h3 class="acordeon-titulo">
                                    <span class="sem-dot dot-verde"></span>
                                    <span>{{ $clase->nombre }}</span>
                                </h3>
                                <p class="acordeon-sub">🕒 {{ $clase->horario }}</p>
                            </div>
                            <button type="button" class="btn-expandir" onclick="alternarAcordeon('mov-ins-clases-{{ $loop->index }}', this)">
                                Expandir ▼
                            </button>
                        </div>
                        <div class="acordeon-detalle">
                            <p class="detalle-linea">🏢 Salón: <strong>{{ $clase->salon }}</strong></p>
                            <p class="detalle-linea">📅 Días: <strong>{{ $clase->dias_semana }}</strong></p>
                            <p class="detalle-linea">👥 Inscritos: <strong>{{ $clase->inscritos_actuales }} / {{ $clase->cupo_maximo }}</strong></p>
                            <div class="detalle-acciones">
                                <span style="background: #e6f4ea; color: #137333; padding: 4px 10px; border-radius: 6px; font-weight: bold; font-size: 12px;">Activa en Agenda</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <p style="color: #666; padding: 12px; background: white; border-radius: 8px;">Actualmente no tienes clases asignadas a tu cargo en el sistema.</p>
                @endforelse
            </div>
        </div>

        <!-- SECCIÓN 2: SOLICITUD DE CAMBIO / CANCELACIÓN -->
        <div id="seccion-solicitudes" class="seccion-panel" style="margin-top: 20px; display: none;">
            <div style="background: white; padding: 25px; border-radius: 8px; border: 1px solid #e2e8f0; box-shadow: 0 3px 8px rgba(0,0,0,0.04);">
                <h3 style="margin-top: 0; color: #1a2b4c; border-bottom: 2px solid #ff7f00; padding-bottom: 8px;">Enviar Solicitud de Cambio o Cancelación</h3>
                
                <form action="{{ route('instructor.solicitar_cambio') }}" method="POST">
                    @csrf
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; margin-top: 20px;">
                        <div>
                            <label style="font-size: 13px; font-weight: bold; color: #4a5568; display: block; margin-bottom: 5px;">SELECCIONAR CLASE</label>
                            <select name="id_clase" required class="form-control" style="background: #fff;">
                                <option value="" disabled selected>Elige una de tus clases...</option>
                                @foreach($clasesImpartidas as $c)
                                    <option value="{{ $c->id_Clase }}">{{ $c->nombre }} ({{ $c->horario }} - {{ $c->dias_semana }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div style="margin-top: 20px;">
                        <label style="font-size: 13px; font-weight: bold; color: #4a5568; display: block; margin-bottom: 5px;">MOTIVO DEL CAMBIO O CANCELACIÓN</label>
                        <textarea name="motivo" rows="4" required placeholder="Explica detalladamente el motivo de la modificación de horario o cancelación temporal..." class="form-control"></textarea>
                    </div>

                    <div style="margin-top: 25px; text-align: right;">
                        <button type="submit" style="background: #ff7f00; color: white; border: none; padding: 12px 30px; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 15px;">
                            ENVIAR SOLICITUD AL ADMIN
                        </button>
                    </div>
                </form>

                <!-- Historial de Solicitudes Enviadas -->
                <h4 style="margin-top: 35px; color: #1a2b4c; border-bottom: 1px solid #cbd5e0; padding-bottom: 6px;">Historial de Solicitudes Enviadas</h4>
                
                <!-- Tabla en PC -->
                <div class="desktop-only-block" style="margin-top: 15px; overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse; background: white; font-size: 13px; text-align: left;">
                        <thead>
                            <tr style="background: #1a2b4c; color: white;">
                                <th style="padding: 10px;">ID Solicitud</th>
                                <th style="padding: 10px;">Clase</th>
                                <th style="padding: 10px;">Motivo</th>
                                <th style="padding: 10px;">Fecha Envío</th>
                                <th style="padding: 10px;">Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($solicitudes as $sol)
                                <tr style="border-bottom: 1px solid #e2e8f0;">
                                    <td style="padding: 10px; font-weight: bold;">{{ $sol->idSolicitudCambio }}</td>
                                    <td style="padding: 10px;">{{ $sol->nombre_clase }}</td>
                                    <td style="padding: 10px; color: #4a5568;">{{ $sol->motivo }}</td>
                                    <td style="padding: 10px;">{{ $sol->fecha }}</td>
                                    <td style="padding: 10px;">
                                        @if($sol->estado == 'Aprobada')
                                            <span style="background: #e6f4ea; color: #137333; padding: 4px 8px; border-radius: 4px; font-weight: bold;">Aprobada</span>
                                        @elseif($sol->estado == 'Rechazada')
                                            <span style="background: #fce8e6; color: #c5221f; padding: 4px 8px; border-radius: 4px; font-weight: bold;">Rechazada</span>
                                        @else
                                            <span style="background: #fef3c7; color: #b45309; padding: 4px 8px; border-radius: 4px; font-weight: bold;">Pendiente</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" style="padding: 15px; text-align: center; color: #666;">No has enviado ninguna solicitud de cambio.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Acordeón en Celular -->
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
                        <div class="acordeon-item" id="mov-sol-{{ $loop->index }}">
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
                                <button type="button" class="btn-expandir" onclick="alternarAcordeon('mov-sol-{{ $loop->index }}', this)">
                                    Expandir ▼
                                </button>
                            </div>
                            <div class="acordeon-detalle">
                                <p class="detalle-linea">📝 Motivo: <strong>{{ $sol->motivo }}</strong></p>
                            </div>
                        </div>
                    @empty
                        <p style="padding: 12px; text-align: center; color: #666; background: #f8fafc; border-radius: 8px;">No has enviado ninguna solicitud de cambio.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- SECCIÓN 3: ASESORÍAS CON CLIENTES (INSTRUCTOR) -->
        <div id="seccion-asesorias" class="seccion-panel" style="margin-top: 20px; display: none;">
            <div style="background: white; padding: 25px; border-radius: 8px; border: 1px solid #e2e8f0; box-shadow: 0 3px 8px rgba(0,0,0,0.04);">
                <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #ff7f00; padding-bottom: 8px; flex-wrap: wrap; gap: 10px;">
                    <h3 style="margin: 0; color: #1a2b4c;">Gestión de Asesorías de Clientes</h3>
                    <span style="font-size: 11px; color: #718096; background: #edf2f7; padding: 4px 10px; border-radius: 12px; font-weight: bold;">
                        🧹 Autodepuración: Registros &gt; 7 días se eliminan de la BD
                    </span>
                </div>

                <!-- Formulario de Filtro de Bandeja y Ordenamiento -->
                <form method="GET" action="{{ route('instructor.dashboard') }}" style="margin-top: 15px; background: #f8fafc; padding: 15px; border-radius: 6px; border: 1px solid #e2e8f0; display: flex; gap: 15px; flex-wrap: wrap; align-items: center;">
                    <input type="hidden" name="tab_activa" value="asesorias">
                    
                    <div>
                        <label style="font-size: 12px; font-weight: bold; color: #4a5568;">BANDEJA</label>
                        <select name="bandeja_asesoria" onchange="this.form.submit()" class="form-control" style="margin-top: 3px; background: white;">
                            <option value="Pendientes" {{ ($bandejaAsesoria ?? '') == 'Pendientes' ? 'selected' : '' }}>⏳ Solo Pendientes</option>
                            <option value="Historial" {{ ($bandejaAsesoria ?? '') == 'Historial' ? 'selected' : '' }}>📁 Completadas / Canceladas (Historial)</option>
                        </select>
                    </div>

                    <div>
                        <label style="font-size: 12px; font-weight: bold; color: #4a5568;">ORDENAR POR</label>
                        <select name="orden_asesoria" onchange="this.form.submit()" class="form-control" style="margin-top: 3px; background: white;">
                            <option value="fecha_hora" {{ ($ordenAsesoria ?? '') == 'fecha_hora' ? 'selected' : '' }}>Fecha y Hora</option>
                            <option value="id_Asesoria" {{ ($ordenAsesoria ?? '') == 'id_Asesoria' ? 'selected' : '' }}>ID Asesoría</option>
                            <option value="nombre_cliente" {{ ($ordenAsesoria ?? '') == 'nombre_cliente' ? 'selected' : '' }}>Nombre del Cliente</option>
                            <option value="estado" {{ ($ordenAsesoria ?? '') == 'estado' ? 'selected' : '' }}>Estado</option>
                        </select>
                    </div>

                    <div>
                        <label style="font-size: 12px; font-weight: bold; color: #4a5568;">DIRECCIÓN</label>
                        <select name="dir_asesoria" onchange="this.form.submit()" class="form-control" style="margin-top: 3px; background: white;">
                            <option value="asc" {{ ($dirAsesoria ?? '') == 'asc' ? 'selected' : '' }}>Ascendente</option>
                            <option value="desc" {{ ($dirAsesoria ?? '') == 'desc' ? 'selected' : '' }}>Descendente</option>
                        </select>
                    </div>
                </form>

                <!-- Tabla con Scroll Vertical en PC -->
                <div class="desktop-only-block table-scroll-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID Asesoría</th>
                                <th>Cliente</th>
                                <th>Fecha y Hora</th>
                                <th>Estado Actual</th>
                                <th>Observaciones</th>
                                <th style="text-align: center;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($asesorias as $asr)
                                <tr>
                                    <td style="font-weight: bold;">{{ $asr->id_Asesoria }}</td>
                                    <td>{{ $asr->nombre_cliente }}</td>
                                    <td>{{ $asr->fecha_hora }}</td>
                                    <td>
                                        @if($asr->estado == 'Realizada')
                                            <span style="background: #e6f4ea; color: #137333; padding: 3px 8px; border-radius: 4px; font-weight: bold;">Realizada</span>
                                        @elseif($asr->estado == 'Cancelada')
                                            <span style="background: #fce8e6; color: #c5221f; padding: 3px 8px; border-radius: 4px; font-weight: bold;">Cancelada</span>
                                        @else
                                            <span style="background: #fef3c7; color: #b45309; padding: 3px 8px; border-radius: 4px; font-weight: bold;">Pendiente</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($asr->estado == 'Pendiente')
                                            <form action="{{ route('instructor.actualizar_asesoria') }}" method="POST" id="form-{{ $asr->id_Asesoria }}">
                                                @csrf
                                                <input type="hidden" name="id_asesoria" value="{{ $asr->id_Asesoria }}">
                                                <input type="hidden" name="tab_activa" value="asesorias">
                                                <input type="hidden" name="bandeja_asesoria" value="{{ $bandejaAsesoria }}">
                                                <input type="text" name="observaciones" value="{{ $asr->observaciones }}" class="form-control" placeholder="Escribe observaciones..." required>
                                        @else
                                            <span style="color: #4a5568; font-style: italic;">{{ $asr->observaciones }}</span>
                                        @endif
                                    </td>
                                    <td style="text-align: center;">
                                        @if($asr->estado == 'Pendiente')
                                                <div style="display: flex; gap: 5px; justify-content: center;">
                                                    <button type="submit" name="estado" value="Realizada" style="background: #28a745; color: white; border: none; padding: 6px 10px; border-radius: 4px; font-weight: bold; cursor: pointer; font-size: 11px;">Completar</button>
                                                    <button type="submit" name="estado" value="Cancelada" style="background: #dc3545; color: white; border: none; padding: 6px 10px; border-radius: 4px; font-weight: bold; cursor: pointer; font-size: 11px;">Cancelar</button>
                                                </div>
                                            </form>
                                        @else
                                            <span style="color: #a0aec0; font-size: 11px; font-style: italic;">🔒 Bloqueado</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" style="padding: 30px; text-align: center; color: #718096; font-weight: bold; font-size: 14px;">
                                        📋 No hay asesorías en esta bandeja actualmente.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Acordeón en Celular -->
                <div class="mobile-only-list">
                    @forelse($asesorias as $asr)
                        @php
                            $dotAsr = 'dot-amarillo';
                            $badgeAsr = 'badge-pendiente';
                            if ($asr->estado === 'Realizada') {
                                $dotAsr = 'dot-verde';
                                $badgeAsr = 'badge-vigente';
                            } elseif ($asr->estado === 'Cancelada') {
                                $dotAsr = 'dot-rojo';
                                $badgeAsr = 'badge-vencido';
                            }
                        @endphp
                        <div class="acordeon-item" id="mov-asr-ins-{{ $loop->index }}">
                            <div class="acordeon-resumen">
                                <div class="acordeon-principal">
                                    <div class="acordeon-fila-superior">
                                        <span class="acordeon-id">ID: {{ $asr->id_Asesoria }}</span>
                                        <span class="badge-estado {{ $badgeAsr }}">{{ $asr->estado }}</span>
                                    </div>
                                    <h3 class="acordeon-titulo">
                                        <span class="sem-dot {{ $dotAsr }}"></span>
                                        <span>{{ $asr->nombre_cliente }}</span>
                                    </h3>
                                    <p class="acordeon-sub">🕒 {{ $asr->fecha_hora }}</p>
                                </div>
                                <button type="button" class="btn-expandir" onclick="alternarAcordeon('mov-asr-ins-{{ $loop->index }}', this)">
                                    Expandir ▼
                                </button>
                            </div>
                            <div class="acordeon-detalle">
                                @if($asr->estado == 'Pendiente')
                                    <form action="{{ route('instructor.actualizar_asesoria') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="id_asesoria" value="{{ $asr->id_Asesoria }}">
                                        <input type="hidden" name="tab_activa" value="asesorias">
                                        <input type="hidden" name="bandeja_asesoria" value="{{ $bandejaAsesoria }}">
                                        <label style="font-size: 11px; font-weight: bold; color: #4a5568; display: block; margin-bottom: 4px;">OBSERVACIONES:</label>
                                        <input type="text" name="observaciones" value="{{ $asr->observaciones }}" class="form-control" placeholder="Escribe observaciones..." required style="background: white;">
                                        <div class="detalle-acciones">
                                            <button type="submit" name="estado" value="Realizada" style="flex: 1; background: #28a745; color: white; border: none; padding: 8px 10px; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 12px;">Completar</button>
                                            <button type="submit" name="estado" value="Cancelada" style="flex: 1; background: #dc3545; color: white; border: none; padding: 8px 10px; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 12px;">Cancelar</button>
                                        </div>
                                    </form>
                                @else
                                    <p class="detalle-linea">📝 Observaciones: <em>{{ $asr->observaciones ?: 'Sin observaciones.' }}</em></p>
                                    <p class="detalle-linea" style="color: #94a3b8; font-size: 12px;">🔒 Registro bloqueado</p>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p style="padding: 16px; text-align: center; color: #718096; font-weight: bold; font-size: 13px;">
                            📋 No hay asesorías en esta bandeja actualmente.
                        </p>
                    @endforelse
                </div>
            </div>
        </div>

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
                btn.classList.remove('active');
                if (btn.dataset.tab === seccionId) {
                    btn.classList.add('active');
                }
            });
            if (boton) {
                boton.classList.add('active');
            }
        }

        function seleccionarModuloMovil(seccionId) {
            cambiarPestana(seccionId);
            cerrarMenuLateral();
        }

        document.addEventListener('DOMContentLoaded', function() {
            var tabActiva = "{{ $tabActiva ?? 'mis-clases' }}";
            var btnTarget = document.querySelector(".tab-btn[data-tab='" + tabActiva + "']");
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