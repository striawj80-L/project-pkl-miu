<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'Admin') | MIU</title>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-50 font-sans text-slate-800">
        <header class="border-b border-slate-200 bg-white">
            <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-5 py-4">
                <a class="font-bold text-blue-900" href="{{ route('admin.dashboard') }}">Admin MIU</a>
                <nav class="flex flex-wrap items-center gap-4 text-sm">
                    <a href="{{ route('admin.products.index') }}">Produk</a>
                    <a href="{{ route('admin.blog.index') }}">Blog</a>
                    <a href="{{ route('admin.testimonials.index') }}">Testimoni</a>
                    <a href="{{ route('home') }}">Lihat website</a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="font-semibold text-blue-700" type="submit">Logout</button>
                    </form>
                </nav>
            </div>
        </header>
        <main class="mx-auto max-w-7xl px-5 py-8">
            @if (session('status'))
                <p class="mb-6 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800" role="status">{{ session('status') }}</p>
            @endif
            @if ($errors->any())
                <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
                    <p class="font-semibold">Periksa kembali data yang dimasukkan.</p>
                    <ul class="mt-2 list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
            @yield('content')
        </main>
    </body>
</html>
