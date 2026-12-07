@extends('layouts.app')

@section('title', 'Riset & Pengabdian — ' . ($prodiProfile->prodi_name ?? 'S1 Pendidikan Matematika') . ' UCIC')

@section('content')
    <section class="bg-[#0F2C59] text-white py-12 lg:py-14 border-b-4 border-[#F59E0B]">
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10">
            <span class="text-xs font-bold uppercase tracking-wider text-[#F59E0B]">Tridarma Perguruan Tinggi</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold mt-2">Riset, Publikasi & Pengabdian Masyarakat</h1>
            <p class="text-blue-100/90 text-sm sm:text-base mt-2.5 max-w-4xl">
                Katalog publikasi ilmiah, penelitian terapan berbasis AI dan teknologi pembelajaran, HKI, Jurnal OJS Prodi, program PkM, serta jejaring MoU/MoA.
            </p>
        </div>
    </section>

    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10 py-12 lg:py-14 space-y-14">
        <section id="publikasi" class="scroll-mt-24" x-data="{ search: '', cat: 'all' }">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-[#F59E0B]">Luaran Penelitian</span>
                    <h2 class="text-2xl font-extrabold text-[#0F2C59]">Publikasi Ilmiah Dosen & Mahasiswa serta HKI</h2>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <input type="text" x-model="search" placeholder="Cari judul atau penulis..."
                           class="px-3.5 py-2 rounded-lg bg-white border border-slate-200 text-xs focus:outline-none focus:border-[#1E3A8A] w-56">
                    <button @click="cat = 'all'"
                            :class="cat === 'all' ? 'bg-[#0F2C59] text-white' : 'bg-white text-slate-700 border border-slate-200'"
                            class="px-3 py-2 rounded-lg text-xs font-bold cursor-pointer">Semua</button>
                    <button @click="cat = 'publikasi_ilmiah'"
                            :class="cat === 'publikasi_ilmiah' ? 'bg-[#0F2C59] text-white' : 'bg-white text-slate-700 border border-slate-200'"
                            class="px-3 py-2 rounded-lg text-xs font-bold cursor-pointer">Publikasi</button>
                    <button @click="cat = 'hki'"
                            :class="cat === 'hki' ? 'bg-[#0F2C59] text-white' : 'bg-white text-slate-700 border border-slate-200'"
                            class="px-3 py-2 rounded-lg text-xs font-bold cursor-pointer">HKI</button>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @forelse($publications as $pub)
                    <div x-show="(cat === 'all' || cat === '{{ $pub->category }}') && (search === '' || '{{ strtolower($pub->title . ' ' . $pub->authors . ' ' . $pub->venue_or_partner) }}'.includes(search.toLowerCase()))"
                         class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs flex flex-col justify-between">
                        <div>
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                                <span class="px-2.5 py-1 rounded-md bg-blue-50 text-[#0F2C59] text-[11px] font-bold uppercase">
                                    {{ $pub->category === 'hki' ? 'Kekayaan Intelektual (HKI)' : 'Publikasi Ilmiah & Buku Ajar' }}
                                </span>
                                <span class="text-xs font-bold text-slate-500">{{ $pub->year }}</span>
                            </div>
                            <h3 class="font-bold text-slate-900 text-base leading-snug">{{ $pub->title }}</h3>
                            @if($pub->authors)
                                <div class="text-xs text-[#1E3A8A] font-semibold mt-1.5">{{ $pub->authors }}</div>
                            @endif
                            @if($pub->venue_or_partner)
                                <div class="text-xs text-slate-500 mt-0.5">{{ $pub->venue_or_partner }}</div>
                            @endif
                            @if($pub->summary)
                                <p class="text-xs text-slate-600 mt-3 leading-relaxed">{{ $pub->summary }}</p>
                            @endif
                        </div>

                        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between">
                            @if($pub->status_label)
                                <span class="text-[11px] font-semibold text-amber-700">{{ $pub->status_label }}</span>
                            @else
                                <span></span>
                            @endif

                            @if($pub->external_url)
                                <a href="{{ $pub->external_url }}" target="_blank" rel="noopener" class="text-xs font-bold text-[#0F2C59] hover:text-[#F59E0B]">
                                    Buka Tautan ↗
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="md:col-span-2 bg-white rounded-2xl border border-slate-200/80 p-8 text-center text-sm text-slate-500">
                        Belum ada data publikasi ilmiah atau HKI.
                    </div>
                @endforelse
            </div>
        </section>

        <section id="ojs" class="scroll-mt-24">
            <div class="bg-gradient-to-r from-[#0F2C59] to-[#1E3A8A] text-white rounded-2xl p-8 sm:p-10 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="max-w-3xl">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#F59E0B] text-[#0F2C59] text-xs font-extrabold mb-3">
                        {{ $ojsJournal->status_label ?? 'Dalam tahap pengembangan / segera hadir' }}
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold">
                        {{ $ojsJournal->title ?? 'Jurnal Ilmiah Program Studi Pendidikan Matematika (OJS)' }}
                    </h2>
                    <p class="text-sm text-blue-100/90 mt-3 leading-relaxed">
                        {{ $ojsJournal->summary ?? 'Platform Open Journal Systems (OJS) resmi program studi untuk publikasi hasil penelitian pendidikan matematika, inovasi media berbasis AI, dan analitik pembelajaran.' }}
                    </p>
                </div>
                <div class="shrink-0">
                    @if(!empty($ojsJournal?->external_url))
                        <a href="{{ $ojsJournal->external_url }}" target="_blank" rel="noopener"
                           class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-[#F59E0B] text-[#0F2C59] font-extrabold text-sm hover:bg-amber-400 transition">
                            Kunjungi Portal OJS ↗
                        </a>
                    @else
                        <span class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-white/10 border border-white/20 text-white text-xs font-bold">
                            Portal OJS Segera Hadir
                        </span>
                    @endif
                </div>
            </div>
        </section>

        <section id="pkm" class="scroll-mt-24">
            <div class="mb-6">
                <span class="text-xs font-bold uppercase tracking-wider text-[#F59E0B]">Dampak Sosial Daerah</span>
                <h2 class="text-2xl font-extrabold text-[#0F2C59]">Pengabdian kepada Masyarakat (PkM)</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @forelse($pkmPosts as $pkm)
                    <article class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden flex flex-col">
                        @if($pkm->thumbnail)
                            <img src="{{ asset('storage/' . $pkm->thumbnail) }}" alt="{{ $pkm->title }}" class="w-full h-44 object-cover">
                        @else
                            <div class="h-36 bg-blue-50 border-b border-blue-100 p-5 flex items-end">
                                <span class="px-2.5 py-1 rounded bg-[#0F2C59] text-[#F59E0B] text-[11px] font-bold">Program PkM</span>
                            </div>
                        @endif
                        <div class="p-5 flex-1 flex flex-col">
                            <div class="text-xs text-slate-500 mb-1.5">
                                {{ $pkm->event_date ? $pkm->event_date->translatedFormat('d F Y') : $pkm->created_at->translatedFormat('d F Y') }}
                            </div>
                            <h3 class="font-bold text-slate-900 text-base leading-snug mb-2">
                                <a href="{{ route('post.show', $pkm->slug) }}" class="hover:text-[#1E3A8A]">{{ $pkm->title }}</a>
                            </h3>
                            <p class="text-xs text-slate-600 leading-relaxed flex-1">{{ $pkm->excerpt }}</p>
                            <a href="{{ route('post.show', $pkm->slug) }}" class="mt-4 text-xs font-bold text-[#0F2C59] hover:text-[#F59E0B]">
                                Lihat Dokumentasi →
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="md:col-span-3 bg-white rounded-2xl border border-slate-200/80 p-8 text-center text-sm text-slate-500">
                        Dokumentasi kegiatan PkM akan segera diperbarui.
                    </div>
                @endforelse
            </div>
        </section>

        <section id="mitra" class="scroll-mt-24">
            <div class="mb-6">
                <span class="text-xs font-bold uppercase tracking-wider text-[#F59E0B]">Kolaborasi Strategis</span>
                <h2 class="text-2xl font-extrabold text-[#0F2C59]">Kerja Sama & Mitra (MoU / MoA)</h2>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-xs uppercase tracking-wider text-slate-600">
                            <th class="py-3.5 px-5 font-bold">Program Kerja Sama</th>
                            <th class="py-3.5 px-5 font-bold">Mitra / Institusi</th>
                            <th class="py-3.5 px-5 font-bold">Tahun</th>
                            <th class="py-3.5 px-5 font-bold">Ruang Lingkup</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($partnerships as $partner)
                            <tr class="hover:bg-slate-50/70">
                                <td class="py-4 px-5 font-bold text-[#0F2C59]">{{ $partner->title }}</td>
                                <td class="py-4 px-5 text-slate-700 font-medium">{{ $partner->venue_or_partner }}</td>
                                <td class="py-4 px-5 text-slate-600">{{ $partner->year ?? '-' }}</td>
                                <td class="py-4 px-5 text-xs text-slate-600 leading-relaxed">{{ $partner->summary }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 px-5 text-center text-sm text-slate-500">Belum ada data kerja sama terdaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection