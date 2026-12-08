<div>
    <!-- Let all your things have their places; let each part of your business have its time. - Benjamin Franklin -->
</div>
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Artikel dan wawasan digital dari Mitra Inovasi Unggul.">
        <title>Blog | Mitra Inovasi Unggul</title>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="m-0 bg-slate-50 font-sans text-slate-700 antialiased">
        <x-navbar />
        <main class="mx-auto min-h-[55vh] max-w-6xl px-5 py-14 sm:px-8 sm:py-20">
            <p class="text-sm font-bold text-sky-700">Wawasan MIU</p>
            <h1 class="mt-2 text-3xl font-bold text-[#103e7d] sm:text-4xl">Blog</h1>
            <p class="mt-3 max-w-2xl text-slate-600">Bacaan seputar digitalisasi, teknologi, dan proses bisnis.</p>
            <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($posts as $post)
                    <article class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                        @if ($post->cover_image_path)
                            <img class="h-48 w-full object-cover" src="{{ asset($post->cover_image_path) }}" alt="" loading="lazy">
                        @endif
                        <div class="p-5">
                            <p class="text-xs text-slate-500">{{ $post->created_at->format('d M Y') }} · {{ $post->author?->name ?? 'MIU' }}</p>
                            <h2 class="mt-2 text-xl font-bold text-slate-900">{{ $post->title }}</h2>
                            @if ($post->excerpt)<p class="mt-2 line-clamp-3 text-sm leading-relaxed text-slate-600">{{ $post->excerpt }}</p>@endif
                            <a class="mt-4 inline-block font-semibold text-blue-700 underline" href="{{ route('blog.show', $post->slug) }}">Baca artikel</a>
                        </div>
                    </article>
                @empty
                    <p class="rounded-xl border border-slate-200 bg-white p-6 text-slate-600 sm:col-span-2 lg:col-span-3">Belum ada artikel yang diterbitkan.</p>
                @endforelse
            </div>
            <div class="mt-8">{{ $posts->links() }}</div>
        </main>
        <x-footer />
        <x-floating-contact />
    </body>
</html>
