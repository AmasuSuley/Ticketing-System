<?php

namespace App\Http\Controllers;

use App\Models\TicketComment;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketCommentController extends Controller
{
   public function store(Request $request, Ticket $ticket)
{
    $validated = $request->validate([
        'message' => 'required|string',
        'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
    ]);

    if ($request->hasFile('attachment')) {
        $path = $request->file('attachment')->store('attachments', 'public');
        $validated['attachment'] = $path;
    }

    $validated['ticket_id'] = $ticket->ticket_id;
    $validated['user_id'] = auth()->id();

    $comment = \App\Models\TicketComment::create($validated);

    // Determine who to notify
    $ticketCreator = $ticket->creator;
    $assignedAgent = $ticket->assignedAgent;

    if (auth()->id() === $ticketCreator->id && $assignedAgent) {
        // Customer commented → notify agent
        $assignedAgent->notify(new \App\Notifications\TicketCommentNotification($comment));
    } elseif (auth()->id() === ($assignedAgent->id ?? null) && $ticketCreator) {
        // Agent commented → notify customer
        $ticketCreator->notify(new \App\Notifications\TicketCommentNotification($comment));
    }
//
    event(new \App\Events\NewCommentAdded($comment));




    return redirect()->back()->with('success', 'Comment added successfully.');
}

}
