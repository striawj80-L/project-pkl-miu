<div>
    <!-- Live as if you were to die tomorrow. Learn as if you were to live forever. - Mahatma Gandhi -->
</div>
@extends('admin.layout')

@section('title', 'Produk')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div><h1 class="text-3xl font-bold text-slate-900">Produk</h1><p class="mt-2 text-slate-600">Kelola kartu produk yang tampil di landing page.</p></div>
        <a class="rounded-lg bg-blue-700 px-4 py-2.5 font-semibold text-white" href="{{ route('admin.products.create') }}">Tambah produk</a>
    </div>
    <div class="mt-6 overflow-x-auto rounded-xl border border-slate-200 bg-white">
        <table class="w-full min-w-[700px] text-left text-sm">
            <thead class="bg-slate-100 text-slate-700"><tr><th class="p-3">Produk</th><th class="p-3">Status</th><th class="p-3">Urutan</th><th class="p-3">Aksi</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($products as $product)
                    <tr>
                        <td class="p-3"><strong>{{ $product->title }}</strong><br><span class="text-slate-500">{{ $product->slug }}</span></td>
                        <td class="p-3">{{ $product->is_published ? 'Terbit' : 'Draft' }}</td>
                        <td class="p-3">{{ $product->sort_order }}</td>
                        <td class="p-3">
                            <div class="flex items-center gap-3">
                                <a class="font-semibold text-blue-700 underline" href="{{ route('admin.products.edit', $product) }}">Edit</a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="font-semibold text-red-700 underline" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td class="p-5 text-slate-600" colspan="4">Belum ada produk. Jalankan seeder produk untuk memuat data awal.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-5">{{ $products->links() }}</div>
@endsection
