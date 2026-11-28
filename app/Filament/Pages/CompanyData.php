<?php

namespace App\Filament\Pages;

use App\Filament\Resources\Documents\DocumentResource;
use App\Models\CommissionerOffice;
use App\Models\Company;
use App\Support\CompanyContext;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use BackedEnum;

class CompanyData extends Page
{
    private const COMPANY_DATA_FIELDS = [
        'company_name',
        'nadu_ankaya_format',
        'teeraka',
        'teeraka_name_with_initials',
        'comasaris_id',
        'wibhaga_dinaya',
        'welawa',
        'thinduwa_labadena_dinaya',
        'gewia_yuthu_dinaya',
        'abiyachana_idiripath_kala_yuthu_dinaya',
        'apal_gasthu',
        'samithiya_lipinaya',
        'niyojithaya',
        'niyojithaya_lipinaya_1',
        'niyojithaya_lipinaya_2',
        'niyojithaya_lipinaya_3',
        'first_sithasiya_date',
        'first_sithasiya_post_office',
        'first_sithasiya_receipt_no',
        'second_sithasiya_date',
        'second_sithasiya_post_office',
        'second_sithasiya_receipt_no',
        'wibaga_sthanaya',
    ];

    protected static bool $shouldRegisterNavigation = false;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice2;

    protected static ?string $title = 'Company Data';

    protected string $view = 'filament.pages.company-data';

    protected static string $layout = 'layouts.company-workspace';

    public Company $company;

    public ?array $data = [];

    public bool $setupFirstDocument = false;

    public function mount(): void
    {
        $this->setupFirstDocument = request()->boolean('setup_first_document');

        if (! request()->query('company', app(CompanyContext::class)->id())) {
            $this->redirectRoute('filament.admin.resources.companies.index');

            return;
        }

        $this->company = app(CompanyContext::class)->resolve(request());
        $companyData = $this->company->only(self::COMPANY_DATA_FIELDS);

        if (! blank($companyData['welawa'] ?? null)) {
            $companyData['welawa'] = substr((string) $companyData['welawa'], 0, 5);
        }

        $this->getSchema('form')->fill($companyData);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('සමාගමේ තොරතුරු')
                    ->schema([
                        TextInput::make('company_name')
                            ->label('සමාගමේ නම')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('nadu_ankaya_format')
                            ->required()
                            ->label('නඩු අංකය ආකෘතිය'),
                        TextInput::make('teeraka')
                            ->required()
                            ->label('තීරක'),
                        TextInput::make('teeraka_name_with_initials')
                            ->label('තීරක නම (මුලකුරු සමඟ)'),
                        Select::make('comasaris_id')
                            ->required()
                            ->label('කොමසාරිස් කාර්යාලය')
                            ->options(fn (): array => CommissionerOffice::query()
                                ->orderBy('comasaris_karyalaya_name')
                                ->pluck('comasaris_karyalaya_name', 'id')
                                ->all())
                            ->searchable(),
                        DatePicker::make('wibhaga_dinaya')
                            ->required()
                            ->label('විභාග දිනය'),
                        TextInput::make('welawa')
                            ->required()
                            ->label('වේලාව (24 පැය)')
                            ->placeholder('HH:MM')
                            ->rule('date_format:H:i'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('සිතාසි තොරතුරු')
                    ->schema([
                        DatePicker::make('first_sithasiya_date')->label('පළමු සිතාසි දිනය'),
                        TextInput::make('first_sithasiya_post_office')->label('පළමු සිතාසි තැපැල් කාර්යාලය'),
                        TextInput::make('first_sithasiya_receipt_no')->label('පළමු සිතාසි කුවිතාන්සි අංකය'),
                        DatePicker::make('second_sithasiya_date')->label('දෙවන සිතාසි දිනය'),
                        TextInput::make('second_sithasiya_post_office')->label('දෙවන සිතාසි තැපැල් කාර්යාලය'),
                        TextInput::make('second_sithasiya_receipt_no')->label('දෙවන සිතාසි කුවිතාන්සි අංකය'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('තීන්දුව සම්බන්ධ තොරතුරු')
                    ->schema([
                        DatePicker::make('thinduwa_labadena_dinaya')->label('තීන්දුව ලබාදෙන දිනය'),
                        DatePicker::make('gewia_yuthu_dinaya')->label('ගෙවිය යුතු දිනය'),
                        DatePicker::make('abiyachana_idiripath_kala_yuthu_dinaya')->label('අභියාචනය ඉදිරිපත් කළ යුතු දිනය'),
                        TextInput::make('apal_gasthu')->label('ඇපල් ගාස්තු')->numeric()->step(0.01),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('ජර්නල් සහ නියෝජිත තොරතුරු')
                    ->schema([
                        TextInput::make('samithiya_lipinaya')->label('සමිතිය ලිපිනය'),
                        TextInput::make('niyojithaya')->label('නියෝජිතයා'),
                        TextInput::make('niyojithaya_lipinaya_1')->label('නියෝජිතයා ලිපිනය 1'),
                        TextInput::make('niyojithaya_lipinaya_2')->label('නියෝජිතයා ලිපිනය 2'),
                        TextInput::make('niyojithaya_lipinaya_3')->label('නියෝජිතයා ලිපිනය 3'),
                        TextInput::make('wibaga_sthanaya')->required()->label('විභාග ස්ථානය'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ])
            ->columns(1)
            ->statePath('data');
    }

    public function save(): void
    {
        $company = app(CompanyContext::class)->resolve(request());
        $company->update($this->getSchema('form')->getState());
        $this->company = $company->refresh();

        Notification::make()
            ->title('Company data saved successfully.')
            ->success()
            ->send();

        if ($this->setupFirstDocument) {
            $this->redirect(DocumentResource::getUrl('create', [
                'company' => $company->id,
            ]));
        }
    }
}
