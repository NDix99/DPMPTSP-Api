<?php

namespace App\Notifications;

use App\Models\PermitSubmission;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PermitRevisionUploaded extends Notification implements ShouldQueue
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
        $reviewUrl = $frontendUrl . '/verifikator/submissions/' . $this->submission->id;

        return (new MailMessage)
            ->subject('Revisi Dokumen Telah Diupload - ' . $this->submission->submission_number)
            ->markdown('emails.permits.revision-uploaded', [
                'submission' => $this->submission,
                'verificator' => $notifiable,
                'reviewUrl' => $reviewUrl,
            ]);
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'revision_uploaded',
            'submission_id' => $this->submission->id,
            'submission_number' => $this->submission->submission_number,
            'applicant_name' => $this->submission->user->name,
            'message' => 'Pemohon telah mengupload dokumen revisi.',
        ];
    }
}
