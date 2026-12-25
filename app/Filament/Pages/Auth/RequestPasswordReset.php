<?php

namespace App\Filament\Pages\Auth;

use App\Models\User;
use App\Notifications\AdminResetPasswordNotification;
use DanHarrin\LivewireRateLimiting\Exceptions\TooManyRequestsException;
use Filament\Facades\Filament;
use Filament\Models\Contracts\FilamentUser;
use Filament\Notifications\Notification;
use Filament\Pages\Auth\PasswordReset\RequestPasswordReset as BaseRequestPasswordReset;
use Illuminate\Auth\Events\PasswordResetLinkSent;
use Illuminate\Contracts\Auth\CanResetPassword;
use Illuminate\Support\Facades\Log;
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
        $deliveryFailed = false;

        $status = Password::broker(Filament::getAuthPasswordBroker())->sendResetLink(
            $this->getCredentialsFromFormData($data),
            function (CanResetPassword $user, string $token) use (&$deliveryFailed): void {
                if (
                    ($user instanceof FilamentUser) &&
                    (! $user->canAccessPanel(Filament::getCurrentPanel()))
                ) {
                    return;
                }

                $url = Filament::getResetPasswordUrl($token, $user);

                try {
                    $user->notifyNow(new AdminResetPasswordNotification(
                        token: $token,
                        url: $url,
                        initiatedByAdmin: false,
                    ));
                } catch (\Throwable $e) {
                    $deliveryFailed = true;
                    Log::error('Self-service password reset email failed', [
                        'email' => $user->getEmailForPasswordReset(),
                        'error' => $e->getMessage(),
                    ]);

                    return;
                }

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

        if ($deliveryFailed) {
            Notification::make()
                ->title('Could not send password reset email')
                ->body('Our mail server could not deliver the reset email right now. Please try again shortly or contact a Super Admin.')
                ->danger()
                ->send();

            return;
        }

        if ($status !== Password::RESET_LINK_SENT) {
            $this->getFailureNotification($status)?->send();

            return;
        }

        $this->getSentNotification($status)?->send();

        $this->form->fill();
    }
}
