<?php

namespace App\Notifications;

use App\Enums\TutorStatus;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TutorVerified extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public TutorStatus $status,
        public ?string $reason = null,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        if ($this->status === TutorStatus::Approved) {
            return (new MailMessage)
                ->subject('Your TutorSaathi profile is approved')
                ->greeting('Congratulations, '.$notifiable->name.'!')
                ->line('Your tutor profile has been verified and is now live for students to find.')
                ->action('Go to your dashboard', route('tutor.dashboard'))
                ->line('Thank you for joining TutorSaathi.');
        }

        return (new MailMessage)
            ->subject('Update on your TutorSaathi profile')
            ->greeting('Hello '.$notifiable->name.',')
            ->line('Your tutor profile could not be approved at this time.')
            ->when($this->reason, fn (MailMessage $mail) => $mail->line('Reason: '.$this->reason))
            ->line('Please review your details and documents, then resubmit.')
            ->action('Update your profile', route('tutor.profile.edit'));
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'status' => $this->status->value,
            'reason' => $this->reason,
        ];
    }
}
