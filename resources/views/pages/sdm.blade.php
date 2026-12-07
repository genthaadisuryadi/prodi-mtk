@extends('layouts.app')

@section('title', 'Sumber Daya Manusia (SDM) — ' . ($prodiProfile->prodi_name ?? 'S1 Pendidikan Matematika') . ' UCIC')

@section('content')
    <section class="bg-[#0F2C59] text-white py-12 lg:py-14 border-b-4 border-[#F59E0B]">
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10">
            <span class="text-xs font-bold uppercase tracking-wider text-[#F59E0B]">Sumber Daya Manusia</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold mt-2">Dosen & Tenaga Kependidikan</h1>
            <p class="text-blue-100/90 text-sm sm:text-base mt-2.5 max-w-4xl">
                Didukung akademisi dan praktisi di bidang Matematika, Pedagogi, Teknologi Pendidikan & AI, serta Kewirausahaan Digital.
            </p>
        </div>
    </section>

    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10 py-12 lg:py-14 space-y-14">
        {{-- 1. PROFIL DOSEN TETAP & TIDAK TETAP --}}
        <section x-data="{ area: 'Semua' }">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 mb-6">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-[#F59E0B]">Tenaga Pendidik</span>
                    <h2 class="text-2xl font-extrabold text-[#0F2C59]">Profil Dosen Tetap & Tidak Tetap</h2>
                </div>

                <div class="flex flex-wrap gap-2">
                    <button @click="area = 'Semua'"
                            :class="area === 'Semua' ? 'bg-[#0F2C59] text-white' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-50'"
                            class="px-3.5 py-2 rounded-lg text-xs font-bold transition cursor-pointer">
                        Semua Bidang
                    </button>
                    @foreach($expertiseAreas as $exp)
                        <button @click="area = '{{ $exp }}'"
                                :class="area === '{{ $exp }}' ? 'bg-[#0F2C59] text-white' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-50'"
                                class="px-3.5 py-2 rounded-lg text-xs font-bold transition cursor-pointer">
                            {{ $exp }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @forelse($lecturers as $lecturer)
                    <div x-show="area === 'Semua' || area === '{{ $lecturer->expertise_area }}'"
                         x-transition
                         class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 flex flex-col justify-between hover:shadow-md transition">
                        <div>
                            <div class="flex items-start gap-4">
                                @if($lecturer->photo)
                                    <img src="{{ asset('storage/' . $lecturer->photo) }}" alt="{{ $lecturer->name }}"
                                         class="w-16 h-16 rounded-xl object-cover border border-slate-200 shrink-0">
                                @else
                                    <div class="w-16 h-16 rounded-xl bg-blue-50 border border-blue-100 text-[#0F2C59] font-extrabold text-lg flex items-center justify-center shrink-0">
                                        {{ strtoupper(substr($lecturer->name, 0, 2)) }}
                                    </div>
                                @endif

                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-1.5 mb-1">
                                        <span class="px-2 py-0.5 rounded bg-blue-50 text-[#0F2C59] text-[10px] font-bold">
                                            {{ $lecturer->employment_status }}
                                        </span>
                                        @if($lecturer->status_label)
                                            <span class="px-2 py-0.5 rounded bg-amber-50 text-amber-800 border border-amber-200 text-[10px] font-semibold">
                                                {{ $lecturer->status_label }}
                                            </span>
                                        @endif
                                    </div>
                                    <h3 class="font-bold text-slate-900 text-base leading-snug">{{ $lecturer->name }}</h3>
                                    @if($lecturer->nidn)
                                        <div class="text-xs text-slate-500 mt-0.5">NIDN/NUPTK: {{ $lecturer->nidn }}</div>
                                    @endif
                                </div>
                            </div>

                            <div class="mt-4 pt-4 border-t border-slate-100 space-y-2 text-xs">
                                <div>
                                    <span class="text-slate-500 font-medium">Bidang Keahlian:</span>
                                    <span class="font-bold text-[#1E3A8A] ml-1">{{ $lecturer->expertise_area }}</span>
                                </div>
                                @if($lecturer->qualification)
                                    <div>
                                        <span class="text-slate-500 font-medium">Kualifikasi:</span>
                                        <span class="text-slate-700 ml-1">{{ $lecturer->qualification }}</span>
                                    </div>
                                @endif
                                @if($lecturer->certifications)
                                    <p class="text-slate-600 leading-relaxed pt-1">{{ $lecturer->certifications }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="mt-5 pt-4 border-t border-slate-100 flex flex-wrap gap-2">
                            @php
                                $links = [
                                    ['label' => 'SINTA', 'url' => $lecturer->sinta_url],
                                    ['label' => 'Scholar', 'url' => $lecturer->scholar_url],
                                    ['label' => 'Scopus', 'url' => $lecturer->scopus_url],
                                    ['label' => 'ORCID', 'url' => $lecturer->orcid_url],
                                ];
                            @endphp
                            @foreach($links as $lk)
                                @if($lk['url'])
                                    <a href="{{ $lk['url'] }}" target="_blank" rel="noopener"
                                       class="px-2.5 py-1 rounded-lg bg-[#0F2C59] text-white text-[11px] font-bold hover:bg-[#F59E0B] hover:text-[#0F2C59] transition">
                                        {{ $lk['label'] }} ↗
                                    </a>
                                @else
                                    <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-400 text-[11px] font-medium">
                                        {{ $lk['label'] }}
                                    </span>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @empty
                    <div class="md:col-span-2 lg:col-span-3 xl:col-span-4 bg-white rounded-2xl border border-slate-200/80 p-8 text-center text-sm text-slate-500">
                        Data dosen sedang dalam tahap pembaruan di Panel Admin.
                    </div>
                @endforelse
            </div>
        </section>

        {{-- 2. PROFIL TENAGA KEPENDIDIKAN --}}
        <section>
            <div class="mb-6">
                <span class="text-xs font-bold uppercase tracking-wider text-[#F59E0B]">Dukungan Akademik & Lab</span>
                <h2 class="text-2xl font-extrabold text-[#0F2C59]">Profil Tenaga Kependidikan</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($staffs as $staff)
                    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs flex items-center gap-4">
                        @if($staff->photo)
                            <img src="{{ asset('storage/' . $staff->photo) }}" alt="{{ $staff->name }}" class="w-14 h-14 rounded-xl object-cover shrink-0">
                        @else
                            <div class="w-14 h-14 rounded-xl bg-slate-100 text-[#0F2C59] font-extrabold flex items-center justify-center shrink-0">
                                {{ strtoupper(substr($staff->name, 0, 2)) }}
                            </div>
                        @endif
                        <div>
                            <h3 class="font-bold text-slate-900 text-sm">{{ $staff->name }}</h3>
                            <div class="text-xs text-[#1E3A8A] font-semibold mt-0.5">{{ $staff->expertise_area }}</div>
                            @if($staff->qualification)
                                <div class="text-xs text-slate-500 mt-0.5">{{ $staff->qualification }}</div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="md:col-span-3 bg-white rounded-2xl border border-slate-200/80 p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <div class="font-bold text-slate-800 text-sm">Data Tenaga Kependidikan & Laboran</div>
                            <p class="text-xs text-slate-500 mt-1">Informasi staf administrasi dan laboran pendukung prodi sedang dalam tahap pembaruan.</p>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-amber-50 text-amber-800 border border-amber-200 text-xs font-semibold shrink-0">
                            Belum final / sedang diperbarui
                        </span>
                    </div>
                @endforelse
            </div>
        </section>
    </div>
@endsection