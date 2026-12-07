<?php

namespace App\Http\Controllers;

use App\Models\AcademicDocument;
use App\Models\Course;
use App\Models\Facility;
use App\Models\GraduateProfile;
use App\Models\Lecturer;
use App\Models\LearningOutcome;
use App\Models\Post;
use App\Models\ResearchWork;
use Illuminate\View\View;

class PortalController extends Controller
{
    public function home(): View
    {
        return view('pages.home', [
            'graduateProfiles' => GraduateProfile::orderBy('sort_order')->get(),
            'latestNews' => Post::where('is_published', true)
                ->where('type', 'berita')
                ->latest('event_date')
                ->take(3)
                ->get(),
            'upcomingAgendas' => Post::where('is_published', true)
                ->where('type', 'agenda')
                ->latest('event_date')
                ->take(4)
                ->get(),
            'stats' => [
                'profil_lulusan' => GraduateProfile::count(),
                'fasilitas_lab' => Facility::count(),
                'mitra_kerjasama' => ResearchWork::where('category', 'kerjasama_mou')->count(),
                'karya_mahasiswa' => Post::where('is_published', true)
                    ->where('type', 'prestasi_mahasiswa')
                    ->count() + ResearchWork::where('category', 'hki')->count(),
            ],
        ]);
    }

    public function profil(): View
    {
        $facilities = Facility::orderBy('sort_order')->get();

        return view('pages.profil', [
            'graduateProfiles' => GraduateProfile::orderBy('sort_order')->get(),
            'facilities' => $facilities,
            'facilityCategories' => $facilities->pluck('category')->unique()->values(),
        ]);
    }

    public function akademik(): View
    {
        $courses = Course::orderBy('semester')->orderBy('course_type')->orderBy('code')->get();

        return view('pages.akademik', [
            'courses' => $courses,
            'totalSksWajib' => $courses->where('course_type', 'wajib')->sum('sks'),
            'totalSksPilihan' => $courses->where('course_type', 'pilihan')->sum('sks'),
            'learningOutcomes' => LearningOutcome::orderBy('sort_order')->get(),
            'academicDocuments' => AcademicDocument::whereIn('category', [
                'kalender_akademik',
                'panduan_skripsi',
                'peraturan_akademik',
            ])->get(),
        ]);
    }

    public function sdm(): View
    {
        $allStaff = Lecturer::orderBy('sort_order')->orderBy('name')->get();

        return view('pages.sdm', [
            'lecturers' => $allStaff->whereIn('employment_status', ['Dosen Tetap', 'Dosen Tidak Tetap'])->values(),
            'staffs' => $allStaff->where('employment_status', 'Tenaga Kependidikan')->values(),
            'expertiseAreas' => $allStaff
                ->whereIn('employment_status', ['Dosen Tetap', 'Dosen Tidak Tetap'])
                ->pluck('expertise_area')
                ->filter()
                ->unique()
                ->values(),
        ]);
    }

    public function riset(): View
    {
        $works = ResearchWork::latest('year')->latest('id')->get();

        return view('pages.riset', [
            'publications' => $works->whereIn('category', ['publikasi_ilmiah', 'hki'])->values(),
            'ojsJournal' => $works->firstWhere('category', 'ojs_jurnal'),
            'partnerships' => $works->where('category', 'kerjasama_mou')->values(),
            'pkmPosts' => Post::where('is_published', true)
                ->where('type', 'pkm')
                ->latest('event_date')
                ->get(),
        ]);
    }

    public function kemahasiswaan(): View
    {
        $posts = Post::where('is_published', true)->latest('event_date')->get();

        return view('pages.kemahasiswaan', [
            'himaPosts' => $posts->where('type', 'hima')->values(),
            'achievements' => $posts->where('type', 'prestasi_mahasiswa')->values(),
            'latestEvents' => $posts->whereIn('type', ['berita', 'agenda'])->take(3)->values(),
        ]);
    }

    public function layanan(): View
    {
        $docs = AcademicDocument::all();

        return view('pages.layanan', [
            'sopAndForms' => $docs->whereIn('category', ['sop_layanan', 'formulir'])->values(),
            'spmiDocs' => $docs->where('category', 'spmi')->values(),
            'otherDocs' => $docs->whereIn('category', ['kalender_akademik', 'panduan_skripsi', 'peraturan_akademik'])->values(),
        ]);
    }

    public function kontak(): View
    {
        return view('pages.kontak', [
            'brosurDocs' => AcademicDocument::where('category', 'brosur_pmb')->get(),
        ]);
    }

    public function showPost(string $slug): View
    {
        $post = Post::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $relatedPosts = Post::where('is_published', true)
            ->where('id', '!=', $post->id)
            ->where('type', $post->type)
            ->latest('event_date')
            ->take(3)
            ->get();

        return view('pages.post-detail', [
            'post' => $post,
            'relatedPosts' => $relatedPosts,
        ]);
    }
}