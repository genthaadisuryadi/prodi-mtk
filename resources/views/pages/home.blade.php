@extends('layouts.app')

@section('title', 'Beranda — ' . ($prodiProfile->prodi_name ?? 'S1 Pendidikan Matematika') . ' UCIC')

@section('content')
    {{-- 1. HERO BANNER UTAMA --}}
    <section class="relative overflow-hidden bg-gradient-to-br from-[#0F2C59] via-[#1E3A8A] to-[#0F2C59] text-white">
        <div class="absolute inset-0 opacity-10"
             style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 28px 28px;"></div>

        <div class="relative max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10 py-16 lg:py-24">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <div class="lg:col-span-7">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 border border-white/20 text-xs font-semibold text-[#F59E0B] mb-6">
                        <span class="w-2 h-2 rounded-full bg-[#F59E0B]"></span>
                        Program Studi S1 Pendidikan Matematika • UCIC Cirebon
                    </div>

                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-tight tracking-tight text-white mb-6">
                        {{ $prodiProfile->tagline_headline ?? 'Mencetak Pendidik Matematika Adaptif, Peneliti Pendidikan Matematika, & Digital Smart MathPreneur Berbasis AI' }}
                    </h1>

                    <p class="text-base sm:text-lg text-blue-100/90 leading-relaxed mb-8 max-w-4xl">
                        {{ $prodiProfile->tagline_subheadline }}
                    </p>

                    <div class="flex flex-wrap items-center gap-4">
                        <a href="{{ route('kontak') }}#pmb"
                           class="px-6 py-3.5 rounded-xl bg-[#F59E0B] text-[#0F2C59] font-bold text-sm hover:bg-amber-400 transition shadow-md">
                            Daftar Mahasiswa Baru (PMB)
                        </a>
                        <a href="{{ route('profil') }}"
                           class="px-6 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/25 text-white font-semibold text-sm transition">
                            Jelajahi Profil Prodi →
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-6 sm:p-7 space-y-5 shadow-xl">
                        <div class="flex items-center justify-between border-b border-white/15 pb-4">
                            <div>
                                <div class="text-xs uppercase tracking-wider text-amber-300 font-semibold">3 Pilar Profil Lulusan</div>
                                <div class="text-lg font-bold text-white mt-0.5">Keunggulan Kompetensi AI</div>
                            </div>
                            <span class="px-2.5 py-1 rounded-md bg-[#F59E0B] text-[#0F2C59] text-xs font-extrabold">GREAT</span>
                        </div>

                        <div class="space-y-3.5">
                            @foreach($graduateProfiles as $gp)
                                <div class="p-3.5 rounded-xl bg-white/10 border border-white/10 hover:bg-white/15 transition">
                                    <div class="flex items-center gap-2.5">
                                        <span class="px-2 py-0.5 rounded bg-[#F59E0B]/20 text-[#F59E0B] text-xs font-bold">{{ $gp->code }}</span>
                                        <h3 class="text-sm font-bold text-white">{{ $gp->title }}</h3>
                                    </div>
                                    <p class="text-xs text-blue-100/85 mt-1.5 line-clamp-2">{{ $gp->description }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. STATISTIK SINGKAT PRODI --}}
    <section class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10 -mt-10 relative z-10">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
            @php
                $statCards = [
                    ['label' => 'Pilar Profil Lulusan', 'value' => $stats['profil_lulusan'], 'suffix' => ' Pilar', 'sub' => 'PL01 – PL03 Berbasis AI'],
                    ['label' => 'Fasilitas & Laboratorium', 'value' => $stats['fasilitas_lab'], 'suffix' => ' Unit', 'sub' => 'Termasuk Lab AI & CIC Hub'],
                    ['label' => 'Jejaring Mitra & MoU', 'value' => max(1, $stats['mitra_kerjasama']), 'suffix' => '+', 'sub' => 'Sekolah, Edutech & I-MES'],
                    ['label' => 'Karya & HKI Prodi', 'value' => max(1, $stats['karya_mahasiswa']), 'suffix' => '+', 'sub' => 'Inovasi Media & Startup'],
                ];
            @endphp

            @foreach($statCards as $sc)
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 sm:p-6"
                     x-data="{ count: 0, target: {{ (int) $sc['value'] }} }"
                     x-init="let step = Math.max(1, Math.ceil(target / 25)); let timer = setInterval(() => { count += step; if (count >= target) { count = target; clearInterval(timer); } }, 35)">
                    <div class="text-2xl sm:text-3xl font-extrabold text-[#0F2C59]">
                        <span x-text="count">0</span><span class="text-[#F59E0B] text-lg font-bold">{{ $sc['suffix'] }}</span>
                    </div>
                    <div class="text-sm font-bold text-slate-800 mt-1">{{ $sc['label'] }}</div>
                    <div class="text-xs text-slate-500 mt-0.5">{{ $sc['sub'] }}</div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- 3. SAMBUTAN KAPRODI --}}
    <section class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10 py-14">
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="grid grid-cols-1 lg:grid-cols-12">
                <div class="lg:col-span-3 bg-slate-100 p-8 flex flex-col items-center justify-center text-center border-b lg:border-b-0 lg:border-r border-slate-200/80">
                    @if(!empty($prodiProfile->kaprodi_photo))
                        <img src="{{ asset('storage/' . $prodiProfile->kaprodi_photo) }}"
                             alt="Foto Kaprodi"
                             class="w-40 h-40 rounded-2xl object-cover shadow-md border-4 border-white mb-4">
                    @else
                        <div class="w-36 h-36 rounded-2xl bg-[#0F2C59]/10 border-2 border-dashed border-[#0F2C59]/30 flex flex-col items-center justify-center text-[#0F2C59] mb-4">
                            <svg class="w-11 h-11 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                            </svg>
                            <span class="text-[11px] font-semibold mt-2 px-3">Foto Kaprodi</span>
                        </div>
                    @endif
                    <div class="font-bold text-[#0F2C59] text-base">
                        {{ $prodiProfile->kaprodi_name ?: 'Ketua Program Studi' }}
                    </div>
                    <div class="text-xs text-slate-500 mt-0.5">S1 Pendidikan Matematika UCIC</div>
                </div>

                <div class="lg:col-span-9 p-8 sm:p-10 flex flex-col justify-center">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                        <span class="text-xs font-bold uppercase tracking-wider text-[#1E3A8A]">Sambutan Kaprodi</span>
                        @if(!empty($prodiProfile->kaprodi_status_label))
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                {{ $prodiProfile->kaprodi_status_label }}
                            </span>
                        @endif
                    </div>

                    <h2 class="text-2xl font-extrabold text-[#0F2C59] mb-4">
                        Membangun Ekosistem Pendidikan Matematika Inovatif & Adaptif
                    </h2>

                    @if(!empty($prodiProfile->kaprodi_welcome))
                        <p class="text-slate-600 leading-relaxed whitespace-pre-line text-sm sm:text-base">
                            {{ $prodiProfile->kaprodi_welcome }}
                        </p>
                    @else
                        <div class="p-5 rounded-xl bg-slate-50 border border-slate-200/80 text-sm text-slate-600 leading-relaxed">
                            <p class="italic text-slate-700">
                                "Selamat datang di Portal Resmi Program Studi S1 Pendidikan Matematika Universitas Catur Insan Cendekia. Kami berkomitmen mencetak lulusan yang unggul dalam pedagogi adaptif, riset analitik pendidikan berbasis AI, serta kewirausahaan edutech yang berdampak bagi masyarakat daerah."
                            </p>
                            <p class="text-xs text-amber-700 font-medium mt-3">
                                * Naskah resmi & foto Kaprodi dapat diperbarui kapan saja melalui Panel Admin → Profil & Pengaturan Prodi.
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- 4. BERITA TERBARU & AGENDA KEGIATAN --}}
    <section class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10 pb-14">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-8">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-[#F59E0B]">Kabar Prodi</span>
                        <h2 class="text-2xl font-extrabold text-[#0F2C59]">Berita Terbaru</h2>
                    </div>
                    <a href="{{ route('kemahasiswaan') }}" class="text-xs font-bold text-[#1E3A8A] hover:underline">Lihat Semua →</a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                    @forelse($latestNews as $news)
                        <article class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden flex flex-col hover:shadow-md transition">
                            @if($news->thumbnail)
                                <img src="{{ asset('storage/' . $news->thumbnail) }}" alt="{{ $news->title }}" class="w-full h-44 object-cover">
                            @else
                                <div class="w-full h-36 bg-gradient-to-br from-[#0F2C59] to-[#1E3A8A] p-5 flex items-end">
                                    <span class="px-2.5 py-1 rounded bg-[#F59E0B] text-[#0F2C59] text-[11px] font-bold">
                                        {{ $news->status_label ?? 'Berita Prodi' }}
                                    </span>
                                </div>
                            @endif
                            <div class="p-5 flex-1 flex flex-col">
                                <div class="text-xs text-slate-500 mb-2">
                                    {{ $news->event_date ? $news->event_date->translatedFormat('d F Y') : $news->created_at->translatedFormat('d F Y') }}
                                </div>
                                <h3 class="font-bold text-slate-900 text-base leading-snug mb-2">
                                    <a href="{{ route('post.show', $news->slug) }}" class="hover:text-[#1E3A8A] transition">
                                        {{ $news->title }}
                                    </a>
                                </h3>
                                <p class="text-xs text-slate-600 leading-relaxed mb-4 flex-1">
                                    {{ $news->excerpt }}
                                </p>
                                <a href="{{ route('post.show', $news->slug) }}" class="text-xs font-bold text-[#0F2C59] hover:text-[#F59E0B] transition">
                                    Baca selengkapnya →
                                </a>
                            </div>
                        </article>
                    @empty
                        <div class="md:col-span-2 xl:col-span-3 bg-white rounded-2xl border border-slate-200/80 p-8 text-center text-sm text-slate-500">
                            Belum ada berita yang dipublikasikan.
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="lg:col-span-4">
                <div class="mb-6">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#F59E0B]">Jadwal & Workshop</span>
                    <h2 class="text-2xl font-extrabold text-[#0F2C59]">Agenda Kegiatan</h2>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs divide-y divide-slate-100">
                    @forelse($upcomingAgendas as $agenda)
                        <a href="{{ route('post.show', $agenda->slug) }}" class="block p-5 hover:bg-slate-50 transition">
                            <div class="flex items-start gap-3.5">
                                <div class="w-12 h-12 rounded-xl bg-blue-50 border border-blue-100 flex flex-col items-center justify-center shrink-0">
                                    <span class="text-sm font-extrabold text-[#0F2C59] leading-none">
                                        {{ $agenda->event_date ? $agenda->event_date->format('d') : 'TBA' }}
                                    </span>
                                    <span class="text-[10px] font-bold uppercase text-[#1E3A8A] mt-0.5">
                                        {{ $agenda->event_date ? $agenda->event_date->translatedFormat('M') : 'INFO' }}
                                    </span>
                                </div>
                                <div>
                                    <span class="text-[11px] font-semibold text-amber-700">{{ $agenda->status_label ?? 'Agenda Prodi' }}</span>
                                    <h3 class="text-sm font-bold text-slate-900 leading-snug mt-0.5">{{ $agenda->title }}</h3>
                                    <p class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $agenda->excerpt }}</p>
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="p-6 text-center text-xs text-slate-500">
                            Belum ada agenda kegiatan terbaru.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    {{-- 5. QUICK LINKS EKOSISTEM UCIC --}}
    <section class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10">
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 sm:p-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-[#F59E0B]">Akses Cepat</span>
                    <h2 class="text-2xl font-extrabold text-[#0F2C59]">Ekosistem Digital Kampus UCIC</h2>
                </div>
                <a href="{{ route('layanan') }}" class="text-xs font-bold text-[#1E3A8A] hover:underline">Lihat Pusat Layanan & Unduhan →</a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                @foreach(($prodiProfile->quick_links ?? []) as $qlink)
                    <a href="{{ $qlink['url'] ?? '#' }}" target="_blank" rel="noopener"
                       class="group p-4 rounded-xl border border-slate-200/80 hover:border-[#1E3A8A] hover:bg-blue-50/40 transition flex flex-col justify-between">
                        <div>
                            <div class="w-9 h-9 rounded-lg bg-[#0F2C59]/10 text-[#0F2C59] group-hover:bg-[#0F2C59] group-hover:text-[#F59E0B] flex items-center justify-center font-bold text-sm mb-3 transition">
                                ↗
                            </div>
                            <h3 class="text-sm font-bold text-slate-900 group-hover:text-[#0F2C59]">{{ $qlink['title'] ?? '' }}</h3>
                            <p class="text-xs text-slate-500 mt-1">{{ $qlink['subtitle'] ?? '' }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endsection