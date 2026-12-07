<x-filament-widgets::widget>
    <x-filament::section
        heading="Akses Cepat Pengelolaan Konten Prodi"
        description="Kelola data akademik, SDM, riset, publikasi, dan profil S1 Pendidikan Matematika UCIC."
    >
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="{{ \App\Filament\Resources\ProdiProfileResource::getUrl() }}"
               class="group p-4 rounded-xl border border-gray-200 dark:border-gray-700 hover:border-[#0F2C59] bg-white dark:bg-gray-900 transition flex flex-col justify-between">
                <div>
                    <div class="text-xs font-bold uppercase tracking-wider text-amber-600">Identitas & Visi</div>
                    <div class="text-sm font-bold text-gray-900 dark:text-white mt-1 group-hover:text-[#0F2C59]">
                        Profil & Pengaturan Prodi
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Sambutan Kaprodi, GREAT, 5 Pilar Governance, Akreditasi & PMB.</p>
                </div>
                <span class="text-xs font-semibold text-[#0F2C59] mt-3 inline-block">Buka Pengaturan →</span>
            </a>

            <a href="{{ \App\Filament\Resources\CourseResource::getUrl() }}"
               class="group p-4 rounded-xl border border-gray-200 dark:border-gray-700 hover:border-[#0F2C59] bg-white dark:bg-gray-900 transition flex flex-col justify-between">
                <div>
                    <div class="text-xs font-bold uppercase tracking-wider text-amber-600">Akademik</div>
                    <div class="text-sm font-bold text-gray-900 dark:text-white mt-1 group-hover:text-[#0F2C59]">
                        Kurikulum & Mata Kuliah
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Atur mata kuliah semester 1–8, bobot SKS, dan status finalisasi.</p>
                </div>
                <span class="text-xs font-semibold text-[#0F2C59] mt-3 inline-block">Kelola Kurikulum →</span>
            </a>

            <a href="{{ \App\Filament\Resources\LecturerResource::getUrl() }}"
               class="group p-4 rounded-xl border border-gray-200 dark:border-gray-700 hover:border-[#0F2C59] bg-white dark:bg-gray-900 transition flex flex-col justify-between">
                <div>
                    <div class="text-xs font-bold uppercase tracking-wider text-amber-600">SDM & Riset</div>
                    <div class="text-sm font-bold text-gray-900 dark:text-white mt-1 group-hover:text-[#0F2C59]">
                        Dosen, Tendik & Publikasi
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Profil dosen/tendik, SINTA/Scholar, HKI, OJS, PkM & MoU.</p>
                </div>
                <span class="text-xs font-semibold text-[#0F2C59] mt-3 inline-block">Kelola SDM & Riset →</span>
            </a>

            <a href="{{ \App\Filament\Resources\PostResource::getUrl() }}"
               class="group p-4 rounded-xl border border-gray-200 dark:border-gray-700 hover:border-[#0F2C59] bg-white dark:bg-gray-900 transition flex flex-col justify-between">
                <div>
                    <div class="text-xs font-bold uppercase tracking-wider text-amber-600">Publikasi</div>
                    <div class="text-sm font-bold text-gray-900 dark:text-white mt-1 group-hover:text-[#0F2C59]">
                        Berita, Agenda & HIMA
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Publikasikan berita terbaru, agenda workshop, dan karya mahasiswa.</p>
                </div>
                <span class="text-xs font-semibold text-[#0F2C59] mt-3 inline-block">Kelola Artikel →</span>
            </a>
        </div>

        <div class="mt-4 pt-4 border-t border-gray-100 dark:border-gray-800 flex flex-wrap items-center justify-between gap-3">
            <span class="text-xs text-gray-500">Lihat hasil perubahan secara langsung di portal publik:</span>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('home') }}" target="_blank"
                   class="px-3 py-1.5 rounded-lg bg-[#0F2C59] text-white text-xs font-bold hover:bg-[#1E3A8A] transition">
                    Beranda Publik ↗
                </a>
                <a href="{{ route('profil') }}" target="_blank"
                   class="px-3 py-1.5 rounded-lg bg-amber-50 text-amber-900 border border-amber-200 text-xs font-bold hover:bg-amber-100 transition">
                    Halaman Profil ↗
                </a>
                <a href="{{ route('akademik') }}" target="_blank"
                   class="px-3 py-1.5 rounded-lg bg-amber-50 text-amber-900 border border-amber-200 text-xs font-bold hover:bg-amber-100 transition">
                    Halaman Akademik ↗
                </a>
            </div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>