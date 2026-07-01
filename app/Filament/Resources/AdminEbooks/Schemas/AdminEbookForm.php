<?php

namespace App\Filament\Resources\AdminEbooks\Schemas;

use App\Models\Category;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Smalot\PdfParser\Parser;

class AdminEbookForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            TextInput::make('title')
                ->label('Judul E-Book')
                ->required()
                ->maxLength(255)
                ->columnSpanFull(),

            Textarea::make('synopsis')
                ->label('Sinopsis')
                ->rows(4)
                ->columnSpanFull()
                ->helperText('Sinopsis singkat untuk ditampilkan di modal detail e-book'),

            TextInput::make('author')
                ->label('Penulis')
                ->maxLength(255),

            Select::make('category_id')
                ->label('Kategori')
                ->relationship('categoryRelation', 'name')
                ->searchable()
                ->preload()
                ->native(false)
                ->createOptionForm([
                    TextInput::make('name')
                        ->label('Nama Kategori')
                        ->required()
                        ->maxLength(255),
                ])
                ->createOptionUsing(function (array $data): int {
                    return Category::create([
                        'name' => $data['name'],
                        'slug' => \Illuminate\Support\Str::slug($data['name']),
                    ])->id;
                }),

            FileUpload::make('file_path')
                ->label('File PDF E-Book')
                ->required()
                ->disk('private')
                ->directory('ebooks')
                ->visibility('private')
                ->acceptedFileTypes(['application/pdf'])
                ->maxSize(51200)
                ->helperText('PDF maks 50MB. Disimpan private.')
                ->columnSpanFull()
                ->afterStateUpdated(function (Get $get, Set $set, $state) {
                    if (blank($state)) {
                        return;
                    }

                    if (is_string($state)) {
                        return;
                    }

                    try {
                        $tmpPath = $state->getRealPath();

                        $parser = new Parser();
                        $pdf    = $parser->parseFile($tmpPath);
                        $pages  = count($pdf->getPages());

                        $set('pages', $pages > 0 ? $pages : null);
                    } catch (\Throwable) {
                        $set('pages', null);
                    }
                })
                ->live(),

            TextInput::make('pages')
                ->label('Total Halaman')
                ->numeric()
                ->minValue(1)
                ->helperText('Terisi otomatis saat upload PDF. Bisa diubah manual.')
                ->columnSpanFull(),

            TextInput::make('published_year')
                ->label('Tahun Terbit')
                ->numeric()
                ->minValue(2000)
                ->maxValue((int) date('Y')),

            TextInput::make('sort_order')
                ->label('Urutan Tampil')
                ->numeric()
                ->default(0)
                ->helperText('Angka kecil tampil lebih dulu')
                ->columnSpanFull(),

            Toggle::make('is_active')
                ->label('Tampilkan di halaman publik')
                ->default(true)
                ->onColor('success')
                ->offColor('danger')
                ->columnSpanFull(),

            FileUpload::make('cover_image')
                ->label('Gambar Sampul')
                ->image()
                ->disk('public_media')
                ->directory('ebooks/covers')
                ->visibility('public')
                ->imagePreviewHeight('220')
                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                ->maxSize(2048)
                ->helperText('JPG, PNG, WEBP. Maks 2MB.'),

        ]);
    }
}
