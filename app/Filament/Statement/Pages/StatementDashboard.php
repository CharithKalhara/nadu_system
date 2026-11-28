<?php

namespace App\Filament\Statement\Pages;

use App\Filament\Statement\Resources\Companies\CompanyResource;
use Filament\Pages\Dashboard;

class StatementDashboard extends Dashboard
{
    protected static bool $shouldRegisterNavigation = false;

    public function mount(): void
    {
        $this->redirect(CompanyResource::getUrl('index', panel: 'statement'));
    }

    public function getWidgets(): array
    {
        return [];
    }
}
