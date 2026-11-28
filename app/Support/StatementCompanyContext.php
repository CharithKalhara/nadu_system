<?php

namespace App\Support;

use App\Models\Company;
use Illuminate\Http\Request;

class StatementCompanyContext
{
    public function resolve(Request $request): Company
    {
        $company = app(CompanyContext::class)->resolve($request);

        abort_unless($company->status === 'typing_statement', 404);
        abort_unless((string) $company->getKey() === (string) $request->session()->get('statement_company_id'), 403);

        return $company;
    }
}
