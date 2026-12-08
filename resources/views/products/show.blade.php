<div>
    <!-- If you do not have a consistent goal in life, you can not live it in a consistent way. - Marcus Aurelius -->
</div>
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="{{ $product->description }}">
        <title>{{ $product->title }} | Mitra Inovasi Unggul</title>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="m-0 font-sans text-slate-700 antialiased">
        <x-navbar active="product" />
        <main class="mx-auto min-h-[50vh] max-w-6xl px-5 py-14 sm:px-8 sm:py-20">
            <a class="font-semibold text-blue-700 underline" href="{{ route('product') }}">← Semua produk</a>
            <article class="mt-7 grid gap-8 md:grid-cols-2 md:items-start">
                <div>
                    <p class="text-sm font-bold text-sky-700">Solusi MIU</p>
                    <h1 class="mt-2 text-3xl font-bold text-[#103e7d] sm:text-4xl">{{ $product->title }}</h1>
                    <p class="mt-5 text-lg leading-relaxed">{{ $product->description }}</p>
                    @if ($product->details)
                        <div class="mt-6 whitespace-pre-line leading-relaxed text-slate-600">{{ $product->details }}</div>
                    @endif
                    <a class="mt-7 inline-flex rounded-lg bg-blue-700 px-5 py-3 font-semibold text-white" href="{{ route('contact') }}">Konsultasikan kebutuhan Anda</a>
                </div>
                @if ($product->image_path)
                    <img class="w-full rounded-2xl border border-slate-200 object-cover shadow-sm" src="{{ asset($product->image_path) }}" alt="Tampilan {{ $product->title }}" loading="lazy">
                @endif
            </article>
        </main>
        <x-footer />
        <x-floating-contact />
    </body>
</html>
