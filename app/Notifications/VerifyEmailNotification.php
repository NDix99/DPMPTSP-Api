<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use App\Helpers\FrontendHelper;

class VerifyEmailNotification extends VerifyEmail
{
    /**
     * Get the verification URL for the given notifiable.
     *
     * @param  mixed  $notifiable
     * @return string
     */
    protected function verificationUrl($notifiable)
    {
        // Get frontend URL based on user's stored origin
        $frontendUrl = config('app.frontend_url');
        
        if ($notifiable->frontend_origin) {
            // Use stored origin from user registration
            if (str_contains($notifiable->frontend_origin, 'dpmptsp.vercel.app') ||
                str_contains($notifiable->frontend_origin, 'localhost:3000')) {
                $frontendUrl = config('app.frontend_url_dpmptsp', config('app.frontend_url'));
            } elseif (str_contains($notifiable->frontend_origin, 'siwali.madiunkab.go.id')) {
                $frontendUrl = config('app.frontend_url_siwali');
            }
        } else {
            // Fallback to detecting from current request
            $frontendUrl = FrontendHelper::getFrontendUrl();
        }
        
        $url = url('/api/email/verify/' . $notifiable->getKey() . '/' . sha1($notifiable->getEmailForVerification()));
        
        return $frontendUrl . '/verify-email?verify_url=' . urlencode($url);
    }

    /**
     * Build the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        $verificationUrl = $this->verificationUrl($notifiable);

        return (new MailMessage)
            ->subject('Verify Your Email Address')
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('Thank you for registering. Please click the button below to verify your email address.')
            ->action('Verify Email Address', $verificationUrl)
            ->line('If you did not create an account, no further action is required.')
            ->salutation('Regards, ' . config('app.name'));
    }
}
