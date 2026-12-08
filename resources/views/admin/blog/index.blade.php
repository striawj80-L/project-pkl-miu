<div>
    <!-- Let all your things have their places; let each part of your business have its time. - Benjamin Franklin -->
</div>
@extends('admin.layout')

@section('title', 'Blog')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div><h1 class="text-3xl font-bold text-slate-900">Artikel Blog</h1><p class="mt-2 text-slate-600">Kelola artikel publik dan draft.</p></div>
        <a class="rounded-lg bg-blue-700 px-4 py-2.5 font-semibold text-white" href="{{ route('admin.blog.create') }}">Tambah artikel</a>
    </div>
    <div class="mt-6 overflow-x-auto rounded-xl border border-slate-200 bg-white">
        <table class="w-full min-w-[760px] text-left text-sm">
            <thead class="bg-slate-100 text-slate-700"><tr><th class="p-3">Artikel</th><th class="p-3">Penulis</th><th class="p-3">Status</th><th class="p-3">Aksi</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($posts as $post)
                    <tr>
                        <td class="p-3"><strong>{{ $post->title }}</strong><br><span class="text-slate-500">{{ $post->slug }}</span></td>
                        <td class="p-3">{{ $post->author?->name ?? 'Penulis sebelumnya' }}</td>
                        <td class="p-3">{{ $post->is_published ? 'Terbit' : 'Draft' }}</td>
                        <td class="p-3">
                            <div class="flex items-center gap-3">
                                <a class="font-semibold text-blue-700 underline" href="{{ route('admin.blog.edit', $post) }}">Edit</a>
                                <form action="{{ route('admin.blog.destroy', $post) }}" method="POST" onsubmit="return confirm('Hapus artikel ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="font-semibold text-red-700 underline" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td class="p-5 text-slate-600" colspan="4">Belum ada artikel.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-5">{{ $posts->links() }}</div>
@endsection
