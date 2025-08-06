<?php

namespace App\Filament\Auth;

use Filament\Facades\Filament;

use Filament\Notifications\Notification;
use Filament\Pages\Auth\Login as BaseLogin;
use Illuminate\Validation\ValidationException;
use Filament\Http\Responses\Auth\Contracts\LoginResponse;
use DanHarrin\LivewireRateLimiting\Exceptions\TooManyRequestsException;
use App\Http\Responses\TwoFactorAuthenticationChallengeResponse;

class Login extends BaseLogin
{
    protected $user;

    public function mount(): void
    {
        if (Filament::auth()->check()) {
            redirect()->intended(Filament::getUrl());
        }

        $this->form->fill();
    }

    public function authenticate(): ?LoginResponse
    {
        try {
            $this->rateLimit(5);
        } 
        catch (TooManyRequestsException $exception) {
            Notification::make()
                ->title(__('filament-panels::pages/auth/login.notifications.throttled.title', [
                    'seconds' => $exception->secondsUntilAvailable,
                    'minutes' => ceil($exception->secondsUntilAvailable / 60),
                ]))
                ->body(array_key_exists('body', __('filament-panels::pages/auth/login.notifications.throttled') ?: []) ? __('filament-panels::pages/auth/login.notifications.throttled.body', [
                    'seconds' => $exception->secondsUntilAvailable,
                    'minutes' => ceil($exception->secondsUntilAvailable / 60),
                ]) : null)
                ->danger()
                ->send();
            return null;
        }

        $data       = $this->getCredentialsFromFormData($this->form->getState());
        $remember   = $this->form->getState()['remember'] ?? false;
        $model      = Filament::auth()->{'getProvider'}()->getModel();
        $this->user = $model::where('email', $data['email'])->first();

        if (!$this->validateCredentials($data)) {
            return null;
        }

        Filament::auth()->login($this->user, $remember);
        session()->regenerate();
        $this->user->last_login_at = now();
        $this->user->{'save'}();
        return app(LoginResponse::class);
    }

    protected function validateCredentials(array $data) : bool
    {
        if (!$this->user || !Filament::auth()->{'getProvider'}()->validateCredentials($this->user, ['password' => $data['password']])) {
            throw ValidationException::withMessages([
                'data.email' => __('filament-panels::pages/auth/login.messages.failed'),
            ]);
            return false;
        }
        return true;
    }
}