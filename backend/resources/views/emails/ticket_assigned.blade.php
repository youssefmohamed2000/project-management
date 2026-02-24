<h1>Hello {{ $user->name }},</h1>
<p>You have been assigned to the ticket: <strong>{{ $ticket->title }}</strong>.</p>
<p>in {{ $ticket->board->project->title }} project </p>
<p>Please log in to your account to view it.</p>
