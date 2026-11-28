<?php

namespace App\Filament\Resources\Companies\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class CompanyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('company_name')
                    ->label('Company Name')
                    ->required()
                    ->maxLength(255),
                Select::make('status')
                    ->options([
                        'typing' => 'Typing',
                        'typing_statement' => 'Typing Statement',
                        'completed' => 'Completed',
                    ])
                    ->default('completed')
                    ->live()
                    ->required(),
                TextInput::make('statement_otp')
                    ->label('Statement Portal OTP')
                    ->readOnly()
                    ->dehydrated(false)
                    ->copyable()
                    ->visible(fn (Get $get): bool => $get('status') === 'typing_statement'),
            ]);
    }
}
