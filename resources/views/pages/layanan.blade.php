@extends('layouts.app')

@section('title', 'Layanan & Unduhan — ' . ($prodiProfile->prodi_name ?? 'S1 Pendidikan Matematika') . ' UCIC')

@section('content')
    <section class="bg-[#0F2C59] text-white py-12 lg:py-14 border-b-4 border-[#F59E0B]">
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10">
            <span class="text-xs font-bold uppercase tracking-wider text-[#F59E0B]">Pusat Layanan Digital</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold mt-2">Layanan Akademik, SOP & Unduhan</h1>
            <p class="text-blue-100/90 text-sm sm:text-base mt-2.5 max-w-4xl">
                Akses formulir administrasi, SOP layanan program studi, repository dokumen mutu (SPMI), dan gerbang sistem informasi kampus UCIC.
            </p>
        </div>
    </section>

    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10 py-12 lg:py-14 space-y-14">
        <section>
            <div class="mb-6">
                <span class="text-xs font-bold uppercase tracking-wider text-[#F59E0B]">Administrasi Prodi</span>
                <h2 class="text-2xl font-extrabold text-[#0F2C59]">Formulir Administrasi & SOP Layanan</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($sopAndForms->merge($otherDocs) as $doc)
                    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <span class="px-2.5 py-1 rounded bg-blue-50 text-[#0F2C59] text-[11px] font-bold uppercase">
                                    {{ str_replace('_', ' ', $doc->category) }}
                                </span>
                                @if($doc->status_label)
                                    <span class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-800 border border-amber-200 text-[11px] font-semibold">
                                        {{ $doc->status_label }}
                                    </span>
                                @endif
                            </div>
                            <h3 class="font-bold text-slate-900 text-base">{{ $doc->title }}</h3>
                            <p class="text-xs text-slate-600 mt-2 leading-relaxed">{{ $doc->description }}</p>
                        </div>

                        <div class="mt-5 pt-4 border-t border-slate-100">
                            @if($doc->file_path)
                                <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank"
                                   class="inline-flex items-center gap-1.5 text-xs font-bold text-[#0F2C59] hover:text-[#F59E0B]">
                                    ↓ Unduh Dokumen
                                </a>
                            @elseif($doc->external_url)
                                <a href="{{ $doc->external_url }}" target="_blank" rel="noopener"
                                   class="inline-flex items-center gap-1.5 text-xs font-bold text-[#0F2C59] hover:text-[#F59E0B]">
                                    ↗ Buka Tautan
                                </a>
                            @else
                                <span class="text-xs text-slate-400">File siap di-upload melalui Panel Admin</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <section>
            <div class="bg-white rounded-2xl border border-slate-200/80 p-8 shadow-xs">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-[#1E3A8A]">Penjaminan Mutu</span>
                        <h2 class="text-2xl font-extrabold text-[#0F2C59] mt-1">Repository Dokumen Mutu (SPMI)</h2>
                        <p class="text-sm text-slate-600 mt-2 max-w-3xl">
                            Terintegrasi dengan Sistem Penjaminan Mutu Internal Universitas Catur Insan Cendekia untuk mendukung tata kelola yang kredibel, transparan, dan akuntabel.
                        </p>
                    </div>
                    <div class="shrink-0">
                        @php $spmiFirst = $spmiDocs->first(); @endphp
                        @if(!empty($spmiFirst?->file_path))
                            <a href="{{ asset('storage/' . $spmiFirst->file_path) }}" target="_blank"
                               class="px-5 py-3 rounded-xl bg-[#0F2C59] text-white text-xs font-bold hover:bg-[#1E3A8A] transition">
                                Unduh Dokumen SPMI
                            </a>
                        @else
                            <a href="{{ $spmiFirst->external_url ?? 'https://www.cic.ac.id/' }}" target="_blank" rel="noopener"
                               class="px-5 py-3 rounded-xl bg-[#0F2C59] text-white text-xs font-bold hover:bg-[#1E3A8A] transition">
                                Buka Portal Mutu UCIC ↗
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        <section id="sistem-kampus" class="scroll-mt-24">
            <div class="mb-6">
                <span class="text-xs font-bold uppercase tracking-wider text-[#F59E0B]">Gerbang Terpadu</span>
                <h2 class="text-2xl font-extrabold text-[#0F2C59]">Integrasi Sistem Informasi Kampus UCIC</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach(($prodiProfile->quick_links ?? []) as $sys)
                    <a href="{{ $sys['url'] ?? '#' }}" target="_blank" rel="noopener"
                       class="group bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs hover:border-[#1E3A8A] hover:shadow-md transition">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-[#0F2C59] group-hover:bg-[#0F2C59] group-hover:text-[#F59E0B] flex items-center justify-center font-extrabold mb-4 transition">
                            ↗
                        </div>
                        <h3 class="font-bold text-[#0F2C59] text-base">{{ $sys['title'] ?? '' }}</h3>
                        <p class="text-xs text-slate-600 mt-1.5">{{ $sys['subtitle'] ?? '' }}</p>
                    </a>
                @endforeach
            </div>
        </section>
    </div>
@endsection