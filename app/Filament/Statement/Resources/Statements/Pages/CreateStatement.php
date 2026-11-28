<?php

namespace App\Filament\Statement\Resources\Statements\Pages;

use App\Filament\Statement\Resources\Statements\StatementCaseResource;
use App\Models\Nadu;
use App\Services\StatementService;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Actions\Action as NotificationAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Js;

class CreateStatement extends EditRecord
{
    protected static string $resource = StatementCaseResource::class;

    protected static ?string $title = 'Create Statement';

    protected static ?string $breadcrumb = 'Create Statement';

    public function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            Section::make('ණයකරු')
                ->schema([
                    TextInput::make('borrower_name')
                        ->label('Name')
                        ->required(),
                    TextInput::make('age')
                        ->label('වයස')
                        ->numeric()
                        ->integer()
                        ->extraInputAttributes(['onwheel' => 'event.preventDefault()'])
                        ->minValue(1)
                        ->required(),
                    Select::make('religion')
                        ->label('ආගම')
                        ->options([
                            'බෞද්ධ' => 'බෞද්ධ',
                            'කතෝලික' => 'කතෝලික',
                            'ඉස්ලාම්' => 'ඉස්ලාම්',
                            'හින්දු' => 'හින්දු',
                            'ක්‍රිස්තියානි' => 'ක්‍රිස්තියානි',
                        ])
                        ->required(),
                ])
                ->columns(1),
            Section::make('ඇපකරු 1')
                ->schema([
                    TextInput::make('guarantor_1_name')
                        ->label('Name')
                        ->required(),
                    TextInput::make('guarantor_1_age')
                        ->label('වයස')
                        ->numeric()
                        ->integer()
                        ->extraInputAttributes(['onwheel' => 'event.preventDefault()'])
                        ->minValue(1)
                        ->required(),
                    Select::make('guarantor_1_religion')
                        ->label('ආගම')
                        ->options([
                            'බෞද්ධ' => 'බෞද්ධ',
                            'කතෝලික' => 'කතෝලික',
                            'ඉස්ලාම්' => 'ඉස්ලාම්',
                            'හින්දු' => 'හින්දු',
                            'ක්‍රිස්තියානි' => 'ක්‍රිස්තියානි',
                        ])
                        ->required(),
                ])
                ->columns(1),
            Section::make('ඇපකරු 2')
                ->schema([
                    TextInput::make('guarantor_2_name')
                        ->label('Name')
                        ->required(),
                    TextInput::make('guarantor_2_age')
                        ->label('වයස')
                        ->numeric()
                        ->integer()
                        ->extraInputAttributes(['onwheel' => 'event.preventDefault()'])
                        ->minValue(1)
                        ->required(),
                    Select::make('guarantor_2_religion')
                        ->label('ආගම')
                        ->options([
                            'බෞද්ධ' => 'බෞද්ධ',
                            'කතෝලික' => 'කතෝලික',
                            'ඉස්ලාම්' => 'ඉස්ලාම්',
                            'හින්දු' => 'හින්දු',
                            'ක්‍රිස්තියානි' => 'ක්‍රිස්තියානි',
                        ])
                        ->required(),
                ])
                ->columns(1),
            Section::make('මුදල්')
                ->schema([
                    TextInput::make('total')
                        ->label('එකතුව')
                        ->numeric()
                        ->minValue(0)
                        ->required(),
                    TextInput::make('term')
                        ->label('කාලය')
                        ->numeric()
                        ->integer()
                        ->minValue(1)
                        ->required(),
                    TextInput::make('monthly_installment')
                        ->label('මාසික වාරිකය')
                        ->numeric()
                        ->minValue(0)
                        ->required(),
                ])
                ->columns(1)
        ]);
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        /** @var Nadu $case */
        $case = $this->getRecord();
        $total = (float) ($case->total ?? 0);
        $term = (int) ($case->kalaya ?? 0);

        return array_merge($data, [
            'borrower_name' => $case->nayakaru1_nama,
            'guarantor_1_name' => $case->aepakaru1_nama,
            'guarantor_2_name' => $case->aepakaru2_nama,
            'total' => number_format($total, 2, '.', ''),
            'term' => $term ?: null,
            'monthly_installment' => $term > 0 ? number_format($total / $term, 2, '.', '') : null,
        ]);
    }

    protected function getSaveFormAction(): Action
    {
        return parent::getSaveFormAction()->label('Generate Statement');
    }

    public function save(bool $shouldRedirect = true, bool $shouldSendSavedNotification = true): void
    {
        $data = $this->form->getState();
        $document = app(StatementService::class)->generate($this->getRecord(), $data);
        $downloadUrl = route('documents.download', [
            'documentId' => $document->getKey(),
            'company' => $document->company_id,
        ]);

        Notification::make()
            ->title('Statement generated successfully.')
            ->body('If the download did not start, use the button below.')
            ->actions([
                NotificationAction::make('download')
                    ->label('Download document')
                    ->url($downloadUrl)
                    ->openUrlInNewTab(),
            ])
            ->persistent()
            ->success()
            ->send();

        $downloadUrlJs = Js::from($downloadUrl)->toHtml();

        $this->js(<<<JS
            const downloadFrame = document.createElement('iframe');
            downloadFrame.hidden = true;
            downloadFrame.src = {$downloadUrlJs};
            document.body.appendChild(downloadFrame);
            setTimeout(() => downloadFrame.remove(), 60000);
        JS);
    }
}
