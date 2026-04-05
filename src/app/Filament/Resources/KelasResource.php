<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KelasResource\Pages;
use App\Models\Kelas;
use App\Models\Guru;
use App\Models\TahunAjaran;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class KelasResource extends Resource
{
    protected static ?string $model = Kelas::class;
    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationLabel = 'Data Kelas';
    protected static ?string $navigationGroup = 'Master Data';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('tahun_ajaran_id')
                ->label('Tahun Ajaran')
                ->options(TahunAjaran::pluck('nama', 'id'))
                ->required(),
            Forms\Components\Select::make('wali_kelas_id')
                ->label('Wali Kelas')
                ->options(Guru::where('is_aktif', true)->pluck('nama', 'id'))
                ->searchable()
                ->nullable(),
            Forms\Components\TextInput::make('nama')
                ->label('Nama Kelas')
                ->required()
                ->placeholder('X RPL 1'),
            Forms\Components\Select::make('tingkat')
                ->label('Tingkat')
                ->options(['X' => 'X', 'XI' => 'XI', 'XII' => 'XII'])
                ->required(),
            Forms\Components\TextInput::make('jurusan')
                ->label('Jurusan')
                ->placeholder('RPL, TKJ, AKL...'),
            Forms\Components\TextInput::make('kapasitas')
                ->label('Kapasitas')
                ->numeric()
                ->default(36),
            Forms\Components\Toggle::make('is_aktif')
                ->label('Aktif')
                ->default(true),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama Kelas')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('tingkat')
                    ->label('Tingkat')
                    ->badge(),
                Tables\Columns\TextColumn::make('jurusan')
                    ->label('Jurusan'),
                Tables\Columns\TextColumn::make('waliKelas.nama')
                    ->label('Wali Kelas')
                    ->searchable(),
                Tables\Columns\TextColumn::make('tahunAjaran.nama')
                    ->label('Tahun Ajaran'),
                Tables\Columns\TextColumn::make('siswa_count')
                    ->label('Jumlah Siswa')
                    ->counts('siswa'),
                Tables\Columns\IconColumn::make('is_aktif')
                    ->label('Aktif')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('tingkat')
                    ->options(['X' => 'X', 'XI' => 'XI', 'XII' => 'XII']),
                Tables\Filters\SelectFilter::make('tahun_ajaran_id')
                    ->label('Tahun Ajaran')
                    ->options(TahunAjaran::pluck('nama', 'id')),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListKelas::route('/'),
            'create' => Pages\CreateKelas::route('/create'),
            'edit'   => Pages\EditKelas::route('/{record}/edit'),
        ];
    }
}
