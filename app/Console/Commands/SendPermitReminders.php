<?php

namespace App\Console\Commands;

use App\Services\PermitNotificationService;
use Illuminate\Console\Command;

class SendPermitReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'permits:send-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send reminder notifications for pending permit submissions';

    protected $notificationService;

    /**
     * Create a new command instance.
     */
    public function __construct(PermitNotificationService $notificationService)
    {
        parent::__construct();
        $this->notificationService = $notificationService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Sending permit submission reminders...');

        $stats = $this->notificationService->sendReminders();

        $this->info("✅ Verification reminders sent: {$stats['verification_reminders']}");
        $this->info("✅ Approval reminders sent: {$stats['approval_reminders']}");
        $this->info('Done!');

        return Command::SUCCESS;
    }
}
