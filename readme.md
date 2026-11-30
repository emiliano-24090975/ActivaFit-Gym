# ActivaFit - Sistema Integrador de Gestion para Gimnasios

ActivaFit es una solucion web integral disenada para optimizar la administracion operativa, el control de accesos por roles, la gestion de suscripciones y membresias, y el agendamiento inteligente de clases grupales para centros deportivos y gimnasios.

================================================================================

## Tabla de Contenidos

1. Caracteristicas Principales
2. Arquitectura y Tecnologias
3. Estructura de la Base de Datos
4. Instalacion y Configuracion Local
5. Zona Horaria y Control de Tiempo
6. Roles del Sistema y Politicas de Contrasenas
7. Requisitos Funcionales y Reglas de Negocio
8. Casos de Uso e Historial de Desarrollo

================================================================================

## 1. Caracteristicas Principales

- Autenticacion Multi-Rol con Contrasenas:
  Acceso unificado por tipo de usuario, codigo institucional (`CLI-XXXX`, `REP-XX`, `INS-XXXX`, `ADM-XX`) y verificacion de contrasena cifrada mediante hash.
- Modulo Recepcion:
  - Alta de clientes con asignacion de membresia, calculo automatico de vencimiento y registro de contrasena numerica cifrada.
  - Gestion de clientes en tarjeta deslizante (actualizacion de datos, cambio de membresia, actualizacion opcional de contrasena y eliminacion).
  - Flujo de cambio de membresia con cobro pendiente obligatorio: al modificar la membresia de un cliente, su estado queda pendiente de pago y aparece en el listado de pagos atrasados con opcion exclusiva de cambio de membresia y calculo automatico del costo.
  - Control de pagos (registro, consulta con filtro por cliente, correccion y anulacion bajo reglas de ventana de 3 dias y duracion de plan mayor a 3 dias).
  - Control de asistencias (registro con fecha y hora automaticas segun horario y dia de clase activa, mas consulta de historial).
  - Consulta de clases filtrada por disciplina y fecha.
- Modulo Administracion:
  - Jerarquia acumulativa de permisos (`Bajo`, `Medio` y `Alto`), donde los niveles superiores heredan las capacidades de los niveles inferiores.
  - Pestana de Membresias y Clases segmentada por requisitos funcionales (`RF-25` a `RF-28`).
  - Pestana de Reportes Operativos que agrupa asistencia por periodo (`RF-33`) y ocupacion de clases (`RF-34`).
- Modulo Clientes:
  - Catalogo interactivo de clases filtrado por especialidad del instructor y dia de la semana.
  - Validacion de cupo maximo, prevencion de reservaciones duplicadas y cancelacion de inscripciones.

================================================================================

## 2. Arquitectura y Tecnologias

| Componente        | Tecnologia Seleccionada                        | Justificacion Tecnica                                              |
|-------------------|------------------------------------------------|--------------------------------------------------------------------|
| Plataforma / Tipo | Aplicacion Web MVC                             | Acceso multiplataforma desde navegador sin instalacion local.      |
| Lenguaje Backend  | PHP 8.4+                                       | Soporte de tipado estricto y ejecucion estable.                   |
| Framework Web     | Laravel 11                                     | Enrutamiento estructurado, controladores claros y manejo de fechas.|
| SGBD              | MySQL 8.0                                      | Integridad relacional mediante llaves primarias y foraneas.        |
| Acceso a Datos    | Laravel Query Builder / DB Connection          | Consultas directas y controladas sobre la conexion `mysql`.        |
| Seguridad         | Illuminate\Support\Facades\Hash                | Almacenamiento seguro de contrasenas mediante hash y `Hash::check`.|
| Frontend UI       | HTML5, CSS3, Blade, Tailwind CSS               | Interfaz institucional en tonos azul marino (`#1a2b4c`) y naranja. |

================================================================================

## 3. Estructura de la Base de Datos

La base de datos `gym_activafit` organiza las entidades principales para clientes, membresias, clases, pagos, asistencias, personal y administracion:

+-------------------+       +-----------------------+       +---------------------+
|     Membresia     |       |        Cliente        |       |    Inscripcion_Clase|
+-------------------+       +-----------------------+       +---------------------+
| id_Membresia (PK) |<------| id_Cliente (PK)       |<------| id_Reserva (PK)     |
| nombre_plan       |       | nombre                |       | fecha_Reserva       |
| costo             |       | edad                  |       | estado              |
| duracion_dias     |       | numero                |       | id_Cliente (FK)     |
| descripcion       |       | id_Membresia (FK)     |       | id_Clase (FK)       |--+
+-------------------+       | password              |       +---------------------+  |
                            | fecha_vencimiento     |                                |
                            +-----------------------+                                |
                                                                                     |
+-------------------+       +-----------------------+                                |
|    Instructor     |       |         Clase         |                                |
+-------------------+       +-----------------------+                                |
| id_Instructor(PK) |<------| id_Clase (PK)         |<-------------------------------+
| nombre            |       | nombre                |
| especialidad      |       | cupo_maximo           |
| horarioLaboral    |       | horario               |
| password          |       | dias_semana           |
+-------------------+       | salon                 |
                            | id_Instructor (FK)    |
                            +-----------------------+

Otras tablas operativas utilizadas en el sistema:
- `Recepcionista` (`id_Recepcionista`, `nombre`, `turno`, `password`)
- `Administrador` (`id_Admin`, `nombre`, `correo`, `nivelPermisos`, `password`)
- `Pago` (`id_Pago`, `monto`, `fecha_Pago`, `concepto`, `id_Cliente`, `id_Recepcionista`)
- `Asistencia` (`id_Asistencia`, `id_Cliente`, `id_Clase`, `fecha_asistencia`, `hora_registro`, `estado_membresia`)
- `SolicitudCambio` (`idSolicitudCambio`, `id_Clase`, `id_Instructor`, `motivo`, `fecha`, `estado`)

================================================================================

## 4. Instalacion y Configuracion Local

Sigue estos pasos para desplegar el entorno local de desarrollo:

1. Clonar el repositorio:
   git clone https://github.com/tu-usuario/ActivaFit-Gym.git
   cd ActivaFit-Gym

2. Instalar dependencias del proyecto:
   composer install
   npm install && npm run build

3. Configurar variables de entorno:
   cp .env.example .env

   Configura los datos de conexion a MySQL en `.env`:
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=gym_activafit
   DB_USERNAME=root
   DB_PASSWORD=

4. Preparar columnas de contrasena y base de datos:
   Importa `database/gym_activafit.sql` en MySQL y asegurate de que las tablas `Cliente`, `Recepcionista`, `Instructor` y `Administrador` cuenten con la columna `password` (`VARCHAR(255)`).

5. Poblar contrasenas iniciales cifradas (si aplica):
   php artisan db:seed --class=CuentasPasswordSeeder

6. Limpiar cache de rutas y arrancar el servidor:
   php artisan route:clear
   php artisan serve

Accede en tu navegador a `http://127.0.0.1:8000`.

================================================================================

## 5. Zona Horaria y Control de Tiempo

- La operacion de fechas y horas en los modulos se estandariza a `GMT-6` (`America/Mexico_City`) mediante `Carbon`.
- Esto asegura que las fechas de registro, vencimientos, ventanas de 3 dias en pagos y registros de asistencia coincidan con la hora local del gimnasio.

================================================================================

## 6. Roles del Sistema y Politicas de Contrasenas

Todos los accesos se validan verificando la contrasena ingresada contra su hash almacenado en base de datos.

Politicas de contrasena por rol:
1. Cliente (`CLI-0001` a `CLI-0023`): solo numeros, minimo 10 caracteres.
2. Recepcionista (`REP-01` a `REP-03`): numeros, letras mayusculas y letras minusculas, minimo 10 caracteres.
3. Instructor (`INS-0001` a `INS-0020`): numeros y letras mayusculas unicamente, minimo 10 caracteres.
4. Administrador (`ADM-01` a `ADM-05`): numeros, letras mayusculas, letras minusculas y caracteres especiales (`!#$%&/*+-'?¿¡=`), minimo 12 caracteres.

Cuentas de referencia para pruebas:
- Cliente: `CLI-0001` (portal `/catalogo`)
- Recepcionista: `REP-01` (modulo `/recepcion`)
- Instructor: `INS-0001` (modulo `/instructor`)
- Administrador: `ADM-01` (modulo `/admin`)

================================================================================

## 7. Requisitos Funcionales y Reglas de Negocio

Requisitos Funcionales del Administrador implementados:
- RF-25: Registrar un tipo de membresia (`nombre_plan`, `costo`, `duracion_dias` e identificador consecutivo).
- RF-26: Modificar un tipo de membresia existente.
- RF-27: Registrar una clase con horario, dias, lugar (`salon`), capacidad (`cupo_maximo`) e instructor.
- RF-28: Modificar el horario (y dias) de una clase existente.
- RF-33: Consultar un reporte de asistencia por periodo (`fecha_inicio`, `fecha_fin` y filtro opcional de clase).
- RF-34: Consultar un reporte de ocupacion de clases (inscritos actuales, capacidad maxima, porcentaje de ocupacion y estado).

Jerarquia acumulativa de permisos del Administrador:
- Nivel Bajo: acceso a RF-25, RF-26, RF-33 y RF-34.
- Nivel Medio: hereda los permisos de Nivel Bajo y habilita RF-27.
- Nivel Alto: hereda los permisos de Nivel Bajo y Nivel Medio, y habilita RF-28.

Reglas de negocio relevantes:
- Cambio de membresia en Recepcion: modificar la membresia de un cliente lo deja pendiente de pago e incluye su cobro en la seccion de pagos atrasados con opcion de cambio de membresia y monto minimo automatico.
- Correccion y anulacion de pagos: disponible antes de 72 horas (3 dias) desde el pago y solo para membresias con duracion mayor a 3 dias. Anular un pago bloquea la cuenta del cliente.

================================================================================

## 8. Casos de Uso e Historial de Desarrollo

- [x] CU-00: Autenticacion unificada por rol, codigo y contrasena cifrada con hash.
- [x] CU-01: Portal de Cliente con filtrado de clases, inscripcion con control de cupo y bajas.
- [x] CU-02: Modulo de Recepcion con alta/edicion de clientes (incluyendo contrasena y cambio de membresia), pagos, asistencias y zona horaria `GMT-6`.
- [x] CU-03: Modulo de Instructor y gestion de solicitudes de cambio.
- [x] CU-04: Modulo de Administracion con RF-25, RF-26, RF-27, RF-28, RF-33 y RF-34 bajo jerarquia acumulativa de permisos.

--------------------------------------------------------------------------------
(c) 2026 ActivaFit Team - Todos los derechos reservados.