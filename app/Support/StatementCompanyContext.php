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

        if (auth()->user()?->role === 'statement_typing') {
            session(['statement_company_id' => $company->getKey()]);
        }

        return $company;
    }
}
