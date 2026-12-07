<?php

namespace App\Filament\Widgets;

use App\Models\AcademicDocument;
use App\Models\Course;
use App\Models\Facility;
use App\Models\GraduateProfile;
use App\Models\Lecturer;
use App\Models\LearningOutcome;
use App\Models\Post;
use App\Models\ResearchWork;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ProdiStatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected int | string | array $columnSpan = 'full';

    protected function getStats(): array
    {
        return [
            Stat::make('Profil Lulusan & CPL', GraduateProfile::count() . ' PL • ' . LearningOutcome::count() . ' CPL')
                ->description('3 Pilar Lulusan & 6 Rumusan CPL')
                ->descriptionIcon('heroicon-m-academic-cap')
                ->color('primary'),

            Stat::make('Kurikulum & Mata Kuliah', Course::count() . ' MK')
                ->description('Total ' . Course::sum('sks') . ' SKS terdaftar')
                ->descriptionIcon('heroicon-m-book-open')
                ->color('warning'),

            Stat::make('Fasilitas & SDM', Facility::count() . ' Fasilitas • ' . Lecturer::count() . ' SDM')
                ->description('Lab AI, Microteaching, CIC Hub & Dosen')
                ->descriptionIcon('heroicon-m-building-office-2')
                ->color('info'),

            Stat::make('Riset, Dokumen & Artikel', (ResearchWork::count() + AcademicDocument::count() + Post::count()) . ' Item')
                ->description(Post::where('is_published', true)->count() . ' artikel tayang di portal')
                ->descriptionIcon('heroicon-m-newspaper')
                ->color('success'),
        ];
    }
}