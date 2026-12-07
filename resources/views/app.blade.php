<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HICE Software Solutions - Panel</title>
    <link rel="stylesheet" href="{{ asset('css/product.css') }}">
    <link rel="stylesheet" href="{{ asset('css/user.css') }}">
    <style>
        nav { background: #333; padding: 1rem; }
        nav a { color: white; margin-right: 15px; text-decoration: none; }
        .container { padding: 20px; }
    </style>
</head>
<body>

    <nav>
        <a href="{{ route('productos.create') }}">Registro de Producto</a>
        <a href="{{ route('usuarios.create') }}">Registro de Usuario</a>
    </nav>

    <div class="container">
        @yield('Content')
    </div>

</body>
</html>