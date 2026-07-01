<?php

namespace App\Filament\Resources\AdminEbooks\Tables;

use App\Models\Ebook;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class AdminEbooksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('cover_image')
                    ->label('Cover')
                    ->disk('public_media')
                    ->height(64)
                    ->width(48)
                    ->defaultImageUrl(asset('assets/image/image-placeholder.webp'))
                    ->extraImgAttributes(['class' => 'rounded object-cover']),

                TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->sortable()
                    ->wrap()
                    ->description(fn (Ebook $record): string => $record->author ?? ''),

                TextColumn::make('categoryRelation.name')
                    ->label('Kategori')
                    ->badge()
                    ->color('warning')
                    ->sortable(),

                TextColumn::make('pages')
                    ->label('Halaman')
                    ->suffix(' hal')
                    ->sortable()
                    ->alignCenter(),

                TextColumn::make('published_year')
                    ->label('Tahun')
                    ->sortable()
                    ->alignCenter(),

                ToggleColumn::make('is_active')
                    ->label('Aktif')
                    ->alignCenter(),

                TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable()
                    ->alignCenter(),

                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('sort_order')
            ->filters([
                TernaryFilter::make('is_active')
                    ->label('Status')
                    ->trueLabel('Aktif saja')
                    ->falseLabel('Nonaktif saja')
                    ->native(false),

                SelectFilter::make('category_id')
                    ->label('Kategori')
                    ->relationship('categoryRelation', 'name')
                    ->searchable()
                    ->preload()
                    ->native(false),
            ])
            ->recordActions([
                Action::make('qrcode')
                    ->label('QR Code')
                    ->icon(Heroicon::OutlinedQrCode)
                    ->color('info')
                    ->modalHeading(fn (Ebook $record): string => 'QR Code — ' . $record->title)
                    ->modalDescription('Scan QR code ini untuk membuka halaman baca e-book.')
                    ->modalContent(function (Ebook $record) {
                        if (empty($record->read_token)) {
                            $record->update([
                                'read_token' => Ebook::generateUniqueToken(),
                            ]);
                        }

                        $url = $record->read_url;

                        $qrSvg = QrCode::format('svg')
                            ->size(174)
                            ->margin(0)
                            ->errorCorrection('H')
                            ->generate($url);

                        return view('filament.ebooks.qrcode-modal', [
                            'qrSvg'       => $qrSvg,
                            'url'         => $url,
                            'title'       => $record->title,
                            'downloadUrl' => route('admin.ebook.qr.download', $record),
                        ]);
                    })
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Tutup')
                    ->modalWidth('md'),

                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateIcon(Heroicon::OutlinedBookOpen)
            ->emptyStateHeading('Belum ada E-Book')
            ->emptyStateDescription('Mulai tambahkan e-book pertama Anda.')
            ->emptyStateActions([
                CreateAction::make()->label('Tambah E-Book'),
            ]);
    }
}
