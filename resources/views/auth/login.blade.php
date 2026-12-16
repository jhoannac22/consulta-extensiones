<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Ingreso</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-surface text-slate-900 antialiased">
        <main class="mx-auto flex min-h-screen max-w-md flex-col justify-center px-4">
            <span class="mx-auto flex size-12 items-center justify-center rounded-2xl bg-brand text-white shadow-sm" aria-hidden="true">
                <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
            </span>
            <h1 class="mt-5 text-center text-2xl font-semibold tracking-tight text-ink">Ingreso de administración</h1>
            <p class="mt-2 text-center text-sm leading-relaxed text-slate-600">Use su usuario de Active Directory o el correo de su cuenta institucional.</p>
            @if (session('status'))
                <p class="mt-4 rounded-xl bg-emerald-50 px-4 py-3 text-sm text-emerald-900">{{ session('status') }}</p>
            @endif
            <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4 rounded-2xl border border-slate-200/80 bg-white p-6 shadow-card">
                @csrf
                <label class="block text-sm font-medium">Usuario o correo
                    <input name="username" value="{{ old('username') }}" required autofocus class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-brand focus:ring-4 focus:ring-brand/10">
                </label>
                @error('username') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
                <label class="block text-sm font-medium">Contraseña
                    <input name="password" type="password" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-brand focus:ring-4 focus:ring-brand/10">
                </label>
                <button type="submit" class="w-full rounded-lg bg-brand px-4 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-brand-dark">Entrar</button>
                <a href="{{ route('password.request') }}" class="block text-center text-sm text-brand">Olvidé mi contraseña</a>
            </form>
            <a href="{{ route('directory') }}" class="mt-4 text-center text-sm text-slate-600 hover:text-brand">Volver al directorio</a>
        </main>
    </body>
</html>
