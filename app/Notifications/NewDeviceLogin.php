<?php

namespace App\Notifications;

use App\Models\ActivityLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewDeviceLogin extends Notification implements ShouldQueue
{
    use Queueable;

    protected $log;

    public function __construct(ActivityLog $log)
    {
        $this->log = $log;
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('🔐 Login dari Device/Lokasi Baru Terdeteksi')
            ->view('emails.security.new-device-login', [
                'log' => $this->log,
            ]);
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'new_device_login',
            'log_id' => $this->log->id,
            'ip_address' => $this->log->ip_address,
            'device' => $this->log->device_type,
            'browser' => $this->log->browser,
            'platform' => $this->log->platform,
            'location' => $this->log->location,
            'time' => $this->log->created_at,
            'message' => 'Login dari device/lokasi baru terdeteksi',
        ];
    }
}
