<?php

namespace App\Filament\Resources\Documents\Pages;

use App\Support\CompanyContext;
use App\Models\Company;
use App\Filament\Resources\Documents\DocumentResource;
use App\Models\Document;
use App\Models\Nadu;
use App\Services\BulkCoverPageService;
use App\Services\BulkEnvelopeService;
use App\Services\BulkHethupataService;
use App\Services\BulkMudrithaPradanayaService;
use App\Services\BulkMudrithaPradanayaSecondPageService;
use App\Services\BulkMulKola2Service;
use App\Services\BulkSithasiService;
use App\Services\BulkStatementService;
use App\Services\BulkThirakawaraJournalService;
use App\Services\BulkThinduwaWrittenService;
use App\Services\BulkThinduwaYawimaService;
use App\Services\BulkWibagaDinaya1Service;
use App\Services\BulkWibagaDinaya2Service;
use App\Services\CoverPageService;
use App\Services\EnvelopeService;
use App\Services\HethupataService;
use App\Services\MulKola2Service;
use App\Services\RecipientDirectoryService;
use App\Services\MudrithaPradanayaService;
use App\Services\MudrithaPradanayaSecondPageService;
use App\Services\SithasiService;
use App\Services\StatementService;
use App\Services\ThinduwaWrittenService;
use App\Services\ThinduwaYawimaService;
use App\Services\ThirakawaraJournalService;
use App\Services\WibagaDinaya1Service;
use App\Services\WibagaDinaya2Service;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Js;

class CreateDocument extends CreateRecord
{
    protected static string $resource = DocumentResource::class;

    protected static string $layout = 'layouts.company-workspace';

    protected static bool $canCreateAnother = false;

    public function mount(): void
    {
        if (! request()->query('company', app(CompanyContext::class)->id())) {
            $this->redirectRoute('filament.admin.resources.companies.index');

            return;
        }

        app(CompanyContext::class)->resolve(request());

        parent::mount();
    }

    public function create(bool $another = false): void
    {
        // Keep this page available for the next document while afterCreate()
        // starts the download for the document that was just generated.
        parent::create(another: true);
    }

    protected function handleRecordCreation(array $data): Document
    {
        $company = app(CompanyContext::class)->resolve(request());

        if (in_array($data['document_type'], ['sithasi', 'sithasi_and_envelope'], true)) {
            $this->ensureSithasiCompanyDataIsComplete($company, $data);

            $company->update([
                'wibhaga_dinaya' => $data['wibhaga_dinaya'],
                'welawa' => $data['welawa'],
                'wibaga_sthanaya' => $data['wibaga_sthanaya'],
            ]);
        }

        if ($data['document_type'] === 'recipient_directory') {
            $recipientSelections = collect($data['recipient_rows'] ?? [])
                ->filter(fn ($row): bool => is_array($row) && (bool) ($row['selected'] ?? false))
                ->pluck('selection')
                ->all();

            $document = app(RecipientDirectoryService::class)
                ->createDocumentForRecipientSelections(
                    $recipientSelections,
                    $data['recipient_case_ids'] ?? [],
                );

            Notification::make()
                ->title("Recipient directory generated for {$document->bulk_record_count} recipient(s).")
                ->success()
                ->send();

            return $document;
        }

        if (in_array($data['document_type'], ['sithasi', 'statement', 'cover_page', 'envelope', 'thinduwa_yawima', 'thinduwa_written', 'thirakawara_journal', 'mudritha_pradanaya', 'mudritha_pradanaya_second_page', 'wibaga_dinaya_1', 'wibaga_dinaya_2', 'mul_kola_2', 'hethupata'], true)) {
            $naduIds = $data['scope'] === 'all'
                ? Nadu::query()->where('company_id', $company->id)->pluck('id')->all()
                : $data['nadu_ids'];

            $document = match ($data['document_type']) {
                'cover_page' => app(BulkCoverPageService::class)->createDocumentForNaduIds($naduIds),
                'envelope' => app(BulkEnvelopeService::class)->createDocumentForNaduIds($naduIds),
                'statement' => app(BulkStatementService::class)->createDocumentForNaduIds($naduIds),
                'hethupata' => app(BulkHethupataService::class)->createDocumentForNaduIds($naduIds),
                'mudritha_pradanaya' => app(BulkMudrithaPradanayaService::class)->createDocumentForNaduIds($naduIds),
                'mudritha_pradanaya_second_page' => app(BulkMudrithaPradanayaSecondPageService::class)->createDocumentForNaduIds($naduIds),
                'mul_kola_2' => app(BulkMulKola2Service::class)->createDocumentForNaduIds($naduIds, $data),
                'thirakawara_journal' => app(BulkThirakawaraJournalService::class)->createDocumentForNaduIds($naduIds, $data),
                'thinduwa_written' => app(BulkThinduwaWrittenService::class)->createDocumentForNaduIds($naduIds),
                'thinduwa_yawima' => app(BulkThinduwaYawimaService::class)->createDocumentForNaduIds($naduIds),
                'wibaga_dinaya_1' => app(BulkWibagaDinaya1Service::class)->createDocumentForNaduIds($naduIds),
                'wibaga_dinaya_2' => app(BulkWibagaDinaya2Service::class)->createDocumentForNaduIds($naduIds),
                default => app(BulkSithasiService::class)->createDocumentForNaduIds($naduIds),
            };

            $documentName = match ($data['document_type']) {
                'cover_page' => 'cover page',
                'envelope' => 'envelope',
                'statement' => 'statement',
                'hethupata' => 'Hethupata',
                'mudritha_pradanaya' => 'මුද්‍රිත ප්‍රදානය',
                'mudritha_pradanaya_second_page' => 'මුද්‍රිත ප්‍රදානය (දෙවන පිට)',
                'mul_kola_2' => 'Mul Kola 2',
                'thirakawara_journal' => 'තීරකවරයාගේ ජර්නලය',
                'thinduwa_written' => 'Thinduwa Written',
                'thinduwa_yawima' => 'Thinduwa Yawima',
                'wibaga_dinaya_1' => '1 Wibaga Dinaya',
                'wibaga_dinaya_2' => '2 Wibaga Dinaya',
                default => 'Sithasi',
            };

            Notification::make()
                ->title("One {$documentName} Word document was generated for {$document->bulk_record_count} record(s).")
                ->success()
                ->send();

            return $document;
        }

        $case = Nadu::query()
            ->where('company_id', $company->id)
            ->findOrFail($data['nadu_id']);

        $document = match ($data['document_type']) {
            'envelope' => app(EnvelopeService::class)->generate($case),
            'statement' => app(StatementService::class)->generate($case),
            'cover_page' => app(CoverPageService::class)->generate($case),
            'thinduwa_yawima' => app(ThinduwaYawimaService::class)->generate($case),
            'thinduwa_written' => app(ThinduwaWrittenService::class)->generate($case),
            'thirakawara_journal' => app(ThirakawaraJournalService::class)->generate($case, $data),
            'mudritha_pradanaya' => app(MudrithaPradanayaService::class)->generate($case),
            'mudritha_pradanaya_second_page' => app(MudrithaPradanayaSecondPageService::class)->generate($case),
            'wibaga_dinaya_1' => app(WibagaDinaya1Service::class)->generate($case),
            'wibaga_dinaya_2' => app(WibagaDinaya2Service::class)->generate($case),
            'mul_kola_2' => app(MulKola2Service::class)->generate($case, $data),
            'hethupata' => app(HethupataService::class)->generate($case),
            'sithasi_and_envelope' => $this->generateSithasiAndEnvelope($case),
            default => app(SithasiService::class)->generate($case),
        };

        Notification::make()
            ->title($this->getSuccessMessage($data['document_type']))
            ->success()
            ->send();

        return $document;
    }

    private function ensureSithasiCompanyDataIsComplete(Company $company, array $data): void
    {
        $requiredSettings = [
            'company_name' => 'සමාගමේ නම',
            'nadu_ankaya_format' => 'නඩු අංකයේ ආකෘතිය',
            'teeraka' => 'තීරක',
            'comasaris_id' => 'කොමසාරිස් කාර්යාලය',
            'wibhaga_dinaya' => 'විභාග දිනය',
            'welawa' => 'වේලාව',
            'wibaga_sthanaya' => 'විභාග ස්ථානය',
        ];

        $values = array_merge($company->only(array_keys($requiredSettings)), [
            'comasaris_id' => $company->comasaris?->comasaris_karyalaya_name,
            'wibhaga_dinaya' => $data['wibhaga_dinaya'] ?? null,
            'welawa' => $data['welawa'] ?? null,
            'wibaga_sthanaya' => $data['wibaga_sthanaya'] ?? null,
        ]);

        $missing = collect($requiredSettings)
            ->filter(fn (string $label, string $field): bool => blank($values[$field] ?? null))
            ->values();

        if ($missing->isNotEmpty()) {
            Notification::make()
                ->title('සිථාසි ලේඛනය සෑදිය නොහැක')
                ->body('අනිවාර්ය තොරතුරු සම්පූර්ණ කරන්න: '.$missing->implode(', '))
                ->danger()
                ->send();

            $this->halt();
        }
    }

    protected function getRedirectUrl(): string
    {
        return DocumentResource::getUrl('create', [
            'company' => $this->record->company_id,
        ]);
    }

    protected function afterCreate(): void
    {
        $downloadUrl = route('documents.download', [
            'documentId' => $this->record->getKey(),
            'company' => $this->record->company_id,
        ]);

        $this->js(<<<JS
            const downloadFrame = document.createElement('iframe');
            downloadFrame.hidden = true;
            downloadFrame.src = {$this->toJavaScript($downloadUrl)};
            document.body.appendChild(downloadFrame);
            setTimeout(() => downloadFrame.remove(), 60000);
        JS);
    }

    private function generateSithasiAndEnvelope(Nadu $case): Document
    {
        $sithasi = app(SithasiService::class)->generate($case);

        app(EnvelopeService::class)->generate($case);

        return $sithasi;
    }

    private function getSuccessMessage(string $documentType): string
    {
        return match ($documentType) {
            'envelope' => 'Envelope generated successfully.',
            'statement' => 'Statement generated successfully.',
            'cover_page' => 'Cover page generated successfully.',
            'thinduwa_yawima' => 'Thinduwa Yawima generated successfully.',
            'thinduwa_written' => 'Thinduwa Written generated successfully.',
            'thirakawara_journal' => 'තීරකවරයාගේ ජර්නලය generated successfully.',
            'mudritha_pradanaya' => 'මුද්‍රිත ප්‍රදානය generated successfully.',
            'mudritha_pradanaya_second_page' => 'මුද්‍රිත ප්‍රදානය (දෙවන පිට) generated successfully.',
            'wibaga_dinaya_1' => '1 Wibaga Dinaya generated successfully.',
            'wibaga_dinaya_2' => '2 Wibaga Dinaya generated successfully.',
            'mul_kola_2' => 'Mul Kola 2 generated successfully.',
            'hethupata' => 'Hethupata generated successfully.',
            'sithasi_and_envelope' => 'Sithasi and envelope generated successfully.',
            default => 'Sithasi generated successfully.',
        };
    }

    private function toJavaScript(string $value): string
    {
        return Js::from($value)->toHtml();
    }
}
