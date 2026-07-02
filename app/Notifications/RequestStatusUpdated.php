<?php

namespace App\Notifications;

use App\Enums\RequestStatus;
use App\Models\TuitionRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RequestStatusUpdated extends Notification implements ShouldQueue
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
     * Sent to the student when the tutor updates the request status.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $status = $this->request->status;
        $tutor = $this->request->tutorProfile?->user?->name ?? 'The tutor';

        $line = match ($status) {
            RequestStatus::Accepted => "{$tutor} has accepted your tuition request.",
            RequestStatus::Rejected => "{$tutor} is unable to take your request right now.",
            RequestStatus::Completed => "Your tuition with {$tutor} has been marked complete.",
            default => "Your request status is now: {$status->label()}.",
        };

        $mail = (new MailMessage)
            ->subject('Update on your tuition request')
            ->greeting('Hello '.$notifiable->name.',')
            ->line($line);

        if ($status === RequestStatus::Completed) {
            $mail->action('Leave a review', route('student.reviews.create', $this->request));
        } else {
            $mail->action('View my requests', route('student.requests.index'));
        }

        return $mail;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'tuition_request_id' => $this->request->id,
            'status' => $this->request->status->value,
        ];
    }
}
