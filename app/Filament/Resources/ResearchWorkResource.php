<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ResearchWorkResource\Pages;
use App\Models\ResearchWork;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ResearchWorkResource extends Resource
{
    protected static ?string $model = ResearchWork::class;

    protected static ?string $navigationIcon = 'heroicon-o-beaker';

    protected static ?string $navigationGroup = 'SDM & Riset';

    protected static ?string $navigationLabel = 'Riset, HKI, OJS & Mitra';

    protected static ?string $pluralModelLabel = 'Riset, Publikasi & Mitra';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('title')->label('Judul Karya / Jurnal / Kerja Sama')->required()->columnSpanFull(),
            Forms\Components\Select::make('category')
                ->label('Kategori')
                ->options([
                    'publikasi_ilmiah' => 'Publikasi Ilmiah & Buku Ajar',
                    'hki' => 'Kekayaan Intelektual (HKI)',
                    'ojs_jurnal' => 'Jurnal Ilmiah Prodi (OJS)',
                    'kerjasama_mou' => 'Kerja Sama & Mitra (MoU/MoA)',
                ])
                ->required(),
            Forms\Components\TextInput::make('year')->label('Tahun')->numeric()->default(date('Y')),
            Forms\Components\TextInput::make('authors')->label('Penulis / Pengusul'),
            Forms\Components\TextInput::make('venue_or_partner')->label('Nama Jurnal / Lembaga Mitra'),
            Forms\Components\TextInput::make('status_label')->label('Status')->placeholder('Terbit / Dalam tahap pengembangan'),
            Forms\Components\TextInput::make('external_url')->label('Tautan DOI / OJS / Dokumen')->url(),
            Forms\Components\Textarea::make('summary')->label('Ringkasan')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('year', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('title')->label('Judul')->weight('bold')->limit(50)->searchable(),
                Tables\Columns\TextColumn::make('category')->label('Kategori')->badge()->color('primary'),
                Tables\Columns\TextColumn::make('year')->label('Tahun')->sortable(),
                Tables\Columns\TextColumn::make('status_label')->label('Status')->badge()->color('warning'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')->options([
                    'publikasi_ilmiah' => 'Publikasi Ilmiah',
                    'hki' => 'HKI',
                    'ojs_jurnal' => 'Jurnal OJS',
                    'kerjasama_mou' => 'Kerja Sama MoU/MoA',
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
            'index' => Pages\ListResearchWorks::route('/'),
            'create' => Pages\CreateResearchWork::route('/create'),
            'edit' => Pages\EditResearchWork::route('/{record}/edit'),
        ];
    }
}