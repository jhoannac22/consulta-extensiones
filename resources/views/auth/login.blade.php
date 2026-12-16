<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Ingreso</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-100 text-slate-900 antialiased">
        <main class="mx-auto flex min-h-screen max-w-md flex-col justify-center px-4">
            <h1 class="text-2xl font-semibold text-ink">Ingreso de administración</h1>
            <p class="mt-2 text-sm text-slate-600">Use su usuario de Active Directory o el correo de su cuenta institucional.</p>
            @if (session('status'))
                <p class="mt-4 rounded-xl bg-emerald-50 px-4 py-3 text-sm text-emerald-900">{{ session('status') }}</p>
            @endif
            <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4 rounded-2xl border border-slate-200 bg-white p-5">
                @csrf
                <label class="block text-sm font-medium">Usuario o correo
                    <input name="username" value="{{ old('username') }}" required autofocus class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-brand focus:ring-2 focus:ring-brand/30">
                </label>
                @error('username') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
                <label class="block text-sm font-medium">Contraseña
                    <input name="password" type="password" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-brand focus:ring-2 focus:ring-brand/30">
                </label>
                <button type="submit" class="w-full rounded-lg bg-brand px-4 py-2 text-sm font-medium text-white">Entrar</button>
                <a href="{{ route('password.request') }}" class="block text-center text-sm text-brand">Olvidé mi contraseña</a>
            </form>
            <a href="{{ route('directory') }}" class="mt-4 text-center text-sm text-slate-600">Volver al directorio</a>
        </main>
    </body>
</html>
