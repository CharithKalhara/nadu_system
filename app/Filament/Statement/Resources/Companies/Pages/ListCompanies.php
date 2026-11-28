<?php

namespace App\Filament\Statement\Resources\Companies\Pages;

use App\Filament\Statement\Resources\Companies\CompanyResource;
use Filament\Resources\Pages\ListRecords;

class ListCompanies extends ListRecords
{
    protected static string $resource = CompanyResource::class;
}
