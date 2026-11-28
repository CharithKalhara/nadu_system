<?php

namespace App\Filament\Statement\Resources\Statements\Pages;

use App\Filament\Statement\Resources\Statements\StatementCaseResource;
use App\Support\StatementCompanyContext;
use Filament\Resources\Pages\ListRecords;

class ListStatementCases extends ListRecords
{
    protected static string $resource = StatementCaseResource::class;

    public function mount(): void
    {
        app(StatementCompanyContext::class)->resolve(request());

        parent::mount();
    }
}
