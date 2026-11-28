<?php

namespace App\Filament\Resources\Documents\Schemas;

use App\Models\Nadu;
use App\Models\Company;
use App\Support\CompanyContext;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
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

            Select::make('recipient_case_ids')
                ->label('Select Cases')
                ->options(fn (): array => self::getNaduOptions())
                ->multiple()
                ->searchable()
                ->live()
                ->visible(fn (Get $get): bool => $get('document_type') === 'recipient_directory')
                ->required(fn (Get $get): bool => $get('document_type') === 'recipient_directory')
                ->afterStateUpdated(function (?array $state, Set $set): void {
                    $set('recipient_selections', array_keys(self::getRecipientOptions($state ?? [])));
                }),

            Select::make('recipient_selections')
                ->label('Select Recipients')
                ->helperText('All named people in the selected cases are included. Remove anyone you do not want.')
                ->options(fn (Get $get): array => self::getRecipientOptions($get('recipient_case_ids') ?? []))
                ->multiple()
                ->searchable()
                ->visible(fn (Get $get): bool => $get('document_type') === 'recipient_directory' && filled($get('recipient_case_ids')))
                ->required(fn (Get $get): bool => $get('document_type') === 'recipient_directory' && filled($get('recipient_case_ids'))),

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

    private static function getRecipientOptions(array $naduIds): array
    {
        $companyId = app(CompanyContext::class)->id();

        if (! $companyId || $naduIds === []) {
            return [];
        }

        $options = [];

        foreach (Nadu::query()
            ->where('company_id', $companyId)
            ->whereKey($naduIds)
            ->orderBy('nadu_ankaya')
            ->get() as $nadu) {
            $people = [
                ['Nayakaru 1', $nadu->nayakaru1_nama, $nadu->nayakaru1_lipinaya1, $nadu->nayakaru1_lipinaya2, $nadu->nayakaru1_lipinaya3],
                ['Nayakaru 2', $nadu->nayakaru2_nama, $nadu->nayakaru2_lipinaya1, $nadu->nayakaru2_lipinaya2, $nadu->nayakaru2_lipinaya3],
                ['Aepakaru 1', $nadu->aepakaru1_nama, $nadu->aepakaru1_lipinaya1, $nadu->aepakaru1_lipinaya2, $nadu->aepakaru1_lipinaya3],
                ['Aepakaru 2', $nadu->aepakaru2_nama, $nadu->aepakaru2_lipinaya1, $nadu->aepakaru2_lipinaya2, $nadu->aepakaru2_lipinaya3],
            ];

            foreach ($people as $index => [$role, $name, $line1, $line2, $line3]) {
                $name = trim((string) $name);

                if ($name === '') {
                    continue;
                }

                $address = implode(', ', array_filter(array_map(
                    fn ($line): string => trim((string) $line),
                    [$line1, $line2, $line3],
                )));

                $options["{$nadu->id}:{$index}"] = trim(implode(' — ', array_filter([
                    $name,
                    $role,
                    'Case '.($nadu->nadu_ankaya ?? ''),
                    $address,
                ])));
            }
        }

        return $options;
    }

    private static function company(): ?Company
    {
        return app(CompanyContext::class)->company();
    }
}
