<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CourseResource\Pages;
use App\Models\Course;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CourseResource extends Resource
{
    protected static ?string $model = Course::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationGroup = 'Akademik & Kurikulum';

    protected static ?string $navigationLabel = 'Kurikulum & Mata Kuliah';

    protected static ?string $pluralModelLabel = 'Mata Kuliah';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('code')->label('Kode MK')->placeholder('MTK101'),
            Forms\Components\TextInput::make('name')->label('Nama Mata Kuliah')->required(),
            Forms\Components\Select::make('semester')
                ->label('Semester')
                ->options(array_combine(range(1, 8), array_map(fn ($s) => "Semester {$s}", range(1, 8))))
                ->required(),
            Forms\Components\TextInput::make('sks')->label('Bobot SKS')->numeric()->minValue(1)->maxValue(24)->default(3)->required(),
            Forms\Components\Select::make('course_type')
                ->label('Jenis Mata Kuliah')
                ->options([
                    'wajib' => 'Mata Kuliah Wajib',
                    'pilihan' => 'Mata Kuliah Pilihan',
                ])
                ->required(),
            Forms\Components\TextInput::make('status_label')
                ->label('Status Data')
                ->default('Final')
                ->placeholder('Belum final / Final'),
            Forms\Components\Textarea::make('description')->label('Deskripsi Singkat')->rows(3)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('semester')
            ->columns([
                Tables\Columns\TextColumn::make('semester')->label('Sem')->formatStateUsing(fn ($state) => "Sem {$state}")->sortable()->badge(),
                Tables\Columns\TextColumn::make('code')->label('Kode')->searchable(),
                Tables\Columns\TextColumn::make('name')->label('Mata Kuliah')->weight('bold')->searchable(),
                Tables\Columns\TextColumn::make('sks')->label('SKS')->suffix(' SKS'),
                Tables\Columns\TextColumn::make('course_type')->label('Jenis')->badge()->color(fn ($state) => $state === 'wajib' ? 'primary' : 'warning'),
                Tables\Columns\TextColumn::make('status_label')->label('Status')->badge()->color(fn ($state) => str_contains(strtolower((string) $state), 'belum') ? 'warning' : 'success'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('semester')->options(array_combine(range(1, 8), array_map(fn ($s) => "Semester {$s}", range(1, 8)))),
                Tables\Filters\SelectFilter::make('course_type')->options(['wajib' => 'Wajib', 'pilihan' => 'Pilihan']),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCourses::route('/'),
            'create' => Pages\CreateCourse::route('/create'),
            'edit' => Pages\EditCourse::route('/{record}/edit'),
        ];
    }
}