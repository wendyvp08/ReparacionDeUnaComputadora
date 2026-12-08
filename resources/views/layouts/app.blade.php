
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('titulo') | Reparación de una Computadora</title>

    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>

    @include('include.header')

    @include('include.navbar')

    @include('include.content')

    @include('include.footer')

</body>
</html>
