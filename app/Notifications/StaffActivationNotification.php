<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class StaffActivationNotification extends Notification
{
    use Queueable;

    protected string $activationUrl;
    protected string $staffName;
    protected int $expiryHours;

    public function __construct(
        string $activationUrl,
        string $staffName,
        int $expiryHours = 24
    ) {
        $this->activationUrl = $activationUrl;
        $this->staffName = $staffName;
        $this->expiryHours = $expiryHours;
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Activate Your FMC BKD EMR Staff Account')
            ->greeting('Dear ' . $this->staffName . ',')
            ->line('Your staff account at Federal Medical Centre Birnin Kudu has been approved.')
            ->line('To complete your account setup, please activate your account by creating your password.')
            ->action('Activate My Account', $this->activationUrl)
            ->line('This activation link expires in ' . $this->expiryHours . ' hours.')
            ->line('For your security, the link can only be used once.')
            ->line('If you did not expect this email, please contact the ICT Unit.')
            ->salutation('Federal Medical Centre Birnin Kudu - ICT Unit');
    }

    public function toArray(object $notifiable): array
    {
        return [];
    }
}
