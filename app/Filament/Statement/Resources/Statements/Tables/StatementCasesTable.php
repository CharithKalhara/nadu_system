<?php

namespace App\Filament\Statement\Resources\Statements\Tables;

use App\Services\StatementService;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class StatementCasesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nadu_ankaya')
                    ->label('Case Number')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('nayakaru1_nama')
                    ->label('Name')
                    ->searchable()
                    ->limit(50),
                TextColumn::make('dun_naya_mudala')
                    ->label('Loan Amount')
                    ->money('LKR')
                    ->sortable(),
                TextColumn::make('dun_dinaya')
                    ->label('Loan Date')
                    ->date(),
            ])
            ->recordActions([
                Action::make('generateStatement')
                    ->label('Generate Statement')
                    ->icon('heroicon-o-document-text')
                    ->color('success')
                    ->fillForm(fn ($record): array => [
                        'borrower_name' => $record->nayakaru1_nama,
                        'guarantor_1_name' => $record->aepakaru1_nama,
                        'guarantor_2_name' => $record->aepakaru2_nama,
                    ])
                    ->form([
                        TextInput::make('borrower_name')
                            ->label('ණයකරු 1 - නම')
                            ->required(),
                        TextInput::make('age')
                            ->label('ණයකරු 1 - වයස')
                            ->numeric()
                            ->integer()
                            ->minValue(1)
                            ->required(),
                        TextInput::make('religion')
                            ->label('ණයකරු 1 - ආගම')
                            ->required(),
                        TextInput::make('guarantor_1_name')
                            ->label('ඇපකරු 1 - නම')
                            ->required(),
                        TextInput::make('guarantor_1_age')
                            ->label('ඇපකරු 1 - වයස')
                            ->numeric()
                            ->integer()
                            ->minValue(1)
                            ->required(),
                        TextInput::make('guarantor_1_religion')
                            ->label('ඇපකරු 1 - ආගම')
                            ->required(),
                        TextInput::make('guarantor_2_age')
                            ->label('ඇපකරු 2 - වයස')
                            ->numeric()
                            ->integer()
                            ->minValue(1),
                        TextInput::make('guarantor_2_name')
                            ->label('ඇපකරු 2 - නම'),
                        TextInput::make('guarantor_2_religion')
                            ->label('ඇපකරු 2 - ආගම')
                            ->nullable(),
                    ])
                    ->action(function ($record, array $data) {
                        $document = app(StatementService::class)->generate($record, $data);

                        return response()->download(
                            storage_path('app/'.$document->file_path),
                            $document->file_name,
                        );
                    }),
            ]);
    }
}
