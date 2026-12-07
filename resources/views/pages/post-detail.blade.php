@extends('layouts.app')

@section('title', $post->title . ' — ' . ($prodiProfile->prodi_name ?? 'S1 Pendidikan Matematika') . ' UCIC')

@section('content')
    <section class="bg-[#0F2C59] text-white py-12 border-b-4 border-[#F59E0B]">
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10">
            <div class="flex flex-wrap items-center gap-2 text-xs mb-4">
                <a href="{{ route('home') }}" class="text-blue-200 hover:text-[#F59E0B] transition">Beranda</a>
                <span class="text-blue-400">/</span>
                <span class="px-2.5 py-0.5 rounded-full bg-[#F59E0B] text-[#0F2C59] font-bold uppercase">
                    {{ str_replace('_', ' ', $post->type) }}
                </span>
                @if($post->status_label)
                    <span class="px-2.5 py-0.5 rounded-full bg-white/15 text-white font-semibold">
                        {{ $post->status_label }}
                    </span>
                @endif
            </div>

            <h1 class="text-2xl sm:text-4xl font-extrabold leading-tight max-w-4xl">
                {{ $post->title }}
            </h1>

            <div class="mt-4 flex flex-wrap items-center gap-4 text-xs text-blue-100">
                <span>Dipublikasikan: {{ $post->event_date ? $post->event_date->translatedFormat('d F Y') : $post->created_at->translatedFormat('d F Y') }}</span>
                <span>•</span>
                <span>{{ $prodiProfile->prodi_name ?? 'S1 Pendidikan Matematika' }} UCIC</span>
            </div>
        </div>
    </section>

    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <article class="lg:col-span-8 bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                @if($post->thumbnail)
                    <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="{{ $post->title }}" class="w-full max-h-[460px] object-cover border-b border-slate-200/80">
                @endif

                <div class="p-6 sm:p-8">
                    @if($post->excerpt)
                        <p class="text-base font-semibold text-[#0F2C59] leading-relaxed pb-5 mb-6 border-b border-slate-200/80">
                            {{ $post->excerpt }}
                        </p>
                    @endif

                    <div class="prose prose-slate max-w-none text-sm sm:text-base leading-relaxed text-slate-700 space-y-4">
                        {!! $post->content !!}
                    </div>

                    <div class="mt-8 pt-6 border-t border-slate-200/80 flex items-center justify-between">
                        <a href="{{ url()->previous() === url()->current() ? route('home') : url()->previous() }}"
                           class="inline-flex items-center gap-2 text-xs font-bold text-[#0F2C59] hover:text-[#F59E0B] transition">
                            ← Kembali
                        </a>
                        <a href="{{ route('kontak') }}#pmb"
                           class="px-4 py-2 rounded-lg bg-[#0F2C59] text-white text-xs font-bold hover:bg-[#1E3A8A] transition">
                            Info PMB UCIC
                        </a>
                    </div>
                </div>
            </article>

            <aside class="lg:col-span-4 space-y-6">
                <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
                    <h2 class="text-base font-extrabold text-[#0F2C59] mb-4">Informasi Terkait</h2>
                    <div class="space-y-4 divide-y divide-slate-100">
                        @forelse($relatedPosts as $rel)
                            <a href="{{ route('post.show', $rel->slug) }}" class="block pt-3 first:pt-0 group">
                                <div class="text-[11px] text-slate-500">
                                    {{ $rel->event_date ? $rel->event_date->translatedFormat('d M Y') : $rel->created_at->translatedFormat('d M Y') }}
                                </div>
                                <div class="text-sm font-bold text-slate-900 group-hover:text-[#1E3A8A] transition mt-0.5 leading-snug">
                                    {{ $rel->title }}
                                </div>
                            </a>
                        @empty
                            <p class="text-xs text-slate-500">Belum ada informasi terkait lainnya.</p>
                        @endforelse
                    </div>
                </div>

                <div class="bg-gradient-to-br from-[#0F2C59] to-[#1E3A8A] rounded-2xl p-6 text-white shadow-xs">
                    <div class="text-xs font-bold uppercase tracking-wider text-[#F59E0B] mb-2">Bergabung Bersama Kami</div>
                    <h3 class="text-lg font-extrabold leading-snug">Siap Menjadi Pendidik Adaptif & Digital Smart MathPreneur?</h3>
                    <p class="text-xs text-blue-100 mt-2 leading-relaxed">
                        Pelajari jalur pendaftaran mahasiswa baru, kurikulum berbasis AI, dan fasilitas laboratorium UCIC.
                    </p>
                    <a href="{{ route('kontak') }}#pmb"
                       class="mt-4 inline-block w-full text-center px-4 py-2.5 rounded-xl bg-[#F59E0B] text-[#0F2C59] text-xs font-extrabold hover:bg-amber-400 transition">
                        Buka Portal PMB UCIC
                    </a>
                </div>
            </aside>
        </div>
    </div>
@endsection