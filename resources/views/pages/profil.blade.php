@extends('layouts.app')

@section('title', 'Profil Prodi — ' . ($prodiProfile->prodi_name ?? 'S1 Pendidikan Matematika') . ' UCIC')

@section('content')
    {{-- Page Header --}}
    <section class="bg-[#0F2C59] text-white py-12 lg:py-14 border-b-4 border-[#F59E0B]">
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-[#F59E0B]">Profil Program Studi</span>
                    <h1 class="text-3xl sm:text-4xl font-extrabold mt-2">S1 Pendidikan Matematika UCIC</h1>
                    <p class="text-blue-100/90 text-sm sm:text-base mt-2.5 max-w-4xl">
                        Menggabungkan keunggulan keilmuan matematika, pedagogi adaptif berbasis kecerdasan buatan (AI), dan jiwa kewirausahaan digital dalam tata kelola universitas yang kredibel.
                    </p>
                </div>

                <div class="hidden sm:flex items-center gap-3 bg-white/10 border border-white/15 rounded-2xl px-4 py-3 shrink-0">
                    <div class="bg-white rounded-xl p-1.5">
                        <img src="{{ asset('images/logo-cic.png') }}"
                             alt="Logo UCIC"
                             class="h-10 w-auto object-contain"
                             onerror="this.parentElement.innerHTML='<span class=\'px-2 text-[#0F2C59] font-extrabold text-sm\'>UCIC</span>';">
                    </div>
                    <div class="text-xs leading-snug">
                        <div class="font-bold text-white">Universitas Catur Insan Cendekia</div>
                        <div class="text-amber-300 font-semibold">GREAT • Governance</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10 py-12 lg:py-14 space-y-14">
        {{-- 1. VISI & MISI --}}
        <section id="visi-misi" class="scroll-mt-24 space-y-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8">
                <div class="lg:col-span-5 bg-gradient-to-br from-[#0F2C59] to-[#1E3A8A] text-white rounded-2xl p-7 sm:p-8 shadow-sm flex flex-col justify-between">
                    <div>
                        <span class="inline-block px-3 py-1 rounded-full bg-[#F59E0B] text-[#0F2C59] text-xs font-extrabold mb-4">VISI PRODI</span>
                        <blockquote class="text-lg sm:text-xl font-bold leading-relaxed">
                            "{{ $prodiProfile->vision }}"
                        </blockquote>
                    </div>
                    <div class="mt-8 pt-4 border-t border-white/15 text-xs text-blue-100">
                        Program Studi S1 Pendidikan Matematika • Universitas Catur Insan Cendekia
                    </div>
                </div>

                <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/80 p-7 sm:p-8 shadow-xs">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#F59E0B]">Misi Program Studi</span>
                    <h2 class="text-2xl font-extrabold text-[#0F2C59] mt-1 mb-5">Arah Pelaksanaan Tridarma</h2>
                    <ol class="space-y-3.5">
                        @foreach(($prodiProfile->missions ?? []) as $index => $mission)
                            <li class="flex items-start gap-3.5">
                                <span class="w-7 h-7 rounded-lg bg-blue-50 text-[#0F2C59] font-extrabold text-xs flex items-center justify-center shrink-0 mt-0.5 border border-blue-100">
                                    {{ $index + 1 }}
                                </span>
                                <p class="text-sm text-slate-700 leading-relaxed">{{ $mission }}</p>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>

            {{-- Nilai Dasar GREAT --}}
            <div>
                <div class="mb-4">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#F59E0B]">Budaya Akademik UCIC</span>
                    <h3 class="text-xl font-extrabold text-[#0F2C59]">Nilai Dasar GREAT</h3>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                    @foreach(($prodiProfile->great_values ?? []) as $val)
                        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs hover:border-[#F59E0B] transition">
                            <div class="w-10 h-10 rounded-xl bg-[#0F2C59] text-[#F59E0B] font-extrabold text-lg flex items-center justify-center mb-3">
                                {{ $val['code'] ?? '' }}
                            </div>
                            <div class="font-bold text-slate-900 text-sm">{{ $val['name'] ?? '' }}</div>
                            <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">{{ $val['desc'] ?? '' }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- 5 Pilar Good University Governance --}}
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-7 shadow-xs">
                <div class="mb-4">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#1E3A8A]">Tata Kelola</span>
                    <h3 class="text-xl font-extrabold text-[#0F2C59]">Lima Pilar Good University Governance</h3>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                    @foreach(($prodiProfile->governance_pillars ?? []) as $idx => $pillar)
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/70">
                            <div class="text-xs font-extrabold text-[#F59E0B] mb-1">PILAR 0{{ $idx + 1 }}</div>
                            <div class="font-bold text-sm text-[#0F2C59]">{{ $pillar['title'] ?? '' }}</div>
                            <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">{{ $pillar['desc'] ?? '' }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 2. PROFIL LULUSAN (Interactive Tabs PL01 - PL03) --}}
        <section id="profil-lulusan" class="scroll-mt-24" x-data="{ activeTab: '{{ $graduateProfiles->first()->code ?? 'PL01' }}' }">
            <div class="mb-5">
                <span class="text-xs font-bold uppercase tracking-wider text-[#F59E0B]">Kompetensi Utama</span>
                <h2 class="text-2xl font-extrabold text-[#0F2C59]">Profil Lulusan (3 Pilar Utama)</h2>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                <div class="flex flex-wrap border-b border-slate-200 bg-slate-50">
                    @foreach($graduateProfiles as $gp)
                        <button @click="activeTab = '{{ $gp->code }}'"
                                :class="activeTab === '{{ $gp->code }}' ? 'bg-white text-[#0F2C59] border-b-2 border-[#F59E0B]' : 'text-slate-600 hover:text-[#0F2C59]'"
                                class="flex-1 min-w-[220px] px-6 py-4 text-left transition cursor-pointer">
                            <div class="text-xs font-extrabold text-[#F59E0B]">{{ $gp->code }}</div>
                            <div class="text-sm font-bold mt-0.5">{{ $gp->title }}</div>
                        </button>
                    @endforeach
                </div>

                <div class="p-7 sm:p-8">
                    @foreach($graduateProfiles as $gp)
                        <div x-show="activeTab === '{{ $gp->code }}'" x-cloak>
                            <span class="px-3 py-1 rounded-full bg-blue-50 text-[#0F2C59] text-xs font-bold">{{ $gp->code }}</span>
                            <h3 class="text-2xl font-extrabold text-[#0F2C59] mt-2">{{ $gp->title }}</h3>
                            <p class="text-slate-700 leading-relaxed text-sm sm:text-base mt-3 max-w-5xl">
                                {{ $gp->description }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 3. AKREDITASI & LEGALITAS --}}
        <section id="akreditasi" class="scroll-mt-24">
            <div class="bg-white rounded-2xl border border-slate-200/80 p-7 sm:p-8 shadow-xs flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                <div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 text-xs font-bold mb-3">
                        ✓ {{ $prodiProfile->accreditation_status ?? 'BAN-PT (Terakreditasi)' }}
                    </span>
                    <h2 class="text-2xl font-extrabold text-[#0F2C59]">Akreditasi & Legalitas Program Studi</h2>
                    <p class="text-sm text-slate-600 mt-2">
                        {{ $prodiProfile->accreditation_sk ?? 'Informasi status akreditasi BAN-PT beserta sertifikat dan SK resmi.' }}
                    </p>
                </div>

                <div class="shrink-0">
                    @if(!empty($prodiProfile->accreditation_certificate_path))
                        <a href="{{ asset('storage/' . $prodiProfile->accreditation_certificate_path) }}" target="_blank"
                           class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-[#0F2C59] text-white font-bold text-sm hover:bg-[#1E3A8A] transition">
                            Unduh Sertifikat & SK Akreditasi
                        </a>
                    @else
                        <span class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-amber-50 text-amber-800 border border-amber-200 text-xs font-semibold">
                            File Sertifikat & SK siap di-upload via Admin
                        </span>
                    @endif
                </div>
            </div>
        </section>

        {{-- 4. FASILITAS & 10 LABORATORIUM UNGGULAN (Filter Interaktif) --}}
        <section id="fasilitas" class="scroll-mt-24" x-data="{ selectedCategory: 'Semua' }">
            <div class="flex flex-col xl:flex-row xl:items-end justify-between gap-4 mb-6">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-[#F59E0B]">Sarana & Prasarana</span>
                    <h2 class="text-2xl font-extrabold text-[#0F2C59]">Fasilitas & Laboratorium Unggulan</h2>
                </div>

                <div class="flex flex-wrap gap-2">
                    <button @click="selectedCategory = 'Semua'"
                            :class="selectedCategory === 'Semua' ? 'bg-[#0F2C59] text-white' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-50'"
                            class="px-3.5 py-2 rounded-lg text-xs font-bold transition cursor-pointer">
                        Semua ({{ $facilities->count() }})
                    </button>
                    @foreach($facilityCategories as $cat)
                        <button @click="selectedCategory = '{{ $cat }}'"
                                :class="selectedCategory === '{{ $cat }}' ? 'bg-[#0F2C59] text-white' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-50'"
                                class="px-3.5 py-2 rounded-lg text-xs font-bold transition cursor-pointer">
                            {{ $cat }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
                @foreach($facilities as $facility)
                    <div x-show="selectedCategory === 'Semua' || selectedCategory === '{{ $facility->category }}'"
                         x-transition
                         class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs hover:shadow-md transition flex flex-col">
                        @if($facility->photo)
                            <img src="{{ asset('storage/' . $facility->photo) }}" alt="{{ $facility->name }}" class="w-full h-44 object-cover">
                        @else
                            <div class="w-full h-36 bg-gradient-to-br from-slate-100 to-blue-50 border-b border-slate-200/70 p-5 flex items-end justify-between">
                                <span class="px-2.5 py-1 rounded-md bg-white text-[#0F2C59] text-[11px] font-bold shadow-xs border border-slate-200/80">
                                    {{ $facility->category }}
                                </span>
                                <span class="text-xs font-semibold text-emerald-700">{{ $facility->status_label }}</span>
                            </div>
                        @endif
                        <div class="p-5 flex-1">
                            <h3 class="font-bold text-[#0F2C59] text-base">{{ $facility->name }}</h3>
                            <p class="text-xs text-slate-600 mt-2 leading-relaxed">{{ $facility->description }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
@endsection