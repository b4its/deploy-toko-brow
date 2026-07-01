<?php

namespace App\Filament\Resources\CategoryResource\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            TextInput::make('name')
                ->label('Nama Kategori')
                ->required()
                ->maxLength(255)
                ->unique(ignoreRecord: true),

            TextInput::make('slug')
                ->label('Slug')
                ->maxLength(255)
                ->helperText('Kosongkan untuk diisi otomatis dari nama'),
        ]);
    }
}
