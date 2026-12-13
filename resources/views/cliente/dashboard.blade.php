<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ActivaFit - Portal de Clientes</title>
    <link rel="stylesheet" href="{{ asset('css/estilos1.css') }}">
    <style>
        /* Evita escalados raros heredados de estilos1.css */
        html, body {
            zoom: 1;
            transform: none;
        }
        body { 
            background-color: #1a1a1a; 
            background-attachment: fixed;
            background-size: cover;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            margin: 0; 
            padding: 20px 15px; 
        }
        .main-container { 
            max-width: 1020px; 
            margin: 0 auto; 
            background: rgba(244, 246, 249, 0.98); 
            padding: 22px; 
            border-radius: 12px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.3); 
        }
        .tab-btn { background: #e2e8f0; border: none; padding: 9px 16px; font-weight: bold; border-radius: 6px; cursor: pointer; font-size: 13px; }
        .tab-btn.active { background: #1a2b4c; color: white; }

        .clases-slider {
            display: flex;
            gap: 16px;
            overflow-x: auto;
            padding-bottom: 12px;
            scroll-behavior: smooth;
        }
        .clases-slider::-webkit-scrollbar { height: 8px; }
        .clases-slider::-webkit-scrollbar-track { background: #e2e8f0; border-radius: 4px; }
        .clases-slider::-webkit-scrollbar-thumb { background: #cbd5e0; border-radius: 4px; }
        .clase-card {
            min-width: 290px;
            max-width: 290px;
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
            max-height: 320px;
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
            z-index: 5;
        }
        .table-scroll-container th, .table-scroll-container td {
            padding: 10px 12px;
            border-bottom: 1px solid #e2e8f0;
        }

        .mis-clases-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(46%, 1fr));
            gap: 16px;
            margin-top: 12px;
        }

        /* Bloqueo cuando la membresía está vencida */
        .modulos-bloqueados {
            opacity: 0.45;
            pointer-events: none;
            user-select: none;
            filter: grayscale(40%);
        }

        /* Ventana emergente (Modal) de membresía vencida */
        .modal-vencida-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.72);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            padding: 16px;
        }
        .modal-vencida-card {
            background: #ffffff;
            max-width: 440px;
            width: 100%;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.45);
            border-top: 6px solid #dc2626;
            text-align: center;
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
                border-top: 1px solid rgba(255, 255, 255, 0.16);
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
                margin: 4px 0 0 0;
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
        $membresiaVigente = $membresiaInfo['vigente'] ?? true;
    @endphp

    <!-- Ventana emergente si la membresía está vencida -->
    @unless($membresiaVigente)
        <div id="modalMembresiaVencida" class="modal-vencida-backdrop" role="dialog" aria-modal="true" aria-labelledby="tituloModalVencida">
            <div class="modal-vencida-card">
                <div style="font-size: 40px; margin-bottom: 8px;">⛔</div>
                <h2 id="tituloModalVencida" style="margin: 0 0 10px 0; color: #991b1b; font-size: 20px;">Membresía Vencida</h2>
                <p style="margin: 0 0 14px 0; color: #374151; font-size: 14px; line-height: 1.5;">
                    Tu membresía <strong>{{ $membresiaInfo['tipo'] ?? 'Estándar' }}</strong> venció el
                    <strong>{{ $membresiaInfo['fecha_vencimiento'] ?? 'fecha registrada' }}</strong>.
                    Los módulos del portal se encuentran bloqueados.
                </p>
                <p style="margin: 0 0 20px 0; color: #1a2b4c; font-size: 14px; font-weight: 600; background: #fef2f2; padding: 10px; border-radius: 8px;">
                    Por favor pasa a pagar a recepción para reactivar tu cuenta.
                </p>
                <div style="display: flex; gap: 10px; justify-content: center; flex-wrap: wrap;">
                    <button type="button" onclick="cerrarModalVencida()" style="background: #1a2b4c; color: white; border: none; padding: 10px 18px; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 13px;">
                        Entendido
                    </button>
                    <a href="/" style="background: #e5e7eb; color: #1f2937; text-decoration: none; padding: 10px 18px; border-radius: 6px; font-weight: bold; font-size: 13px;">
                        Cerrar Sesión
                    </a>
                </div>
            </div>
        </div>
    @endunless

    <!-- Barra Superior Fija Móvil (solo en <= 768px) -->
    <header class="mobile-topbar">
        <div class="mobile-brand-group">
            <button type="button" class="hamburger-btn" onclick="abrirMenuLateral()" aria-label="Abrir menú">☰</button>
            <span class="mobile-brand-title">ACTIVAFIT</span>
        </div>
        <span style="background: #ff7f00; color: white; padding: 6px 10px; border-radius: 6px; font-weight: bold; font-size: 11px;">CLIENTES</span>
    </header>

    <!-- Cajón Lateral Izquierdo Móvil -->
    <div id="drawerBackdrop" class="drawer-backdrop" onclick="cerrarMenuLateral()"></div>
    <aside id="sideDrawer" class="side-drawer" aria-label="Menú del módulo de clientes">
        <div class="drawer-header">
            <strong style="letter-spacing: 1px; font-size: 14px;">MÓDULO CLIENTES</strong>
            <button type="button" class="drawer-close" onclick="cerrarMenuLateral()" aria-label="Cerrar menú">×</button>
        </div>
        <nav class="drawer-nav">
            <button type="button" class="drawer-item-btn active" data-tab="catalogo" onclick="seleccionarModuloMovil('catalogo')">
                📚 Catálogo clases
            </button>
            <button type="button" class="drawer-item-btn" data-tab="mis-clases" onclick="seleccionarModuloMovil('mis-clases')">
                🎟️ Mis clases
            </button>
            <button type="button" class="drawer-item-btn" data-tab="asesorias" onclick="seleccionarModuloMovil('asesorias')">
                📋 Mis asesorías
            </button>
            <a href="{{ route('logout') }}" class="drawer-logout-btn">Salir</a>
        </nav>
    </aside>

    <div class="main-container">
        @if(session('success'))
            <div style="background: #e6f4ea; color: #137333; padding: 10px 14px; border-radius: 6px; margin-bottom: 16px; font-weight: bold; font-size: 13px;">
                ✅ {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div style="background: #fce8e6; color: #c5221f; padding: 10px 14px; border-radius: 6px; margin-bottom: 16px; font-weight: bold; font-size: 13px;">
                ⚠️ {{ $errors->first() }}
            </div>
        @endif

        <!-- Barra Superior Original (PC) -->
        <div class="desktop-topbar" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
            <a href="{{ route('logout') }}" style="background: white; border: 1px solid #cbd5e0; padding: 8px 14px; text-decoration: none; border-radius: 6px; color: #2d3748; font-weight: bold; font-size: 13px;">← Cerrar Sesión</a>
            <span style="background: #ff7f00; color: white; padding: 8px 14px; border-radius: 6px; font-weight: bold; font-size: 13px;">⚡ MÓDULO DE CLIENTES</span>
        </div>

        <!-- Cabecera Azul Institucional -->
        <div style="background: #1a2b4c; color: white; padding: 20px 24px; border-radius: 10px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
            <div>
                <p style="margin: 0; font-size: 11px; letter-spacing: 1.5px; color: #a0aec0; font-weight: bold;">GIMNASIO ACTIVAFIT • PORTAL DE CLIENTES</p>
                <h1 style="margin: 4px 0 0 0; font-size: 24px;">Panel de Control</h1>
            </div>
            
            <div style="background: rgba(255, 255, 255, 0.1); padding: 12px 16px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.2); display: flex; align-items: center; gap: 12px;">
                <div style="font-size: 24px;">👤</div>
                <div>
                    <span style="font-size: 11px; color: #cbd5e0; display: block;">CLIENTE: <strong style="color: white;">ID: {{ $cliente->id_Cliente ?? 'CLI-0001' }}</strong></span>
                    <h3 style="margin: 2px 0; font-size: 15px; color: #ffffff;">{{ $cliente->nombre ?? 'Usuario' }}</h3>
                    @if($membresiaVigente)
                        <span style="background: #28a745; color: white; font-size: 10px; padding: 2px 8px; border-radius: 10px; font-weight: bold;">● VIGENTE</span>
                    @else
                        <span style="background: #dc2626; color: white; font-size: 10px; padding: 2px 8px; border-radius: 10px; font-weight: bold;">● VENCIDA</span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Información de la cuenta y membresía colocada debajo de la cabecera -->
        <div style="margin-top: 16px;">
            <!-- RF-18: Estado y vigencia de membresía -->
            <div style="background: #ffffff; border: 1px solid #e2e8f0; border-left: 5px solid {{ $membresiaVigente ? '#16a34a' : '#dc2626' }}; border-radius: 8px; padding: 12px 16px; margin-bottom: 12px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                <div>
                    <strong style="color: #1a2b4c; font-size: 14px;">💳 Membresía: {{ $membresiaInfo['tipo'] }}</strong>
                    <div style="font-size: 13px; color: #4a5568; margin-top: 3px;">
                        @if($membresiaInfo['fecha_vencimiento'])
                            Vencimiento: <strong>{{ $membresiaInfo['fecha_vencimiento'] }}</strong>
                            @if($membresiaInfo['dias_restantes'] !== null)
                                @if($membresiaInfo['dias_restantes'] >= 0)
                                    ({{ $membresiaInfo['dias_restantes'] }} {{ $membresiaInfo['dias_restantes'] == 1 ? 'día restante' : 'días restantes' }})
                                @else
                                    (Venció hace {{ abs($membresiaInfo['dias_restantes']) }} {{ abs($membresiaInfo['dias_restantes']) == 1 ? 'día' : 'días' }})
                                @endif
                            @endif
                        @else
                            No se encontró fecha de vencimiento en tu perfil.
                        @endif
                    </div>
                </div>
                <div style="display: flex; align-items: center; gap: 8px;">
                    @unless($membresiaVigente)
                        <button type="button" onclick="abrirModalVencida()" style="background: #1a2b4c; color: white; border: none; padding: 5px 10px; border-radius: 6px; font-size: 11px; font-weight: bold; cursor: pointer;">
                            Ver aviso de pago
                        </button>
                    @endunless
                    <span style="padding: 4px 12px; border-radius: 999px; font-size: 12px; font-weight: bold;
                        background: {{ $membresiaVigente ? '#dcfce7' : '#fee2e2' }};
                        color: {{ $membresiaVigente ? '#166534' : '#991b1b' }};">
                        {{ $membresiaInfo['estado'] }}
                    </span>
                </div>
            </div>

            <!-- RF-17: Avisos de cambios de horario en clases donde el cliente está inscrito -->
            @if(isset($notificacionesCambios) && $notificacionesCambios->isNotEmpty())
                <div style="background: #fffbeb; border: 1px solid #f59e0b; border-radius: 8px; padding: 12px 16px; margin-bottom: 14px;">
                    <strong style="color: #92400e; font-size: 13px;">🔔 Avisos de cambio en tus clases inscritas</strong>
                    <ul style="margin: 6px 0 0 18px; padding: 0; font-size: 13px; color: #78350f;">
                        @foreach($notificacionesCambios as $notif)
                            <li style="margin-bottom: 4px;">
                                <strong>{{ $notif->nombre_clase }}</strong> ({{ $notif->dias_semana }} — Horario actual: <strong>{{ $notif->horario_actual }}</strong>)
                                — Cambio aprobado ({{ \Carbon\Carbon::parse($notif->fecha)->format('d/m/Y') }}): <em>{{ $notif->motivo }}</em>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <!-- Módulos interactivos (se bloquean si la membresía está vencida) -->
        <div class="{{ $membresiaVigente ? '' : 'modulos-bloqueados' }}">
            <!-- Pestañas de Navegación (PC) -->
            <div class="desktop-tabs" style="margin-top: 16px; display: flex; gap: 10px; flex-wrap: wrap;">
                <button type="button" class="tab-btn active" data-tab="catalogo" onclick="cambiarPestana('catalogo', this)">📚 Catálogo de Clases</button>
                <button type="button" class="tab-btn" data-tab="mis-clases" onclick="cambiarPestana('mis-clases', this)">🎟️ Mis Clases Inscritas</button>
                <button type="button" class="tab-btn" data-tab="asesorias" onclick="cambiarPestana('asesorias', this)">📋 Mis Asesorías</button>
            </div>

            <!-- SECCIÓN 1: CATÁLOGO Y FILTROS -->
            <div id="seccion-catalogo" class="seccion-panel" style="margin-top: 16px;">
                <form method="GET" action="{{ route('cliente.dashboard') }}" style="background: white; padding: 16px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.04); border: 1px solid #e2e8f0;">
                    <h4 style="margin-top: 0; color: #ff7f00; font-size: 13px;">▼ FILTROS POR DISCIPLINA / APTITUD</h4>
                    <div style="display: flex; gap: 16px; flex-wrap: wrap;">
                        <div style="flex: 1; min-width: 220px;">
                            <label style="font-size: 12px; color: #4a5568; font-weight: bold; display: block; margin-bottom: 4px;">ESPECIALIDAD</label>
                            <select name="disciplina" onchange="this.form.submit()" style="width: 100%; padding: 9px; border: 1px solid #cbd5e0; border-radius: 6px; background: #fff;">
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
                            <label style="font-size: 12px; color: #4a5568; font-weight: bold; display: block; margin-bottom: 4px;">FECHA DE CLASE</label>
                            <input type="date" name="fecha" value="{{ $fechaFiltro ?? date('Y-m-d') }}" onchange="this.form.submit()" style="width: 100%; padding: 9px; border: 1px solid #cbd5e0; border-radius: 6px; box-sizing: border-box;">
                        </div>
                    </div>
                </form>

                <!-- Slider original en PC -->
                <div class="desktop-only-block" style="margin-top: 20px;">
                    <h3 style="color: #1a2b4c; font-size: 17px; margin-bottom: 12px;">📅 Clases Disponibles (Desliza para ver más)</h3>
                    
                    <div class="clases-slider">
                        @forelse($clases as $clase)
                            <div class="clase-card">
                                <div style="background: #1a2b4c; color: white; padding: 14px 18px;">
                                    <h3 style="margin: 0; font-size: 16px;">{{ $clase->nombre }}</h3>
                                    <span style="font-size: 11px; color: #cbd5e0; letter-spacing: 1px; font-weight: bold;">{{ strtoupper($clase->especialidad) }}</span>
                                </div>
                                <div style="padding: 16px;">
                                    <p style="margin: 4px 0; font-size: 13px; color: #4a5568;">👨‍🏫 Instructor: <strong>{{ $clase->nombre_instructor }}</strong></p>
                                    <p style="margin: 4px 0; font-size: 13px; color: #4a5568;">🕒 Horario: <strong>{{ $clase->horario }}</strong></p>
                                    <p style="margin: 4px 0; font-size: 13px; color: #4a5568;">📅 Días: <strong>{{ $clase->dias_semana }}</strong></p>
                                    <p style="margin: 4px 0; font-size: 13px; color: #4a5568;">🏢 Salón: <strong>{{ $clase->salon }}</strong></p>
                                    <p style="margin: 4px 0; font-size: 13px; color: #4a5568;">👥 Inscritos: <strong>{{ $clase->inscritos_actuales }} / {{ $clase->cupo_maximo }}</strong></p>
                                    
                                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 16px;">
                                        @if($clase->usuario_inscrito)
                                            <span style="background: #e1effe; color: #1e429f; padding: 6px 10px; border-radius: 6px; font-weight: bold; font-size: 12px;">✔️ INSCRITO</span>
                                            <button type="button" style="background: #cbd5e0; color: #fff; border: none; padding: 8px 14px; border-radius: 6px; font-weight: bold; cursor: not-allowed; font-size: 12px;" disabled>YA APARTADO</button>
                                        @elseif($clase->esta_llena)
                                            <span style="background: #fce8e6; color: #c5221f; padding: 6px 10px; border-radius: 6px; font-weight: bold; font-size: 12px;">⚠️ LLENO</span>
                                            <button type="button" style="background: #cbd5e0; color: #fff; border: none; padding: 8px 14px; border-radius: 6px; font-weight: bold; cursor: not-allowed; font-size: 12px;" disabled>SIN CUPO</button>
                                        @else
                                            <span style="background: #e6f4ea; color: #137333; padding: 6px 10px; border-radius: 6px; font-weight: bold; font-size: 12px;">Disponibles</span>
                                            <form action="{{ route('cliente.reservar') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="id_clase" value="{{ $clase->id_Clase }}">
                                                <input type="hidden" name="fecha" value="{{ $fechaFiltro ?? date('Y-m-d') }}">
                                                <button type="submit" style="background: #ff7f00; color: white; border: none; padding: 8px 14px; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 12px;" {{ $membresiaVigente ? '' : 'disabled' }}>RESERVAR</button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p style="color: #666; padding: 16px;">No hay clases disponibles para la especialidad seleccionada.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Acordeón compacto en Celular -->
                <div class="mobile-only-list">
                    @forelse($clases as $clase)
                        <div class="acordeon-item" id="mov-cat-{{ $loop->index }}">
                            <div class="acordeon-resumen">
                                <div class="acordeon-principal">
                                    <h3 class="acordeon-titulo">
                                        <span class="sem-dot {{ $clase->esta_llena ? 'dot-rojo' : 'dot-verde' }}"></span>
                                        <span>{{ $clase->nombre }}</span>
                                    </h3>
                                    <p class="acordeon-sub">🕒 {{ $clase->horario }}</p>
                                </div>
                                <button type="button" class="btn-expandir" onclick="alternarAcordeon('mov-cat-{{ $loop->index }}', this)">
                                    Expandir ▼
                                </button>
                            </div>
                            <div class="acordeon-detalle">
                                <p class="detalle-linea">🏷️ Especialidad: <strong>{{ $clase->especialidad }}</strong></p>
                                <p class="detalle-linea">👨‍🏫 Instructor: <strong>{{ $clase->nombre_instructor }}</strong></p>
                                <p class="detalle-linea">📅 Días: <strong>{{ $clase->dias_semana }}</strong></p>
                                <p class="detalle-linea">🏢 Salón: <strong>{{ $clase->salon }}</strong></p>
                                <p class="detalle-linea">👥 Inscritos: <strong>{{ $clase->inscritos_actuales }} / {{ $clase->cupo_maximo }}</strong></p>
                                <div class="detalle-acciones">
                                    @if($clase->usuario_inscrito)
                                        <span style="background: #e1effe; color: #1e429f; padding: 6px 10px; border-radius: 6px; font-weight: bold; font-size: 12px;">✔️ INSCRITO</span>
                                        <button type="button" style="background: #cbd5e0; color: #fff; border: none; padding: 8px 14px; border-radius: 6px; font-weight: bold; cursor: not-allowed; font-size: 12px;" disabled>YA APARTADO</button>
                                    @elseif($clase->esta_llena)
                                        <span style="background: #fce8e6; color: #c5221f; padding: 6px 10px; border-radius: 6px; font-weight: bold; font-size: 12px;">⚠️ LLENO</span>
                                        <button type="button" style="background: #cbd5e0; color: #fff; border: none; padding: 8px 14px; border-radius: 6px; font-weight: bold; cursor: not-allowed; font-size: 12px;" disabled>SIN CUPO</button>
                                    @else
                                        <span style="background: #e6f4ea; color: #137333; padding: 6px 10px; border-radius: 6px; font-weight: bold; font-size: 12px;">Disponible</span>
                                        <form action="{{ route('cliente.reservar') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="id_clase" value="{{ $clase->id_Clase }}">
                                            <input type="hidden" name="fecha" value="{{ $fechaFiltro ?? date('Y-m-d') }}">
                                            <button type="submit" style="background: #ff7f00; color: white; border: none; padding: 8px 14px; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 12px;" {{ $membresiaVigente ? '' : 'disabled' }}>RESERVAR</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <p style="color: #666; padding: 12px; background: white; border-radius: 8px;">No hay clases disponibles para la especialidad seleccionada.</p>
                    @endforelse
                </div>
            </div>

            <!-- SECCIÓN 2: MIS CLASES INSCRITAS -->
            <div id="seccion-mis-clases" class="seccion-panel" style="margin-top: 16px; display: none;">
                <h3 style="color: #1a2b4c; font-size: 17px;">🎟️ Historial de Mis Clases Reservadas</h3>

                <!-- Tarjetas completas en PC -->
                <div class="desktop-only-block mis-clases-grid">
                    @forelse($misInscripciones as $inscripcion)
                        <div style="background: white; border-radius: 8px; padding: 16px; border-left: 5px solid #28a745; box-shadow: 0 3px 8px rgba(0,0,0,0.06); display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <h3 style="margin: 0 0 8px 0; color: #1a2b4c; font-size: 16px;">{{ $inscripcion->nombre }}</h3>
                                <p style="margin: 3px 0; font-size: 13px; color: #666;">👨‍🏫 Instructor: <strong>{{ $inscripcion->nombre_instructor }}</strong></p>
                                <p style="margin: 3px 0; font-size: 13px; color: #666;">📅 Fecha de reserva: <strong>{{ $inscripcion->fecha_Reserva }}</strong></p>
                                <p style="margin: 3px 0; font-size: 13px; color: #666;">🕒 Horario: <strong>{{ $inscripcion->horario }} ({{ $inscripcion->dias_semana }})</strong></p>
                                <p style="margin: 3px 0; font-size: 13px; color: #666;">🏢 Salón: <strong>{{ $inscripcion->salon }}</strong></p>
                                <span style="display: inline-block; margin-top: 8px; background: #e6f4ea; color: #137333; padding: 3px 10px; border-radius: 4px; font-size: 12px; font-weight: bold;">Estado: {{ $inscripcion->estado }}</span>
                            </div>
                            
                            <div>
                                <form action="{{ route('cliente.cancelar') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="id_reserva" value="{{ $inscripcion->id_Reserva }}">
                                    <button type="submit" onclick="return confirm('¿Estás seguro de que deseas darte de baja de esta clase?')" style="background: #dc3545; color: white; border: none; padding: 8px 14px; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 12px;" {{ $membresiaVigente ? '' : 'disabled' }}>SALIR</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p style="color: #666;">Aún no tienes clases reservadas. ¡Explora el catálogo y aparta tu lugar!</p>
                    @endforelse
                </div>

                <!-- Acordeón compacto en Celular -->
                <div class="mobile-only-list">
                    @forelse($misInscripciones as $inscripcion)
                        <div class="acordeon-item" id="mov-ins-{{ $loop->index }}">
                            <div class="acordeon-resumen">
                                <div class="acordeon-principal">
                                    <h3 class="acordeon-titulo">
                                        <span class="sem-dot dot-verde"></span>
                                        <span>{{ $inscripcion->nombre }}</span>
                                    </h3>
                                    <p class="acordeon-sub">🕒 {{ $inscripcion->horario }}</p>
                                </div>
                                <button type="button" class="btn-expandir" onclick="alternarAcordeon('mov-ins-{{ $loop->index }}', this)">
                                    Expandir ▼
                                </button>
                            </div>
                            <div class="acordeon-detalle">
                                <p class="detalle-linea">👨‍🏫 Instructor: <strong>{{ $inscripcion->nombre_instructor }}</strong></p>
                                <p class="detalle-linea">📅 Fecha de reserva: <strong>{{ $inscripcion->fecha_Reserva }}</strong></p>
                                <p class="detalle-linea">🗓️ Días: <strong>{{ $inscripcion->dias_semana }}</strong></p>
                                <p class="detalle-linea">🏢 Salón: <strong>{{ $inscripcion->salon }}</strong></p>
                                <div class="detalle-acciones">
                                    <span style="background: #e6f4ea; color: #137333; padding: 4px 10px; border-radius: 4px; font-size: 12px; font-weight: bold;">Estado: {{ $inscripcion->estado }}</span>
                                    <form action="{{ route('cliente.cancelar') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="id_reserva" value="{{ $inscripcion->id_Reserva }}">
                                        <button type="submit" onclick="return confirm('¿Estás seguro de que deseas darte de baja de esta clase?')" style="background: #dc3545; color: white; border: none; padding: 8px 14px; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 12px;" {{ $membresiaVigente ? '' : 'disabled' }}>SALIR</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p style="color: #666; padding: 12px; background: white; border-radius: 8px;">Aún no tienes clases reservadas. ¡Explora el catálogo y aparta tu lugar!</p>
                    @endforelse
                </div>
            </div>

            <!-- SECCIÓN 3: MÓDULO DE ASESORÍAS (CLIENTE) -->
            <div id="seccion-asesorias" class="seccion-panel" style="margin-top: 16px; display: none;">
                <div style="background: white; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0; box-shadow: 0 3px 8px rgba(0,0,0,0.04);">
                    <h3 style="margin-top: 0; color: #1a2b4c; border-bottom: 2px solid #ff7f00; padding-bottom: 8px; font-size: 17px;">Solicitar Nueva Asesoría Personalizada</h3>
                    
                    <form action="{{ route('cliente.registrar_asesoria') }}" method="POST" style="display: flex; gap: 14px; flex-wrap: wrap; align-items: flex-end; margin-top: 12px;">
                        @csrf
                        <div style="flex: 1; min-width: 240px;">
                            <label style="font-size: 12px; font-weight: bold; color: #4a5568;">SELECCIONAR INSTRUCTOR</label>
                            <select name="id_Instructor" class="form-control" required style="background: white; margin-top: 4px;" {{ $membresiaVigente ? '' : 'disabled' }}>
                                <option value="">-- Elige un Instructor --</option>
                                @foreach($instructores as $ins)
                                    <option value="{{ $ins->id_Instructor }}">{{ $ins->nombre }} ({{ $ins->especialidad }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div style="flex: 1; min-width: 190px;">
                            <label style="font-size: 12px; font-weight: bold; color: #4a5568;">FECHA Y HORA DE CITA</label>
                            <input type="datetime-local" name="fecha_hora" class="form-control" required style="background: white; margin-top: 4px;" {{ $membresiaVigente ? '' : 'disabled' }}>
                        </div>

                        <div>
                            <button type="submit" style="background: #ff7f00; color: white; border: none; padding: 10px 20px; font-weight: bold; border-radius: 6px; cursor: pointer; font-size: 13px;" {{ $membresiaVigente ? '' : 'disabled' }}>
                                📅 Agendar Asesoría
                            </button>
                        </div>
                    </form>
                </div>

                <div style="background: white; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0; box-shadow: 0 3px 8px rgba(0,0,0,0.04); margin-top: 16px;">
                    <h3 style="margin-top: 0; color: #1a2b4c; border-bottom: 2px solid #ff7f00; padding-bottom: 8px; font-size: 17px;">Historial de Mis Asesorías</h3>

                    <!-- Tabla original en PC -->
                    <div class="desktop-only-block table-scroll-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID Asesoría</th>
                                    <th>Instructor Asignado</th>
                                    <th>Fecha y Hora</th>
                                    <th>Estado Actual</th>
                                    <th>Observaciones del Instructor</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($asesorias as $asr)
                                    <tr>
                                        <td style="font-weight: bold;">{{ $asr->id_Asesoria }}</td>
                                        <td>{{ $asr->nombre_instructor }}</td>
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
                                        <td style="color: #4a5568; font-style: italic;">{{ $asr->observaciones }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" style="padding: 24px; text-align: center; color: #718096; font-weight: bold; font-size: 13px;">
                                            📋 Aún no has agendado asesorías personalizadas.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Acordeón compacto en Celular -->
                    <div class="mobile-only-list">
                        @forelse($asesorias as $asr)
                            @php
                                $dotClass = 'dot-amarillo';
                                if ($asr->estado === 'Realizada') {
                                    $dotClass = 'dot-verde';
                                } elseif ($asr->estado === 'Cancelada') {
                                    $dotClass = 'dot-rojo';
                                }
                            @endphp
                            <div class="acordeon-item" id="mov-asr-{{ $loop->index }}">
                                <div class="acordeon-resumen">
                                    <div class="acordeon-principal">
                                        <h3 class="acordeon-titulo">
                                            <span class="sem-dot {{ $dotClass }}"></span>
                                            <span>{{ $asr->nombre_instructor }}</span>
                                        </h3>
                                        <p class="acordeon-sub">🕒 {{ $asr->fecha_hora }}</p>
                                    </div>
                                    <button type="button" class="btn-expandir" onclick="alternarAcordeon('mov-asr-{{ $loop->index }}', this)">
                                        Expandir ▼
                                    </button>
                                </div>
                                <div class="acordeon-detalle">
                                    <p class="detalle-linea">🆔 Folio: <strong>{{ $asr->id_Asesoria }}</strong></p>
                                    <p class="detalle-linea">📌 Estado: <strong>{{ $asr->estado }}</strong></p>
                                    <p class="detalle-linea">📝 Observaciones: <em>{{ $asr->observaciones ?: 'Sin observaciones por el momento.' }}</em></p>
                                </div>
                            </div>
                        @empty
                            <p style="padding: 16px; text-align: center; color: #718096; font-weight: bold; font-size: 13px;">
                                📋 Aún no has agendado asesorías personalizadas.
                            </p>
                        @endforelse
                    </div>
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

        function cerrarModalVencida() {
            const modal = document.getElementById('modalMembresiaVencida');
            if (modal) {
                modal.style.display = 'none';
            }
        }

        function abrirModalVencida() {
            const modal = document.getElementById('modalMembresiaVencida');
            if (modal) {
                modal.style.display = 'flex';
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            var tabActiva = "{{ $tabActiva ?? 'catalogo' }}";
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