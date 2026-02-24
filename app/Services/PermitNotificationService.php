<?php

namespace App\Services;

use App\Models\PermitSubmission;
use App\Models\User;
use App\Notifications\NewPermitSubmissionToAdmin;
use App\Notifications\NewPermitSubmissionToVerificator;
use App\Notifications\PermitApprovalCompleted;
use App\Notifications\PermitRevisionUploaded;
use App\Notifications\PermitSubmissionReceived;
use App\Notifications\PermitSubmissionReminder;
use App\Notifications\PermitVerificationCompleted;
use App\Notifications\PermitVerifiedToAdmin;

class PermitNotificationService
{
    /**
     * Send notifications when a new permit submission is created
     */
    public function notifyNewSubmission(PermitSubmission $submission): void
    {
        // 1. Notify applicant
        $submission->user->notify(new PermitSubmissionReceived($submission));

        // 2. Notify verificators from the related dinas
        $this->notifyVerificators($submission, NewPermitSubmissionToVerificator::class);

        // 3. Notify admins
        $this->notifyAdmins($submission, NewPermitSubmissionToAdmin::class);
    }

    /**
     * Send notifications when verification is completed
     */
    public function notifyVerificationCompleted(PermitSubmission $submission, string $action): void
    {
        // 1. Notify applicant
        $submission->user->notify(new PermitVerificationCompleted($submission, $action));

        // 2. If verified, notify admins for approval
        if ($action === 'verified') {
            $this->notifyAdmins($submission, PermitVerifiedToAdmin::class);
        }
    }

    /**
     * Send notifications when approval is completed
     */
    public function notifyApprovalCompleted(PermitSubmission $submission, string $action): void
    {
        // 1. Notify applicant
        $submission->user->notify(new PermitApprovalCompleted($submission, $action));

        // 2. Notify all admins (for record keeping)
        $this->notifyAdmins($submission, PermitApprovalCompleted::class, $action);
    }

    /**
     * Send notifications when revision is uploaded
     */
    public function notifyRevisionUploaded(PermitSubmission $submission): void
    {
        // Notify the original verificator
        if ($submission->verifier) {
            $submission->verifier->notify(new PermitRevisionUploaded($submission));
        }
    }

    /**
     * Send reminder notifications for pending submissions
     */
    public function sendReminders(): array
    {
        $stats = [
            'verification_reminders' => 0,
            'approval_reminders' => 0,
        ];

        // Reminder for verificators (submissions > 3 days)
        $pendingVerification = PermitSubmission::where('status', 'SUBMITTED')
            ->whereDate('submitted_at', '<=', now()->subDays(3))
            ->get();

        foreach ($pendingVerification as $submission) {
            if ($submission->verifier) {
                $daysWaiting = now()->diffInDays($submission->submitted_at);
                $submission->verifier->notify(new PermitSubmissionReminder($submission, $daysWaiting));
                $stats['verification_reminders']++;
            } else {
                // If no specific verifier, notify all verificators from the dinas
                $verificators = User::where('role', 'VERIFIKATOR')
                    ->where('dinas_id', $submission->dinas_id)
                    ->get();

                $daysWaiting = now()->diffInDays($submission->submitted_at);
                foreach ($verificators as $verificator) {
                    $verificator->notify(new PermitSubmissionReminder($submission, $daysWaiting));
                    $stats['verification_reminders']++;
                }
            }
        }

        // Reminder for admins (verified submissions > 2 days)
        $pendingApproval = PermitSubmission::where('status', 'VERIFIED')
            ->whereDate('verified_at', '<=', now()->subDays(2))
            ->get();

        foreach ($pendingApproval as $submission) {
            $admins = User::whereIn('role', ['ADMIN', 'SUPERADMIN'])->get();
            $daysWaiting = now()->diffInDays($submission->verified_at);

            foreach ($admins as $admin) {
                $admin->notify(new PermitSubmissionReminder($submission, $daysWaiting));
                $stats['approval_reminders']++;
            }
        }

        return $stats;
    }

    /**
     * Notify all verificators from a specific dinas
     */
    protected function notifyVerificators(PermitSubmission $submission, string $notificationClass): void
    {
        $verificators = User::where('role', 'VERIFIKATOR')
            ->where('dinas_id', $submission->dinas_id)
            ->get();

        foreach ($verificators as $verificator) {
            $verificator->notify(new $notificationClass($submission));
        }
    }

    /**
     * Notify all admins
     */
    protected function notifyAdmins(PermitSubmission $submission, string $notificationClass, ...$args): void
    {
        $admins = User::whereIn('role', ['ADMIN', 'SUPERADMIN'])->get();

        foreach ($admins as $admin) {
            // Skip the admin who performed the action
            if ($submission->approved_by && $admin->id === $submission->approved_by) {
                continue;
            }
            
            $admin->notify(new $notificationClass($submission, ...$args));
        }
    }

    /**
     * Get notification statistics for a user
     */
    public function getNotificationStats(User $user): array
    {
        return [
            'total' => $user->notifications()->count(),
            'unread' => $user->unreadNotifications()->count(),
            'by_type' => $user->notifications()
                ->selectRaw('type, COUNT(*) as count')
                ->groupBy('type')
                ->get()
                ->mapWithKeys(function ($item) {
                    $type = class_basename($item->type);
                    return [$type => $item->count];
                }),
        ];
    }

    /**
     * Mark all notifications as read for a user
     */
    public function markAllAsRead(User $user): void
    {
        $user->unreadNotifications->markAsRead();
    }

    /**
     * Mark specific notification as read
     */
    public function markAsRead(User $user, string $notificationId): bool
    {
        $notification = $user->notifications()->find($notificationId);

        if ($notification) {
            $notification->markAsRead();
            return true;
        }

        return false;
    }
}
