<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LearningOutcomeResource\Pages;
use App\Models\LearningOutcome;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class LearningOutcomeResource extends Resource
{
    protected static ?string $model = LearningOutcome::class;

    protected static ?string $navigationIcon = 'heroicon-o-check-badge';

    protected static ?string $navigationGroup = 'Akademik & Kurikulum';

    protected static ?string $navigationLabel = 'Capaian Pembelajaran (CPL)';

    protected static ?string $pluralModelLabel = 'Capaian Pembelajaran Lulusan';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('code')->label('Kode CPL')->placeholder('CPL01')->required(),
            Forms\Components\TextInput::make('aspect')->label('Aspek (Sikap / Pengetahuan / Keterampilan)')->required(),
            Forms\Components\TextInput::make('reference_framework')->label('Acuan Standar')->placeholder('SN-Dikti, KKNI Level 6, I-MES'),
            Forms\Components\TextInput::make('sort_order')->label('Urutan')->numeric()->default(1),
            Forms\Components\Textarea::make('description')->label('Rumusan CPL')->rows(4)->required()->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                Tables\Columns\TextColumn::make('code')->label('Kode')->badge()->color('primary'),
                Tables\Columns\TextColumn::make('aspect')->label('Aspek')->weight('bold')->searchable(),
                Tables\Columns\TextColumn::make('reference_framework')->label('Acuan'),
                Tables\Columns\TextColumn::make('description')->label('Rumusan')->limit(60),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLearningOutcomes::route('/'),
            'create' => Pages\CreateLearningOutcome::route('/create'),
            'edit' => Pages\EditLearningOutcome::route('/{record}/edit'),
        ];
    }
}