<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LecturerResource\Pages;
use App\Models\Lecturer;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class LecturerResource extends Resource
{
    protected static ?string $model = Lecturer::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationGroup = 'SDM & Riset';

    protected static ?string $navigationLabel = 'Dosen & Tendik';

    protected static ?string $pluralModelLabel = 'SDM (Dosen & Tenaga Kependidikan)';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Identitas SDM')
                ->schema([
                    Forms\Components\TextInput::make('name')->label('Nama Lengkap & Gelar')->required(),
                    Forms\Components\TextInput::make('nidn')->label('NIDN / NIP / NUPTK'),
                    Forms\Components\Select::make('employment_status')
                        ->label('Kategori SDM')
                        ->options([
                            'Dosen Tetap' => 'Dosen Tetap',
                            'Dosen Tidak Tetap' => 'Dosen Tidak Tetap',
                            'Tenaga Kependidikan' => 'Tenaga Kependidikan',
                        ])
                        ->required(),
                    Forms\Components\Select::make('expertise_area')
                        ->label('Bidang Keahlian')
                        ->options([
                            'Matematika' => 'Matematika',
                            'Pedagogi' => 'Pedagogi',
                            'Teknologi Pendidikan & AI' => 'Teknologi Pendidikan & AI',
                            'Kewirausahaan Digital' => 'Kewirausahaan Digital',
                            'Administrasi & Laboratorium' => 'Administrasi & Laboratorium',
                        ])
                        ->required(),
                    Forms\Components\TextInput::make('qualification')->label('Kualifikasi Akademik')->placeholder('Contoh: S2 Pendidikan Matematika'),
                    Forms\Components\TextInput::make('status_label')->label('Status Data')->default('Aktif'),
                    Forms\Components\TextInput::make('sort_order')->label('Urutan Tampil')->numeric()->default(1),
                    Forms\Components\Textarea::make('certifications')->label('Sertifikasi Kompetensi')->rows(2)->columnSpanFull(),
                    Forms\Components\FileUpload::make('photo')
                        ->label('Foto Profil')
                        ->image()
                        ->disk('public')
                        ->directory('sdm')
                        ->columnSpanFull(),
                ])->columns(2),

            Forms\Components\Section::make('Tautan Indeksasi Akademik')
                ->schema([
                    Forms\Components\TextInput::make('sinta_url')->label('URL SINTA')->url(),
                    Forms\Components\TextInput::make('scholar_url')->label('URL Google Scholar')->url(),
                    Forms\Components\TextInput::make('scopus_url')->label('URL Scopus')->url(),
                    Forms\Components\TextInput::make('orcid_url')->label('URL ORCID')->url(),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                Tables\Columns\ImageColumn::make('photo')->label('Foto')->circular(),
                Tables\Columns\TextColumn::make('name')->label('Nama')->weight('bold')->searchable(),
                Tables\Columns\TextColumn::make('employment_status')->label('Status')->badge()->color('primary'),
                Tables\Columns\TextColumn::make('expertise_area')->label('Bidang Keahlian')->searchable(),
                Tables\Columns\TextColumn::make('status_label')->label('Catatan')->badge()->color('warning'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('employment_status')->options([
                    'Dosen Tetap' => 'Dosen Tetap',
                    'Dosen Tidak Tetap' => 'Dosen Tidak Tetap',
                    'Tenaga Kependidikan' => 'Tenaga Kependidikan',
                ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLecturers::route('/'),
            'create' => Pages\CreateLecturer::route('/create'),
            'edit' => Pages\EditLecturer::route('/{record}/edit'),
        ];
    }
}