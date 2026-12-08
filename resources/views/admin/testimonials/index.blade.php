<div>
    <!-- The whole future lies in uncertainty: live immediately. - Seneca -->
</div>
@extends('admin.layout')

@section('title', 'Testimoni')

@section('content')
    <h1 class="text-3xl font-bold text-slate-900">Moderasi Testimoni</h1>
    <p class="mt-2 text-slate-600">Hanya testimoni yang disetujui akan tampil di halaman produk.</p>
    <div class="mt-6 grid gap-4">
        @forelse ($testimonials as $testimonial)
            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div><h2 class="font-bold">{{ $testimonial->author->name }} <span class="font-normal text-slate-500">({{ $testimonial->author->email }})</span></h2>
                        <p class="text-sm text-slate-600">{{ $testimonial->product?->title ?? 'Umum' }} · {{ $testimonial->company ?: 'Perusahaan tidak dicantumkan' }} · {{ $testimonial->rating }}/5</p>
                    </div>
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-sm">{{ ucfirst($testimonial->status) }}</span>
                </div>
                <p class="mt-4 whitespace-pre-line">{{ $testimonial->content }}</p>
                <div class="mt-4 flex flex-wrap gap-3">
                    @if ($testimonial->status !== 'approved')
                        <form action="{{ route('admin.testimonials.update', $testimonial) }}" method="POST">
                            @csrf @method('PATCH')<input type="hidden" name="status" value="approved">
                            <button class="rounded-lg bg-green-700 px-3 py-2 text-sm font-semibold text-white" type="submit">Setujui</button>
                        </form>
                    @endif
                    @if ($testimonial->status !== 'rejected')
                        <form action="{{ route('admin.testimonials.update', $testimonial) }}" method="POST">
                            @csrf @method('PATCH')<input type="hidden" name="status" value="rejected">
                            <button class="rounded-lg bg-amber-600 px-3 py-2 text-sm font-semibold text-white" type="submit">Tolak</button>
                        </form>
                    @endif
                    <form action="{{ route('admin.testimonials.destroy', $testimonial) }}" method="POST" onsubmit="return confirm('Hapus testimoni ini?')">
                        @csrf @method('DELETE')
                        <button class="rounded-lg border border-red-300 px-3 py-2 text-sm font-semibold text-red-700" type="submit">Hapus</button>
                    </form>
                </div>
            </article>
        @empty
            <p class="rounded-xl border border-slate-200 bg-white p-6 text-slate-600">Belum ada testimoni yang dikirim.</p>
        @endforelse
    </div>
    <div class="mt-5">{{ $testimonials->links() }}</div>
@endsection
