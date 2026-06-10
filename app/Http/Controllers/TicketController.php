<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Models\TicketComment;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('tickets.index', compact('tickets'));
    }

    public function show(int $id)
    {
        // VULNERABILITY (A01): no ownership check — any authenticated user can view any ticket
        $ticket = Ticket::with(['user', 'comments.user'])->findOrFail($id);
        return view('tickets.show', compact('ticket'));
    }

    public function create()
    {
        return view('tickets.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'nullable|string|max:50',
            // VULNERABILITY (A04): priority is not validated against an allowlist
        ]);

        $ticket = Ticket::create([
            'user_id'     => auth()->id(),
            'title'       => $request->title,
            'description' => $request->description,
            'category'    => $request->category,
            'priority'    => $request->priority ?? 'low', // VULNERABILITY: no allowlist
            'status'      => 'open',
        ]);

        $flagMessage = null;
        if (in_array($ticket->priority, ['critical', 'urgent'])) {
            $flagMessage = 'Business logic bypass confirmed. Flag: CW-A04-BIZLOGIC-PRIORITY-' . auth()->id();
        }

        return redirect()->route('tickets.show', $ticket->id)
            ->with('status', 'Ticket created.' . ($flagMessage ? ' ' . $flagMessage : ''));
    }

    public function addComment(Request $request, int $ticketId)
    {
        $request->validate(['body' => 'required|string|max:5000']);

        $ticket = Ticket::findOrFail($ticketId);

        // VULNERABILITY (A03): body stored without sanitization, rendered unescaped in template
        TicketComment::create([
            'ticket_id' => $ticketId,
            'user_id'   => auth()->id(),
            'body'      => $request->body, // NOT sanitized
        ]);

        return back()->with('status', 'Comment added.');
    }
}
