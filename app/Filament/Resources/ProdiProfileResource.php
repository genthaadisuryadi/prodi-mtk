<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProdiProfileResource\Pages;
use App\Models\ProdiProfile;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProdiProfileResource extends Resource
{
    protected static ?string $model = ProdiProfile::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-library';

    protected static ?string $navigationGroup = 'Identitas & Profil Prodi';

    protected static ?string $navigationLabel = 'Profil & Pengaturan Prodi';

    protected static ?string $pluralModelLabel = 'Profil & Pengaturan Prodi';

    protected static ?int $navigationSort = 1;

    public static function canCreate(): bool
    {
        return ProdiProfile::count() === 0;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Tabs::make('Pengaturan Portal Prodi')
                ->columnSpanFull()
                ->tabs([
                    Forms\Components\Tabs\Tab::make('Identitas & Hero')
                        ->schema([
                            Forms\Components\TextInput::make('prodi_name')
                                ->label('Nama Program Studi')
                                ->required(),
                            Forms\Components\TextInput::make('university_name')
                                ->label('Nama Universitas')
                                ->required(),
                            Forms\Components\TextInput::make('tagline_headline')
                                ->label('Headline Utama Hero')
                                ->required()
                                ->columnSpanFull(),
                            Forms\Components\Textarea::make('tagline_subheadline')
                                ->label('Sub-headline Hero')
                                ->rows(3)
                                ->columnSpanFull(),
                        ])->columns(2),

                    Forms\Components\Tabs\Tab::make('Sambutan Kaprodi')
                        ->schema([
                            Forms\Components\TextInput::make('kaprodi_name')
                                ->label('Nama Kaprodi (beserta gelar)'),
                            Forms\Components\TextInput::make('kaprodi_status_label')
                                ->label('Badge Status Konten')
                                ->placeholder('Contoh: Menunggu naskah final Kaprodi / Resmi'),
                            Forms\Components\FileUpload::make('kaprodi_photo')
                                ->label('Foto Kaprodi')
                                ->image()
                                ->disk('public')
                                ->directory('kaprodi')
                                ->columnSpanFull(),
                            Forms\Components\Textarea::make('kaprodi_welcome')
                                ->label('Naskah Sambutan Kaprodi')
                                ->rows(6)
                                ->columnSpanFull(),
                        ])->columns(2),

                    Forms\Components\Tabs\Tab::make('Visi, Misi & Nilai GREAT')
                        ->schema([
                            Forms\Components\Textarea::make('vision')
                                ->label('Visi Program Studi')
                                ->rows(3)
                                ->required(),
                            Forms\Components\Repeater::make('missions')
                                ->label('Daftar Misi')
                                ->simple(
                                    Forms\Components\Textarea::make('mission')
                                        ->rows(2)
                                        ->required()
                                )
                                ->addActionLabel('Tambah Misi'),
                            Forms\Components\Repeater::make('great_values')
                                ->label('Nilai Dasar GREAT')
                                ->schema([
                                    Forms\Components\TextInput::make('code')->label('Huruf')->maxLength(2)->required(),
                                    Forms\Components\TextInput::make('name')->label('Nilai')->required(),
                                    Forms\Components\Textarea::make('desc')->label('Penjelasan')->rows(2)->required()->columnSpanFull(),
                                ])->columns(2),
                            Forms\Components\Repeater::make('governance_pillars')
                                ->label('5 Pilar Good University Governance')
                                ->schema([
                                    Forms\Components\TextInput::make('title')->label('Pilar')->required(),
                                    Forms\Components\Textarea::make('desc')->label('Penjelasan')->rows(2)->required(),
                                ]),
                        ]),

                    Forms\Components\Tabs\Tab::make('Akreditasi BAN-PT')
                        ->schema([
                            Forms\Components\TextInput::make('accreditation_status')
                                ->label('Status Akreditasi')
                                ->required(),
                            Forms\Components\TextInput::make('accreditation_sk')
                                ->label('Nomor SK / Keterangan Akreditasi'),
                            Forms\Components\FileUpload::make('accreditation_certificate_path')
                                ->label('File Sertifikat / SK Akreditasi (PDF/Gambar)')
                                ->disk('public')
                                ->directory('akreditasi')
                                ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png'])
                                ->columnSpanFull(),
                        ])->columns(2),

                    Forms\Components\Tabs\Tab::make('Kontak, Peta & PMB')
                        ->schema([
                            Forms\Components\Textarea::make('address')
                                ->label('Alamat Kampus')
                                ->rows(2)
                                ->columnSpanFull(),
                            Forms\Components\TextInput::make('phone')->label('Telepon Resmi'),
                            Forms\Components\TextInput::make('whatsapp')->label('Nomor WhatsApp (628...)'),
                            Forms\Components\TextInput::make('email')->label('Email Prodi')->email(),
                            Forms\Components\TextInput::make('operational_hours')->label('Jam Operasional'),
                            Forms\Components\Textarea::make('maps_embed_url')
                                ->label('URL Embed Google Maps (src iframe)')
                                ->rows(2)
                                ->columnSpanFull(),
                            Forms\Components\Section::make('Informasi PMB UCIC')
                                ->schema([
                                    Forms\Components\TextInput::make('pmb_info.jalur_masuk')->label('Jalur Masuk'),
                                    Forms\Components\Textarea::make('pmb_info.biaya_studi')->label('Info Biaya Studi')->rows(2),
                                    Forms\Components\TextInput::make('pmb_info.pmb_url')->label('URL Pendaftaran Online PMB')->url(),
                                    Forms\Components\TextInput::make('pmb_info.cta_text')->label('Teks Tombol CTA PMB'),
                                ])->columns(2),
                            Forms\Components\Repeater::make('social_links')
                                ->label('Media Sosial Resmi')
                                ->schema([
                                    Forms\Components\TextInput::make('platform')->label('Platform')->required(),
                                    Forms\Components\TextInput::make('label')->label('Nama Akun / Handle')->required(),
                                    Forms\Components\TextInput::make('url')->label('Tautan URL')->url()->required(),
                                ])->columns(3)->columnSpanFull(),
                            Forms\Components\Repeater::make('quick_links')
                                ->label('Quick Links Ekosistem UCIC')
                                ->schema([
                                    Forms\Components\TextInput::make('title')->label('Judul')->required(),
                                    Forms\Components\TextInput::make('subtitle')->label('Keterangan Singkat')->required(),
                                    Forms\Components\TextInput::make('url')->label('URL Tujuan')->url()->required(),
                                ])->columns(3)->columnSpanFull(),
                        ])->columns(2),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('prodi_name')->label('Program Studi')->weight('bold'),
                Tables\Columns\TextColumn::make('kaprodi_status_label')->label('Status Sambutan Kaprodi')->badge()->color('warning'),
                Tables\Columns\TextColumn::make('accreditation_status')->label('Akreditasi')->badge()->color('success'),
                Tables\Columns\TextColumn::make('updated_at')->label('Terakhir Diperbarui')->dateTime('d M Y H:i'),
            ])
            ->actions([
                Tables\Actions\EditAction::make()->label('Kelola Profil'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProdiProfiles::route('/'),
            'create' => Pages\CreateProdiProfile::route('/create'),
            'edit' => Pages\EditProdiProfile::route('/{record}/edit'),
        ];
    }
}