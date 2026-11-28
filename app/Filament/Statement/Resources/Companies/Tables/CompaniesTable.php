<?php

namespace App\Filament\Statement\Resources\Companies\Tables;

use App\Filament\Statement\Resources\Statements\StatementCaseResource;
use App\Models\Company;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CompaniesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->recordUrl(fn (Company $record): string => StatementCaseResource::getUrl('index', [
                'company' => $record->getKey(),
            ]))
            ->columns([
                TextColumn::make('company_name')
                    ->label('Company')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('table_name')
                    ->label('Case Table')
                    ->searchable(),
            ])
            ->recordActions([])
            ->toolbarActions([]);
    }
}
