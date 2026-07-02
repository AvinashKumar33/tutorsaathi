<?php

namespace App\Notifications;

use App\Models\TuitionRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ContactReleased extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public TuitionRequest $request) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('A student\'s contact details have been shared with you')
            ->greeting('Hello '.$notifiable->name.',')
            ->line('Good news — the admin has released a student\'s full contact details for a tuition request.')
            ->line('Subject: '.($this->request->subject?->name ?? '—'))
            ->action('View request', route('tutor.requests.show', $this->request))
            ->line('Please reach out to the student promptly.');
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'tuition_request_id' => $this->request->id,
        ];
    }
}
