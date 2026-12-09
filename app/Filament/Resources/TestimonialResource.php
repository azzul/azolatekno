<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TestimonialResource\Pages;
use App\Models\Testimonial;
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
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TestimonialResource extends Resource
{
    protected static ?string $model = Testimonial::class;

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-bottom-center-text';
    protected static ?string $navigationGroup = 'Portofolio & Klien';
    protected static ?string $navigationLabel = 'Testimoni';
    protected static ?string $modelLabel = 'Testimoni';
    protected static ?string $pluralModelLabel = 'Testimoni Klien';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Detail Testimoni')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('name')
                                ->label('Nama Klien / Pemberi Ulasan')
                                ->required()
                                ->placeholder('Contoh: Altratex Group, Tarmuji, Hanifan')
                                ->maxLength(255),

                            TextInput::make('context')
                                ->label('Jabatan / Keterangan Profil')
                                ->placeholder('Contoh: Owner Fajar Rentcar, Local Guide Google Maps')
                                ->maxLength(255),
                        ]),

                        Textarea::make('quote')
                            ->label('Isi Testimoni / Ulasan Klien')
                            ->required()
                            ->rows(4)
                            ->columnSpanFull(),

                        Grid::make(3)->schema([
                            Select::make('rating')
                                ->label('Rating')
                                ->options([
                                    5 => '★★★★★ (5 Bintang)',
                                    4 => '★★★★☆ (4 Bintang)',
                                    3 => '★★★☆☆ (3 Bintang)',
                                ])
                                ->default(5)
                                ->required(),

                            TextInput::make('order')
                                ->label('Urutan Tampil')
                                ->numeric()
                                ->default(0)
                                ->helperText('Angka lebih kecil tampil lebih awal.'),

                            Toggle::make('is_active')
                                ->label('Tampilkan di Website')
                                ->default(true),
                        ]),

                        FileUpload::make('avatar')
                            ->label('Foto Profil / Logo Klien (Opsional)')
                            ->image()
                            ->directory('testimonials')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Klien')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('context')
                    ->label('Jabatan / Info')
                    ->searchable(),

                TextColumn::make('quote')
                    ->label('Isi Ulasan')
                    ->limit(70)
                    ->tooltip(fn ($record) => $record->quote)
                    ->searchable(),

                TextColumn::make('rating')
                    ->label('Rating')
                    ->formatStateUsing(fn ($state) => str_repeat('★', (int) $state))
                    ->color('warning'),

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
            'index' => Pages\ListTestimonials::route('/'),
            'create' => Pages\CreateTestimonial::route('/create'),
            'edit' => Pages\EditTestimonial::route('/{record}/edit'),
        ];
    }
}
