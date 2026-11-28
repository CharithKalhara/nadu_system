<?php

namespace App\Filament\Statement\Resources\Statements;

use App\Filament\Statement\Resources\Statements\Pages\ListStatementCases;
use App\Filament\Statement\Resources\Statements\Pages\CreateStatement;
use App\Filament\Statement\Resources\Statements\Tables\StatementCasesTable;
use App\Models\Nadu;
use App\Support\CompanyContext;
use App\Support\StatementCompanyContext;
use BackedEnum;
use Filament\Panel;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class StatementCaseResource extends Resource
{
    protected static ?string $model = Nadu::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $modelLabel = 'Case';

    protected static ?string $pluralModelLabel = 'Cases';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function table(Table $table): Table
    {
        return StatementCasesTable::configure($table);
    }

    public static function getEloquentQuery(): Builder
    {
        $company = app(StatementCompanyContext::class)->resolve(request());

        return parent::getEloquentQuery()->where('company_id', $company->getKey());
    }

    public static function getRoutePrefix(Panel $panel): string
    {
        return 'companies/{company}/statements';
    }

    public static function getUrl(
        ?string $name = null,
        array $parameters = [],
        bool $isAbsolute = true,
        ?string $panel = null,
        ?Model $tenant = null,
        bool $shouldGuessMissingParameters = false,
        ?string $configuration = null,
    ): string {
        $parameters['company'] ??= app(CompanyContext::class)->id();

        return parent::getUrl(
            $name,
            $parameters,
            $isAbsolute,
            $panel,
            $tenant,
            $shouldGuessMissingParameters,
            $configuration,
        );
    }

    public static function getPages(): array
    {
        return [
            'index' => ListStatementCases::route('/'),
            'createStatement' => CreateStatement::route('/{record}/create-statement'),
        ];
    }
}
