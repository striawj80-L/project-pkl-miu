<div>
    <!-- Live as if you were to die tomorrow. Learn as if you were to live forever. - Mahatma Gandhi -->
</div>
@extends('admin.layout')

@section('title', $product->exists ? 'Edit Produk' : 'Tambah Produk')

@section('content')
    <a class="text-sm font-semibold text-blue-700 underline" href="{{ route('admin.products.index') }}">← Kembali ke produk</a>
    <h1 class="mt-4 text-3xl font-bold text-slate-900">{{ $product->exists ? 'Edit Produk' : 'Tambah Produk' }}</h1>
    <form action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" method="POST" class="mt-6 grid max-w-3xl gap-5 rounded-xl border border-slate-200 bg-white p-6">
        @csrf
        @if ($product->exists) @method('PUT') @endif
        <label class="grid gap-1 text-sm font-medium">Nama produk
            <input name="title" value="{{ old('title', $product->title) }}" required maxlength="150" class="rounded-lg border border-slate-300 px-3 py-2.5">
        </label>
        <label class="grid gap-1 text-sm font-medium">Slug URL (huruf kecil, angka, dan tanda hubung)
            <input name="slug" value="{{ old('slug', $product->slug) }}" required maxlength="255" pattern="[A-Za-z0-9_-]+" class="rounded-lg border border-slate-300 px-3 py-2.5">
        </label>
        <label class="grid gap-1 text-sm font-medium">Deskripsi singkat
            <textarea name="description" rows="3" required maxlength="1000" class="rounded-lg border border-slate-300 px-3 py-2.5">{{ old('description', $product->description) }}</textarea>
        </label>
        <label class="grid gap-1 text-sm font-medium">Detail produk (opsional)
            <textarea name="details" rows="7" maxlength="10000" class="rounded-lg border border-slate-300 px-3 py-2.5">{{ old('details', $product->details) }}</textarea>
        </label>
        <label class="grid gap-1 text-sm font-medium">Path gambar di folder public (opsional)
            <input name="image_path" value="{{ old('image_path', $product->image_path) }}" maxlength="255" placeholder="images/nama-gambar.png" class="rounded-lg border border-slate-300 px-3 py-2.5">
        </label>
        <label class="grid gap-1 text-sm font-medium">Urutan tampil
            <input name="sort_order" type="number" min="0" value="{{ old('sort_order', $product->sort_order ?? 0) }}" class="rounded-lg border border-slate-300 px-3 py-2.5">
        </label>
        <input type="hidden" name="is_published" value="0">
        <label class="flex items-center gap-2 text-sm font-medium"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $product->exists ? $product->is_published : true))> Tampilkan di website</label>
        <button class="w-fit rounded-lg bg-blue-700 px-5 py-3 font-semibold text-white" type="submit">Simpan produk</button>
    </form>
@endsection
