@extends('layouts.app')

@section('title', 'Akademik & Kurikulum — ' . ($prodiProfile->prodi_name ?? 'S1 Pendidikan Matematika') . ' UCIC')

@section('content')
    <section class="bg-[#0F2C59] text-white py-12 lg:py-14 border-b-4 border-[#F59E0B]">
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10">
            <span class="text-xs font-bold uppercase tracking-wider text-[#F59E0B]">Akademik & Kurikulum</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold mt-2">Kurikulum, CPL & Pedoman Akademik</h1>
            <p class="text-blue-100/90 text-sm sm:text-base mt-2.5 max-w-4xl">
                Mengacu pada SN-Dikti (Permendikbud No. 3/2020), KKNI/SKKNI Level 6, serta standar Indonesian Mathematics Educators Society (I-MES).
            </p>
        </div>
    </section>

    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10 py-12 lg:py-14 space-y-14">
        {{-- 1. KURIKULUM & SEBARAN MATA KULIAH --}}
        <section id="kurikulum" class="scroll-mt-24" x-data="{ sem: 'all', type: 'all' }">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 mb-6">
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        <span class="text-xs font-bold uppercase tracking-wider text-[#F59E0B]">Sebaran Semester 1–8</span>
                        <span class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-800 border border-amber-200 text-[11px] font-bold">
                            Kurikulum dalam tahap finalisasi
                        </span>
                    </div>
                    <h2 class="text-2xl font-extrabold text-[#0F2C59]">Struktur Kurikulum & Mata Kuliah</h2>
                </div>

                <div class="flex flex-wrap gap-3 text-xs">
                    <div class="px-4 py-2 rounded-xl bg-white border border-slate-200/80 shadow-xs">
                        <span class="text-slate-500">Total SKS Wajib:</span>
                        <span class="font-extrabold text-[#0F2C59] ml-1">{{ $totalSksWajib }} SKS</span>
                    </div>
                    <div class="px-4 py-2 rounded-xl bg-white border border-slate-200/80 shadow-xs">
                        <span class="text-slate-500">Total SKS Pilihan:</span>
                        <span class="font-extrabold text-[#F59E0B] ml-1">{{ $totalSksPilihan }} SKS</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 p-4 mb-6 flex flex-wrap items-center justify-between gap-4 shadow-xs">
                <div class="flex flex-wrap items-center gap-1.5">
                    <button @click="sem = 'all'"
                            :class="sem === 'all' ? 'bg-[#0F2C59] text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                            class="px-3 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer">Semua Sem</button>
                    @for($i = 1; $i <= 8; $i++)
                        <button @click="sem = '{{ $i }}'"
                                :class="sem === '{{ $i }}' ? 'bg-[#0F2C59] text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                                class="px-3 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer">Sem {{ $i }}</button>
                    @endfor
                </div>

                <div class="flex items-center gap-1.5">
                    <button @click="type = 'all'"
                            :class="type === 'all' ? 'bg-[#1E3A8A] text-white' : 'bg-slate-100 text-slate-700'"
                            class="px-3 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer">Semua Jenis</button>
                    <button @click="type = 'wajib'"
                            :class="type === 'wajib' ? 'bg-[#1E3A8A] text-white' : 'bg-slate-100 text-slate-700'"
                            class="px-3 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer">Wajib</button>
                    <button @click="type = 'pilihan'"
                            :class="type === 'pilihan' ? 'bg-[#F59E0B] text-[#0F2C59]' : 'bg-slate-100 text-slate-700'"
                            class="px-3 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer">Pilihan</button>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-xs uppercase tracking-wider text-slate-600">
                            <th class="py-3.5 px-5 font-bold">Sem</th>
                            <th class="py-3.5 px-5 font-bold">Kode</th>
                            <th class="py-3.5 px-5 font-bold">Mata Kuliah</th>
                            <th class="py-3.5 px-5 font-bold text-center">SKS</th>
                            <th class="py-3.5 px-5 font-bold">Kategori</th>
                            <th class="py-3.5 px-5 font-bold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @foreach($courses as $course)
                            <tr x-show="(sem === 'all' || sem === '{{ $course->semester }}') && (type === 'all' || type === '{{ $course->course_type }}')"
                                class="hover:bg-slate-50/80 transition">
                                <td class="py-3.5 px-5 font-bold text-[#0F2C59]">Sem {{ $course->semester }}</td>
                                <td class="py-3.5 px-5 font-mono text-xs text-slate-600">{{ $course->code ?? '-' }}</td>
                                <td class="py-3.5 px-5">
                                    <div class="font-bold text-slate-900">{{ $course->name }}</div>
                                    @if($course->description)
                                        <div class="text-xs text-slate-500 mt-0.5">{{ $course->description }}</div>
                                    @endif
                                </td>
                                <td class="py-3.5 px-5 text-center font-bold text-slate-800">{{ $course->sks }}</td>
                                <td class="py-3.5 px-5">
                                    <span class="px-2.5 py-1 rounded-md text-xs font-bold {{ $course->course_type === 'wajib' ? 'bg-blue-50 text-[#0F2C59]' : 'bg-amber-50 text-amber-800' }}">
                                        {{ ucfirst($course->course_type) }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-5">
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-700">
                                        {{ $course->status_label ?? 'Final' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        {{-- 2. CAPAIAN PEMBELAJARAN LULUSAN (CPL01 - CPL06 Accordion) --}}
        <section id="cpl" class="scroll-mt-24" x-data="{ openCpl: '{{ $learningOutcomes->first()->code ?? 'CPL01' }}' }">
            <div class="mb-6">
                <span class="text-xs font-bold uppercase tracking-wider text-[#F59E0B]">SN-Dikti • KKNI Level 6 • I-MES</span>
                <h2 class="text-2xl font-extrabold text-[#0F2C59]">Capaian Pembelajaran Lulusan (CPL)</h2>
            </div>

            <div class="space-y-3">
                @foreach($learningOutcomes as $cpl)
                    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                        <button @click="openCpl = openCpl === '{{ $cpl->code }}' ? '' : '{{ $cpl->code }}'"
                                class="w-full px-6 py-4 flex items-center justify-between gap-4 text-left hover:bg-slate-50 transition cursor-pointer">
                            <div class="flex flex-wrap items-center gap-3">
                                <span class="px-3 py-1 rounded-lg bg-[#0F2C59] text-[#F59E0B] text-xs font-extrabold">{{ $cpl->code }}</span>
                                <span class="font-bold text-slate-900 text-sm sm:text-base">{{ $cpl->aspect }}</span>
                            </div>
                            <svg class="w-5 h-5 text-slate-500 transition-transform" :class="openCpl === '{{ $cpl->code }}' ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div x-show="openCpl === '{{ $cpl->code }}'" x-cloak x-transition class="px-6 pb-5 pt-1 border-t border-slate-100">
                            <p class="text-sm text-slate-700 leading-relaxed">{{ $cpl->description }}</p>
                            @if($cpl->reference_framework)
                                <div class="mt-3 text-xs font-semibold text-[#1E3A8A]">
                                    Acuan Standar: {{ $cpl->reference_framework }}
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- 3. KALENDER AKADEMIK, PANDUAN SKRIPSI & PERATURAN AKADEMIK --}}
        <section id="dokumen-akademik" class="scroll-mt-24">
            <div class="mb-6">
                <span class="text-xs font-bold uppercase tracking-wider text-[#F59E0B]">Pedoman & Regulasi</span>
                <h2 class="text-2xl font-extrabold text-[#0F2C59]">Kalender Akademik, Panduan Skripsi & Peraturan</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($academicDocuments as $doc)
                    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <span class="px-2.5 py-1 rounded-md bg-blue-50 text-[#0F2C59] text-[11px] font-bold uppercase">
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
                                   class="inline-flex items-center gap-1.5 text-xs font-bold text-[#0F2C59] hover:text-[#F59E0B] transition">
                                    ↓ Unduh Dokumen PDF
                                </a>
                            @elseif($doc->external_url)
                                <a href="{{ $doc->external_url }}" target="_blank" rel="noopener"
                                   class="inline-flex items-center gap-1.5 text-xs font-bold text-[#0F2C59] hover:text-[#F59E0B] transition">
                                    ↗ Buka Tautan Dokumen
                                </a>
                            @else
                                <span class="text-xs text-slate-400 font-medium">File PDF siap di-upload via Admin</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
@endsection