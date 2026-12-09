<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CaseStudyResource\Pages;
use App\Models\CaseStudy;
use App\Models\Produk;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\TagsInput;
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
use Illuminate\Support\Str;

class CaseStudyResource extends Resource
{
    protected static ?string $model = CaseStudy::class;

    protected static ?string $navigationIcon = 'heroicon-o-presentation-chart-line';
    protected static ?string $navigationGroup = 'Portofolio & Klien';
    protected static ?string $navigationLabel = 'Studi Kasus / Use Case';
    protected static ?string $modelLabel = 'Studi Kasus';
    protected static ?string $pluralModelLabel = 'Studi Kasus / Use Case';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Tabs::make('Studi Kasus')
                    ->tabs([
                        Tabs\Tab::make('1. Informasi Klien & Ringkasan')
                            ->schema([
                                Grid::make(2)->schema([
                                    TextInput::make('name')
                                        ->label('Nama Klien')
                                        ->required()
                                        ->maxLength(255)
                                        ->live(onBlur: true)
                                        ->afterStateUpdated(function (string $operation, $state, Forms\Set $set) {
                                            if ($operation === 'create' && filled($state)) {
                                                $set('slug', Str::slug($state));
                                            }
                                        }),

                                    TextInput::make('slug')
                                        ->label('Slug URL (/klien-kami/{slug})')
                                        ->required()
                                        ->unique(ignoreRecord: true)
                                        ->maxLength(255)
                                        ->helperText('Contoh: fajar-rent-car-website-seo-ads'),
                                ]),

                                Grid::make(3)->schema([
                                    TextInput::make('sector')
                                        ->label('Sektor Industri')
                                        ->placeholder('Contoh: Rental Mobil & Transportasi'),

                                    TextInput::make('city')
                                        ->label('Kota / Wilayah')
                                        ->placeholder('Contoh: Jakarta / Solo'),

                                    TextInput::make('website')
                                        ->label('Website Klien')
                                        ->url()
                                        ->placeholder('https://...'),
                                ]),

                                Textarea::make('hero_subtitle')
                                    ->label('Ringkasan Utama (Hero Subtitle)')
                                    ->rows(3)
                                    ->columnSpanFull()
                                    ->helperText('Tampil di bawah judul studi kasus di halaman web.'),

                                Grid::make(3)->schema([
                                    FileUpload::make('logo')
                                        ->label('Logo Klien')
                                        ->image()
                                        ->directory('client')
                                        ->columnSpan(2),

                                    Grid::make(1)->schema([
                                        TextInput::make('order')
                                            ->label('Urutan')
                                            ->numeric()
                                            ->default(0),

                                        Toggle::make('is_active')
                                            ->label('Publikasikan')
                                            ->default(true),
                                    ])->columnSpan(1),
                                ]),
                            ]),

                        Tabs\Tab::make('2. Solusi & Hasil')
                            ->schema([
                                TagsInput::make('services')
                                    ->label('Layanan yang Diberikan (Tags)')
                                    ->placeholder('Ketik nama layanan lalu tekan Enter')
                                    ->helperText('Contoh: Pembuatan Website, SEO Google & AI, Google Ads'),

                                Repeater::make('challenge')
                                    ->label('Tantangan Awal Klien')
                                    ->simple(
                                        Textarea::make('paragraph')
                                            ->label('Paragraf Tantangan')
                                            ->rows(2)
                                            ->required()
                                    )
                                    ->defaultItems(1),

                                TextInput::make('solution_intro')
                                    ->label('Pengantar Solusi Azolatekno')
                                    ->placeholder('Contoh: Tim Azolatekno menangani pembuatan sekaligus optimasi digital, meliputi:')
                                    ->columnSpanFull(),

                                Repeater::make('solution_points')
                                    ->label('Poin Solusi Azolatekno')
                                    ->simple(
                                        TextInput::make('point')
                                            ->label('Poin Solusi')
                                            ->required()
                                    )
                                    ->defaultItems(2),

                                Repeater::make('results')
                                    ->label('Hasil / Pencapaian Nyata')
                                    ->simple(
                                        TextInput::make('result')
                                            ->label('Pencapaian')
                                            ->required()
                                    )
                                    ->defaultItems(2),

                                Repeater::make('related_products')
                                    ->label('Layanan Terkait Azolatekno')
                                    ->schema([
                                        Grid::make(2)->schema([
                                            Select::make('slug')
                                                ->label('Pilih Produk/Layanan')
                                                ->options(fn () => Produk::pluck('nama_produk', 'slug_produk')->toArray())
                                                ->searchable()
                                                ->required(),
                                            TextInput::make('label')
                                                ->label('Label Tombol')
                                                ->placeholder('Contoh: Jasa SEO Google & AI')
                                                ->required(),
                                        ]),
                                    ])
                                    ->defaultItems(0)
                                    ->collapsible(),
                            ]),

                        Tabs\Tab::make('3. FAQ & SEO Meta')
                            ->schema([
                                Repeater::make('faqs')
                                    ->label('FAQ Studi Kasus')
                                    ->schema([
                                        TextInput::make('q')
                                            ->label('Pertanyaan (Question)')
                                            ->required(),
                                        Textarea::make('a')
                                            ->label('Jawaban (Answer)')
                                            ->rows(2)
                                            ->required(),
                                    ])
                                    ->defaultItems(0)
                                    ->collapsible(),

                                Section::make('Pengaturan SEO Meta (Google & Media Sosial)')
                                    ->schema([
                                        Grid::make(2)->schema([
                                            TextInput::make('meta.title')
                                                ->label('Meta Title')
                                                ->maxLength(255),
                                            TextInput::make('meta.keywords')
                                                ->label('Meta Keywords')
                                                ->maxLength(255),
                                        ]),
                                        Textarea::make('meta.description')
                                            ->label('Meta Description')
                                            ->rows(2),
                                        Grid::make(2)->schema([
                                            TextInput::make('meta.og_title')
                                                ->label('OG Title (Medsos)'),
                                            TextInput::make('meta.og_image')
                                                ->label('OG Image URL / Path')
                                                ->default('img/share-azolatekno.jpg'),
                                        ]),
                                        Textarea::make('meta.og_description')
                                            ->label('OG Description (Medsos)')
                                            ->rows(2),
                                    ])
                                    ->collapsible(),
                            ]),
                    ])
                    ->columnSpanFull(),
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
                    ->label('URL Slug')
                    ->formatStateUsing(fn ($state) => '/klien-kami/' . $state)
                    ->color('primary'),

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
            'index' => Pages\ListCaseStudies::route('/'),
            'create' => Pages\CreateCaseStudy::route('/create'),
            'edit' => Pages\EditCaseStudy::route('/{record}/edit'),
        ];
    }
}
