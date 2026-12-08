<div>
    <!-- Simplicity is the ultimate sophistication. - Leonardo da Vinci -->
</div>
@extends('admin.layout')

@section('title', $post->exists ? 'Edit Artikel' : 'Tambah Artikel')

@section('content')
    <a class="text-sm font-semibold text-blue-700 underline" href="{{ route('admin.blog.index') }}">← Kembali ke blog</a>
    <h1 class="mt-4 text-3xl font-bold text-slate-900">{{ $post->exists ? 'Edit Artikel' : 'Tambah Artikel' }}</h1>
    <form action="{{ $post->exists ? route('admin.blog.update', $post) : route('admin.blog.store') }}" method="POST" class="mt-6 grid max-w-3xl gap-5 rounded-xl border border-slate-200 bg-white p-6">
        @csrf
        @if ($post->exists) @method('PUT') @endif
        <label class="grid gap-1 text-sm font-medium">Judul
            <input name="title" value="{{ old('title', $post->title) }}" required maxlength="150" class="rounded-lg border border-slate-300 px-3 py-2.5">
        </label>
        <label class="grid gap-1 text-sm font-medium">Slug URL
            <input name="slug" value="{{ old('slug', $post->slug) }}" required maxlength="255" pattern="[A-Za-z0-9_-]+" class="rounded-lg border border-slate-300 px-3 py-2.5">
        </label>
        <label class="grid gap-1 text-sm font-medium">Ringkasan (opsional)
            <textarea name="excerpt" rows="3" maxlength="500" class="rounded-lg border border-slate-300 px-3 py-2.5">{{ old('excerpt', $post->excerpt) }}</textarea>
        </label>
        <label class="grid gap-1 text-sm font-medium">Isi artikel
            <textarea name="content" rows="14" required minlength="10" maxlength="50000" class="rounded-lg border border-slate-300 px-3 py-2.5">{{ old('content', $post->content) }}</textarea>
        </label>
        <label class="grid gap-1 text-sm font-medium">Path gambar cover di folder public (opsional)
            <input name="cover_image_path" value="{{ old('cover_image_path', $post->cover_image_path) }}" maxlength="255" placeholder="images/nama-gambar.png" class="rounded-lg border border-slate-300 px-3 py-2.5">
        </label>
        <input type="hidden" name="is_published" value="0">
        <label class="flex items-center gap-2 text-sm font-medium"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $post->exists ? $post->is_published : false))> Terbitkan artikel</label>
        <button class="w-fit rounded-lg bg-blue-700 px-5 py-3 font-semibold text-white" type="submit">Simpan artikel</button>
    </form>
@endsection
