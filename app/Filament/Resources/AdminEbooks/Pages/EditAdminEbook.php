<?php

namespace App\Filament\Resources\AdminEbooks\Pages;

use App\Filament\Resources\AdminEbooks\AdminEbookResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAdminEbook extends EditRecord
{
    protected static string $resource = AdminEbookResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
