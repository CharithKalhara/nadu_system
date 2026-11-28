<?php

namespace App\Filament\Pages;

use App\Support\CompanyContext;
use App\Models\Company;
use App\Models\CommissionerOffice;
use App\Models\Document;
use App\Models\Nadu;
use Filament\Pages\Page;

class CompanyDashboard extends Page
{
    protected static bool $shouldRegisterNavigation = false;

    protected string $view = 'filament.pages.company-dashboard';

    protected static string $layout = 'layouts.company-workspace';

    protected ?string $heading = '';

    public Company $company;

    public int $naduCount = 0;

    public int $documentCount = 0;

    public int $commissionerOfficeCount = 0;

    public function mount(): void
    {
        $companyId = request()->query('company', app(CompanyContext::class)->id());

        if (! $companyId) {
            $this->redirectRoute('filament.admin.resources.companies.index');

            return;
        }

        $this->company = app(CompanyContext::class)->resolve(request());

        $this->naduCount = Nadu::query()
            ->where('company_id', $this->company->id)
            ->count();

        $this->documentCount = Document::query()
            ->where('company_id', $this->company->id)
            ->count();

        $this->commissionerOfficeCount = CommissionerOffice::query()->count();
    }

    public function getTitle(): string
    {
        return $this->company->company_name;
    }

    public function getNaduRecordsUrl(): string
    {
        return route('filament.admin.resources.nadus.index', [
            'company' => $this->company->id,
        ]);
    }

    public function getDocumentsUrl(): string
    {
        return route('filament.admin.resources.documents.index', [
            'company' => $this->company->id,
        ]);
    }

    public function getCommissionerOfficesUrl(): string
    {
        return route('filament.admin.resources.commissioner-offices.index', [
            'company' => $this->company->id,
        ]);
    }
}
