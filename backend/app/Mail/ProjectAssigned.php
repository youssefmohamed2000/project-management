<?php

namespace App\Mail;

use App\Models\User;
use App\Models\Project;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Envelope;

class ProjectAssigned extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Project $project,
        public User $user
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'You have been assigned to a project',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.project_assigned',
        );
    }
}
