<?php

namespace App\Filament\Statement\Pages;

use App\Models\Company;
use App\Models\User;
use DanHarrin\LivewireRateLimiting\Exceptions\TooManyRequestsException;
use Filament\Auth\Http\Responses\Contracts\LoginResponse;
use Filament\Auth\Pages\Login;
use Filament\Facades\Filament;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class StatementOtpLogin extends Login
{
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('otp')
                    ->label('Statement Portal OTP')
                    ->required()
                    ->length(6)
                    ->numeric()
                    ->autocomplete('one-time-code'),
            ]);
    }

    public function authenticate(): ?LoginResponse
    {
        try {
            $this->rateLimit(5);
        } catch (TooManyRequestsException $exception) {
            $this->getRateLimitedNotification($exception)?->send();

            return null;
        }

        $data = $this->form->getState();
        $company = Company::query()
            ->where('status', 'typing_statement')
            ->where('statement_otp', $data['otp'])
            ->first();

        if (! $company) {
            throw ValidationException::withMessages([
                'data.otp' => 'The OTP is invalid or this company is not enabled for statements.',
            ]);
        }

        $user = User::query()->where('role', 'statement_typing')->first();

        if (! $user) {
            $user = User::query()->create([
                'name' => 'Statement Portal OTP',
                'email' => 'statement-portal-otp@internal.invalid',
                'password' => Str::random(64),
                'role' => 'statement_typing',
            ]);
        }

        Filament::auth()->login($user);
        session()->regenerate();
        session(['statement_company_id' => $company->getKey()]);

        return app(LoginResponse::class);
    }
}
