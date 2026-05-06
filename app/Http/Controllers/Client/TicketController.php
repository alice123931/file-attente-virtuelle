<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\FileAttente;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index()
    {
        $files = FileAttente::where('active', true)->get();
        return view('client.files', compact('files'));
    }

    public function mesTickets()
    {
        $tickets = Ticket::where('user_id', auth()->id())
            ->with('fileAttente')
            ->orderBy('created_at', 'desc')
            ->get();
        return view('client.tickets', compact('tickets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'file_attente_id' => 'required|exists:files_attente,id',
        ]);

        $dejaInscrit = Ticket::where('user_id', auth()->id())
            ->where('file_attente_id', $request->file_attente_id)
            ->where('statut', 'en_attente')
            ->exists();

        if ($dejaInscrit) {
            return back()->with('error', 'Tu es déjà dans cette file !');
        }

        $dernierNum = Ticket::where('file_attente_id', $request->file_attente_id)
            ->where('statut', 'en_attente')
            ->max('numero_position') ?? 0;

        Ticket::create([
            'user_id'         => auth()->id(),
            'file_attente_id' => $request->file_attente_id,
            'numero_position' => $dernierNum + 1,
            'statut'          => 'en_attente',
        ]);

        return redirect()->route('client.tickets.index')
                         ->with('success', 'Tu es inscrit dans la file !');
    }

    public function destroy(Ticket $ticket)
    {
        $ticket->delete();
        return redirect()->route('client.tickets.index')
                         ->with('success', 'Ticket annulé !');
    }
}