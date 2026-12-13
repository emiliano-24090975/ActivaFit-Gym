@php date_default_timezone_set('America/Mexico_City'); @endphp

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ActivaFit - Módulo de Recepción</title>
    <link rel="stylesheet" href="{{ asset('css/estilos1.css') }}">
    <style>
        html, body {
            zoom: 1;
            transform: none;
        }
        body { 
            background-image: url("{{ asset('img/inicio1.svg') }}");
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
            background-attachment: fixed;
            background-color: #1a1a1a; 
            display: block;
            min-height: 100vh;
            height: auto;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            margin: 0; 
            padding: 24px 16px; 
        }
        .main-container { max-width: 1060px; margin: 0 auto; background: rgba(244, 246, 249, 0.98); padding: 25px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); }
        .tab-btn { background: #e2e8f0; border: none; padding: 9px 16px; font-weight: bold; border-radius: 6px; cursor: pointer; font-size: 13px; }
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
            min-width: 300px;
            max-width: 300px;
            flex: 0 0 auto;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 3px 8px rgba(0,0,0,0.06);
            border: 1px solid #e2e8f0;
        }
        .form-control {
            width: 100%; padding: 9px; border: 1px solid #cbd5e0; border-radius: 6px; box-sizing: border-box; font-size: 13px;
        }
        .table-scroll-container {
            max-height: 360px;
            overflow-y: auto;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            margin-top: 15px;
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
            z-index: 5;
        }
        .table-scroll-container th, .table-scroll-container td {
            padding: 10px 12px;
            border-bottom: 1px solid #e2e8f0;
        }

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
        <span style="background: #ff7f00; color: white; padding: 6px 10px; border-radius: 6px; font-weight: bold; font-size: 11px;">RECEPCIÓN</span>
    </header>

    <!-- Cajón Lateral Izquierdo Móvil -->
    <div id="drawerBackdrop" class="drawer-backdrop" onclick="cerrarMenuLateral()"></div>
    <aside id="sideDrawer" class="side-drawer" aria-label="Menú del módulo de recepción">
        <div class="drawer-header">
            <strong style="letter-spacing: 1px; font-size: 14px;">MÓDULO RECEPCIÓN</strong>
            <button type="button" class="drawer-close" onclick="cerrarMenuLateral()" aria-label="Cerrar menú">×</button>
        </div>
        <nav class="drawer-nav">
            <button type="button" class="drawer-item-btn active" data-tab="nuevo-cliente" onclick="seleccionarModuloMovil('nuevo-cliente')">
                👤 Registrar
            </button>
            <button type="button" class="drawer-item-btn" data-tab="gestion-clientes" onclick="seleccionarModuloMovil('gestion-clientes')">
                👥 Gestión
            </button>
            <button type="button" class="drawer-item-btn" data-tab="pagos" onclick="seleccionarModuloMovil('pagos')">
                💰 Pagos
            </button>
            <button type="button" class="drawer-item-btn" data-tab="asistencias" onclick="seleccionarModuloMovil('asistencias')">
                📋 Asistencias
            </button>
            <button type="button" class="drawer-item-btn" data-tab="consulta-clases" onclick="seleccionarModuloMovil('consulta-clases')">
                📅 Clases
            </button>
            <a href="{{ route('logout') }}" class="drawer-logout-btn">Salir</a>
        </nav>
    </aside>

    <div class="main-container">
        @if(session('success'))
            <div style="background: #e6f4ea; color: #137333; padding: 12px; border-radius: 6px; margin-bottom: 16px; font-weight: bold; font-size: 13px;">
                ✅ {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div style="background: #fce8e6; color: #c5221f; padding: 12px; border-radius: 6px; margin-bottom: 16px; font-weight: bold; font-size: 13px;">
                ⚠️ {{ $errors->first() }}
            </div>
        @endif

        <!-- Barra Superior Original (PC) -->
        <div class="desktop-topbar" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px;">
            <a href="{{ route('logout') }}" style="background: white; border: 1px solid #cbd5e0; padding: 8px 16px; text-decoration: none; border-radius: 6px; color: #2d3748; font-weight: bold; font-size: 13px;">← Cerrar Sesión</a>
            <span style="background: #ff7f00; color: white; padding: 8px 16px; border-radius: 6px; font-weight: bold; font-size: 13px;">⚡ MÓDULO DE RECEPCIÓN</span>
        </div>

        <!-- Cabecera Azul Institucional -->
        <div style="background: #1a2b4c; color: white; padding: 22px 26px; border-radius: 10px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
            <div>
                <p style="margin: 0; font-size: 11px; letter-spacing: 1.5px; color: #a0aec0; font-weight: bold;">GIMNASIO ACTIVAFIT • RECEPCIÓN</p>
                <h1 style="margin: 4px 0 0 0; font-size: 25px;">Control Operativo</h1>
            </div>
            
            <div style="background: rgba(255, 255, 255, 0.1); padding: 12px 18px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.2); display: flex; align-items: center; gap: 12px;">
                <div style="font-size: 24px;">📋</div>
                <div>
                    <span style="font-size: 11px; color: #cbd5e0; display: block;">RECEPCIONISTA: <strong style="color: white;">ID: {{ $recepcionista->id_Recepcionista ?? 'REP-01' }}</strong></span>
                    <h3 style="margin: 2px 0; font-size: 15px; color: #ffffff;">{{ $recepcionista->nombre ?? 'Usuario Recepción' }}</h3>
                    <span style="background: #ff7f00; color: white; font-size: 10px; padding: 2px 8px; border-radius: 10px; font-weight: bold;">TURNO: {{ strtoupper($recepcionista->turno ?? 'MATUTINO') }}</span>
                </div>
            </div>
        </div>

        <!-- Pestañas de Navegación (PC) -->
        <div class="desktop-tabs" style="margin-top: 20px; display: flex; gap: 8px; flex-wrap: wrap;">
            <button type="button" class="tab-btn active" data-tab="nuevo-cliente" onclick="cambiarPestana('nuevo-cliente', this)">👤 Registrar Cliente</button>
            <button type="button" class="tab-btn" data-tab="gestion-clientes" onclick="cambiarPestana('gestion-clientes', this)">👥 Gestión de Clientes</button>
            <button type="button" class="tab-btn" data-tab="pagos" onclick="cambiarPestana('pagos', this)">💰 Control de Pagos</button>
            <button type="button" class="tab-btn" data-tab="asistencias" onclick="cambiarPestana('asistencias', this)">📋 Control de Asistencias</button>
            <button type="button" class="tab-btn" data-tab="consulta-clases" onclick="cambiarPestana('consulta-clases', this)">📅 Consulta de Clases</button>
        </div>

        <!-- SECCIÓN 1: FORMULARIO REGISTRO CLIENTE (RF-01) -->
        <div id="seccion-nuevo-cliente" class="seccion-panel" style="margin-top: 18px;">
            <div style="background: white; padding: 22px; border-radius: 8px; border: 1px solid #e2e8f0; box-shadow: 0 3px 8px rgba(0,0,0,0.04);">
                <h3 style="margin-top: 0; color: #1a2b4c; border-bottom: 2px solid #ff7f00; padding-bottom: 8px;">Alta de Nuevo Cliente</h3>
                
                <form action="{{ route('recepcionista.registrar_cliente') }}" method="POST">
                    @csrf
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 16px; margin-top: 16px;">
                        <div>
                            <label style="font-size: 12px; font-weight: bold; color: #4a5568;">Nombre Completo</label>
                            <input type="text" name="nombre" required placeholder="Ej. Juan Pérez" class="form-control" style="margin-top: 5px;">
                        </div>
                        <div>
                            <label style="font-size: 12px; font-weight: bold; color: #4a5568;">Edad</label>
                            <input type="number" name="edad" min="15" required placeholder="Ej. 24" class="form-control" style="margin-top: 5px;">
                        </div>
                        <div>
                            <label style="font-size: 12px; font-weight: bold; color: #4a5568;">Teléfono de Contacto</label>
                            <input type="text" name="numero" required placeholder="555-0000" class="form-control" style="margin-top: 5px;">
                        </div>
                        <div>
                            <label style="font-size: 12px; font-weight: bold; color: #4a5568;">Plan de Membresía</label>
                            <select name="id_Membresia" id="select_membresia" onchange="actualizarDetallesMembresia()" required class="form-control" style="margin-top: 5px; background: white;">
                                <option value="" disabled selected>Seleccione una membresía...</option>
                                @foreach($membresias as $m)
                                    <option value="{{ $m->id_Membresia }}" data-costo="{{ $m->costo }}" data-dias="{{ $m->duracion_dias }}">
                                        {{ $m->nombre_plan }} (${{ number_format($m->costo, 2) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label style="font-size: 12px; font-weight: bold; color: #4a5568;">CONTRASEÑA (SOLO NÚMEROS, MÍN. 10)</label>
                            <input
                                type="password"
                                name="password"
                                required
                                pattern="[0-9]{10,}"
                                inputmode="numeric"
                                placeholder="Ej. 1000000099"
                                class="form-control"
                                style="margin-top: 4px; background: white;"
                            >
                        </div>
                    </div>

                    <div style="background: #f8fafc; border: 1px solid #cbd5e0; padding: 14px; border-radius: 6px; margin-top: 16px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
                        <div>
                            <span style="font-size: 11px; color: #718096; font-weight: bold;">COSTO A COBRAR:</span>
                            <h2 style="margin: 0; color: #ff7f00; font-size: 22px;" id="lbl_costo">$0.00 MXN</h2>
                        </div>
                        <div>
                            <span style="font-size: 11px; color: #718096; font-weight: bold;">FECHA DE REGISTRO:</span>
                            <p style="margin: 0; font-weight: bold; color: #2d3748; font-size: 13px;">{{ date('d/m/Y') }} (Hoy)</p>
                        </div>
                        <div>
                            <span style="font-size: 11px; color: #718096; font-weight: bold;">VENCIMIENTO ESTIMADO:</span>
                            <p style="margin: 0; font-weight: bold; color: #28a745; font-size: 13px;" id="lbl_vencimiento">Seleccione un plan</p>
                        </div>
                    </div>

                    <div style="margin-top: 20px; text-align: right;">
                        <button type="submit" style="background: #ff7f00; color: white; border: none; padding: 11px 26px; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 14px;">
                            + REGISTRAR E INSCRIBIR CLIENTE
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- SECCIÓN 2: GESTIÓN DE CLIENTES (RF-02, RF-03) -->
        <div id="seccion-gestion-clientes" class="seccion-panel" style="margin-top: 18px; display: none;">
            <h3 style="color: #1a2b4c; font-size: 17px; margin-bottom: 12px;">👥 Listado de Clientes Inscritos</h3>
            
            <!-- Slider en PC -->
            <div class="desktop-only-block slider-horizontal">
                @forelse($clientes as $cli)
                    @php
                        $estaVencido = $cli->fecha_vencimiento && \Carbon\Carbon::parse($cli->fecha_vencimiento)->endOfDay()->isPast();
                    @endphp
                    <div class="card-item">
                        <div style="background: #1a2b4c; color: white; padding: 12px 15px; display: flex; justify-content: space-between; align-items: center;">
                            <h3 style="margin: 0; font-size: 15px;">{{ $cli->id_Cliente }}</h3>
                            @if($estaVencido)
                                <span style="font-size: 10px; background: #dc2626; padding: 2px 7px; border-radius: 4px; font-weight: bold;">VENCIDO</span>
                            @else
                                <span style="font-size: 10px; background: #16a34a; padding: 2px 7px; border-radius: 4px; font-weight: bold;">VIGENTE</span>
                            @endif
                        </div>
                        <div style="padding: 15px;">
                            <form action="{{ route('recepcionista.actualizar_cliente') }}" method="POST">
                                @csrf
                                <input type="hidden" name="id_Cliente" value="{{ $cli->id_Cliente }}">
                                
                                <label style="font-size: 11px; font-weight: bold; color: #718096;">NOMBRE:</label>
                                <input type="text" name="nombre" value="{{ $cli->nombre }}" required class="form-control" style="padding: 6px; font-size: 13px; margin-bottom: 8px;">

                                <div style="display: flex; gap: 10px; margin-bottom: 8px;">
                                    <div style="flex: 1;">
                                        <label style="font-size: 11px; font-weight: bold; color: #718096;">EDAD:</label>
                                        <input type="number" name="edad" value="{{ $cli->edad }}" required class="form-control" style="padding: 6px; font-size: 13px;">
                                    </div>
                                    <div style="flex: 1;">
                                        <label style="font-size: 11px; font-weight: bold; color: #718096;">TELÉFONO:</label>
                                        <input type="text" name="numero" value="{{ $cli->numero }}" required class="form-control" style="padding: 6px; font-size: 13px;">
                                    </div>
                                </div>

                                <label style="font-size: 11px; font-weight: bold; color: #718096;">MEMBRESÍA:</label>
                                <select name="id_Membresia" class="form-control" style="padding: 6px; font-size: 13px; margin-bottom: 8px; background: white;">
                                    @foreach($membresias as $m)
                                        <option value="{{ $m->id_Membresia }}" {{ $cli->id_Membresia == $m->id_Membresia ? 'selected' : '' }}>
                                            {{ $m->nombre_plan }}
                                        </option>
                                    @endforeach
                                </select>

                                <div>
                                    <label style="font-size: 11px; font-weight: bold; color: #4a5568;">NUEVA CONTRASEÑA (OPCIONAL, 10+ NÚMEROS)</label>
                                    <input
                                        type="password"
                                        name="password"
                                        pattern="[0-9]{10,}"
                                        inputmode="numeric"
                                        placeholder="Dejar vacío para mantener actual"
                                        class="form-control"
                                        style="padding: 6px; background: white;"
                                    >
                                </div>

                                <p style="margin: 5px 0 12px 0; font-size: 12px; color: {{ $estaVencido ? '#dc2626' : '#28a745' }};">
                                    📅 Vence: <strong>{{ $cli->fecha_vencimiento }}</strong>
                                </p>

                                <div style="display: flex; gap: 8px;">
                                    <button type="submit" style="flex: 1; background: #1a2b4c; color: white; border: none; padding: 7px; border-radius: 4px; font-weight: bold; cursor: pointer; font-size: 12px;">ACTUALIZAR</button>
                            </form>
                                    
                                    <form action="{{ route('recepcionista.eliminar_cliente') }}" method="POST" style="flex: 1;">
                                        @csrf
                                        <input type="hidden" name="id_cliente" value="{{ $cli->id_Cliente }}">
                                        <button type="submit" onclick="return confirm('¿Estás seguro de eliminar al cliente {{ $cli->nombre }}?')" style="width: 100%; background: #dc3545; color: white; border: none; padding: 7px; border-radius: 4px; font-weight: bold; cursor: pointer; font-size: 12px;">ELIMINAR</button>
                                    </form>
                                </div>
                        </div>
                    </div>
                @empty
                    <p style="color: #666; padding: 20px;">No hay clientes registrados en la base de datos.</p>
                @endforelse
            </div>

            <!-- Acordeón resumido en Celular (ID, Estado, Plan/Clase, Fecha de vencimiento + Expandir) -->
            <div class="mobile-only-list">
                @forelse($clientes as $cli)
                    @php
                        $estaVencido = $cli->fecha_vencimiento && \Carbon\Carbon::parse($cli->fecha_vencimiento)->endOfDay()->isPast();
                        $planCliente = $cli->nombre_plan ?? ($cli->nombre_clase ?? 'Plan asignado');
                    @endphp
                    <div class="acordeon-item" id="mov-cli-{{ $loop->index }}">
                        <div class="acordeon-resumen">
                            <div class="acordeon-principal">
                                <div class="acordeon-fila-superior">
                                    <span class="acordeon-id">ID: {{ $cli->id_Cliente }}</span>
                                    <span class="badge-estado {{ $estaVencido ? 'badge-vencido' : 'badge-vigente' }}">
                                        {{ $estaVencido ? 'Vencido' : 'Vigente' }}
                                    </span>
                                </div>
                                <h3 class="acordeon-titulo">
                                    <span class="sem-dot {{ $estaVencido ? 'dot-rojo' : 'dot-verde' }}"></span>
                                    <span>{{ $planCliente }}</span>
                                </h3>
                                <p class="acordeon-sub">📅 Vence: <strong>{{ $cli->fecha_vencimiento ?? 'Sin fecha' }}</strong></p>
                            </div>
                            <button type="button" class="btn-expandir" onclick="alternarAcordeon('mov-cli-{{ $loop->index }}', this)">
                                Expandir ▼
                            </button>
                        </div>
                        <div class="acordeon-detalle">
                            <form action="{{ route('recepcionista.actualizar_cliente') }}" method="POST">
                                @csrf
                                <input type="hidden" name="id_Cliente" value="{{ $cli->id_Cliente }}">

                                <label style="font-size: 11px; font-weight: bold; color: #718096;">NOMBRE:</label>
                                <input type="text" name="nombre" value="{{ $cli->nombre }}" required class="form-control" style="padding: 6px; font-size: 13px; margin-bottom: 8px; background: white;">

                                <div style="display: flex; gap: 8px; margin-bottom: 8px;">
                                    <div style="flex: 1;">
                                        <label style="font-size: 11px; font-weight: bold; color: #718096;">EDAD:</label>
                                        <input type="number" name="edad" value="{{ $cli->edad }}" required class="form-control" style="padding: 6px; font-size: 13px; background: white;">
                                    </div>
                                    <div style="flex: 1;">
                                        <label style="font-size: 11px; font-weight: bold; color: #718096;">TELÉFONO:</label>
                                        <input type="text" name="numero" value="{{ $cli->numero }}" required class="form-control" style="padding: 6px; font-size: 13px; background: white;">
                                    </div>
                                </div>

                                <label style="font-size: 11px; font-weight: bold; color: #718096;">MEMBRESÍA:</label>
                                <select name="id_Membresia" class="form-control" style="padding: 6px; font-size: 13px; margin-bottom: 8px; background: white;">
                                    @foreach($membresias as $m)
                                        <option value="{{ $m->id_Membresia }}" {{ $cli->id_Membresia == $m->id_Membresia ? 'selected' : '' }}>
                                            {{ $m->nombre_plan }}
                                        </option>
                                    @endforeach
                                </select>

                                <div style="margin-bottom: 10px;">
                                    <label style="font-size: 11px; font-weight: bold; color: #4a5568;">NUEVA CONTRASEÑA (OPCIONAL, 10+ NÚMEROS)</label>
                                    <input
                                        type="password"
                                        name="password"
                                        pattern="[0-9]{10,}"
                                        inputmode="numeric"
                                        placeholder="Dejar vacío para mantener actual"
                                        class="form-control"
                                        style="padding: 6px; background: white;"
                                    >
                                </div>

                                <div class="detalle-acciones">
                                    <button type="submit" style="flex: 1; background: #1a2b4c; color: white; border: none; padding: 8px; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 12px;">ACTUALIZAR</button>
                            </form>
                                    <form action="{{ route('recepcionista.eliminar_cliente') }}" method="POST" style="flex: 1;">
                                        @csrf
                                        <input type="hidden" name="id_cliente" value="{{ $cli->id_Cliente }}">
                                        <button type="submit" onclick="return confirm('¿Estás seguro de eliminar al cliente {{ $cli->nombre }}?')" style="width: 100%; background: #dc3545; color: white; border: none; padding: 8px; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 12px;">ELIMINAR</button>
                                    </form>
                                </div>
                        </div>
                    </div>
                @empty
                    <p style="color: #666; padding: 12px; background: white; border-radius: 8px;">No hay clientes registrados en la base de datos.</p>
                @endforelse
            </div>
        </div>

        <!-- SECCIÓN 3: CONTROL DE PAGOS (RF-05, RF-06, RF-07, RF-08) -->
        <div id="seccion-pagos" class="seccion-panel" style="margin-top: 18px; display: none;">
            <!-- RF-05: Registrar Pago -->
            <div style="background: white; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0; box-shadow: 0 3px 8px rgba(0,0,0,0.04);">
                <h3 style="margin-top: 0; color: #1a2b4c; border-bottom: 2px solid #ff7f00; padding-bottom: 8px;">Registrar Pago de Cliente (Cuenta Bloqueada / Pago Atrasado)</h3>
                <form action="{{ route('recepcionista.registrar_pago') }}" method="POST" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 14px; margin-top: 14px; align-items: end;">
                    @csrf
                    <div>
                        <label style="font-size: 12px; font-weight: bold; color: #4a5568;">CLIENTE ATRASADO / BLOQUEADO</label>
                        <select name="id_Cliente" id="select_cliente_pago" onchange="actualizarPagoPorOperacion()" required class="form-control" style="margin-top: 4px; background: white;">
                            <option value="" disabled selected>Selecciona cliente atrasado...</option>
                            @foreach($clientesAtrasados as $cli)
                                <option value="{{ $cli->id_Cliente }}"
                                    data-costo="{{ $cli->costo }}"
                                    data-plan="{{ $cli->nombre_plan }}"
                                    data-cambio="{{ $cli->es_cambio_membresia ? '1' : '0' }}">
                                    {{ $cli->id_Cliente }} - {{ $cli->nombre }} ({{ $cli->nombre_plan }}: ${{ number_format($cli->costo, 2) }}{{ $cli->es_cambio_membresia ? ' • Cambio de membresía' : '' }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label style="font-size: 12px; font-weight: bold; color: #4a5568;">TIPO DE PAGO / MEMBRESÍA</label>
                        <select name="tipo_operacion" id="select_tipo_pago" onchange="actualizarPagoPorOperacion()" required class="form-control" style="margin-top: 4px; background: white;">
                            <option value="REACTIVAR" selected>Reactivación de membresía (plan actual)</option>
                            @foreach($membresias as $m)
                                <option value="{{ $m->id_Membresia }}" data-nombre="{{ $m->nombre_plan }}" data-costo="{{ $m->costo }}">
                                    Cambiar a: {{ $m->nombre_plan }} (${{ number_format($m->costo, 2) }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label style="font-size: 12px; font-weight: bold; color: #4a5568;">CONCEPTO</label>
                        <input type="text" name="concepto" id="input_concepto_pago" required placeholder="Ej. Reactivación Plan Mensual" class="form-control" style="margin-top: 4px;">
                    </div>
                    <div>
                        <label style="font-size: 12px; font-weight: bold; color: #4a5568;">MONTO ($ MXN) <small id="lbl_minimo_pago" style="color: #c5221f;"></small></label>
                        <input type="number" step="0.01" min="0.01" name="monto" id="input_monto_pago" required placeholder="0.00" class="form-control" style="margin-top: 4px;">
                    </div>
                    <div>
                        <button type="submit" style="width: 100%; background: #ff7f00; color: white; border: none; padding: 10px 16px; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 13px;">
                            💵 Registrar Pago
                        </button>
                    </div>
                </form>
            </div>

            <!-- RF-06, RF-07, RF-08: Consultar, Corregir y Anular Pagos -->
            <div style="background: white; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0; box-shadow: 0 3px 8px rgba(0,0,0,0.04); margin-top: 18px;">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; border-bottom: 2px solid #ff7f00; padding-bottom: 8px;">
                    <h3 style="margin: 0; color: #1a2b4c;">Historial de Pagos</h3>
                    <form method="GET" action="{{ route('recepcionista.dashboard') }}" style="display: flex; gap: 8px; align-items: center;">
                        <input type="hidden" name="tab_activa" value="pagos">
                        <select name="cliente_pago" onchange="this.form.submit()" class="form-control" style="padding: 6px 10px; background: white;">
                            <option value="">Todos los clientes</option>
                            @foreach($clientes as $cli)
                                <option value="{{ $cli->id_Cliente }}" {{ ($clientePagoFiltro ?? '') == $cli->id_Cliente ? 'selected' : '' }}>
                                    {{ $cli->id_Cliente }} - {{ $cli->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>

                <!-- Tabla en PC -->
                <div class="desktop-only-block table-scroll-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID Pago</th>
                                <th>Cliente</th>
                                <th>Concepto</th>
                                <th>Monto</th>
                                <th>Fecha</th>
                                <th>Recepcionista</th>
                                <th style="text-align: center;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pagos as $p)
                                @php
                                    $estaAnulado = \Illuminate\Support\Str::startsWith((string) $p->concepto, '[ANULADO]');
                                    $estaCorregido = \Illuminate\Support\Str::startsWith((string) $p->concepto, '[CORREGIDO]');
                                    $puedeEditar = (bool) ($p->puede_modificar_3dias ?? false);
                                @endphp
                                <tr>
                                    <td style="font-weight: bold;">{{ $p->id_Pago }}</td>
                                    <td>{{ $p->nombre_cliente }} <br><small style="color: #718096;">{{ $p->id_Cliente }}</small></td>
                                    <td>
                                        @if($estaAnulado)
                                            <span style="background: #fce8e6; color: #c5221f; padding: 2px 6px; border-radius: 4px; font-weight: bold; font-size: 11px;">ANULADO</span>
                                        @elseif($estaCorregido)
                                            <span style="background: #fef3c7; color: #b45309; padding: 2px 6px; border-radius: 4px; font-weight: bold; font-size: 11px;">CORREGIDO</span>
                                        @endif
                                        {{ $p->concepto }}
                                    </td>
                                    <td style="font-weight: bold;">${{ number_format($p->monto, 2) }}</td>
                                    <td>{{ $p->fecha_Pago }}</td>
                                    <td>{{ $p->id_Recepcionista }}</td>
                                    <td style="text-align: center;">
                                        @if($puedeEditar)
                                            <div style="display: flex; gap: 6px; justify-content: center; flex-wrap: wrap;">
                                                <button type="button" onclick="abrirModalCorregirPago('{{ $p->id_Pago }}', '{{ addslashes($p->concepto) }}', '{{ $p->monto }}')" style="background: #1a2b4c; color: white; border: none; padding: 5px 9px; border-radius: 4px; font-size: 11px; font-weight: bold; cursor: pointer;">
                                                    Corregir
                                                </button>
                                                <form action="{{ route('recepcionista.anular_pago') }}" method="POST" onsubmit="return confirm('¿Deseas anular el pago {{ $p->id_Pago }}? La cuenta del cliente quedará bloqueada.')">
                                                    @csrf
                                                    <input type="hidden" name="id_Pago" value="{{ $p->id_Pago }}">
                                                    <button type="submit" style="background: #dc3545; color: white; border: none; padding: 5px 9px; border-radius: 4px; font-size: 11px; font-weight: bold; cursor: pointer;">
                                                        Anular
                                                    </button>
                                                </form>
                                            </div>
                                        @else
                                            <span style="color: #94a3b8; font-size: 11px;">No disponible (&gt;3 días o plan &le;3 días)</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" style="padding: 25px; text-align: center; color: #718096; font-weight: bold;">
                                        💳 No hay pagos registrados para mostrar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Acordeón en Celular -->
                <div class="mobile-only-list">
                    @forelse($pagos as $p)
                        @php
                            $estaAnulado = \Illuminate\Support\Str::startsWith((string) $p->concepto, '[ANULADO]');
                            $puedeEditar = (bool) ($p->puede_modificar_3dias ?? false);
                        @endphp
                        <div class="acordeon-item" id="mov-pag-{{ $loop->index }}">
                            <div class="acordeon-resumen">
                                <div class="acordeon-principal">
                                    <div class="acordeon-fila-superior">
                                        <span class="acordeon-id">ID: {{ $p->id_Pago }}</span>
                                        <span class="badge-estado {{ $estaAnulado ? 'badge-vencido' : 'badge-vigente' }}">
                                            ${{ number_format($p->monto, 2) }}
                                        </span>
                                    </div>
                                    <h3 class="acordeon-titulo">
                                        <span class="sem-dot {{ $estaAnulado ? 'dot-rojo' : 'dot-verde' }}"></span>
                                        <span>{{ $p->concepto }}</span>
                                    </h3>
                                    <p class="acordeon-sub">📅 {{ $p->fecha_Pago }}</p>
                                </div>
                                <button type="button" class="btn-expandir" onclick="alternarAcordeon('mov-pag-{{ $loop->index }}', this)">
                                    Expandir ▼
                                </button>
                            </div>
                            <div class="acordeon-detalle">
                                <p class="detalle-linea">👤 Cliente: <strong>{{ $p->nombre_cliente }}</strong> ({{ $p->id_Cliente }})</p>
                                <p class="detalle-linea">📋 Recepcionista: <strong>{{ $p->id_Recepcionista }}</strong></p>
                                @if($puedeEditar)
                                    <div class="detalle-acciones">
                                        <button type="button" onclick="abrirModalCorregirPago('{{ $p->id_Pago }}', '{{ addslashes($p->concepto) }}', '{{ $p->monto }}')" style="background: #1a2b4c; color: white; border: none; padding: 7px 12px; border-radius: 6px; font-size: 12px; font-weight: bold; cursor: pointer;">
                                            Corregir
                                        </button>
                                        <form action="{{ route('recepcionista.anular_pago') }}" method="POST" onsubmit="return confirm('¿Deseas anular el pago {{ $p->id_Pago }}? La cuenta del cliente quedará bloqueada.')">
                                            @csrf
                                            <input type="hidden" name="id_Pago" value="{{ $p->id_Pago }}">
                                            <button type="submit" style="background: #dc3545; color: white; border: none; padding: 7px 12px; border-radius: 6px; font-size: 12px; font-weight: bold; cursor: pointer;">
                                                Anular
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p style="padding: 16px; text-align: center; color: #718096; font-weight: bold; font-size: 13px;">
                            💳 No hay pagos registrados para mostrar.
                        </p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- SECCIÓN 4: CONTROL DE ASISTENCIAS (RF-09, RF-10) -->
        <div id="seccion-asistencias" class="seccion-panel" style="margin-top: 18px; display: none;">
            <!-- RF-09: Registrar Asistencia -->
            <div style="background: white; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0; box-shadow: 0 3px 8px rgba(0,0,0,0.04);">
                <h3 style="margin-top: 0; color: #1a2b4c; border-bottom: 2px solid #ff7f00; padding-bottom: 8px;">Registrar Asistencia a Clase (Hora y Fecha Automáticas)</h3>
                <form action="{{ route('recepcionista.registrar_asistencia') }}" method="POST" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 14px; margin-top: 14px; align-items: end;">
                    @csrf
                    <div>
                        <label style="font-size: 12px; font-weight: bold; color: #4a5568;">CLIENTE CON CLASE ACTIVA AHORA</label>
                        <select name="id_Cliente" id="select_cliente_asistencia" onchange="cargarClasesClienteAsistencia()" required class="form-control" style="margin-top: 4px; background: white;">
                            <option value="" disabled selected>Selecciona cliente...</option>
                            @foreach($clientesAsistenciaElegibles as $cli)
                                <option value="{{ $cli->id_Cliente }}">{{ $cli->id_Cliente }} - {{ $cli->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label style="font-size: 12px; font-weight: bold; color: #4a5568;">CLASE ASIGNADA DEL CLIENTE</label>
                        <select name="id_Clase" id="select_clase_asistencia" required class="form-control" style="margin-top: 4px; background: white;">
                            <option value="" disabled selected>Primero elige un cliente...</option>
                        </select>
                    </div>
                    <div>
                        <label style="font-size: 12px; font-weight: bold; color: #4a5568;">FECHA Y HORA ACTUAL</label>
                        <input type="text" value="{{ date('d/m/Y H:i:s') }}" readonly class="form-control" style="margin-top: 4px; background: #f1f5f9; color: #334155;">
                    </div>
                    <div>
                        <button type="submit" style="width: 100%; background: #ff7f00; color: white; border: none; padding: 10px 16px; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 13px;">
                            ✔️ Registrar Asistencia
                        </button>
                    </div>
                </form>
            </div>

            <!-- RF-10: Consultar Asistencia -->
            <div style="background: white; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0; box-shadow: 0 3px 8px rgba(0,0,0,0.04); margin-top: 18px;">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; border-bottom: 2px solid #ff7f00; padding-bottom: 8px;">
                    <h3 style="margin: 0; color: #1a2b4c;">Historial de Asistencias</h3>
                    <form method="GET" action="{{ route('recepcionista.dashboard') }}" style="display: flex; gap: 8px; align-items: center;">
                        <input type="hidden" name="tab_activa" value="asistencias">
                        <select name="cliente_asistencia" onchange="this.form.submit()" class="form-control" style="padding: 6px 10px; background: white;">
                            <option value="">Todos los clientes</option>
                            @foreach($clientes as $cli)
                                <option value="{{ $cli->id_Cliente }}" {{ ($clienteAsistenciaFiltro ?? '') == $cli->id_Cliente ? 'selected' : '' }}>
                                    {{ $cli->id_Cliente }} - {{ $cli->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>

                <!-- Tabla en PC -->
                <div class="desktop-only-block table-scroll-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID Asistencia</th>
                                <th>Cliente</th>
                                <th>Clase</th>
                                <th>Fecha</th>
                                <th>Hora Registro</th>
                                <th>Membresía al Ingresar</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($asistencias as $ast)
                                <tr>
                                    <td style="font-weight: bold;">{{ $ast->id_Asistencia }}</td>
                                    <td>{{ $ast->nombre_cliente }} <small style="color: #718096;">({{ $ast->id_Cliente }})</small></td>
                                    <td>{{ $ast->nombre_clase }} <small style="color: #718096;">({{ $ast->horario }})</small></td>
                                    <td>{{ $ast->fecha_asistencia }}</td>
                                    <td>{{ $ast->hora_registro }}</td>
                                    <td>
                                        @if($ast->estado_membresia === 'Vigente')
                                            <span style="background: #e6f4ea; color: #137333; padding: 3px 8px; border-radius: 4px; font-weight: bold;">Vigente</span>
                                        @else
                                            <span style="background: #fce8e6; color: #c5221f; padding: 3px 8px; border-radius: 4px; font-weight: bold;">Vencida</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" style="padding: 25px; text-align: center; color: #718096; font-weight: bold;">
                                        📋 No hay asistencias registradas para mostrar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Acordeón en Celular -->
                <div class="mobile-only-list">
                    @forelse($asistencias as $ast)
                        @php $vig = $ast->estado_membresia === 'Vigente'; @endphp
                        <div class="acordeon-item" id="mov-ast-{{ $loop->index }}">
                            <div class="acordeon-resumen">
                                <div class="acordeon-principal">
                                    <div class="acordeon-fila-superior">
                                        <span class="acordeon-id">ID: {{ $ast->id_Asistencia }}</span>
                                        <span class="badge-estado {{ $vig ? 'badge-vigente' : 'badge-vencido' }}">
                                            {{ $ast->estado_membresia }}
                                        </span>
                                    </div>
                                    <h3 class="acordeon-titulo">
                                        <span class="sem-dot {{ $vig ? 'dot-verde' : 'dot-rojo' }}"></span>
                                        <span>{{ $ast->nombre_clase }}</span>
                                    </h3>
                                    <p class="acordeon-sub">🕒 {{ $ast->fecha_asistencia }} {{ $ast->hora_registro }}</p>
                                </div>
                                <button type="button" class="btn-expandir" onclick="alternarAcordeon('mov-ast-{{ $loop->index }}', this)">
                                    Expandir ▼
                                </button>
                            </div>
                            <div class="acordeon-detalle">
                                <p class="detalle-linea">👤 Cliente: <strong>{{ $ast->nombre_cliente }}</strong> ({{ $ast->id_Cliente }})</p>
                                <p class="detalle-linea">🕒 Horario de clase: <strong>{{ $ast->horario }}</strong></p>
                            </div>
                        </div>
                    @empty
                        <p style="padding: 16px; text-align: center; color: #718096; font-weight: bold; font-size: 13px;">
                            📋 No hay asistencias registradas para mostrar.
                        </p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- SECCIÓN 5: CONSULTA DE CLASES POR DISCIPLINA Y DÍAS (RF-12) -->
        <div id="seccion-consulta-clases" class="seccion-panel" style="margin-top: 18px; display: none;">
            <form method="GET" action="{{ route('recepcionista.dashboard') }}" style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.04); border: 1px solid #e2e8f0;">
                <input type="hidden" name="tab_activa" value="consulta-clases">
                <h4 style="margin-top: 0; color: #ff7f00; font-size: 14px;">▼ CONSULTA DE DISPONIBILIDAD</h4>
                <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                    <div style="flex: 1; min-width: 220px;">
                        <label style="font-size: 12px; color: #4a5568; font-weight: bold; display: block; margin-bottom: 5px;">ESPECIALIDAD / DISCIPLINA</label>
                        <select name="disciplina" onchange="this.form.submit()" class="form-control" style="background: #fff;">
                            <option value="Todas" {{ ($disciplinaFiltro == 'Todas') ? 'selected' : '' }}>Todas las Disciplinas</option>
                            <option value="Zumba" {{ ($disciplinaFiltro == 'Zumba') ? 'selected' : '' }}>Zumba</option>
                            <option value="Calistenia" {{ ($disciplinaFiltro == 'Calistenia') ? 'selected' : '' }}>Calistenia</option>
                            <option value="Crossfit" {{ ($disciplinaFiltro == 'Crossfit') ? 'selected' : '' }}>Crossfit</option>
                            <option value="Pilates" {{ ($disciplinaFiltro == 'Pilates') ? 'selected' : '' }}>Pilates</option>
                            <option value="Ciclismo indoor" {{ ($disciplinaFiltro == 'Ciclismo indoor') ? 'selected' : '' }}>Ciclismo indoor</option>
                            <option value="Yoga" {{ ($disciplinaFiltro == 'Yoga') ? 'selected' : '' }}>Yoga</option>
                            <option value="Boxeo" {{ ($disciplinaFiltro == 'Boxeo') ? 'selected' : '' }}>Boxeo</option>
                            <option value="Spinning" {{ ($disciplinaFiltro == 'Spinning') ? 'selected' : '' }}>Spinning</option>
                            <option value="TRX" {{ ($disciplinaFiltro == 'TRX') ? 'selected' : '' }}>TRX</option>
                            <option value="Entrenamiento Funcional" {{ ($disciplinaFiltro == 'Entrenamiento Funcional') ? 'selected' : '' }}>Entrenamiento Funcional</option>
                        </select>
                    </div>
                    <div style="flex: 1; min-width: 220px;">
                        <label style="font-size: 12px; color: #4a5568; font-weight: bold; display: block; margin-bottom: 5px;">FECHA DE CONSULTA</label>
                        <input type="date" name="fecha" value="{{ $fechaFiltro ?? date('Y-m-d') }}" onchange="this.form.submit()" class="form-control">
                    </div>
                </div>
            </form>

            <!-- Slider en PC -->
            <div class="desktop-only-block" style="margin-top: 20px;">
                <h3 style="color: #1a2b4c; font-size: 17px; margin-bottom: 12px;">📅 Clases Impartidas (Desliza para ver más)</h3>
                
                <div class="slider-horizontal">
                    @forelse($clases as $clase)
                        <div class="card-item" style="max-width: 310px; min-width: 310px;">
                            <div style="background: #1a2b4c; color: white; padding: 14px 18px;">
                                <h3 style="margin: 0; font-size: 16px;">{{ $clase->nombre }}</h3>
                                <span style="font-size: 11px; color: #cbd5e0; letter-spacing: 1px; font-weight: bold;">{{ strtoupper($clase->especialidad) }}</span>
                            </div>
                            <div style="padding: 16px;">
                                <p style="margin: 5px 0; font-size: 13px; color: #4a5568;">👨‍🏫 Instructor: <strong>{{ $clase->nombre_instructor }}</strong></p>
                                <p style="margin: 5px 0; font-size: 13px; color: #4a5568;">🕒 Horario: <strong>{{ $clase->horario }}</strong></p>
                                <p style="margin: 5px 0; font-size: 13px; color: #4a5568;">📅 Días: <strong>{{ $clase->dias_semana }}</strong></p>
                                <p style="margin: 5px 0; font-size: 13px; color: #4a5568;">🏢 Salón: <strong>{{ $clase->salon }}</strong></p>
                                <p style="margin: 5px 0; font-size: 13px; color: #4a5568;">👥 Ocupación: <strong>{{ $clase->inscritos_actuales }} / {{ $clase->cupo_maximo }}</strong></p>
                                
                                <div style="margin-top: 14px;">
                                    @if($clase->esta_llena)
                                        <span style="display: block; text-align: center; background: #fce8e6; color: #c5221f; padding: 6px; border-radius: 6px; font-weight: bold; font-size: 12px;">⚠️ CLASE LLENA</span>
                                    @else
                                        <span style="display: block; text-align: center; background: #e6f4ea; color: #137333; padding: 6px; border-radius: 6px; font-weight: bold; font-size: 12px;">✅ DISPONIBLE</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <p style="color: #666; padding: 20px;">No hay clases programadas para esta disciplina o fecha.</p>
                    @endforelse
                </div>
            </div>

            <!-- Acordeón en Celular (igual que en clientes) -->
            <div class="mobile-only-list">
                @forelse($clases as $clase)
                    <div class="acordeon-item" id="mov-clases-{{ $loop->index }}">
                        <div class="acordeon-resumen">
                            <div class="acordeon-principal">
                                <h3 class="acordeon-titulo">
                                    <span class="sem-dot {{ $clase->esta_llena ? 'dot-rojo' : 'dot-verde' }}"></span>
                                    <span>{{ $clase->nombre }}</span>
                                </h3>
                                <p class="acordeon-sub">🕒 {{ $clase->horario }}</p>
                            </div>
                            <button type="button" class="btn-expandir" onclick="alternarAcordeon('mov-clases-{{ $loop->index }}', this)">
                                Expandir ▼
                            </button>
                        </div>
                        <div class="acordeon-detalle">
                            <p class="detalle-linea">🏷️ Especialidad: <strong>{{ $clase->especialidad }}</strong></p>
                            <p class="detalle-linea">👨‍🏫 Instructor: <strong>{{ $clase->nombre_instructor }}</strong></p>
                            <p class="detalle-linea">📅 Días: <strong>{{ $clase->dias_semana }}</strong></p>
                            <p class="detalle-linea">🏢 Salón: <strong>{{ $clase->salon }}</strong></p>
                            <p class="detalle-linea">👥 Ocupación: <strong>{{ $clase->inscritos_actuales }} / {{ $clase->cupo_maximo }}</strong></p>
                            <div class="detalle-acciones">
                                @if($clase->esta_llena)
                                    <span style="background: #fce8e6; color: #c5221f; padding: 6px 10px; border-radius: 6px; font-weight: bold; font-size: 12px;">⚠️ CLASE LLENA</span>
                                @else
                                    <span style="background: #e6f4ea; color: #137333; padding: 6px 10px; border-radius: 6px; font-weight: bold; font-size: 12px;">✅ DISPONIBLE</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <p style="color: #666; padding: 12px; background: white; border-radius: 8px;">No hay clases programadas para esta disciplina o fecha.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Modal para Corregir Pago (RF-07) -->
    <div id="modalCorregirPago" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.65); z-index: 9999; align-items: center; justify-content: center; padding: 16px;">
        <div style="background: white; max-width: 430px; width: 100%; border-radius: 10px; padding: 22px; border-top: 5px solid #ff7f00; box-shadow: 0 15px 35px rgba(0,0,0,0.35);">
            <h3 style="margin: 0 0 12px 0; color: #1a2b4c;">Corregir Pago <span id="lblModalIdPago"></span></h3>
            <form action="{{ route('recepcionista.corregir_pago') }}" method="POST">
                @csrf
                <input type="hidden" name="id_Pago" id="modal_id_Pago">
                <div style="margin-bottom: 10px;">
                    <label style="font-size: 12px; font-weight: bold; color: #4a5568;">CONCEPTO</label>
                    <input type="text" name="concepto" id="modal_concepto" required class="form-control" style="margin-top: 4px;">
                </div>
                <div style="margin-bottom: 14px;">
                    <label style="font-size: 12px; font-weight: bold; color: #4a5568;">MONTO ($ MXN)</label>
                    <input type="number" step="0.01" min="0.01" name="monto" id="modal_monto" required class="form-control" style="margin-top: 4px;">
                </div>
                <div style="display: flex; gap: 10px; justify-content: flex-end;">
                    <button type="button" onclick="cerrarModalCorregirPago()" style="background: #e2e8f0; color: #1e293b; border: none; padding: 8px 14px; border-radius: 6px; font-weight: bold; cursor: pointer;">Cancelar</button>
                    <button type="submit" style="background: #1a2b4c; color: white; border: none; padding: 8px 16px; border-radius: 6px; font-weight: bold; cursor: pointer;">Guardar Corrección</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const clasesPorClienteAsistencia = @json($clasesPorClienteAsistencia ?? []);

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

        document.addEventListener('DOMContentLoaded', () => {
            const urlParams = new URLSearchParams(window.location.search);
            let tabActiva = "{{ $tabActiva ?? 'nuevo-cliente' }}";
            if (urlParams.has('disciplina') || urlParams.has('fecha')) {
                tabActiva = 'consulta-clases';
            }
            const btnTarget = document.querySelector(".tab-btn[data-tab='" + tabActiva + "']");
            cambiarPestana(tabActiva, btnTarget);
        });

        function actualizarDetallesMembresia() {
            const select = document.getElementById('select_membresia');
            const selectedOption = select.options[select.selectedIndex];
            
            const costo = parseFloat(selectedOption.getAttribute('data-costo') || 0);
            const dias = parseInt(selectedOption.getAttribute('data-dias') || 0);

            document.getElementById('lbl_costo').innerText = `$${costo.toFixed(2)} MXN`;

            if (dias > 0) {
                const hoy = new Date();
                hoy.setDate(hoy.getDate() + dias);
                const fechaFormateada = hoy.toLocaleDateString('es-ES', { day: '2-digit', month: '2-digit', year: 'numeric' });
                document.getElementById('lbl_vencimiento').innerText = `${fechaFormateada} (+${dias} días)`;
            }
        }

        function actualizarPagoPorOperacion() {
            const selCliente = document.getElementById('select_cliente_pago');
            const selOperacion = document.getElementById('select_tipo_pago');
            const optCliente = selCliente?.options[selCliente.selectedIndex];

            if (!optCliente || !optCliente.value) return;

            const costoPlanActual = parseFloat(optCliente.getAttribute('data-costo') || 0);
            const nombrePlanActual = optCliente.getAttribute('data-plan') || '';
            const esCambio = optCliente.getAttribute('data-cambio') === '1';

            const inputMonto = document.getElementById('input_monto_pago');
            const inputConcepto = document.getElementById('input_concepto_pago');
            const lblMinimo = document.getElementById('lbl_minimo_pago');

            if (esCambio) {
                selOperacion.innerHTML = `<option value="CAMBIO_MEMBRESIA" selected>Cambio de membresía: ${nombrePlanActual} ($${costoPlanActual.toFixed(2)})</option>`;
                inputMonto.min = costoPlanActual.toFixed(2);
                inputMonto.value = costoPlanActual.toFixed(2);
                inputConcepto.value = `Cambio de membresía - ${nombrePlanActual}`;
                lblMinimo.textContent = `(Mínimo: $${costoPlanActual.toFixed(2)})`;
                return;
            }

            const opcionesBase = [
                `<option value="REACTIVAR" selected>Reactivación de membresía (${nombrePlanActual})</option>`,
                @foreach($membresias as $m)
                    `<option value="{{ $m->id_Membresia }}" data-nombre="{{ $m->nombre_plan }}" data-costo="{{ $m->costo }}">Cambiar a: {{ $m->nombre_plan }} (${{ number_format($m->costo, 2) }})</option>`,
                @endforeach
            ];
            selOperacion.innerHTML = opcionesBase.join('');

            const optOp = selOperacion.options[selOperacion.selectedIndex];
            const opValor = optOp?.value || 'REACTIVAR';

            let costoRequerido = costoPlanActual;
            let etiquetaConcepto = `Reactivación de membresía - ${nombrePlanActual}`;

            if (opValor !== 'REACTIVAR') {
                costoRequerido = parseFloat(optOp?.getAttribute('data-costo') || 0);
                const nombreNuevoPlan = optOp?.getAttribute('data-nombre') || '';
                etiquetaConcepto = `Cambio y pago de membresía - ${nombreNuevoPlan}`;
            }

            if (costoRequerido > 0) {
                inputMonto.min = costoRequerido.toFixed(2);
                inputMonto.value = costoRequerido.toFixed(2);
                lblMinimo.textContent = `(Mínimo: $${costoRequerido.toFixed(2)})`;
            } else {
                lblMinimo.textContent = '';
            }

            inputConcepto.value = etiquetaConcepto;
        }

        function cargarClasesClienteAsistencia() {
            const idCliente = document.getElementById('select_cliente_asistencia').value;
            const selClase = document.getElementById('select_clase_asistencia');
            selClase.innerHTML = '<option value="" disabled selected>Selecciona clase...</option>';

            const lista = clasesPorClienteAsistencia[idCliente] || [];
            if (lista.length === 0) {
                selClase.innerHTML = '<option value="" disabled selected>Sin clases programadas hoy</option>';
                return;
            }

            lista.forEach(cl => {
                const opt = document.createElement('option');
                opt.value = cl.id_Clase;
                const estadoHora = cl.en_horario ? 'En horario' : 'Fuera de horario';
                opt.textContent = `${cl.nombre} (${cl.horario} - ${estadoHora})`;
                selClase.appendChild(opt);
            });
        }

        function abrirModalCorregirPago(id, concepto, monto) {
            document.getElementById('lblModalIdPago').innerText = '(' + id + ')';
            document.getElementById('modal_id_Pago').value = id;
            document.getElementById('modal_concepto').value = concepto;
            document.getElementById('modal_monto').value = monto;
            document.getElementById('modalCorregirPago').style.display = 'flex';
        }

        function cerrarModalCorregirPago() {
            document.getElementById('modalCorregirPago').style.display = 'none';
        }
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