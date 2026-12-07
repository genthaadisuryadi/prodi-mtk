<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FacilityResource\Pages;
use App\Models\Facility;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class FacilityResource extends Resource
{
    protected static ?string $model = Facility::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';

    protected static ?string $navigationGroup = 'Identitas & Profil Prodi';

    protected static ?string $navigationLabel = 'Fasilitas & Lab';

    protected static ?string $pluralModelLabel = 'Fasilitas & Laboratorium';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')->label('Nama Fasilitas / Lab')->required(),
            Forms\Components\Select::make('category')
                ->label('Kategori')
                ->options([
                    'Ruang Kelas & Dosen' => 'Ruang Kelas & Dosen',
                    'Perpustakaan' => 'Perpustakaan',
                    'Laboratorium & AI' => 'Laboratorium & AI',
                    'Inkubator & Kewirausahaan' => 'Inkubator & Kewirausahaan',
                ])
                ->required(),
            Forms\Components\TextInput::make('status_label')->label('Status')->default('Tersedia'),
            Forms\Components\TextInput::make('sort_order')->label('Urutan')->numeric()->default(1),
            Forms\Components\FileUpload::make('photo')
                ->label('Foto Fasilitas')
                ->image()
                ->disk('public')
                ->directory('fasilitas')
                ->columnSpanFull(),
            Forms\Components\Textarea::make('description')->label('Deskripsi')->rows(3)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                Tables\Columns\ImageColumn::make('photo')->label('Foto')->square(),
                Tables\Columns\TextColumn::make('name')->label('Fasilitas')->weight('bold')->searchable(),
                Tables\Columns\TextColumn::make('category')->label('Kategori')->badge()->color('primary'),
                Tables\Columns\TextColumn::make('status_label')->label('Status')->badge()->color('success'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')->options([
                    'Ruang Kelas & Dosen' => 'Ruang Kelas & Dosen',
                    'Perpustakaan' => 'Perpustakaan',
                    'Laboratorium & AI' => 'Laboratorium & AI',
                    'Inkubator & Kewirausahaan' => 'Inkubator & Kewirausahaan',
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
            'index' => Pages\ListFacilities::route('/'),
            'create' => Pages\CreateFacility::route('/create'),
            'edit' => Pages\EditFacility::route('/{record}/edit'),
        ];
    }
}