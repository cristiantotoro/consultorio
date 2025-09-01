<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso - Consultorio Dental</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #e0f7fa 0%, #bbdefb 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.85);
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        }
        .dental-pattern {
            background-image: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M20,30 Q30,20 40,30 T60,30 T80,30 T100,30 T100,50 T80,50 T60,50 T40,50 T20,50 T0,50 T0,30 Z' fill='%23e3f2fd' fill-opacity='0.3'/%3E%3C/svg%3E");
            background-size: 300px;
        }
        .btn-primary {
            background: linear-gradient(135deg, #1976d2 0%, #0d47a1 100%);
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #1565c0 0%, #082c61 100%);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(13, 71, 161, 0.3);
        }
        .input-field {
            transition: all 0.3s ease;
            border: 1px solid #e3f2fd;
        }
        .input-field:focus {
            border-color: #1976d2;
            box-shadow: 0 0 0 3px rgba(25, 118, 210, 0.2);
        }
        .tooth-icon {
            color: #29b6f6;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .footer-link {
            color: #5c6bc0;
            transition: color 0.3s ease;
        }
        .footer-link:hover {
            color: #3949ab;
        }
    </style>
</head>
<body class="dental-pattern">
    <div class="container mx-auto px-4 py-8">
        <div class="card w-full max-w-md mx-auto">
            <!-- Encabezado con logo -->
            <div class="bg-blue-50 py-6 px-6 text-center border-b border-blue-100">
                <div class="flex justify-center mb-4">
                    <div class="w-16 h-16 rounded-full bg-white flex items-center justify-center shadow-md">
                        <i class="fas fa-tooth tooth-icon text-3xl"></i>
                    </div>
                </div>
                <h1 class="text-2xl font-bold text-gray-800">Consultorio Dental H & L</h1>
                <p class="text-gray-600 mt-1">Sistema de gestión de pacientes</p>
            </div>

            <!-- Formulario -->
            <form method="POST" action="{{ route('login') }}" class="px-8 pt-8 pb-2">
                @csrf
                
                <!-- Campo de email -->
                <div class="mb-6">
                    <label for="email" class="block text-gray-700 text-sm font-medium mb-2">
                        <i class="fas fa-envelope text-blue-500 mr-2"></i>Correo electrónico
                    </label>
                    <div class="relative">
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            required 
                            autofocus
                            class="input-field w-full py-3 px-4 pr-10 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="correo@ejemplo.com">
                        <div class="absolute right-3 top-3 text-gray-400">
                            <i class="fas fa-user-md"></i>
                        </div>
                    </div>
                </div>

                <!-- Campo de contraseña -->
                <div class="mb-6">
                    <label for="password" class="block text-gray-700 text-sm font-medium mb-2">
                        <i class="fas fa-lock text-blue-500 mr-2"></i>Contraseña
                    </label>
                    <div class="relative">
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            required
                            class="input-field w-full py-3 px-4 pr-10 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="Ingresa tu contraseña">
                        <div class="absolute right-3 top-3 text-gray-400">
                            <i class="fas fa-key"></i>
                        </div>
                    </div>
                </div>

                <!-- Recordar contraseña -->
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center">
                        <input 
                            type="checkbox" 
                            id="remember"
                            name="remember" 
                            class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label for="remember" class="ml-2 block text-sm text-gray-700">
                            Recordar sesión
                        </label>
                    </div>
                    
                    <a href="#" class="text-sm text-blue-600 hover:text-blue-800 transition-colors">
                        ¿Olvidaste tu contraseña?
                    </a>
                </div>

                <!-- Botón de envío -->
                <div class="mb-6">
                    <button type="submit" class="btn-primary w-full py-3 px-4 rounded-lg text-white font-semibold shadow-md">
                        <i class="fas fa-sign-in-alt mr-2"></i>Ingresar al sistema
                    </button>
                </div>
            </form>

          

    

    <script>
        // Efecto de enfoque en los campos de entrada
        document.querySelectorAll('.input-field').forEach(input => {
            input.addEventListener('focus', () => {
                input.parentElement.classList.add('ring-2', 'ring-blue-500', 'rounded-lg');
            });
            
            input.addEventListener('blur', () => {
                input.parentElement.classList.remove('ring-2', 'ring-blue-500', 'rounded-lg');
            });
        });

        // Mostrar notificación después de 2 segundos
        setTimeout(() => {
            document.getElementById('notification').classList.remove('hidden');
        }, 2000);
    </script>
</body>
</html>