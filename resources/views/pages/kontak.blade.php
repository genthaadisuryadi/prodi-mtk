@extends('layouts.app')

@section('title', 'Kontak & PMB — ' . ($prodiProfile->prodi_name ?? 'S1 Pendidikan Matematika') . ' UCIC')

@section('content')
    <section class="bg-[#0F2C59] text-white py-12 lg:py-14 border-b-4 border-[#F59E0B]">
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10">
            <span class="text-xs font-bold uppercase tracking-wider text-[#F59E0B]">Hubungi Kami & Pendaftaran</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold mt-2">Kontak Sekretariat & Portal PMB UCIC</h1>
            <p class="text-blue-100/90 text-sm sm:text-base mt-2.5 max-w-4xl">
                Informasi lokasi kampus, layanan sekretariat program studi, kanal media sosial resmi, serta pendaftaran mahasiswa baru S1 Pendidikan Matematika UCIC.
            </p>
        </div>
    </section>

    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10 py-12 lg:py-14 space-y-14">
        <section id="pmb" class="scroll-mt-24">
            @php
                $pmb = $prodiProfile->pmb_info ?? [];
                $jalurMasuk = $pmb['jalur_masuk'] ?? $pmb[' jalur_masuk'] ?? 'Jalur Reguler, Jalur Prestasi Akademik/Non-Akademik, & Jalur RPL';
                $biayaStudi = $pmb['biaya_studi'] ?? 'Informasi rincian biaya studi & skema beasiswa mengikuti pengumuman resmi PMB UCIC.';
                $pmbUrl = $pmb['pmb_url'] ?? 'https://www.cic.ac.id/';
                $ctaText = $pmb['cta_text'] ?? 'Daftar PMB UCIC Sekarang';
                $brosur = $brosurDocs->first();
            @endphp

            <div class="bg-gradient-to-br from-[#0F2C59] via-[#1E3A8A] to-[#0F2C59] text-white rounded-3xl p-8 sm:p-12 shadow-lg">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                    <div class="lg:col-span-7">
                        <span class="inline-block px-3.5 py-1 rounded-full bg-[#F59E0B] text-[#0F2C59] text-xs font-extrabold mb-4">
                            PENERIMAAN MAHASISWA BARU (PMB)
                        </span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold leading-tight">
                            Wujudkan Karir Masa Depan sebagai Pendidik Adaptif, Peneliti, & Digital Smart MathPreneur
                        </h2>

                        <div class="mt-6 space-y-3 text-sm text-blue-100">
                            <div class="p-4 rounded-xl bg-white/10 border border-white/15">
                                <div class="text-xs font-bold text-[#F59E0B] uppercase">Jalur Masuk</div>
                                <div class="mt-1">{{ $jalurMasuk }}</div>
                            </div>
                            <div class="p-4 rounded-xl bg-white/10 border border-white/15">
                                <div class="text-xs font-bold text-[#F59E0B] uppercase">Informasi Biaya Studi & Beasiswa</div>
                                <div class="mt-1">{{ $biayaStudi }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-5 bg-white text-slate-900 rounded-2xl p-6 sm:p-8 shadow-md space-y-4">
                        <h3 class="text-lg font-extrabold text-[#0F2C59]">Mulai Pendaftaran Online</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Daftarkan diri Anda melalui portal resmi PMB Universitas Catur Insan Cendekia atau konsultasikan pilihan prodi langsung bersama admin kami.
                        </p>

                        <a href="{{ $pmbUrl }}" target="_blank" rel="noopener"
                           class="block w-full text-center px-5 py-3.5 rounded-xl bg-[#F59E0B] text-[#0F2C59] font-extrabold text-sm hover:bg-amber-400 transition shadow-xs">
                            {{ $ctaText }} ↗
                        </a>

                        @if(!empty($brosur?->file_path))
                            <a href="{{ asset('storage/' . $brosur->file_path) }}" target="_blank"
                               class="block w-full text-center px-5 py-3 rounded-xl bg-blue-50 text-[#0F2C59] font-bold text-xs hover:bg-blue-100 transition border border-blue-200">
                                ↓ Unduh Brosur Kurikulum & PMB
                            </a>
                        @endif

                        @if(!empty($prodiProfile->whatsapp))
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $prodiProfile->whatsapp) }}" target="_blank" rel="noopener"
                               class="block w-full text-center px-5 py-3 rounded-xl bg-emerald-600 text-white font-bold text-xs hover:bg-emerald-700 transition">
                                Konsultasi via WhatsApp Sekretariat
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        <section class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-5 space-y-6">
                <div class="bg-white rounded-2xl border border-slate-200/80 p-7 shadow-xs space-y-4">
                    <h2 class="text-xl font-extrabold text-[#0F2C59]">Kontak Sekretariat Prodi</h2>

                    <div class="space-y-3 text-sm">
                        <div>
                            <div class="text-xs font-bold text-slate-400 uppercase">Alamat Kampus</div>
                            <p class="text-slate-700 mt-0.5">{{ $prodiProfile->address ?? 'Jl. Kesambi No. 202, Kota Cirebon, Jawa Barat' }}</p>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-slate-400 uppercase">Telepon / WhatsApp</div>
                            <p class="text-slate-700 mt-0.5">{{ $prodiProfile->phone ?? '(0231) 200418' }}</p>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-slate-400 uppercase">Email Resmi Prodi</div>
                            <p class="text-slate-700 mt-0.5">{{ $prodiProfile->email ?? 'pendmat@cic.ac.id' }}</p>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-slate-400 uppercase">Jam Operasional Layanan</div>
                            <p class="text-slate-700 mt-0.5">{{ $prodiProfile->operational_hours ?? 'Senin – Jumat: 08.00 – 16.00 WIB' }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 p-7 shadow-xs">
                    <h3 class="text-base font-extrabold text-[#0F2C59] mb-4">Media Sosial Resmi</h3>
                    <div class="grid grid-cols-2 gap-3">
                        @foreach(($prodiProfile->social_links ?? []) as $soc)
                            <a href="{{ $soc['url'] ?? '#' }}" target="_blank" rel="noopener"
                               class="p-3 rounded-xl border border-slate-200/80 hover:border-[#1E3A8A] hover:bg-blue-50/50 transition">
                                <div class="text-xs font-bold text-[#0F2C59]">{{ $soc['platform'] ?? '' }}</div>
                                <div class="text-[11px] text-slate-500 truncate mt-0.5">{{ $soc['label'] ?? '' }}</div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs flex flex-col min-h-[420px]">
                <div class="px-6 py-4 border-b border-slate-200/80 flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-extrabold text-[#0F2C59]">Peta Lokasi Kampus UCIC</h2>
                        <p class="text-xs text-slate-500">Jl. Kesambi No. 202, Kota Cirebon</p>
                    </div>
                    <a href="https://maps.google.com/?q=Universitas+Catur+Insan+Cendekia+Cirebon" target="_blank" rel="noopener"
                       class="text-xs font-bold text-[#1E3A8A] hover:underline">Buka di Maps ↗</a>
                </div>
                <iframe
                    src="{{ $prodiProfile->maps_embed_url ?? 'https://www.google.com/maps?q=Universitas+Catur+Insan+Cendekia+Jl.+Kesambi+No.+202+Cirebon&output=embed' }}"
                    class="w-full flex-1 min-h-[360px] border-0"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    allowfullscreen>
                </iframe>
            </div>
        </section>
    </div>
@endsection