<?php

namespace App\Filament\Pages\Auth;

use App\Models\User;
use App\Notifications\AdminResetPasswordNotification;
use DanHarrin\LivewireRateLimiting\Exceptions\TooManyRequestsException;
use Filament\Facades\Filament;
use Filament\Models\Contracts\FilamentUser;
use Filament\Pages\Auth\PasswordReset\RequestPasswordReset as BaseRequestPasswordReset;
use Illuminate\Auth\Events\PasswordResetLinkSent;
use Illuminate\Contracts\Auth\CanResetPassword;
use Illuminate\Support\Facades\Password;

class RequestPasswordReset extends BaseRequestPasswordReset
{
    protected static bool $isDiscovered = false;

    public function request(): void
    {
        try {
            $this->rateLimit(2);
        } catch (TooManyRequestsException $exception) {
            $this->getRateLimitedNotification($exception)?->send();

            return;
        }

        $data = $this->form->getState();

        $status = Password::broker(Filament::getAuthPasswordBroker())->sendResetLink(
            $this->getCredentialsFromFormData($data),
            function (CanResetPassword $user, string $token): void {
                if (
                    ($user instanceof FilamentUser) &&
                    (! $user->canAccessPanel(Filament::getCurrentPanel()))
                ) {
                    return;
                }

                $url = Filament::getResetPasswordUrl($token, $user);

                $user->notifyNow(new AdminResetPasswordNotification(
                    token: $token,
                    url: $url,
                    initiatedByAdmin: false,
                ));

                if ($user instanceof User) {
                    activity('auth')
                        ->causedBy($user)
                        ->performedOn($user)
                        ->event('password_reset_requested')
                        ->withProperties([
                            'channel' => 'self_service_email',
                            'from' => (string) config('mail.noreply.address', 'noreply@winwinsolutions.lk'),
                            'ip' => request()?->ip(),
                        ])
                        ->log('Self-service password reset link sent');
                }

                if (class_exists(PasswordResetLinkSent::class)) {
                    event(new PasswordResetLinkSent($user));
                }
            },
        );

        if ($status !== Password::RESET_LINK_SENT) {
            $this->getFailureNotification($status)?->send();

            return;
        }

        $this->getSentNotification($status)?->send();

        $this->form->fill();
    }
}
