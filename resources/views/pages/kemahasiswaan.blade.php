@extends('layouts.app')

@section('title', 'Kemahasiswaan & Alumni — ' . ($prodiProfile->prodi_name ?? 'S1 Pendidikan Matematika') . ' UCIC')

@section('content')
    <section class="bg-[#0F2C59] text-white py-12 lg:py-14 border-b-4 border-[#F59E0B]">
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10">
            <span class="text-xs font-bold uppercase tracking-wider text-[#F59E0B]">Ekosistem Mahasiswa</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold mt-2">Kemahasiswaan, Karya Inovatif & Alumni</h1>
            <p class="text-blue-100/90 text-sm sm:text-base mt-2.5 max-w-4xl">
                Wadah organisasi HIMA, etalase inovasi media pembelajaran dan rintisan edutech di CIC Hub, sertifikasi kompetensi, serta jejaring alumni UCIC.
            </p>
        </div>
    </section>

    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10 py-12 lg:py-14 space-y-14">
        <section>
            <div class="mb-6">
                <span class="text-xs font-bold uppercase tracking-wider text-[#F59E0B]">Organisasi Mahasiswa</span>
                <h2 class="text-2xl font-extrabold text-[#0F2C59]">Himpunan Mahasiswa (HIMA) Pendidikan Matematika</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @forelse($himaPosts as $hima)
                    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs flex flex-col justify-between">
                        <div>
                            <span class="px-2.5 py-1 rounded bg-blue-50 text-[#0F2C59] text-[11px] font-bold">
                                {{ $hima->status_label ?? 'HIMA Pendidikan Matematika' }}
                            </span>
                            <h3 class="font-bold text-slate-900 text-lg mt-3">
                                <a href="{{ route('post.show', $hima->slug) }}" class="hover:text-[#1E3A8A]">{{ $hima->title }}</a>
                            </h3>
                            <p class="text-sm text-slate-600 mt-2 leading-relaxed">{{ $hima->excerpt }}</p>
                        </div>
                        <a href="{{ route('post.show', $hima->slug) }}" class="mt-4 inline-block text-xs font-bold text-[#0F2C59] hover:text-[#F59E0B]">
                            Lihat Profil & Program Kerja →
                        </a>
                    </div>
                @empty
                    <div class="md:col-span-2 bg-white rounded-2xl border border-slate-200/80 p-6 text-sm text-slate-600">
                        Profil pengurus dan program kerja HIMA Pendidikan Matematika UCIC dapat diperbarui melalui Panel Admin.
                    </div>
                @endforelse
            </div>
        </section>

        <section>
            <div class="mb-6">
                <span class="text-xs font-bold uppercase tracking-wider text-[#F59E0B]">Student Business Corner & Inkubator CIC Hub</span>
                <h2 class="text-2xl font-extrabold text-[#0F2C59]">Prestasi & Etalase Karya Inovatif Mahasiswa</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @forelse($achievements as $item)
                    <article class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden flex flex-col">
                        @if($item->thumbnail)
                            <img src="{{ asset('storage/' . $item->thumbnail) }}" alt="{{ $item->title }}" class="w-full h-44 object-cover">
                        @else
                            <div class="h-36 bg-gradient-to-br from-[#0F2C59] to-[#1E3A8A] p-5 flex items-end">
                                <span class="px-2.5 py-1 rounded bg-[#F59E0B] text-[#0F2C59] text-[11px] font-bold">Karya & Prestasi</span>
                            </div>
                        @endif
                        <div class="p-5 flex-1 flex flex-col">
                            <h3 class="font-bold text-slate-900 text-base leading-snug">
                                <a href="{{ route('post.show', $item->slug) }}" class="hover:text-[#1E3A8A]">{{ $item->title }}</a>
                            </h3>
                            <p class="text-xs text-slate-600 mt-2 leading-relaxed flex-1">{{ $item->excerpt }}</p>
                            <a href="{{ route('post.show', $item->slug) }}" class="mt-4 text-xs font-bold text-[#0F2C59] hover:text-[#F59E0B]">
                                Lihat Detail Karya →
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="md:col-span-3 bg-white rounded-2xl border border-slate-200/80 p-8 grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="p-5 rounded-xl bg-slate-50 border border-slate-200/70">
                            <div class="text-xs font-extrabold text-[#F59E0B] mb-1">APLIKASI & MEDIA INTERAKTIF</div>
                            <h3 class="font-bold text-[#0F2C59] text-sm">Produk Pembelajaran Matematika</h3>
                            <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">Etalase aplikasi pembelajaran, simulasi visualisasi konsep, dan media ajar berbasis AI karya mahasiswa.</p>
                        </div>
                        <div class="p-5 rounded-xl bg-slate-50 border border-slate-200/70">
                            <div class="text-xs font-extrabold text-[#F59E0B] mb-1">KANAL EDUKASI DIGITAL</div>
                            <h3 class="font-bold text-[#0F2C59] text-sm">Konten Edukasi & Literasi AI</h3>
                            <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">Inisiatif konten pembelajaran matematika kreatif untuk siswa dan masyarakat daerah.</p>
                        </div>
                        <div class="p-5 rounded-xl bg-slate-50 border border-slate-200/70">
                            <div class="text-xs font-extrabold text-[#F59E0B] mb-1">INKUBATOR CIC HUB</div>
                            <h3 class="font-bold text-[#0F2C59] text-sm">Startup Rintisan MathPreneur</h3>
                            <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">Pengembangan rintisan bisnis edutech melalui Student Business Corner dan Inkubator CIC Hub.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </section>

        <section class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="bg-white rounded-2xl border border-slate-200/80 p-8 shadow-xs">
                <span class="text-xs font-bold uppercase tracking-wider text-[#F59E0B]">Pengembangan Kompetensi</span>
                <h2 class="text-2xl font-extrabold text-[#0F2C59] mt-1">Beasiswa & Sertifikasi Kompetensi</h2>
                <ul class="mt-5 space-y-3 text-sm text-slate-700">
                    <li class="flex items-start gap-2.5"><span class="text-[#F59E0B] font-bold">✓</span> Informasi Beasiswa Akademik, KIP Kuliah, dan Beasiswa Prestasi UCIC.</li>
                    <li class="flex items-start gap-2.5"><span class="text-[#F59E0B] font-bold">✓</span> Sertifikasi Teknologi Pembelajaran & Integrasi AI untuk Pendidik.</li>
                    <li class="flex items-start gap-2.5"><span class="text-[#F59E0B] font-bold">✓</span> Sertifikasi Analisis Data Pendidikan & Digital Marketing Edukasi.</li>
                </ul>
                <a href="{{ route('kontak') }}#pmb" class="mt-6 inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#0F2C59] text-white text-xs font-bold hover:bg-[#1E3A8A] transition">
                    Tanya Info Beasiswa & PMB →
                </a>
            </div>

            <div class="bg-gradient-to-br from-[#0F2C59] to-[#1E3A8A] text-white rounded-2xl p-8 shadow-xs flex flex-col justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-[#F59E0B]">Jejaring Lulusan</span>
                    <h2 class="text-2xl font-extrabold mt-1">Tracer Study & Portal Ikatan Alumni</h2>
                    <p class="text-sm text-blue-100/90 mt-3 leading-relaxed">
                        Terhubung langsung dengan sistem pelacakan alumni UCIC untuk pemetaan karir lulusan, kolaborasi industri, serta kontribusi pengembangan kurikulum berkelanjutan.
                    </p>
                </div>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="https://www.cic.ac.id/" target="_blank" rel="noopener"
                       class="px-5 py-2.5 rounded-xl bg-[#F59E0B] text-[#0F2C59] text-xs font-extrabold hover:bg-amber-400 transition">
                        Akses Tracer Study UCIC ↗
                    </a>
                    <a href="{{ route('kontak') }}"
                       class="px-5 py-2.5 rounded-xl bg-white/15 border border-white/25 text-white text-xs font-bold hover:bg-white/25 transition">
                        Hubungi Sekretariat Prodi
                    </a>
                </div>
            </div>
        </section>
    </div>
@endsection