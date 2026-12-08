<div>
    <!-- We must ship. - Taylor Otwell -->
</div>
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Login | Mitra Inovasi Unggul</title>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="m-0 bg-slate-50 font-sans text-slate-700 antialiased">
        <x-navbar />
        <main class="mx-auto my-12 w-full max-w-lg rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:my-16 sm:p-9">
            <p class="text-sm font-bold text-sky-700">Akun MIU</p>
            <h1 class="mt-2 text-3xl font-bold text-slate-900">Masuk</h1>
            <p class="mt-2 text-sm text-slate-600">Masuk untuk mengirim testimoni atau mengelola konten jika Anda admin.</p>
            @if ($errors->any())
                <p class="mt-5 rounded-lg bg-red-50 p-3 text-sm text-red-700" role="alert">{{ $errors->first('auth') ?: $errors->first('email') ?: $errors->first('password') }}</p>
            @endif
            <form action="{{ route('login.submit') }}" method="POST" class="mt-6 grid gap-4">
                @csrf
                <label class="grid gap-1 text-sm font-medium" for="login-email">
                    Email
                    <input id="login-email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required class="rounded-lg border border-slate-300 px-3 py-2.5">
                    @error('email')<span class="text-red-700">{{ $message }}</span>@enderror
                </label>
                <label class="grid gap-1 text-sm font-medium" for="login-password">
                    Password
                    <input id="login-password" name="password" type="password" autocomplete="current-password" required class="rounded-lg border border-slate-300 px-3 py-2.5">
                </label>
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
                <button class="rounded-lg bg-blue-700 px-4 py-3 font-semibold text-white hover:bg-blue-800" type="submit">Masuk</button>
            </form>
            <p class="mt-5 text-sm">Belum punya akun? <a class="font-semibold text-blue-700 underline" href="{{ route('register') }}">Daftar</a></p>
        </main>
        <x-footer />
        <x-floating-contact />
    </body>
</html>
