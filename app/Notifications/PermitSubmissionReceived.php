<?php

namespace App\Notifications;

use App\Models\PermitSubmission;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PermitSubmissionReceived extends Notification implements ShouldQueue
{
    use Queueable;

    protected $submission;

    public function __construct(PermitSubmission $submission)
    {
        $this->submission = $submission;
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $frontendUrl = config('app.frontend_url', 'http://localhost:3000');
        $trackingUrl = $frontendUrl . '/tracking/' . $this->submission->submission_number;

        return (new MailMessage)
            ->subject('Pengajuan Perizinan Berhasil Diterima - ' . $this->submission->submission_number)
            ->markdown('emails.permits.submission-received', [
                'submission' => $this->submission,
                'applicant' => $notifiable,
                'trackingUrl' => $trackingUrl,
            ]);
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'submission_received',
            'submission_id' => $this->submission->id,
            'submission_number' => $this->submission->submission_number,
            'template_name' => $this->submission->template->name,
            'message' => 'Pengajuan perizinan Anda telah berhasil diterima dan sedang dalam proses verifikasi.',
        ];
    }
}
