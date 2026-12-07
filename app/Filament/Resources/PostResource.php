<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PostResource\Pages;
use App\Models\Post;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static ?string $navigationIcon = 'heroicon-o-newspaper';

    protected static ?string $navigationGroup = 'Publikasi & Kemahasiswaan';

    protected static ?string $navigationLabel = 'Berita, Agenda, PkM & HIMA';

    protected static ?string $pluralModelLabel = 'Artikel & Kegiatan Prodi';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('title')
                ->label('Judul')
                ->required()
                ->live(onBlur: true)
                ->afterStateUpdated(fn (Forms\Set $set, ?string $state) => $set('slug', Str::slug((string) $state)))
                ->columnSpanFull(),
            Forms\Components\TextInput::make('slug')->label('Slug URL')->required()->unique(ignoreRecord: true),
            Forms\Components\Select::make('type')
                ->label('Kanal / Kategori')
                ->options([
                    'berita' => 'Berita Terbaru',
                    'agenda' => 'Agenda Kegiatan / Workshop',
                    'pkm' => 'Pengabdian kepada Masyarakat (PkM)',
                    'hima' => 'Himpunan Mahasiswa (HIMA)',
                    'prestasi_mahasiswa' => 'Prestasi & Karya Inovatif Mahasiswa',
                ])
                ->required(),
            Forms\Components\DatePicker::make('event_date')->label('Tanggal Publikasi / Kegiatan')->default(now()),
            Forms\Components\TextInput::make('status_label')->label('Label Singkat')->placeholder('Contoh: Nasional / Workshop AI'),
            Forms\Components\Toggle::make('is_published')->label('Tampilkan di Portal Publik')->default(true),
            Forms\Components\FileUpload::make('thumbnail')
                ->label('Upload Gambar Utama')
                ->image()
                ->disk('public')
                ->directory('posts')
                ->columnSpanFull(),
            Forms\Components\Textarea::make('excerpt')->label('Ringkasan Singkat')->rows(2)->columnSpanFull(),
            Forms\Components\RichEditor::make('content')->label('Isi Lengkap')->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('event_date', 'desc')
            ->columns([
                Tables\Columns\ImageColumn::make('thumbnail')->label('Gambar')->square(),
                Tables\Columns\TextColumn::make('title')->label('Judul')->weight('bold')->limit(45)->searchable(),
                Tables\Columns\TextColumn::make('type')->label('Kanal')->badge()->color('primary'),
                Tables\Columns\TextColumn::make('event_date')->label('Tanggal')->date('d M Y')->sortable(),
                Tables\Columns\IconColumn::make('is_published')->label('Publik')->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')->options([
                    'berita' => 'Berita',
                    'agenda' => 'Agenda',
                    'pkm' => 'PkM',
                    'hima' => 'HIMA',
                    'prestasi_mahasiswa' => 'Prestasi & Karya Mahasiswa',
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
            'index' => Pages\ListPosts::route('/'),
            'create' => Pages\CreatePost::route('/create'),
            'edit' => Pages\EditPost::route('/{record}/edit'),
        ];
    }
}