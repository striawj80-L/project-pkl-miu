<div>
    <!-- Nothing in life is to be feared, it is only to be understood. Now is the time to understand more, so that we may fear less. - Maria Skłodowska-Curie -->
</div>
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Daftar | Mitra Inovasi Unggul</title>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="m-0 bg-slate-50 font-sans text-slate-700 antialiased">
        <x-navbar />
        <main class="mx-auto my-12 w-full max-w-lg rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:my-16 sm:p-9">
            <p class="text-sm font-bold text-sky-700">Akun MIU</p>
            <h1 class="mt-2 text-3xl font-bold text-slate-900">Buat akun</h1>
            <p class="mt-2 text-sm text-slate-600">Akun pengguna dapat mengirim testimoni. Hak admin hanya dapat diberikan pengelola.</p>
            @if (session('status'))
                <p class="mt-5 rounded-lg bg-green-50 p-3 text-sm text-green-800" role="status">{{ session('status') }}</p>
            @endif
            <form action="{{ route('register.submit') }}" method="POST" class="mt-6 grid gap-4">
                @csrf
                <label class="grid gap-1 text-sm font-medium" for="register-name">
                    Nama
                    <input id="register-name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required maxlength="120" class="rounded-lg border border-slate-300 px-3 py-2.5">
                    @error('name')<span class="text-red-700">{{ $message }}</span>@enderror
                </label>
                <label class="grid gap-1 text-sm font-medium" for="register-email">
                    Email
                    <input id="register-email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required class="rounded-lg border border-slate-300 px-3 py-2.5">
                    @error('email')<span class="text-red-700">{{ $message }}</span>@enderror
                </label>
                <label class="grid gap-1 text-sm font-medium" for="register-password">
                    Password
                    <input id="register-password" name="password" type="password" autocomplete="new-password" minlength="8" required class="rounded-lg border border-slate-300 px-3 py-2.5">
                    @error('password')<span class="text-red-700">{{ $message }}</span>@enderror
                </label>
                <label class="grid gap-1 text-sm font-medium" for="register-password-confirmation">
                    Konfirmasi password
                    <input id="register-password-confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" required class="rounded-lg border border-slate-300 px-3 py-2.5">
                </label>
                <button class="rounded-lg bg-blue-700 px-4 py-3 font-semibold text-white hover:bg-blue-800" type="submit">Daftar</button>
            </form>
            <p class="mt-5 text-sm">Sudah punya akun? <a class="font-semibold text-blue-700 underline" href="{{ route('login') }}">Masuk</a></p>
        </main>
        <x-footer />
        <x-floating-contact />
    </body>
</html>
