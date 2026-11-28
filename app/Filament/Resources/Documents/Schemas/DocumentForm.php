<?php

namespace App\Filament\Resources\Documents\Schemas;

use App\Models\Nadu;
use App\Models\Company;
use App\Support\CompanyContext;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Repeater\TableColumn;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class DocumentForm
{
    private const BULK_DOCUMENT_TYPES = [
        'sithasi',
        'statement',
        'cover_page',
        'envelope',
        'thinduwa_yawima',
        'thinduwa_written',
        'thirakawara_journal',
        'mudritha_pradanaya',
        'mudritha_pradanaya_second_page',
        'wibaga_dinaya_1',
        'wibaga_dinaya_2',
        'mul_kola_2',
        'hethupata',
    ];

    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('document_type')
                ->label('Document Type')
                ->options([
                    'sithasi' => 'Sithasi',
                    'envelope' => 'Envelope',
                    'statement' => 'Statement',
                    'cover_page' => 'Cover Page',
                    'thinduwa_yawima' => 'Thinduwa Yawima',
                    'thinduwa_written' => 'Thinduwa Written',
                    'thirakawara_journal' => 'තීරකවරයාගේ ජර්නලය',
                    'mudritha_pradanaya' => 'මුද්‍රිත ප්‍රදානය',
                    'mudritha_pradanaya_second_page' => 'මුද්‍රිත ප්‍රදානය (දෙවන පිටුව)',
                    'wibaga_dinaya_1' => '1 Wibaga Dinaya',
                    'wibaga_dinaya_2' => '2 Wibaga Dinaya',
                    'mul_kola_2' => 'Mul Kola 2',
                    'hethupata' => 'Hethupata',
                    'recipient_directory' => 'Recipient Directory',
                    'sithasi_and_envelope' => 'Sithasi and Envelope',
                ])
                ->default('sithasi')
                ->live()
                ->afterStateUpdated(function ($state, Set $set): void {
                    if ($state !== 'recipient_directory') {
                        $set('recipient_case_ids', []);
                        $set('recipient_rows', []);
                        $set('select_all_recipients', false);
                    }
                })
                ->required(),

            DatePicker::make('wibhaga_dinaya')
                ->label('විභාග දිනය')
                ->default(fn (): ?string => self::company()?->wibhaga_dinaya)
                ->visible(fn (Get $get): bool => in_array($get('document_type'), ['sithasi', 'sithasi_and_envelope'], true))
                ->required(fn (Get $get): bool => in_array($get('document_type'), ['sithasi', 'sithasi_and_envelope'], true)),

            TextInput::make('welawa')
                ->label('වේලාව (24 පැය)')
                ->placeholder('HH:MM')
                ->rule('date_format:H:i')
                ->default(function (): ?string {
                    $time = self::company()?->welawa;

                    return $time ? substr($time, 0, 5) : null;
                })
                ->visible(fn (Get $get): bool => in_array($get('document_type'), ['sithasi', 'sithasi_and_envelope'], true))
                ->required(fn (Get $get): bool => in_array($get('document_type'), ['sithasi', 'sithasi_and_envelope'], true)),

            TextInput::make('wibaga_sthanaya')
                ->label('විභාග ස්ථානය')
                ->default(fn (): ?string => self::company()?->wibaga_sthanaya)
                ->visible(fn (Get $get): bool => in_array($get('document_type'), ['sithasi', 'sithasi_and_envelope'], true))
                ->required(fn (Get $get): bool => in_array($get('document_type'), ['sithasi', 'sithasi_and_envelope'], true)),

            Radio::make('scope')
                ->label('Generate For')
                ->options([
                    'all' => 'All records in this company',
                    'selected' => 'Selected records',
                ])
                ->default('all')
                ->live()
                ->visible(fn (Get $get): bool => in_array($get('document_type'), self::BULK_DOCUMENT_TYPES, true))
                ->required(fn (Get $get): bool => in_array($get('document_type'), self::BULK_DOCUMENT_TYPES, true)),

            Grid::make(3)
                ->schema([
                    Select::make('recipient_case_ids')
                        ->label('Select Cases')
                        ->options(fn (): array => self::getNaduOptions())
                        ->multiple()
                        ->searchable()
                        ->live()
                        ->afterStateUpdated(function (?array $state, Set $set): void {
                            $set('recipient_rows', self::getRecipientRows($state ?? []));
                            $set('select_all_recipients', false);
                        })
                        ->visible(fn (Get $get): bool => $get('document_type') === 'recipient_directory')
                        ->required(fn (Get $get): bool => $get('document_type') === 'recipient_directory'),

                    Grid::make(1)
                        ->schema([
                            Checkbox::make('select_all_recipients')
                                ->label('Select all recipients')
                                ->default(false)
                                ->live()
                                ->afterStateUpdated(function ($state, Get $get, Set $set): void {
                                    $rows = $get('recipient_rows') ?? [];

                                    foreach ($rows as &$row) {
                                        $row['selected'] = (bool) $state;
                                    }

                                    $set('recipient_rows', $rows);
                                })
                                ->visible(fn (Get $get): bool => $get('document_type') === 'recipient_directory' && filled($get('recipient_case_ids'))),

                            Repeater::make('recipient_rows')
                                ->label('Select Recipients')
                                ->helperText('Check only the people you want included in the recipient directory.')
                                ->table([
                                    TableColumn::make('Include'),
                                    TableColumn::make('Nadu Number')->width('100px'),
                                    TableColumn::make('Name'),
                                ])
                                ->schema([
                                    Hidden::make('selection'),
                                    Checkbox::make('selected')->label('')->default(false),
                                    TextInput::make('nadu_number')
                                        ->readOnly()
                                ->extraInputAttributes(['style' => 'width: 8ch; min-width: 0'])
                                ->extraAttributes(fn (TextInput $component): array => self::recipientRowClickAttributes($component)),
                            TextInput::make('name')
                                ->readOnly()
                                ->extraAttributes(fn (TextInput $component): array => self::recipientRowClickAttributes($component)),
                                ])
                                ->default([])
                                ->addable(false)
                                ->deletable(false)
                                ->reorderable(false)
                                ->afterStateUpdated(function (?array $state, Set $set): void {
                                    $allSelected = filled($state)
                                        && collect($state)->every(fn (array $row): bool => (bool) ($row['selected'] ?? false));

                                    $set('select_all_recipients', $allSelected);
                                })
                                ->visible(fn (Get $get): bool => $get('document_type') === 'recipient_directory' && filled($get('recipient_case_ids')))
                                ->required(fn (Get $get): bool => $get('document_type') === 'recipient_directory' && filled($get('recipient_case_ids'))),
                        ])
                        ->columnSpan(2),
                ])
                ->columnSpanFull(),

            Select::make('nadu_ids')
                ->label('Select Records')
                ->options(fn (): array => self::getNaduOptions())
                ->multiple()
                ->searchable()
                ->visible(fn (Get $get): bool => in_array($get('document_type'), self::BULK_DOCUMENT_TYPES, true) && $get('scope') === 'selected')
                ->required(fn (Get $get): bool => in_array($get('document_type'), self::BULK_DOCUMENT_TYPES, true) && $get('scope') === 'selected'),

            Select::make('nadu_id')
                ->label('Nadu Number')
                ->options(fn (): array => self::getNaduOptions())
                ->searchable()
                ->visible(fn (Get $get): bool => $get('document_type') !== 'recipient_directory' && ! in_array($get('document_type'), self::BULK_DOCUMENT_TYPES, true))
                ->required(fn (Get $get): bool => $get('document_type') !== 'recipient_directory' && ! in_array($get('document_type'), self::BULK_DOCUMENT_TYPES, true)),
        ]);
    }

    private static function getNaduOptions(): array
    {
        $companyId = app(CompanyContext::class)->id();

        if (! $companyId) {
            return [];
        }

        return Nadu::query()
            ->where('company_id', $companyId)
            ->orderBy('nadu_ankaya')
            ->pluck('nadu_ankaya', 'id')
            ->all();
    }

    /** @param array<int, int|string> $naduIds
     *  @return array<int, array{selection: string, selected: bool, nadu_number: string, name: string}>
     */
    private static function getRecipientRows(array $naduIds): array
    {
        $companyId = app(CompanyContext::class)->id();

        if (! $companyId || $naduIds === []) {
            return [];
        }

        $rows = [];

        foreach (Nadu::query()
            ->where('company_id', $companyId)
            ->whereKey($naduIds)
            ->orderBy('nadu_ankaya')
            ->get() as $nadu) {
            $personFields = [
                ['Nayakaru 1', $nadu->nayakaru1_nama, $nadu->nayakaru1_lipinaya1, $nadu->nayakaru1_lipinaya2, $nadu->nayakaru1_lipinaya3],
                ['Nayakaru 2', $nadu->nayakaru2_nama, $nadu->nayakaru2_lipinaya1, $nadu->nayakaru2_lipinaya2, $nadu->nayakaru2_lipinaya3],
                ['Aepakaru 1', $nadu->aepakaru1_nama, $nadu->aepakaru1_lipinaya1, $nadu->aepakaru1_lipinaya2, $nadu->aepakaru1_lipinaya3],
                ['Aepakaru 2', $nadu->aepakaru2_nama, $nadu->aepakaru2_lipinaya1, $nadu->aepakaru2_lipinaya2, $nadu->aepakaru2_lipinaya3],
            ];

            foreach ($personFields as $index => [, $name]) {
                $name = trim((string) $name);

                if ($name === '') {
                    continue;
                }

                $rows[] = [
                    'selection' => "{$nadu->id}:{$index}",
                    'selected' => false,
                    'nadu_number' => (string) ($nadu->nadu_ankaya ?? ''),
                    'name' => $name,
                ];
            }
        }

        return $rows;
    }

    private static function recipientRowClickAttributes(TextInput $component): array
    {
        $selectedStatePath = preg_replace('/\.(?:name|nadu_number)$/', '.selected', $component->getStatePath());

        return [
            'class' => 'cursor-pointer',
            'x-on:click' => "\$wire.set('{$selectedStatePath}', ! \$wire.get('{$selectedStatePath}'))",
        ];
    }

    private static function company(): ?Company
    {
        return app(CompanyContext::class)->company();
    }
}
