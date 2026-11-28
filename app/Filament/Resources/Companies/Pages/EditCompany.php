<?php

namespace App\Filament\Resources\Companies\Pages;

use App\Filament\Resources\Companies\CompanyResource;
use App\Services\StatementOtpService;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Schema;

class EditCompany extends EditRecord
{
    protected static string $resource = CompanyResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['statement_otp'] = $this->record->statement_otp;

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $wasStatementEnabled = $this->record->status === 'typing_statement';
        $willStatementBeEnabled = ($data['status'] ?? null) === 'typing_statement';

        if (! $willStatementBeEnabled) {
            $data['statement_otp'] = null;
        } elseif (! $wasStatementEnabled || blank($this->record->statement_otp)) {
            $data['statement_otp'] = app(StatementOtpService::class)->generateUnique();
        }

        return $data;
    }

    protected function afterSave(): void
    {
        $this->data['statement_otp'] = $this->record->statement_otp;

        if ($this->record->status === 'typing_statement') {
            Notification::make()
                ->title('Statement portal OTP')
                ->body('OTP: '.$this->record->statement_otp)
                ->success()
                ->persistent()
                ->send();
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete Company')
                ->modalDescription('This permanently deletes the company and all of its Nadu records. This action cannot be undone.')
                ->modalSubmitActionLabel('Permanently delete')
                ->before(function (): void {
                    if (Schema::connection('companies')->hasTable($this->record->table_name)) {
                        Schema::connection('companies')->drop($this->record->table_name);
                    }
                }),
        ];
    }
}
