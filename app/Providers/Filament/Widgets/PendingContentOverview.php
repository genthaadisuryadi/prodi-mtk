<?php

namespace App\Filament\Widgets;

use App\Models\Course;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;

class PendingContentOverview extends BaseWidget
{
    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    protected static ?string $heading = 'Antrean Mata Kuliah / Konten Perlu Finalisasi';

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => Course::query()
                ->where(function (Builder $query) {
                    $query->where('status_label', 'like', '%belum%')
                        ->orWhere('status_label', 'like', '%tahap%')
                        ->orWhere('status_label', 'like', '%menunggu%');
                })
                ->orderBy('semester'))
            ->columns([
                Tables\Columns\TextColumn::make('semester')
                    ->label('Semester')
                    ->formatStateUsing(fn ($state) => "Semester {$state}")
                    ->badge(),
                Tables\Columns\TextColumn::make('code')
                    ->label('Kode'),
                Tables\Columns\TextColumn::make('name')
                    ->label('Mata Kuliah')
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('sks')
                    ->label('SKS')
                    ->suffix(' SKS'),
                Tables\Columns\TextColumn::make('status_label')
                    ->label('Status')
                    ->badge()
                    ->color('warning'),
            ])
            ->paginated([5, 10]);
    }
}