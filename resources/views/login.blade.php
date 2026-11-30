<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>¡Bienvenido! - ActivaFit</title>
    <!-- Ruta protegida para los estilos en la carpeta public/css -->
    <link rel="stylesheet" href="{{ asset('css/estilos1.css') }}">
</head>
<body>
    <section class="cuadInfo">
        <div class="titulo">
            <h1> ¡Bienvenido a ActivaFit! </h1> Por favor, ingrese sus datos para continuar
        </div>

        @if($errors->any())
            <div style="background: #fce8e6; color: #c5221f; padding: 10px 14px; border-radius: 6px; margin-bottom: 14px; font-weight: bold; font-size: 13px;">
                ⚠️ {{ $errors->first() }}
            </div>
        @endif
        
        <!-- El formulario apunta a la ruta de validación por POST -->
        <form action="{{ route('login.verificar') }}" method="POST">
            @csrf <!-- Token de seguridad obligatorio en Laravel para formularios POST -->
            
            <div class="cuestionario">
                <div> 
                    <label for="idSelUsuario"> Seleccione el tipo de usuario </label>
                    <select name="tipo_usuario" id="idSelUsuario">
                        <option value="Cliente" {{ old('tipo_usuario') == 'Cliente' ? 'selected' : '' }}> Cliente </option>
                        <option value="Recepcionista" {{ old('tipo_usuario') == 'Recepcionista' ? 'selected' : '' }}> Recepcionista </option>
                        <option value="Instructor" {{ old('tipo_usuario') == 'Instructor' ? 'selected' : '' }}> Instructor </option>
                        <option value="Admin" {{ old('tipo_usuario') == 'Admin' ? 'selected' : '' }}> Administrador </option>
                    </select> 
                </div> <br>
                
                <div> 
                    <label for="idCodigo"> Coloque su código: </label>
                    <input type="text" name="codigo" id="idCodigo" value="{{ old('codigo') }}" required> 
                </div> <br>

                <div>
                    <label for="idPassword"> Coloque su contraseña: </label>
                    <input type="password" name="password" id="idPassword" required>
                </div> <br>
            </div>

            <div class="empezar">
                <button type="submit" class="Boton">Iniciar</button>
            </div>
        </form>
    </section>
</body>
</html>