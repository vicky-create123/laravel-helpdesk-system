<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $query = Ticket::query();

        // Employee can view only own tickets
        if (auth()->user()->role == 'employee') {

            $query->where('user_id', auth()->id());
        }

        // Filter by status
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // Filter by priority
        if ($request->priority) {
            $query->where('priority', $request->priority);
        }

        $tickets = $query->latest()->get();

        return view('tickets.index', compact('tickets'));
    }

    public function create()
    {
        return view('tickets.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'priority' => 'required'
        ]);

        Ticket::create([
            'title' => $request->title,
            'description' => $request->description,
            'priority' => $request->priority,
            'user_id' => auth()->id()
        ]);

        return redirect()
                ->route('tickets.index')
                ->with('success', 'Ticket Created Successfully');
    }

    public function show(Ticket $ticket)
    {
        // Employee security
        if (
            auth()->user()->role == 'employee' &&
            $ticket->user_id != auth()->id()
        ) {
            abort(403);
        }

        $ticket->load('comments.user');

        return view('tickets.show', compact('ticket'));
    }

    public function edit(Ticket $ticket)
    {
        return view('tickets.edit', compact('ticket'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        // Support staff can update status
        if (auth()->user()->role == 'support') {

            $ticket->update([
                'status' => $request->status
            ]);
        }

        return redirect()
                ->route('tickets.show', $ticket)
                ->with('success', 'Ticket Updated');
    }

    public function destroy(Ticket $ticket)
    {
        $ticket->delete();

        return redirect()
                ->route('tickets.index')
                ->with('success', 'Ticket Deleted');
    }
}