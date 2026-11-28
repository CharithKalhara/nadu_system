<?php

namespace App\Filament\Resources\CommissionerOffices;

use App\Filament\Resources\CommissionerOffices\Pages\CreateCommissionerOffice;
use App\Filament\Resources\CommissionerOffices\Pages\EditCommissionerOffice;
use App\Filament\Resources\CommissionerOffices\Pages\ListCommissionerOffices;
use App\Models\CommissionerOffice;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CommissionerOfficeResource extends Resource
{
    protected static ?string $model = CommissionerOffice::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice2;

    protected static ?string $navigationLabel = 'Commissioner Offices';

    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $recordTitleAttribute = 'commissioner_name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('commissioner_name')
                ->label('Commissioner name')
                ->required()
                ->maxLength(255),
            Select::make('commissioner_title')
                ->label('Title')
                ->options([
                    "\u{0DB8}\u{0DBA}\u{0DCF}" => "\u{0DB8}\u{0DBA}\u{0DCF}",
                    "\u{0DB8}\u{0DD2}\u{0DBA}" => "\u{0DB8}\u{0DD2}\u{0DBA}",
                ])
                ->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('commissioner_name')->label('Commissioner name')->searchable()->sortable(),
            TextColumn::make('commissioner_title')->label('Title')->sortable(),
            TextColumn::make('created_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
        ])->recordActions([
            \Filament\Actions\EditAction::make(),
        ])->toolbarActions([
            \Filament\Actions\BulkActionGroup::make([
                \Filament\Actions\DeleteBulkAction::make(),
            ]),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCommissionerOffices::route('/'),
            'create' => CreateCommissionerOffice::route('/create'),
            'edit' => EditCommissionerOffice::route('/{record}/edit'),
        ];
    }
}
