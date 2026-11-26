<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title') | Agenda</title>
        <link rel="stylesheet" href="{{ asset('css/agenda.css') }}">
    </head>
    <body>
        <header class="site-header">
            <div class="container header-content">
                <a class="brand" href="{{ route('agenda') }}">Agenda</a>
                <span class="header-label">Tu espacio de organización</span>
            </div>
        </header>

        <main class="container">
            @yield('content')
        </main>
    </body>
</html>
