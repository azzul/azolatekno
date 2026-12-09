<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CustomContentResource\Pages;
use App\Models\CustomContent;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\HtmlString;

class CustomContentResource extends Resource
{
    protected static ?string $model = CustomContent::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationGroup = 'Layanan & Konten';
    protected static ?string $navigationLabel = 'Halaman Layanan / SEO';
    protected static ?string $modelLabel = 'Halaman Layanan / SEO';
    protected static ?int $navigationSort = 3;

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form
            ->schema([
                Section::make('Halaman')
                    ->schema([
                        TextInput::make('judul')
                            ->required()
                            ->maxLength(230)
                            ->label('Judul (Meta Title)')
                            ->live(onBlur: true)
                            ->columnSpanFull(),

                        TextInput::make('slug_content')
                            ->required()
                            ->maxLength(210)
                            ->label('Slug URL')
                            ->helperText('URL ini sudah terindeks Google. Jangan diubah setelah halaman live. Kalau memang harus, pasang 301 redirect dari slug lama.')
                            ->disabled(fn (string $context) => $context === 'edit')
                            ->dehydrated()
                            ->unique(ignoreRecord: true)
                            ->columnSpanFull(),

                        Textarea::make('short_desc')
                            ->required()
                            ->maxLength(500)
                            ->label('Meta Description / Ringkasan')
                            ->helperText('Idealnya 120 sampai 160 karakter dan memuat keyword utama.')
                            ->rows(3)
                            ->live(onBlur: true)
                            ->columnSpanFull(),
                    ])->columns(2),

                Section::make('Keyword')
                    ->description('Satu halaman, satu keyword utama. Keyword sampingan adalah variasi atau topik pendukung di halaman yang sama.')
                    ->schema([
                        TextInput::make('keyword_utama')
                            ->label('Keyword utama')
                            ->placeholder('contoh: jasa pembuatan website solo')
                            ->maxLength(190)
                            ->live(onBlur: true)
                            ->helperText('Dipakai juga sebagai meta keywords. Pastikan tidak sama dengan keyword utama halaman lain (kanibalisasi).')
                            ->columnSpanFull(),

                        TagsInput::make('keyword_sampingan')
                            ->label('Keyword sampingan')
                            ->separator(',')
                            ->placeholder('Ketik lalu tekan Enter')
                            ->columnSpanFull(),

                        Placeholder::make('cek_seo')
                            ->label('Cek SEO otomatis')
                            ->content(fn (Get $get) => static::seoCheck($get))
                            ->columnSpanFull(),
                    ]),

                Section::make('Isi Konten')
                    ->schema([
                        Textarea::make('isi')
                            ->required()
                            ->label('Isi Konten (HTML)')
                            ->helperText('Tulis HTML apa adanya (heading H2 dan H3, paragraf, daftar, tabel). Sengaja bukan editor visual karena editor visual menghapus atribut dan struktur HTML yang sudah ada. Daftar isi dibuat otomatis dari heading H2 dan H3.')
                            ->rows(28)
                            ->extraInputAttributes(['class' => 'font-mono text-xs', 'spellcheck' => 'false'])
                            ->live(onBlur: true)
                            ->columnSpanFull(),

                        Toggle::make('tampilkan_daftar_isi')
                            ->label('Tampilkan daftar isi')
                            ->helperText('Dibuat otomatis dari heading H2 dan H3, dengan tautan jangkar (#) ke tiap bagian. Satu halaman, banyak titik masuk: Google kadang menampilkan tautan "Lompat ke" sesuai judul heading. Itu keputusan Google dan tidak bisa dipaksa.')
                            ->default(true)
                            ->columnSpanFull(),
                    ]),

                Section::make('FAQ')
                    ->description('Pertanyaan dan jawaban di sini tampil di halaman dan otomatis masuk ke JSON-LD FAQPage. FAQ yang sudah ada di dalam isi (HTML microdata) tetap terbaca dan digabung tanpa duplikat.')
                    ->schema([
                        Placeholder::make('faq_di_isi')
                            ->label('FAQ yang sudah ada di dalam isi')
                            ->content(function (Get $get) {
                                $n = count(content_faq_items([], (string) $get('isi')));

                                return $n . ' pertanyaan terdeteksi di dalam isi.';
                            }),

                        Repeater::make('faq')
                            ->label('Tambah FAQ')
                            ->schema([
                                TextInput::make('pertanyaan')
                                    ->label('Pertanyaan')
                                    ->required()
                                    ->maxLength(250)
                                    ->placeholder('Berapa biaya jasa pembuatan website di Solo?'),
                                Textarea::make('jawaban')
                                    ->label('Jawaban')
                                    ->required()
                                    ->rows(3)
                                    ->helperText('Mulai dengan jawaban langsung 1 sampai 2 kalimat, baru penjelasan. Teks biasa, tanpa HTML.'),
                            ])
                            ->itemLabel(fn (array $state): ?string => $state['pertanyaan'] ?? null)
                            ->collapsible()
                            ->reorderableWithButtons()
                            ->addActionLabel('Tambah pertanyaan')
                            ->defaultItems(0)
                            ->columnSpanFull(),
                    ]),

                Section::make('Galeri & Bukti Hasil Pengerjaan (Portofolio)')
                    ->description('Unggah screenshot portofolio, bukti performa penjualan (GMV TikTok Shop, orderan), dashboard ranking SEO, atau foto pengerjaan untuk halaman ini.')
                    ->schema([
                        Repeater::make('gallery')
                            ->label('Daftar Foto / Bukti Pengerjaan')
                            ->schema([
                                Grid::make(2)->schema([
                                    FileUpload::make('image')
                                        ->label('Gambar / Screenshot Bukti')
                                        ->image()
                                        ->acceptedFileTypes([
                                            'image/jpeg',
                                            'image/jpg',
                                            'image/pjpeg',
                                            'image/png',
                                            'image/webp',
                                            'image/gif',
                                            'image/*',
                                        ])
                                        ->directory('custom-content/gallery')
                                        ->required()
                                        ->validationMessages([
                                            'required' => 'Gambar screenshot bukti wajib diunggah.',
                                            'mimetypes' => 'Format file tidak sesuai. Pastikan file adalah gambar asli (.jpg, .jpeg, .png, .webp). Jika hasil screenshot di-rename manual, buka di Paint lalu "Save As" sebagai JPG/PNG.',
                                        ])
                                        ->helperText('Upload gambar (PNG/JPG/WebP/JPEG). Maksimal ukuran sesuai batas upload hosting.'),
                                    TextInput::make('caption')
                                        ->label('Keterangan / Caption Bukti')
                                        ->placeholder('Contoh: Bukti GMV Penjualan Toko TikTok Shop Klien Rp8.000.000')
                                        ->maxLength(255),
                                ]),
                            ])
                            ->itemLabel(fn (array $state): ?string => $state['caption'] ?? 'Gambar Galeri')
                            ->collapsible()
                            ->reorderableWithButtons()
                            ->addActionLabel('Tambah Gambar Bukti')
                            ->defaultItems(0)
                            ->columnSpanFull(),
                    ]),

                Section::make('Pengaturan lain')
                    ->collapsed()
                    ->schema([
                        TextInput::make('kategori_konten')
                            ->label('Kategori Konten')
                            ->helperText('Isi "promo" akan otomatis dirender pakai template promo.'),

                        TextInput::make('page_name')
                            ->label('Nama Halaman (internal)'),

                        TextInput::make('img_content')
                            ->label('Gambar Utama (nama file di img/content/)'),
                        TextInput::make('img_medium')
                            ->label('Gambar Medium (nama file)'),
                        TextInput::make('img_small')
                            ->label('Gambar Kecil (nama file)'),
                    ])->columns(2),
            ]);
    }

    /**
     * Daftar periksa SEO sederhana untuk halaman ini, dihitung dari isian form saat ini.
     */
    protected static function seoCheck(Get $get): HtmlString
    {
        $kw = mb_strtolower(trim((string) $get('keyword_utama')));
        if ($kw === '') {
            return new HtmlString('<span class="text-sm text-gray-500">Isi keyword utama untuk melihat pemeriksaan.</span>');
        }

        $title = mb_strtolower((string) $get('judul'));
        $desc = (string) $get('short_desc');
        $isi = (string) $get('isi');
        $text = mb_strtolower(trim(preg_replace('/\s+/u', ' ', strip_tags($isi))));
        $words = preg_split('/\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $wordCount = count($words);
        $first100 = implode(' ', array_slice($words, 0, 100));

        preg_match_all('/<h2[^>]*>(.*?)<\/h2>/is', $isi, $h2s);
        $inH2 = collect($h2s[1] ?? [])->contains(fn ($h) => str_contains(mb_strtolower(strip_tags($h)), $kw));

        $occurrences = mb_substr_count($text, $kw);
        $kwWords = max(1, count(preg_split('/\s+/u', $kw, -1, PREG_SPLIT_NO_EMPTY)));
        $density = $wordCount > 0 ? round($occurrences * $kwWords / $wordCount * 100, 2) : 0;
        $descLen = mb_strlen(trim($desc));
        $titleLen = mb_strlen(trim((string) $get('judul')));

        $rows = [
            [str_contains($title, $kw), 'Keyword utama ada di judul'],
            [$titleLen > 0 && $titleLen <= 65, "Panjang judul {$titleLen} karakter (maksimal sekitar 65)"],
            [str_contains(mb_strtolower($desc), $kw), 'Keyword utama ada di meta description'],
            [$descLen >= 120 && $descLen <= 160, "Panjang meta description {$descLen} karakter (ideal 120 sampai 160)"],
            [str_contains($first100, $kw), 'Keyword utama muncul di 100 kata pertama isi'],
            [$inH2, 'Keyword utama ada di salah satu heading H2'],
            [$density >= 0.5 && $density <= 2.5, "Kepadatan keyword {$density}% (wajar 0,5% sampai 2,5%), {$occurrences} kali dalam {$wordCount} kata"],
            [$wordCount >= 1200, "Panjang isi {$wordCount} kata (halaman layanan disarankan 1.200 kata atau lebih)"],
        ];

        $html = '<ul class="space-y-1 text-sm">';
        foreach ($rows as [$ok, $label]) {
            $mark = $ok ? '<span style="color:#16a34a">&#10003;</span>' : '<span style="color:#dc2626">&#10007;</span>';
            $html .= '<li>' . $mark . ' ' . e($label) . '</li>';
        }

        return new HtmlString($html . '</ul>');
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                TextColumn::make('judul')->label('Judul')->searchable()->sortable(),
                TextColumn::make('slug_content')->label('Slug')->searchable(),
                TextColumn::make('keyword_utama')->label('Keyword utama')->searchable()->toggleable(),
                TextColumn::make('kategori_konten')->label('Kategori')->sortable(),
                TextColumn::make('updated_at')->label('Diperbarui')->dateTime()->sortable(),
            ])
            ->defaultSort('updated_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCustomContents::route('/'),
            'create' => Pages\CreateCustomContent::route('/create'),
            'edit' => Pages\EditCustomContent::route('/{record}/edit'),
        ];
    }
}
