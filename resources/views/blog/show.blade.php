<div>
    <!-- Because you are alive, everything is possible. - Thich Nhat Hanh -->
</div>
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="{{ $post->excerpt ?: $post->title }}">
        <title>{{ $post->title }} | Blog MIU</title>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="m-0 bg-slate-50 font-sans text-slate-700 antialiased">
        <x-navbar />
        <main class="mx-auto min-h-[55vh] max-w-3xl px-5 py-14 sm:px-8 sm:py-20">
            <a class="font-semibold text-blue-700 underline" href="{{ route('blog.index') }}">← Kembali ke blog</a>
            <article class="mt-7 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-10">
                <p class="text-sm text-slate-500">{{ $post->created_at->format('d M Y') }} · {{ $post->author?->name ?? 'MIU' }}</p>
                <h1 class="mt-3 text-3xl font-bold text-[#103e7d] sm:text-4xl">{{ $post->title }}</h1>
                @if ($post->cover_image_path)
                    <img class="mt-7 max-h-[28rem] w-full rounded-xl object-cover" src="{{ asset($post->cover_image_path) }}" alt="" loading="lazy">
                @endif
                @if ($post->excerpt)<p class="mt-6 text-lg font-medium text-slate-600">{{ $post->excerpt }}</p>@endif
                <div class="mt-7 whitespace-pre-line leading-8 text-slate-700">{{ $post->content }}</div>
            </article>
        </main>
        <x-footer />
        <x-floating-contact />
    </body>
</html>
