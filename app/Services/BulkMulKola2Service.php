<?php

namespace App\Services;

use App\Support\CompanyContext;
use App\Models\Nadu;
use App\Models\Company;
use App\Support\DocumentValueFormatter;
use PhpOffice\PhpWord\TemplateProcessor;

class BulkMulKola2Service extends BulkThinduwaWrittenService
{
    protected function templatePath(): string
    {
        return storage_path('app/documents/mul_kola_2.docx');
    }

    protected function outputDirectoryName(): string
    {
        return 'mul-kola-2';
    }

    protected function filePrefix(): string
    {
        return 'mul_kola_2';
    }

    protected function documentType(): string
    {
        return 'Bulk Mul Kola 2';
    }

    protected function fillTemplate(TemplateProcessor $template, Nadu $case, array $templateValues = []): void
    {
        $company = app(CompanyContext::class)->company();
        $commissionerOffice = $company?->comasaris;
        $officeName = trim((string) ($commissionerOffice?->comasaris_karyalaya_name ?? ''));
        $officeSuffix = "\u{0D9A}\u{0DCF}\u{0DBB}\u{0DCA}\u{0DBA}\u{0DCF}\u{0DBD}\u{0DBA}";

        if (str_ends_with($officeName, $officeSuffix)) {
            $officeName = trim(substr($officeName, 0, -strlen($officeSuffix)));
        }

        foreach ([
            'first_pages_block' => '',
            '/first_pages_block' => '',
            'කොමසාරිස්_කාර්යාලය' => $officeName,
            'කොමසාරිස්' => $commissionerOffice?->comasaris_name,
            'කොමසාරිස්_ආමන්ත්‍රණය' => match (trim((string) ($commissionerOffice?->commissioner_title ?? ''))) {
                'මයා' => 'මහතා',
                'මිය' => 'මහත්මිය',
                default => trim((string) ($commissionerOffice?->commissioner_title ?? '')),
            },
            'තීරකවරයා_පත්කල_දිනය' => $commissionerOffice?->appointed_date?->format('Y/m/d'),
            'නඩු_අංකය_ format ' => $templateValues['nadu_ankaya_format'] ?? $company?->nadu_ankaya_format,
            'නඩු_අංකය' => $case->nadu_ankaya,
            'සමිතිය' => $company?->company_name,
            'සමිතිය_ලිපිනය' => $templateValues['samithiya_lipinaya'] ?? $company?->samithiya_lipinaya,
            'තීරක' => $company?->teeraka,
            'නියෝජිතයා' => $templateValues['niyojithaya'] ?? $company?->niyojithaya,
            'නියෝජිතයා_ලිපිනය_1' => $templateValues['niyojithaya_lipinaya_1'] ?? $company?->niyojithaya_lipinaya_1,
            // The supplied template has a leading space in these two placeholder names.
            ' නියෝජිතයා_ලිපිනය_2' => $templateValues['niyojithaya_lipinaya_2'] ?? $company?->niyojithaya_lipinaya_2,
            ' නියෝජිතයා_ලිපිනය_3' => $templateValues['niyojithaya_lipinaya_3'] ?? $company?->niyojithaya_lipinaya_3,
            'ණයකරු_1' => $case->nayakaru1_nama,
            'ණයකරු_1_ලිපිනය' => $this->combineAddress([$case->nayakaru1_lipinaya1, $case->nayakaru1_lipinaya2, $case->nayakaru1_lipinaya3]),
            'ණයකරු_2' => $case->nayakaru2_nama,
            'ණයකරු_2_ලිපිනය' => $this->combineAddress([$case->nayakaru2_lipinaya1, $case->nayakaru2_lipinaya2, $case->nayakaru2_lipinaya3]),
            'ඇපකරු_1' => $case->aepakaru1_nama,
            'ඇපකරු_1_ලිපිනය' => $this->combineAddress([$case->aepakaru1_lipinaya1, $case->aepakaru1_lipinaya2, $case->aepakaru1_lipinaya3]),
            'ඇපකරු_2_' => $case->aepakaru2_nama,
            'ඇපකරු_2_ලිපිනය' => $this->combineAddress([$case->aepakaru2_lipinaya1, $case->aepakaru2_lipinaya2, $case->aepakaru2_lipinaya3]),
            'ආරවුල්_මුදල' => number_format((float) ($case->arawul_mudala ?? 0), 2),
            'පොලී_ප්රතිශතය' => DocumentValueFormatter::percentage($case->poli_prathishathaya),
        ] as $key => $value) {
            $template->setValue($key, $value ?? '');
        }
    }

    /** @param array<int, string|null> $addressLines */
    private function combineAddress(array $addressLines): string
    {
        return collect($addressLines)
            ->filter(fn (?string $addressLine): bool => filled($addressLine))
            ->implode(', ');
    }
}
