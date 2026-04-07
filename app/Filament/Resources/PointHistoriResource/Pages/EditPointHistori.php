<?php

namespace App\Filament\Resources\PointHistoriResource\Pages;

use App\Filament\Resources\PointHistoriResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPointHistori extends EditRecord
{
    protected static string $resource = PointHistoriResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
