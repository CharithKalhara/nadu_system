<?php

namespace App\Filament\Resources\CommissionerOffices\Pages;

use App\Filament\Resources\CommissionerOffices\CommissionerOfficeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCommissionerOffice extends EditRecord
{
    protected static string $resource = CommissionerOfficeResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }
}
