<?php

namespace App\Services;

use App\Support\CompanyContext;
use App\Models\Document;
use App\Models\Nadu;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use PhpOffice\PhpWord\TemplateProcessor;

class StatementService
{
    public function generate(Nadu $case, array $extraValues = []): Document
    {
        $companyId = app(CompanyContext::class)->id();

        abort_unless($companyId !== null && (int) $case->company_id === $companyId, 404);

        $template = new TemplateProcessor(storage_path('app/documents/statement.docx'));

        $this->fillTemplate($template, $case, $extraValues);

        $directory = storage_path('app/public/statements');

        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $fileName = 'statement_'.$companyId.'_'.$case->id.'_'.Str::uuid().'.docx';
        $template->saveAs($directory.'/'.$fileName);

        return Document::create([
            'company_id' => $companyId,
            'nadu_id' => $case->id,
            'document_type' => 'Statement',
            'file_name' => $fileName,
            'file_path' => 'public/statements/'.$fileName,
            'generated_by' => Auth::id(),
        ]);
    }

    public function fillTemplate(TemplateProcessor $template, Nadu $case, array $extraValues = []): void
    {
        $company = app(CompanyContext::class)->company();
        $companyName = $company?->company_name ?? '';
        $companyName = preg_replace('/සමිතිය$/u', 'සමිතියේ', $companyName) ?? $companyName;
        $loanDate = $case->dun_dinaya
            ? Carbon::parse($case->dun_dinaya)->format('Y-m-d')
            : '';
        $loanAmount = number_format((float) ($case->dun_naya_mudala ?? 0), 2);
        $total = (float) ($case->total ?? 0);
        $term = (int) ($case->kalaya ?? 0);
        $monthlyInstallment = $term > 0 ? number_format($total / $term, 2) : '';

        $values = [
            'සමිතිය' => $companyName,
            'නඩු_අංකය' => $case->nadu_ankaya ?? '',
            'ණයකරු_1' => $case->nayakaru1_nama ?? '',
            'ණයකරු1' => $case->nayakaru1_nama ?? '',
            'ණයකරු_1__ලිපිනය_1' => $case->nayakaru1_lipinaya1 ?? '',
            'ණයකරු_1__ලිපිනය_2' => $case->nayakaru1_lipinaya2 ?? '',
            'ණයකරු_1__ලිපිනය_3' => $case->nayakaru1_lipinaya3 ?? '',
            'ණයකරු1__සාමාජිකඅංකය' => $case->nayakaru1_samajika_ankaya ?? '',
            'ණයකරු_1__සාමාජික_අංකය' => $case->nayakaru1_samajika_ankaya ?? '',
            'ඇපකරු_1' => $case->aepakaru1_nama ?? '',
            'ඇපකරු_1__ලිපිනය_1' => $case->aepakaru1_lipinaya1 ?? '',
            'ඇපකරු_1__ලිපිනය_2' => $case->aepakaru1_lipinaya2 ?? '',
            'ඇපකරු_1__ලිපිනය_3' => $case->aepakaru1_lipinaya3 ?? '',
            'ඇපකරු1__සාමාජිකඅංකය' => $case->aepakaru1_samajika_ankaya ?? '',
            'ඇපකරු_1__සාමාජික_අංකය' => $case->aepakaru1_samajika_ankaya ?? '',
            'ඇපකරු_2' => $case->aepakaru2_nama ?? '',
            'ඇපකරු_2__ලිපිනය_1' => $case->aepakaru2_lipinaya1 ?? '',
            'ඇපකරු_2__ලිපිනය_2' => $case->aepakaru2_lipinaya2 ?? '',
            'ඇපකරු_2__ලිපිනය_3' => $case->aepakaru2_lipinaya3 ?? '',
            'ඇපකරු2__සාමාජිකඅංකය' => $case->aepakaru2_samajika_ankaya ?? '',
            'ඇපකරු_2__සාමාජික_අංකය' => $case->aepakaru2_samajika_ankaya ?? '',
            'දුන්දිනය' => $loanDate,
            'දුන්_දිනය' => $loanDate,
            'දුන්ණයමුදල' => $loanAmount,
            'දුන්_ණය_මුදල' => $loanAmount,
            'එකතුව' => number_format($total, 2),
            'කාලය' => $term ?: '',
            'මාසිකවාරිකය' => $monthlyInstallment,
            'මාසික_වාරිකය' => $monthlyInstallment,
        ];

        $values['වයස_ණයකරු_1'] = (string) ($extraValues['age'] ?? '');
        $values['ආගම_ණයකරු_1'] = (string) ($extraValues['religion'] ?? '');
        $values['ණයකරු_1'] = (string) ($extraValues['borrower_name'] ?? $case->nayakaru1_nama ?? '');
        $values['ඇපකරු_1'] = (string) ($extraValues['guarantor_1_name'] ?? $case->aepakaru1_nama ?? '');
        $values['ඇපකරු_2'] = (string) ($extraValues['guarantor_2_name'] ?? $case->aepakaru2_nama ?? '');
        $values['එකතුව'] = number_format((float) ($extraValues['total'] ?? $total), 2);
        $values['කාලය'] = (string) ($extraValues['term'] ?? ($term ?: ''));
        $values['මාසික_වාරිකය'] = number_format((float) ($extraValues['monthly_installment'] ?? ($term > 0 ? $total / $term : 0)), 2);
        $values['වයස_ඇපකරු_1'] = (string) ($extraValues['guarantor_1_age'] ?? '');
        $values['ආගම_ඇපකරු_1'] = (string) ($extraValues['guarantor_1_religion'] ?? '');
        $values['වයස_ඇපකරු_2'] = (string) ($extraValues['guarantor_2_age'] ?? '');
        $values['ආගම_ ඇපකරු_2'] = (string) ($extraValues['guarantor_2_religion'] ?? '');

        foreach ($values as $placeholder => $value) {
            $template->setValue($placeholder, $value);
        }

    }
}
