<?php

namespace App\Mail;

use App\Models\Todo;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TodoReminder extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(public Todo $todo)
    {
        //
    }

    /**
     * Get the message envelope (subject + from).
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Reminder: "' . $this->todo->title . '" is due tomorrow',
        );
    }

    /**
     * Get the message content (which Blade view to use).
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.todo-reminder',
        );
    }
}
