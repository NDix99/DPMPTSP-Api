<?php

namespace App\Notifications;

use App\Models\PermitSubmission;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PermitVerificationCompleted extends Notification implements ShouldQueue
{
    use Queueable;

    protected $submission;
    protected $action; // 'verified', 'rejected', 'revision'

    public function __construct(PermitSubmission $submission, string $action)
    {
        $this->submission = $submission;
        $this->action = $action;
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $frontendUrl = config('app.frontend_url', 'http://localhost:3000');
        $detailUrl = $frontendUrl . '/submissions/' . $this->submission->id;

        $subjects = [
            'verified' => 'Pengajuan Perizinan Telah Diverifikasi',
            'rejected' => 'Pengajuan Perizinan Ditolak',
            'revision' => 'Pengajuan Perizinan Memerlukan Revisi',
        ];

        return (new MailMessage)
            ->subject($subjects[$this->action] . ' - ' . $this->submission->submission_number)
            ->markdown('emails.permits.verification-completed', [
                'submission' => $this->submission,
                'applicant' => $notifiable,
                'action' => $this->action,
                'detailUrl' => $detailUrl,
            ]);
    }

    public function toArray(object $notifiable): array
    {
        $messages = [
            'verified' => 'Pengajuan perizinan Anda telah diverifikasi dan akan diproses lebih lanjut.',
            'rejected' => 'Pengajuan perizinan Anda ditolak oleh verifikator.',
            'revision' => 'Pengajuan perizinan Anda memerlukan revisi.',
        ];

        return [
            'type' => 'verification_completed',
            'submission_id' => $this->submission->id,
            'submission_number' => $this->submission->submission_number,
            'action' => $this->action,
            'verification_notes' => $this->submission->verification_notes,
            'message' => $messages[$this->action],
        ];
    }
}
