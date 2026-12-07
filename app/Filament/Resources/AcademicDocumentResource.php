<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AcademicDocumentResource\Pages;
use App\Models\AcademicDocument;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AcademicDocumentResource extends Resource
{
    protected static ?string $model = AcademicDocument::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-arrow-down';

    protected static ?string $navigationGroup = 'Akademik & Kurikulum';

    protected static ?string $navigationLabel = 'Dokumen & Unduhan';

    protected static ?string $pluralModelLabel = 'Dokumen Akademik & Layanan';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('title')->label('Judul Dokumen')->required(),
            Forms\Components\Select::make('category')
                ->label('Kategori')
                ->options([
                    'kalender_akademik' => 'Kalender Akademik',
                    'panduan_skripsi' => 'Panduan Skripsi / Proyek Akhir',
                    'peraturan_akademik' => 'Peraturan Akademik',
                    'sop_layanan' => 'SOP Layanan Prodi',
                    'formulir' => 'Formulir Administrasi',
                    'spmi' => 'Repository Mutu (SPMI)',
                    'brosur_pmb' => 'Brosur Kurikulum & PMB',
                ])
                ->required(),
            Forms\Components\TextInput::make('status_label')
                ->label('Badge Status')
                ->placeholder('Tersedia / Dalam tahap pembaruan'),
            Forms\Components\TextInput::make('external_url')
                ->label('Tautan Eksternal (Opsional)')
                ->url(),
            Forms\Components\FileUpload::make('file_path')
                ->label('Upload File Dokumen (PDF / DOCX)')
                ->disk('public')
                ->directory('dokumen')
                ->columnSpanFull(),
            Forms\Components\Textarea::make('description')->label('Keterangan')->rows(3)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')->label('Dokumen')->weight('bold')->searchable(),
                Tables\Columns\TextColumn::make('category')->label('Kategori')->badge()->color('primary'),
                Tables\Columns\TextColumn::make('status_label')->label('Status')->badge()->color('warning'),
                Tables\Columns\IconColumn::make('file_path')->label('File')->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')->options([
                    'kalender_akademik' => 'Kalender Akademik',
                    'panduan_skripsi' => 'Panduan Skripsi / Proyek Akhir',
                    'peraturan_akademik' => 'Peraturan Akademik',
                    'sop_layanan' => 'SOP Layanan Prodi',
                    'formulir' => 'Formulir Administrasi',
                    'spmi' => 'Repository Mutu (SPMI)',
                    'brosur_pmb' => 'Brosur Kurikulum & PMB',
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
            'index' => Pages\ListAcademicDocuments::route('/'),
            'create' => Pages\CreateAcademicDocument::route('/create'),
            'edit' => Pages\EditAcademicDocument::route('/{record}/edit'),
        ];
    }
}