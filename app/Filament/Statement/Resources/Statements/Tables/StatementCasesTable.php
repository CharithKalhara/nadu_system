<?php

namespace App\Filament\Statement\Resources\Statements\Tables;

use App\Filament\Statement\Resources\Statements\StatementCaseResource;
use Filament\Actions\Action;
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
                    ->url(fn ($record): string => StatementCaseResource::getUrl('createStatement', [
                        'record' => $record->getKey(),
                    ])),
            ])
            ->paginated(false);
    }
}
