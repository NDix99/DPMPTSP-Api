<?php

namespace App\Notifications;

use App\Models\PermitSubmission;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PermitVerifiedToAdmin extends Notification implements ShouldQueue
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
        $reviewUrl = $frontendUrl . '/admin/submissions/' . $this->submission->id;

        return (new MailMessage)
            ->subject('Pengajuan Perizinan Telah Diverifikasi - Menunggu Persetujuan')
            ->markdown('emails.permits.verified-to-admin', [
                'submission' => $this->submission,
                'admin' => $notifiable,
                'reviewUrl' => $reviewUrl,
            ]);
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'verified_to_admin',
            'submission_id' => $this->submission->id,
            'submission_number' => $this->submission->submission_number,
            'template_name' => $this->submission->template->name,
            'applicant_name' => $this->submission->user->name,
            'verifier_name' => $this->submission->verifier->name,
            'message' => 'Pengajuan perizinan telah diverifikasi dan menunggu persetujuan Anda.',
        ];
    }
}
