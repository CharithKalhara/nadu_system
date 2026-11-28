<?php

namespace App\Filament\Statement\Resources\Statements\Tables;

use App\Services\BulkStatementService;
use App\Services\StatementService;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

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
                    ->action(function ($record) {
                        $document = app(StatementService::class)->generate($record);

                        return response()->download(
                            storage_path('app/'.$document->file_path),
                            $document->file_name,
                        );
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('generateStatements')
                        ->label('Generate Statements for Selected')
                        ->icon('heroicon-o-document-duplicate')
                        ->requiresConfirmation()
                        ->action(function (Collection $records) {
                            $document = app(BulkStatementService::class)
                                ->createDocumentForNaduIds($records->modelKeys());

                            return response()->download(
                                storage_path('app/'.$document->file_path),
                                $document->file_name,
                            );
                        }),
                ]),
            ]);
    }
}
