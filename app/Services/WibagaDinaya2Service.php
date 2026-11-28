<?php

namespace App\Services;

use App\Support\CompanyContext;
use App\Models\Document;
use App\Models\Company;
use App\Models\Nadu;
use App\Support\SithasiValueFormatter;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpWord\TemplateProcessor;

class WibagaDinaya2Service
{
    public function generate(Nadu $case): Document
    {
        $template = new TemplateProcessor(storage_path('app/documents/2_wibaga_dinaya.docx'));
        $company = app(CompanyContext::class)->company();

        $template->setValue('2_wibaga_dinaya_block', '');
        $template->setValue('/2_wibaga_dinaya_block', '');
        $template->setValue('නඩු_අංකය_ format ', rtrim($company?->nadu_ankaya_format ?? '', '/'));
        $template->setValue('දිනය', $this->formatDate($company?->wibhaga_dinaya));
        $template->setValue('වරුව', SithasiValueFormatter::waruwa($company?->welawa));
        $template->setValue('වෙලාව', SithasiValueFormatter::time($company?->welawa));
        $template->setValue('නියෝජිත', $company?->niyojithaya ?? '');
        $template->setValue('first_sithasiya_date', $this->formatDate($company?->first_sithasiya_date));
        $template->setValue('second_sithasiya_date', $this->formatDate($company?->second_sithasiya_date));
        $template->setValue('විභාග_ස්ථානය', $company?->wibaga_sthanaya ?? '');
        $template->setValue('නඩු_අංකය', $case->nadu_ankaya ?? '');
        $template->setValue('ණයකරු_1', $case->nayakaru1_nama ?? '');
        $template->setValue('ණයකරු_2', $case->nayakaru2_nama ?? '');
        $template->setValue('ඇපකරු_1', $case->aepakaru1_nama ?? '');
        $template->setValue('ඇපකරු_2', $case->aepakaru2_nama ?? '');
        $template->setValue('2_විභාග_දිනය', $this->formatDate($company?->second_sithasiya_date));
        $template->setValue('ස්ථානය', $company?->wibaga_sthanaya ?? '');
        $template->setValue('නියෝජිතයා', $company?->niyojithaya ?? '');

        $directory = storage_path('app/public/wibaga-dinaya-2');

        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $fileName = 'wibaga_dinaya_2_'.$case->id.'_'.now()->format('YmdHis').'.docx';
        $template->saveAs($directory.'/'.$fileName);

        return Document::create([
            'company_id' => app(CompanyContext::class)->id(),
            'nadu_id' => $case->id,
            'document_type' => '2 Wibaga Dinaya',
            'file_name' => $fileName,
            'file_path' => 'public/wibaga-dinaya-2/'.$fileName,
            'generated_by' => Auth::id(),
        ]);
    }

    private function formatDate(?string $date): string
    {
        return $date ? Carbon::parse($date)->format('Y/m/d') : '';
    }
}
