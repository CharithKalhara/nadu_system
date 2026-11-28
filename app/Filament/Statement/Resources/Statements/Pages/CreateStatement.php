<?php

namespace App\Filament\Statement\Resources\Statements\Pages;

use App\Filament\Statement\Resources\Statements\StatementCaseResource;
use App\Models\Nadu;
use App\Services\StatementService;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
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
        return $schema->components([
            Section::make('Borrower')
                ->schema([
                    TextInput::make('borrower_name')
                        ->label('Name')
                        ->required(),
                    TextInput::make('age')
                        ->label('වයස')
                        ->numeric()
                        ->integer()
                        ->minValue(1)
                        ->required(),
                    TextInput::make('religion')
                        ->label('ආගම')
                        ->required(),
                ])
                ->columns(3),
            Section::make('Guarantor 1')
                ->schema([
                    TextInput::make('guarantor_1_name')
                        ->label('Name')
                        ->required(),
                    TextInput::make('guarantor_1_age')
                        ->label('වයස')
                        ->numeric()
                        ->integer()
                        ->minValue(1)
                        ->required(),
                    TextInput::make('guarantor_1_religion')
                        ->label('ආගම')
                        ->required(),
                ])
                ->columns(3),
            Section::make('Guarantor 2 (Optional)')
                ->schema([
                    TextInput::make('guarantor_2_name')
                        ->label('Name'),
                    TextInput::make('guarantor_2_age')
                        ->label('වයස')
                        ->numeric()
                        ->integer()
                        ->minValue(1),
                    TextInput::make('guarantor_2_religion')
                        ->label('ආගම'),
                ])
                ->columns(3),
        ]);
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        /** @var Nadu $case */
        $case = $this->getRecord();

        return array_merge($data, [
            'borrower_name' => $case->nayakaru1_nama,
            'guarantor_1_name' => $case->aepakaru1_nama,
            'guarantor_2_name' => $case->aepakaru2_nama,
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
