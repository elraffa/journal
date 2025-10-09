<?php

namespace App\Console\Commands;

use App\Mail\DailyWritingReminder;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendDailyReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reminders:send-daily';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send daily writing reminders to users who haven\'t written today';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today = now()->toDateString();

        // Get users who haven't written today
        $users = User::whereDate('last_entry_date', '!=', $today)
            ->orWhereNull('last_entry_date')
            ->get();

        $count = 0;
        foreach ($users as $user) {
            Mail::to($user->email)->send(new DailyWritingReminder($user));
            $count++;
        }

        $this->info("Sent {$count} daily reminders.");
    }
}
