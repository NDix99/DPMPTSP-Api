<?php

namespace App\Notifications;

use App\Models\PermitSubmission;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PermitSubmissionReminder extends Notification implements ShouldQueue
{
    use Queueable;

    protected $submission;
    protected $daysWaiting;

    public function __construct(PermitSubmission $submission, int $daysWaiting)
    {
        $this->submission = $submission;
        $this->daysWaiting = $daysWaiting;
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $frontendUrl = config('app.frontend_url', 'http://localhost:3000');
        $reviewUrl = $frontendUrl . '/verifikator/submissions/' . $this->submission->id;

        return (new MailMessage)
            ->subject('Reminder: Pengajuan Perizinan Menunggu Tindakan - ' . $this->submission->submission_number)
            ->markdown('emails.permits.submission-reminder', [
                'submission' => $this->submission,
                'recipient' => $notifiable,
                'daysWaiting' => $this->daysWaiting,
                'reviewUrl' => $reviewUrl,
            ]);
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'submission_reminder',
            'submission_id' => $this->submission->id,
            'submission_number' => $this->submission->submission_number,
            'days_waiting' => $this->daysWaiting,
            'message' => "Pengajuan perizinan telah menunggu selama {$this->daysWaiting} hari.",
        ];
    }
}
