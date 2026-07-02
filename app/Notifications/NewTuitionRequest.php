<?php

namespace App\Notifications;

use App\Models\TuitionRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewTuitionRequest extends Notification implements ShouldQueue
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

    /**
     * Sent to admins — who receive the FULL student details first, before any
     * contact is released to the tutor.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New tuition request received')
            ->greeting('New lead for review')
            ->line('Student: '.$this->request->student_name)
            ->line('Phone: '.$this->request->phone)
            ->line('Tutor: '.($this->request->tutorProfile?->user?->name ?? '—'))
            ->line('Subject: '.($this->request->subject?->name ?? '—'))
            ->action('Review in admin', url('/admin/tuition-requests/'.$this->request->id))
            ->line('Review and release the contact when appropriate.');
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
