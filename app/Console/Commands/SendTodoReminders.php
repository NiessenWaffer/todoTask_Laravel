<?php

namespace App\Console\Commands;

use App\Mail\TodoReminder;
use App\Models\Todo;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendTodoReminders extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'todos:send-reminders';

    /**
     * The console command description.
     */
    protected $description = 'Send email reminders for todos due tomorrow';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        // Find all todos due tomorrow that are not completed, not yet reminded, and have remind_me enabled
        $todos = Todo::query()
            ->with('user', 'category')
            ->whereDate('due_date', today()->addDay())
            ->whereNull('completed_at')
            ->whereNull('reminder_sent_at')
            ->where('remind_me', true)
            ->get();

        if ($todos->isEmpty()) {
            $this->info('No reminders to send.');
            return;
        }

        $sent = 0;

        foreach ($todos as $todo) {
            // Send the reminder email to the todo owner
            Mail::to($todo->user->email)->send(new TodoReminder($todo));

            // Mark as reminded so we don't send again
            $todo->update(['reminder_sent_at' => now()]);

            $sent++;
            $this->line("  Sent reminder to {$todo->user->email} for: {$todo->title}");
        }

        $this->info("Done. {$sent} reminder(s) sent.");
    }
}
