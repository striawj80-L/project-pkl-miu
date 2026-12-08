<div>
    <!-- I have not failed. I've just found 10,000 ways that won't work. - Thomas Edison -->
</div>
@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
    <h1 class="text-3xl font-bold text-slate-900">Dashboard Admin</h1>
    <p class="mt-2 text-slate-600">Kelola konten yang tampil di website MIU.</p>
    <div class="mt-8 grid gap-5 md:grid-cols-3">
        <a class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm" href="{{ route('admin.products.index') }}">
            <p class="text-sm text-slate-500">Produk</p><p class="mt-2 text-3xl font-bold">{{ $productCount }}</p>
        </a>
        <a class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm" href="{{ route('admin.blog.index') }}">
            <p class="text-sm text-slate-500">Artikel blog</p><p class="mt-2 text-3xl font-bold">{{ $blogPostCount }}</p>
        </a>
        <a class="rounded-xl border border-amber-200 bg-amber-50 p-6 shadow-sm" href="{{ route('admin.testimonials.index') }}">
            <p class="text-sm text-amber-800">Testimoni menunggu moderasi</p><p class="mt-2 text-3xl font-bold">{{ $pendingTestimonialCount }}</p>
        </a>
    </div>
@endsection
