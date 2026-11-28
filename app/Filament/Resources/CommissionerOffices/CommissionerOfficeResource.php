<?php

namespace App\Filament\Resources\CommissionerOffices;

use App\Filament\Resources\CommissionerOffices\Pages\CreateCommissionerOffice;
use App\Filament\Resources\CommissionerOffices\Pages\EditCommissionerOffice;
use App\Filament\Resources\CommissionerOffices\Pages\ListCommissionerOffices;
use App\Models\CommissionerOffice;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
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

    protected static ?string $recordTitleAttribute = 'comasaris_karyalaya_name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('comasaris_karyalaya_name')
                ->label('කොමසාරිස් කාර්යාලයේ නම')
                ->required()
                ->maxLength(255),
            TextInput::make('comasaris_name')
                ->label('කොමසාරිස් නම')
                ->maxLength(255),
            Select::make('commissioner_title')
                ->label('ආමන්ත්‍රණය')
                ->options([
                    "\u{0DB8}\u{0DBA}\u{0DCF}" => "\u{0DB8}\u{0DBA}\u{0DCF}",
                    "\u{0DB8}\u{0DD2}\u{0DBA}" => "\u{0DB8}\u{0DD2}\u{0DBA}",
                ])
                ->required(),
            TextInput::make('gazette_number')
                ->label('ගැසට් අංකය')
                ->maxLength(255),
            DatePicker::make('gazette_date')
                ->label('දිනය'),
            DatePicker::make('appointed_date')
                ->label('තීරක පත් කළ දිනය'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('comasaris_karyalaya_name')->label('කොමසාරිස් කාර්යාලයේ නම')->searchable()->sortable(),
            TextColumn::make('comasaris_name')->label('කොමසාරිස් නම')->searchable()->sortable(),
            TextColumn::make('commissioner_title')->label('ආමන්ත්‍රණය')->sortable(),
            TextColumn::make('gazette_number')->label('ගැසට් අංකය')->searchable(),
            TextColumn::make('gazette_date')->label('දිනය')->date(),
            TextColumn::make('appointed_date')->label('තීරක පත් කළ දිනය')->date(),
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
