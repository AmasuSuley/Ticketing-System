<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\User;
use App\Models\Agent;
use App\Models\TicketHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Notifications\TicketAssignedNotification;
use App\Notifications\TicketStatusUpdatedNotification;

class TicketController extends Controller
{
    public function index()
    {
            $user = auth()->user();

                // Tickets where the user is the creator OR assigned agent
    $tickets = Ticket::with(['creator', 'assignedAgent'])
        ->where(function($query) use ($user) {
            $query->where('created_by', $user->id)
                  ->orWhere('assigned_to', $user->id);
        })
        ->latest()
        ->get();

        return view('tickets.index', compact('tickets'));
    }

    public function create()
    {
        $agents = Agent::with('user')->where('status', 'active')->get();
        $priorities = ['low', 'medium', 'high', 'urgent'];
        $statuses = ['open', 'in_progress', 'resolved', 'closed', 'reopened'];
        return view('tickets.create', compact('agents', 'priorities', 'statuses'));
    }

 public function store(Request $request)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'assigned_to' => 'nullable|exists:users,id',
        'priority' => 'required|in:low,medium,high,urgent',
        'department_id' => 'nullable|exists:departments,department_id',
    ]);

    $validated['created_by'] = Auth::id();
    $validated['status'] = 'open';

    $ticket = Ticket::create($validated);
if ($ticket->assignedAgent) {
    $agent = $ticket->assignedAgent;
    if ($agent) {
        $agent->notify(new TicketAssignedNotification($ticket));
    }

    return redirect()->route('tickets.index')->with('success', 'Ticket created successfully.');
}

}
    public function edit(Ticket $ticket)
    {
        $agents = Agent::with('user')->where('status', 'active')->get();
        $priorities = ['low', 'medium', 'high', 'urgent'];
        $statuses = ['open', 'in_progress', 'resolved', 'closed', 'reopened'];

        return view('tickets.edit', compact('ticket', 'agents', 'priorities', 'statuses'));
    }





public function update(Request $request, Ticket $ticket)
{
    // Validate request
    $validated = $request->validate([
        'status' => 'required|in:open,in_progress,resolved,closed,reopened',
    ]);

    // Save old status for history & notifications
    $oldStatus = $ticket->status;

    // Update ticket status
    $ticket->update($validated);

    //  Record history if status changed
    if ($oldStatus !== $ticket->status) {
        \App\Models\TicketHistory::create([
            'ticket_id'  => $ticket->ticket_id,
            'changed_by' => auth()->id(),
            'action'     => 'Status changed',
            'old_value'  => $oldStatus,
            'new_value'  => $ticket->status,
            'created_at' => now(),
        ]);

        //  Notify ticket creator about status change
        $creator = \App\Models\User::find($ticket->created_by);
        if ($creator) {
            $creator->notify(new \App\Notifications\TicketStatusUpdatedNotification($ticket, $oldStatus));
        }
    }

    return redirect()->route('tickets.show', $ticket->ticket_id)
                     ->with('success', 'Ticket updated successfully.');
}






    public function destroy(Ticket $ticket)
    {
        $ticket->delete();
        return redirect()->route('tickets.index')->with('success', 'Ticket deleted successfully.');
    }

    public function show(Ticket $ticket)
    {
        return view('tickets.show', compact('ticket'));
    }
}
