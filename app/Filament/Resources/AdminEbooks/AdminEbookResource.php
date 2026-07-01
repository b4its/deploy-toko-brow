<?php

namespace App\Filament\Resources\AdminEbooks;

use App\Filament\Resources\AdminEbooks\Pages\CreateAdminEbook;
use App\Filament\Resources\AdminEbooks\Pages\EditAdminEbook;
use App\Filament\Resources\AdminEbooks\Pages\ListAdminEbooks;
use App\Filament\Resources\AdminEbooks\Schemas\AdminEbookForm;
use App\Filament\Resources\AdminEbooks\Tables\AdminEbooksTable;
use App\Models\Ebook;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AdminEbookResource extends Resource
{
    protected static ?string $model = Ebook::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBookOpen;

    protected static ?string $navigationLabel = 'E-Book';

    protected static ?string $modelLabel = 'E-Book';
    protected static ?string $slug = 'daftar-ebook';

    protected static ?string $pluralModelLabel = 'Daftar E-Book';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return AdminEbookForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AdminEbooksTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListAdminEbooks::route('/'),
            // 'create' => CreateAdminEbook::route('/create'),
            // 'edit'   => EditAdminEbook::route('/{record}/edit'),
        ];
    }
}
