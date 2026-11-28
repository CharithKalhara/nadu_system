<?php

namespace App\Filament\Resources\CommissionerOffices\Pages;

use App\Filament\Resources\CommissionerOffices\CommissionerOfficeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCommissionerOffices extends ListRecords
{
    protected static string $resource = CommissionerOfficeResource::class;

    protected static string $layout = 'layouts.company-workspace';

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
