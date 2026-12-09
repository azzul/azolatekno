<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ClientResource\Pages;
use App\Models\CaseStudy;
use App\Models\Client;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ClientResource extends Resource
{
    protected static ?string $model = Client::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationGroup = 'Portofolio & Klien';
    protected static ?string $navigationLabel = 'Daftar Klien';
    protected static ?string $modelLabel = 'Klien';
    protected static ?string $pluralModelLabel = 'Daftar Klien';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Informasi Klien')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('name')
                                ->label('Nama Klien / Bisnis')
                                ->required()
                                ->maxLength(255),

                            TextInput::make('sector')
                                ->label('Sektor / Bidang Industri')
                                ->required()
                                ->placeholder('Contoh: Rental Mobil Jakarta, Tekstil, dll.')
                                ->maxLength(255),
                        ]),

                        Textarea::make('description')
                            ->label('Deskripsi Solusi / Layanan yang Diberikan')
                            ->required()
                            ->rows(3)
                            ->columnSpanFull(),

                        Grid::make(2)->schema([
                            TextInput::make('website')
                                ->label('URL Website Klien')
                                ->url()
                                ->placeholder('https://...')
                                ->maxLength(255),

                            Select::make('slug')
                                ->label('Tautkan ke Halaman Studi Kasus')
                                ->options(fn () => CaseStudy::pluck('name', 'slug')->toArray())
                                ->searchable()
                                ->placeholder('Pilih studi kasus (opsional)')
                                ->helperText('Jika dipilih, kartu klien di halaman web akan menampilkan tombol "Lihat Studi Kasus".'),
                        ]),

                        Grid::make(3)->schema([
                            FileUpload::make('logo')
                                ->label('Logo Klien')
                                ->image()
                                ->directory('client')
                                ->helperText('Boleh dikosongkan. Jika kosong, sistem otomatis menampilkan inisial nama klien.')
                                ->columnSpan(2),

                            Grid::make(1)->schema([
                                TextInput::make('order')
                                    ->label('Urutan Tampil')
                                    ->numeric()
                                    ->default(0)
                                    ->helperText('Angka lebih kecil tampil lebih awal.'),

                                Toggle::make('is_active')
                                    ->label('Tampilkan di Website')
                                    ->default(true),
                            ])->columnSpan(1),
                        ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('logo')
                    ->label('Logo')
                    ->getStateUsing(function ($record) {
                        if (empty($record->logo)) {
                            return null;
                        }
                        if (str_starts_with($record->logo, 'http') || str_starts_with($record->logo, 'img/')) {
                            return asset($record->logo);
                        }
                        return asset('storage/' . $record->logo);
                    })
                    ->height(36),

                TextColumn::make('name')
                    ->label('Nama Klien')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('sector')
                    ->label('Sektor')
                    ->badge()
                    ->searchable(),

                TextColumn::make('slug')
                    ->label('Studi Kasus')
                    ->badge()
                    ->color(fn ($state) => $state ? 'success' : 'gray')
                    ->formatStateUsing(fn ($state) => $state ? 'Ada' : 'Belum Ada'),

                TextColumn::make('website')
                    ->label('Website')
                    ->url(fn ($record) => $record->website)
                    ->openUrlInNewTab()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('order')
                    ->label('Urutan')
                    ->sortable(),

                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean()
                    ->sortable(),
            ])
            ->defaultSort('order', 'asc')
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Status Aktif'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListClients::route('/'),
            'create' => Pages\CreateClient::route('/create'),
            'edit' => Pages\EditClient::route('/{record}/edit'),
        ];
    }
}
