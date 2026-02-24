<?php

namespace App\Notifications;

use App\Models\PermitSubmission;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PermitApprovalCompleted extends Notification implements ShouldQueue
{
    use Queueable;

    protected $submission;
    protected $action; // 'approved', 'rejected'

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
            'approved' => 'Selamat! Pengajuan Perizinan Disetujui',
            'rejected' => 'Pengajuan Perizinan Ditolak',
        ];

        return (new MailMessage)
            ->subject($subjects[$this->action] . ' - ' . $this->submission->submission_number)
            ->markdown('emails.permits.approval-completed', [
                'submission' => $this->submission,
                'applicant' => $notifiable,
                'action' => $this->action,
                'detailUrl' => $detailUrl,
            ]);
    }

    public function toArray(object $notifiable): array
    {
        $messages = [
            'approved' => 'Selamat! Pengajuan perizinan Anda telah disetujui.',
            'rejected' => 'Pengajuan perizinan Anda ditolak oleh admin.',
        ];

        return [
            'type' => 'approval_completed',
            'submission_id' => $this->submission->id,
            'submission_number' => $this->submission->submission_number,
            'action' => $this->action,
            'approval_notes' => $this->submission->approval_notes,
            'message' => $messages[$this->action],
        ];
    }
}
