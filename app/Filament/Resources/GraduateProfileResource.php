<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GraduateProfileResource\Pages;
use App\Models\GraduateProfile;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class GraduateProfileResource extends Resource
{
    protected static ?string $model = GraduateProfile::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?string $navigationGroup = 'Identitas & Profil Prodi';

    protected static ?string $navigationLabel = 'Profil Lulusan (PL)';

    protected static ?string $pluralModelLabel = 'Profil Lulusan';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('code')->label('Kode')->placeholder('PL01')->required(),
            Forms\Components\TextInput::make('title')->label('Nama Profil Lulusan')->required(),
            Forms\Components\TextInput::make('icon')->label('Nama Ikon (opsional)'),
            Forms\Components\TextInput::make('sort_order')->label('Urutan')->numeric()->default(1),
            Forms\Components\Textarea::make('description')->label('Deskripsi Kompetensi')->rows(4)->required()->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                Tables\Columns\TextColumn::make('code')->label('Kode')->badge()->color('primary'),
                Tables\Columns\TextColumn::make('title')->label('Profil Lulusan')->weight('bold')->searchable(),
                Tables\Columns\TextColumn::make('description')->label('Deskripsi')->limit(70),
                Tables\Columns\TextColumn::make('sort_order')->label('Urutan')->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListGraduateProfiles::route('/'),
            'create' => Pages\CreateGraduateProfile::route('/create'),
            'edit' => Pages\EditGraduateProfile::route('/{record}/edit'),
        ];
    }
}