<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Sin permiso</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-100 text-slate-900 antialiased">
        <main class="mx-auto flex min-h-screen max-w-lg flex-col justify-center px-4">
            <h1 class="text-2xl font-semibold text-ink">No tiene permiso para esta sección</h1>
            <p class="mt-2 text-sm text-slate-600">Su rol no incluye el acceso solicitado.</p>
            <a href="{{ route('admin.home') }}" class="mt-6 text-sm font-medium text-brand">Volver a administración</a>
        </main>
    </body>
</html>
