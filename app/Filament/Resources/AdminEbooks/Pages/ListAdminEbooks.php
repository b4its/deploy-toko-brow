<?php

namespace App\Filament\Resources\AdminEbooks\Pages;

use App\Filament\Resources\AdminEbooks\AdminEbookResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAdminEbooks extends ListRecords
{
    protected static string $resource = AdminEbookResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
