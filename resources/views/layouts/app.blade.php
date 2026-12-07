<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', ($prodiProfile->prodi_name ?? 'S1 Pendidikan Matematika') . ' — ' . ($prodiProfile->university_name ?? 'UCIC'))</title>
    <meta name="description" content="{{ $prodiProfile->tagline_subheadline ?? 'Portal Informasi Program Studi S1 Pendidikan Matematika Universitas Catur Insan Cendekia.' }}">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-cic.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-[#F8FAFC] text-slate-900 antialiased flex flex-col min-h-screen" x-data="{ mobileMenuOpen: false }">

    {{-- Top Utility Bar (Ekosistem UCIC) --}}
    <div class="bg-[#0F2C59] text-slate-200 text-xs border-b border-white/10">
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10 py-2 flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-4">
                <span class="font-medium text-white flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-[#F59E0B]"></span>
                    {{ $prodiProfile->university_name ?? 'Universitas Catur Insan Cendekia' }}
                </span>
                <span class="hidden md:inline text-slate-400">|</span>
                <span class="hidden md:inline text-slate-300">{{ $prodiProfile->email ?? 'pendmat@cic.ac.id' }}</span>
            </div>
            <div class="flex items-center gap-4">
                <a href="https://www.cic.ac.id/" target="_blank" rel="noopener" class="hover:text-[#F59E0B] transition">cic.ac.id</a>
                <a href="{{ route('layanan') }}#sistem-kampus" class="hover:text-[#F59E0B] transition">SIAKAD & LMS</a>
                <a href="{{ route('kontak') }}#pmb" class="text-[#F59E0B] font-semibold hover:underline">Info PMB</a>
                <a href="{{ url('/admin') }}" class="px-2.5 py-0.5 rounded bg-white/10 hover:bg-white/20 text-white transition">Admin</a>
            </div>
        </div>
    </div>

    {{-- Sticky Main Navbar (8 Pilar Menu) --}}
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200/80 shadow-xs">
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10">
            <div class="flex items-center justify-between h-20">
                {{-- Brand Logo UCIC --}}
                <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0 group">
                    <img src="{{ asset('images/logo-cic.png') }}"
                         alt="Logo UCIC"
                         class="h-11 w-auto object-contain"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <div style="display:none;" class="w-11 h-11 rounded-xl bg-[#0F2C59] items-center justify-center text-[#F59E0B] font-extrabold text-sm shadow-sm">
                        UCIC
                    </div>
                    <div class="leading-tight border-l border-slate-200 pl-3">
                        <div class="text-sm sm:text-base font-extrabold text-[#0F2C59] tracking-tight">
                            Pendidikan Matematika
                        </div>
                        <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                            Universitas Catur Insan Cendekia
                        </div>
                    </div>
                </a>

                {{-- Desktop Navigation (8 Menus) --}}
                <nav class="hidden xl:flex items-center gap-1 text-[13px] font-semibold text-slate-700">
                    <a href="{{ route('home') }}"
                       class="px-3 py-2 rounded-lg transition {{ request()->routeIs('home') ? 'text-[#0F2C59] bg-blue-50' : 'hover:text-[#0F2C59] hover:bg-slate-50' }}">
                        Beranda
                    </a>

                    <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                        <a href="{{ route('profil') }}"
                           class="px-3 py-2 rounded-lg inline-flex items-center gap-1 transition {{ request()->routeIs('profil') ? 'text-[#0F2C59] bg-blue-50' : 'hover:text-[#0F2C59] hover:bg-slate-50' }}">
                            Profil Prodi
                            <svg class="w-3.5 h-3.5 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </a>
                        <div x-show="open" x-cloak x-transition.opacity.duration.150ms
                             class="absolute left-0 top-full pt-2 w-60 z-50">
                            <div class="bg-white rounded-xl shadow-lg border border-slate-200/80 py-2">
                                <a href="{{ route('profil') }}#visi-misi" class="block px-4 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 hover:text-[#0F2C59]">Visi, Misi & Nilai GREAT</a>
                                <a href="{{ route('profil') }}#profil-lulusan" class="block px-4 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 hover:text-[#0F2C59]">Profil Lulusan (PL01–PL03)</a>
                                <a href="{{ route('profil') }}#akreditasi" class="block px-4 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 hover:text-[#0F2C59]">Akreditasi & Legalitas</a>
                                <a href="{{ route('profil') }}#fasilitas" class="block px-4 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 hover:text-[#0F2C59]">Fasilitas & 10 Lab Unggulan</a>
                            </div>
                        </div>
                    </div>

                    <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                        <a href="{{ route('akademik') }}"
                           class="px-3 py-2 rounded-lg inline-flex items-center gap-1 transition {{ request()->routeIs('akademik') ? 'text-[#0F2C59] bg-blue-50' : 'hover:text-[#0F2C59] hover:bg-slate-50' }}">
                            Akademik
                            <svg class="w-3.5 h-3.5 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </a>
                        <div x-show="open" x-cloak x-transition.opacity.duration.150ms
                             class="absolute left-0 top-full pt-2 w-64 z-50">
                            <div class="bg-white rounded-xl shadow-lg border border-slate-200/80 py-2">
                                <a href="{{ route('akademik') }}#kurikulum" class="block px-4 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 hover:text-[#0F2C59]">Kurikulum & Sebaran Mata Kuliah</a>
                                <a href="{{ route('akademik') }}#cpl" class="block px-4 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 hover:text-[#0F2C59]">Capaian Pembelajaran (CPL01–06)</a>
                                <a href="{{ route('akademik') }}#dokumen-akademik" class="block px-4 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 hover:text-[#0F2C59]">Kalender, Panduan Skripsi & Peraturan</a>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('sdm') }}"
                       class="px-3 py-2 rounded-lg transition {{ request()->routeIs('sdm') ? 'text-[#0F2C59] bg-blue-50' : 'hover:text-[#0F2C59] hover:bg-slate-50' }}">
                        SDM
                    </a>

                    <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                        <a href="{{ route('riset') }}"
                           class="px-3 py-2 rounded-lg inline-flex items-center gap-1 transition {{ request()->routeIs('riset') ? 'text-[#0F2C59] bg-blue-50' : 'hover:text-[#0F2C59] hover:bg-slate-50' }}">
                            Riset & PkM
                            <svg class="w-3.5 h-3.5 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </a>
                        <div x-show="open" x-cloak x-transition.opacity.duration.150ms
                             class="absolute left-0 top-full pt-2 w-60 z-50">
                            <div class="bg-white rounded-xl shadow-lg border border-slate-200/80 py-2">
                                <a href="{{ route('riset') }}#publikasi" class="block px-4 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 hover:text-[#0F2C59]">Publikasi Ilmiah & HKI</a>
                                <a href="{{ route('riset') }}#ojs" class="block px-4 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 hover:text-[#0F2C59]">Jurnal Ilmiah Prodi (OJS)</a>
                                <a href="{{ route('riset') }}#pkm" class="block px-4 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 hover:text-[#0F2C59]">Pengabdian Masyarakat (PkM)</a>
                                <a href="{{ route('riset') }}#mitra" class="block px-4 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 hover:text-[#0F2C59]">Kerja Sama & Mitra (MoU/MoA)</a>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('kemahasiswaan') }}"
                       class="px-3 py-2 rounded-lg transition {{ request()->routeIs('kemahasiswaan') ? 'text-[#0F2C59] bg-blue-50' : 'hover:text-[#0F2C59] hover:bg-slate-50' }}">
                        Kemahasiswaan
                    </a>

                    <a href="{{ route('layanan') }}"
                       class="px-3 py-2 rounded-lg transition {{ request()->routeIs('layanan') ? 'text-[#0F2C59] bg-blue-50' : 'hover:text-[#0F2C59] hover:bg-slate-50' }}">
                        Layanan
                    </a>

                    <a href="{{ route('kontak') }}"
                       class="ml-2 px-4 py-2.5 rounded-lg bg-[#F59E0B] text-[#0F2C59] font-bold hover:bg-amber-400 transition shadow-xs">
                        Kontak & PMB
                    </a>
                </nav>

                {{-- Mobile Hamburger Button --}}
                <button @click="mobileMenuOpen = !mobileMenuOpen"
                        class="xl:hidden p-2 rounded-lg text-slate-700 hover:bg-slate-100 focus:outline-none"
                        aria-label="Buka Menu">
                    <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg x-show="mobileMenuOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Navigation Drawer --}}
        <div x-show="mobileMenuOpen" x-cloak x-transition
             class="xl:hidden bg-white border-t border-slate-200/80 px-4 py-4 space-y-1 shadow-md">
            <a href="{{ route('home') }}" class="block px-3 py-2.5 rounded-lg text-sm font-semibold {{ request()->routeIs('home') ? 'bg-blue-50 text-[#0F2C59]' : 'text-slate-700 hover:bg-slate-50' }}">1. Beranda</a>
            <a href="{{ route('profil') }}" class="block px-3 py-2.5 rounded-lg text-sm font-semibold {{ request()->routeIs('profil') ? 'bg-blue-50 text-[#0F2C59]' : 'text-slate-700 hover:bg-slate-50' }}">2. Profil Prodi</a>
            <a href="{{ route('akademik') }}" class="block px-3 py-2.5 rounded-lg text-sm font-semibold {{ request()->routeIs('akademik') ? 'bg-blue-50 text-[#0F2C59]' : 'text-slate-700 hover:bg-slate-50' }}">3. Akademik</a>
            <a href="{{ route('sdm') }}" class="block px-3 py-2.5 rounded-lg text-sm font-semibold {{ request()->routeIs('sdm') ? 'bg-blue-50 text-[#0F2C59]' : 'text-slate-700 hover:bg-slate-50' }}">4. Sumber Daya Manusia (SDM)</a>
            <a href="{{ route('riset') }}" class="block px-3 py-2.5 rounded-lg text-sm font-semibold {{ request()->routeIs('riset') ? 'bg-blue-50 text-[#0F2C59]' : 'text-slate-700 hover:bg-slate-50' }}">5. Riset & Pengabdian</a>
            <a href="{{ route('kemahasiswaan') }}" class="block px-3 py-2.5 rounded-lg text-sm font-semibold {{ request()->routeIs('kemahasiswaan') ? 'bg-blue-50 text-[#0F2C59]' : 'text-slate-700 hover:bg-slate-50' }}">6. Kemahasiswaan & Alumni</a>
            <a href="{{ route('layanan') }}" class="block px-3 py-2.5 rounded-lg text-sm font-semibold {{ request()->routeIs('layanan') ? 'bg-blue-50 text-[#0F2C59]' : 'text-slate-700 hover:bg-slate-50' }}">7. Layanan & Unduhan</a>
            <a href="{{ route('kontak') }}" class="block px-3 py-2.5 rounded-lg text-sm font-bold bg-[#F59E0B] text-[#0F2C59] text-center mt-2">8. Kontak & PMB UCIC</a>
        </div>
    </header>

    {{-- Main Page Content --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Corporate UCIC Footer --}}
    <footer class="bg-[#0F2C59] text-slate-300 mt-20 border-t-4 border-[#F59E0B]">
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10 py-14 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <div class="bg-white rounded-xl p-1.5 shadow-xs shrink-0">
                        <img src="{{ asset('images/logo-cic.png') }}"
                             alt="Logo UCIC"
                             class="h-9 w-auto object-contain"
                             onerror="this.parentElement.innerHTML='<span class=\'px-1.5 text-[#0F2C59] font-extrabold text-sm\'>UCIC</span>';">
                    </div>
                    <div>
                        <div class="text-white font-bold text-sm">{{ $prodiProfile->prodi_name ?? 'S1 Pendidikan Matematika' }}</div>
                        <div class="text-xs text-slate-400">{{ $prodiProfile->university_name ?? 'Universitas Catur Insan Cendekia' }}</div>
                    </div>
                </div>
                <p class="text-xs leading-relaxed text-slate-300 mb-4">
                    Mencetak Pendidik Matematika Adaptif, Peneliti Pendidikan Matematika, dan Digital Smart MathPreneur berbasis Kecerdasan Buatan (AI).
                </p>
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 text-[11px] font-semibold text-[#F59E0B]">
                    GREAT • Good University Governance
                </div>
            </div>

            <div>
                <h3 class="text-white font-bold text-sm mb-4">Navigasi Portal</h3>
                <ul class="space-y-2 text-xs">
                    <li><a href="{{ route('profil') }}" class="hover:text-[#F59E0B] transition">Profil Prodi & Visi Misi</a></li>
                    <li><a href="{{ route('akademik') }}" class="hover:text-[#F59E0B] transition">Kurikulum & CPL</a></li>
                    <li><a href="{{ route('sdm') }}" class="hover:text-[#F59E0B] transition">Dosen & Tenaga Kependidikan</a></li>
                    <li><a href="{{ route('riset') }}" class="hover:text-[#F59E0B] transition">Riset, OJS & Pengabdian</a></li>
                    <li><a href="{{ route('kemahasiswaan') }}" class="hover:text-[#F59E0B] transition">Kemahasiswaan & Alumni</a></li>
                    <li><a href="{{ route('layanan') }}" class="hover:text-[#F59E0B] transition">Layanan & Unduhan</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-white font-bold text-sm mb-4">Ekosistem Digital UCIC</h3>
                <ul class="space-y-2 text-xs">
                    @foreach(($prodiProfile->quick_links ?? []) as $qlink)
                        <li>
                            <a href="{{ $qlink['url'] ?? '#' }}" target="_blank" rel="noopener" class="hover:text-[#F59E0B] transition flex items-center gap-1.5">
                                <span class="text-[#F59E0B]">›</span> {{ $qlink['title'] ?? '' }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h3 class="text-white font-bold text-sm mb-4">Sekretariat & Kampus</h3>
                <p class="text-xs leading-relaxed text-slate-300 mb-3">
                    {{ $prodiProfile->address ?? 'Jl. Kesambi No. 202, Kota Cirebon, Jawa Barat' }}
                </p>
                <div class="space-y-1.5 text-xs text-slate-300">
                    <div>Telp: {{ $prodiProfile->phone ?? '(0231) 200418' }}</div>
                    <div>Email: {{ $prodiProfile->email ?? 'pendmat@cic.ac.id' }}</div>
                    <div class="text-slate-400 pt-1">{{ $prodiProfile->operational_hours ?? 'Senin – Jumat: 08.00 – 16.00 WIB' }}</div>
                </div>
            </div>
        </div>

        <div class="border-t border-white/10">
            <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10 py-5 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-400">
                <div>&copy; {{ date('Y') }} Program Studi S1 Pendidikan Matematika — Universitas Catur Insan Cendekia.</div>
                <div>Selaras Identitas Korporat <a href="https://www.cic.ac.id/" target="_blank" class="text-white hover:text-[#F59E0B]">cic.ac.id</a></div>
            </div>
        </div>
    </footer>

</body>
</html>